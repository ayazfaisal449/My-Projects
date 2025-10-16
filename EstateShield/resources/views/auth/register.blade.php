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
    <style>
        .card {

            box-shadow: 0 4px 25px 1px rgb(0 0 0 / 5%), 0 1px 2px 1px rgb(0 0 0 / 6%);

        }
    </style>
</head>

<body class="">
    <nav class=" navbar-expand-lg  border-radius-lg top-0 z-index-3  position-absolute mt-4 py-2 start-0 end-0 mx-4">
        <div class="container-fluid ps-2 pe-0">
            <a class="navbar-brand font-weight-bolder ms-lg-0 ms-3 " href="#">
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
                            <div class=" m-3 my-2 border-radius-lg d-flex flex-column justify-content-center">
                                <a href="{{ route('frontend.index') }}"><img
                                        src="{{ asset('/backend/assets/img/Illustartion.png') }}"
                                        style="width: 430px;height:358px"></a>

                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-5 col-md-7 d-flex flex-column ms-auto me-auto ms-lg-auto me-lg-5">
                            <div class="card card-plain"
                                style="box-shadow: 0 4px 6px -1px rgb(0 0 0 / 10%), 0 2px 4px -1px rgb(0 0 0 / 6%);">
                                <div class="mb-0 text-center mt-2">
                                    <h4 class="font-weight-bolder " style="text-transform: none;">Sign Up as <strong
                                            class="text-info text-gradient"> {{ $data->role_type ?? '' }}</strong></h4>
                                    <p class="mt-4 text-sm text-center">
                                        Already have an account?
                                        <a href="{{ route('login') }}"
                                            class="text-info text-gradient font-weight-bold">Sign In</a>
                                    </p>
                                </div>
                                <div class="card-body ">
                                    <form id="register-form" role="form" action="{{ route('register') }}"
                                        method="POST">
                                        @csrf
                                        <input type="hidden" value="{{ $data->role_type }}" name="role_type">
                                        <input type="hidden" value="{{ $data->added_by }}" name="added_by">
                                        <div class="row">
                                            @if ($data->role_type == 'Client')
                                                <div class="col-md-6">
                                                    <div class="input-group input-group-outline mb-3">
                                                        <label class="form-label">First Name</label>
                                                        <input type="text" class="form-control" name="first_name"
                                                            value="{{ $data->fname ?? '' }}" />

                                                    </div>
                                                    @error('first_name')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="input-group input-group-outline mb-3">
                                                        <label class="form-label">Last Name</label>
                                                        <input type="text" class="form-control" name="last_name"
                                                            value="{{ $data->lname ?? '' }}" />
                                                    </div>
                                                    @error('first_name')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            @else
                                                <div class="col-md-12">
                                                    <div class="input-group input-group-outline mb-3">
                                                        <label class="form-label">Full Name</label>
                                                        <input type="text" class="form-control" name="full_name"
                                                            value="{{ $data->fullname ?? '' }}" />

                                                    </div>
                                                    @error('full_name')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            @endif

                                            <div class="col-md-12">
                                                <div class="input-group input-group-outline mb-3">
                                                    <label class="form-label">Phone</label>
                                                    <input type="text" class="form-control" name="contact"
                                                        value="{{ $data->contact }}" />

                                                </div>
                                                @error('contact')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-md-12">
                                                <div class="input-group input-group-outline mb-3">
                                                    <label class="form-label">Email</label>
                                                    <input type="email" class="form-control"
                                                        value="{{ $data->email ?? '' }}" name="email" readonly />

                                                </div>
                                                @error('email')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <div class="input-group input-group-outline mb-3">
                                                    <label class="form-label">Street Address</label>
                                                    <input type="text" class="form-control" name="address" />

                                                </div>
                                                @error('address')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <div class="input-group input-group-outline mb-3">
                                                    <label class="form-label">City</label>
                                                    <input type="text" class="form-control" name="city" />

                                                </div>
                                                @error('city')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <div class="input-group input-group-outline mb-3">
                                                    <label class="form-label">State</label>
                                                    <input type="text" class="form-control" name="state" />
                                                    @error('state')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="input-group input-group-outline mb-3">
                                                    <label class="form-label">Zip Code</label>
                                                    <input type="text" class="form-control" name="zip_code" />

                                                </div>
                                                @error('zip_code')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-md-12">
                                                <div class="input-group input-group-outline mb-3">
                                                    <label class="form-label">Password</label>
                                                    <input type="password" class="form-control" id="reg-pass"
                                                        name="password" />
                                                </div>
                                                <span id="password-error" style="color: red;"></span>
                                                @error('password')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <p class="mt-1">Password must be at least 8 characters</p>
                                            <div class="col-md-12">
                                                <div class="input-group input-group-outline mb-3">
                                                    <label class="form-label">Confirm Password</label>
                                                    <input type="password" class="form-control" id="reg-pass-confirm"
                                                        name="password_confirmation" />
                                                </div>
                                                <span id="confirm-password-error" style="color: red;"></span>
                                                @error('password_confirmation')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                            <div class="row">
                                                <div class=" form-check ps-0">
                                                    <input class="form-check-input me-2 ms-4" type="checkbox"
                                                        name="sms_opt_in" required />
                                                    <label class="custom-control-label" for="customCheck1"><strong>I
                                                            agree to receive text messages from</strong>
                                                        <a href="javascript:;" class="text-info">EstateShield VI
                                                            Team</a>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="form-check ps-0">
                                                <input class="form-check-input" type="checkbox" required />
                                                <label class="custom-control-label" for="customCheck1"><strong>I agree
                                                        to the</strong>
                                                    <a href="{{ asset('/pdf/TermsOfService.pdf') }}" target="_blank"
                                                        class="text-info">EstateShield VI terms</a>
                                                </label>
                                            </div>
                                            <div class="form-check ps-0">
                                                <input class="form-check-input" type="checkbox" name="promotional_sms_status" value="yes"
                                                    required />
                                                    <label class="custom-control-label " style="display: inline;"
                                                    for="customCheck1">By submitting this form and signing up for texts, you consent to receive customer support, promotional and informational calls, emails or text messages from <strong class="text-info"> EstateShield VI, LLC </strong>
                                                     the number provided. Consent is not a condition of purchase. Msg & data rates may apply. Msg frequency varies. Unsubscribe at any time by replying STOP. Reply HELP for help.
                                                     <br>
                                                     <a href="{{asset('/pdf/TermsOfService.pdf') }}" target="_blank" class="text-info">Terms & Conditions</a>
                                                     <br>
                                                     <a href="https://www.dropbox.com/scl/fi/quq45g4ylvng3bh8mmewn/Privacy-Notice-9.27.2024.docx?rlkey=xp9ypr24vqod13fmoqy9fwt45&e=1&st=9rkb7aeo&dl=0" target="_blank" class="text-info"> Privacy Notice</a>
                                                    </label>
                                            </div>
                                            <div class="g-recaptcha"
                                                data-sitekey="6LcwcKAqAAAAAFPNWCCHXpM6TfHtUQTFTi-tiDo_"></div>
                                            @error('g-recaptcha-response')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                            <div class="text-center">
                                                <button type="submit" disabled id="submit-btn"
                                                    class="btn bg-gradient-dark w-100 my-4 mb-2 text-white"
                                                    style="background-color: #212B36;">Create Account</button>
                                            </div>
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
    <!--   Core JS Files   -->
    <script src="{{ asset('/backend/assets/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('/backend/assets/js/core/bootstrap.min.js') }}"></script>
    <script src="{{ asset('/backend/assets/js/plugins/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('/backend/assets/js/plugins/smooth-scrollbar.min.js') }}"></script>
    <!-- Kanban scripts -->
    <script src="{{ asset('/backend/assets/js/plugins/dragula/dragula.min.js') }}"></script>
    <script src="{{ asset('/backend/assets/js/plugins/jkanban/jkanban.js') }}"></script>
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
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <script>
        document.querySelector('.g-recaptcha').addEventListener('change', function() {
            document.getElementById('submit-btn').disabled = false;
        });
    </script>

    <script>
        $(document).ready(function() {

            $('#reg-pass').on('input', function() {
                var password = $(this).val();
                if (password.length >= 8) {

                    $('#password-error').text('');
                } else {
                    $('#submit-btn').prop('disabled', true);
                    $('#password-error').text('Your password have less than 8 characters');
                }
            });

            //password and confirm password maching
            $('#reg-pass-confirm').on('input', function() {
                var password = $('#reg-pass').val();
                var confirmPassword = $(this).val();
                if (password !== confirmPassword) {
                    $('#confirm-password-error').text('Password and confirm password do not match');
                    $('#submit-btn').prop('disabled', true);
                } else {
                    $('#confirm-password-error').text('');
                    $('#submit-btn').prop('disabled', false);
                }
            });
        });
    </script>
    <script>
        document.getElementById('register-form').addEventListener('submit', function(event) {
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
