<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
@include('layout.portal.header')

<body class="g-sidenav-show" style="background-color: #FAFAFA;">
    <style>
        /* Full Width Layout Styles */
        .main-content-fullwidth {
            width: 100% !important;
            margin-left: 0 !important;
            transition: none;
        }
        
        .navbar-main {
            background: white;
            border-radius: 15px;
            margin: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            border: 1px solid #e9ecef;
        }
        
        .navbar-main .breadcrumb-item a,
        .navbar-main .breadcrumb-item.active,
        .navbar-main h6 {
            color: #495057 !important;
        }
        
        .nav-pills-custom .nav-pills .nav-link {
            color: #6c757d;
            border-radius: 25px;
            padding: 8px 16px;
            margin: 0 2px;
            transition: all 0.3s ease;
            border: 1px solid transparent;
        }
        
        .nav-pills-custom .nav-pills .nav-link:hover {
            color: #495057;
            background: #f8f9fa;
            border-color: #dee2e6;
        }
        
        .nav-pills-custom .nav-pills .nav-link.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white !important;
            font-weight: 600;
            border-color: transparent;
        }
        
        .btn-outline-primary {
            border-color: #667eea;
            color: #667eea;
        }
        
        .btn-outline-primary:hover {
            background: #667eea;
            border-color: #667eea;
            color: white;
        }
        
        .dropdown-menu {
            border-radius: 10px;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        /* Container adjustments for full width */
        .container-fluid {
            padding-left: 30px;
            padding-right: 30px;
        }
        
        /* Reports page specific styling */
        .reports-container {
            max-width: none;
            margin: 0;
            padding: 20px 30px;
        }
    </style>
    <!-- Full Width Main Content without Sidebar -->
    <main class="main-content-fullwidth border-radius-lg">
        <!-- Navbar with Reports Navigation -->
        <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur" navbar-scroll="true">
            <div class="container-fluid py-1 px-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
                        <li class="breadcrumb-item text-sm">
                            <a class="opacity-5 text-dark" href="{{ route('admin.dashboard') }}">
                                <i class="fas fa-home"></i>
                            </a>
                        </li>
                        <li class="breadcrumb-item text-sm text-dark active" aria-current="page">@yield('page')</li>
                    </ol>
                    <h6 class="font-weight-bolder mb-0">@yield('page')</h6>
                </nav>
                <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4 d-flex justify-content-end">
                    <div class="d-flex align-items-center">
                        <!-- Reports Navigation Menu -->
                        <div class="nav-pills-custom me-3">
                            <ul class="nav nav-pills">
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.reports.index') ? 'active' : '' }}" 
                                       href="{{ route('admin.reports.index') }}">
                                        <i class="fas fa-chart-bar me-2"></i>Reports
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" 
                                       href="{{ route('admin.dashboard') }}">
                                        <i class="fas fa-home me-2"></i>Dashboard
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}" 
                                       href="{{ route('admin.bookings.index') }}">
                                        <i class="fas fa-calendar-alt me-2"></i>Bookings
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.hotels.*') ? 'active' : '' }}" 
                                       href="{{ route('admin.hotels.index') }}">
                                        <i class="fas fa-hotel me-2"></i>Hotels
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}" 
                                       href="{{ route('admin.services.index') }}">
                                        <i class="fas fa-cogs me-2"></i>Services
                                    </a>
                                </li>
                            </ul>
                        </div>
                        
                        <!-- User Menu -->
                        <div class="ms-md-auto pe-md-3 d-flex align-items-center">
                            <div class="dropdown">
                                <a href="#" class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                                    <i class="fas fa-user me-2"></i>{{ auth()->user()->name ?? 'Admin' }}
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                        <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                                    </a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="{{ route('logout') }}" 
                                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                                    </a></li>
                                </ul>
                            </div>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
        
        <!-- Main Content Area -->
        @yield('content')
        
        @include('layout.portal.footer')
    </main>
    @include('layout.portal.script')
</body>

</html>
