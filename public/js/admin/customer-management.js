/**
 * Customer Management JavaScript - Perfect CRUD Implementation with Axios
 * Following lecture standards for API integration and user experience
 */

class CustomerManager {
    constructor() {
        this.apiToken = null;
        this.currentPage = 1;
        this.perPage = 10;
        this.searchQuery = '';
        this.isLoading = false;
        
        this.setupAxios();
        this.init();
    }

    setupAxios() {
        axios.defaults.baseURL = window.location.origin;
        axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
        axios.defaults.headers.common['Accept'] = 'application/json';
        axios.defaults.headers.common['Content-Type'] = 'application/json';

        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        if (csrfToken) {
            axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken.getAttribute('content');
        }

        axios.interceptors.request.use(
            (config) => {
                if (this.apiToken) {
                    config.headers.Authorization = `Bearer ${this.apiToken}`;
                }
                return config;
            },
            (error) => Promise.reject(error)
        );

        axios.interceptors.response.use(
            (response) => response,
            (error) => {
                console.error('API Error:', error.response?.data || error.message);
                
                if (error.response?.status === 401) {
                    this.handleAuthenticationError();
                } else if (error.response?.status === 422) {
                    this.handleValidationError(error.response.data);
                } else if (error.response?.status >= 500) {
                    this.showNotification('Server error occurred. Please try again later.', 'error');
                }
                
                return Promise.reject(error);
            }
        );
    }

    async init() {
        try {
            this.showLoading();
            await this.getAuthToken();
            await this.loadCustomers();
            await this.loadStatistics();
            this.bindEventListeners();
            this.showNotification('Customer data loaded successfully!', 'success');
        } catch (error) {
            console.error('Initialization error:', error);
            this.showNotification('Failed to initialize customer management system.', 'error');
        } finally {
            this.hideLoading();
        }
    }

    async getAuthToken() {
        try {
            const response = await axios.post('/api/v1/admin/auth/token');
            
            if (response.data.success) {
                this.apiToken = response.data.token;
                console.log('Authentication successful:', response.data.user);
                return true;
            } else {
                throw new Error('Failed to get authentication token');
            }
        } catch (error) {
            console.error('Authentication error:', error);
            this.handleAuthenticationError();
            throw error;
        }
    }

    async loadCustomers(page = 1, search = '') {
        try {
            this.isLoading = true;
            this.updateLoadingState(true);

            const params = {
                page: page,
                per_page: this.perPage,
                search: search
            };

            const response = await axios.get('/api/v1/admin/customers', { params });

            if (response.data.success) {
                this.displayCustomers(response.data.data);
                this.updatePagination(response.data.pagination);
                this.currentPage = page;
                this.searchQuery = search;
            } else {
                throw new Error(response.data.message || 'Failed to load customers');
            }
        } catch (error) {
            console.error('Error loading customers:', error);
            this.showNotification('Failed to load customers. Please refresh the page.', 'error');
            this.displayCustomers([]);
        } finally {
            this.isLoading = false;
            this.updateLoadingState(false);
        }
    }

    async loadStatistics() {
        try {
            const response = await axios.get('/api/v1/admin/customers-stats');

            if (response.data.success) {
                this.displayStatistics(response.data.data);
            } else {
                throw new Error(response.data.message || 'Failed to load statistics');
            }
        } catch (error) {
            console.error('Error loading statistics:', error);
            this.showNotification('Failed to load customer statistics.', 'warning');
        }
    }

    async createCustomer(formData) {
        try {
            this.updateButtonLoading('create-customer-btn', true);

            const response = await axios.post('/api/v1/admin/customers', formData);

            if (response.data.success) {
                this.showNotification('Customer created successfully!', 'success');
                await this.loadCustomers(1, this.searchQuery);
                await this.loadStatistics();
                this.closeModal('createCustomerModal');
                this.resetForm('createCustomerForm');
                return response.data.data;
            } else {
                throw new Error(response.data.message || 'Failed to create customer');
            }
        } catch (error) {
            if (error.response?.status === 422) {
                this.handleValidationError(error.response.data);
            } else {
                this.showNotification(error.response?.data?.message || 'Failed to create customer', 'error');
            }
            throw error;
        } finally {
            this.updateButtonLoading('create-customer-btn', false);
        }
    }

