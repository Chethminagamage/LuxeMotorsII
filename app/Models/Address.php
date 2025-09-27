<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Address extends Model
{
    protected $fillable = [
        'customer_id',
        'address_line_1',
        'address_line_2',
        'city',
        'country',
    ];

    /**
     * Address belongs to Customer
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Address may be used by many Orders (bills_to)
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
