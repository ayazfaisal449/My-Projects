<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('images/Fav icon.png') }}" />
        <link rel="icon" type="image/png" href="{{ asset('assets/img/small-logos/logo.png') }}" />
        <title>
            Sing In
        </title>
        <!--     Fonts and icons     -->
        <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700,900|Roboto+Slab:400,700" />
        <!-- Nucleo Icons -->
        <link href="{{ asset('assets/css/nucleo-icons.css') }}" rel="stylesheet" />
        <link href="{{ asset('assets/css/nucleo-svg.css') }}" rel="stylesheet" />
        <!-- Font Awesome Icons -->
        <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
        <!-- Material Icons -->
        <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet" />
        <!-- CSS Files -->
        <link id="pagestyle" href="{{ asset('assets/css/material-dashboard.css?v=3.0.6') }}" rel="stylesheet" />

        <link
            rel="stylesheet"
            href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
            integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
            crossorigin="anonymous"
            referrerpolicy="no-referrer"
        />
        <script
            src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/js/all.min.js"
            integrity="sha512-6sSYJqDreZRZGkJ3b+YfdhB3MzmuP9R7X1QZ6g5aIXhRvR1Y/N/P47jmnkENm7YL3oqsmI6AK+V6AD99uWDnIw=="
            crossorigin="anonymous"
            referrerpolicy="no-referrer"
        ></script>

        <style>
            .error {
                color: red;
                font-size: 12px;
                margin-bottom: 0px;
            }
        </style>
    </head>

    <body class="bg-light">
        <main class="main-content mt-0">
            <section>
                <div class="page-header min-vh-100 d-flex justify-content-center">
                    <div class="container pt-0">
                        <div class="row p-3 px-0 mb-3 pt-0 fixed-header">
                            <div class="container col-2">
                                <a class="ms-lg-0 ms-3 text-white" href="#">
                                    <img src="{{ asset('assets/img/small-logos/logo.png') }}" class="w-75" />
                                </a>
                            </div>
                        </div>
                        <div class="row position-relative">
                            <div class="col-6 d-lg-flex d-none h-100 my-auto pe-0 position-absolute top-3 start-0 text-center justify-content-center flex-column">
                                <div class="position-relative h-100 m-3 px-6 border-radius-lg d-flex flex-column justify-content-center">
                                    <img src="{{ asset('assets/img/illustrations/Illustration.png') }}" class="mt-6" height="84%" width="100%" />
                                </div>
                            </div>
                            <div class="col-2"></div>
                            <div class="col-xl-4 col-lg-5 col-md-8 d-flex flex-column ms-lg-auto py-4 px-1">
                                <div class="card shadow">
                                    <div class="card-header pb-0 text-center pb-4">
                                        <h5 class="font-weight-bolder text-center">Sign In</h5>
                                        <p class="mb-0">Enter your Email and Password to sign in</p>
                                    </div>
                                    <!-- Display success or error messages -->
                                    <div class="card-body pt-2">
                                        @if (session('success'))
                                            <div class="alert alert-success">{{ session('success') }}</div>
                                        @endif 
                                        <form id="loginForm" method="POST" action="{{ route('login') }}" id="loginForm">
                                            @csrf
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="input-group input-group-outline mb-3">
                                                        <label class="form-label">Email</label>
                                                        <input type="email" id="email" autofocus name="email" class="form-control rounded w-100 @error('email') border-danger @enderror" />
                                                        @error('email')
                                                            <div class="error">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-12">
                                                    <div class="input-group input-group-outline">
                                                        <label class="form-label">Password</label>
                                                        <input type="password" id="password" name="password" class="form-control rounded w-100 @error('password') border-danger @enderror" />
                                                        @error('password')
                                                            <div class="error">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="text-end ">
                                                <label>
                                                    <a href="{{ route('password.request') }}" class="text-info font-weight-bolder"><u>Forgot password?</u></a>
                                                </label>
                                            </div>
                                            <div class="text-center">
                                                <button type="submit" class="btn text-white btn-sm w-100 mt-2 mb-0 green-gradient">Login</button>
                                            </div>
                                            <div class="text-center mt-3">
                                                <label>
                                                    Don't have an account? <a href="{{ route('register') }}" class="text-info font-weight-bolder"><u>Sign Up</u></a>
                                                </label>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <!-- FrontEnd Validations -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.js"></script>
        <!--   Core JS Files   -->
        <script src="{{ asset('assets/js/core/popper.min.js') }}"></script>
        <script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
        <script src="{{ asset('assets/js/plugins/perfect-scrollbar.min.js') }}"></script>
        <script src="{{ asset('assets/js/plugins/smooth-scrollbar.min.js') }}"></script>
        <!-- Kanban scripts -->
        <script src="{{ asset('assets/js/plugins/dragula/dragula.min.js') }}"></script>
        <script src="{{ asset('assets/js/plugins/jkanban/jkanban.js') }}"></script>
        <script>
            var win = navigator.platform.indexOf("Win") > -1;
            if (win && document.querySelector("#sidenav-scrollbar")) {
                var options = {
                    damping: "0.5",
                };
                Scrollbar.init(document.querySelector("#sidenav-scrollbar"), options);
            }
        </script>
        <!-- Github buttons -->
        <script async defer src="https://buttons.github.io/buttons.js"></script>
        <!-- Control Center for Material Dashboard: parallax effects, scripts for the example pages etc -->
        <script src="{{ asset('assets/js/material-dashboard.min.js?v=3.0.5') }}"></script>
        <script>
            $(document).ready(function() {
                $('#loginForm').validate({
                    rules: {
                        email: {
                            required: true,
                            email: true
                        },
                        password: {
                            required: true,
                        }
                    },
                    messages: {
                        email: {
                            required: "Please enter your email address",
                            email: "Please enter a valid email address"
                        },
                        password: {
                            required: "Please enter your password"
                        }
                    }
                });
            });
        </script>
    </body>
</html>
