<?php

namespace App\Services;

use App\Models\MongoDB\Product as MongoProduct;
use App\Models\OrderItem;
use App\Models\Order;
use App\Models\Customer;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

/**
 * Database Integration Service
 * 
 * Handles relationships and data consistency between:
 * - MongoDB Products (NoSQL)
 * - MySQL Orders/Customers (SQL)
 * 
 * This implements the Shopify-style hybrid approach used by major e-commerce platforms.
 */
class DatabaseIntegrationService
{
    /**
     * Create an order with MongoDB products
     */
    public function createOrderWithMongoProducts($customerId, $mongoProductIds, $quantities = [])
    {
        DB::beginTransaction();
        
        try {
            // Validate customer exists in MySQL
            $customer = Customer::findOrFail($customerId);
            
            // Get MongoDB products
            $mongoProducts = MongoProduct::whereIn('_id', $mongoProductIds)->get();
            
            if ($mongoProducts->count() !== count($mongoProductIds)) {
                throw new \Exception('Some products not found in MongoDB');
            }
            
            // Calculate total from MongoDB prices
            $total = 0;
            foreach ($mongoProducts as $product) {
                $quantity = $quantities[$product->_id] ?? 1;
                $total += ($product->price / 100) * $quantity; // Convert from cents
            }
            
            // Create MySQL order
            $order = Order::create([
                'customer_id' => $customerId,
                'order_date' => Carbon::now(),
                'total' => $total,
            ]);
            
            // Create order items with MongoDB product references
            foreach ($mongoProducts as $product) {
                $quantity = $quantities[$product->_id] ?? 1;
                $unitPrice = $product->price / 100; // Convert from cents
                
                // Create product snapshot at order time
                $productSnapshot = [
                    'mongo_id' => $product->_id,
                    'name' => $product->name,
                    'brand' => $product->brand,
                    'model' => $product->model,
                    'year' => $product->year,
                    'price_at_order' => $product->price,
                    'currency' => $product->currency,
                    'condition' => $product->condition,
                    'engine' => $product->engine,
                    'fuel_type' => $product->fuel_type,
                    'transmission' => $product->transmission,
                    'images' => $product->images,
                    'features' => $product->features,
                    'snapshot_created_at' => Carbon::now()->toISOString()
                ];
                
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => null, // No MySQL product reference
                    'mongo_product_id' => $product->_id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'product_snapshot' => $productSnapshot
                ]);
                
                // Update MongoDB product inquiry count
                $product->increment('inquiry_count');
                $product->popularity_score = $product->calculatePopularityScore();
                $product->save();
            }
            
            DB::commit();
            
