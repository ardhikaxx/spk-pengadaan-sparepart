/**
 * SPK PRIORITY PROCUREMENT - Global UI & Interaction Helpers
 */
document.addEventListener('DOMContentLoaded', () => {
    if (window.lucide) {
        window.lucide.createIcons();
    }

    const appWrapper = document.getElementById('appWrapper');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    // Sidebar Toggle (Desktop collapse / Mobile drawer)
    if (sidebarToggle && appWrapper) {
        sidebarToggle.addEventListener('click', () => {
            if (window.innerWidth <= 992) {
                appWrapper.classList.toggle('mobile-open');
            } else {
                appWrapper.classList.toggle('sidebar-collapsed');
            }
        });
    }

    if (sidebarOverlay && appWrapper) {
        sidebarOverlay.addEventListener('click', () => {
            appWrapper.classList.remove('mobile-open');
        });
    }

    // Dropdowns (Notifications & User Menu)
    const setupDropdown = (toggleId, panelId) => {
        const toggle = document.getElementById(toggleId);
        const panel = document.getElementById(panelId);
        if (!toggle || !panel) return;

        toggle.addEventListener('click', (e) => {
            e.stopPropagation();
            document.querySelectorAll('.dropdown-panel.show').forEach(p => {
                if (p !== panel) p.classList.remove('show');
            });
            panel.classList.toggle('show');
        });
    };

    setupDropdown('notifToggle', 'notifPanel');
    setupDropdown('userMenuToggle', 'userMenuPanel');

    document.addEventListener('click', () => {
        document.querySelectorAll('.dropdown-panel.show').forEach(p => p.classList.remove('show'));
    });

    // Modal Close Handlers
    document.querySelectorAll('[data-modal-close]').forEach(btn => {
        btn.addEventListener('click', () => {
            const backdrop = btn.closest('.modal-backdrop');
            if (backdrop) backdrop.classList.remove('show');
        });
    });

    document.querySelectorAll('.modal-backdrop').forEach(backdrop => {
        backdrop.addEventListener('click', (e) => {
            if (e.target === backdrop) backdrop.classList.remove('show');
        });
    });
});

window.openModal = (id) => {
    const el = document.getElementById(id);
    if (el) el.classList.add('show');
};

window.closeModal = (id) => {
    const el = document.getElementById(id);
    if (el) el.classList.remove('show');
};
