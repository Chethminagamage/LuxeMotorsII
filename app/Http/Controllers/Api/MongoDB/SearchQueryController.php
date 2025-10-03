<?php

namespace App\Http\Controllers\Api\MongoDB;

use App\Http\Controllers\Controller;
use App\Models\MongoDB\SearchQuery;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

/**
 * Search Query Analytics MongoDB API Controller
 * Demonstrates NoSQL CRUD operations for search analytics
 * 
 * API Endpoints:
 * GET    /api/v1/mongodb/search-queries           - List search queries with analytics
 * POST   /api/v1/mongodb/search-queries           - Record new search query
 * GET    /api/v1/mongodb/search-queries/{id}      - Show specific search query
 * PUT    /api/v1/mongodb/search-queries/{id}      - Update search query (e.g., add click data)
 * DELETE /api/v1/mongodb/search-queries/{id}      - Delete search query record
 * 
 * Analytics endpoints:
 * GET    /api/v1/mongodb/search-queries/popular   - Get popular search queries
 * GET    /api/v1/mongodb/search-queries/no-results - Get queries with no results
 * GET    /api/v1/mongodb/search-queries/metrics   - Get search performance metrics
 * GET    /api/v1/mongodb/search-queries/autocomplete - Get autocomplete suggestions
 */
