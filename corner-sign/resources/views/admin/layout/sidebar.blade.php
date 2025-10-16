<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl fixed-start" id="sidenav-main" style="background-color: #fff;">
    <div class="sidenav-header">
        <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none"
           aria-hidden="true" id="iconSidenav"></i>
        <a class="navbar-brand d-flex justify-content-center m-0" href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('portal/assets/img/Logo.png') }}" class="navbar-brand-img my-3" alt="main_logo" width="80px">
        </a>
    </div>
    <hr class="horizontal dark mt-6">
    <div class="collapse navbar-collapse  w-auto h-auto ps-3" id="sidenav-collapse-main">
        <ul class="navbar-nav">
            <li class="nav-item {{ Request::is('admin/dashboard') || Request::is('admin/dashboard/*') ? ' active' : '' }}" href="{{ route('admin.dashboard') }}">
                <a class="nav-link {{ Request::is('admin/dashboard') || Request::is('admin/dashboard/*') ? ' active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <div class="icon icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <img src="{{ asset('portal/assets/img/home.svg') }}" alt="icon"/>
                    </div>
                    <span class="nav-link-text text-primary ms-1">Home</span>
                </a>
            </li>
            <li class="nav-item {{ Request::is('admin/orders') || Request::is('admin/orders/*') ? ' active' : '' }}">
                <a class="nav-link {{ Request::is('admin/orders') || Request::is('admin/orders/*') ? ' active' : '' }}" href="{{ route('admin.orders') }}?tab=all-orders">
                    <div class="icon icon-sm -sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <img src="{{ asset('portal/assets/img/order.svg') }}" alt="icon"/>
                    </div>
                    <span class="nav-link-text ms-1">Orders</span>
                </a>
            </li>
            <li class="nav-item {{ Request::is('admin/drivers') || Request::is('admin/drivers/*') ? ' active' : '' }}">
                <a class="nav-link {{ Request::is('admin/drivers') || Request::is('admin/drivers/*') ? ' active' : '' }}" href="{{ route('admin.drivers') }}">
                    <div class="icon icon-sm -sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <img src="{{ asset('portal/assets/img/driver.svg') }}" alt="icon"/>
                    </div>
                    <span class="nav-link-text ms-1">Drivers</span>
                </a>
            </li>
            <li class="nav-item {{ Request::is('admin/agents') || Request::is('admin/agents/*') ? ' active' : '' }}">
                <a class="nav-link {{ Request::is('admin/agents') || Request::is('admin/agents/*') ? ' active' : '' }}" href="{{ route('admin.agents') }}">
                    <div class="icon icon-sm -sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <img src="{{ asset('portal/assets/img/agent.svg') }}" alt="icon"/>
                    </div>
                    <span class="nav-link-text ms-1">Agents</span>
                </a>
            </li>
            <li class="nav-item {{ Request::is('admin/settings') || Request::is('admin/settings/*') ? ' active' : '' }}">
                <a class="nav-link {{ Request::is('admin/settings') || Request::is('admin/settings/*') ? ' active' : '' }}" href="{{ route('admin.settings') }}?tab=personal-information">
                    <div class="icon icon-sm -sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <img src="{{ asset('portal/assets/img/setting.svg') }}" alt="icon"/>
                    </div>
                    <span class="nav-link-text ms-1">Settings</span>
                </a>
            </li>
        </ul>
    </div>
</aside>