<?php

namespace App\Models\MongoDB;

use MongoDB\Laravel\Eloquent\Model;
use Carbon\Carbon;

/**
 * MongoDB Product Model - Simplified Structure
 * 
 * Matches the MySQL Product model structure with MongoDB-specific enhancements
 */
class Product extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'products';

    protected $fillable = [
        'admin_id',
        'brand',
        'model', 
        'year',
        'price',
        'status',
        // Vehicle specifications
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
        // MongoDB analytics fields
        'view_count',
        'inquiry_count',
        'average_rating',
        'review_count'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'year' => 'integer',
        'mileage' => 'integer',
        'doors' => 'integer',
        'seats' => 'integer',
        'gallery_images' => 'array',
        'publish_on_site' => 'boolean',
        'feature_vehicle' => 'boolean',
        'view_count' => 'integer',
        'inquiry_count' => 'integer',
        'review_count' => 'integer',
        'average_rating' => 'decimal:1',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected $dates = [
        'created_at',
        'updated_at'
    ];

    /**
     * Calculate popularity score based on views, inquiries, and ratings
     */
    public function calculatePopularityScore()
    {
        $viewScore = min(($this->view_count ?? 0) / 100, 0.4);
        $inquiryScore = min(($this->inquiry_count ?? 0) / 20, 0.3);
        $ratingScore = (($this->average_rating ?? 0) / 5) * 0.3;
        
        return round($viewScore + $inquiryScore + $ratingScore, 2);
    }

    /**
     * Scope for featured products
     */
    public function scopeFeatured($query)
    {
        return $query->where('feature_vehicle', true);
    }

    /**
     * Scope for published products
     */
    public function scopePublished($query)
    {
        return $query->where('publish_on_site', true);
    }

    /**
     * Scope for available products
     */
    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    /**
     * Get featured vehicles that are published and available
     */
    public static function getFeaturedVehicles($limit = 6)
    {
        return static::featured()
            ->published()
            ->available()
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get the main image
     */
    public function getMainImageAttribute()
    {
        if (isset($this->attributes['main_image'])) {
            return $this->attributes['main_image'];
        }
        $gallery = $this->gallery_images ?? [];
        return is_array($gallery) && count($gallery) > 0 ? $gallery[0] : null;
    }

    /**
     * Get formatted price
     */
    public function getFormattedPriceAttribute()
    {
        return '$' . number_format($this->price ?? 0, 2);
    }

    /**
     * Get car full name
     */
    public function getFullNameAttribute()
    {
        return trim(($this->year ?? '') . ' ' . ($this->brand ?? '') . ' ' . ($this->model ?? ''));
    }

    /**
     * Get name attribute (for compatibility with admin views)
     */
    public function getNameAttribute()
    {
        return $this->getFullNameAttribute();
    }

    /**
     * Get images array (for compatibility)
     */
    public function getImagesAttribute()
    {
        $images = [];
        
        if ($this->main_image) {
            $images[] = $this->main_image;
        }
        
        if ($this->gallery_images && is_array($this->gallery_images)) {
            $images = array_merge($images, $this->gallery_images);
        }
        
        return array_unique($images);
    }

    /**
     * Admin relationship (for compatibility)
     */
    public function admin()
    {
        // This is a cross-database relationship
        // We'll return admin info from MySQL if admin_id exists
        if ($this->admin_id) {
            return \App\Models\Admin::find($this->admin_id);
        }
        return null;
    }

    /**
     * Safe string conversion for display
     */
    public function toDisplayArray()
    {
        return [
            'id' => $this->_id,
            'name' => $this->name,
            'brand' => $this->brand ?? '',
            'model' => $this->model ?? '',
            'year' => $this->year ?? '',
            'price' => $this->price ?? 0,
            'status' => $this->status ?? 'available',
            'mileage' => $this->mileage ?? 0,
            'engine' => $this->engine ?? '',
            'fuel_type' => $this->fuel_type ?? '',
            'gearbox' => $this->gearbox ?? '',
            'drive' => $this->drive ?? '',
            'main_image' => $this->main_image ?? '',
            'gallery_images' => $this->gallery_images ?? [],
            'description' => $this->description ?? '',
            'location' => is_array($this->location) ? json_encode($this->location) : ($this->location ?? ''),
            'publish_on_site' => $this->publish_on_site ?? false,
            'feature_vehicle' => $this->feature_vehicle ?? false,
            'color' => is_array($this->color) ? json_encode($this->color) : ($this->color ?? ''),
            'doors' => $this->doors ?? 0,
            'seats' => $this->seats ?? 0,
            'body_type' => $this->body_type ?? '',
            'view_count' => $this->view_count ?? 0,
            'inquiry_count' => $this->inquiry_count ?? 0,
            'average_rating' => $this->average_rating ?? 0,
            'review_count' => $this->review_count ?? 0,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}