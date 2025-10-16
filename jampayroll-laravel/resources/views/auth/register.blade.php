<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('images/Fav icon.png') }}" />
        <link rel="icon" type="image/png" href="{{ asset('assets/img/small-logos/logo.png') }}" />
        <title>
            Sing Up
        </title>
        <!--     Fonts and icons     -->
        <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700,900|Roboto+Slab:400,700" />
        <!-- Nucleo Icons -->
        <link href="{{ asset('assets/css/nucleo-icons.css') }}" rel="stylesheet" />
        <link href="{{ asset('assets/css/nucleo-svg.css') }}" rel="stylesheet" />
        <!-- Font Awesome Icons -->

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
                    <div class="container container-lg">
                        <div class="row p-3 px-0 mb-3">
                            <div class="container col-2">
                                <a class="ms-lg-0 ms-3 text-white" href="#">
                                    <img src="{{ asset('assets/img/small-logos/logo.png') }}" class="w-75" />
                                </a>
                            </div>
                        </div>
                        <div class="row position-relative">
                            <div class="col-6 d-lg-flex d-none h-100 my-auto pe-0 position-absolute top-0 start-0 text-center justify-content-center flex-column">
                                <div class="position-relative h-100 m-3 px-7 border-radius-lg d-flex flex-column justify-content-center">
                                    <img src="{{ asset('assets/img/illustrations/Illustration.png') }}" />
                                </div>
                            </div>

                            <div class="col-xl-6 col-lg-6 col-md-10 d-flex flex-column ms-auto ms-lg-auto p-3">
                                <div class="card shadow">
                                    <div class="card-header pb-0 text-center pb-4">
                                        <h5 class="font-weight-bolder text-center">Sign Up</h5>
                                        <p class="mb-0">Enter the Following detail to sign up</p>
                                    </div>
                                    <div class="card-body pt-2">
                                        @if(session('error'))
                                        <div class="alert alert-danger alertError">
                                            <span class="text-white">{{ session('error') }}</span>
                                        </div>
                                        @endif
                                        <form id="register_form" method="post" action="{{ route('register') }}">
                                            @csrf
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="input-group input-group-outline mb-3 show_after">
                                                        <label class="form-label">Company name</label>
                                                        <input type="text" name="company_name" autofocus class="form-control w-100 rounded" value="{{ old('company_name') }}" />
                                                        @error('company_name')
                                                        <span class="error">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="input-group input-group-outline mb-3">
                                                        <label class="form-label">Company TRN</label>
                                                        <input type="number" name="company_trn" class="form-control w-100 rounded" value="{{ old('company_trn') }}" />
                                                        @error('company_trn')
                                                        <span class="error">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                    @error('company_trn')
                                                    <span class="error">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="input-group input-group-outline mb-3">
                                                        <label class="form-label">NIS #</label>
                                                        <input type="number" name="company_nis" class="form-control w-100 rounded" value="{{ old('company_nis') }}" />
                                                    </div>
                                                    @error('company_nic')
                                                    <span class="error">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="input-group input-group-outline mb-3">
                                                        <label class="form-label">Email</label>
                                                        <input type="email" name="email" class="form-control w-100 rounded" value="{{ old('email') }}" />
                                                        @error('email')
                                                        <span class="error">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="input-group input-group-outline mb-3">
                                                        <label class="form-label">Phone #</label>
                                                        <input type="number" name="company_phone" class="form-control w-100 rounded" value="{{ old('company_phone') }}" />
                                                        @error('company_phone')
                                                        <span class="error">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="input-group input-group-outline mb-3">
                                                        <label class="form-label">Street Address</label>
                                                        <input type="text" name="company_address" class="form-control w-100 rounded" value="{{ old('company_address') }}" />
                                                        @error('company_address')
                                                        <span class="error">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="input-group input-group-outline mb-3">
                                                        <label class="form-label">City/Town</label>
                                                        <input type="text" name="company_city" class="form-control w-100 rounded" value="{{ old('company_city') }}" />
                                                        @error('company_city')
                                                        <span class="error">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="input-group input-group-outline mb-3">
                                                        <label class="form-label">Post office</label>
                                                        <input type="number" name="company_post_office" class="form-control w-100 rounded" value="{{ old('company_post_office') }}" />
                                                        @error('company_post_office')
                                                        <span class="error">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="input-group input-group-outline mb-3">
                                                        <label class="form-label">Parish</label>
                                                        <input type="text" name="company_parish" class="form-control w-100 rounded" value="{{ old('company_parish') }}" />
                                                        @error('company_parish')
                                                        <span class="error">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="input-group input-group-outline mb-3">
                                                        <label class="form-label">Password</label>
                                                        <input type="password" name="password" id="password" class="form-control w-100 rounded" />
                                                        @error('password')
                                                        <span class="error">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="input-group input-group-outline mb-3">
                                                        <label class="form-label">Confirm Password</label>
                                                        <input id="password-confirm" type="password" class="form-control w-100 rounded" name="password_confirmation" autocomplete="new-password" />
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="text-center">
                                                <button type="submit" class="btn green-gradient btn-sm w-50 mt-4 mb-0 text-white">Sign Up</button>
                                            </div>
                                            <div class="text-center mt-2">
                                                <label>
                                                    Already have an account? <a href="{{ route('login') }}" class="text-info font-weight-bolder"><u>Sign In</u></a>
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

        <!-- Include jQuery -->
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
            $(document).ready(function () {
                setTimeout(() => {
                    $('.alertError').hide();
                }, 6000);
                
                $("#register_form").validate({
                    rules: {
                        company_name: {
                            required: true,
                            //minlength: 3,
                            maxlength: 50,
                        },
                        company_trn:{
                            required: true, 
                            number: true,
                        },
                        company_nis:{
                            required: true,
                            number: true,
                        },
                        email: {
                            required: true,
                            email: true,
                        },
                        company_phone: {
                            required: true,
                            number: true,
                            minlength: 10,
                            maxlength: 15,
                        },
                        company_address:{
                            required: true,
                        },
                        company_city:{
                            required: true,
                        },
                        company_post_office:{
                            required: true,
                            // minlength: 3,
                            maxlength: 50,
                        },
                        company_parish:{
                            required: true,
                        },
                        password:{
                            required: true,
                            minlength: 8,
                            maxlength: 20,
                        },
                        password_confirmation:{
                            required: true,
                            equalTo: "#password",
                        }
                    },
                    messages: {
                        company_name: {
                            required: "Please enter your company name",
                        },
                        company_trn:{
                            required: "Please enter your company TRN",
                        },
                        company_nis:{
                            required: "Please enter your company NIS",
                        },
                        email: {
                            required: "Please enter your email",
                        },
                        company_phone: {
                            required: "Please enter your phone number",
                            minlength: "Your phone number must be at least 10 digits",
                            maxlength: "Your phone number must be at most 15 digits",
                        },
                        company_address:{
                            required: "Please enter your company address",
                        },
                        company_city:{
                            required: "Please enter city",
                        },
                        company_post_office:{
                            required: "Please enter post office",
                        },
                        company_parish:{
                            required: "Please enter parish",
                        },
                        password:{
                            required: "Please enter your password",
                            minlength: "Your password must be at least 8 characters long",
                        },
                        password_confirmation:{
                            required: "Please enter your password",
                            equalTo: "Your password and confirmation password do not match",
                        }
                    }
                });
            });
        </script>
    </body>
</html>
