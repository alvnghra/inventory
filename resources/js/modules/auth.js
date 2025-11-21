// Authentication handling
export const initializeAuth = () => {
    setupLogoutHandler();
};

// Setup logout handler
const setupLogoutHandler = () => {
    const logoutForm = document.getElementById('logout-form');
    if (logoutForm) {
        logoutForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            try {
                // Ensure CSRF token is set before making the request
                ensureCsrfToken();
                await window.axios.post('/logout');
                window.location.href = '/login';
            } catch (error) {
                console.error('Logout failed:', error);
            }
        });
    }
};

// Ensure CSRF token is set in axios headers
const ensureCsrfToken = () => {
    const token = document.querySelector('meta[name="csrf-token"]');
    if (token) {
        window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
    }
};

// Make function available globally for direct calling from Blade templates
window.initializeAuth = initializeAuth;

// Initialize when document is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeAuth);
} else {
    initializeAuth();
} 