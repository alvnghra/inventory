// Dashboard functionality
export const initializeDashboard = () => {
    updateDateTime();
    setInterval(updateDateTime, 1000);
};

// Update date time
const updateDateTime = () => {
    const element = document.getElementById('currentDateTime');
    if (element) {
        const now = new Date();
        element.innerHTML = `<i class="far fa-calendar-alt me-1"></i> ${formatDate(now)}`;
    }
};

// Format date
const formatDate = (date) => {
    const options = { 
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: false
    };
    return date.toLocaleString('en-GB', options);
};

// Make function available globally for direct calling from Blade templates
window.initializeDashboard = initializeDashboard;

// Initialize when document is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeDashboard);
} else {
    initializeDashboard();
} 