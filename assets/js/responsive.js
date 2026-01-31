/**
 * Responsive Sidebar & Navbar Toggle
 * Handles hamburger menu and sidebar visibility on mobile devices
 */

document.addEventListener('DOMContentLoaded', function () {
    // Get elements
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    
    // Check if elements exist (they only exist on mobile screens)
    if (!sidebarToggle || !sidebar || !sidebarOverlay) {
        return;
    }
    
    /**
     * Toggle sidebar visibility
     */
    function toggleSidebar() {
        sidebar.classList.toggle('show');
        sidebarOverlay.classList.toggle('show');
    }
    
    /**
     * Close sidebar
     */
    function closeSidebar() {
        sidebar.classList.remove('show');
        sidebarOverlay.classList.remove('show');
    }
    
    // Hamburger menu click handler
    sidebarToggle.addEventListener('click', function (e) {
        e.stopPropagation();
        toggleSidebar();
    });
    
    // Overlay click handler - close sidebar when clicking overlay
    sidebarOverlay.addEventListener('click', function () {
        closeSidebar();
    });
    
    // Close sidebar when clicking on a sidebar item (navigation link)
    const sidebarItems = sidebar.querySelectorAll('.sidebar-item');
    sidebarItems.forEach(item => {
        item.addEventListener('click', function () {
            // Close sidebar after clicking a link
            closeSidebar();
        });
    });
    
    // Close sidebar when pressing Escape key
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeSidebar();
        }
    });
    
    // Close sidebar when window is resized to desktop size
    let resizeTimer;
    window.addEventListener('resize', function () {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function () {
            // If viewport is > 768px, close sidebar if it was open
            if (window.innerWidth > 768) {
                closeSidebar();
            }
        }, 250);
    });
    
    /**
     * Handle navbar collapse on mobile
     */
    const navbarToggler = document.querySelector('.navbar-toggler');
    if (navbarToggler) {
        navbarToggler.addEventListener('click', function () {
            // Ensure clicking navbar toggler doesn't interfere with sidebar
            event.stopPropagation();
        });
    }
    
    /**
     * Close navbar when clicking on a nav-link (navigation item)
     */
    const navLinks = document.querySelectorAll('.nav-link:not(.dropdown-toggle)');
    navLinks.forEach(link => {
        link.addEventListener('click', function () {
            const navbarCollapse = document.querySelector('.navbar-collapse');
            if (navbarCollapse && navbarCollapse.classList.contains('show')) {
                // Bootstrap's collapse is managed by data-bs-toggle, so just let it be
            }
        });
    });
    
    /**
     * Prevent sidebar overlay click from propagating to other elements
     */
    sidebar.addEventListener('click', function (e) {
        e.stopPropagation();
    });
    
    // Handle click outside sidebar/overlay to close it
    document.addEventListener('click', function (e) {
        const isClickOnSidebar = sidebar.contains(e.target);
        const isClickOnToggle = sidebarToggle.contains(e.target);
        const isClickOnOverlay = sidebarOverlay.contains(e.target);
        
        if (!isClickOnSidebar && !isClickOnToggle && !isClickOnOverlay) {
            // Don't close if clicking inside navbar dropdowns
            const isClickInDropdown = e.target.closest('.dropdown');
            if (!isClickInDropdown) {
                // Optional: close sidebar when clicking outside (uncomment if desired)
                // closeSidebar();
            }
        }
    });
    
    /**
     * Monitor screen size and adjust hamburger button visibility
     */
    function updateHamburgerVisibility() {
        if (window.innerWidth > 992) {
            // Desktop: hide hamburger
            sidebarToggle.style.display = 'none';
            sidebarOverlay.style.display = 'none';
            closeSidebar();
        } else {
            // Mobile/Tablet: show hamburger
            sidebarToggle.style.display = 'block';
            sidebarOverlay.style.display = 'block';
        }
    }
    
    // Initial check
    updateHamburgerVisibility();
    
    // Check on resize
    window.addEventListener('resize', updateHamburgerVisibility);
    
    console.log('✓ Responsive sidebar functionality loaded');
});
