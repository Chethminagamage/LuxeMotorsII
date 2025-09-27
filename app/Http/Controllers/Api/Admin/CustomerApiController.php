<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Customer API Controller - RESTful CRUD Operations
 * Following Laravel API Resource patterns as taught in lectures
 * 
 * API Endpoints:
 * GET    /api/v1/admin/customers           - List all customers (with pagination/search)
 * POST   /api/v1/admin/customers           - Create new customer
 * GET    /api/v1/admin/customers/{id}      - Show specific customer
 * PUT    /api/v1/admin/customers/{id}      - Update customer
 * DELETE /api/v1/admin/customers/{id}      - Delete customer
 * GET    /api/v1/admin/customers-stats     - Customer statistics
 */
class CustomerApiController extends Controller
{
    /**
     * Display a listing of customers with pagination and search
     * GET /api/v1/admin/customers
     */
    public function index(Request $request): JsonResponse
    {
        try {
            // Input parameters with defaults
            $perPage = min($request->get('per_page', 15), 100); // Max 100 per page
            $search = $request->get('search', '');
            $page = $request->get('page', 1);

            // Build query for customers only (not admins)
            $query = User::query()
                ->where(function ($q) {
                    $q->whereNull('user_type')
                      ->orWhere('user_type', '!=', 'admin');
                });

            // Apply search filter if provided
            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('email', 'LIKE', "%{$search}%");
                });
            }

            // Execute query with pagination
            $customers = $query
                ->select(['id', 'name', 'email', 'created_at', 'updated_at', 'email_verified_at'])
                ->orderBy('created_at', 'desc')
                ->paginate($perPage);

            // Transform data for frontend
            $transformedData = $customers->getCollection()->map(function ($customer) {
                return [
                    'id' => $customer->id,
                    'name' => $customer->name,
                    'email' => $customer->email,
                    'phone' => 'N/A', // Field not available in database
                    'address' => 'No address provided', // Field not available in database
                    'status' => $customer->email_verified_at ? 'Active' : 'Pending',
                    'joined_date' => $customer->created_at->format('Y-m-d'),
                    'last_updated' => $customer->updated_at->diffForHumans(),
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Customers retrieved successfully',
                'data' => $transformedData,
                'pagination' => [
                    'current_page' => $customers->currentPage(),
                    'last_page' => $customers->lastPage(),
                    'per_page' => $customers->perPage(),
                    'total' => $customers->total(),
                    'from' => $customers->firstItem(),
                    'to' => $customers->lastItem(),
                    'has_more_pages' => $customers->hasMorePages(),
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error fetching customers: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve customers',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * Store a newly created customer in storage
     * POST /api/v1/admin/customers
     */
    public function store(Request $request): JsonResponse
    {
        try {
            // Validation rules as per lecture standards
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|min:2|max:255',
                'email' => 'required|email|unique:users,email|max:255',
                'password' => 'required|string|min:8|confirmed',
            ], [
                'name.required' => 'Customer name is required',
                'email.required' => 'Email address is required',
                'email.unique' => 'Email address is already taken',
                'password.required' => 'Password is required',
                'password.min' => 'Password must be at least 8 characters',
                'password.confirmed' => 'Password confirmation does not match',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Create customer using database transaction
            DB::beginTransaction();

            $customer = User::create([
                'name' => trim($request->name),
                'email' => strtolower(trim($request->email)),
                'password' => Hash::make($request->password),
                'user_type' => 'customer', // Explicitly set as customer
                'email_verified_at' => now(), // Auto-verify admin created customers
            ]);

            DB::commit();

            // Log the creation
            Log::info('New customer created by admin', [
                'customer_id' => $customer->id,
                'admin_id' => auth()->id(),
                'customer_email' => $customer->email
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Customer created successfully',
                'data' => [
                    'id' => $customer->id,
                    'name' => $customer->name,
                    'email' => $customer->email,
                    'phone' => 'N/A', // Field not available in database
                    'address' => 'No address provided', // Field not available in database
                    'status' => 'Active',
                    'joined_date' => $customer->created_at->format('Y-m-d'),
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating customer: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to create customer',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * Display the specified customer
     * GET /api/v1/admin/customers/{id}
     */
    public function show(string $id): JsonResponse
    {
        try {
            $customer = User::where('id', $id)
                ->where(function ($q) {
                    $q->whereNull('user_type')->orWhere('user_type', '!=', 'admin');
                })
                ->select(['id', 'name', 'email', 'created_at', 'updated_at', 'email_verified_at'])
                ->first();

            if (!$customer) {
                return response()->json([
                    'success' => false,
                    'message' => 'Customer not found'
                ], 404);
            }

            // Get additional customer statistics (through customer relationship)
            $orderCount = 0;
            $totalSpent = 0;
            
            if ($customer->customer) {
                $orderCount = $customer->customer->orders()->count();
                $totalSpent = $customer->customer->orders()->sum('total');
            }

            return response()->json([
                'success' => true,
                'message' => 'Customer retrieved successfully',
                'data' => [
                    'id' => $customer->id,
                    'name' => $customer->name,
                    'email' => $customer->email,
                    'phone' => 'N/A', // Field not available in database
                    'address' => 'No address provided', // Field not available in database
                    'status' => $customer->email_verified_at ? 'Active' : 'Pending',
                    'joined_date' => $customer->created_at->format('Y-m-d H:i:s'),
                    'last_updated' => $customer->updated_at->format('Y-m-d H:i:s'),
                    'statistics' => [
                        'total_orders' => $orderCount,
                        'total_spent' => $totalSpent,
                    ]
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error fetching customer: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve customer',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * Update the specified customer in storage
     * PUT /api/v1/admin/customers/{id}
     */
    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $customer = User::where('id', $id)
                ->where(function ($q) {
                    $q->whereNull('user_type')->orWhere('user_type', '!=', 'admin');
                })
                ->first();

            if (!$customer) {
                return response()->json([
                    'success' => false,
                    'message' => 'Customer not found'
                ], 404);
            }

            // Validation rules (email unique except current customer)
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|min:2|max:255',
                'email' => 'required|email|unique:users,email,' . $id . '|max:255',
                'password' => 'nullable|string|min:8|confirmed',
            ], [
                'name.required' => 'Customer name is required',
                'email.required' => 'Email address is required',
                'email.unique' => 'Email address is already taken',
                'password.min' => 'Password must be at least 8 characters',
                'password.confirmed' => 'Password confirmation does not match',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Update customer using database transaction
            DB::beginTransaction();

            $updateData = [
                'name' => trim($request->name),
                'email' => strtolower(trim($request->email)),
            ];

            // Only update password if provided
            if ($request->filled('password')) {
                $updateData['password'] = Hash::make($request->password);
            }

            $customer->update($updateData);

            DB::commit();

            // Log the update
            Log::info('Customer updated by admin', [
                'customer_id' => $customer->id,
                'admin_id' => auth()->id(),
                'updated_fields' => array_keys($updateData)
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Customer updated successfully',
                'data' => [
                    'id' => $customer->id,
                    'name' => $customer->name,
                    'email' => $customer->email,
                    'phone' => 'N/A', // Field not available in database
                    'address' => 'No address provided', // Field not available in database
                    'status' => $customer->email_verified_at ? 'Active' : 'Pending',
                    'last_updated' => $customer->updated_at->diffForHumans(),
                ]
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating customer: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to update customer',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * Remove the specified customer from storage
     * DELETE /api/v1/admin/customers/{id}
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $customer = User::where('id', $id)
                ->where(function ($q) {
                    $q->whereNull('user_type')->orWhere('user_type', '!=', 'admin');
                })
                ->first();

            if (!$customer) {
                return response()->json([
                    'success' => false,
                    'message' => 'Customer not found'
                ], 404);
            }

            // Business logic: Check if customer has orders (through customer relationship)
            $orderCount = 0;
            if ($customer->customer) {
                $orderCount = $customer->customer->orders()->count();
            }
            
            if ($orderCount > 0) {
                return response()->json([
                    'success' => false,
                    'message' => "Cannot delete customer with {$orderCount} existing order(s). Please archive instead.",
                    'data' => ['order_count' => $orderCount]
                ], 400);
            }

            // Delete customer using database transaction
            DB::beginTransaction();

            // Store customer data for logging
            $customerData = $customer->toArray();
            
            // Delete the customer
            $customer->delete();

            DB::commit();

            // Log the deletion
            Log::warning('Customer deleted by admin', [
                'deleted_customer' => $customerData,
                'admin_id' => auth()->id(),
                'deleted_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Customer deleted successfully'
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting customer: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete customer',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * Get customer statistics for admin dashboard
     * GET /api/v1/admin/customers-stats
     */
    public function statistics(): JsonResponse
    {
        try {
            // Calculate various customer metrics
            $totalCustomers = User::whereNull('user_type')->orWhere('user_type', '!=', 'admin')->count();
            
            $recentCustomers = User::whereNull('user_type')->orWhere('user_type', '!=', 'admin')
                ->where('created_at', '>=', now()->subDays(30))
                ->count();
            
            $activeCustomers = User::whereNull('user_type')->orWhere('user_type', '!=', 'admin')
                ->whereHas('customer.orders', function ($q) {
                    $q->where('created_at', '>=', now()->subDays(90));
                })
                ->count();
            
            $verifiedCustomers = User::whereNull('user_type')->orWhere('user_type', '!=', 'admin')
                ->whereNotNull('email_verified_at')
                ->count();

            // Calculate growth rate
            $previousMonthCustomers = User::whereNull('user_type')->orWhere('user_type', '!=', 'admin')
                ->where('created_at', '>=', now()->subDays(60))
                ->where('created_at', '<', now()->subDays(30))
                ->count();

            $growthRate = $previousMonthCustomers > 0 
                ? round((($recentCustomers - $previousMonthCustomers) / $previousMonthCustomers) * 100, 2)
                : ($recentCustomers > 0 ? 100 : 0);

            return response()->json([
                'success' => true,
                'message' => 'Customer statistics retrieved successfully',
                'data' => [
                    'total_customers' => $totalCustomers,
                    'recent_customers' => $recentCustomers,
                    'active_customers' => $activeCustomers,
                    'verified_customers' => $verifiedCustomers,
                    'growth_rate' => $growthRate,
                    'verification_rate' => $totalCustomers > 0 ? round(($verifiedCustomers / $totalCustomers) * 100, 2) : 0,
                    'activity_rate' => $totalCustomers > 0 ? round(($activeCustomers / $totalCustomers) * 100, 2) : 0,
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error fetching customer statistics: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve customer statistics',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }
}