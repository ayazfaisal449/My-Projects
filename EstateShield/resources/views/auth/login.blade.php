<!--
=========================================================
* Material Dashboard 2 PRO - v3.0.5
=========================================================

* Product Page:  https://www.creative-tim.com/product/material-dashboard-pro
* Copyright 2022 Creative Tim (https://www.creative-tim.com)
* Coded by Creative Tim

=========================================================

* The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.
-->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('backend/assets/img/Fav icon.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('/backend/assets/img/Fav icon.png') }}">


    <title>
        MyEstateShield – USVI Wills & Trusts
    </title>
    <!--     Fonts and icons     -->
    <link rel="stylesheet" type="text/css"
        href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700,900|Roboto+Slab:400,700" />
    <!-- Nucleo Icons -->
    <link href="{{ asset('/backend/assets/css/nucleo-icons.css') }}" rel="stylesheet" />
    <!-- <link href="{{ asset('/backend/assets/css/nucleo-icons.css') }}" rel="stylesheet" /> -->
    <link href="{{ asset('/backend/assets/css/nucleo-svg.css') }}" rel="stylesheet" />
    <!-- Font Awesome Icons -->
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
    <!-- CSS Files -->
    <link id="pagestyle" href="{{ asset('/backend/assets/css/material-dashboard.css?v=3.0.5') }}" rel="stylesheet" />
     <!--toster notification-->
    <link rel="stylesheet" type="text/css"  href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <style>
        .card {

            box-shadow: 0 4px 25px 1px rgb(0 0 0 / 5%), 0 1px 2px 1px rgb(0 0 0 / 6%);

        }
    </style>
</head>

<body class="">
    <nav class=" navbar-expand-lg  border-radius-lg top-0 z-index-3  position-absolute mt-4 py-2 start-0 end-0 mx-4">
        <div class="container-fluid ps-2 pe-0">
            <a class="navbar-brand font-weight-bolder ms-lg-0 ms-3 " href="{{route('frontend.index')}}">
                <img src="{{ asset('/backend/assets/img/Fav icon.png') }}" style="width: 130px; height:95px">
            </a>


        </div>
    </nav>
    <main class="main-content  mt-0">

        <section>
            <div class="page-header min-vh-100">
                <div class="container">
                    <div class="row">

                        <div
                            class="col-6 d-lg-flex d-none h-100 my-auto pe-0 position-absolute top-0 start-0 text-center justify-content-center flex-column">
                            <h4 class="my-2 justify-content-center flex-column" style="color: #10203c;">Hi, Welcome to
                                MyEstateShield</h4>
                            <div class="m-3 my-2 border-radius-lg d-flex flex-column justify-content-center">
                                <a href="{{route('frontend.index')}}"><img src="{{ asset('/backend/assets/img/Illustartion.png') }}"
                                    style="width: 430px;height:358px"></a>

                            </div>
                        </div>

                        <div class="col-xl-4 col-lg-5 col-md-7 d-flex flex-column ms-auto me-auto ms-lg-auto me-lg-5">
                            @error('register_user')
                                <div class="alert alert-success tex-center w-100 m-auto" style="z-index: 99">
                                    <p class="text-white text-center"> Register successfully!</p>
                                </div>
                            @enderror
                            @error('already_register')
                                <div class="alert alert-warning tex-center w-100 m-auto" style="z-index: 99">
                                    <p class="text-white text-center">The user has been already register!!</p>
                                </div>
                            @enderror
                             @error('not_exist')
                                <div class="alert alert-warning tex-center w-100 m-auto" style="z-index: 99">
                                    <p class="text-white text-center">The user not exist!!</p>
                                </div>
                            @enderror
                            @error('block_error')
                                <div class="alert alert-warning tex-center w-100 m-auto" style="z-index: 99">
                                    <p class="text-white text-center">This user is blocked , please contact with management
                                        !!</p>
                                </div>
                            @enderror
                            @error('reset_password')
                                <div class="alert alert-success tex-center w-100 m-auto" style="z-index: 99">
                                    <p class="text-white text-center">Password successfully Reset!</p>
                                </div>
                            @enderror
                            <div class="card card-plain"
                                style="box-shadow: 0 4px 6px -1px rgb(0 0 0 / 10%), 0 2px 4px -1px rgb(0 0 0 / 6%);">
                                <div class="mb-0 text-center mt-2">
                                    <h4 class="font-weight-bolder" style="text-transform: none;">Sign In </h4>
                                </div>

                                <div class="card-body ">
                                    <form id="login-form" role="form" method="POST" action="{{ route('login') }}">
                                        @csrf
                                        @if (session('error'))
                                            <div class="alert alert-danger">

                                                <span class="text-white text-center"> {{ session('error') }}</span>
                                            </div>
                                        @endif
                                        <div class="input-group input-group-outline mb-3">
                                            <label class="form-label">Email</label>
                                            <input type="email" class="form-control" name="email"
                                                :value="old('email')" required autofocus>
                                        </div>
                                        @error('email')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                        <div class="input-group input-group-outline mb-3">
                                            <label class="form-label">Password</label>
                                            <input type="password" class="form-control" name="password" required
                                                autocomplete="current-password">
                                        </div>
                                        @error('password')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                        <div class="col-12 text-end">
                                            <a href="{{ route('forgot.password') }}"
                                                class="font-weigth-bold text-sm float-end">Forgot Password?</a>
                                        </div>
                                </div>
                                <div class=" text-center">
                                    <button type="submit" class="btn btn-lg w-60 mt-1  text-xs  m-3 text-white"
                                        style="background-color: #212B36;">Login</button>
                                </div>
                                <p class="mt-4 text-sm text-center">
                                    Don't have an account?
                                    <a href="{{route('register')}}"
                                        class="text-primary text-gradient font-weight-bold">Sign Up</a>
                                </p>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            </div>
        </section>
    </main>
    <!--   Core JS Files   -->
    <script src="{{ asset('/backend/assets/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('/backend/assets/js/core/bootstrap.min.js') }}"></script>
    <script src="{{ asset('/backend/assets/js/plugins/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('/backend/assets/js/plugins/smooth-scrollbar.min.js') }}"></script>
    <!-- Kanban scripts -->
    <script src="{{ asset('/backend/assets/js/plugins/dragula/dragula.min.js') }}"></script>
    <script src="{{ asset('/backend/assets/js/plugins/jkanban/jkanban.js') }}"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
        var win = navigator.platform.indexOf('Win') > -1;
        if (win && document.querySelector('#sidenav-scrollbar')) {
            var options = {
                damping: '0.5'
            }
            Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
        }
    </script>
    <!-- Github buttons -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <!-- Control Center for Material Dashboard: parallax effects, scripts for the example pages etc -->
    <script src="{{ asset('/backend/assets/js/material-dashboard.min.js?v=3.0.5') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
    @include('admin.include.scripts')
    <script>
        document.getElementById('login-form').addEventListener('submit', function(event) {
            // Collect additional device information
            const userAgent = navigator.userAgent.toLowerCase();
            let deviceType = 'desktop'; // Default to desktop

            // Check for mobile devices
            if (/mobile|android|iphone|ipad|ipod/i.test(userAgent)) {
                deviceType = 'mobile';
            } else if (/windows|macintosh|linux/i.test(userAgent)) {
                // This is for laptops and desktops
                deviceType = 'desktop';
            }

            const screenResolution = `${window.screen.width}x${window.screen.height}`;

            // Create hidden input elements to store additional information
            const deviceTypeInput = document.createElement('input');
            deviceTypeInput.type = 'hidden';
            deviceTypeInput.name = 'device_type'; // Change to match your backend field name
            deviceTypeInput.value = deviceType;

            const screenResolutionInput = document.createElement('input');
            screenResolutionInput.type = 'hidden';
            screenResolutionInput.name = 'screen_resolution'; // Change to match your backend field name
            screenResolutionInput.value = screenResolution;

            // Append the hidden inputs to the form
            this.appendChild(deviceTypeInput);
            this.appendChild(screenResolutionInput);
        });
        </script>

</body>

</html>
