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
    ];

    /**
     * CartItem belongs to a Cart
     */
    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class);
    }

    /**
     * CartItem refers to a Product
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
