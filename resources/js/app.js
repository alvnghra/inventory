import './bootstrap';
import * as bootstrap from 'bootstrap';

// Import modules
import './modules/auth';
import './modules/transactions';
import './modules/dashboard';

// Make Bootstrap available globally
window.bootstrap = bootstrap;

// Global state management
const AppState = {
    theme: localStorage.getItem('theme') || 'light',
    sidebarCollapsed: localStorage.getItem('sidebarCollapsed') === 'true',
    init() {
        this.setupCSRF();
        this.setupAxiosInterceptors();
        this.initializeUI();
        this.initializeBootstrapComponents();
    },
    setupCSRF() {
        const token = document.querySelector('meta[name="csrf-token"]');
        
        if (token) {
            window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
        } else {
            console.error('CSRF token not found');
            
            // Try again after a short delay in case DOM is still loading
            setTimeout(() => {
                const retryToken = document.querySelector('meta[name="csrf-token"]');
                if (retryToken) {
                    window.axios.defaults.headers.common['X-CSRF-TOKEN'] = retryToken.content;
                }
            }, 500);
        }
    },
    setupAxiosInterceptors() {
        window.axios.interceptors.response.use(
            response => response,
            error => {
                if (error.response?.status === 401) {
                    window.location.href = '/login';
                }
                return Promise.reject(error);
            }
        );
    },
    initializeUI() {
        // Execute immediately rather than waiting for DOMContentLoaded
        // to avoid flickering when page loads
        this.initializeSidebar();
        this.initializeTheme();
    },
    initializeBootstrapComponents() {
        document.addEventListener('DOMContentLoaded', () => {
            // Initialize all tooltips
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });

            // Initialize all popovers
            const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
            popoverTriggerList.map(function (popoverTriggerEl) {
                return new bootstrap.Popover(popoverTriggerEl);
            });

            // Auto-hide alerts after 5 seconds
            const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
            alerts.forEach(alert => {
                setTimeout(() => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
        });
    },
    initializeSidebar() {
        const sidebar = document.getElementById('sidebar');
        const content = document.getElementById('content');
        const backdrop = document.getElementById('backdrop');
        const sidebarToggleBtn = document.getElementById('toggle-sidebar-btn');

        if (!sidebar || !content) {
            console.error('Critical sidebar elements not found');
            return;
        }

        // Initialize sidebar state from localStorage
        if (window.innerWidth > 768 && this.sidebarCollapsed) {
            sidebar.classList.add('collapsed');
            content.classList.add('expanded');
        }

        // Add direct click handler for the sidebar toggle button
        if (sidebarToggleBtn) {
            // Use direct onclick to ensure it works
            sidebarToggleBtn.onclick = (event) => {
                event.preventDefault();
                
                if (window.innerWidth <= 768) {
                    sidebar.classList.toggle('mobile-shown');
                    if (backdrop) backdrop.classList.toggle('shown');
                } else {
                    sidebar.classList.toggle('collapsed');
                    content.classList.toggle('expanded');
                    this.sidebarCollapsed = sidebar.classList.contains('collapsed');
                    localStorage.setItem('sidebarCollapsed', this.sidebarCollapsed);
                }
            };
        }

        // Backdrop click handler for mobile
        if (backdrop) {
            backdrop.onclick = () => {
                sidebar.classList.remove('mobile-shown');
                backdrop.classList.remove('shown');
            };
        }

        // Window resize handler
        window.addEventListener('resize', () => {
            if (window.innerWidth > 768) {
                sidebar.classList.remove('mobile-shown');
                if (backdrop) backdrop.classList.remove('shown');
            }
        });
    },
    initializeTheme() {
        // Find existing theme toggle button instead of creating a new one
        const themeToggleBtn = document.getElementById('theme-toggle-btn');
        const themeIcon = document.getElementById('theme-icon');
        
        if (!themeToggleBtn || !themeIcon) {
            console.error('Theme toggle elements not found');
            return;
        }

        // Set initial theme state
        if (this.theme === 'dark') {
            document.body.setAttribute('data-theme', 'dark');
            // Update icon to sun for dark mode
            themeIcon.classList.remove('fa-moon');
            themeIcon.classList.add('fa-sun');
        }

        // Add direct click handler for theme toggle
        themeToggleBtn.onclick = (event) => {
            event.preventDefault();
            
            if (document.body.getAttribute('data-theme') === 'dark') {
                // Switch to light theme
                document.body.removeAttribute('data-theme');
                themeIcon.classList.remove('fa-sun');
                themeIcon.classList.add('fa-moon');
                this.theme = 'light';
            } else {
                // Switch to dark theme
                document.body.setAttribute('data-theme', 'dark');
                themeIcon.classList.remove('fa-moon');
                themeIcon.classList.add('fa-sun');
                this.theme = 'dark';
            }
            
            localStorage.setItem('theme', this.theme);
        };
    }
};

// Initialize application
AppState.init();