    async updateCustomer(id, formData) {
        try {
            this.updateButtonLoading('update-customer-btn', true);

            const response = await axios.put(`/api/v1/admin/customers/${id}`, formData);

            if (response.data.success) {
                this.showNotification('Customer updated successfully!', 'success');
                await this.loadCustomers(this.currentPage, this.searchQuery);
                await this.loadStatistics();
                this.closeModal('editCustomerModal');
                return response.data.data;
            } else {
                throw new Error(response.data.message || 'Failed to update customer');
            }
        } catch (error) {
            if (error.response?.status === 422) {
                this.handleValidationError(error.response.data);
            } else {
                this.showNotification(error.response?.data?.message || 'Failed to update customer', 'error');
            }
            throw error;
        } finally {
            this.updateButtonLoading('update-customer-btn', false);
        }
    }

    async deleteCustomer(id, customerName) {
        try {
            if (!confirm(`Are you sure you want to delete customer "${customerName}"? This action cannot be undone.`)) {
                return false;
            }

            this.updateButtonLoading(`delete-btn-${id}`, true);

            const response = await axios.delete(`/api/v1/admin/customers/${id}`);

            if (response.data.success) {
                this.showNotification('Customer deleted successfully!', 'success');
                await this.loadCustomers(this.currentPage, this.searchQuery);
                await this.loadStatistics();
                return true;
            } else {
                throw new Error(response.data.message || 'Failed to delete customer');
            }
        } catch (error) {
            if (error.response?.status === 400) {
                this.showNotification(error.response.data.message, 'warning');
            } else {
                this.showNotification(error.response?.data?.message || 'Failed to delete customer', 'error');
            }
            return false;
        } finally {
            this.updateButtonLoading(`delete-btn-${id}`, false);
        }
    }

    async getCustomer(id) {
        try {
            const response = await axios.get(`/api/v1/admin/customers/${id}`);

            if (response.data.success) {
                return response.data.data;
            } else {
                throw new Error(response.data.message || 'Failed to load customer details');
            }
        } catch (error) {
            console.error('Error loading customer:', error);
            this.showNotification('Failed to load customer details.', 'error');
            throw error;
        }
    }

    displayCustomers(customers) {
        const tbody = document.getElementById('customers-table-body');
        
        if (!tbody) {
            console.error('Customers table body not found');
            return;
        }

        if (customers.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                        <div class="flex flex-col items-center justify-center py-8">
                            <svg class="w-12 h-12 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                            </svg>
                            <p class="text-lg font-medium">No customers found</p>
                            <p class="text-sm text-gray-400">Try adjusting your search criteria or create a new customer</p>
                        </div>
                    </td>
                </tr>
            `;
            return;
        }

                                tbody.innerHTML = customers.map(customer => `
            <tr class="border-b border-gray-200 hover:bg-gray-50 transition-colors duration-200">
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 h-10 w-10">
                            <div class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center">
                                <span class="text-indigo-700 font-medium text-sm">${customer.name.charAt(0).toUpperCase()}</span>
                            </div>
                        </div>
                        <div class="ml-4">
                            <div class="text-sm font-medium text-gray-900">${this.escapeHtml(customer.name)}</div>
                            <div class="text-sm text-gray-500">ID: ${customer.id}</div>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900">${this.escapeHtml(customer.email)}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${
                        customer.status === 'Active' 
                            ? 'bg-green-100 text-green-800' 
                            : 'bg-yellow-100 text-yellow-800'
                    }">
                        ${customer.status}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    ${customer.joined_date}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    <div class="flex items-center justify-end space-x-2">
                        <button onclick="customerManager.editCustomer(${customer.id})" 
                                class="text-indigo-600 hover:text-indigo-900 transition-colors duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </button>
                        <button id="delete-btn-${customer.id}" 
                                onclick="customerManager.deleteCustomer(${customer.id}, '${this.escapeHtml(customer.name)}')" 
                                class="text-red-600 hover:text-red-900 transition-colors duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');
    }

