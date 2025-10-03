<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MongoDB\Product as MongoProduct;
use App\Models\MongoDB\ProductReview;
use App\Models\MongoDB\SearchQuery;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class MongoProductController extends Controller
{
    /**
     * Display a listing of products from MongoDB
     */
    public function index(Request $request)
    {
        try {
            $query = MongoProduct::query();
            
            // Search functionality
            if ($request->has('search')) {
                $searchTerm = $request->get('search');
                
                // Log search query for analytics
                SearchQuery::create([
                    'query' => $searchTerm,
                    'user_ip' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'timestamp' => Carbon::now()
                ]);
                
                $query->where(function($q) use ($searchTerm) {
                    $q->where('name', 'like', "%{$searchTerm}%")
                      ->orWhere('brand', 'like', "%{$searchTerm}%")
                      ->orWhere('model', 'like', "%{$searchTerm}%")
                      ->orWhere('description', 'like', "%{$searchTerm}%");
                });
            }
            
            // Filters
            if ($request->has('brand')) {
                $query->where('brand', $request->get('brand'));
            }
            
            if ($request->has('condition')) {
                $query->where('condition', $request->get('condition'));
            }
            
            if ($request->has('fuel_type')) {
                $query->where('fuel_type', $request->get('fuel_type'));
            }
            
            if ($request->has('transmission')) {
                $query->where('transmission', $request->get('transmission'));
            }
            
            // Price range (in cents)
            if ($request->has('min_price')) {
                $query->where('price', '>=', $request->get('min_price') * 100);
            }
            
            if ($request->has('max_price')) {
                $query->where('price', '<=', $request->get('max_price') * 100);
            }
            
            // Year range
            if ($request->has('min_year')) {
                $query->where('year', '>=', $request->get('min_year'));
            }
            
            if ($request->has('max_year')) {
                $query->where('year', '<=', $request->get('max_year'));
            }
            
            // Sorting
            $sortBy = $request->get('sort_by', 'created_at');
            $sortOrder = $request->get('sort_order', 'desc');
            
            switch ($sortBy) {
                case 'price_low_high':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_high_low':
                    $query->orderBy('price', 'desc');
                    break;
                case 'year_new_old':
                    $query->orderBy('year', 'desc');
                    break;
                case 'year_old_new':
                    $query->orderBy('year', 'asc');
                    break;
                case 'popularity':
                    $query->orderBy('popularity_score', 'desc');
                    break;
                default:
                    $query->orderBy($sortBy, $sortOrder);
                    break;
            }
            
            // Pagination
            $perPage = min($request->get('per_page', 12), 50); // Max 50 items
            $products = $query->paginate($perPage);
            
            // Transform data for API response
            $transformedProducts = $products->getCollection()->map(function ($product) {
                return $this->transformProduct($product);
            });
            
            return response()->json([
                'success' => true,
                'data' => $transformedProducts,
                'pagination' => [
                    'current_page' => $products->currentPage(),
                    'per_page' => $products->perPage(),
                    'total' => $products->total(),
                    'last_page' => $products->lastPage(),
                    'has_more_pages' => $products->hasMorePages()
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Display the specified product
     */
    public function show($id, Request $request)
    {
        try {
            $product = MongoProduct::findOrFail($id);
            
            // Increment view count
            $product->increment('view_count');
            $product->popularity_score = $product->calculatePopularityScore();
            $product->save();
            
            // Load reviews
            $reviews = ProductReview::where('product_id', $id)
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();
            
            $productData = $this->transformProduct($product, true);
            $productData['reviews'] = $reviews->map(function ($review) {
                return [
                    'id' => $review->_id,
                    'customer_name' => $review->customer_name,
                    'rating' => $review->rating,
                    'title' => $review->title,
                    'comment' => $review->comment,
                    'verified_purchase' => $review->verified_purchase,
                    'created_at' => $review->created_at->toISOString()
                ];
            });
            
            return response()->json([
                'success' => true,
                'data' => $productData
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Product not found'
            ], 404);
        }
    }
    
    /**
     * Get featured/popular products
     */
    public function featured(Request $request)
    {
        try {
            $limit = min($request->get('limit', 8), 20);
            
            $products = MongoProduct::where('is_featured', true)
                ->orWhere('popularity_score', '>', 0.7)
                ->orderBy('popularity_score', 'desc')
                ->limit($limit)
                ->get();
            
            $transformedProducts = $products->map(function ($product) {
                return $this->transformProduct($product);
            });
            
            return response()->json([
                'success' => true,
                'data' => $transformedProducts
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get product recommendations
     */
    public function recommendations($id, Request $request)
    {
        try {
            $product = MongoProduct::findOrFail($id);
            $limit = min($request->get('limit', 4), 10);
            
            // Find similar products by brand, year range, or price range
            $recommendations = MongoProduct::where('_id', '!=', $id)
                ->where(function($query) use ($product) {
                    $query->where('brand', $product->brand)
                          ->orWhereBetween('year', [$product->year - 2, $product->year + 2])
                          ->orWhereBetween('price', [$product->price * 0.8, $product->price * 1.2]);
                })
                ->orderBy('popularity_score', 'desc')
                ->limit($limit)
                ->get();
            
            $transformedRecommendations = $recommendations->map(function ($product) {
                return $this->transformProduct($product);
            });
            
            return response()->json([
                'success' => true,
                'data' => $transformedRecommendations
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Product not found'
            ], 404);
        }
    }
    
    /**
     * Get product brands and filters
     */
    public function filters()
    {
        try {
            $brands = MongoProduct::distinct('brand')->sort()->values()->all();
            $fuelTypes = MongoProduct::distinct('fuel_type')->sort()->values()->all();
            $transmissions = MongoProduct::distinct('transmission')->sort()->values()->all();
            $conditions = MongoProduct::distinct('condition')->sort()->values()->all();
            
            $priceRange = MongoProduct::selectRaw('MIN(price) as min_price, MAX(price) as max_price')->first();
            $yearRange = MongoProduct::selectRaw('MIN(year) as min_year, MAX(year) as max_year')->first();
            
            return response()->json([
                'success' => true,
                'data' => [
                    'brands' => $brands,
                    'fuel_types' => $fuelTypes,
                    'transmissions' => $transmissions,
                    'conditions' => $conditions,
                    'price_range' => [
                        'min' => $priceRange->min_price ? (int)($priceRange->min_price / 100) : 0,
                        'max' => $priceRange->max_price ? (int)($priceRange->max_price / 100) : 1000000
                    ],
                    'year_range' => [
                        'min' => $yearRange->min_year ?? 1950,
                        'max' => $yearRange->max_year ?? date('Y')
                    ]
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Add product review
     */
    public function addReview($id, Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:100',
            'customer_email' => 'required|email',
            'rating' => 'required|integer|between:1,5',
            'title' => 'required|string|max:200',
            'comment' => 'required|string|max:1000'
        ]);
        
        try {
            $product = MongoProduct::findOrFail($id);
            
            $review = ProductReview::create([
                'product_id' => $id,
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'rating' => $validated['rating'],
                'title' => $validated['title'],
                'comment' => $validated['comment'],
                'verified_purchase' => false, // You can implement verification logic
                'created_at' => Carbon::now()
            ]);
            
            // Update product rating
            $avgRating = ProductReview::where('product_id', $id)->avg('rating');
            $reviewCount = ProductReview::where('product_id', $id)->count();
            
            $product->update([
                'average_rating' => round($avgRating, 1),
                'review_count' => $reviewCount
            ]);
            
            // Recalculate popularity score
            $product->popularity_score = $product->calculatePopularityScore();
            $product->save();
            
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $review->_id,
                    'rating' => $review->rating,
                    'title' => $review->title,
                    'comment' => $review->comment,
                    'created_at' => $review->created_at->toISOString()
                ],
                'message' => 'Review added successfully'
            ], 201);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Transform MongoDB product for API response
     */
    private function transformProduct($product, $detailed = false)
    {
        $transformed = [
            'id' => $product->_id,
            'name' => $product->name,
            'brand' => $product->brand,
            'model' => $product->model,
            'year' => $product->year,
            'price' => $product->price / 100, // Convert from cents to dollars
            'currency' => $product->currency,
            'condition' => $product->condition,
            'mileage' => $product->mileage,
            'fuel_type' => $product->fuel_type,
            'transmission' => $product->transmission,
            'exterior_color' => $product->exterior_color,
            'interior_color' => $product->interior_color,
            'images' => $product->images,
            'primary_image' => $product->images[0] ?? null,
            'average_rating' => $product->average_rating,
            'review_count' => $product->review_count,
            'is_featured' => $product->is_featured,
            'availability_status' => $product->availability_status,
            'created_at' => $product->created_at->toISOString(),
            'updated_at' => $product->updated_at->toISOString()
        ];
        
        if ($detailed) {
            $transformed = array_merge($transformed, [
                'description' => $product->description,
                'engine' => $product->engine,
                'features' => $product->features,
                'safety_features' => $product->safety_features,
                'entertainment_features' => $product->entertainment_features,
                'comfort_features' => $product->comfort_features,
                'specifications' => $product->specifications,
                'warranty_info' => $product->warranty_info,
                'financing_options' => $product->financing_options,
                'delivery_info' => $product->delivery_info,
                'view_count' => $product->view_count,
                'inquiry_count' => $product->inquiry_count,
                'popularity_score' => $product->popularity_score
            ]);
        }
        
        return $transformed;
    }
}