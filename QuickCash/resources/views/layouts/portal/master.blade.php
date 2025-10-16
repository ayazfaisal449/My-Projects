<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
@include('layouts.portal.header')

<body class="g-sidenav-show " style="background-color: #F4F5F6;">

    @include('layouts.portal.sidebar')
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        @include('layouts.portal.navbar')
        @yield('content')
        @include('layouts.portal.footer')
    </main>
    @include('layouts.portal.script')

</body>

</html>
