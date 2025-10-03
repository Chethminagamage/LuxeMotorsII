<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    protected $fillable = [
        'cart_id',
        'product_id', 
        'quantity',
        'price',
    ];

    /**
     * CartItem belongs to a Cart
     */
    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class);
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
