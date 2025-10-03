<?php

namespace App\Models\MongoDB;

use MongoDB\Laravel\Eloquent\Model;
use Carbon\Carbon;

/**
 * Product Analytics MongoDB Model
 * Demonstrates advanced NoSQL CRUD operations for product performance analytics
 * 
 * This model tracks comprehensive product metrics including:
 * - View patterns and user behavior
 * - Search performance and discoverability
 * - Conversion metrics and sales performance
 * - Real-time popularity scores
 */
class ProductAnalytics extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'product_analytics';
    
    protected $fillable = [
        'product_id',
        'date',                 // Date for daily analytics
        'views_count',          // Daily page views
        'unique_visitors',      // Unique users who viewed
        'view_duration_avg',    // Average time spent viewing (seconds)
        'bounce_rate',          // Percentage who left immediately
        'cart_additions',       // Times added to cart
        'wishlist_additions',   // Times added to wishlist
        'purchase_count',       // Actual purchases
        'search_appearances',   // Times appeared in search results
        'search_clicks',        // Times clicked from search
        'search_queries',       // Array of search terms that found this product
        'referrer_sources',     // Traffic sources (organic, direct, social, etc.)
        'device_breakdown',     // Desktop vs mobile vs tablet
        'geographic_data',      // Country/region view data
        'conversion_funnel',    // View -> Cart -> Purchase conversion rates
        'competitor_comparison', // Performance vs similar products
        'user_interactions',    // Clicks, scrolls, form submissions
        'price_change_impact',  // How price changes affected views/sales
        'seasonal_trends',      // Seasonal performance indicators
        'recommendation_stats', // How often recommended and clicked
        'social_shares',        // Social media share count
        'review_influence',     // Impact of reviews on views/purchases
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'product_id' => 'integer',
        'date' => 'date',
        'views_count' => 'integer',
        'unique_visitors' => 'integer',
        'view_duration_avg' => 'float',
        'bounce_rate' => 'float',
        'cart_additions' => 'integer',
        'wishlist_additions' => 'integer',
        'purchase_count' => 'integer',
        'search_appearances' => 'integer',
        'search_clicks' => 'integer',
        'search_queries' => 'array',
        'referrer_sources' => 'array',
        'device_breakdown' => 'array',
        'geographic_data' => 'array',
        'conversion_funnel' => 'array',
        'competitor_comparison' => 'array',
        'user_interactions' => 'array',
        'price_change_impact' => 'array',
        'seasonal_trends' => 'array',
        'recommendation_stats' => 'array',
        'social_shares' => 'array',
        'review_influence' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Record a product view with analytics data
     */
    public static function recordView($productId, $analyticsData = [])
    {
        $today = Carbon::today();
        
        // Find or create today's analytics record
        $analytics = static::firstOrNew([
            'product_id' => $productId,
            'date' => $today
        ]);

        // Increment view count
        $analytics->views_count = ($analytics->views_count ?? 0) + 1;

        // Update analytics data if provided
        if (isset($analyticsData['unique_visitor'])) {
            $analytics->unique_visitors = ($analytics->unique_visitors ?? 0) + 1;
        }

        if (isset($analyticsData['device'])) {
            $deviceData = $analytics->device_breakdown ?? [];
            $device = $analyticsData['device'];
            $deviceData[$device] = ($deviceData[$device] ?? 0) + 1;
            $analytics->device_breakdown = $deviceData;
        }

        if (isset($analyticsData['referrer'])) {
            $referrerData = $analytics->referrer_sources ?? [];
            $referrer = $analyticsData['referrer'];
            $referrerData[$referrer] = ($referrerData[$referrer] ?? 0) + 1;
            $analytics->referrer_sources = $referrerData;
        }

        return $analytics->save();
    }

    /**
     * Record cart addition
     */
    public static function recordCartAddition($productId)
    {
        $today = Carbon::today();
        
        $analytics = static::firstOrNew([
            'product_id' => $productId,
            'date' => $today
        ]);

        $analytics->cart_additions = ($analytics->cart_additions ?? 0) + 1;
        return $analytics->save();
    }

    /**
     * Record purchase
     */
    public static function recordPurchase($productId, $quantity = 1)
    {
        $today = Carbon::today();
        
        $analytics = static::firstOrNew([
            'product_id' => $productId,
            'date' => $today
        ]);

        $analytics->purchase_count = ($analytics->purchase_count ?? 0) + $quantity;
        return $analytics->save();
    }

    /**
     * Get product performance over date range
     */
    public static function getProductPerformance($productId, $startDate, $endDate)
    {
        return static::where('product_id', $productId)
            ->whereBetween('date', [$startDate, $endDate])
            ->orderBy('date', 'asc')
            ->get();
    }

    /**
     * Get top performing products by metric
     */
    public static function getTopProducts($metric = 'views_count', $limit = 10, $dateRange = 30)
    {
        $startDate = Carbon::now()->subDays($dateRange);
        
        $pipeline = [
            [
                '$match' => [
                    'date' => ['$gte' => $startDate]
                ]
            ],
            [
                '$group' => [
                    '_id' => '$product_id',
                    'total_metric' => ['$sum' => "\${$metric}"],
                    'avg_metric' => ['$avg' => "\${$metric}"],
                    'days_active' => ['$sum' => 1]
                ]
            ],
            [
                '$sort' => ['total_metric' => -1]
            ],
            [
                '$limit' => $limit
            ]
        ];

        return static::raw(function($collection) use ($pipeline) {
            return $collection->aggregate($pipeline)->toArray();
        });
    }

    /**
     * Get conversion funnel analysis
     */
    public static function getConversionFunnel($productId = null, $dateRange = 30)
    {
        $startDate = Carbon::now()->subDays($dateRange);
        
        $match = ['date' => ['$gte' => $startDate]];
        if ($productId) {
            $match['product_id'] = $productId;
        }

        $pipeline = [
            ['$match' => $match],
            [
                '$group' => [
                    '_id' => $productId ? '$product_id' : null,
                    'total_views' => ['$sum' => '$views_count'],
                    'total_cart_additions' => ['$sum' => '$cart_additions'],
                    'total_purchases' => ['$sum' => '$purchase_count'],
                    'unique_visitors' => ['$sum' => '$unique_visitors']
                ]
            ],
            [
                '$project' => [
                    'total_views' => 1,
                    'total_cart_additions' => 1,
                    'total_purchases' => 1,
                    'unique_visitors' => 1,
                    'view_to_cart_rate' => [
                        '$multiply' => [
                            ['$divide' => ['$total_cart_additions', '$total_views']],
                            100
                        ]
                    ],
                    'cart_to_purchase_rate' => [
                        '$multiply' => [
                            ['$divide' => ['$total_purchases', '$total_cart_additions']],
                            100
                        ]
                    ],
                    'overall_conversion_rate' => [
                        '$multiply' => [
                            ['$divide' => ['$total_purchases', '$total_views']],
                            100
                        ]
                    ]
                ]
            ]
        ];

        return static::raw(function($collection) use ($pipeline) {
            return $collection->aggregate($pipeline)->toArray();
        });
    }

    /**
     * Get trending searches that lead to this product
     */
    public static function getTrendingSearches($productId, $limit = 20)
    {
        $pipeline = [
            [
                '$match' => [
                    'product_id' => $productId,
                    'date' => ['$gte' => Carbon::now()->subDays(7)]
                ]
            ],
            [
                '$unwind' => '$search_queries'
            ],
            [
                '$group' => [
                    '_id' => '$search_queries',
                    'frequency' => ['$sum' => 1],
                    'avg_clicks' => ['$avg' => '$search_clicks']
                ]
            ],
            [
                '$sort' => ['frequency' => -1]
            ],
            [
                '$limit' => $limit
            ]
        ];

        return static::raw(function($collection) use ($pipeline) {
            return $collection->aggregate($pipeline)->toArray();
        });
    }

    /**
     * Get real-time popularity score
     */
    public static function getPopularityScore($productId)
    {
        $recent = static::where('product_id', $productId)
            ->where('date', '>=', Carbon::now()->subDays(7))
            ->get();

        if ($recent->isEmpty()) {
            return 0;
        }

        // Calculate weighted score based on recent activity
        $weights = [
            'views_count' => 1,
            'cart_additions' => 3,
            'purchase_count' => 10,
            'wishlist_additions' => 2
        ];

        $totalScore = 0;
        foreach ($recent as $day) {
            foreach ($weights as $metric => $weight) {
                $totalScore += ($day->{$metric} ?? 0) * $weight;
            }
        }

        return round($totalScore / $recent->count(), 2);
    }

    /**
     * Generate daily analytics report
     */
    public static function getDailyReport($date = null)
    {
        $date = $date ?? Carbon::today();
        
        $pipeline = [
            [
                '$match' => [
                    'date' => $date
                ]
            ],
            [
                '$group' => [
                    '_id' => null,
                    'total_views' => ['$sum' => '$views_count'],
                    'total_unique_visitors' => ['$sum' => '$unique_visitors'],
                    'total_cart_additions' => ['$sum' => '$cart_additions'],
                    'total_purchases' => ['$sum' => '$purchase_count'],
                    'total_products_viewed' => ['$sum' => 1],
                    'avg_bounce_rate' => ['$avg' => '$bounce_rate'],
                    'avg_view_duration' => ['$avg' => '$view_duration_avg']
                ]
            ]
        ];

        return static::raw(function($collection) use ($pipeline) {
            return $collection->aggregate($pipeline)->toArray();
        });
    }
}