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

    // Submenu Accordion
    document.querySelectorAll('[data-submenu-toggle]').forEach(btn => {
        btn.addEventListener('click', () => {
            const parent = btn.closest('.nav-item');
            if (parent) {
                parent.classList.toggle('open');
            }
        });
    });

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

    // Populate Topbar Notifications
    const notifList = document.getElementById('notifList');
    if (notifList && window.SPK_DATA) {
        notifList.innerHTML = window.SPK_DATA.notifications.map(n => `
            <div class="dropdown-item">
                <span class="badge badge-${n.type}" style="margin-top:2px;">&bull;</span>
                <div>
                    <div style="font-weight:600;color:var(--text-primary);">${n.title}</div>
                    <div style="color:var(--text-secondary);font-size:12px;">${n.desc}</div>
                    <div style="color:var(--text-secondary);font-size:11px;margin-top:2px;">${n.time}</div>
                </div>
            </div>
        `).join('');
    }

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

    // Tabs Handler
    document.querySelectorAll('.tabs-nav').forEach(nav => {
        nav.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const targetId = btn.getAttribute('data-tab');
                const container = nav.parentElement;
                nav.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                container.querySelectorAll('.tab-pane').forEach(pane => {
                    pane.classList.toggle('active', pane.id === targetId);
                });
            });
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

window.formatIDR = (num) => {
    return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
};

window.getStockStatus = (current, min) => {
    if (current <= min * 0.5) return { label: 'Kritis', badge: 'danger' };
    if (current <= min) return { label: 'Menipis', badge: 'warning' };
    return { label: 'Aman', badge: 'success' };
};

window.simulateExport = (format, title) => {
    Swal.fire({
        icon: 'success',
        title: `Export ${format} Berhasil`,
        text: `Dokumen "${title}" telah disiapkan untuk diunduh.`,
        confirmButtonColor: '#2563A6'
    });
};
