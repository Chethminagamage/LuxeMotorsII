import axios from 'axios';

// Configure Axios defaults
window.axios = axios;

// Set default headers
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
window.axios.defaults.headers.common['Accept'] = 'application/json';
window.axios.defaults.withCredentials = true;

// Set base URL
window.axios.defaults.baseURL = window.location.origin;

// Add CSRF token to all requests
const token = document.head.querySelector('meta[name="csrf-token"]');
if (token) {
    window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
} else {
    console.error('CSRF token not found: https://laravel.com/docs/csrf#csrf-x-csrf-token');
}

// Global response interceptor
window.axios.interceptors.response.use(
    response => response,
    error => {
        // Handle 419 (CSRF token mismatch)
        if (error.response && error.response.status === 419) {
            console.error('CSRF token mismatch. Please refresh the page.');
            // Optionally reload the page
            // window.location.reload();
        }
        
        return Promise.reject(error);
    }
);
