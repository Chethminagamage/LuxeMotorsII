<?php

namespace App\Http\Controllers;

use App\Models\MongoDB\Product as MongoProduct;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    /**
     * Display all brands with product counts
     */
    public function index()
    {
        try {
            // Define all luxury car brands with their proper slugs
            $luxuryBrandsMap = [
                'Acura' => 'acura',
                'Alfa Romeo' => 'alfa-romeo',
                'Audi' => 'audi',
                'BMW' => 'bmw',
                'Bentley' => 'bentley',
                'Cadillac' => 'cadillac',
                'Chevrolet' => 'chevrolet',
                'Chrysler' => 'chrysler',
                'Dodge' => 'dodge',
                'Ferrari' => 'ferrari',
                'Ford' => 'ford',
                'Genesis' => 'genesis',
                'GMC' => 'gmc',
                'Honda' => 'honda',
                'Jaguar' => 'jaguar',
                'Jeep' => 'jeep',
                'Koenigsegg' => 'koenigsegg',
                'Lamborghini' => 'lamborghini',
                'Land Rover' => 'land-rover',
                'Lexus' => 'lexus',
                'Lincoln' => 'lincoln',
                'McLaren' => 'mclaren',
                'Maserati' => 'maserati',
                'Mercedes-Benz' => 'mercedes-benz',
                'MINI' => 'mini',
                'Porsche' => 'porsche',
                'Pagani' => 'pagani',
                'Rolls-Royce' => 'rolls-royce',
                'Tesla' => 'tesla',
                'Volvo' => 'volvo',
                'Volkswagen' => 'volkswagen'
            ];

            // Get product counts for each brand
            $brandsWithCounts = [];
            foreach ($luxuryBrandsMap as $brand => $slug) {
                $count = MongoProduct::where('brand', $brand)
                    ->where('publish_on_site', true)
                    ->where('status', 'available')
                    ->count();
                
                $brandsWithCounts[] = [
                    'name' => $brand,
                    'count' => $count,
                    'slug' => $slug
                ];
            }

            // Sort brands alphabetically
            usort($brandsWithCounts, function($a, $b) {
                return strcmp($a['name'], $b['name']);
            });

            return view('brands.index', compact('brandsWithCounts'));
        } catch (\Exception $e) {
            abort(500, 'Unable to load brands: ' . $e->getMessage());
        }
    }

    /**
     * Display products for a specific brand
     */
    public function show($brandSlug, Request $request)
    {
        try {
            // Define all luxury car brands with their slugs for proper mapping
            $luxuryBrands = [
                'acura' => 'Acura',
                'alfa-romeo' => 'Alfa Romeo',
                'audi' => 'Audi',
                'bmw' => 'BMW',
                'bentley' => 'Bentley',
                'cadillac' => 'Cadillac',
                'chevrolet' => 'Chevrolet',
                'chrysler' => 'Chrysler',
                'dodge' => 'Dodge',
                'ferrari' => 'Ferrari',
                'ford' => 'Ford',
                'genesis' => 'Genesis',
                'gmc' => 'GMC',
                'honda' => 'Honda',
                'jaguar' => 'Jaguar',
                'jeep' => 'Jeep',
                'koenigsegg' => 'Koenigsegg',
                'lamborghini' => 'Lamborghini',
                'land-rover' => 'Land Rover',
                'lexus' => 'Lexus',
                'lincoln' => 'Lincoln',
                'mclaren' => 'McLaren',
                'maserati' => 'Maserati',
                'mercedes-benz' => 'Mercedes-Benz',
                'mini' => 'MINI',
                'porsche' => 'Porsche',
                'pagani' => 'Pagani',
                'rolls-royce' => 'Rolls-Royce',
                'tesla' => 'Tesla',
                'volvo' => 'Volvo',
                'volkswagen' => 'Volkswagen'
            ];
            
            // Check if the requested brand slug exists and get the proper brand name
            if (!isset($luxuryBrands[$brandSlug])) {
                abort(404, 'Brand not found');
            }
            
            $brandName = $luxuryBrands[$brandSlug];

            // Build query for brand products
            $query = MongoProduct::where('brand', $brandName)
                ->where('publish_on_site', true)
                ->where('status', 'available');

            // Apply filters if provided
            if ($request->filled('year')) {
                $query->where('year', $request->get('year'));
            }

            if ($request->filled('price_min')) {
                $query->where('price', '>=', $request->get('price_min'));
            }

            if ($request->filled('price_max')) {
                $query->where('price', '<=', $request->get('price_max'));
            }

            if ($request->filled('fuel_type')) {
                $query->where('fuel_type', $request->get('fuel_type'));
            }

            if ($request->filled('body_type')) {
                $query->where('body_type', $request->get('body_type'));
            }

            // Apply sorting
            $sortBy = $request->get('sort', 'created_at');
            $sortDirection = $request->get('direction', 'desc');
            
            switch ($sortBy) {
                case 'price_low':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_high':
                    $query->orderBy('price', 'desc');
                    break;
                case 'year_new':
                    $query->orderBy('year', 'desc');
                    break;
                case 'year_old':
                    $query->orderBy('year', 'asc');
                    break;
                case 'mileage':
                    $query->orderBy('mileage', 'asc');
                    break;
                default:
                    $query->orderBy('created_at', 'desc');
            }

            // Paginate results
            $products = $query->paginate(12)->appends($request->query());

            // Get filter options for this brand
            $years = MongoProduct::where('brand', $brandName)
                ->where('publish_on_site', true)
                ->distinct('year')
                ->get()
                ->pluck('year')
                ->filter()
                ->sort()
                ->values();

            $fuelTypes = MongoProduct::where('brand', $brandName)
                ->where('publish_on_site', true)
                ->distinct('fuel_type')
                ->get()
                ->pluck('fuel_type')
                ->filter()
                ->sort()
                ->values();

            $bodyTypes = MongoProduct::where('brand', $brandName)
                ->where('publish_on_site', true)
                ->distinct('body_type')
                ->get()
                ->pluck('body_type')
                ->filter()
                ->sort()
                ->values();

            // Get price range for this brand (MongoDB doesn't support selectRaw like MySQL)
            $brandProducts = MongoProduct::where('brand', $brandName)
                ->where('publish_on_site', true)
                ->where('status', 'available')
                ->pluck('price')
                ->filter();
                
            $priceStats = null;
            if ($brandProducts->count() > 0) {
                $priceStats = (object) [
                    'min_price' => $brandProducts->min(),
                    'max_price' => $brandProducts->max()
                ];
            }

            return view('brands.show', compact(
                'brandName', 
                'products', 
                'years', 
                'fuelTypes', 
                'bodyTypes', 
                'priceStats'
            ));

        } catch (\Exception $e) {
            abort(500, 'Unable to load brand products: ' . $e->getMessage());
        }
    }

    /**
     * Display individual product details
     */
    public function showProduct($id)
    {
        try {
            // Find the product by ID from MongoDB
            $product = MongoProduct::where('_id', $id)
                ->where('publish_on_site', true)
                ->where('status', 'available')
                ->first();

            if (!$product) {
                abort(404, 'Product not found or not available');
            }

            // Safely increment view count
            try {
                $product->increment('view_count');
                if (method_exists($product, 'calculatePopularityScore')) {
                    $product->popularity_score = $product->calculatePopularityScore();
                    $product->save();
                }
            } catch (\Exception $e) {
                // Continue even if view count update fails
                logger('Failed to update view count: ' . $e->getMessage());
            }

            // Get related products from the same brand (excluding current product)
            try {
                $relatedProducts = MongoProduct::where('brand', $product->brand)
                    ->where('publish_on_site', true)
                    ->where('status', 'available')
                    ->where('_id', '!=', $id)
                    ->limit(4)
                    ->get();

                // If no products from same brand, get random luxury products
                if ($relatedProducts->count() < 4) {
                    $additionalProducts = MongoProduct::where('publish_on_site', true)
                        ->where('status', 'available')
                        ->where('_id', '!=', $id)
                        ->where('brand', '!=', $product->brand)
                        ->limit(4 - $relatedProducts->count())
                        ->get();
                    
                    $relatedProducts = $relatedProducts->merge($additionalProducts);
                }
            } catch (\Exception $e) {
                logger('Failed to get related products: ' . $e->getMessage());
                $relatedProducts = collect(); // Empty collection
            }

            return view('products.show', compact('product', 'relatedProducts'));

        } catch (\Exception $e) {
            logger('Product show error: ' . $e->getMessage());
            logger('Product ID: ' . $id);
            abort(500, 'Unable to load product. Please try again later.');
        }
    }

    /**
     * Add product to cart
     */
    public function addToCart($id)
    {
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please login to add items to cart'
            ], 401);
        }

        try {
            // Find the MongoDB product using ObjectId
            $objectId = new \MongoDB\BSON\ObjectId($id);
            $product = MongoProduct::where('_id', $objectId)
                ->where('publish_on_site', true)
                ->where('status', 'available')
                ->first();

            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product not found or not available'
                ], 404);
            }

            $customer = auth()->user();
            
            // Get or create cart for customer
            $cart = \App\Models\Cart::firstOrCreate(['customer_id' => $customer->id]);

            // Check if product already exists in cart (using MongoDB product ID as string reference)
            $existingItem = \App\Models\CartItem::where('cart_id', $cart->id)
                ->where('product_id', (string)$product->_id)
                ->first();

            if ($existingItem) {
                // Update quantity if item already exists
                $existingItem->increment('quantity');
                $message = 'Product quantity updated in cart';
            } else {
                // Create new cart item with MongoDB product reference
                \App\Models\CartItem::create([
                    'cart_id' => $cart->id,
                    'product_id' => (string)$product->_id, // Store MongoDB ID as string
                    'quantity' => 1,
                    'price' => $product->price ?? 0
                ]);
                $message = 'Product added to cart successfully';
            }

            // Get cart items count for response
            $cartCount = \App\Models\CartItem::where('cart_id', $cart->id)->sum('quantity');

            return response()->json([
                'success' => true,
                'message' => $message,
                'cart_count' => $cartCount
            ]);

        } catch (\Exception $e) {
            logger('Add to cart error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to add product to cart'
            ], 500);
        }
    }

    /**
     * Add product to wishlist
     */
    public function addToWishlist($id)
    {
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please login to add items to wishlist'
            ], 401);
        }

        try {
            // Find the MongoDB product using ObjectId
            $objectId = new \MongoDB\BSON\ObjectId($id);
            $product = MongoProduct::where('_id', $objectId)
                ->where('publish_on_site', true)
                ->first();

            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product not found'
                ], 404);
            }

            $customer = auth()->user();
            
            // Get or create wishlist for customer
            $wishlist = \App\Models\Wishlist::firstOrCreate(['customer_id' => $customer->id]);

            // Check if product already exists in wishlist
            $existingItem = \App\Models\WishlistItem::where('wishlist_id', $wishlist->id)
                ->where('product_id', (string)$product->_id)
                ->first();

            if ($existingItem) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product already in wishlist'
                ], 409);
            }

            // Create new wishlist item
            \App\Models\WishlistItem::create([
                'wishlist_id' => $wishlist->id,
                'product_id' => (string)$product->_id, // Store MongoDB ID as string
                'added_at' => now()
            ]);

            // Get wishlist items count for response
            $wishlistCount = \App\Models\WishlistItem::where('wishlist_id', $wishlist->id)->count();

            return response()->json([
                'success' => true,
                'message' => 'Product added to wishlist successfully',
                'wishlist_count' => $wishlistCount
            ]);

        } catch (\Exception $e) {
            logger('Add to wishlist error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to add product to wishlist'
            ], 500);
        }
    }
}