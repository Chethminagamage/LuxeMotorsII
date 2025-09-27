// Luxe Motors Livewire Integration with Axios
document.addEventListener('DOMContentLoaded', function() {
    // Initialize CSRF for all AJAX requests
    window.apiClient.initializeCSRF().catch(console.error);

    // Enhanced Product Management Functions
    window.ProductManager = {
        async loadProducts(page = 1, search = '', sortBy = 'name', sortDirection = 'asc') {
            try {
                const response = await window.luxeMotorsAPI.admin.products.getAll({
                    page,
                    search,
                    sort_by: sortBy,
                    sort_direction: sortDirection
                });
                return response.data;
            } catch (error) {
                window.LuxeMotors.handleApiError(error);
                throw error;
            }
        },

        async createProduct(productData) {
            try {
                const response = await window.luxeMotorsAPI.admin.products.create(productData);
                window.LuxeMotors.showToast('Product created successfully!', 'success');
                return response.data;
            } catch (error) {
                if (error.response && error.response.status === 422) {
                    // Validation errors
                    const errors = error.response.data.errors;
                    Object.keys(errors).forEach(field => {
                        errors[field].forEach(message => {
                            window.LuxeMotors.showToast(message, 'danger');
                        });
                    });
                } else {
                    window.LuxeMotors.handleApiError(error);
                }
                throw error;
            }
        },

        async updateProduct(id, productData) {
            try {
                const response = await window.luxeMotorsAPI.admin.products.update(id, productData);
                window.LuxeMotors.showToast('Product updated successfully!', 'success');
                return response.data;
            } catch (error) {
                window.LuxeMotors.handleApiError(error);
                throw error;
            }
        },

        async deleteProduct(id) {
            if (!window.AdminUtils.confirmDelete('Are you sure you want to delete this product?')) {
                return false;
            }

            try {
                await window.luxeMotorsAPI.admin.products.delete(id);
                window.LuxeMotors.showToast('Product deleted successfully!', 'success');
                return true;
            } catch (error) {
                window.LuxeMotors.handleApiError(error);
                return false;
            }
        }
    };

    // Enhanced Order Management Functions
    window.OrderManager = {
        async loadOrders(filters = {}) {
            try {
                const response = await window.luxeMotorsAPI.admin.orders.getAll(filters);
                return response.data;
            } catch (error) {
                window.LuxeMotors.handleApiError(error);
                throw error;
            }
        },

        async updateOrderStatus(orderId, statusId) {
            try {
                const response = await window.luxeMotorsAPI.admin.orders.update(orderId, {
                    order_status_id: statusId
                });
                window.LuxeMotors.showToast('Order status updated successfully!', 'success');
                return response.data;
            } catch (error) {
                window.LuxeMotors.handleApiError(error);
                throw error;
            }
        },

        async exportOrders(filters = {}) {
            try {
                const response = await window.apiClient.get('/api/admin/orders/export', {
                    params: filters,
                    responseType: 'blob'
                });
                
                // Create download link
                const url = window.URL.createObjectURL(new Blob([response.data]));
                const link = document.createElement('a');
                link.href = url;
                link.setAttribute('download', `orders-${new Date().toISOString().split('T')[0]}.csv`);
                document.body.appendChild(link);
                link.click();
                link.remove();
                
                window.LuxeMotors.showToast('Orders exported successfully!', 'success');
            } catch (error) {
                window.LuxeMotors.handleApiError(error);
                throw error;
            }
        }
    };

    // Enhanced Customer Management Functions
    window.CustomerManager = {
        async loadCustomers(filters = {}) {
            try {
                const response = await window.luxeMotorsAPI.admin.customers.getAll(filters);
                return response.data;
            } catch (error) {
                window.LuxeMotors.handleApiError(error);
                throw error;
            }
        },

        async exportCustomers(filters = {}) {
            try {
                const response = await window.apiClient.get('/api/admin/customers/export', {
                    params: filters,
                    responseType: 'blob'
                });
                
                const url = window.URL.createObjectURL(new Blob([response.data]));
                const link = document.createElement('a');
                link.href = url;
                link.setAttribute('download', `customers-${new Date().toISOString().split('T')[0]}.csv`);
                document.body.appendChild(link);
                link.click();
                link.remove();
                
                window.LuxeMotors.showToast('Customers exported successfully!', 'success');
            } catch (error) {
                window.LuxeMotors.handleApiError(error);
                throw error;
            }
        }
    };

    // Real-time notifications using broadcasting (if enabled)
    if (typeof window.Echo !== 'undefined') {
        // Listen for new orders
        window.Echo.private('admin-orders')
            .listen('OrderCreated', (event) => {
                window.LuxeMotors.showToast(
                    `New order #${event.order_number} from ${event.customer_name}`,
                    'info'
                );
                
                // Refresh order data if on orders page
                if (window.location.pathname.includes('/admin/orders')) {
                    window.Livewire.emit('refreshOrders');
                }
            })
            .listen('OrderStatusChanged', (event) => {
                window.LuxeMotors.showToast(
                    `Order #${event.order_number} status changed to ${event.current_status_name}`,
                    'info'
                );
                
                if (window.location.pathname.includes('/admin/orders')) {
                    window.Livewire.emit('refreshOrders');
                }
            });
    }

    // Enhanced form handling with Axios
    window.FormHandler = {
        async submitForm(formElement, url, method = 'POST') {
            const formData = new FormData(formElement);
            const data = Object.fromEntries(formData);
            
            try {
                let response;
                switch (method.toUpperCase()) {
                    case 'POST':
                        response = await window.apiClient.post(url, data);
                        break;
                    case 'PUT':
                        response = await window.apiClient.put(url, data);
                        break;
                    case 'PATCH':
                        response = await window.apiClient.patch(url, data);
                        break;
                    default:
                        throw new Error(`Unsupported method: ${method}`);
                }
                
                window.LuxeMotors.showToast('Form submitted successfully!', 'success');
                return response.data;
            } catch (error) {
                window.LuxeMotors.handleApiError(error);
                throw error;
            }
        },

        async uploadFile(fileInput, url, onProgress = null) {
            const file = fileInput.files[0];
            if (!file) {
                throw new Error('No file selected');
            }

            try {
                const response = await window.apiClient.uploadFile(url, file, onProgress);
                window.LuxeMotors.showToast('File uploaded successfully!', 'success');
                return response.data;
            } catch (error) {
                window.LuxeMotors.handleApiError(error);
                throw error;
            }
        }
    };

    // Analytics dashboard enhancements
    window.AnalyticsManager = {
        async loadDashboardData(dateRange = 30) {
            try {
                const response = await window.apiClient.get('/api/admin/analytics', {
                    params: { date_range: dateRange }
                });
                return response.data;
            } catch (error) {
                window.LuxeMotors.handleApiError(error);
                throw error;
            }
        },

        async exportAnalytics(dateRange = 30, format = 'csv') {
            try {
                const response = await window.apiClient.get('/api/admin/analytics/export', {
                    params: { date_range: dateRange, format },
                    responseType: 'blob'
                });
                
                const url = window.URL.createObjectURL(new Blob([response.data]));
                const link = document.createElement('a');
                link.href = url;
                link.setAttribute('download', `analytics-${dateRange}days.${format}`);
                document.body.appendChild(link);
                link.click();
                link.remove();
                
                window.LuxeMotors.showToast('Analytics exported successfully!', 'success');
            } catch (error) {
                window.LuxeMotors.handleApiError(error);
                throw error;
            }
        }
    };

    console.log('Luxe Motors Axios integration initialized successfully');
});