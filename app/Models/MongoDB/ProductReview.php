<?php

namespace App\Models\MongoDB;

use MongoDB\Laravel\Eloquent\Model;
use Carbon\Carbon;

/**
 * Product Reviews MongoDB Model
 * Demonstrates NoSQL CRUD operations for product reviews system
 * 
 * This model uses MongoDB to store flexible review data that can include:
 * - Rich text reviews with images
 * - Rating breakdowns (performance, design, value, etc.)
 * - Helpful votes and spam detection
 * - Review verification status
 */
class ProductReview extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'product_reviews';
    
    protected $fillable = [
        'product_id',           // Links to MySQL product
        'customer_id',          // Links to MySQL customer
        'customer_name',        // Denormalized for performance
        'customer_email',       // For review verification
        'review_title',
        'review_text',
        'overall_rating',       // 1-5 stars
        'rating_breakdown',     // Nested object for detailed ratings
        'verified_purchase',    // Boolean
        'review_images',        // Array of image URLs
        'helpful_votes',        // Number of helpful votes
        'total_votes',          // Total votes (helpful + not helpful)
        'spam_score',           // ML-generated spam detection score
        'moderation_status',    // pending, approved, rejected
        'review_metadata',      // Flexible field for additional data
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'product_id' => 'integer',
        'customer_id' => 'integer',
        'overall_rating' => 'float',
        'rating_breakdown' => 'array',
        'verified_purchase' => 'boolean',
        'review_images' => 'array',
        'helpful_votes' => 'integer',
        'total_votes' => 'integer',
        'spam_score' => 'float',
        'review_metadata' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected $dates = [
        'created_at',
        'updated_at'
    ];

    /**
     * Get reviews by product ID with pagination and sorting
     */
    public static function getByProduct($productId, $limit = 10, $sortBy = 'created_at', $sortOrder = 'desc')
    {
        return static::where('product_id', $productId)
            ->where('moderation_status', 'approved')
            ->orderBy($sortBy, $sortOrder)
            ->limit($limit)
            ->get();
    }

    /**
     * Get average rating for a product
     */
    public static function getProductAverageRating($productId)
    {
        return static::where('product_id', $productId)
            ->where('moderation_status', 'approved')
            ->avg('overall_rating');
    }

    /**
     * Get rating distribution for a product
     */
    public static function getProductRatingDistribution($productId)
    {
        $pipeline = [
            [
                '$match' => [
                    'product_id' => $productId,
                    'moderation_status' => 'approved'
                ]
            ],
            [
                '$group' => [
                    '_id' => '$overall_rating',
                    'count' => ['$sum' => 1]
                ]
            ],
            [
                '$sort' => ['_id' => -1]
            ]
        ];

        return static::raw(function($collection) use ($pipeline) {
            return $collection->aggregate($pipeline)->toArray();
        });
    }

    /**
     * Search reviews by text content
     */
    public static function searchReviews($query, $limit = 20)
    {
        return static::where(function($q) use ($query) {
            $q->where('review_title', 'like', "%{$query}%")
              ->orWhere('review_text', 'like', "%{$query}%");
        })
        ->where('moderation_status', 'approved')
        ->orderBy('helpful_votes', 'desc')
        ->limit($limit)
        ->get();
    }

    /**
     * Get trending reviews (most helpful in last 30 days)
     */
    public static function getTrendingReviews($limit = 10)
    {
        return static::where('created_at', '>=', Carbon::now()->subDays(30))
            ->where('moderation_status', 'approved')
            ->where('helpful_votes', '>', 0)
            ->orderBy('helpful_votes', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Increment helpful votes
     */
    public function addHelpfulVote()
    {
        $this->increment('helpful_votes');
        $this->increment('total_votes');
        return $this->save();
    }

    /**
     * Get review summary statistics
     */
    public static function getReviewStats($productId = null)
    {
        $match = ['moderation_status' => 'approved'];
        if ($productId) {
            $match['product_id'] = $productId;
        }

        $pipeline = [
            ['$match' => $match],
            [
                '$group' => [
                    '_id' => null,
                    'total_reviews' => ['$sum' => 1],
                    'average_rating' => ['$avg' => '$overall_rating'],
                    'total_helpful_votes' => ['$sum' => '$helpful_votes'],
                    'verified_purchases' => [
                        '$sum' => [
                            '$cond' => [
                                ['$eq' => ['$verified_purchase', true]],
                                1,
                                0
                            ]
                        ]
                    ]
                ]
            ]
        ];

        return static::raw(function($collection) use ($pipeline) {
            return $collection->aggregate($pipeline)->toArray();
        });
    }
}