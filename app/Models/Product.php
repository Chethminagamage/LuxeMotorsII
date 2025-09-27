<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'admin_id',
        'brand',
        'model', 
        'year',
        'price',
        'status',
        // New vehicle specifications
        'mileage',
        'engine',
        'fuel_type',
        'gearbox',
        'drive',
        // Images
        'main_image',
        'gallery_images',
        // Vehicle details
        'description',
        'location',
        'publish_on_site',
        'feature_vehicle',
        'color',
        'doors',
        'seats',
        'body_type',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'gallery_images' => 'array',
        'publish_on_site' => 'boolean',
        'feature_vehicle' => 'boolean',
    ];

    /**
     * Product optionally belongs to an Admin (manager)
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class);
    }

    /**
     * Product has many images
     */
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    /**
     * Product appears in many WishlistItems
     */
    public function wishlistItems(): HasMany
    {
        return $this->hasMany(WishlistItem::class);
    }

    /**
     * Product appears in many Carts via CartItems
     */
    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    /**
     * Product appears in many Orders via OrderItems
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Convenience: many Carts through cart_items
     */
    public function carts(): BelongsToMany
    {
        return $this->belongsToMany(Cart::class, 'cart_items')
            ->withPivot(['id', 'quantity', 'created_at', 'updated_at'])
            ->withTimestamps();
    }

    /**
     * Convenience: many Wishlists through wishlist_items
     */
    public function wishlists(): BelongsToMany
    {
        return $this->belongsToMany(Wishlist::class, 'wishlist_items')
            ->withPivot(['id', 'added_at', 'created_at', 'updated_at'])
            ->withTimestamps();
    }

    public function primaryImage()
    {
        // Assuming the product image table has a 'product_id' and 'is_primary' columns.
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }
}
