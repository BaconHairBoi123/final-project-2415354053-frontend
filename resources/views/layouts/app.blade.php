<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ERP System')</title>
    <!-- Include Custom Styles -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>
<body>

    <!-- Toast Notifications Container -->
    <div id="toast-container" class="toast-container"></div>

    <div class="app-container">
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <div>
                <div class="sidebar-brand">
                    <a href="/customers" class="brand-logo">
                        <div class="brand-icon"></div>
                        <span>ERP</span>
                    </a>
                </div>
                <ul class="sidebar-menu">
                    <li class="menu-item {{ Request::is('customers*') ? 'active' : '' }}">
                        <a href="/customers">
                            <i class="ph ph-users-three menu-icon"></i>
                            <span>Customers</span>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('services*') ? 'active' : '' }}">
                        <a href="/services">
                            <i class="ph ph-cube menu-icon"></i>
                            <span>Services</span>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('subscriptions*') ? 'active' : '' }}">
                        <a href="/subscriptions">
                            <i class="ph ph-article menu-icon"></i>
                            <span>Subscription</span>
                        </a>
                    </li>
                </ul>
            </div>
        </aside>

        <!-- Main Content Area -->
        <main class="main-content">
            <!-- Header bar -->
            <header class="main-header">
                <div class="header-title">@yield('page-title', 'Dashboard')</div>
                <div style="display: flex; align-items: center; gap: 8px;">
                    <i class="ph ph-user-circle" style="font-size: 24px;"></i>
                    <span style="font-size: 14px; font-weight: 500;">Admin</span>
                </div>
            </header>

            <!-- Page Content -->
            <div class="content-body">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Global Javascript Helpers -->
    <script>
        const API_BASE_URL = 'http://localhost:8000/api';

        // Toast Messages
        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.className = `toast toast-${type}`;
            toast.innerHTML = `
                <span class="toast-message">${message}</span>
                <button class="toast-close" onclick="this.parentElement.remove()">&times;</button>
            `;
            container.appendChild(toast);
            
            // Auto remove after 3.5 seconds
            setTimeout(() => {
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 300);
            }, 3500);
        }

        // Global dropdown toggler
        function toggleDropdown(event, button) {
            event.stopPropagation();
            const dropdown = button.nextElementSibling;
            const isShowing = dropdown.classList.contains('show');
            
            closeAllDropdowns();
            
            if (!isShowing) {
                dropdown.classList.add('show');
            }
        }

        function closeAllDropdowns() {
            document.querySelectorAll('.action-dropdown').forEach(dropdown => {
                dropdown.classList.remove('show');
            });
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', closeAllDropdowns);

        // Close modals when clicking overlay
        document.addEventListener('DOMContentLoaded', () => {
            const modals = document.querySelectorAll('.modal-overlay');
            modals.forEach(modal => {
                modal.addEventListener('click', (e) => {
                    if (e.target === modal) closeModals();
                });
            });
        });

        function closeModals() {
            document.querySelectorAll('.modal-overlay').forEach(modal => {
                modal.classList.remove('show');
            });
        }
    </script>
    @yield('scripts')
</body>
</html>
