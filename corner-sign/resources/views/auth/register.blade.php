<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('portal/assets/img/apple-icon.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('portal/assets/img/fav.png') }}">
    <title>Sign Up | {{ config('app.name') }} </title>
    <!-- Fonts and icons -->
    <link href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,800" rel="stylesheet" />
    <!-- Nucleo Icons -->
    <link href="https://demos.creative-tim.com/argon-dashboard-pro/assets/css/nucleo-icons.css" rel="stylesheet" />
    <link href="https://demos.creative-tim.com/argon-dashboard-pro/assets/css/nucleo-svg.css" rel="stylesheet" />
    <!-- Font Awesome Icons -->
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <!-- CSS Files -->
    <link id="pagestyle" href="{{ asset('portal/assets/css/soft-ui-dashboard.css?v=1.2.0') }}" rel="stylesheet" />
    <script src="https://api.nepcha.com/js/nepcha-analytics.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet" />
    <style>
        .was-validated .form-control:invalid,
        .form-control.is-invalid {
            background-image: none !important;
        }

        .separator {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            /* Space between the lines and text */
            margin: 20px 0;
            /* Top and bottom spacing */
        }

        .line {
            flex: 1;
            height: 1px;
            border-top: 2px solid #ccc;
            /* Dashed line */
            margin: 0 5px;
        }

        .text {
            color: #999;
            /* Light gray color */
            white-space: nowrap;
            /* Prevent text from wrapping */
        }

        /* hide arrows Chrome, Safari, Edge, Opera */
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none !important;
            margin: 0 !important;
        }

        /* Firefox */
        input[type=number] {
            -moz-appearance: textfield !important;
        }

        .form-check:not(.form-switch) .form-check-input[type=checkbox]:after {
            transition: opacity .25s ease-in-out;
            font-family: "Font Awesome 5 Free";
            /* Ensure correct FontAwesome font */
            font-weight: 900;
            /* Use this for solid icons */
            content: "\f00c";
            /* Unicode for check icon */
            width: 100%;
            height: 100%;
            color: #fff;
            position: absolute;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 0.67rem;
            opacity: 0;
            /* Adjust based on visibility logic */
        }
    </style>
</head>

