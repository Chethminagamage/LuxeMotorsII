<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Api\Admin\CustomerApiController;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CustomerController extends Controller
{
    protected $customerApiController;

    public function __construct()
    {
        $this->customerApiController = new CustomerApiController();
    }

    /**
     * Display the customer management page
     */
    public function index()
    {
        return view('admin.customers');
    }

    /**
     * Get customer statistics (bridge to API)
     */
    public function statistics(): JsonResponse
    {
        return $this->customerApiController->statistics();
    }

    /**
     * Get customers list (bridge to API)
     */
    public function getCustomers(Request $request): JsonResponse
    {
        return $this->customerApiController->index($request);
    }

    /**
     * Store a new customer (bridge to API)
     */
    public function store(Request $request): JsonResponse
    {
        return $this->customerApiController->store($request);
    }

    /**
     * Show customer details (bridge to API)
     */
    public function show($id): JsonResponse
    {
        $customer = \App\Models\Customer::findOrFail($id);
        return $this->customerApiController->show($customer);
    }

    /**
     * Update customer (bridge to API)
     */
    public function update(Request $request, $id): JsonResponse
    {
        $customer = \App\Models\Customer::findOrFail($id);
        return $this->customerApiController->update($request, $customer);
    }

    /**
     * Delete customer (bridge to API)
     */
    public function destroy($id): JsonResponse
    {
        $customer = \App\Models\Customer::findOrFail($id);
        return $this->customerApiController->destroy($customer);
    }
}