class SearchQueryController extends Controller
{
    /**
     * Display a listing of search queries with analytics
     * GET /api/v1/mongodb/search-queries
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'date_from' => 'sometimes|date',
                'date_to' => 'sometimes|date|after_or_equal:date_from',
                'customer_id' => 'sometimes|integer',
                'session_id' => 'sometimes|string',
                'has_results' => 'sometimes|boolean',
                'has_clicks' => 'sometimes|boolean',
                'per_page' => 'sometimes|integer|min:1|max:100',
                'sort_by' => 'sometimes|string|in:created_at,results_count,time_to_first_click',
                'sort_order' => 'sometimes|string|in:asc,desc'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation error',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Build query
            $query = SearchQuery::query();

            // Apply date filters
            if ($request->has('date_from')) {
                $query->where('created_at', '>=', Carbon::parse($request->date_from));
            }
            if ($request->has('date_to')) {
                $query->where('created_at', '<=', Carbon::parse($request->date_to));
            }

            // Apply other filters
            if ($request->has('customer_id')) {
                $query->where('customer_id', $request->customer_id);
            }
            if ($request->has('session_id')) {
                $query->where('session_id', $request->session_id);
            }
            if ($request->has('has_results')) {
                if ($request->boolean('has_results')) {
                    $query->where('results_count', '>', 0);
                } else {
                    $query->where('results_count', 0);
                }
            }
            if ($request->has('has_clicks')) {
                if ($request->boolean('has_clicks')) {
                    $query->whereNotNull('results_clicked')
                          ->where('results_clicked', '!=', []);
                } else {
                    $query->where(function($q) {
                        $q->whereNull('results_clicked')
                          ->orWhere('results_clicked', []);
                    });
                }
            }

            // Apply sorting
            $sortBy = $request->get('sort_by', 'created_at');
            $sortOrder = $request->get('sort_order', 'desc');
            $query->orderBy($sortBy, $sortOrder);

            // Paginate
            $perPage = $request->get('per_page', 20);
            $queries = $query->paginate($perPage);

            return response()->json([
                'success' => true,
                'message' => 'Search queries retrieved successfully',
                'data' => [
                    'queries' => $queries->items(),
                    'pagination' => [
                        'current_page' => $queries->currentPage(),
                        'last_page' => $queries->lastPage(),
                        'per_page' => $queries->perPage(),
                        'total' => $queries->total(),
                    ]
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve search queries',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Record a new search query
     * POST /api/v1/mongodb/search-queries
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'session_id' => 'required|string|max:255',
                'customer_id' => 'sometimes|integer',
                'ip_address' => 'required|ip',
                'user_agent' => 'required|string|max:1000',
                'query_text' => 'required|string|max:500',
                'filters_applied' => 'sometimes|array',
                'sort_order' => 'sometimes|string|max:50',
                'results_count' => 'required|integer|min:0',
                'search_context' => 'sometimes|string|max:100',
                'referrer_source' => 'sometimes|string|max:255',
                'device_info' => 'sometimes|array'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation error',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Record the search
            $searchData = $validator->validated();
            $searchQuery = SearchQuery::recordSearch($searchData);

            return response()->json([
                'success' => true,
                'message' => 'Search query recorded successfully',
                'data' => $searchQuery
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to record search query',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified search query
     * GET /api/v1/mongodb/search-queries/{id}
     */
    public function show(string $id): JsonResponse
    {
        try {
            $searchQuery = SearchQuery::find($id);

            if (!$searchQuery) {
                return response()->json([
                    'success' => false,
                    'message' => 'Search query not found'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Search query retrieved successfully',
                'data' => $searchQuery
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve search query',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified search query (e.g., add click data)
     * PUT /api/v1/mongodb/search-queries/{id}
     */
    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $searchQuery = SearchQuery::find($id);

            if (!$searchQuery) {
                return response()->json([
                    'success' => false,
                    'message' => 'Search query not found'
                ], 404);
            }

            $validator = Validator::make($request->all(), [
                'product_click' => 'sometimes|array',
                'product_click.product_id' => 'required_with:product_click|integer',
                'product_click.position' => 'required_with:product_click|integer|min:1',
                'product_click.time_to_click' => 'sometimes|numeric|min:0',
                'completion_type' => 'sometimes|string|in:completed,abandoned,refined',
                'conversion_products' => 'sometimes|array',
                'conversion_products.*' => 'integer',
                'query_refinements' => 'sometimes|array',
                'search_duration' => 'sometimes|numeric|min:0'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation error',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Handle product click
            if ($request->has('product_click')) {
                $click = $request->product_click;
                $searchQuery->recordClick(
                    $click['product_id'],
                    $click['position'],
                    $click['time_to_click'] ?? null
                );
            }

            // Handle completion
            if ($request->has('completion_type')) {
                $conversionProducts = $request->get('conversion_products', []);
                $searchQuery->recordCompletion($request->completion_type, $conversionProducts);
            }

            // Handle other updates
            $updateData = $request->only(['query_refinements', 'search_duration']);
            if (!empty($updateData)) {
                $updateData['updated_at'] = Carbon::now();
                $searchQuery->update($updateData);
            }

            return response()->json([
                'success' => true,
                'message' => 'Search query updated successfully',
                'data' => $searchQuery->fresh()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update search query',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified search query
     * DELETE /api/v1/mongodb/search-queries/{id}
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $searchQuery = SearchQuery::find($id);

            if (!$searchQuery) {
                return response()->json([
                    'success' => false,
                    'message' => 'Search query not found'
                ], 404);
            }

            $searchQuery->delete();

            return response()->json([
                'success' => true,
                'message' => 'Search query deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete search query',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get popular search queries
     * GET /api/v1/mongodb/search-queries/popular
     */
    public function getPopularQueries(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'limit' => 'sometimes|integer|min:1|max:100',
                'date_range' => 'sometimes|integer|min:1|max:365'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation error',
                    'errors' => $validator->errors()
                ], 422);
            }

            $limit = $request->get('limit', 50);
            $dateRange = $request->get('date_range', 30);

            $popularQueries = SearchQuery::getPopularQueries($limit, $dateRange);

            return response()->json([
                'success' => true,
                'message' => 'Popular queries retrieved successfully',
                'data' => [
                    'queries' => $popularQueries,
                    'limit' => $limit,
                    'date_range_days' => $dateRange
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve popular queries',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get search queries with no results
     * GET /api/v1/mongodb/search-queries/no-results
     */
    public function getNoResultQueries(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'limit' => 'sometimes|integer|min:1|max:200',
                'date_range' => 'sometimes|integer|min:1|max:90'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation error',
                    'errors' => $validator->errors()
                ], 422);
            }

            $limit = $request->get('limit', 100);
            $dateRange = $request->get('date_range', 7);

            $noResultQueries = SearchQuery::getNoResultQueries($limit, $dateRange);

            return response()->json([
                'success' => true,
                'message' => 'No-result queries retrieved successfully',
                'data' => [
                    'queries' => $noResultQueries,
                    'total_unique_queries' => $noResultQueries->count(),
                    'date_range_days' => $dateRange
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve no-result queries',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get search performance metrics
     * GET /api/v1/mongodb/search-queries/metrics
     */
    public function getSearchMetrics(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'date_range' => 'sometimes|integer|min:1|max:365'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation error',
                    'errors' => $validator->errors()
                ], 422);
            }

            $dateRange = $request->get('date_range', 30);

            $metrics = SearchQuery::getSearchMetrics($dateRange);
            $trends = SearchQuery::getSearchTrends($dateRange);

            return response()->json([
                'success' => true,
                'message' => 'Search metrics retrieved successfully',
                'data' => [
                    'metrics' => $metrics[0] ?? [],
                    'trends' => $trends,
                    'date_range_days' => $dateRange
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve search metrics',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get autocomplete suggestions
     * GET /api/v1/mongodb/search-queries/autocomplete
     */
    public function getAutocompleteSuggestions(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'q' => 'required|string|min:1|max:100',
                'limit' => 'sometimes|integer|min:1|max:20'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation error',
                    'errors' => $validator->errors()
                ], 422);
            }

            $partialQuery = $request->q;
            $limit = $request->get('limit', 10);

            $suggestions = SearchQuery::getAutocompleteSuggestions($partialQuery, $limit);

            return response()->json([
                'success' => true,
                'message' => 'Autocomplete suggestions retrieved successfully',
                'data' => [
                    'query' => $partialQuery,
                    'suggestions' => $suggestions
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve autocomplete suggestions',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get comprehensive search insights for admin dashboard
     * GET /api/v1/mongodb/search-queries/insights
     */
    public function getSearchInsights(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'date_range' => 'sometimes|integer|min:1|max:90'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation error',
                    'errors' => $validator->errors()
                ], 422);
            }

            $dateRange = $request->get('date_range', 7);

            $insights = SearchQuery::getSearchInsights($dateRange);

            return response()->json([
                'success' => true,
                'message' => 'Search insights retrieved successfully',
                'data' => $insights
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve search insights',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}