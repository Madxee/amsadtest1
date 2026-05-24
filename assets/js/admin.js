/**
 * AMSAD Travel Agency - Admin JavaScript
 * Vanilla JS - No frameworks
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // ============================================
    // Mobile Sidebar Toggle
    // ============================================
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
            if (sidebarOverlay) sidebarOverlay.classList.toggle('active');
        });
        
        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', function() {
                sidebar.classList.remove('active');
                sidebarOverlay.classList.remove('active');
            });
        }
    }
    
    // ============================================
    // Flash Message Auto Dismiss
    // ============================================
    const flashMessages = document.querySelectorAll('.alert');
    flashMessages.forEach(msg => {
        setTimeout(() => {
            msg.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            msg.style.opacity = '0';
            msg.style.transform = 'translateY(-10px)';
            setTimeout(() => msg.remove(), 500);
        }, 5000);
    });
    
    // ============================================
    // Confirm Dialog
    // ============================================
    const confirmElements = document.querySelectorAll('[data-confirm]');
    confirmElements.forEach(el => {
        el.addEventListener('click', function(e) {
            const message = this.dataset.confirm || 'Are you sure you want to proceed?';
            if (!confirm(message)) {
                e.preventDefault();
            }
        });
    });
    
    // ============================================
    // Dropdown Confirm for Status Changes
    // ============================================
    const statusSelects = document.querySelectorAll('select[onchange^="updateStatus"]');
    statusSelects.forEach(select => {
        select.addEventListener('change', function() {
            const originalValue = this.querySelector('option[selected]');
            // The onchange inline handler will fire
        });
    });
    
    // ============================================
    // Auto-refresh page after inactivity
    // ============================================
    let inactivityTimer;
    const INACTIVITY_LIMIT = 30 * 60 * 1000; // 30 minutes
    
    function resetInactivityTimer() {
        clearTimeout(inactivityTimer);
        inactivityTimer = setTimeout(() => {
            // Session will expire naturally on server side
            // This is just a client-side hint
        }, INACTIVITY_LIMIT);
    }
    
    ['click', 'keypress', 'scroll', 'mousemove'].forEach(event => {
        document.addEventListener(event, resetInactivityTimer);
    });
    
    resetInactivityTimer();
    
    // ============================================
    // Table Row Hover Effect
    // ============================================
    const tableRows = document.querySelectorAll('.data-table tbody tr');
    tableRows.forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.backgroundColor = 'rgba(26, 58, 92, 0.02)';
        });
        row.addEventListener('mouseleave', function() {
            this.style.backgroundColor = '';
        });
    });
    
    // ============================================
    // Print Functionality
    // ============================================
    const printButtons = document.querySelectorAll('[data-print]');
    printButtons.forEach(btn => {
        btn.addEventListener('click', () => window.print());
    });
    
    // ============================================
    // Search Input Clear Button
    // ============================================
    const searchInputs = document.querySelectorAll('input[name="search"]');
    searchInputs.forEach(input => {
        input.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                this.closest('form').submit();
            }
        });
    });
    
    // ============================================
    // Active Menu Item Highlight
    // ============================================
    const currentPage = window.location.pathname.split('/').pop();
    const navItems = document.querySelectorAll('.nav-item');
    navItems.forEach(item => {
        const href = item.getAttribute('href');
        if (href === currentPage) {
            item.classList.add('active');
        }
    });
    
    // ============================================
    // Responsive Table Horizontal Scroll Indicator
    // ============================================
    const tableWrappers = document.querySelectorAll('.table-responsive');
    tableWrappers.forEach(wrapper => {
        if (wrapper.scrollWidth > wrapper.clientWidth) {
            wrapper.style.position = 'relative';
            
            // Add scroll hint
            const hint = document.createElement('div');
            hint.innerHTML = '<i class="fas fa-arrows-alt-h"></i> Scroll to see more';
            hint.style.cssText = `
                text-align: center;
                padding: 8px;
                font-size: 0.8rem;
                color: var(--mid-gray);
                background: var(--off-white);
                border-radius: 0 0 8px 8px;
            `;
            wrapper.parentElement.insertBefore(hint, wrapper.nextSibling);
            
            // Remove hint after first scroll
            wrapper.addEventListener('scroll', function() {
                hint.remove();
            }, { once: true });
        }
    });
    
    // ============================================
    // Card Animation on Load
    // ============================================
    const cards = document.querySelectorAll('.card, .stat-card');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(15px)';
        card.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
        
        setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 80);
    });
    
    // ============================================
    // Form Input Focus Effects
    // ============================================
    const formInputs = document.querySelectorAll('.form-group input, .form-group select, .form-group textarea');
    formInputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.closest('.form-group').style.transform = 'scale(1.01)';
            this.closest('.form-group').style.transition = 'transform 0.2s ease';
        });
        input.addEventListener('blur', function() {
            this.closest('.form-group').style.transform = '';
        });
    });
    
});
