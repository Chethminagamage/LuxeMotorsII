<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\DatabaseIntegrationService;
use App\Models\MongoDB\Product as MongoProduct;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class IntegratedOrderController extends Controller
{
    protected $integrationService;
    
    public function __construct(DatabaseIntegrationService $integrationService)
    {
        $this->integrationService = $integrationService;
    }
    
    /**
     * Create order with MongoDB products
     */
    public function createOrder(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'products' => 'required|array|min:1',
            'products.*.mongo_product_id' => 'required|string',
            'products.*.quantity' => 'required|integer|min:1'
        ]);
        
        $mongoProductIds = array_column($validated['products'], 'mongo_product_id');
        $quantities = array_column($validated['products'], 'quantity', 'mongo_product_id');
        
        // Convert to associative array
        $quantityMap = [];
        foreach ($validated['products'] as $product) {
            $quantityMap[$product['mongo_product_id']] = $product['quantity'];
        }
        
        $result = $this->integrationService->createOrderWithMongoProducts(
            $validated['customer_id'],
            $mongoProductIds,
            $quantityMap
        );
        
        if ($result['success']) {
            return response()->json([
                'success' => true,
                'data' => $result['order'],
                'message' => $result['message']
            ], 201);
        }
        
        return response()->json([
            'success' => false,
            'error' => $result['error'],
            'message' => $result['message']
        ], 400);
    }
    
    /**
     * Get order with full product information
     */
    public function getOrder($orderId)
    {
        try {
            $orderData = $this->integrationService->getOrderWithProducts($orderId);
            
            return response()->json([
                'success' => true,
                'data' => $orderData
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 404);
        }
    }
    
    /**
     * Get customer order history
     */
    public function getCustomerOrders($customerId, Request $request)
    {
        $limit = $request->get('limit', 10);
        
        try {
            $orderHistory = $this->integrationService->getCustomerOrderHistory($customerId, $limit);
            
            return response()->json([
                'success' => true,
                'data' => $orderHistory
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 404);
        }
    }
    
    /**
     * Get sales analytics for MongoDB products
     */
    public function getProductSalesAnalytics(Request $request)
    {
        $mongoProductId = $request->get('mongo_product_id');
        
        try {
            $analytics = $this->integrationService->getProductSalesAnalytics($mongoProductId);
            
            return response()->json([
                'success' => true,
                'data' => $analytics
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get integration statistics
     */
    public function getIntegrationStats()
    {
        try {
            $stats = $this->integrationService->getIntegrationStatistics();
            
            return response()->json([
                'success' => true,
                'data' => $stats
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Validate data consistency
     */
    public function validateConsistency()
    {
        try {
            $validation = $this->integrationService->validateDataConsistency();
            
            return response()->json([
                'success' => true,
                'data' => $validation
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
}