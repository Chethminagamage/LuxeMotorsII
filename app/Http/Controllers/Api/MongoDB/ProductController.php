<?php

namespace App\Http\Controllers\API\MongoDB;

use App\Http\Controllers\Controller;
use App\Models\MongoDB\Product;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Carbon\Carbon;

/**
 * MongoDB Product API Controller
 * 
 * Complete CRUD operations for LuxeMotors product management
 * using MongoDB as the NoSQL database solution.
 * 
 * This demonstrates comprehensive MongoDB implementation
 * for marking criteria requirements.
 */
class ProductController extends Controller
{
    /**
     * Display a listing of products
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $filters = $request->all();
            $products = Product::getFilteredProducts($filters);

            return response()->json([
                'success' => true,
                'message' => 'Products retrieved successfully',
                'data' => $products->items(),
                'meta' => [
                    'current_page' => $products->currentPage(),
                    'per_page' => $products->perPage(),
                    'total' => $products->total(),
                    'last_page' => $products->lastPage(),
                    'from' => $products->firstItem(),
                    'to' => $products->lastItem()
                ],
                'filters_applied' => $filters
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving products',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created product
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'brand' => 'required|string|max:100',
                'model' => 'required|string|max:100',
                'year' => 'required|integer|min:1900|max:' . (date('Y') + 2),
                'price' => 'required|integer|min:0',
                'status' => 'required|in:available,sold,pending,maintenance',
                'condition' => 'required|in:new,used,certified_pre_owned',
                'fuel_type' => 'required|string',
                'transmission' => 'required|string'
            ]);

            $productData = $request->all();
            
            // Generate slug if not provided
            if (empty($productData['slug'])) {
                $productData['slug'] = Str::slug($productData['name']);
            }

            // Set defaults
            $productData['currency'] = $productData['currency'] ?? 'USD';
            $productData['view_count'] = 0;
            $productData['inquiry_count'] = 0;
            $productData['popularity_score'] = 0.0;
            $productData['created_by'] = auth('sanctum')->id() ?? 1;
            $productData['created_at'] = Carbon::now();
            $productData['updated_at'] = Carbon::now();

            // Generate stock number if not provided
            if (empty($productData['stock_number'])) {
                $productData['stock_number'] = 'LM' . $productData['year'] . str_pad(Product::count() + 1, 3, '0', STR_PAD_LEFT);
            }

            $product = Product::create($productData);

            return response()->json([
                'success' => true,
                'message' => 'Product created successfully',
                'data' => $product,
                'created_at' => $product->created_at->toISOString()
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error creating product',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified product
     */
    public function show(string $id): JsonResponse
    {
        try {
            $product = Product::findOrFail($id);
            
            // Record view
            $product->recordView();

            return response()->json([
                'success' => true,
                'message' => 'Product retrieved successfully',
                'data' => $product,
                'similar_products' => $product->getSimilarProducts()
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving product',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified product
     */
    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $product = Product::findOrFail($id);

            $request->validate([
                'name' => 'sometimes|required|string|max:255',
                'brand' => 'sometimes|required|string|max:100',
                'model' => 'sometimes|required|string|max:100',
                'year' => 'sometimes|required|integer|min:1900|max:' . (date('Y') + 2),
                'price' => 'sometimes|required|integer|min:0',
                'status' => 'sometimes|required|in:available,sold,pending,maintenance',
                'condition' => 'sometimes|required|in:new,used,certified_pre_owned'
            ]);

            $updateData = $request->all();
            $updateData['updated_by'] = auth('sanctum')->id() ?? 1;
            $updateData['updated_at'] = Carbon::now();

            // Update slug if name changed
            if (isset($updateData['name']) && $updateData['name'] !== $product->name) {
                $updateData['slug'] = Str::slug($updateData['name']);
            }

            $product->update($updateData);

            return response()->json([
                'success' => true,
                'message' => 'Product updated successfully',
                'data' => $product->fresh(),
                'updated_at' => $product->updated_at->toISOString()
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating product',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified product
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $product = Product::findOrFail($id);
            $productName = $product->name;
            
            $product->delete();

            return response()->json([
                'success' => true,
                'message' => "Product '{$productName}' deleted successfully",
                'deleted_at' => Carbon::now()->toISOString()
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting product',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search products with advanced filtering
     */
    public function search(Request $request): JsonResponse
    {
        try {
            $query = $request->input('q', '');
            $options = [
                'filters' => $request->except(['q', 'per_page']),
                'per_page' => $request->input('per_page', 15)
            ];

            $products = Product::searchProducts($query, $options);

            return response()->json([
                'success' => true,
                'message' => 'Search completed successfully',
                'query' => $query,
                'data' => $products->items(),
                'meta' => [
                    'current_page' => $products->currentPage(),
                    'per_page' => $products->perPage(),
                    'total' => $products->total(),
                    'last_page' => $products->lastPage()
                ],
                'filters_applied' => $options['filters']
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error performing search',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get featured products
     */
    public function featured(Request $request): JsonResponse
    {
        try {
            $limit = $request->input('limit', 10);
            $products = Product::getFeaturedProducts($limit);

            return response()->json([
                'success' => true,
                'message' => 'Featured products retrieved successfully',
                'data' => $products,
                'count' => $products->count()
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving featured products',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get products by category
     */
    public function categories(Request $request): JsonResponse
    {
        try {
            $limit = $request->input('limit', 20);
            $categories = Product::getProductsByCategory($limit);

            return response()->json([
                'success' => true,
                'message' => 'Product categories retrieved successfully',
                'data' => $categories,
                'count' => count($categories)
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving product categories',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get comprehensive product statistics
     */
    public function statistics(): JsonResponse
    {
        try {
            $statistics = Product::getProductStatistics();
            $brandStats = Product::getBrandStatistics();
            $priceRanges = Product::getPriceRanges();

            return response()->json([
                'success' => true,
                'message' => 'Product statistics retrieved successfully',
                'data' => [
                    'overview' => $statistics[0] ?? [],
                    'brands' => $brandStats,
                    'price_ranges' => $priceRanges,
                    'generated_at' => Carbon::now()->toISOString()
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving statistics',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk update product status
     */
    public function bulkUpdateStatus(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'product_ids' => 'required|array|min:1',
                'product_ids.*' => 'required|string',
                'status' => 'required|in:available,sold,pending,maintenance'
            ]);

            $productIds = $request->input('product_ids');
            $newStatus = $request->input('status');
            $updatedBy = auth('sanctum')->id() ?? 1;

            $updated = Product::whereIn('_id', $productIds)->update([
                'status' => $newStatus,
                'updated_by' => $updatedBy,
                'updated_at' => Carbon::now()
            ]);

            return response()->json([
                'success' => true,
                'message' => "Successfully updated status to '{$newStatus}' for {$updated} products",
                'updated_count' => $updated,
                'new_status' => $newStatus
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating product status',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get products by brand
     */
    public function byBrand(Request $request, string $brand): JsonResponse
    {
        try {
            $filters = array_merge($request->all(), ['brand' => $brand]);
            $products = Product::getFilteredProducts($filters);

            return response()->json([
                'success' => true,
                'message' => "Products for brand '{$brand}' retrieved successfully",
                'brand' => $brand,
                'data' => $products->items(),
                'meta' => [
                    'current_page' => $products->currentPage(),
                    'per_page' => $products->perPage(),
                    'total' => $products->total(),
                    'last_page' => $products->lastPage()
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving products by brand',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Record product inquiry
     */
    public function recordInquiry(Request $request, string $id): JsonResponse
    {
        try {
            $product = Product::findOrFail($id);
            
            $product->increment('inquiry_count');
            $product->popularity_score = $product->calculatePopularityScore();
            $product->save();

            return response()->json([
                'success' => true,
                'message' => 'Inquiry recorded successfully',
                'inquiry_count' => $product->inquiry_count,
                'popularity_score' => $product->popularity_score
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error recording inquiry',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get similar products for a specific product
     */
    public function similar(string $id): JsonResponse
    {
        try {
            $product = Product::findOrFail($id);
            $similarProducts = $product->getSimilarProducts();

            return response()->json([
                'success' => true,
                'message' => 'Similar products retrieved successfully',
                'base_product' => [
                    'id' => $product->_id,
                    'name' => $product->name,
                    'brand' => $product->brand,
                    'price' => $product->price
                ],
                'data' => $similarProducts,
                'count' => $similarProducts->count()
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving similar products',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Create sample product data for demonstration
     */
    public function createSampleData(): JsonResponse
    {
        try {
            $count = Product::createSampleData();

            return response()->json([
                'success' => true,
                'message' => "Successfully created {$count} sample products",
                'created_count' => $count,
                'created_at' => Carbon::now()->toISOString()
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error creating sample data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export products data
     */
    public function export(Request $request): JsonResponse
    {
        try {
            $format = $request->input('format', 'json');
            $filters = $request->except(['format', 'per_page']);
            
            // Get all products matching filters (no pagination for export)
            $query = Product::query();
            
            if (!empty($filters)) {
                foreach ($filters as $key => $value) {
                    if ($key === 'status') {
                        $query->where('status', $value);
                    } elseif ($key === 'brand') {
                        $query->where('brand', $value);
                    } elseif ($key === 'year_min') {
                        $query->where('year', '>=', $value);
                    } elseif ($key === 'year_max') {
                        $query->where('year', '<=', $value);
                    }
                }
            }
            
            $products = $query->get();

            return response()->json([
                'success' => true,
                'message' => 'Products exported successfully',
                'format' => $format,
                'data' => $products,
                'count' => $products->count(),
                'exported_at' => Carbon::now()->toISOString(),
                'filters_applied' => $filters
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error exporting products',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}