<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
@include('layout.auth.header')
<body class="g-sidenav-show" style="background-color: #FAFAFA;">
    <main class="main-content main-content-bg mt-0">
        <section>
            <div class="page-header min-vh-100">
                <div class="container-fluid vh-100 d-flex flex-column">
                    <div class="row flex-grow-1">
                        <div class="col-md-6 d-flex flex-column align-items-end justify-content-center">
                            <div class="mb-4">
                                <img src="{{ asset('portal/assets/images/logo.png') }}" alt="Logo" class="logo-img" style="width: 180px; position: absolute; top: 5%; left: 24px;"/>
                            </div>
                            @yield('content')
                        </div>
                        <div class="col-md-6 d-none d-md-flex align-items-center justify-content-end p-0">
                            @if (request()->routeIs('password.request'))
                                <div class="auth-illustration h-100 w-100"
                                     style="background-image: url('{{ asset('portal/assets/images/forgot-password-illustration.png') }}'); background-size: contain; background-repeat: no-repeat; background-position: right; margin-right: -20px;"></div>
                            @elseif (request()->routeIs('password.reset'))
                                <div class="auth-illustration h-100 w-100"
                                     style="background-image: url('{{ asset('portal/assets/images/request-sent-illustration.png') }}'); background-size: contain; background-repeat: no-repeat; background-position: right; margin-right: -20px;"></div>
                            @else
                                <div class="auth-illustration h-100 w-100"
                                     style="background-image: url('{{ asset('portal/assets/images/auth-illustration.png') }}'); background-size: contain; background-repeat: no-repeat; background-position: right; margin-right: -20px;"></div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    @include('layout.auth.script')
</body>
</html>
