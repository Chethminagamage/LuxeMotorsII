<?php

namespace App\Http\Controllers\Api\MongoDB;

use App\Http\Controllers\Controller;
use App\Models\MongoDB\ProductReview;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

/**
 * Product Reviews MongoDB API Controller
 * Demonstrates full CRUD operations for NoSQL database
 * 
 * API Endpoints:
 * GET    /api/v1/mongodb/reviews              - List reviews with filters
 * POST   /api/v1/mongodb/reviews              - Create new review
 * GET    /api/v1/mongodb/reviews/{id}         - Show specific review
 * PUT    /api/v1/mongodb/reviews/{id}         - Update review
 * DELETE /api/v1/mongodb/reviews/{id}         - Delete review
 * 
 * Additional endpoints for analytics:
 * GET    /api/v1/mongodb/reviews/product/{id} - Get reviews for specific product
 * GET    /api/v1/mongodb/reviews/analytics    - Get review analytics
 * POST   /api/v1/mongodb/reviews/{id}/helpful - Mark review as helpful
 */
class ProductReviewController extends Controller
{
    /**
     * Display a listing of reviews with advanced filtering
     * GET /api/v1/mongodb/reviews
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'product_id' => 'sometimes|integer',
                'customer_id' => 'sometimes|integer',
                'rating_min' => 'sometimes|numeric|min:1|max:5',
                'rating_max' => 'sometimes|numeric|min:1|max:5',
                'verified_only' => 'sometimes|boolean',
                'sort_by' => 'sometimes|string|in:created_at,overall_rating,helpful_votes',
                'sort_order' => 'sometimes|string|in:asc,desc',
                'per_page' => 'sometimes|integer|min:1|max:100',
                'search' => 'sometimes|string|max:255'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation error',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Start with base query
            $query = ProductReview::query();

            // Apply filters
            if ($request->has('product_id')) {
                $query->where('product_id', $request->product_id);
            }

            if ($request->has('customer_id')) {
                $query->where('customer_id', $request->customer_id);
            }

            if ($request->has('rating_min') || $request->has('rating_max')) {
                $ratingMin = $request->get('rating_min', 1);
                $ratingMax = $request->get('rating_max', 5);
                $query->whereBetween('overall_rating', [$ratingMin, $ratingMax]);
            }

            if ($request->boolean('verified_only')) {
                $query->where('verified_purchase', true);
            }

            // Apply search
            if ($request->has('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('review_title', 'like', "%{$search}%")
                      ->orWhere('review_text', 'like', "%{$search}%");
                });
            }

            // Only show approved reviews
            $query->where('moderation_status', 'approved');

            // Apply sorting
            $sortBy = $request->get('sort_by', 'created_at');
            $sortOrder = $request->get('sort_order', 'desc');
            $query->orderBy($sortBy, $sortOrder);

            // Paginate results
            $perPage = $request->get('per_page', 15);
            $reviews = $query->paginate($perPage);

            return response()->json([
                'success' => true,
                'message' => 'Reviews retrieved successfully',
                'data' => [
                    'reviews' => $reviews->items(),
                    'pagination' => [
                        'current_page' => $reviews->currentPage(),
                        'last_page' => $reviews->lastPage(),
                        'per_page' => $reviews->perPage(),
                        'total' => $reviews->total(),
                    ]
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve reviews',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created review
     * POST /api/v1/mongodb/reviews
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'product_id' => 'required|integer|exists:products,id',
                'customer_id' => 'required|integer',
                'customer_name' => 'required|string|max:255',
                'customer_email' => 'required|email|max:255',
                'review_title' => 'required|string|max:255',
                'review_text' => 'required|string|max:5000',
                'overall_rating' => 'required|numeric|min:1|max:5',
                'rating_breakdown' => 'sometimes|array',
                'rating_breakdown.performance' => 'sometimes|numeric|min:1|max:5',
                'rating_breakdown.design' => 'sometimes|numeric|min:1|max:5',
                'rating_breakdown.value' => 'sometimes|numeric|min:1|max:5',
                'rating_breakdown.comfort' => 'sometimes|numeric|min:1|max:5',
                'verified_purchase' => 'sometimes|boolean',
                'review_images' => 'sometimes|array|max:5',
                'review_images.*' => 'string|url'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation error',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Create review data
            $reviewData = $validator->validated();
            $reviewData['moderation_status'] = 'pending'; // Default to pending
            $reviewData['helpful_votes'] = 0;
            $reviewData['total_votes'] = 0;
            $reviewData['spam_score'] = 0.0;
            $reviewData['created_at'] = Carbon::now();
            $reviewData['updated_at'] = Carbon::now();

            // Create the review
            $review = ProductReview::create($reviewData);

            return response()->json([
                'success' => true,
                'message' => 'Review created successfully',
                'data' => $review
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create review',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified review
     * GET /api/v1/mongodb/reviews/{id}
     */
    public function show(string $id): JsonResponse
    {
        try {
            $review = ProductReview::find($id);

            if (!$review) {
                return response()->json([
                    'success' => false,
                    'message' => 'Review not found'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Review retrieved successfully',
                'data' => $review
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve review',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified review
     * PUT /api/v1/mongodb/reviews/{id}
     */
    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $review = ProductReview::find($id);

            if (!$review) {
                return response()->json([
                    'success' => false,
                    'message' => 'Review not found'
                ], 404);
            }

            $validator = Validator::make($request->all(), [
                'review_title' => 'sometimes|string|max:255',
                'review_text' => 'sometimes|string|max:5000',
                'overall_rating' => 'sometimes|numeric|min:1|max:5',
                'rating_breakdown' => 'sometimes|array',
                'rating_breakdown.performance' => 'sometimes|numeric|min:1|max:5',
                'rating_breakdown.design' => 'sometimes|numeric|min:1|max:5',
                'rating_breakdown.value' => 'sometimes|numeric|min:1|max:5',
                'rating_breakdown.comfort' => 'sometimes|numeric|min:1|max:5',
                'review_images' => 'sometimes|array|max:5',
                'review_images.*' => 'string|url',
                'moderation_status' => 'sometimes|string|in:pending,approved,rejected'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation error',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Update review
            $updateData = $validator->validated();
            $updateData['updated_at'] = Carbon::now();

            $review->update($updateData);

            return response()->json([
                'success' => true,
                'message' => 'Review updated successfully',
                'data' => $review->fresh()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update review',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified review
     * DELETE /api/v1/mongodb/reviews/{id}
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $review = ProductReview::find($id);

            if (!$review) {
                return response()->json([
                    'success' => false,
                    'message' => 'Review not found'
                ], 404);
            }

            $review->delete();

            return response()->json([
                'success' => true,
                'message' => 'Review deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete review',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get reviews for a specific product with analytics
     * GET /api/v1/mongodb/reviews/product/{productId}
     */
    public function getProductReviews(Request $request, int $productId): JsonResponse
    {
        try {
            $limit = $request->get('limit', 10);
            $sortBy = $request->get('sort_by', 'created_at');
            $sortOrder = $request->get('sort_order', 'desc');

            // Get reviews
            $reviews = ProductReview::getByProduct($productId, $limit, $sortBy, $sortOrder);

            // Get analytics
            $averageRating = ProductReview::getProductAverageRating($productId);
            $ratingDistribution = ProductReview::getProductRatingDistribution($productId);

            return response()->json([
                'success' => true,
                'message' => 'Product reviews retrieved successfully',
                'data' => [
                    'reviews' => $reviews,
                    'analytics' => [
                        'average_rating' => round($averageRating, 2),
                        'total_reviews' => $reviews->count(),
                        'rating_distribution' => $ratingDistribution
                    ]
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve product reviews',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get review analytics and insights
     * GET /api/v1/mongodb/reviews/analytics
     */
    public function getAnalytics(Request $request): JsonResponse
    {
        try {
            $productId = $request->get('product_id');

            // Get review statistics
            $stats = ProductReview::getReviewStats($productId);

            // Get trending reviews
            $trendingReviews = ProductReview::getTrendingReviews(10);

            return response()->json([
                'success' => true,
                'message' => 'Review analytics retrieved successfully',
                'data' => [
                    'statistics' => $stats[0] ?? [],
                    'trending_reviews' => $trendingReviews,
                    'generated_at' => Carbon::now()
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve review analytics',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mark review as helpful
     * POST /api/v1/mongodb/reviews/{id}/helpful
     */
    public function markHelpful(string $id): JsonResponse
    {
        try {
            $review = ProductReview::find($id);

            if (!$review) {
                return response()->json([
                    'success' => false,
                    'message' => 'Review not found'
                ], 404);
            }

            $review->addHelpfulVote();

            return response()->json([
                'success' => true,
                'message' => 'Review marked as helpful',
                'data' => [
                    'helpful_votes' => $review->helpful_votes,
                    'total_votes' => $review->total_votes
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to mark review as helpful',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search reviews across all products
     * POST /api/v1/mongodb/reviews/search
     */
    public function search(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'query' => 'required|string|min:2|max:255',
                'limit' => 'sometimes|integer|min:1|max:50'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation error',
                    'errors' => $validator->errors()
                ], 422);
            }

            $query = $request->query;
            $limit = $request->get('limit', 20);

            $reviews = ProductReview::searchReviews($query, $limit);

            return response()->json([
                'success' => true,
                'message' => 'Search results retrieved successfully',
                'data' => [
                    'query' => $query,
                    'results_count' => $reviews->count(),
                    'reviews' => $reviews
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Search failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}