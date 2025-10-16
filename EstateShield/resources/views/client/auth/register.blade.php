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
    <link href="{{ asset('/backend/assets/css/nucleo-svg.css') }}" rel="stylesheet" />
    <!-- Font Awesome Icons -->
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
    <!-- CSS Files -->
    <link id="pagestyle" href="{{ asset('/backend/assets/css/material-dashboard.css?v=3.0.5') }}" rel="stylesheet" />
    <!-- Add after your existing CSS files -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/css/intlTelInput.css">
    <style>
        .card {
            box-shadow: 0 4px 25px 1px rgb(0 0 0 / 5%), 0 1px 2px 1px rgb(0 0 0 / 6%);
        }

        .state-error {
            color: red;
            font-size: 0.75rem;
            margin-top: -10px;
            margin-bottom: 10px;
            display: block;
        }



        .input-group-outline select:focus {
            border-bottom: 2px solid #2196f3;
        }

        .input-group-outline select option {
            color: #495057;
        }

        .iti {
            width: 100%;
        }

        .iti__selected-flag {
            display: none;
            padding: 0 14px;
            border-right: 1px solid #ddd;
            border-radius: 6px 0 0 6px;
        }

        /* Fix for placeholder overlap */
        .iti--allow-dropdown input.iti__tel-input,
        .iti--allow-dropdown input.iti__tel-input:focus,
        .iti--separate-dial-code input.iti__tel-input,
        .iti--separate-dial-code input.iti__tel-input:focus {
            padding-left: 70px !important;
        }
    </style>
</head>

