// Transaction handling
export const initializeTransactions = () => {
    setupTransactionDetails();
};

// Setup transaction details handlers
const setupTransactionDetails = () => {
    // Get all transaction detail buttons
    const detailButtons = document.querySelectorAll('.show-transaction-details');
    
    // If no buttons found, exit early
    if (detailButtons.length === 0) {
        return;
    }
    
    detailButtons.forEach(button => {
        button.addEventListener('click', async (e) => {
            // Check if this is a Bootstrap modal trigger button
            if (button.getAttribute('data-bs-toggle') === 'modal') {
                // This button is handled by Bootstrap's modal, no need for custom handling
                return;
            }
            
            e.preventDefault();
            
            // Get the transaction ID from data attribute
            const transactionId = button.getAttribute('data-transaction-id');
            
            if (transactionId) {
                const url = `/transactions/${transactionId}`;
                handleTransactionNavigation(url);
                return;
            }
            
            // Try to get URL from direct attributes
            const dataUrl = button.getAttribute('data-url');
            if (dataUrl) {
                handleTransactionNavigation(dataUrl);
                return;
            }
            
            // Try to get href if it's an anchor
            if (button.tagName === 'A' && button.href) {
                handleTransactionNavigation(button.href);
                return;
            }
            
            // Check for nested or parent anchors
            const nestedAnchor = button.querySelector('a');
            if (nestedAnchor && nestedAnchor.href) {
                handleTransactionNavigation(nestedAnchor.href);
                return;
            }
            
            const parentAnchor = button.closest('a');
            if (parentAnchor && parentAnchor.href) {
                handleTransactionNavigation(parentAnchor.href);
                return;
            }
            
            // No URL found - log the button for debugging
            console.warn('Could not find transaction URL. This button is likely intended to open a modal only.');
        });
    });
};

// Handle transaction navigation
async function handleTransactionNavigation(url) {
    try {
        // Ensure CSRF token is set before making the request
        ensureCsrfToken();
        // Make GET request to the URL
        const response = await window.axios.get(url);
        // Navigate to the URL
        window.location.href = url;
    } catch (error) {
        console.error('Error navigating to transaction:', error);
    }
}

// Ensure CSRF token is set in axios headers
const ensureCsrfToken = () => {
    const token = document.querySelector('meta[name="csrf-token"]');
    if (token) {
        window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
    }
};

// Make function available globally for direct calling from Blade templates
window.initializeTransactions = initializeTransactions;

// Initialize when document is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeTransactions);
} else {
    initializeTransactions();
} 