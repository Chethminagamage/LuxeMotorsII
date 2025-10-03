<?php

namespace App\Http\Controllers\Api\MongoDB;

use App\Http\Controllers\Controller;
use App\Models\MongoDB\ProductAnalytics;
use App\Models\MongoDB\SearchQuery;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

/**
 * Product Analytics MongoDB API Controller
 * Demonstrates advanced NoSQL CRUD operations for analytics
 * 
 * API Endpoints:
 * GET    /api/v1/mongodb/analytics              - Get analytics overview
 * POST   /api/v1/mongodb/analytics/view        - Record product view
 * POST   /api/v1/mongodb/analytics/cart        - Record cart addition
 * POST   /api/v1/mongodb/analytics/purchase    - Record purchase
 * GET    /api/v1/mongodb/analytics/product/{id} - Get product-specific analytics
 * GET    /api/v1/mongodb/analytics/top-products - Get top performing products
 * GET    /api/v1/mongodb/analytics/conversion  - Get conversion funnel data
 * PUT    /api/v1/mongodb/analytics/{id}        - Update analytics record
 * DELETE /api/v1/mongodb/analytics/{id}        - Delete analytics record
 */
class ProductAnalyticsController extends Controller
{
    /**
     * Get analytics overview with dashboard metrics
     * GET /api/v1/mongodb/analytics
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $dateRange = $request->get('date_range', 30);
            $productId = $request->get('product_id');

            // Get daily report for today
            $dailyReport = ProductAnalytics::getDailyReport();

            // Get conversion funnel
            $conversionFunnel = ProductAnalytics::getConversionFunnel($productId, $dateRange);

            // Get top products
            $topProducts = ProductAnalytics::getTopProducts('views_count', 10, $dateRange);

            return response()->json([
                'success' => true,
                'message' => 'Analytics retrieved successfully',
                'data' => [
                    'daily_report' => $dailyReport[0] ?? [],
                    'conversion_funnel' => $conversionFunnel[0] ?? [],
                    'top_products' => $topProducts,
                    'date_range' => $dateRange,
                    'generated_at' => Carbon::now()
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve analytics',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Record a product view with analytics data
     * POST /api/v1/mongodb/analytics/view
     */
    public function recordView(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'product_id' => 'required|integer|exists:products,id',
                'unique_visitor' => 'sometimes|boolean',
                'device' => 'sometimes|string|in:desktop,mobile,tablet',
                'referrer' => 'sometimes|string|max:255',
                'user_agent' => 'sometimes|string|max:500',
                'ip_address' => 'sometimes|ip'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation error',
                    'errors' => $validator->errors()
                ], 422);
            }

            $productId = $request->product_id;
            $analyticsData = $request->only(['unique_visitor', 'device', 'referrer', 'user_agent', 'ip_address']);

            // Record the view
            $result = ProductAnalytics::recordView($productId, $analyticsData);

            return response()->json([
                'success' => true,
                'message' => 'Product view recorded successfully',
                'data' => [
                    'product_id' => $productId,
                    'recorded' => $result,
                    'timestamp' => Carbon::now()
                ]
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to record product view',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Record cart addition
     * POST /api/v1/mongodb/analytics/cart
     */
    public function recordCartAddition(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'product_id' => 'required|integer|exists:products,id',
                'quantity' => 'sometimes|integer|min:1'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation error',
                    'errors' => $validator->errors()
                ], 422);
            }

            $result = ProductAnalytics::recordCartAddition($request->product_id);

            return response()->json([
                'success' => true,
                'message' => 'Cart addition recorded successfully',
                'data' => [
                    'product_id' => $request->product_id,
                    'recorded' => $result,
                    'timestamp' => Carbon::now()
                ]
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to record cart addition',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Record purchase
     * POST /api/v1/mongodb/analytics/purchase
     */
    public function recordPurchase(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'product_id' => 'required|integer|exists:products,id',
                'quantity' => 'sometimes|integer|min:1',
                'order_id' => 'sometimes|integer',
                'customer_id' => 'sometimes|integer'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation error',
                    'errors' => $validator->errors()
                ], 422);
            }

            $quantity = $request->get('quantity', 1);
            $result = ProductAnalytics::recordPurchase($request->product_id, $quantity);

            return response()->json([
                'success' => true,
                'message' => 'Purchase recorded successfully',
                'data' => [
                    'product_id' => $request->product_id,
                    'quantity' => $quantity,
                    'recorded' => $result,
                    'timestamp' => Carbon::now()
                ]
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to record purchase',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get analytics for a specific product
     * GET /api/v1/mongodb/analytics/product/{productId}
     */
    public function getProductAnalytics(Request $request, int $productId): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'start_date' => 'sometimes|date',
                'end_date' => 'sometimes|date|after_or_equal:start_date',
                'date_range' => 'sometimes|integer|min:1|max:365'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation error',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Determine date range
            if ($request->has('start_date') && $request->has('end_date')) {
                $startDate = Carbon::parse($request->start_date);
                $endDate = Carbon::parse($request->end_date);
            } else {
                $dateRange = $request->get('date_range', 30);
                $startDate = Carbon::now()->subDays($dateRange);
                $endDate = Carbon::now();
            }

            // Get product performance
            $performance = ProductAnalytics::getProductPerformance($productId, $startDate, $endDate);

            // Get conversion funnel for this product
            $conversionFunnel = ProductAnalytics::getConversionFunnel($productId, $startDate->diffInDays($endDate));

            // Get popularity score
            $popularityScore = ProductAnalytics::getPopularityScore($productId);

            // Get trending searches for this product
            $trendingSearches = ProductAnalytics::getTrendingSearches($productId, 10);

            return response()->json([
                'success' => true,
                'message' => 'Product analytics retrieved successfully',
                'data' => [
                    'product_id' => $productId,
                    'date_range' => [
                        'start_date' => $startDate->format('Y-m-d'),
                        'end_date' => $endDate->format('Y-m-d')
                    ],
                    'daily_performance' => $performance,
                    'conversion_funnel' => $conversionFunnel[0] ?? [],
                    'popularity_score' => $popularityScore,
                    'trending_searches' => $trendingSearches,
                    'summary' => [
                        'total_days' => $performance->count(),
                        'total_views' => $performance->sum('views_count'),
                        'total_cart_additions' => $performance->sum('cart_additions'),
                        'total_purchases' => $performance->sum('purchase_count'),
                        'avg_daily_views' => $performance->avg('views_count')
                    ]
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve product analytics',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get top performing products
     * GET /api/v1/mongodb/analytics/top-products
     */
    public function getTopProducts(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'metric' => 'sometimes|string|in:views_count,cart_additions,purchase_count,unique_visitors',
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

            $metric = $request->get('metric', 'views_count');
            $limit = $request->get('limit', 20);
            $dateRange = $request->get('date_range', 30);

            $topProducts = ProductAnalytics::getTopProducts($metric, $limit, $dateRange);

            return response()->json([
                'success' => true,
                'message' => 'Top products retrieved successfully',
                'data' => [
                    'metric' => $metric,
                    'limit' => $limit,
                    'date_range_days' => $dateRange,
                    'products' => $topProducts
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve top products',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get conversion funnel analytics
     * GET /api/v1/mongodb/analytics/conversion
     */
    public function getConversionFunnel(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'product_id' => 'sometimes|integer|exists:products,id',
                'date_range' => 'sometimes|integer|min:1|max:365'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation error',
                    'errors' => $validator->errors()
                ], 422);
            }

            $productId = $request->get('product_id');
            $dateRange = $request->get('date_range', 30);

            $conversionFunnel = ProductAnalytics::getConversionFunnel($productId, $dateRange);

            return response()->json([
                'success' => true,
                'message' => 'Conversion funnel retrieved successfully',
                'data' => [
                    'product_id' => $productId,
                    'date_range_days' => $dateRange,
                    'conversion_data' => $conversionFunnel[0] ?? []
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve conversion funnel',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update analytics record (for data correction)
     * PUT /api/v1/mongodb/analytics/{id}
     */
    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $analytics = ProductAnalytics::find($id);

            if (!$analytics) {
                return response()->json([
                    'success' => false,
                    'message' => 'Analytics record not found'
                ], 404);
            }

            $validator = Validator::make($request->all(), [
                'views_count' => 'sometimes|integer|min:0',
                'unique_visitors' => 'sometimes|integer|min:0',
                'cart_additions' => 'sometimes|integer|min:0',
                'purchase_count' => 'sometimes|integer|min:0',
                'bounce_rate' => 'sometimes|numeric|min:0|max:100',
                'view_duration_avg' => 'sometimes|numeric|min:0'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation error',
                    'errors' => $validator->errors()
                ], 422);
            }

            $updateData = $validator->validated();
            $updateData['updated_at'] = Carbon::now();

            $analytics->update($updateData);

            return response()->json([
                'success' => true,
                'message' => 'Analytics record updated successfully',
                'data' => $analytics->fresh()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update analytics record',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete analytics record
     * DELETE /api/v1/mongodb/analytics/{id}
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $analytics = ProductAnalytics::find($id);

            if (!$analytics) {
                return response()->json([
                    'success' => false,
                    'message' => 'Analytics record not found'
                ], 404);
            }

            $analytics->delete();

            return response()->json([
                'success' => true,
                'message' => 'Analytics record deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete analytics record',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}