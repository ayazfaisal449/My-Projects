<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
@include('layouts.portal.header')

<body class="g-sidenav-show " style="background-color: #F4F5F6;">

    @if (
        !request()->routeIs('doctor.patients.create') &&
            !request()->routeIs('patient.profile.create') &&
            !request()->routeIs('hospital.patients.create') &&
            !request()->routeIs('doctor.subscription.*') &&
            !request()->routeIs('pharmacy.subscription.*') &&
            !request()->routeIs('owner.subscription.*'))

        @include('layouts.portal.sidebar')

        <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
            @include('layouts.portal.navbar')
            @yield('content')
            @include('layouts.portal.footer')
        </main>

        @include('layouts.portal.script')
    @else
        @if (
            !request()->routeIs('doctor.subscription.*') &&
                !request()->routeIs('owner.subscription.*') &&
                !request()->routeIs('pharmacy.subscription.*'))
            <div class="page-header position-relative m-3 border-radius-xl min-vh-35"
                style="background-image: url('{{ asset('portal/assets/img/Banner.png') }}');background-repeat: no-repeat;">
                <div class="container ms-5  postion-relative z-index-2">
                    <h4 class="text-white mt-n5">Set Up Patient's Profile</h4>
                </div>
            </div>
        @endif

        @yield('content')

        @include('layouts.portal.script')

    @endif
</body>

</html>