            return [
                'success' => true,
                'order' => $order->load('items'),
                'message' => 'Order created successfully with MongoDB products'
            ];
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'message' => 'Failed to create order'
            ];
        }
    }
    
    /**
     * Get order details with MongoDB product information
     */
    public function getOrderWithProducts($orderId)
    {
        $order = Order::with(['items', 'customer'])->findOrFail($orderId);
        
        $orderData = [
            'id' => $order->id,
            'customer' => [
                'id' => $order->customer->id,
                'name' => $order->customer->name,
                'email' => $order->customer->email
            ],
            'order_date' => $order->order_date->toISOString(),
            'total' => $order->total,
            'items' => []
        ];
        
        foreach ($order->items as $item) {
            $productInfo = $item->getProductInfo();
            
            $orderData['items'][] = [
                'quantity' => $item->quantity,
                'unit_price' => $item->unit_price,
                'subtotal' => $item->quantity * $item->unit_price,
                'product' => $productInfo,
                'source' => $productInfo['source'] ?? 'unknown'
            ];
        }
        
        return $orderData;
    }
    
    /**
     * Get customer order history with MongoDB products
     */
    public function getCustomerOrderHistory($customerId, $limit = 10)
    {
        $customer = Customer::findOrFail($customerId);
        $orders = Order::where('customer_id', $customerId)
            ->with('items')
            ->orderBy('order_date', 'desc')
            ->limit($limit)
            ->get();
        
        $orderHistory = [];
        
        foreach ($orders as $order) {
            $orderData = $this->getOrderWithProducts($order->id);
            $orderHistory[] = $orderData;
        }
        
        return [
            'customer' => [
                'id' => $customer->id,
                'name' => $customer->name,
                'email' => $customer->email
            ],
            'orders' => $orderHistory,
            'total_orders' => count($orderHistory)
        ];
    }
    
    /**
     * Get MongoDB product sales analytics
     */
    public function getProductSalesAnalytics($mongoProductId = null)
    {
        $query = OrderItem::whereNotNull('mongo_product_id');
        
        if ($mongoProductId) {
            $query->where('mongo_product_id', $mongoProductId);
        }
        
        $salesData = $query->selectRaw('
                mongo_product_id,
                COUNT(*) as total_orders,
                SUM(quantity) as total_quantity_sold,
                SUM(quantity * unit_price) as total_revenue,
                AVG(unit_price) as average_price
            ')
            ->groupBy('mongo_product_id')
            ->get();
        
        $analytics = [];
        
        foreach ($salesData as $data) {
            // Get current MongoDB product info
            try {
                $mongoProduct = MongoProduct::find($data->mongo_product_id);
                $productName = $mongoProduct ? $mongoProduct->name : 'Product Not Found';
                $currentPrice = $mongoProduct ? ($mongoProduct->price / 100) : 0;
            } catch (\Exception $e) {
                $productName = 'Unknown Product';
                $currentPrice = 0;
            }
            
            $analytics[] = [
                'mongo_product_id' => $data->mongo_product_id,
                'product_name' => $productName,
                'total_orders' => $data->total_orders,
                'total_quantity_sold' => $data->total_quantity_sold,
                'total_revenue' => $data->total_revenue,
                'average_price' => $data->average_price,
                'current_price' => $currentPrice
            ];
        }
        
        return $analytics;
    }
    
    /**
     * Sync MongoDB product changes to order snapshots (optional)
     */
    public function syncProductUpdates($mongoProductId, $updatedData)
    {
        // This is optional - you might want to keep historical data unchanged
        // or update specific fields for consistency
        
        $orderItems = OrderItem::where('mongo_product_id', $mongoProductId)->get();
        
        foreach ($orderItems as $item) {
            $snapshot = $item->product_snapshot;
            
            // Only update non-critical fields (not price/terms)
            if (isset($updatedData['name'])) {
                $snapshot['current_name'] = $updatedData['name'];
            }
            
            $snapshot['last_synced_at'] = Carbon::now()->toISOString();
            $item->product_snapshot = $snapshot;
            $item->save();
        }
        
        return count($orderItems);
    }
    
    /**
     * Validate data consistency between MongoDB and MySQL
     */
    public function validateDataConsistency()
    {
        $issues = [];
        
        // Check for orphaned order items
        $orphanedItems = OrderItem::whereNotNull('mongo_product_id')
            ->get()
            ->filter(function ($item) {
                try {
                    $product = MongoProduct::find($item->mongo_product_id);
                    return !$product;
                } catch (\Exception $e) {
                    return true;
                }
            });
        
        if ($orphanedItems->count() > 0) {
            $issues[] = [
                'type' => 'orphaned_order_items',
                'count' => $orphanedItems->count(),
                'description' => 'Order items reference MongoDB products that no longer exist'
            ];
        }
        
        // Check for orders without proper product snapshots
        $itemsWithoutSnapshots = OrderItem::whereNotNull('mongo_product_id')
            ->whereNull('product_snapshot')
            ->count();
        
        if ($itemsWithoutSnapshots > 0) {
            $issues[] = [
                'type' => 'missing_product_snapshots',
                'count' => $itemsWithoutSnapshots,
                'description' => 'Order items missing product snapshots'
            ];
        }
        
        return [
            'status' => empty($issues) ? 'healthy' : 'issues_found',
            'issues' => $issues,
            'checked_at' => Carbon::now()->toISOString()
        ];
    }
    
    /**
     * Get integration statistics
     */
    public function getIntegrationStatistics()
    {
        $mongoProductCount = MongoProduct::count();
        $totalOrders = Order::count();
        $mongoProductOrders = OrderItem::whereNotNull('mongo_product_id')->distinct('order_id')->count();
        $mongoProductRevenue = OrderItem::whereNotNull('mongo_product_id')
            ->sum(DB::raw('quantity * unit_price'));
        
        return [
            'mongodb_products' => $mongoProductCount,
            'total_orders' => $totalOrders,
            'orders_with_mongo_products' => $mongoProductOrders,
            'mongo_product_revenue' => $mongoProductRevenue,
            'integration_rate' => $totalOrders > 0 ? ($mongoProductOrders / $totalOrders) * 100 : 0,
            'generated_at' => Carbon::now()->toISOString()
        ];
    }
}