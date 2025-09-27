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
     * WishlistItem refers to a Product
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
