// Customer Management JavaScript
// Uses Axios for API calls and follows the lecture materials pattern

// Global state management
let currentPage = 1;
let currentFilters = {
    search: '',
    status: '',
    sortBy: 'created_at',
    sortOrder: 'desc'
};
let customers = [];

// Configure Axios defaults for API communication
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
axios.defaults.headers.common['Accept'] = 'application/json';
axios.defaults.headers.common['Content-Type'] = 'application/json';

// API Configuration - Following Lecturer's Axios Patterns
const API_BASE_URL = '/api/v1/admin';

// Initialize the page following lecturer's approach
document.addEventListener('DOMContentLoaded', function() {
    setupEventListeners();
    
    // Configure Axios defaults (as shown in lecture slides)
    axios.defaults.withCredentials = true;
    axios.defaults.headers.common['Accept'] = 'application/json';
    
    // Initialize API connection and load data
    initializeAPI();
});

/**
 * Initialize API connection following the lecturer's Axios approach
 * This matches the pattern shown in the lecture slides
 */
function initializeAPI() {
    // Configure Axios for admin session authentication
    axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
    
    // Load application data using API endpoints (lecturer's pattern)
    console.log('🚀 Initializing Customer Management API...');
    
    // Load data in sequence for better error handling
    loadCustomerStatistics()
        .then(() => {
            console.log('✅ Statistics loaded successfully');
            return loadCustomers();
        })
        .then(() => {
            console.log('✅ Customers loaded successfully');
            console.log('🎯 Customer Management fully initialized!');
        })
        .catch(error => {
            console.error('❌ Initialization failed:', error);
            showToast('Failed to initialize customer management. Please refresh the page.', 'error');
        });
}

// Setup all event listeners
function setupEventListeners() {
    // Search input with debouncing
    let searchTimeout;
    document.getElementById('searchInput').addEventListener('input', function(e) {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            currentFilters.search = e.target.value;
            currentPage = 1;
            loadCustomers();
        }, 300);
    });

    // Filter changes
    document.getElementById('statusFilter').addEventListener('change', function(e) {
        currentFilters.status = e.target.value;
        currentPage = 1;
        loadCustomers();
    });

    document.getElementById('sortBy').addEventListener('change', function(e) {
        currentFilters.sortBy = e.target.value;
        currentPage = 1;
        loadCustomers();
    });

    // Form submissions
    document.getElementById('addCustomerForm').addEventListener('submit', handleAddCustomer);
    document.getElementById('editCustomerForm').addEventListener('submit', handleEditCustomer);
}

/**
 * Load customer statistics using proper REST API endpoint
 * This follows REST API best practices with proper error handling
 */
// Load customer statistics using REST API (following lecturer's pattern)
function loadCustomerStatistics() {
    return axios.get(`${API_BASE_URL}/customers-stats`)
        .then(function(response) {
            console.log('📊 Statistics API Response:', response.data);
            
            if (response.data.success) {
                const stats = response.data.data;
                
                document.getElementById('totalCustomers').textContent = stats.total_customers;
                document.getElementById('activeCustomers').textContent = stats.active_customers;
                document.getElementById('inactiveCustomers').textContent = stats.inactive_customers;
                document.getElementById('customersThisMonth').textContent = stats.customers_this_month;
                
                console.log('✅ Statistics loaded:', stats);
            } else {
                throw new Error(response.data.message || 'Statistics API returned error');
            }
        })
        .catch(function(error) {
            console.error('❌ Error loading statistics:', error);
            
            // Set default values on error
            document.getElementById('totalCustomers').textContent = '0';
            document.getElementById('activeCustomers').textContent = '0';
            document.getElementById('inactiveCustomers').textContent = '0';
            document.getElementById('customersThisMonth').textContent = '0';
            
            if (error.response) {
                console.log('Error details:', error.response.data);
                
                if (error.response.status === 403) {
                    showToast('Access denied. Please check your admin permissions.', 'error');
                } else if (error.response.status === 401) {
                    showToast('Authentication required. Please login again.', 'error');
                } else {
                    showToast('Failed to load statistics: ' + (error.response.data.message || 'Unknown error'), 'error');
                }
            } else {
                showToast('Network error: Failed to load statistics', 'error');
            }
            
            throw error; // Re-throw for promise chain
        });
}

