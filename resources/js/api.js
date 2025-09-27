import axios from 'axios';

// Create Axios instance with configuration
const api = axios.create({
    baseURL: 'http://127.0.0.1:8080', // Laravel development server
    timeout: 10000,
    headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
    },
    withCredentials: true, // Include cookies for CSRF protection
});

// Request interceptor to add CSRF token
api.interceptors.request.use(
    (config) => {
        // Get CSRF token from meta tag
        const token = document.querySelector('meta[name="csrf-token"]');
        if (token) {
            config.headers['X-CSRF-TOKEN'] = token.getAttribute('content');
        }

        // Add Sanctum token if exists (for API requests)
        const sanctumToken = localStorage.getItem('sanctum_token');
        if (sanctumToken) {
            config.headers['Authorization'] = `Bearer ${sanctumToken}`;
        }

        return config;
    },
    (error) => {
        return Promise.reject(error);
    }
);

// Response interceptor for handling common errors
api.interceptors.response.use(
    (response) => {
        return response;
    },
    (error) => {
        // Handle common HTTP errors
        if (error.response) {
            const { status, data } = error.response;
            
            switch (status) {
                case 401:
                    // Unauthorized - redirect to login
                    if (window.location.pathname !== '/admin/login') {
                        localStorage.removeItem('sanctum_token');
                        window.location.href = '/admin/login';
                    }
                    break;
                case 403:
                    // Forbidden
                    console.error('Access forbidden:', data.message);
                    break;
                case 422:
                    // Validation errors
                    console.error('Validation errors:', data.errors);
                    break;
                case 500:
                    // Server error
                    console.error('Server error:', data.message || 'Internal server error');
                    break;
                default:
                    console.error('HTTP error:', status, data.message);
            }
        } else if (error.request) {
            // Network error
            console.error('Network error:', error.message);
        }

        return Promise.reject(error);
    }
);

// Helper methods for common requests
export const apiClient = {
    // GET request
    get: (url, config = {}) => api.get(url, config),
    
    // POST request
    post: (url, data = {}, config = {}) => api.post(url, data, config),
    
    // PUT request
    put: (url, data = {}, config = {}) => api.put(url, data, config),
    
    // PATCH request
    patch: (url, data = {}, config = {}) => api.patch(url, data, config),
    
    // DELETE request
    delete: (url, config = {}) => api.delete(url, config),

    // Initialize CSRF cookie (required for Sanctum)
    initializeCSRF: () => api.get('/sanctum/csrf-cookie'),

    // File upload
    uploadFile: (url, file, onUploadProgress) => {
        const formData = new FormData();
        formData.append('file', file);
        
        return api.post(url, formData, {
            headers: {
                'Content-Type': 'multipart/form-data',
            },
            onUploadProgress,
        });
    },

    // Batch requests
    all: (requests) => axios.all(requests),
    spread: (callback) => axios.spread(callback),
};

// Export default api instance
export default api;

// Example usage functions for your Luxe Motors application
export const luxeMotorsAPI = {
    // Product API calls
    products: {
        getAll: (params = {}) => apiClient.get('/api/products', { params }),
        getById: (id) => apiClient.get(`/api/products/${id}`),
        create: (data) => apiClient.post('/api/products', data),
        update: (id, data) => apiClient.put(`/api/products/${id}`, data),
        delete: (id) => apiClient.delete(`/api/products/${id}`),
        search: (query) => apiClient.get('/api/products/search', { params: { q: query } }),
    },

    // Customer API calls
    customers: {
        getProfile: () => apiClient.get('/api/customer/profile'),
        updateProfile: (data) => apiClient.put('/api/customer/profile', data),
        getOrders: () => apiClient.get('/api/customer/orders'),
    },

    // Cart API calls
    cart: {
        get: () => apiClient.get('/api/cart'),
        add: (productId, quantity) => apiClient.post('/api/cart/items', { product_id: productId, quantity }),
        update: (itemId, quantity) => apiClient.put(`/api/cart/items/${itemId}`, { quantity }),
        remove: (itemId) => apiClient.delete(`/api/cart/items/${itemId}`),
        clear: () => apiClient.delete('/api/cart'),
    },

    // Wishlist API calls
    wishlist: {
        get: () => apiClient.get('/api/wishlist'),
        add: (productId) => apiClient.post('/api/wishlist/items', { product_id: productId }),
        remove: (itemId) => apiClient.delete(`/api/wishlist/items/${itemId}`),
    },

    // Order API calls
    orders: {
        create: (data) => apiClient.post('/api/orders', data),
        get: (id) => apiClient.get(`/api/orders/${id}`),
        getAll: () => apiClient.get('/api/orders'),
        cancel: (id) => apiClient.patch(`/api/orders/${id}/cancel`),
    },

    // Authentication API calls (for Sanctum)
    auth: {
        login: (credentials) => apiClient.post('/api/login', credentials),
        logout: () => apiClient.post('/api/logout'),
        register: (userData) => apiClient.post('/api/register', userData),
        user: () => apiClient.get('/api/user'),
    },

    // Admin API calls
    admin: {
        dashboard: () => apiClient.get('/api/admin/dashboard'),
        products: {
            getAll: (params = {}) => apiClient.get('/api/admin/products', { params }),
            create: (data) => apiClient.post('/api/admin/products', data),
            update: (id, data) => apiClient.put(`/api/admin/products/${id}`, data),
            delete: (id) => apiClient.delete(`/api/admin/products/${id}`),
        },
        orders: {
            getAll: (params = {}) => apiClient.get('/api/admin/orders', { params }),
            update: (id, data) => apiClient.put(`/api/admin/orders/${id}`, data),
        },
        customers: {
            getAll: (params = {}) => apiClient.get('/api/admin/customers', { params }),
        },
    },
};