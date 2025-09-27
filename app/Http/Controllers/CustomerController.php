<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Http\Resources\CustomerResource;

class CustomerController extends Controller
{
    /**
     * Display a listing of customers.
     * GET /api/v1/customers
     */
    public function index(Request $request)
    {
        $query = Customer::with(['addresses']);
        
        // Add search functionality
        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }
        
        // Add filtering by status
        if ($request->has('status')) {
            $query->where('status', $request->get('status'));
        }
        
        $customers = $query->latest()->paginate(15);
        
        return CustomerResource::collection($customers);
    }

    /**
     * Store a newly created customer.
     * POST /api/v1/customers
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:customers',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'status' => 'in:active,inactive',
        ]);

        $customer = Customer::create($validated);
        
        return new CustomerResource($customer);
    }

    /**
     * Display the specified customer.
     * GET /api/v1/customers/{customer}
     */
    public function show(Customer $customer)
    {
        $customer->load(['addresses', 'orders']);
        return new CustomerResource($customer);
    }

    /**
     * Update the specified customer.
     * PUT /api/v1/customers/{customer}
     */
    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'first_name' => 'sometimes|required|string|max:255',
            'last_name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|string|email|max:255|unique:customers,email,' . $customer->id,
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'status' => 'sometimes|in:active,inactive',
        ]);

        $customer->update($validated);
        
        return new CustomerResource($customer);
    }

    /**
     * Remove the specified customer.
     * DELETE /api/v1/customers/{customer}
     */
    public function destroy(Customer $customer)
    {
        // Check if customer has orders before deleting
        if ($customer->orders()->exists()) {
            return response()->json([
                'message' => 'Cannot delete customer with existing orders'
            ], 422);
        }
        
        $customer->delete();
        
        return response()->json([
            'message' => 'Customer deleted successfully'
        ], 200);
    }

    /**
     * Get customer's addresses.
     * GET /api/v1/customers/{customer}/addresses
     */
    public function addresses(Customer $customer)
    {
        return response()->json($customer->addresses);
    }

    /**
     * Get customer's orders.
     * GET /api/v1/customers/{customer}/orders
     */
    public function orders(Customer $customer)
    {
        $orders = $customer->orders()->with(['items.product'])->latest()->paginate(10);
        return response()->json($orders);
    }
}