// Load customers with current filters and pagination (lecturer's pattern)
function loadCustomers() {
    showLoading();
    
    const params = {
        page: currentPage,
        per_page: 15,
        search: currentFilters.search,
        status: currentFilters.status,
        sort_by: currentFilters.sortBy,
        sort_order: currentFilters.sortOrder
    };

    // Remove empty parameters
    Object.keys(params).forEach(key => {
        if (params[key] === '' || params[key] === null || params[key] === undefined) {
            delete params[key];
        }
    });

    console.log('🔍 Loading customers with params:', params);

    return axios.get(`${API_BASE_URL}/customers`, { params })
        .then(function(response) {
            console.log('👥 Customers API Response:', response.data);
            
            if (response.data.success) {
                customers = response.data.data;
                const meta = response.data.meta;
                
                console.log(`✅ Loaded ${customers.length} customers`);
                
                hideLoading();
                renderCustomersTable(customers);
                renderPagination(meta);
            } else {
                throw new Error(response.data.message || 'Customers API returned error');
            }
        })
        .catch(function(error) {
            console.error('❌ Error loading customers:', error);
            
            hideLoading();
            showEmptyState();
            
            if (error.response) {
                console.log('Error details:', error.response.data);
                
                if (error.response.status === 403) {
                    showToast('Access denied. Please check your admin permissions.', 'error');
                } else if (error.response.status === 401) {
                    showToast('Authentication required. Please login again.', 'error');
                } else {
                    showToast('Failed to load customers: ' + (error.response.data.message || 'Unknown error'), 'error');
                }
            } else {
                showToast('Network error: Failed to load customers', 'error');
            }
            
            throw error; // Re-throw for promise chain
        });
}

// Show loading state
function showLoading() {
    document.getElementById('loadingState').classList.remove('hidden');
    document.getElementById('tableContainer').classList.add('hidden');
    document.getElementById('emptyState').classList.add('hidden');
    document.getElementById('paginationContainer').classList.add('hidden');
}

// Hide loading state
function hideLoading() {
    document.getElementById('loadingState').classList.add('hidden');
}

// Show empty state
function showEmptyState() {
    document.getElementById('emptyState').classList.remove('hidden');
    document.getElementById('tableContainer').classList.add('hidden');
    document.getElementById('paginationContainer').classList.add('hidden');
}

// Render customers table
function renderCustomersTable(customers) {
    const tbody = document.getElementById('customersTableBody');
    
    if (customers.length === 0) {
        showEmptyState();
        return;
    }

    tbody.innerHTML = customers.map(customer => `
        <tr class="hover:bg-gray-50">
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center">
                        <span class="text-sm font-medium text-gray-700">${customer.name.charAt(0).toUpperCase()}</span>
                    </div>
                    <div class="ml-4">
                        <div class="text-sm font-medium text-gray-900">${escapeHtml(customer.name)}</div>
                        <div class="text-sm text-gray-500">ID: ${customer.id}</div>
                    </div>
                </div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900">${escapeHtml(customer.email)}</div>
                <div class="text-sm text-gray-500">${customer.phone ? escapeHtml(customer.phone) : 'No phone'}</div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full ${customer.status === 'Active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">
                    ${customer.status}
                </span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                ${customer.total_orders}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                $${formatCurrency(customer.total_spent)}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                ${formatDate(customer.created_at)}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                <div class="flex space-x-2">
                    <button onclick="viewCustomer(${customer.id})" 
                            class="text-blue-600 hover:text-blue-900 p-1 rounded" title="View">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                    <button onclick="editCustomer(${customer.id})" 
                            class="text-indigo-600 hover:text-indigo-900 p-1 rounded" title="Edit">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </button>
                    <button onclick="deleteCustomer(${customer.id}, '${escapeHtml(customer.name)}')" 
                            class="text-red-600 hover:text-red-900 p-1 rounded" title="Delete">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </div>
            </td>
        </tr>
    `).join('');

    document.getElementById('tableContainer').classList.remove('hidden');
    document.getElementById('emptyState').classList.add('hidden');
}

