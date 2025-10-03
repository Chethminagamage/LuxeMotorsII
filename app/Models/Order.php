<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'order_date',
        'total',
        'subtotal',
        'tax_amount',
        'shipping_amount',
        'shipping_address_id',
        'status',
        'email',
        'phone',
        'special_instructions',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'order_date' => 'datetime',
    ];

    /**
     * Order belongs to Customer
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Order bills to Address (nullable)
     */
    public function shippingAddress(): BelongsTo
    {
        return $this->belongsTo(Address::class, 'shipping_address_id');
    }

    /**
     * Order has many items
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Order belongs to current status
     */
    public function status(): BelongsTo
    {
        return $this->belongsTo(OrderStatus::class, 'status_id');
    }

    /**
     * Order has many status history
     */
    public function statusHistory(): HasMany
    {
        return $this->hasMany(OrderStatus::class);
    }

    /**
     * Order has one Payment
     */
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }
}
