<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Http\Resources\ProductResource;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $perPage = $request->get('per_page', 15);
            $search = $request->get('search');
            
            // Create cache key based on request parameters
            $cacheKey = 'products.' . md5($search . $perPage . $request->get('page', 1));
            
            // Cache for 5 minutes
            $products = cache()->remember($cacheKey, 300, function() use ($search, $perPage) {
                $query = Product::with(['primaryImage', 'admin'])
                    ->select(['id', 'brand', 'model', 'year', 'price', 'odometer_km', 'status', 'admin_id', 'created_at'])
                    ->where('status', 'available'); // Only show available products by default
                
                if ($search) {
                    $query->where(function($q) use ($search) {
                        $q->where('brand', 'like', "%{$search}%")
                          ->orWhere('model', 'like', "%{$search}%");
                    });
                }
                
                return $query->latest()->paginate($perPage);
            });
            
            return $this->paginatedResponse(
                ProductResource::collection($products),
                'Products retrieved successfully'
            );
            
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve products', 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request): JsonResponse
    {
        try {
            $product = Product::create($request->validated());
            
            // Clear products cache when new product is created
            cache()->flush(); // Or use cache()->forget() for specific keys
            
            return $this->successResponse(
                new ProductResource($product->load('primaryImage')),
                'Product created successfully',
                201
            );
            
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to create product', 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product): JsonResponse
    {
        try {
            // Cache individual product for 10 minutes
            $cachedProduct = cache()->remember("product.{$product->id}", 600, function() use ($product) {
                return $product->load(['primaryImage', 'images', 'admin']);
            });
            
            return $this->successResponse(
                new ProductResource($cachedProduct),
                'Product retrieved successfully'
            );
            
        } catch (ModelNotFoundException $e) {
            return $this->errorResponse('Product not found', 404);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve product', 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Product $product): JsonResponse
    {
        try {
            $product->update($request->validated());
            
            return $this->successResponse(
                new ProductResource($product->load('primaryImage')),
                'Product updated successfully'
            );
            
        } catch (ModelNotFoundException $e) {
            return $this->errorResponse('Product not found', 404);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to update product', 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product): JsonResponse
    {
        try {
            $product->delete();
            
            return $this->successResponse(
                null,
                'Product deleted successfully'
            );
            
        } catch (ModelNotFoundException $e) {
            return $this->errorResponse('Product not found', 404);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to delete product', 500);
        }
    }
}