// Render pagination controls
function renderPagination(meta) {
    if (meta.total === 0) {
        document.getElementById('paginationContainer').classList.add('hidden');
        return;
    }

    // Update pagination info
    document.getElementById('paginationInfo').textContent = 
        `Showing ${meta.from} to ${meta.to} of ${meta.total} customers`;

    // Generate pagination controls
    const controls = [];
    
    // Previous button
    controls.push(`
        <button onclick="changePage(${meta.current_page - 1})" 
                ${meta.current_page <= 1 ? 'disabled' : ''} 
                class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"/>
            </svg>
        </button>
    `);

    // Page numbers
    for (let i = 1; i <= meta.last_page; i++) {
        if (i === 1 || i === meta.last_page || (i >= meta.current_page - 2 && i <= meta.current_page + 2)) {
            controls.push(`
                <button onclick="changePage(${i})" 
                        class="relative inline-flex items-center px-4 py-2 border text-sm font-medium ${
                            i === meta.current_page 
                                ? 'bg-blue-50 border-blue-500 text-blue-600 z-10' 
                                : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50'
                        }">
                    ${i}
                </button>
            `);
        } else if (i === meta.current_page - 3 || i === meta.current_page + 3) {
            controls.push(`<span class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700">...</span>`);
        }
    }

    // Next button
    controls.push(`
        <button onclick="changePage(${meta.current_page + 1})" 
                ${meta.current_page >= meta.last_page ? 'disabled' : ''} 
                class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
            </svg>
        </button>
    `);

    document.getElementById('paginationControls').innerHTML = controls.join('');
    document.getElementById('paginationContainer').classList.remove('hidden');
}

// Change page
function changePage(page) {
    if (page >= 1) {
        currentPage = page;
        loadCustomers();
    }
}

// Modal functions
function openAddCustomerModal() {
    document.getElementById('addCustomerModal').classList.remove('hidden');
    document.getElementById('addCustomerForm').reset();
}

function closeAddCustomerModal() {
    document.getElementById('addCustomerModal').classList.add('hidden');
}

function openEditCustomerModal() {
    document.getElementById('editCustomerModal').classList.remove('hidden');
}

function closeEditCustomerModal() {
    document.getElementById('editCustomerModal').classList.add('hidden');
}

function openViewCustomerModal() {
    document.getElementById('viewCustomerModal').classList.remove('hidden');
}

function closeViewCustomerModal() {
    document.getElementById('viewCustomerModal').classList.add('hidden');
}

// Add customer
function handleAddCustomer(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const data = Object.fromEntries(formData.entries());
    
    const submitBtn = document.getElementById('addCustomerBtn');
    const originalText = submitBtn.textContent;
    submitBtn.disabled = true;
    submitBtn.textContent = 'Adding...';
    
    axios.post(`${API_BASE_URL}/customers`, data)
        .then(function(response) {
            showToast('Customer added successfully!', 'success');
            closeAddCustomerModal();
            loadCustomers();
            loadCustomerStatistics();
        })
        .catch(function(error) {
            console.error('Error adding customer:', error);
            
            if (error.response && error.response.data && error.response.data.errors) {
                const errors = error.response.data.errors;
                const errorMessage = Object.values(errors).flat().join(', ');
                showToast(errorMessage, 'error');
            } else {
                showToast('Failed to add customer', 'error');
            }
        })
        .finally(function() {
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
        });
}

// Edit customer
function editCustomer(customerId) {
    const customer = customers.find(c => c.id === customerId);
    if (!customer) {
        showToast('Customer not found', 'error');
        return;
    }
    
    // Populate form
    document.getElementById('editCustomerId').value = customer.id;
    document.getElementById('editCustomerName').value = customer.name;
    document.getElementById('editCustomerEmail').value = customer.email;
    document.getElementById('editCustomerPhone').value = customer.phone || '';
    document.getElementById('editCustomerStatus').value = customer.status.toLowerCase();
    document.getElementById('editCustomerPassword').value = '';
    document.getElementById('editCustomerPasswordConfirmation').value = '';
    
    openEditCustomerModal();
}

// Handle edit customer form submission
function handleEditCustomer(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const data = Object.fromEntries(formData.entries());
    const customerId = data.id;
    
    // Remove empty password fields
    if (!data.password) {
        delete data.password;
        delete data.password_confirmation;
    }
    
    const submitBtn = document.getElementById('editCustomerBtn');
    const originalText = submitBtn.textContent;
    submitBtn.disabled = true;
    submitBtn.textContent = 'Updating...';
    
    axios.put(`${API_BASE_URL}/customers/${customerId}`, data)
        .then(function(response) {
            showToast('Customer updated successfully!', 'success');
            closeEditCustomerModal();
            loadCustomers();
            loadCustomerStatistics();
        })
        .catch(function(error) {
            console.error('Error updating customer:', error);
            
            if (error.response && error.response.data && error.response.data.errors) {
                const errors = error.response.data.errors;
                const errorMessage = Object.values(errors).flat().join(', ');
                showToast(errorMessage, 'error');
            } else {
                showToast('Failed to update customer', 'error');
            }
        })
        .finally(function() {
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
        });
}

