<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;

class CustomerManagement extends Component
{
    use WithPagination;

    // Component state
    public $customers = [];
    public $currentPage = 1;
    public $totalPages = 1;
    public $total = 0;
    public $perPage = 10;

    // Search and sorting
    public $search = '';
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    // API token cache
    private $apiToken = null;

    // Form properties
    public $name = '';
    public $email = '';
    public $password = '';

    // Component modals
    public $showForm = false;
    public $showView = false;
    public $editing = false;
    public $editingCustomerId = null;
    public $viewingCustomer = null;

    // Validation rules
    protected $rules = [
        'name' => 'required|min:2|max:255',
        'email' => 'required|email',
        'password' => 'nullable|min:6'
    ];

    // Dynamic validation rules
    protected function rules()
    {
        $rules = [
            'name' => 'required|min:2|max:255',
            'email' => 'required|email',
            'username' => 'nullable|string|max:255',
        ];

        // Password validation - required for new customers, optional for updates
        if (!$this->editing) {
            $rules['password'] = 'required|min:6';
        } else {
            $rules['password'] = 'nullable|min:6';
        }

        return $rules;
    }

    public function mount()
    {
        // Ensure only admin users can access this component
        if (!Auth::guard('admin')->check() || Auth::guard('admin')->user()->user_type !== 'admin') {
            abort(403, 'Unauthorized');
        }
        
        $this->loadCustomers();
    }

        /**
     * Get API token for authentication
     */
    private function getApiToken()
    {
        if (!$this->apiToken) {
            try {
                // Use the admin guard for token creation
                $user = Auth::guard('admin')->user();
                if ($user && $user->user_type === 'admin') {
                    // Delete existing tokens to prevent accumulation
                    $user->tokens()->delete();
                    
                    // Create new API token
                    $this->apiToken = $user->createToken('admin-api-access', ['admin:*'])->plainTextToken;
                } else {
                    throw new \Exception('Admin access required - User not authenticated or not admin');
                }
            } catch (\Exception $e) {
                \Log::error('Token generation failed: ' . $e->getMessage());
                throw new \Exception('Failed to generate API token: ' . $e->getMessage());
            }
        }
        return $this->apiToken;
    }

    /**
     * Get the base API URL
     */
    private function getApiUrl()
    {
        return config('app.url') . '/api/v1/admin/customers';
    }    public function updatingSearch()
    {
        $this->currentPage = 1;
        $this->loadCustomers();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
        $this->currentPage = 1;
        $this->loadCustomers();
    }

    /**
     * Load customers from API
     */
    public function loadCustomers()
    {
        try {
            $queryParams = [
                'search' => $this->search,
                'sort_field' => $this->sortField,
                'sort_direction' => $this->sortDirection,
                'page' => $this->currentPage,
                'per_page' => 10
            ];

            $response = Http::withToken($this->getApiToken())
                ->timeout(30)
                ->get($this->getApiUrl() . '?' . http_build_query($queryParams));

            if ($response->successful()) {
                $data = $response->json();
                $this->customers = $data['data'] ?? [];
                $this->total = $data['pagination']['total'] ?? 0;
                $this->currentPage = $data['pagination']['current_page'] ?? 1;
                $this->totalPages = $data['pagination']['last_page'] ?? 1;
            } else {
                $errorMessage = 'API Error: ' . $response->status();
                if ($response->json()) {
                    $errorMessage .= ' - ' . ($response->json()['message'] ?? 'Unknown error');
                }
                session()->flash('error', $errorMessage);
                $this->customers = [];
            }
        } catch (\Exception $e) {
            \Log::error('Customer loading failed: ' . $e->getMessage());
            session()->flash('error', 'Error connecting to API: ' . $e->getMessage());
            $this->customers = [];
        }
    }

    /**
     * Show create form
     */
    public function showCreateForm()
    {
        $this->resetForm();
        $this->editing = false;
        $this->showForm = true;
    }

    /**
     * Edit customer
     */
    public function edit($customerId)
    {
        try {
            $response = Http::withToken($this->getApiToken())
                ->get($this->getApiUrl() . "/{$customerId}");

            if ($response->successful()) {
                $customer = $response->json()['data'];
                
                $this->editingCustomerId = $customerId;
                $this->name = $customer['name'];
                $this->email = $customer['email'];
                $this->password = ''; // Never populate password field
                
                $this->editing = true;
                $this->showForm = true;
            } else {
                session()->flash('error', 'Failed to load customer data');
            }
        } catch (\Exception $e) {
            session()->flash('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * View customer details
     */
    public function view($customerId)
    {
        try {
            $response = Http::withToken($this->getApiToken())
                ->get($this->getApiUrl() . "/{$customerId}");

            if ($response->successful()) {
                $this->viewingCustomer = $response->json()['data'];
                $this->showView = true;
            } else {
                session()->flash('error', 'Failed to load customer data');
            }
        } catch (\Exception $e) {
            session()->flash('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * Save customer (create or update)
     */
    public function save()
    {
        $this->validate();

        try {
            $data = [
                'name' => $this->name,
                'email' => $this->email,
            ];

            // Add password to data if provided
            if (!empty($this->password)) {
                $data['password'] = $this->password;
            }

            if ($this->editing) {
                // Update existing customer
                $response = Http::withToken($this->getApiToken())
                    ->put($this->getApiUrl() . "/{$this->editingCustomerId}", $data);
                $message = 'Customer updated successfully!';
            } else {
                // Create new customer
                $response = Http::withToken($this->getApiToken())
                    ->post($this->getApiUrl(), $data);
                $message = 'Customer created successfully!';
            }

            if ($response->successful()) {
                session()->flash('message', $message);
                $this->loadCustomers();
                $this->cancel();
            } else {
                $errors = $response->json()['errors'] ?? ['API Error'];
                foreach ($errors as $field => $messages) {
                    if (is_array($messages)) {
                        foreach ($messages as $message) {
                            $this->addError($field, $message);
                        }
                    } else {
                        $this->addError($field, $messages);
                    }
                }
            }
        } catch (\Exception $e) {
            session()->flash('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * Delete customer
     */
    public function delete($customerId)
    {
        try {
            $response = Http::withToken($this->getApiToken())
                ->delete($this->getApiUrl() . "/{$customerId}");

            if ($response->successful()) {
                session()->flash('message', 'Customer deleted successfully!');
                $this->loadCustomers();
            } else {
                $errorData = $response->json();
                session()->flash('error', $errorData['message'] ?? 'Failed to delete customer');
            }
        } catch (\Exception $e) {
            session()->flash('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * Cancel form
     */
    public function cancel()
    {
        $this->resetForm();
        $this->showForm = false;
    }

    /**
     * Close view modal
     */
    public function closeView()
    {
        $this->showView = false;
        $this->viewingCustomer = null;
    }

    /**
     * Reset form fields
     */
    public function resetForm()
    {
        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->editing = false;
        $this->editingCustomerId = null;
        $this->resetErrorBag();
    }

    /**
     * Change page
     */
    public function gotoPage($page)
    {
        $this->currentPage = $page;
        $this->loadCustomers();
    }

    /**
     * Next page
     */
    public function nextPage()
    {
        if ($this->currentPage < $this->totalPages) {
            $this->currentPage++;
            $this->loadCustomers();
        }
    }

    /**
     * Previous page
     */
    public function previousPage()
    {
        if ($this->currentPage > 1) {
            $this->currentPage--;
            $this->loadCustomers();
        }
    }

    public function render()
    {
        return view('livewire.customer-management')->layout('components.layouts.admin');
    }
}
