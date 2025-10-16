<!DOCTYPE html>
<html lang="en">

<head>
    @include('client.onboarding.dynamic_head')
    <title> MyEstateShield – USVI Wills & Trusts</title>
    @yield('style')
</head>
<body class="">
    <nav class=" navbar-expand-lg  border-radius-lg top-0 z-index-3  position-absolute mt-4 py-2 start-0 end-0 mx-4">
        <div class="container-fluid ps-2 pe-0">
            <a class="navbar-brand font-weight-bolder ms-lg-0 ms-3 " href="{{route('login')}}">
                <img src="{{ asset('/backend/assets/img/Fav icon.png') }}" style="width: 75px; height:75px">
            </a>


        </div>
    </nav>
    <main class="main-content  mt-0">
        @yield('content')
    </main>

    @include('client.onboarding.dynamic_scripts')
    <!----run tooltip-------->
<script>
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
</script>
 @yield('script')
</body>

</html>
