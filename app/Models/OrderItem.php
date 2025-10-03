<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\MongoDB\Product as MongoProduct;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'mongo_product_id', // New field to store MongoDB product ID
        'qty',
        'unit_price',
        'subtotal',
        'product_snapshot', // Store product data at time of order
    ];
    
    protected $casts = [
        'product_snapshot' => 'array',
    ];

    /**
     * OrderItem belongs to Order
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * OrderItem refers to Product (MySQL - for backward compatibility)
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
    
    /**
     * Get MongoDB product for this order item
     * First checks product_id, then falls back to mongo_product_id
     */
    public function mongoProduct()
    {
        $productId = $this->product_id ?? $this->mongo_product_id;
        
        if ($productId && $this->isMongoObjectId($productId)) {
            try {
                return MongoProduct::find($productId);
            } catch (\Exception $e) {
                // If MongoDB product not found, return product snapshot
                return $this->product_snapshot;
            }
        }
        return null;
    }
    
    /**
     * Get product information (prioritize MongoDB, fallback to MySQL)
     */
    public function getProductInfo()
    {
        // First try MongoDB product
        $mongoProduct = $this->mongoProduct();
        if ($mongoProduct) {
            return [
                'id' => $mongoProduct->_id,
                'name' => $mongoProduct->name,
                'brand' => $mongoProduct->brand,
                'model' => $mongoProduct->model,
                'year' => $mongoProduct->year,
                'price' => $mongoProduct->price,
                'source' => 'mongodb'
            ];
        }
        
        // Fallback to product snapshot
        if ($this->product_snapshot) {
            return array_merge($this->product_snapshot, ['source' => 'snapshot']);
        }
        
        // Last resort: MySQL product (deprecated)
        if ($this->product) {
            return [
                'id' => $this->product->id,
                'name' => $this->product->brand . ' ' . $this->product->model,
                'brand' => $this->product->brand,
                'model' => $this->product->model,
                'year' => $this->product->year,
                'price' => $this->product->price * 100, // Convert to cents
                'source' => 'mysql'
            ];
        }
        
        return null;
    }
    
    /**
     * Check if a string is a valid MongoDB ObjectId
     */
    private function isMongoObjectId($string)
    {
        return is_string($string) && preg_match('/^[a-f\d]{24}$/i', $string);
    }
}
