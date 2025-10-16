<aside class="custom-aside-container sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3" id="sidenav-main">
    <div class="sidenav-header">
        <img src="{{ asset('portal/assets/images/close-icon.png') }}" alt="" class="position-absolute d-xl-none end-0 top-0 m-3" id="closeSidebar" />
        <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
        
        <!-- Collapse Toggle Button -->
        <div class="sidebar-toggle-container d-none d-xl-block">
            <button id="sidebarToggle" onclick="toggleSidebar()" class="sidebar-toggle-btn">
                <i class="fas fa-bars" id="toggleIcon"></i>
            </button>
        </div>
        
        <a class="navbar-brand m-0 d-flex justify-content-center" href="{{ url('/') }}">
            <img src="{{ asset('portal/assets/images/logo-centered.png') }}" class="navbar-brand-img h-100 custom-logo" alt="main_logo" id="sidebarLogo" />
        </a>
    </div>
    <div class="collapse navbar-collapse w-auto h-auto" id="sidenav-collapse-main">
        <ul class="navbar-nav">
            @if (isAdmin())
                <li class="nav-item" data-tooltip="Dashboard">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" aria-controls="dashboardsExamples" role="button">
                        <div class="custom-icon-container">
                            <img src="{{ asset('portal/assets/images/dashboard-colored-icon.png') }}" alt="Dashboard" class="{{ request()->routeIs('admin.dashboard') ? 'filter-color' : '' }}" />
                        </div>
                        <span class="nav-link-text ms-1">Dashboard</span>
                    </a>
                </li>
            @endif
            @if (isAdmin())
                <li class="nav-item" data-tooltip="Reports">
                    <a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->routeIs('admin.reports.index', 'admin.reports.customer', 'admin.reports.hotel', 'admin.reports.supplier') ? 'active' : '' }}" aria-controls="dashboardsExamples" role="button">
                        <div class="custom-icon-container">
                            <img src="{{ asset('portal/assets/images/statistics-colored-icon.png') }}" alt="Reports" class="{{ request()->routeIs('admin.reports.index', 'admin.reports.customer', 'admin.reports.hotel', 'admin.reports.supplier') ? 'filter-color' : '' }}" />
                        </div>
                        <span class="nav-link-text ms-1">Reports</span>
                    </a>
                </li>
            @endif
            @php
                $bookingRoutes = [
                    'admin.bookings.index',
                    'admin.bookings.create',
                    'admin.bookings.details',
                    'admin.bookings.active',
                    'admin.bookings.total',
                    'admin.bookings.pending',
                    'admin.bookings.voucher.index',
                    'admin.bookings.voucher.add',
                    'admin.bookings.voucher.edit',
                ];
                $isBookingActive = request()->routeIs(...$bookingRoutes);
            @endphp
            @if (isAdmin())
                <li class="nav-item" data-tooltip="Bookings">
                    <a href="{{ route('admin.bookings.index') }}" class="nav-link {{ $isBookingActive ? 'active' : '' }}" aria-controls="dashboardsExamples" role="button">
                        <div class="custom-icon-container">
                            <img src="{{ asset('portal/assets/images/bookings-colored-icon.png') }}" alt="Bookings" class="{{ $isBookingActive ? 'filter-color' : '' }}" />
                        </div>
                        <span class="nav-link-text ms-1">Bookings</span>
                    </a>
                </li>
            @endif
            @if (isAdmin())
                <li class="nav-item">
                    <a href="{{ route('admin.template') }}" class="nav-link {{ request()->routeIs('admin.template') ? 'active' : '' }}" aria-controls="dashboardsExamples" role="button">
                        <div class="custom-icon-container">
                            <img src="{{ asset('portal/assets/images/templates-colored-icon.png') }}" alt="Templates" class="{{ request()->routeIs('admin.template') ? 'filter-color' : '' }}" />
                        </div>
                        <span class="nav-link-text ms-1">Templates</span>
                    </a>
                </li>
            @endif
            @if (isAdmin())
                <li class="nav-item">
                    <a href="{{ route('admin.hotels.index') }}" class="nav-link {{ request()->routeIs('admin.hotels.index', 'admin.hotels.create', 'admin.hotels.edit', 'admin.room.category.index', 'admin.room.type.index') ? 'active' : '' }}" aria-controls="dashboardsExamples" role="button">
                        <div class="custom-icon-container">
                            <img src="{{ asset('portal/assets/images/hotels-colored-icon.png') }}" alt="Hotels" class="{{ request()->routeIs('admin.hotels.index', 'admin.hotels.create', 'admin.hotels.edit', 'admin.room.category.index', 'admin.room.type.index') ? 'filter-color' : '' }}" />
                        </div>
                        <span class="nav-link-text ms-1">Hotels</span>
                    </a>
                </li>
            @endif
            @if (isAdmin())
                @php
                    $supplierRoutes = [
                        'admin.suppliers.index',
                        'admin.suppliers.create',
                        'admin.suppliers.details',
                        'admin.suppliers.edit'
                    ];
                    $serviceRoutes = [
                        'admin.services.index',
                        'admin.services.edit',
                        'admin.services.agenda.index',
                        'admin.services.car.type.index'
                    ];
                    $isSupplierActive = request()->routeIs(...$supplierRoutes);
                    $isServiceActive = request()->routeIs(...$serviceRoutes);
                    $isSupplierMenuActive = $isSupplierActive || $isServiceActive;
                @endphp
                <li class="nav-item">
                    <a class="nav-link {{ $isSupplierMenuActive ? 'active' : '' }}" data-bs-toggle="collapse" href="#supplierMenu" aria-controls="supplierMenu" role="button" aria-expanded="{{ $isSupplierMenuActive ? 'true' : 'false' }}">
                        <div class="custom-icon-container">
                            <img src="{{ asset('portal/assets/images/supplier-colored-icon.png') }}" alt="Suppliers"
                                class="{{ $isSupplierMenuActive ? 'filter-color' : '' }}" />
                        </div>
                        <span class="nav-link-text ms-1">Suppliers</span>
                        <i class="fas fa-chevron-down ms-auto {{ $isSupplierMenuActive ? 'rotate-180' : '' }}"></i>
                    </a>
                    <div class="collapse {{ $isSupplierMenuActive ? 'show' : '' }}" id="supplierMenu">
                        <ul class="nav nav-sm flex-column submenu-container">
                            <li class="nav-item submenu-item">
                                <a href="{{ route('admin.suppliers.index') }}" class="nav-link submenu-link {{ $isSupplierActive ? 'active' : '' }}">
                                    <div class="submenu-icon-container">
                                        <i class="fas fa-users submenu-icon"></i>
                                    </div>
                                    <span class="submenu-text">Suppliers</span>
                                </a>
                            </li>
                            <li class="nav-item submenu-item">
                                <a href="{{ route('admin.services.index') }}" class="nav-link submenu-link {{ $isServiceActive ? 'active' : '' }}">
                                    <div class="submenu-icon-container">
                                        <i class="fas fa-cogs submenu-icon"></i>
                                    </div>
                                    <span class="submenu-text">Services</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            @endif
            @if (isAdmin())
                <li class="nav-item">
                    <a href="{{ route('admin.payments.index') }}" class="nav-link {{ request()->routeIs('admin.payments.index') ? 'active' : '' }}" aria-controls="dashboardsExamples" role="button">
                        <div class="custom-icon-container">
                            <img src="{{ asset('portal/assets/images/payments-colored-icon.png') }}" alt="Payments" class="{{ request()->routeIs('admin.payments.index') ? 'filter-color' : '' }}" />
                        </div>
                        <span class="nav-link-text ms-1">Payments</span>
                    </a>
                </li>
            @endif
            @if (isAdmin())
                <li class="nav-item">
                    <a href="{{ route('admin.statistics.index') }}" class="nav-link {{ request()->routeIs('admin.statistics.index') ? 'active' : '' }}" aria-controls="dashboardsExamples" role="button">
                        <div class="custom-icon-container">
                            <img src="{{ asset('portal/assets/images/statistics-colored-icon.png') }}" alt="Statistics" class="{{ request()->routeIs('admin.statistics.index') ? 'filter-color' : '' }}" />
                        </div>
                        <span class="nav-link-text ms-1">Statistics</span>
                    </a>
                </li>
            @endif
            @if (isAdmin())
                <li class="nav-item">
                    <a href="{{ route('admin.profile.view') }}?tab=update-profile" class="nav-link {{ request()->routeIs('admin.profile.view') ? 'active' : '' }}" aria-controls="dashboardsExamples" role="button">
                        <div class="custom-icon-container">
                            <img src="{{ asset('portal/assets/images/settings-colored-icon.png') }}" alt="Settings" class="{{ request()->routeIs('admin.profile.view') ? 'filter-color' : '' }}" />
                        </div>
                        <span class="nav-link-text ms-1">Settings</span>
                    </a>
                </li>
            @endif
            @if (isSupplier())
                <li class="nav-item">
                    <a href="{{ route('supplier.service.index') }}" class="nav-link {{ request()->routeIs('supplier.service.index', 'supplier.service.details') ? 'active' : '' }}" aria-controls="dashboardsExamples" role="button">
                        <div class="custom-icon-container">
                            <img src="{{ asset('portal/assets/images/service-colored-icon.png') }}" alt="" class="{{ request()->routeIs('supplier.service.index', 'supplier.service.details') ? 'filter-color' : '' }}" />
                        </div>
                        <span class="nav-link-text ms-1">Services</span>
                    </a>
                </li>
            @endif
            @if (isSupplier())
                <li class="nav-item">
                    <a href="{{ route('supplier.payments.index') }}" class="nav-link {{ request()->routeIs('supplier.payments.index', 'supplier.payments.details') ? 'active' : '' }}" aria-controls="dashboardsExamples" role="button">
                        <div class="custom-icon-container">
                            <img src="{{ asset('portal/assets/images/payments-colored-icon.png') }}" alt="" class="{{ request()->routeIs('supplier.payments.index', 'supplier.payments.details') ? 'filter-color' : '' }}" />
                        </div>
                        <span class="nav-link-text ms-1">Payments</span>
                    </a>
                </li>
            @endif
            @if (isSupplier())
                <li class="nav-item">
                    <a href="{{ route('supplier.profile.view') }}?tab=update-profile" class="nav-link {{ request()->routeIs('supplier.profile.view') ? 'active' : '' }}" aria-controls="dashboardsExamples" role="button">
                        <div class="custom-icon-container">
                            <img src="{{ asset('portal/assets/images/settings-colored-icon.png') }}" alt="Settings" class="{{ request()->routeIs('supplier.profile.view') ? 'filter-color' : '' }}" />
                        </div>
                        <span class="nav-link-text ms-1">Settings</span>
                    </a>
                </li>
            @endif
        </ul>
    </div>
