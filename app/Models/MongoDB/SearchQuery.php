<?php

namespace App\Models\MongoDB;

use MongoDB\Laravel\Eloquent\Model;
use Carbon\Carbon;

/**
 * Search Query Analytics MongoDB Model
 * Demonstrates NoSQL CRUD operations for search analytics and optimization
 * 
 * This model captures and analyzes search behavior including:
 * - Query patterns and frequency
 * - Search result performance
 * - User search journey tracking
 * - Search optimization insights
 */
class SearchQuery extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'search_queries';
    
    protected $fillable = [
        'session_id',           // User session identifier
        'customer_id',          // Logged-in customer ID (nullable)
        'ip_address',           // For anonymous tracking
        'user_agent',           // Browser/device info
        'query_text',           // The actual search query
        'query_normalized',     // Cleaned/normalized version
        'filters_applied',      // Search filters used
        'sort_order',           // How results were sorted
        'results_count',        // Number of results returned
        'results_clicked',      // Array of clicked product IDs
        'first_click_position', // Position of first clicked result
        'time_to_first_click',  // Seconds to first click
        'query_refinements',    // Array of follow-up queries
        'search_completion_type', // completed, abandoned, refined
        'conversion_products',  // Products purchased from this search
        'search_metadata',      // Flexible field for additional tracking
        'geographic_data',      // Location info if available
        'device_info',          // Device type, OS, browser
        'referrer_source',      // How user arrived at search
        'search_context',       // Homepage, category, product page, etc.
        'query_language',       // Detected query language
        'typos_detected',       // Array of potential typos
        'suggestions_shown',    // Auto-complete suggestions displayed
        'suggestions_used',     // Which suggestions were clicked
        'no_results_fallback',  // If no results, what was shown
        'search_duration',      // Total time spent in search session
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'customer_id' => 'integer',
        'filters_applied' => 'array',
        'results_count' => 'integer',
        'results_clicked' => 'array',
        'first_click_position' => 'integer',
        'time_to_first_click' => 'float',
        'query_refinements' => 'array',
        'conversion_products' => 'array',
        'search_metadata' => 'array',
        'geographic_data' => 'array',
        'device_info' => 'array',
        'typos_detected' => 'array',
        'suggestions_shown' => 'array',
        'suggestions_used' => 'array',
        'no_results_fallback' => 'array',
        'search_duration' => 'float',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Record a new search query
     */
    public static function recordSearch($data)
    {
        // Normalize the query text
        $normalizedQuery = static::normalizeQuery($data['query_text'] ?? '');
        
        return static::create(array_merge($data, [
            'query_normalized' => $normalizedQuery,
            'created_at' => Carbon::now()
        ]));
    }

    /**
     * Update search with click data
     */
    public function recordClick($productId, $position, $timeToClick = null)
    {
        $clickedProducts = $this->results_clicked ?? [];
        $clickedProducts[] = [
            'product_id' => $productId,
            'position' => $position,
            'clicked_at' => Carbon::now(),
            'time_to_click' => $timeToClick
        ];

        $this->results_clicked = $clickedProducts;

        // Set first click data if this is the first click
        if (is_null($this->first_click_position)) {
            $this->first_click_position = $position;
            $this->time_to_first_click = $timeToClick;
        }

        return $this->save();
    }

    /**
     * Record search completion and conversion
     */
    public function recordCompletion($type, $conversionProducts = [])
    {
        $this->search_completion_type = $type;
        $this->conversion_products = $conversionProducts;
        $this->search_duration = Carbon::now()->diffInSeconds($this->created_at);
        
        return $this->save();
    }

    /**
     * Get popular search queries
     */
    public static function getPopularQueries($limit = 50, $dateRange = 30)
    {
        $startDate = Carbon::now()->subDays($dateRange);
        
        $pipeline = [
            [
                '$match' => [
                    'created_at' => ['$gte' => $startDate],
                    'query_normalized' => ['$ne' => '']
                ]
            ],
            [
                '$group' => [
                    '_id' => '$query_normalized',
                    'frequency' => ['$sum' => 1],
                    'avg_results_count' => ['$avg' => '$results_count'],
                    'click_through_rate' => [
                        '$avg' => [
                            '$cond' => [
                                ['$gt' => [['$size' => ['$ifNull' => ['$results_clicked', []]]], 0]],
                                1,
                                0
                            ]
                        ]
                    ],
                    'conversion_rate' => [
                        '$avg' => [
                            '$cond' => [
                                ['$gt' => [['$size' => ['$ifNull' => ['$conversion_products', []]]], 0]],
                                1,
                                0
                            ]
                        ]
                    ],
                    'avg_time_to_first_click' => ['$avg' => '$time_to_first_click']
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
     * Get search queries with no results
     */
    public static function getNoResultQueries($limit = 100, $dateRange = 7)
    {
        return static::where('results_count', 0)
            ->where('created_at', '>=', Carbon::now()->subDays($dateRange))
            ->select(['query_text', 'query_normalized', 'created_at'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get()
            ->groupBy('query_normalized')
            ->map(function($queries) {
                return [
                    'query' => $queries->first()->query_normalized,
                    'original_queries' => $queries->pluck('query_text')->unique()->values(),
                    'frequency' => $queries->count(),
                    'last_searched' => $queries->max('created_at')
                ];
            })
            ->sortByDesc('frequency')
            ->values();
    }

    /**
     * Get search performance metrics
     */
    public static function getSearchMetrics($dateRange = 30)
    {
        $startDate = Carbon::now()->subDays($dateRange);
        
        $pipeline = [
            [
                '$match' => [
                    'created_at' => ['$gte' => $startDate]
                ]
            ],
            [
                '$group' => [
                    '_id' => null,
                    'total_searches' => ['$sum' => 1],
                    'unique_queries' => ['$addToSet' => '$query_normalized'],
                    'avg_results_per_search' => ['$avg' => '$results_count'],
                    'zero_result_searches' => [
                        '$sum' => [
                            '$cond' => [['$eq' => ['$results_count', 0]], 1, 0]
                        ]
                    ],
                    'searches_with_clicks' => [
                        '$sum' => [
                            '$cond' => [
                                ['$gt' => [['$size' => ['$ifNull' => ['$results_clicked', []]]], 0]],
                                1,
                                0
                            ]
                        ]
                    ],
                    'searches_with_conversions' => [
                        '$sum' => [
                            '$cond' => [
                                ['$gt' => [['$size' => ['$ifNull' => ['$conversion_products', []]]], 0]],
                                1,
                                0
                            ]
                        ]
                    ],
                    'avg_search_duration' => ['$avg' => '$search_duration'],
                    'avg_time_to_first_click' => ['$avg' => '$time_to_first_click']
                ]
            ],
            [
                '$project' => [
                    'total_searches' => 1,
                    'unique_queries_count' => ['$size' => '$unique_queries'],
                    'avg_results_per_search' => ['$round' => ['$avg_results_per_search', 2]],
                    'zero_result_rate' => [
                        '$multiply' => [
                            ['$divide' => ['$zero_result_searches', '$total_searches']],
                            100
                        ]
                    ],
                    'click_through_rate' => [
                        '$multiply' => [
                            ['$divide' => ['$searches_with_clicks', '$total_searches']],
                            100
                        ]
                    ],
                    'conversion_rate' => [
                        '$multiply' => [
                            ['$divide' => ['$searches_with_conversions', '$total_searches']],
                            100
                        ]
                    ],
                    'avg_search_duration' => ['$round' => ['$avg_search_duration', 2]],
                    'avg_time_to_first_click' => ['$round' => ['$avg_time_to_first_click', 2]]
                ]
            ]
        ];

        return static::raw(function($collection) use ($pipeline) {
            return $collection->aggregate($pipeline)->toArray();
        });
    }

    /**
     * Get search trends over time
     */
    public static function getSearchTrends($dateRange = 30)
    {
        $startDate = Carbon::now()->subDays($dateRange);
        
        $pipeline = [
            [
                '$match' => [
                    'created_at' => ['$gte' => $startDate]
                ]
            ],
            [
                '$group' => [
                    '_id' => [
                        'year' => ['$year' => '$created_at'],
                        'month' => ['$month' => '$created_at'],
                        'day' => ['$dayOfMonth' => '$created_at']
                    ],
                    'total_searches' => ['$sum' => 1],
                    'unique_users' => ['$addToSet' => '$ip_address'],
                    'avg_results' => ['$avg' => '$results_count'],
                    'conversion_count' => [
                        '$sum' => [
                            '$cond' => [
                                ['$gt' => [['$size' => ['$ifNull' => ['$conversion_products', []]]], 0]],
                                1,
                                0
                            ]
                        ]
                    ]
                ]
            ],
            [
                '$project' => [
                    'date' => [
                        '$dateFromParts' => [
                            'year' => '$_id.year',
                            'month' => '$_id.month',
                            'day' => '$_id.day'
                        ]
                    ],
                    'total_searches' => 1,
                    'unique_users_count' => ['$size' => '$unique_users'],
                    'avg_results' => ['$round' => ['$avg_results', 2]],
                    'conversion_rate' => [
                        '$multiply' => [
                            ['$divide' => ['$conversion_count', '$total_searches']],
                            100
                        ]
                    ]
                ]
            ],
            [
                '$sort' => ['date' => 1]
            ]
        ];

        return static::raw(function($collection) use ($pipeline) {
            return $collection->aggregate($pipeline)->toArray();
        });
    }

    /**
     * Get auto-complete suggestions based on search history
     */
    public static function getAutocompleteSuggestions($partialQuery, $limit = 10)
    {
        $pipeline = [
            [
                '$match' => [
                    'query_normalized' => [
                        '$regex' => '^' . preg_quote(strtolower($partialQuery)),
                        '$options' => 'i'
                    ],
                    'results_count' => ['$gt' => 0]
                ]
            ],
            [
                '$group' => [
                    '_id' => '$query_normalized',
                    'frequency' => ['$sum' => 1],
                    'avg_results' => ['$avg' => '$results_count'],
                    'has_conversions' => [
                        '$max' => [
                            '$cond' => [
                                ['$gt' => [['$size' => ['$ifNull' => ['$conversion_products', []]]], 0]],
                                1,
                                0
                            ]
                        ]
                    ]
                ]
            ],
            [
                '$sort' => [
                    'has_conversions' => -1,
                    'frequency' => -1,
                    'avg_results' => -1
                ]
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
     * Normalize search query for consistency
     */
    protected static function normalizeQuery($query)
    {
        // Convert to lowercase
        $normalized = strtolower($query);
        
        // Remove extra whitespace
        $normalized = preg_replace('/\s+/', ' ', trim($normalized));
        
        // Remove special characters except spaces and hyphens
        $normalized = preg_replace('/[^a-z0-9\s\-]/', '', $normalized);
        
        return $normalized;
    }

    /**
     * Detect potential typos in search query
     */
    public static function detectTypos($query, $commonTerms = [])
    {
        // This is a simplified typo detection
        // In production, you might use more sophisticated algorithms
        $words = explode(' ', strtolower($query));
        $typos = [];
        
        foreach ($words as $word) {
            if (strlen($word) > 3) {
                // Check against common terms (could be product names, brands, etc.)
                foreach ($commonTerms as $term) {
                    $similarity = similar_text($word, $term, $percent);
                    if ($percent > 70 && $percent < 100) {
                        $typos[] = [
                            'original' => $word,
                            'suggestion' => $term,
                            'confidence' => $percent
                        ];
                    }
                }
            }
        }
        
        return $typos;
    }

    /**
     * Get search query insights for admin dashboard
     */
    public static function getSearchInsights($dateRange = 7)
    {
        $startDate = Carbon::now()->subDays($dateRange);
        
        return [
            'popular_queries' => static::getPopularQueries(10, $dateRange),
            'no_result_queries' => static::getNoResultQueries(10, $dateRange),
            'search_metrics' => static::getSearchMetrics($dateRange),
            'search_trends' => static::getSearchTrends($dateRange),
            'period' => [
                'start_date' => $startDate->format('Y-m-d'),
                'end_date' => Carbon::now()->format('Y-m-d'),
                'days' => $dateRange
            ]
        ];
    }
}