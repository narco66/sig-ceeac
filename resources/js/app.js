/**
 * SIG-CEEAC — Application JS Bootstrap
 * Alpine.js + Bootstrap 5 + Custom UI helpers
 */

import './bootstrap';

// Bootstrap 5
import 'bootstrap/dist/js/bootstrap.bundle.min.js';

// Alpine.js
import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();

// ---- Sidebar toggle ----------------------------------------
document.addEventListener('DOMContentLoaded', () => {
    const sidebar  = document.querySelector('.sig-sidebar');
    const toggles  = document.querySelectorAll('.sig-topbar-toggle, .sig-sidebar-toggle');
    const overlay  = document.getElementById('sidebar-overlay');

    function openSidebar() {
        sidebar?.classList.add('show');
        overlay?.classList.add('show');
    }
    function closeSidebar() {
        sidebar?.classList.remove('show');
        overlay?.classList.remove('show');
    }

    toggles.forEach(btn => btn?.addEventListener('click', () => {
        if (sidebar?.classList.contains('show')) closeSidebar();
        else openSidebar();
    }));

    overlay?.addEventListener('click', closeSidebar);

    // Auto-expand active submenu
    const activeItem = document.querySelector('.sig-nav-submenu .sig-nav-item.active');
    if (activeItem) {
        const collapse = activeItem.closest('.collapse');
        if (collapse) {
            collapse.classList.add('show');
            const trigger = document.querySelector(`[data-bs-target="#${collapse.id}"]`);
            trigger?.setAttribute('aria-expanded', 'true');
        }
    }

    // Flash auto-dismiss
    document.querySelectorAll('.sig-flash-auto').forEach(el => {
        setTimeout(() => {
            el.style.opacity = '0';
            el.style.transition = 'opacity 0.4s';
            setTimeout(() => el.remove(), 400);
        }, 4000);
    });
});
