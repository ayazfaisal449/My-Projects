<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
@include('layout.portal.header')

<body class="g-sidenav-show" style="background-color: #FAFAFA;">
    @include('layout.portal.sidebar')
    <main class="main-content border-radius-lg ">
        @include('layout.portal.navbar')
        @yield('content')
        @include('layout.portal.footer')
    </main>
    @include('layout.portal.script')
</body>

</html>