    displayStatistics(stats) {
        const totalElement = document.getElementById('total-customers');
        if (totalElement) totalElement.textContent = stats.total_customers.toLocaleString();

        const recentElement = document.getElementById('recent-customers');
        if (recentElement) recentElement.textContent = stats.recent_customers.toLocaleString();

        const activeElement = document.getElementById('active-customers');
        if (activeElement) activeElement.textContent = stats.active_customers.toLocaleString();

        const growthElement = document.getElementById('growth-rate');
        if (growthElement) {
            const isPositive = stats.growth_rate >= 0;
            growthElement.textContent = `${isPositive ? '+' : ''}${stats.growth_rate}%`;
            growthElement.className = `text-sm font-medium ${isPositive ? 'text-green-600' : 'text-red-600'}`;
        }
    }

    updatePagination(pagination) {
        const paginationElement = document.getElementById('pagination-info');
        if (paginationElement) {
            paginationElement.textContent = 
                `Showing ${pagination.from || 0} to ${pagination.to || 0} of ${pagination.total} customers`;
        }

        const prevButton = document.getElementById('prev-page-btn');
        const nextButton = document.getElementById('next-page-btn');
        
        if (prevButton) {
            prevButton.disabled = pagination.current_page <= 1;
            prevButton.className = `px-3 py-1 text-sm ${
                pagination.current_page <= 1 
                    ? 'text-gray-400 cursor-not-allowed' 
                    : 'text-gray-700 hover:text-indigo-600 cursor-pointer'
            }`;
        }
        
        if (nextButton) {
            nextButton.disabled = !pagination.has_more_pages;
            nextButton.className = `px-3 py-1 text-sm ${
                !pagination.has_more_pages 
                    ? 'text-gray-400 cursor-not-allowed' 
                    : 'text-gray-700 hover:text-indigo-600 cursor-pointer'
            }`;
        }

        const pageInfo = document.getElementById('current-page-info');
        if (pageInfo) {
            pageInfo.textContent = `Page ${pagination.current_page} of ${pagination.last_page}`;
        }
    }