// View customer details
function viewCustomer(customerId) {
    axios.get(`${API_BASE_URL}/customers/${customerId}`)
        .then(function(response) {
            const customer = response.data.data;
            renderCustomerDetails(customer);
            openViewCustomerModal();
        })
        .catch(function(error) {
            console.error('Error loading customer details:', error);
            showToast('Failed to load customer details', 'error');
        });
}

// Render customer details in view modal
function renderCustomerDetails(customer) {
    const detailsContainer = document.getElementById('customerDetails');
    
    detailsContainer.innerHTML = `
        <div class="grid grid-cols-2 gap-6">
            <div>
                <h4 class="text-lg font-semibold text-gray-900 mb-4">Basic Information</h4>
                <div class="space-y-3">
                    <div>
                        <label class="text-sm font-medium text-gray-600">Name</label>
                        <p class="text-sm text-gray-900">${escapeHtml(customer.name)}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-600">Email</label>
                        <p class="text-sm text-gray-900">${escapeHtml(customer.email)}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-600">Phone</label>
                        <p class="text-sm text-gray-900">${customer.phone ? escapeHtml(customer.phone) : 'Not provided'}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-600">Status</label>
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full ${customer.status === 'Active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">
                            ${customer.status}
                        </span>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-600">Member Since</label>
                        <p class="text-sm text-gray-900">${formatDate(customer.created_at)}</p>
                    </div>
                </div>
            </div>
            
            <div>
                <h4 class="text-lg font-semibold text-gray-900 mb-4">Order Statistics</h4>
                <div class="space-y-3">
                    <div>
                        <label class="text-sm font-medium text-gray-600">Total Orders</label>
                        <p class="text-sm text-gray-900">${customer.total_orders}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-600">Total Spent</label>
                        <p class="text-sm text-gray-900">$${formatCurrency(customer.total_spent)}</p>
                    </div>
                </div>
                
                <h5 class="text-md font-semibold text-gray-900 mt-6 mb-3">Recent Orders</h5>
                <div class="space-y-2 max-h-40 overflow-y-auto">
                    ${customer.orders && customer.orders.length > 0 
                        ? customer.orders.slice(0, 5).map(order => `
                            <div class="flex justify-between items-center p-2 bg-gray-50 rounded">
                                <div>
                                    <p class="text-sm font-medium">#${order.id}</p>
                                    <p class="text-xs text-gray-500">${formatDate(order.created_at)}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-medium">$${formatCurrency(order.total)}</p>
                                    <p class="text-xs text-gray-500">${order.status}</p>
                                </div>
                            </div>
                        `).join('')
                        : '<p class="text-sm text-gray-500">No orders yet</p>'
                    }
                </div>
            </div>
        </div>
    `;
}

// Delete customer
function deleteCustomer(customerId, customerName) {
    if (!confirm(`Are you sure you want to delete ${customerName}? This action cannot be undone.`)) {
        return;
    }
    
    axios.delete(`${API_BASE_URL}/customers/${customerId}`)
        .then(function(response) {
            showToast('Customer deleted successfully!', 'success');
            loadCustomers();
            loadCustomerStatistics();
        })
        .catch(function(error) {
            console.error('Error deleting customer:', error);
            
            if (error.response && error.response.data && error.response.data.message) {
                showToast(error.response.data.message, 'error');
            } else {
                showToast('Failed to delete customer', 'error');
            }
        });
}

// Utility functions
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function formatCurrency(amount) {
    return new Intl.NumberFormat('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    }).format(amount || 0);
}

function formatDate(dateString) {
    return new Intl.DateTimeFormat('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    }).format(new Date(dateString));
}

function showToast(message, type = 'success') {
    // Use the global AdminDashboard toast function if available
    if (window.AdminDashboard && window.AdminDashboard.showToast) {
        window.AdminDashboard.showToast(message, type);
    } else {
        // Fallback basic alert
        alert(message);
    }
}