<body class="">
    <nav class=" navbar-expand-lg  border-radius-lg top-0 z-index-3  position-absolute mt-4 py-2 start-0 end-0 mx-4">
        <div class="container-fluid ps-2 pe-0">
            <a class="navbar-brand font-weight-bolder ms-lg-0 ms-3 " href="{{ route('frontend.index') }}">
                <img src="{{ asset('/backend/assets/img/Fav icon.png') }}" style="width: 130px; height:95px">
            </a>
        </div>
    </nav>
    <main class="main-content  mt-0">
        <section>
            <div class="page-header min-vh-100">
                <div class="container">
                    <div class="row ">
                        <div
                            class="col-6 d-lg-flex d-none h-100 my-auto pe-0 position-absolute top-0 start-0 text-center justify-content-center flex-column">
                            <h4 class="my-2 justify-content-center flex-column" style="color: #10203c;">Hi, Welcome to
                                MyEstateShield</h4>
                            <div class=" m-3 border-radius-lg d-flex flex-column justify-content-center">
                                <a href="{{ route('frontend.index') }}"><img
                                        src="{{ asset('/backend/assets/img/Illustartion.png') }}"
                                        style="width: 430px;height:358px"></a>
                            </div>
                        </div>
                        <div
                            class="col-xl-4 col-lg-5 col-md-7 d-flex flex-column ms-auto me-auto mt-6 pt-6 ms-lg-auto me-lg-5">
                            <div class="card card-plain"
                                style="box-shadow: 0 4px 6px -1px rgb(0 0 0 / 10%), 0 2px 4px -1px rgb(0 0 0 / 6%);">
                                <div class="mb-0 text-center mt-2">
                                    <h4 class="font-weight-bolder " style="text-transform: none;">Sign Up as <strong
                                            class="text-info text-gradient">Client</strong></h4>
                                    <p class="mt-4 text-sm text-center">
                                        Already have an account?
                                        <a href="{{ route('login') }}"
                                            class="text-info text-gradient font-weight-bold">Sign In</a>
                                    </p>
                                </div>
                                <div class="card-body ">
                                    <form role="form" id="register-form" action="{{ route('register') }}"
                                        method="POST">
                                        @csrf
                                        <input type="hidden" value="Client" name="role_type">
                                        <input type="hidden" value="" name="added_by">
                                        @if (request()->has('id'))
                                            <input type="hidden" value="{{ request('id') ?? '' }}" name="package_id">
                                        @endif

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="input-group input-group-outline mb-3">
                                                    <label class="form-label">First Name</label>
                                                    <input type="text" class="form-control" name="first_name"
                                                        required />

                                                </div>
                                                @error('first_name')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <div class="input-group input-group-outline mb-3">
                                                    <label class="form-label">Last Name</label>
                                                    <input type="text" class="form-control" name="last_name"
                                                        required />
                                                </div>
                                                @error('first_name')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-md-12">
                                                <div class="input-group input-group-outline mb-3">
                                                    <input type="tel" class="form-control" name="contact"
                                                        id="phone" />
                                                    <input type="hidden" name="country_code" id="country_code" />
                                                    <input type="hidden" name="country_short_code"
                                                        id="country_short_code" />
                                                </div>
                                                <span id="phone-error" style="color: red;"></span>
                                                @error('contact')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-md-12">
                                                <div class="input-group input-group-outline mb-3">
                                                    <label class="form-label">Email</label>
                                                    <input type="email" class="form-control" name="email"
                                                        required />

                                                </div>
                                                @error('email')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <div class="input-group input-group-outline mb-3">
                                                    <label class="form-label">Street Address</label>
                                                    <input type="text" class="form-control" name="address"
                                                        required />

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

                                                    <select class="form-control" name="state" id="state"
                                                        required>
                                                        <option value="">Select State</option>
                                                        <option value="VI">U.S. Virgin Islands</option>
                                                        <option value="AL">Alabama</option>
                                                        <option value="AK">Alaska</option>
                                                        <option value="AZ">Arizona</option>
                                                        <option value="AR">Arkansas</option>
                                                        <option value="CA">California</option>
                                                        <option value="CO">Colorado</option>
                                                        <option value="CT">Connecticut</option>
                                                        <option value="DE">Delaware</option>
                                                        <option value="FL">Florida</option>
                                                        <option value="GA">Georgia</option>
                                                        <option value="HI">Hawaii</option>
                                                        <option value="ID">Idaho</option>
                                                        <option value="IL">Illinois</option>
                                                        <option value="IN">Indiana</option>
                                                        <option value="IA">Iowa</option>
                                                        <option value="KS">Kansas</option>
                                                        <option value="KY">Kentucky</option>
                                                        <option value="LA">Louisiana</option>
                                                        <option value="ME">Maine</option>
                                                        <option value="MD">Maryland</option>
                                                        <option value="MA">Massachusetts</option>
                                                        <option value="MI">Michigan</option>
                                                        <option value="MN">Minnesota</option>
                                                        <option value="MS">Mississippi</option>
                                                        <option value="MO">Missouri</option>
                                                        <option value="MT">Montana</option>
                                                        <option value="NE">Nebraska</option>
                                                        <option value="NV">Nevada</option>
                                                        <option value="NH">New Hampshire</option>
                                                        <option value="NJ">New Jersey</option>
                                                        <option value="NM">New Mexico</option>
                                                        <option value="NY">New York</option>
                                                        <option value="NC">North Carolina</option>
                                                        <option value="ND">North Dakota</option>
                                                        <option value="OH">Ohio</option>
                                                        <option value="OK">Oklahoma</option>
                                                        <option value="OR">Oregon</option>
                                                        <option value="PA">Pennsylvania</option>
                                                        <option value="RI">Rhode Island</option>
                                                        <option value="SC">South Carolina</option>
                                                        <option value="SD">South Dakota</option>
                                                        <option value="TN">Tennessee</option>
                                                        <option value="TX">Texas</option>
                                                        <option value="UT">Utah</option>
                                                        <option value="VT">Vermont</option>
                                                        <option value="VA">Virginia</option>
                                                        <option value="WA">Washington</option>
                                                        <option value="WV">West Virginia</option>
                                                        <option value="WI">Wisconsin</option>
                                                        <option value="WY">Wyoming</option>
                                                    </select>
                                                </div>
                                                <span id="state-error" class="state-error"></span>
                                                @error('state')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <div class="input-group input-group-outline mb-3">
                                                    <label class="form-label">Zip Code</label>
                                                    <input type="text" id="zip_code" class="form-control"
                                                        name="zip_code" required />

                                                </div>
                                                <span id="zip-error" style="color:red; font-size:14px;"></span>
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
                                            <div class="form-check ps-0">
                                                <input class="form-check-input" type="checkbox" required
                                                    id="terms-checkbox" />
                                                <label class="custom-control-label" for="terms-checkbox"><strong>I
                                                        agree
                                                        to the</strong>
                                                    <a href="{{ asset('/pdf/TermsOfService.pdf') }}" target="_blank"
                                                        class="text-info"> EstateShield VI terms</a>
                                                </label>
                                            </div>
                                            <div class="form-check ps-0">
                                                <input class="form-check-input" type="checkbox"
                                                    name="promotional_sms_status" value="yes" required
                                                    id="promo-checkbox" />
                                                <label class="custom-control-label " style="display: inline;"
                                                    for="promo-checkbox">By submitting this form and signing up for
                                                    texts, you consent to receive customer support, promotional and
                                                    informational calls, emails or text messages from <strong
                                                        class="text-info"> EstateShield VI, LLC </strong>
                                                    the number provided. Consent is not a condition of purchase. Msg &
                                                    data rates may apply. Msg frequency varies. Unsubscribe at any time
                                                    by replying STOP. Reply HELP for help.
                                                    <br>
                                                    <a href="{{ asset('/pdf/TermsOfService.pdf') }}" target="_blank"
                                                        class="text-info">Terms & Conditions</a>
                                                    <br>
                                                    <a href="https://www.dropbox.com/scl/fi/quq45g4ylvng3bh8mmewn/Privacy-Notice-9.27.2024.docx?rlkey=xp9ypr24vqod13fmoqy9fwt45&e=1&st=9rkb7aeo&dl=0"
                                                        target="_blank" class="text-info"> Privacy Notice</a>
                                                </label>
                                            </div>

                                        </div>
                                        <div class="text-center">
                                            <button type="submit" id="submit-btn"
                                                class="btn bg-gradient-dark w-100 my-4 mb-2 text-white"
                                                style="background-color: #212B36;">Create Account</button>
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
    <!-- Add before your existing jQuery script -->
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/intlTelInput.min.js"></script>
    <script>
        $(document).ready(function() {
            const phoneInputField = document.querySelector("#phone");
            const phoneInput = window.intlTelInput(phoneInputField, {
                utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/utils.js",
                initialCountry: "us",
                onlyCountries: ["us"], // Only US allowed
                separateDialCode: true,
                // autoPlaceholder: "off"
            });

            // State validation
            $('#state').on('change', function() {
                validateState();
            });

            function validateState() {
                const state = $('#state').val();
                if (!state) {
                    $('#state-error').text('Please select a state');
                    return false;
                } else {
                    $('#state-error').text('');
                    return true;
                }
            }

            $('#zip_code').on('change', function() {
                validateZip();
            });

            function validateZip() {
                const zip = $('#zip_code').val();
                const zipPattern = /^\d{5}(-\d{4})?$/; // 5-digit or ZIP+4

                if (!zipPattern.test(zip)) {
                    $('#zip-error').text('Please enter a valid ZIP code (e.g., 12345 or 12345-6789)');
                    return false;
                } else {
                    $('#zip-error').text('');
                    return true;
                }
            }

            phoneInputField.addEventListener('input', function() {
                const phoneNumber = phoneInput.getNumber();
                const countryData = phoneInput.getSelectedCountryData();

                if (phoneInput.isValidNumber()) {
                    $('#phone-error').text('');
                    $('#country_code').val(countryData.dialCode);
                    $('#country_short_code').val(countryData.iso2);
                } else {
                    $('#phone-error').text('Please enter a valid phone number');
                }
            });

            phoneInputField.addEventListener('countrychange', function() {
                const countryData = phoneInput.getSelectedCountryData();
                $('#country_code').val(countryData.dialCode);
                $('#country_short_code').val(countryData.iso2);
            });

            $('#reg-pass').on('input', function() {
                var password = $(this).val();
                if (password.length >= 8) {
                    $('#password-error').text('');
                } else {
                    $('#password-error').text('Your password have less than 8 characters');
                }
            });

            $('#register-form').on('submit', function(e) {
                // Validate state
                if (!validateState()) {
                    e.preventDefault();
                    return false;
                }

                // Validate zip
                if (!validateZip()) {
                    e.preventDefault();
                    return false;
                }

                if (!phoneInput.isValidNumber()) {
                    e.preventDefault();
                    $('#phone-error').text('Please enter a valid phone number');
                    return false;
                }

                // Set the full international number
                $('#phone').val(phoneInput.getNumber());
            });

            // Password and confirm password matching
            $('#reg-pass-confirm').on('input', function() {
                var password = $('#reg-pass').val();
                var confirmPassword = $(this).val();
                if (password !== confirmPassword) {
                    $('#confirm-password-error').text('Password and confirm password do not match');
                } else {
                    $('#confirm-password-error').text('');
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
