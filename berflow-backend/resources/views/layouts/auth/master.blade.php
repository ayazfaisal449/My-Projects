<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
@include('layouts.auth.header')

<body class="">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="navbar navbar-expand-lg top-0 z-index-3 position-absolute my-3 py-2 start-0 end-0 mx-8">
                    <div class="container-fluid d-flex justify-content-center justify-content-lg-start mx-0 mb-3 px-0">
                        <a class="navbar-brand font-weight-bolder ms-3">
                            <img src="{{ asset('portal/assets/img/sidebar logo.png') }}" class="w-45 mb-5 pb-5 " />
                        </a>
                    </div>
                </nav>
            </div>
        </div>
    </div>

    <main class="main-content main-content-bg mt-0">
        <section>
            <div class="page-header min-vh-100">
                <div class="container">
                    <div class="row">
                        @yield('content')
                    </div>
                </div>
            </div>
        </section>
    </main>

    @include('layouts.auth.script')
</body>

</html>
