<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('portal/assets/img/apple-icon.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('portal/assets/img/Logo.png') }}">
    <title>Reset Password | {{config('app.name')}} </title>
    <!-- Fonts and icons -->
    <link href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,800" rel="stylesheet"/>
    <!-- Nucleo Icons -->
    <link href="https://demos.creative-tim.com/argon-dashboard-pro/assets/css/nucleo-icons.css" rel="stylesheet"/>
    <link href="https://demos.creative-tim.com/argon-dashboard-pro/assets/css/nucleo-svg.css" rel="stylesheet"/>
    <!-- Font Awesome Icons -->
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <!-- CSS Files -->
    <link id="pagestyle" href="{{ asset('portal/assets/css/soft-ui-dashboard.css?v=1.2.0') }}" rel="stylesheet"/>
    <script src="https://api.nepcha.com/js/nepcha-analytics.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet"/>

    <style>
        .was-validated .form-control:invalid, .form-control.is-invalid {
            background-image: none !important;
        }
    </style>
</head>

<body>
<div class="container-fluid position-sticky z-index-sticky top-0">
    <nav class="top-0 z-index-3 position-absolute mt-4 start-0 end-0 ">
        <a class="navbar-brand font-weight-bolder ms-4" href="{{ url('/') }}">
            <img src="{{ asset('portal/assets/img/Logo.png') }}" class="mt-4 mx-2" alt="logo" width="70px"/>
        </a>
    </nav>
</div>
<main class="main-content mt-0" style="background-color: #F6F8F8;">
    <section>
        <div class="page-header min-vh-100">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6 col-xl-6 d-lg-flex border-radius-lg d-none h-100 pe-0 position-absolute top-0 text-center start-0 justify-content-center flex-column">
                        <div class="position-relative h-100 px-7 d-flex flex-column justify-content-center">
                            <img src="{{ asset('portal/assets/img/Group 54113.png') }}" alt="pattern-lines" class="position-absolute start-0 pt-4"
                                 style="background-size: contain;width: -webkit-fill-available;">
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 d-lg-flex h-100 text-center end-0 d-flex justify-content-center flex-column position-absolute top-0 ">
                        <div class="position-relative my-3 h-100 border-radius-lg d-flex flex-column justify-content-center bg-white">
                            <div class="col-col-xl-6 col-lg-6 col-md-6 mx-auto">
                                <form method="post" action="{{ route('password.store') }}">
                                    @csrf
                                    <!-- Password Reset Token -->
                                    <input type="hidden" name="token" value="{{ $request->route('token') }}">
                                    <input type="hidden" name="email" value="{{ old('email', $request->email) }}">

                                    @if (session('status'))
                                        <div class="alert alert-secondary alert-dismissible fade show text-start" role="alert" style="background: #c5c5c8c2 !important;">
                                            <span class="alert-text"><strong>Success!</strong> {{ session('status') ?? 'Success' }}</span>
                                            <button type="button" class="btn-close py-0 pt-2 text-dark" data-bs-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    @endif
                                    @if (session('error'))
                                        <div class="alert alert-secondary alert-dismissible fade show text-start" role="alert" style="background: #c5c5c8c2 !important;">
                                            <span class="alert-text"><strong>Error!</strong> {{ session('error') ?? 'Error' }}</span>
                                            <button type="button" class="btn-close py-0 pt-2 text-dark" data-bs-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    @endif
                                    <div style="margin-top: 0;">
                                        <img src="{{ asset('portal/assets/img/request-send-successfully.svg') }}" class="mb-5" alt="image" width="180px"/>
                                        <h3 class="font-weight-bolder mb-3">Set New Password</h3>
                                        <div class="d-flex justify-content-center mt-3">
                                            <p class="mb-2 text-sm mx-auto">
                                                Your new password must be different to previously used.
                                            </p>
                                        </div>
                                        <div class="pt-2">
                                            <div class="col-md-12">
                                                <div class="mb-3 position-relative">
                                                    <input type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" name="password" id="password-field"
                                                           placeholder="Password" aria-label="Password"/>
                                                    <span class="toggle-password position-absolute" id="toggle-password" style="top: 25px; right: 15px; transform: translateY(-50%); cursor: pointer;">
                                                    <i class="fas fa-eye"></i> <!-- Font Awesome Icon -->
                                                </span>
                                                    @error('password')
                                                    <span class="invalid-feedback" role="alert" style="text-align: left">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <div class="mb-3 position-relative">
                                                    <input type="password" class="form-control form-control-lg @error('password_confirmation') is-invalid @enderror" name="password_confirmation"
                                                           id="confirm-password-field" placeholder="Confirm Password" aria-label="Password"/>
                                                    <span class="toggle-password position-absolute" id="confirm-toggle-password"
                                                          style="top: 25px; right: 15px; transform: translateY(-50%); cursor: pointer;">
                                                    <i class="fas fa-eye"></i> <!-- Font Awesome Icon -->
                                                </span>
                                                    @error('password_confirmation')
                                                    <span class="invalid-feedback" role="alert" style="text-align: left">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-center">
                                        <button type="submit" class="btn btn-primary btn-lg w-100 mt-4 mb-3">Update Password</button>
                                        @if($user->type == 'Super Admin')
                                            <a href="{{ route('admin.login') }}"><p class="text-center mb-4 text-danger"><i class="fa fa-arrow-left mx-1" aria-hidden="true"></i>Back to Login</p></a>
                                        @elseif($user->type == 'Agent')
                                            <a href="{{ route('agent.login') }}"><p class="text-center mb-4 text-danger"><i class="fa fa-arrow-left mx-1" aria-hidden="true"></i>Back to Login</p></a>
                                        @endif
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
    document.addEventListener("DOMContentLoaded", function () {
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
</body>

</html>