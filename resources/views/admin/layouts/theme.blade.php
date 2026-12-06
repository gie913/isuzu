<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Inter+Tight:wght@500;600;700&family=JetBrains+Mono:wght@400;500&display=swap">
    <title>{{ $title ?? 'Dashboard' }} · {{ config('app.name', env('APP_NAME', 'ISUZU')) }} Admin Panel</title>
    <script>
        !function(){
            try {
                var t = localStorage.getItem("dash26-theme"),
                    e = window.matchMedia("(prefers-color-scheme: dark)").matches;
                document.documentElement.setAttribute("data-theme", t || (e ? "dark" : "light"));
                
                // Immediately apply collapsed state to prevent flash on reload
                if (localStorage.getItem("dash26-sidebar-collapsed") === "true") {
                    document.documentElement.classList.add("sidebar-collapsed");
                }
            } catch(t) {
                document.documentElement.setAttribute("data-theme", "light");
            }
        }()
    </script>
    <script defer="defer" src="{{ asset('themes/admin/runtime.096d507f.js') }}"></script>
    <script defer="defer" src="{{ asset('themes/admin/2026.5a84696f.js') }}"></script>
    <script defer="defer" src="{{ asset('themes/admin/vendor-chartjs.149393ea.js') }}"></script>
    <link href="{{ asset('themes/admin/style.76ee5eee.css') }}" rel="stylesheet">
    <style>
        .shell {
            min-height: 100vh;
            display: grid;
        }
        .main {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            min-width: 0;
        }
        .main > .content {
            flex: 1 0 auto;
        }
        .d-footer {
            margin-top: auto;
            border-top: 1px solid var(--border);
        }

        /* Standard Toggle Switch */
        .ui-switch {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            user-select: none;
            padding-top: 4px;
        }
        .ui-switch input {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }
        .ui-switch-track {
            width: 44px;
            height: 24px;
            background: var(--border, #cbd5e1);
            border-radius: 999px;
            position: relative;
            transition: background .2s ease;
            display: inline-block;
            flex-shrink: 0;
        }
        .ui-switch-track::after {
            content: "";
            position: absolute;
            top: 2px;
            left: 2px;
            width: 20px;
            height: 20px;
            background: #fff;
            border-radius: 50%;
            transition: transform .2s ease;
            box-shadow: 0 1px 3px rgba(0,0,0,0.25);
        }
        .ui-switch input:checked + .ui-switch-track {
            background: var(--primary, #2563eb);
        }
        .ui-switch input:checked + .ui-switch-track::after {
            transform: translateX(20px);
        }
        .ui-switch-label {
            font-size: 14px;
            color: var(--t-body, #1e293b);
            font-weight: 500;
        }

        /* Sidebar Toggle Button in Topbar */
        .sidebar-toggle-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 8px;
            color: var(--t-muted, #64748b);
            background: transparent;
            border: 1px solid transparent;
            cursor: pointer;
            transition: background 0.18s ease, color 0.18s ease, border-color 0.18s ease;
            margin-right: 8px;
        }
        .sidebar-toggle-btn:hover {
            background: var(--bg-hover, #f8fafc);
            color: var(--t-base, #1e293b);
            border-color: var(--border, #e4e8ef);
        }
        .sidebar-toggle-btn svg {
            width: 18px;
            height: 18px;
        }
        .sidebar-toggle-btn .toggle-icon-expand {
            display: none;
        }
        .sidebar-toggle-btn .toggle-icon-collapse {
            display: block;
        }

        /* Collapsed Sidebar State (Desktop & Large screens > 720px) */
        @media (min-width: 721px) {
            html.sidebar-collapsed .shell {
                grid-template-columns: 72px 1fr !important;
            }
            html.sidebar-collapsed .d-sidebar {
                padding: 20px 10px !important;
                overflow-x: hidden !important;
                overflow-y: auto !important;
                z-index: 50 !important;
            }
            html.sidebar-collapsed .brand {
                padding: 0 0 18px !important;
                justify-content: center !important;
            }
            html.sidebar-collapsed .brand-tag,
            html.sidebar-collapsed .brand-text,
            html.sidebar-collapsed .nav-label,
            html.sidebar-collapsed .nav-link .chev,
            html.sidebar-collapsed .nav-link .nav-badge,
            html.sidebar-collapsed .nav-link > span:not(.nav-badge),
            html.sidebar-collapsed .workspace-chev,
            html.sidebar-collapsed .workspace-text {
                display: none !important;
            }
            html.sidebar-collapsed .nav-link {
                justify-content: center !important;
                padding: 10px !important;
            }
            html.sidebar-collapsed .nav-link.is-active:before {
                left: -10px !important;
            }
            html.sidebar-collapsed .workspace {
                justify-content: center !important;
                padding: 6px !important;
            }
            html.sidebar-collapsed .nav-submenu {
                background: var(--bg-card, #fff) !important;
                border: 1px solid var(--border, #e4e8ef) !important;
                border-radius: 10px !important;
                box-shadow: var(--shadow-lg, 0 10px 15px -3px rgba(0,0,0,0.1)) !important;
                left: 80px !important;
                margin-left: 0 !important;
                max-height: 0 !important;
                opacity: 0 !important;
                padding: 0 !important;
                position: fixed !important;
                transition: opacity 0.18s ease, visibility 0.18s !important;
                visibility: hidden !important;
                width: 210px !important;
                z-index: 99999 !important;
            }
            html.sidebar-collapsed .nav-submenu:before {
                display: none !important;
            }
            html.sidebar-collapsed .nav-item-group.is-open .nav-submenu {
                max-height: 400px !important;
                opacity: 1 !important;
                padding: 8px 0 !important;
                visibility: visible !important;
            }
            html.sidebar-collapsed .nav-submenu a {
                border-radius: 6px !important;
                font-size: 13px !important;
                margin: 0 6px !important;
                padding: 8px 14px !important;
            }
            html.sidebar-collapsed .nav-submenu a:hover {
                padding-left: 14px !important;
            }
            html.sidebar-collapsed .sidebar-toggle-btn .toggle-icon-expand {
                display: block;
            }
            html.sidebar-collapsed .sidebar-toggle-btn .toggle-icon-collapse {
                display: none;
            }
        }

        /* Default responsive breakpoint (721px - 1100px) submenus */
        @media (min-width: 721px) and (max-width: 1100px) {
            .d-sidebar {
                z-index: 50 !important;
            }
            .nav-submenu {
                z-index: 99999 !important;
            }
        }
        @media (max-width: 720px) {
            .sidebar-toggle-btn {
                display: none !important;
            }
        }
    </style>
    <link href="{{ asset('plugins/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet">
    <script src="{{ asset('plugins/sweetalert2/sweetalert2.all.min.js') }}"></script>
    <link href="{{ asset('plugins/cropper-js/dist/cropper.min.css') }}" rel="stylesheet">
    <script src="{{ asset('plugins/cropper-js/dist/cropper.min.js') }}"></script>
    <link href="{{ asset('plugins/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <script src="{{ asset('plugins/glightbox/js/glightbox.min.js') }}"></script>
    <script src="{{ asset('assets/js/uploader.js') }}"></script>
    <script src="{{ asset('assets/js/helper.js') }}"></script>
    @yield('css')
    @stack('styles')
</head>
<body data-active="{{ $activeMenu ?? 'dashboard' }}" data-crumbs="{{ $breadcrumbsText ?? 'Workspace | Dashboard' }}">
    <div class="shell">
        <!-- Sliced Sidebar / Navbar -->
        @include('admin.layouts.partials.sidebar')

        <div class="main">
            <!-- Sliced Header / Topbar -->
            @include('admin.layouts.partials.header')
            
            <!-- Main Content Area for Yield -->
            @yield('content')

            <!-- Sliced Footer -->
            @include('admin.layouts.partials.footer')
        </div>
    </div>

    @yield('js')
    @stack('scripts')
    <script>
        // Automatic Active State & Collapse handler for Dynamic Sidebar
        document.addEventListener('DOMContentLoaded', function () {
            const currentPath = window.location.pathname.replace(/\/+$/, '');
            const currentUrl = window.location.href;

            const sidebar = document.querySelector('.d-sidebar');
            if (!sidebar) return;

            const docEl = document.documentElement;
            function isCollapsedMode() {
                return docEl.classList.contains('sidebar-collapsed') || 
                    (window.innerWidth <= 1100 && window.innerWidth > 720);
            }

            // 1. Check submenu links inside groups
            const subLinks = sidebar.querySelectorAll('.nav-submenu a');
            let matchedSub = false;

            subLinks.forEach(function (link) {
                const linkHref = link.getAttribute('href');
                if (!linkHref || linkHref === '#' || linkHref.startsWith('javascript:')) return;

                const linkPath = link.pathname.replace(/\/+$/, '');
                const dataLinkPath = link.getAttribute('data-link-path');

                let isMatch = false;
                if (linkPath && currentPath === linkPath) {
                    isMatch = true;
                } else if (dataLinkPath && dataLinkPath !== '#' && currentPath.includes(dataLinkPath)) {
                    isMatch = true;
                } else if (linkPath && linkPath !== '/admin' && currentPath.startsWith(linkPath)) {
                    isMatch = true;
                }

                if (isMatch) {
                    matchedSub = true;
                    link.classList.add('is-active', 'fw-bold');

                    // Highlight parent group link
                    const group = link.closest('.nav-item-group');
                    if (group) {
                        const toggleLink = group.querySelector('.nav-link');
                        if (toggleLink) toggleLink.classList.add('is-active');

                        // In collapsed mode, keep flyout submenu closed until user clicks it
                        if (!isCollapsedMode()) {
                            group.classList.add('is-open');
                        }
                    }
                }
            });

            // 2. Check top-level nav-links
            const topNavLinks = sidebar.querySelectorAll('.nav-section > .nav-link');
            topNavLinks.forEach(function (link) {
                const linkHref = link.getAttribute('href');
                if (!linkHref || linkHref === '#' || linkHref.startsWith('javascript:')) return;

                const linkPath = link.pathname.replace(/\/+$/, '');
                const dataLinkPath = link.getAttribute('data-link-path');

                if (linkPath === '/admin/dashboard' || linkHref.includes('/admin/dashboard')) {
                    if (currentPath === '/admin/dashboard' || currentPath === '/admin' || currentPath === '') {
                        link.classList.add('is-active');
                    }
                    return;
                }

                if (!matchedSub) {
                    if (linkPath && currentPath === linkPath) {
                        link.classList.add('is-active');
                    } else if (dataLinkPath && dataLinkPath !== '#' && currentPath.includes(dataLinkPath)) {
                        link.classList.add('is-active');
                    } else if (linkPath && linkPath !== '/admin' && currentPath.startsWith(linkPath)) {
                        link.classList.add('is-active');
                    }
                }
            });

            // 3. Collapsible Sidebar Controller & Submenu Positioning
            const collapseBtn = document.getElementById('sidebarCollapseBtn');

            function positionSubmenu(group) {
                const toggle = group.querySelector('[data-nav-toggle]');
                const submenu = group.querySelector('.nav-submenu');
                if (!toggle || !submenu) return;

                const rect = toggle.getBoundingClientRect();
                const menuHeight = submenu.offsetHeight || 200;
                let top = Math.round(rect.top);
                const maxTop = window.innerHeight - menuHeight - 12;
                if (top > maxTop) {
                    top = Math.max(12, maxTop);
                }
                submenu.style.left = Math.round(rect.right + 8) + 'px';
                submenu.style.top = top + 'px';
            }

            if (collapseBtn) {
                collapseBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    const willCollapse = !docEl.classList.contains('sidebar-collapsed');
                    docEl.classList.toggle('sidebar-collapsed', willCollapse);
                    try {
                        localStorage.setItem('dash26-sidebar-collapsed', willCollapse ? 'true' : 'false');
                    } catch (err) {}

                    // Close any open flyout submenu when toggling collapse
                    document.querySelectorAll('.nav-item-group.is-open').forEach(function (grp) {
                        if (isCollapsedMode()) {
                            positionSubmenu(grp);
                        } else {
                            const sub = grp.querySelector('.nav-submenu');
                            if (sub) {
                                sub.style.left = '';
                                sub.style.top = '';
                            }
                        }
                    });
                });
            }

            // Ensure flyouts position correctly when collapsed on desktop
            document.querySelectorAll('[data-nav-toggle]').forEach(function (btn) {
                btn.addEventListener('click', function (e) {
                    const group = btn.closest('[data-nav-group]');
                    if (!group) return;

                    if (isCollapsedMode()) {
                        // Close other open groups for clean flyout
                        document.querySelectorAll('[data-nav-group].is-open').forEach(function (g) {
                            if (g !== group) g.classList.remove('is-open');
                        });
                        // Allow DOM to update class before positioning
                        setTimeout(function () {
                            if (group.classList.contains('is-open')) {
                                positionSubmenu(group);
                            }
                        }, 10);
                    }
                });
            });

            // Close flyout submenus when clicking outside
            document.addEventListener('click', function (e) {
                if (isCollapsedMode()) {
                    if (!e.target.closest('[data-nav-group]')) {
                        document.querySelectorAll('[data-nav-group].is-open').forEach(function (g) {
                            g.classList.remove('is-open');
                        });
                    }
                }
            });

            // Adjust open flyout submenus on scroll / resize
            function updateFlyoutPositions() {
                if (isCollapsedMode()) {
                    document.querySelectorAll('[data-nav-group].is-open').forEach(function (g) {
                        positionSubmenu(g);
                    });
                }
            }
            sidebar.addEventListener('scroll', updateFlyoutPositions, { passive: true });
            window.addEventListener('resize', updateFlyoutPositions, { passive: true });
        });

        document.addEventListener('submit', function (e) {
            const form = e.target;
            if (!form || !form.classList.contains('form-delete-swal')) return;
            if (form.dataset.swalConfirmed === 'true') return;

            e.preventDefault();

            const recordName = form.getAttribute('data-record-name') || '';
            const confirmTitle = form.getAttribute('data-swal-title') || @json(__('message.delete_confirm_title'));
            const noteText = @json(__('message.delete_confirm_note'));
            const namedTpl = @json(__('message.delete_confirm_named'));
            const defaultText = @json(__('message.delete_confirm_text'));
            let confirmMessage = form.getAttribute('data-swal-message');

            if (!confirmMessage) {
                if (recordName) {
                    confirmMessage = `${namedTpl.replace(':name', `<strong>${recordName}</strong>`)}<br><span style="font-size:0.875rem;color:var(--t-light,#64748b);">${noteText}</span>`;
                } else {
                    confirmMessage = `${defaultText}<br><span style="font-size:0.875rem;color:var(--t-light,#64748b);">${noteText}</span>`;
                }
            }

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: confirmTitle,
                    html: confirmMessage,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: @json(__('message.delete_confirm_yes')),
                    cancelButtonText: @json(__('form.cancel')),
                    reverseButtons: false,
                    focusCancel: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.dataset.swalConfirmed = 'true';
                        form.submit();
                    }
                });
            } else {
                const plainText = recordName
                    ? namedTpl.replace(':name', `"${recordName}"`)
                    : defaultText;
                if (confirm(plainText)) {
                    form.dataset.swalConfirmed = 'true';
                    form.submit();
                }
            }
        });
    </script>
</body>
</html>
