<?php

// Simple test script to verify checkout logic
require_once 'vendor/autoload.php';

use Illuminate\Support\Facades\DB;
use App\Models\Customer;
use App\Models\Cart;
use App\Models\CartItem;
use MongoDB\BSON\ObjectId;

// Test data
$testCustomerId = 1; // Assuming there's a customer with ID 1
$testProductId = "67098d5f4b84b961c8024c96"; // Replace with actual MongoDB product ID

echo "=== Checkout Logic Test ===\n";

try {
    // Check if customer exists
    $customer = Customer::find($testCustomerId);
    if (!$customer) {
        echo "❌ Customer not found with ID: $testCustomerId\n";
        exit(1);
    }
    echo "✅ Customer found: ID $testCustomerId\n";
    
    // Check MongoDB connection
    $product = DB::connection('mongodb')
        ->table('products')
        ->where('_id', new ObjectId($testProductId))
        ->first();
        
    if (!$product) {
        echo "❌ Product not found in MongoDB: $testProductId\n";
        exit(1);
    }
    echo "✅ Product found in MongoDB\n";
    
    // Test price extraction
    $productDetails = json_decode(json_encode($product), true);
    if (isset($productDetails['price']['$numberDecimal'])) {
        $price = floatval($productDetails['price']['$numberDecimal']);
    } else {
        $price = floatval($productDetails['price'] ?? 0);
    }
    
    echo "✅ Price extracted: $price\n";
    
    // Test product availability check
    $isAvailable = ($productDetails['publish_on_site'] ?? false) && 
                   ($productDetails['status'] ?? '') === 'available';
    
    echo $isAvailable ? "✅ Product is available\n" : "⚠️ Product is not available\n";
    
    echo "\n=== Test completed successfully ===\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}