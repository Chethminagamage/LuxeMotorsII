<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WishlistItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'wishlist_id',
        'product_id',
        'added_at'
    ];

    protected $casts = [
        'added_at' => 'datetime'
    ];

    /**
     * WishlistItem belongs to a Wishlist
     */
    public function wishlist(): BelongsTo
    {
        return $this->belongsTo(Wishlist::class);
    }

    /**
     * Get product details from MongoDB
     * Note: We don't use a traditional Eloquent relationship since products are in MongoDB
     */
    public function getProductDetails()
    {
        if (!$this->product_id) {
            return null;
        }
        
        try {
            return \DB::connection('mongodb')->collection('vehicles')
                ->where('_id', new \MongoDB\BSON\ObjectId($this->product_id))
                ->first();
        } catch (\Exception $e) {
            return null;
        }
    }
}
