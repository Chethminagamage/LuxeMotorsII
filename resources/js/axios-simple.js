import axios from 'axios';

// Basic Axios configuration as shown in lecture
const apiClient = axios.create({
    baseURL: 'http://127.0.0.1:8003',
    headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
    }
});

// Add CSRF token to requests (Laravel requirement)
apiClient.interceptors.request.use(function (config) {
    const token = document.querySelector('meta[name="csrf-token"]');
    if (token) {
        config.headers['X-CSRF-TOKEN'] = token.getAttribute('content');
    }
    return config;
});

// Basic error handling
apiClient.interceptors.response.use(
    response => response,
    error => {
        console.error('API Error:', error);
        return Promise.reject(error);
    }
);

// Export for global use
window.axios = axios;
window.apiClient = apiClient;

// Key use cases as shown in lecture:

// 1. Fetching data from Laravel APIs
export const fetchProducts = async () => {
    try {
        const response = await apiClient.get('/api/v1/admin/products');
        return response.data;
    } catch (error) {
        console.error('Error fetching products:', error);
        throw error;
    }
};

// 2. Sending data to Laravel for processing (e.g., forms)
export const createProduct = async (productData) => {
    try {
        const response = await apiClient.post('/api/v1/admin/products', productData);
        return response.data;
    } catch (error) {
        console.error('Error creating product:', error);
        throw error;
    }
};

// 3. Handling authentication (e.g., tokens with Sanctum)
export const loginUser = async (credentials) => {
    try {
        const response = await apiClient.post('/api/auth/login', credentials);
        if (response.data.token) {
            // Store Sanctum token
            localStorage.setItem('sanctum_token', response.data.token);
            apiClient.defaults.headers.common['Authorization'] = `Bearer ${response.data.token}`;
        }
        return response.data;
    } catch (error) {
        console.error('Login error:', error);
        throw error;
    }
};

console.log('Axios configured for Laravel API communication');