<body>
    <div class="container-fluid position-sticky z-index-sticky top-0">
        <nav class="top-0 z-index-3 position-absolute mt-4 start-0 end-0 ">
            <a class="navbar-brand font-weight-bolder ms-4" href="{{ url('/') }}">
                <img src="{{ asset('portal/assets/img/Logo.png') }}" class="mt-4 mx-2" alt="logo" width="70px" />
            </a>
        </nav>
        {{-- <a href="{{ route('social.provider',['provider'=>'facebook']) }}">
            facebook
        </a> --}}
    </div>
    <main class="main-content mt-0" style="background-color: #F6F8F8;">
        <section>
            <div class="page-header min-vh-100">
                <div class="container">
                    <div class="row">
                        <div
                            class="col-md-6 col-xl-6 d-lg-flex border-radius-lg d-none h-100 pe-0 position-absolute top-0 text-center start-0 justify-content-center flex-column">
                            <div class="position-relative h-100 px-7 d-flex flex-column justify-content-center">
                                <img src="{{ asset('portal/assets/img/Group 54113.png') }}" alt="pattern-lines"
                                    class="position-absolute start-0 pt-4"
                                    style="background-size: contain;width: -webkit-fill-available;">
                            </div>
                        </div>
                        <div
                            class="col-xl-6 col-lg-6 col-md-6 d-lg-flex h-100 text-center end-0 d-flex justify-content-center flex-column position-absolute top-0 ">
                            <div
                                class="position-relative card my-3 h-100  border-radius-lg d-flex flex-column justify-content-center">
                                <div class="col-10 mx-auto">
                                    <form method="post" action="{{ route('sign.up.save') }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        @if (session('status'))
                                            <div class="alert alert-secondary alert-dismissible fade show text-start"
                                                role="alert" style="background: #c5c5c8c2 !important;">
                                                <span class="alert-text"><strong>Success!</strong>
                                                    {{ session('status') ?? 'Success' }}</span>
                                                <button type="button" class="btn-close py-0 pt-2 text-dark"
                                                    data-bs-dismiss="alert" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                        @endif
                                        @if (session('error'))
                                            <div class="alert alert-secondary alert-dismissible fade show text-start"
                                                role="alert" style="background: #c5c5c8c2 !important;">
                                                <span class="alert-text"><strong>Error!</strong>
                                                    {{ session('error') ?? 'Error' }}</span>
                                                <button type="button" class="btn-close py-0 pt-2 text-dark"
                                                    data-bs-dismiss="alert" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                        @endif
                                        <h3 class="font-weight-bolder mb-2 mt-5">Sign Up</h3>
                                        <p class="mb-3 text-sm mx-auto">
                                            Are you an existing agent?
                                            <a href="{{ route('agent.login') }}" class="pb-0 mb-0"
                                                style="color: #0000EE !important;">
                                                <span class="font-weight-bold text-sm pb-0 mb-0">Sign In</span>
                                            </a>
                                        </p>
                                        <div class="row mb-3">
                                            <div class="col-xl-6 col-lg-6 col-md-6">
                                                <div class="mb-3">
                                                    <input type="text"
                                                        class="form-control form-control-lg @error('first_name') is-invalid @enderror"
                                                        placeholder="First Name" name="first_name"
                                                        @if (old('first_name')) value="{{ old('first_name') }}" @endif
                                                        onfocus="focused(this)" onfocusout="defocused(this)">
                                                    @error('first_name')
                                                        <span class="invalid-feedback" role="alert"
                                                            style="text-align: left">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-xl-6 col-lg-6 col-md-6">
                                                <div class="mb-3">
                                                    <input type="text"
                                                        class="form-control form-control-lg @error('last_name') is-invalid @enderror"
                                                        placeholder="Last Name" name="last_name"
                                                        @if (old('last_name')) value="{{ old('last_name') }}" @endif
                                                        onfocus="focused(this)" onfocusout="defocused(this)">
                                                    @error('last_name')
                                                        <span class="invalid-feedback" role="alert"
                                                            style="text-align: left">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-xl-6 col-lg-6 col-md-6">
                                                <div class="mb-3">
                                                    <input type="email"
                                                        class="form-control form-control-lg @error('email') is-invalid @enderror"
                                                        name="email"
                                                        @if (old('email')) value="{{ old('email') }}" @endif
                                                        placeholder="Email" aria-describedby="Email"
                                                        onfocus="focused(this)" onfocusout="defocused(this)">
                                                    @error('email')
                                                        <span class="invalid-feedback" role="alert"
                                                            style="text-align: left">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-xl-6 col-lg-6 col-md-6">
                                                <div class="mb-3">
                                                    <input type="text"
                                                        class="form-control form-control-lg @error('user_name') is-invalid @enderror"
                                                        placeholder="User Name" name="user_name"
                                                        @if (old('user_name')) value="{{ old('user_name') }}" @endif
                                                        onfocus="focused(this)" onfocusout="defocused(this)">
                                                    @error('user_name')
                                                        <span class="invalid-feedback" role="alert"
                                                            style="text-align: left">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-xl-6 col-lg-6 col-md-6">
                                                <div class="mb-3">
                                                    <input type="number"
                                                        class="form-control form-control-lg @error('phone_number') is-invalid @enderror"
                                                        placeholder="Phone Number" name="phone_number"
                                                        @if (old('phone_number')) value="{{ old('phone_number') }}" @endif
                                                        onfocus="focused(this)" onfocusout="defocused(this)">
                                                    @error('phone_number')
                                                        <span class="invalid-feedback" role="alert"
                                                            style="text-align: left">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-xl-6 col-lg-6 col-md-6">
                                                <div class="mb-3">
                                                    <input type="file"
                                                        class="form-control form-control-lg @error('image') is-invalid @enderror"
                                                        name="image">
                                                    @error('image')
                                                        <span class="invalid-feedback" role="alert"
                                                            style="text-align: left">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-xl-6 col-lg-6 col-md-6 ">
                                                <div class="mb-3 position-relative">
                                                    <input type="password"
                                                        class="form-control form-control-lg @error('password') is-invalid @enderror"
                                                        name="password" id="password-field" placeholder="Password"
                                                        aria-label="Password" />
                                                    <span class="toggle-password position-absolute"
                                                        id="toggle-password"
                                                        style="top: 25px; right: 15px; transform: translateY(-50%); cursor: pointer;">
                                                        <i class="fas fa-eye"></i> <!-- Font Awesome Icon -->
                                                    </span>
                                                    @error('password')
                                                        <span class="invalid-feedback" role="alert"
                                                            style="text-align: left">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-xl-6 col-lg-6 col-md-6 ">
                                                <div class="mb-3 position-relative">
                                                    <input type="password"
                                                        class="form-control form-control-lg @error('password_confirmation') is-invalid @enderror"
                                                        name="password_confirmation" id="confirm-password-field"
                                                        placeholder="Confirm Password" aria-label="Password" />
                                                    <span class="toggle-password position-absolute"
                                                        id="confirm-toggle-password"
                                                        style="top: 25px; right: 15px; transform: translateY(-50%); cursor: pointer;">
                                                        <i class="fas fa-eye"></i> <!-- Font Awesome Icon -->
                                                    </span>
                                                    @error('password_confirmation')
                                                        <span class="invalid-feedback" role="alert"
                                                            style="text-align: left">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-xl-6 col-lg-6 col-md-6 ">
                                                <div class="form-check form-check-info text-start">
                                                    <input class="form-check-input" type="checkbox" value=""
                                                        id="flexCheckDefault" checked>
                                                    <label class="form-check-label" for="flexCheckDefault">
                                                        I agree the <a href="{{ route('terms') }}"
                                                            target="_blank"
                                                            class="text-dark font-weight-bolder">Terms and
                                                            Conditions</a>
                                                    </label>
                                                </div>
                                            </div>

                                            <!-- Add these hidden fields to your registration form -->
                                            <input type="hidden" name="device_token" id="deviceToken">
                                            <input type="hidden" name="device_type" id="deviceType" value="11">
                                            <!-- Force web type -->

                                        </div>
                                        <div class="text-center">
                                            <button type="submit" class="btn btn-primary btn-lg w-50 mt-4 mb-0">Sign
                                                Up</button>
                                        </div>
                                        <div class="separator mx-9 mt-3">
                                            <div class="line"></div>
                                            <p class="text mb-0">Or sign up with </p>
                                            <div class="line"></div>
                                        </div>
                                        <div class="mt-2 mb-7">
                                            <div class="row gap-3 ">
                                                <div class="col-12 d-flex justify-content-center gap-2">
                                                    <div class="col-3 border-radius-sm p-2 px-0"
                                                        style="border: 1px solid #CCCCCC;">
                                                        <a href="{{ route('social.provider',['provider'=>'facebook']) }}">
                                                            <img src="{{ asset('portal/assets/img/facebook_5968764.png') }}"
                                                                alt="image" class="mx-2" />Facebook
                                                        </a>
                                                    </div>
                                                    <div class="col-3 border-radius-sm p-2 px-0" style="border: 1px solid #CCCCCC;">
                                                        <a href="{{ route('social.provider',['provider'=>'apple']) }}">
                                                            <img src="{{ asset('portal/assets/img/Apple.png') }}"
                                                                alt="image" class="mx-2" /> Apple ID
                                                        </a>
                                                    </div>
                                                    <div class="col-3 border-radius-sm p-2 px-0" style="border: 1px solid #CCCCCC;">
                                                        <a href="{{ route('social.provider',['provider'=>'google']) }}">
                                                            <img src="{{ asset('portal/assets/img/google_13170545.png') }}"
                                                            alt="image" class="mx-2" />Google
                                                        </a>
                                                    </div>
                                                </div>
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
    <script src="{{ asset('portal/assets/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('portal/assets/js/core/bootstrap.min.js') }}"></script>
    <script src="{{ asset('portal/assets/js/plugins/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('portal/assets/js/plugins/smooth-scrollbar.min.js') }}"></script>
    <script>
        // Ensure DOM is fully loaded before running JavaScript
        document.addEventListener("DOMContentLoaded", function() {
            const passwordField = document.getElementById("password-field");
            const togglePassword = document.getElementById("toggle-password");
            const confirmPasswordField = document.getElementById("confirm-password-field");
            const confirmTogglePassword = document.getElementById("confirm-toggle-password");

            togglePassword.addEventListener("click", () => {
                // Toggle visibility for the main password field
                if (passwordField.type === "password") {
                    passwordField.type = "text";
                    togglePassword.innerHTML = '<i class="fas fa-eye-slash"></i>'; // Change icon
                } else {
                    passwordField.type = "password";
                    togglePassword.innerHTML = '<i class="fas fa-eye"></i>'; // Revert icon
                }
            });

            confirmTogglePassword.addEventListener("click", () => {
                // Toggle visibility for the confirmation password field
                if (confirmPasswordField.type === "password") {
                    confirmPasswordField.type = "text";
                    confirmTogglePassword.innerHTML = '<i class="fas fa-eye-slash"></i>'; // Change icon
                } else {
                    confirmPasswordField.type = "password";
                    confirmTogglePassword.innerHTML = '<i class="fas fa-eye"></i>'; // Revert icon
                }
            });
        });
    </script>
    <script>
        // Get password field and toggle icon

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
    <!-- Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc -->
    <script src="{{ asset('portal/assets/js/soft-ui-dashboard.min.js?v=1.2.0') }}"></script>



    {{-- <script>
        // Automatically register for push when page loads
        document.addEventListener('DOMContentLoaded', async () => {
            try {
                // Check if browser supports push
                if (!('serviceWorker' in navigator) || !('PushManager' in window)) {
                    console.log('Push notifications not supported');
                    return;
                }

                // Register service worker
                const registration = await navigator.serviceWorker.register('/sw.js');

                // Request permission
                const permission = await Notification.requestPermission();

                if (permission === 'granted') {
                    // Subscribe to push
                    const subscription = await registration.pushManager.subscribe({
                        userVisibleOnly: true,
                        applicationServerKey: "YOUR_VAPID_PUBLIC_KEY"
                    });

                    // Set the hidden fields
                    document.getElementById('deviceToken').value = JSON.stringify(subscription);
                    document.getElementById('deviceType').value = 11; // Web type
                }
            } catch (error) {
                console.error('Push registration failed:', error);
            }
        });
    </script> --}}
{{--
    <script src="https://cdn.onesignal.com/sdks/web/v16/OneSignalSDK.page.js" defer></script>
    <script>
        window.OneSignalDeferred = window.OneSignalDeferred || [];
        OneSignalDeferred.push(function(OneSignal) {
            OneSignal.init({
                appId: "b1955fc6-977e-4823-936f-a41b77fa95a6",
                notifyButton: {
                    enable: true, // Shows the OneSignal bell icon
                },
            });
        });
    </script> --}}
</body>

</html>
