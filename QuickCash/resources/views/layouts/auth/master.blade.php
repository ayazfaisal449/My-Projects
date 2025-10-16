<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
@include('layouts.auth.header')

<body class="">
    <main class="main-content mt-0" style="background-color: #FFFFFF;">
        <div class="container-fluid">
            <div class="row" style="height: 100vh">
                <img src="{{ asset('portal/assets/images/logo.png') }}" alt="Logo" class="logo img-fluid" />


                @yield('content')
            </div>
        </div>
    </main>

    @include('layouts.auth.script')
</body>

</html>