    bindEventListeners() {
        const searchInput = document.getElementById('customer-search');
        if (searchInput) {
            let searchTimeout;
            searchInput.addEventListener('input', (e) => {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    this.loadCustomers(1, e.target.value);
                }, 300);
            });
        }

        const prevButton = document.getElementById('prev-page-btn');
        const nextButton = document.getElementById('next-page-btn');
        
        if (prevButton) {
            prevButton.addEventListener('click', () => {
                if (this.currentPage > 1) {
                    this.loadCustomers(this.currentPage - 1, this.searchQuery);
                }
            });
        }
        
        if (nextButton) {
            nextButton.addEventListener('click', () => {
                this.loadCustomers(this.currentPage + 1, this.searchQuery);
            });
        }

        const createForm = document.getElementById('createCustomerForm');
        if (createForm) {
            createForm.addEventListener('submit', (e) => {
                e.preventDefault();
                this.handleCreateCustomer(e.target);
            });
        }

        const editForm = document.getElementById('editCustomerForm');
        if (editForm) {
            editForm.addEventListener('submit', (e) => {
                e.preventDefault();
                this.handleUpdateCustomer(e.target);
            });
        }

        const refreshButton = document.getElementById('refresh-customers');
        if (refreshButton) {
            refreshButton.addEventListener('click', () => {
                this.loadCustomers(this.currentPage, this.searchQuery);
                this.loadStatistics();
            });
        }
    }

    async handleCreateCustomer(form) {
        try {
            this.clearValidationErrors();
            
            const formData = new FormData(form);
            const customerData = {
                name: formData.get('name'),
                email: formData.get('email'),
                password: formData.get('password'),
                password_confirmation: formData.get('password_confirmation')
            };

            await this.createCustomer(customerData);
        } catch (error) {
            console.error('Create customer error:', error);
        }
    }

    async handleUpdateCustomer(form) {
        try {
            this.clearValidationErrors();
            
            const customerId = form.dataset.customerId;
            const formData = new FormData(form);
            const customerData = {
                name: formData.get('name'),
                email: formData.get('email')
            };

            const password = formData.get('password');
            if (password && password.trim()) {
                customerData.password = password;
                customerData.password_confirmation = formData.get('password_confirmation');
            }

            await this.updateCustomer(customerId, customerData);
        } catch (error) {
            console.error('Update customer error:', error);
        }
    }

    async editCustomer(id) {
        try {
            this.showLoading();
            
            const customer = await this.getCustomer(id);
            
            const form = document.getElementById('editCustomerForm');
            if (form) {
                form.dataset.customerId = id;
                form.querySelector('input[name="name"]').value = customer.name || '';
                form.querySelector('input[name="email"]').value = customer.email || '';
                
                form.querySelector('input[name="password"]').value = '';
                form.querySelector('input[name="password_confirmation"]').value = '';
            }
            
            this.openModal('editCustomerModal');
        } catch (error) {
            console.error('Edit customer error:', error);
        } finally {
            this.hideLoading();
        }
    }

    openModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }

    closeModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }

    resetForm(formId) {
        const form = document.getElementById(formId);
        if (form) {
            form.reset();
            this.clearValidationErrors();
        }
    }

    handleAuthenticationError() {
        this.showNotification('Authentication failed. Please login again.', 'error');
        setTimeout(() => {
            window.location.href = '/admin/login';
        }, 2000);
    }

    handleValidationError(errorData) {
        this.clearValidationErrors();
        
        if (errorData.errors) {
            Object.keys(errorData.errors).forEach(field => {
                const errorElement = document.getElementById(`${field}-error`);
                if (errorElement) {
                    errorElement.textContent = errorData.errors[field][0];
                    errorElement.classList.remove('hidden');
                }
                
                const inputElement = document.querySelector(`[name="${field}"]`);
                if (inputElement) {
                    inputElement.classList.add('border-red-500');
                }
            });
        }
        
        this.showNotification(errorData.message || 'Please correct the validation errors.', 'error');
    }

    clearValidationErrors() {
        document.querySelectorAll('.error-message').forEach(element => {
            element.textContent = '';
            element.classList.add('hidden');
        });
        
        document.querySelectorAll('input, textarea, select').forEach(element => {
            element.classList.remove('border-red-500');
        });
    }

    showLoading() {
        const loader = document.getElementById('main-loader');
        if (loader) loader.classList.remove('hidden');
    }

    hideLoading() {
        const loader = document.getElementById('main-loader');
        if (loader) loader.classList.add('hidden');
    }

    updateLoadingState(isLoading) {
        const tableBody = document.getElementById('customers-table-body');
        if (isLoading && tableBody) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center py-4">
                            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600"></div>
                            <span class="ml-2 text-gray-600">Loading customers...</span>
                        </div>
                    </td>
                </tr>
            `;
        }
    }

    updateButtonLoading(buttonId, isLoading) {
        const button = document.getElementById(buttonId);
        if (button) {
            if (isLoading) {
                button.disabled = true;
                button.innerHTML = `
                    <div class="flex items-center">
                        <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-white mr-2"></div>
                        Processing...
                    </div>
                `;
            } else {
                button.disabled = false;
                if (buttonId.includes('create')) {
                    button.textContent = 'Create Customer';
                } else if (buttonId.includes('update')) {
                    button.textContent = 'Update Customer';
                } else if (buttonId.includes('delete')) {
                    button.innerHTML = `
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    `;
                }
            }
        }
    }

    showNotification(message, type = 'info') {
        const existingNotifications = document.querySelectorAll('.notification-toast');
        existingNotifications.forEach(notification => notification.remove());

        const notification = document.createElement('div');
        notification.className = `notification-toast fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg max-w-md transform transition-all duration-300 ease-in-out`;
        
        const colors = {
            success: 'bg-green-500 text-white',
            error: 'bg-red-500 text-white',
            warning: 'bg-yellow-500 text-white',
            info: 'bg-blue-500 text-white'
        };

        notification.className += ` ${colors[type] || colors.info}`;
        notification.innerHTML = `
            <div class="flex items-center">
                <div class="flex-1">${message}</div>
                <button onclick="this.parentElement.parentElement.remove()" class="ml-2 text-white hover:text-gray-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        `;

        document.body.appendChild(notification);

        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 5000);
    }

    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
}

// Initialize customer management when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    window.customerManager = new CustomerManager();
});