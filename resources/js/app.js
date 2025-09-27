import './bootstrap';
import './axios-simple';

// Initialize CSRF protection for Laravel
document.addEventListener('DOMContentLoaded', async () => {
    try {
        await apiClient.initializeCSRF();
        console.log('CSRF initialized successfully');
    } catch (error) {
        console.error('Failed to initialize CSRF:', error);
    }
});

// Global error handler for unhandled promise rejections
window.addEventListener('unhandledrejection', event => {
    console.error('Unhandled promise rejection:', event.reason);
});

// Utility functions for common UI interactions
window.LuxeMotors = {
    // Show loading spinner
    showLoading: (element) => {
        if (element) {
            element.innerHTML = '<div class="spinner-border spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div>';
            element.disabled = true;
        }
    },

    // Hide loading spinner
    hideLoading: (element, originalText) => {
        if (element) {
            element.innerHTML = originalText;
            element.disabled = false;
        }
    },

    // Show toast notification
    showToast: (message, type = 'success') => {
        // Create toast element
        const toastContainer = document.getElementById('toast-container') || (() => {
            const container = document.createElement('div');
            container.id = 'toast-container';
            container.className = 'position-fixed top-0 end-0 p-3';
            container.style.zIndex = '1070';
            document.body.appendChild(container);
            return container;
        })();

        const toast = document.createElement('div');
        toast.className = `alert alert-${type} alert-dismissible fade show`;
        toast.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        toastContainer.appendChild(toast);

        // Auto remove after 5 seconds
        setTimeout(() => {
            toast.remove();
        }, 5000);
    },

    // Handle API errors
    handleApiError: (error) => {
        let message = 'An unexpected error occurred';
        
        if (error.response && error.response.data) {
            message = error.response.data.message || message;
        } else if (error.message) {
            message = error.message;
        }

        LuxeMotors.showToast(message, 'danger');
    },

    // Format currency
    formatCurrency: (amount) => {
        return new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency: 'USD'
        }).format(amount);
    },

    // Format date
    formatDate: (date) => {
        return new Intl.DateTimeFormat('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        }).format(new Date(date));
    }
};
