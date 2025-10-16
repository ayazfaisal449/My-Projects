<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3 "
    id="sidenav-main">

    <div class="sidenav-header">
        <img src="{{ asset('portal/assets/images/close-icon.png') }}" alt=""
            class="position-absolute d-xl-none end-0 top-0 m-3" id="closeSidebar" />
        <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none"
            aria-hidden="true" id="iconSidenav"></i>
        <a class="navbar-brand m-0 d-flex justify-content-center" href="{{ url('/') }}">
            <img src="{{ asset('portal/assets/images/logo.png') }}" class="navbar-brand-img h-100 custom-logo"
                alt="main_logo" />
        </a>
    </div>
    <div class="collapse navbar-collapse w-auto h-auto mt-5" id="sidenav-collapse-main">
        <ul class="navbar-nav">
            {{ $slot }}
        </ul>
    </div>
</aside>
