<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl fixed-start" id="sidenav-main" style="background-color: #fff;">
    <div class="sidenav-header">
        <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none"
           aria-hidden="true" id="iconSidenav"></i>
        <a class="navbar-brand d-flex justify-content-center m-0" href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('portal/assets/img/Logo.png') }}" class="navbar-brand-img my-3" alt="main_logo" width="80px">
        </a>
    </div>
    <hr class="horizontal dark mt-6">
    <div class="collapse navbar-collapse w-auto h-auto ps-3" id="sidenav-collapse-main">
        <ul class="navbar-nav">
            <li class="nav-item {{ Request::is('agent/dashboard') || Request::is('agent/dashboard/*') ? ' active' : '' }}" href="{{ route('agent.dashboard') }}">
                <a class="nav-link {{ Request::is('agent/dashboard') || Request::is('agent/dashboard/*') ? ' active' : '' }}" href="{{ route('agent.dashboard') }}">
                    <div class="icon icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <img src="{{ asset('portal/assets/img/home.svg') }}" alt="icon"/>
                    </div>
                    <span class="nav-link-text text-primary ms-1">Home</span>
                </a>
            </li>
            <li class="nav-item {{ Request::is('agent/orders') || Request::is('agent/orders/*') ? ' active' : '' }}">
                <a class="nav-link {{ Request::is('agent/orders') || Request::is('agent/orders/*') ? ' active' : '' }}" href="{{ route('agent.orders') }}?tab=all-orders">
                    <div class="icon icon-sm -sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <img src="{{ asset('portal/assets/img/order.svg') }}" alt="icon"/>
                    </div>
                    <span class="nav-link-text ms-1">Orders</span>
                </a>
            </li>
            <li class="nav-item {{ Request::is('agent/chat') || Request::is('agent/chat/*') ? ' active' : '' }}">
                <a class="nav-link {{ Request::is('agent/chat') || Request::is('agent/chat/*') ? ' active' : '' }}" href="{{ route('agent.chat') }}">
                    <div class="icon icon-sm -sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <img src="{{ asset('portal/assets/img/chat.svg') }}" alt="icon"/>
                    </div>
                    <span class="nav-link-text ms-1">Chat</span>
                </a>
            </li>
            <li class="nav-item {{ Request::is('agent/settings') || Request::is('agent/settings/*') ? ' active' : '' }}">
                <a class="nav-link {{ Request::is('agent/settings') || Request::is('agent/settings/*') ? ' active' : '' }}" href="{{ route('agent.settings') }}?tab=personal-information">
                    <div class="icon icon-sm -sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <img src="{{ asset('portal/assets/img/setting.svg') }}" alt="icon"/>
                    </div>
                    <span class="nav-link-text ms-1">Settings</span>
                </a>
            </li>
        </ul>
    </div>
</aside>