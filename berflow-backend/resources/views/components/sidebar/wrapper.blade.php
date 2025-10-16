@props(['userType'])

<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3"
    id="sidenav-main">
    <div class="sidenav-header">
        <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none"
            aria-hidden="true" id="iconSidenav"></i>
        <a class="navbar-brand d-flex justify-content-center m-0" href="#">
            <img src="{{ asset('portal/assets/img/sidebar logo.png') }}" class="navbar-brand-img" alt="main_logo">
        </a>
    </div>
    <hr class="horizontal dark mt-4">

    <div class="collapse navbar-collapse w-auto h-auto" id="sidenav-collapse-main">
        <ul class="navbar-nav">
            {{ $slot }}
        </ul>
    </div>

    <div class="sidenav-footer mx-3 mt-3 pt-3">
        <div class="card card-background shadow-none" id="sidenavCard">
            <div class="full-background"
                style="background-image: url('{{ asset('portal/assets/img/need help card.png') }}')"></div>
            <div class="card-body text-start p-3 w-100">
                <div class="d-flex">
                    <div
                        class="icon icon-shape icon-sm bg-white shadow text-center mb-3 d-flex align-items-center justify-content-center border-radius-md">
                        <img src="{{ asset('portal/assets/img/Need Help.png') }}" />
                    </div>
                    <p class="text-white up mb-0 ms-2 text-sm">Need Help?</p>
                </div>
                <div class="">
                    <a href="{{ route($userType . '.faqs.index') }}" class="btn btn-info btn-sm w-100 mb-0">FAQs</a>
                </div>
            </div>
        </div>
    </div>
</aside>