</aside>

<style>
    /* Chevron rotation animation */
    .rotate-180 {
        transform: rotate(180deg);
        transition: transform 0.3s ease;
    }
    
    .fas.fa-chevron-down {
        transition: transform 0.3s ease;
    }
    
    .nav-link[data-bs-toggle="collapse"] {
        position: relative;
    }
    
    .nav-link[data-bs-toggle="collapse"] .fas.fa-chevron-down {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
    }
    
    .nav-link[data-bs-toggle="collapse"] .fas.fa-chevron-down.rotate-180 {
        transform: translateY(-50%) rotate(180deg);
    }

    /* Sub-menu styling */
    .submenu-container {
        margin-left: 1rem;
        margin-top: 0.5rem;
        padding-left: 0.5rem;
        border-left: 2px solid rgba(255, 255, 255, 0.1);
    }

    .submenu-item {
        margin-bottom: 0.25rem;
    }

    .submenu-link {
        display: flex;
        align-items: center;
        padding: 0.75rem 1rem;
        border-radius: 0.5rem;
        text-decoration: none;
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.15);
        margin-bottom: 0.25rem;
        position: relative;
        overflow: hidden;
    }

    .submenu-link:hover {
        background: rgba(255, 255, 255, 0.1);
        border-color: rgba(255, 255, 255, 0.2);
        transform: translateX(4px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .submenu-link.active {
        background: #252F40;
        border-color: #252F40;
        box-shadow: 0 4px 15px rgba(37, 47, 64, 0.4);
        transform: translateX(4px);
    }

    .submenu-link.active::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 3px;
        background: #fff;
        border-radius: 0 2px 2px 0;
    }

    .submenu-icon-container {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(103, 116, 142, 0.15);
        border-radius: 50%;
        margin-right: 0.75rem;
        transition: all 0.3s ease;
    }

    .submenu-link:hover .submenu-icon-container {
        background: rgba(255, 255, 255, 0.2);
        transform: scale(1.1);
    }

    .submenu-link.active .submenu-icon-container {
        background: rgba(255, 255, 255, 0.15);
        transform: scale(1.1);
    }

    .submenu-icon {
        font-size: 14px;
        color: #67748E;
        transition: all 0.3s ease;
    }

    .submenu-link:hover .submenu-icon {
        color: #fff;
        transform: scale(1.1);
    }

    .submenu-link.active .submenu-icon {
        color: #252F40;
        transform: scale(1.1);
    }

    .submenu-text {
        font-size: 12px;
        font-weight: 400;
        color: #67748E;
        transition: all 0.3s ease;
    }

    .submenu-link:hover .submenu-text {
        color: #252F40;
        font-weight: 400;
    }

    .submenu-link.active .submenu-text {
        color: #252F40;
        font-weight: 400;
    }

    /* Animation for submenu appearance */
    .collapse.show .submenu-item {
        animation: slideInLeft 0.3s ease forwards;
    }

    .submenu-item:nth-child(1) { animation-delay: 0.1s; }
    .submenu-item:nth-child(2) { animation-delay: 0.2s; }

    @keyframes slideInLeft {
        from {
            opacity: 0;
            transform: translateX(-20px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    /* Responsive adjustments */
    @media (max-width: 1200px) {
        .submenu-container {
            margin-left: 0.5rem;
        }
        
        .submenu-link {
            padding: 0.5rem 0.75rem;
        }
        
        .submenu-icon-container {
            width: 28px;
            height: 28px;
            margin-right: 0.5rem;
        }
        
        .submenu-icon {
            font-size: 12px;
        }
        
        .submenu-text {
            font-size: 11px;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle supplier menu dropdown toggle
    const supplierMenuToggle = document.querySelector('[href="#supplierMenu"]');
    const supplierMenuChevron = supplierMenuToggle?.querySelector('.fa-chevron-down');
    
    if (supplierMenuToggle && supplierMenuChevron) {
        supplierMenuToggle.addEventListener('click', function() {
            // Toggle the rotation class
            supplierMenuChevron.classList.toggle('rotate-180');
        });
        
        // Handle Bootstrap collapse events
        const supplierMenu = document.getElementById('supplierMenu');
        if (supplierMenu) {
            supplierMenu.addEventListener('show.bs.collapse', function() {
                supplierMenuChevron.classList.add('rotate-180');
            });
            
            supplierMenu.addEventListener('hide.bs.collapse', function() {
                supplierMenuChevron.classList.remove('rotate-180');
            });
        }
    }
});
</script>
