<!DOCTYPE html>
<html lang="en">

<head>

    <!-- Basic -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>MyEstateShield – USVI Wills & Trusts</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="keywords" content="WebSite Template" />
    <meta name="description" content="Porto - Multipurpose Website Template">
    <meta name="author" content="okler.net">

    <!-- Favicon -->
    <link rel="shortcut icon" href="./img/favicon.png" type="image/x-icon" />
    <link rel="apple-touch-icon" href="img/apple-touch-icon.png">

    <!-- Mobile Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">

    <!-- Web Fonts  -->
    <link id="googleFonts"
        href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800%7CShadows+Into+Light&display=swap"
        rel="stylesheet" type="text/css">

    <!-- Vendor CSS -->
    <link rel="stylesheet" href="{{ asset('plans_assets/vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plans_assets/vendor/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plans_assets/vendor/animate/animate.compat.css') }}">
    <link rel="stylesheet" href="{{ asset('plans_assets/vendor/simple-line-icons/css/simple-line-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plans_assets/vendor/owl.carousel/assets/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plans_assets/vendor/owl.carousel/assets/owl.theme.default.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plans_assets/vendor/magnific-popup/magnific-popup.min.css') }}">

    <!-- Theme CSS -->
    <link rel="stylesheet" href="{{ asset('plans_assets/css/theme.css') }}">
    <link rel="stylesheet" href="{{ asset('plans_assets/css/theme-elements.css') }}">
    <link rel="stylesheet" href="{{ asset('plans_assets/css/theme-blog.css') }}">
    <link rel="stylesheet" href="{{ asset('plans_assets/css/theme-shop.css') }}">

    <!-- Demo CSS -->
    <link rel="stylesheet" href="{{ asset('plans_assets/css/demos/demo-seo.css') }}">

    <!-- Skin CSS -->
    <link id="skinCSS" rel="stylesheet" href="{{ asset('plans_assets/css/skins/skin-seo.css') }}">

    <!-- Theme Custom CSS -->
    <link rel="stylesheet" href="{{ asset('plans_assets/css/custom.css') }}">

    <!-- Head Libs -->
    <script src="{{ asset('plans_assets/vendor/modernizr/modernizr.min.js') }}"></script>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />

    <style>
        /* Add any styles for highlighting here */
        .highlight {
            border: 2px solid #e7a5e2;
            /* Change this to the desired highlight style */
        }

        .highlight_plan {
            background-color: #f0daee;
            display: block;
        }

        .hide-plan {
            /* Orange border with width 2px for plans */
            display: none;
        }

        /* Add the styles for highlighting cards here */
        .highlight-card {
            /* border: 12px solid #e7a5e2; */
            background: linear-gradient(to bottom left, #defff4fa, #05DA93);
            /* Beautiful purple border with width 12px for cards */
        }

        .highlight-card:hover {
            /* Border */
            border: 5px solid #05DA93;

            /* Gradient Background */
            /* border-image: linear-gradient(to bottom left, #defff4, #05DA93) !important; */
        }

        /* Add the styles for highlighting plans here */
        .highlight-plan {
            /* Orange border with width 2px for plans */
            background-color: #defff4fa;
        }

        .featured-boxes-modern-style-2-hover-only .featured-box:before {
            top: 5px;
            right: 5px;
            bottom: 5px;
            left: 5px;
        }

        .price-class {
            /* display: flex; */
            justify-content: center;
            align-items: flex-start;
            font-size: 1.2rem;
            font-weight: 600;
            line-height: .7;
            color: #212529;
        }

        .price-unit {
            font-size: 57%;
            line-height: .7;
        }

        .price-label {
            text-transform: uppercase;
            color: #777;
            font-size: 11.2px;
            font-size: 0.7rem;
            line-height: 1;
            margin-bottom: 0;
        }

        /* Affirm Payment Styles */
        .payment-option {
            margin: 20px 0;
        }

        .affirm-container {
            border: 2px solid #0077ff;
            border-radius: 12px;
            padding: 15px;
            background: linear-gradient(135deg, #f8fbff 0%, #e3f2fd 100%);
            box-shadow: 0 4px 12px rgba(0, 119, 255, 0.1);
            transition: all 0.3s ease;
        }

        .affirm-container:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 119, 255, 0.15);
        }

        .affirm-fallback {
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
            border: 1px solid #ffc107;
            border-radius: 8px;
            padding: 15px;
            margin-top: 10px;
        }

        .affirm-fallback .text-danger {
            color: #856404 !important;
        }

        .affirm-logo {
            height: 32px;
            margin-right: 12px;
        }

        .affirm-payment-btn {
            background: linear-gradient(135deg, #0077ff 0%, #0056cc 100%);
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            color: white;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            margin-top: 15px;
        }

        .affirm-payment-btn:hover {
            background: linear-gradient(135deg, #0056cc 0%, #003d99 100%);
            transform: translateY(-1px);
        }

        .affirm-payment-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .affirm-promo-msg {
            font-size: 14px;
            color: #0077ff;
            margin-top: 8px;
            font-weight: 500;
        }

        .payment-methods-container {
            margin-top: 20px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
        }

        /* PayPal Payment Styles */
        .paypal-container {
            border: 2px solid #0070ba;
            border-radius: 12px;
            padding: 15px;
            background: linear-gradient(135deg, #f8fbff 0%, #e3f2fd 100%);
            box-shadow: 0 4px 12px rgba(0, 112, 186, 0.1);
            transition: all 0.3s ease;
        }

        .paypal-container:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 112, 186, 0.15);
        }

        .paypal-logo {
            height: 32px;
            margin-right: 12px;
        }

        .paypal-payment-btn {
            background: linear-gradient(135deg, #0070ba 0%, #005ea6 100%);
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            color: white;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            margin-top: 15px;
        }

        .paypal-payment-btn:hover {
            background: linear-gradient(135deg, #005ea6 0%, #004c8a 100%);
            transform: translateY(-1px);
        }

        .paypal-payment-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .payment-option-card {
            transition: all 0.3s ease;
        }

        .payment-option-card:hover {
            transform: translateY(-2px);
        }

        /* Radio Button Payment Selection Styles */
        .payment-selection-container {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            border: 1px solid #e9ecef;
        }

        .payment-radio-group {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .payment-option-radio {
            background: white;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 15px;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .payment-option-radio:hover {
            border-color: #0070ba;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 112, 186, 0.1);
        }

        .payment-option-radio input[type="radio"]:checked+label {
            color: #0070ba;
        }

        .payment-option-radio input[type="radio"]:checked {
            background-color: #0070ba;
            border-color: #0070ba;
        }

        .payment-option-radio input[type="radio"] {
            margin-right: 10px;
            transform: scale(1.2);
        }

        .payment-option-display {
            margin-top: 15px;
        }

        /* Pay in Full & Save Big Section Styles */
        .pay-full-save-section {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border: 2px solid #28a745;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(40, 167, 69, 0.1);
        }

        .pricing-comparison {
            text-align: center;
        }

        .full-value {
            font-size: 1.1em;
        }

        .your-price {
            font-size: 1.2em;
        }

        .savings {
            font-size: 1.1em;
        }

        .savings-message {
            background: rgba(40, 167, 69, 0.1);
            border-radius: 8px;
            padding: 10px;
            margin-top: 10px;
        }

        .payment-divider {
            text-align: center;
            margin: 20px 0;
            position: relative;
        }

        .payment-divider:before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: #ddd;
        }

        .payment-divider span {
            background: white;
            padding: 0 15px;
            color: #666;
            font-size: 14px;
        }

        .success-message {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            border: 1px solid #155724;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            display: none;
        }

        .error-message {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            border: 1px solid #721c24;
            color: #721c24;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            display: none;
        }

        .loading-spinner {
            display: none;
            text-align: center;
            padding: 20px;
        }

        .loading-spinner .spinner-border {
            color: #0077ff;
        }

        /* Modal improvements */
        .modal-content {
            border-radius: 15px;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            border-bottom: 1px solid #eee;
            padding: 25px 30px 20px;
        }

        .modal-body {
            padding: 30px;
        }

        .coupon-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #01DE98 0%, #00c589 100%);
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #00c589 0%, #00a876 100%);
            transform: translateY(-1px);
        }
    </style>

</head>
@php
$user = App\Models\User::where('id', base64_decode(last(request()->segments())))->first();
@endphp

<body data-plugin-scroll-spy data-plugin-options="{'target': '#header'}">

    <div class="body">

        <div role="main" class="main">
            <div class="row jutify-content-center text-center" style="padding-top: 10px;">

                <!-- <h2 class="font-weight-bold line-height-2 text-7 mb-1">All of your estate planning needs in one place.</h2> -->
            </div>
            <div class="container py-4 my-5" style="padding-top: 400px;">
                <div class="container">
                    <h2 class="line-height-2 text-9 ">Tell us about yourself and we'll match you with the appropriate
                        estate
                        plan. Select All items that may apply to you.</h2>
                    <!-- <p class="line-height-2 mb-5">Tell us about yourself and we’ll match you with a plan.</p> -->
                    <div class="d-flex gap-3 cards-plan">
                        <div class="w-100 py-4">
                            <input type="checkbox" hidden id="cardcheckbox" />
                            <div onclick="cardselect(this)" data-text="box-1"
                                class="featured-boxes featured-boxes-modern-style-2 featured-boxes-modern-style-2-hover-only featured-boxes-modern-style-primary m-0 mb-4  ">
                                <div class="featured-box featured-box-no-borders shadow-lg">
                                    <span class="box-content px-1 py-4 text-center d-block "
                                        style="padding-inline: 600px;">
                                        <!-- <span class="elements-list-shadow-icon text-default">
                                        <span class="material-symbols-outlined">
                                            group
                                            </span>
                                        </span> -->
                                        <span class="material-symbols-outlined" style="color: #ff9900; font-size: 50px">
                                            group
                                        </span>
                                        <span class=" text-3 d-block text-dark pt-2 pb-4">I have children under
                                            18</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="w-100 py-4">
                            <input type="checkbox" hidden id="cardcheckbox" />
                            <div onclick="cardselect(this)" data-text="box-2"
                                class="featured-boxes featured-boxes-modern-style-2 featured-boxes-modern-style-2-hover-only featured-boxes-modern-style-primary m-0 mb-4 ">
                                <div class="featured-box featured-box-no-borders shadow-lg">
                                    <span class="box-content px-1 py-4 text-center d-block "
                                        style="padding-inline: 600px;">
                                        <!-- <span class="elements-list-shadow-icon text-default">
                                        <span class="material-symbols-outlined">
                                            group
                                            </span>
                                        </span> -->
                                        <span class="material-symbols-outlined" style="color: #ff9900; font-size: 50px">
                                            home
                                        </span>
                                        <span class="text-3 d-block text-dark pt-2">I own my home or other real
                                            state</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class=" w-100 py-4">
                            <input type="checkbox" hidden id="cardcheckbox" />
                            <div onclick="cardselect(this)" data-text="box-3"
                                class="featured-boxes featured-boxes-modern-style-2 featured-boxes-modern-style-2-hover-only featured-boxes-modern-style-primary m-0 mb-4 ">
                                <div class="featured-box featured-box-no-borders shadow-lg">
                                    <span class="box-content px-1 py-4 text-center d-block "
                                        style="padding-inline: 600px;">
                                        <!-- <span class="elements-list-shadow-icon text-default">
                                        <span class="material-symbols-outlined">
                                            group
                                            </span>
                                        </span> -->
                                        <span class="material-symbols-outlined"
                                            style="color: #ff9900; font-size: 50px">
                                            stethoscope
                                        </span>
                                        <span class="text-3 d-block text-dark pt-2">I want to specify my health care
                                            wishes</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class=" w-100 py-4">
                            <input type="checkbox" hidden id="cardcheckbox" />
                            <div onclick="cardselect(this)" data-text="box-4"
                                class="featured-boxes featured-boxes-modern-style-2 featured-boxes-modern-style-2-hover-only featured-boxes-modern-style-primary m-0 mb-4 ">
                                <div class="featured-box featured-box-no-borders shadow-lg">
                                    <span class="box-content px-1 py-4 text-center d-block "
                                        style="padding-inline: 600px;">
                                        <!-- <span class="elements-list-shadow-icon text-default">
                                        <span class="material-symbols-outlined">
                                            group
                                            </span>
                                        </span> -->
                                        <span class="material-symbols-outlined"
                                            style="color: #ff9900; font-size: 50px">
                                            monetization_on
                                        </span>
                                        <span class=" text-3 d-block text-dark pt-2">I have more than $100k in
                                            assets</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class=" w-100 py-4">
                            <input type="checkbox" hidden id="cardcheckbox" />
                            <div onclick="cardselect(this)" data-text="box-5"
                                class="featured-boxes featured-boxes-modern-style-2 featured-boxes-modern-style-2-hover-only featured-boxes-modern-style-primary m-0 mb-4 ">
                                <div class="featured-box featured-box-no-borders shadow-lg">
                                    <span class="box-content px-1 py-4 text-center d-block "
                                        style="padding-inline: 600px;">
                                        <!-- <span class="elements-list-shadow-icon text-default">
                                        <span class="material-symbols-outlined">
                                            group
                                            </span>
                                        </span> -->
                                        <span class="material-symbols-outlined"
                                            style="color: #ff9900; font-size: 50px">
                                            diamond
                                        </span>
                                        <span class=" text-3 d-block text-dark pt-2">I'm married</span>
                                        <div class="pt-2 mt-3"></div>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex gap-3 cards-plan">
                        <div class="w-100 py-4 ">
                            <input type="checkbox" hidden id="cardcheckbox" />
                            <div onclick="cardselect(this)" data-text="box-6"
                                class="featured-boxes featured-boxes-modern-style-2 featured-boxes-modern-style-2-hover-only featured-boxes-modern-style-primary m-0 mb-4  ">
                                <div class="featured-box featured-box-no-borders shadow-lg">
                                    <span class="box-content px-1 py-4 text-center d-block">
                                        <span class="material-symbols-outlined"
                                            style="color: #ff9900; font-size: 50px">
                                            corporate_fare
                                        </span>
                                        <span class=" text-3 d-block text-dark pt-2">I own a Business</span>
                                        <div class="pt-2 mt-3"></div>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="w-100 py-4 ">
                            <input type="checkbox" hidden id="cardcheckbox" />
                            <div onclick="cardselect(this)" data-text="box-7"
                                class="featured-boxes featured-boxes-modern-style-2 featured-boxes-modern-style-2-hover-only featured-boxes-modern-style-primary m-0 mb-4 ">
                                <div class="featured-box featured-box-no-borders shadow-lg">
                                    <span class="box-content px-1 py-4 text-center d-block">
                                        <span class="material-symbols-outlined"
                                            style="color: #ff9900; font-size: 50px">
                                            redeem
                                        </span>
                                        <span class=" text-3 d-block text-dark pt-2">I want to leave gifts to people or
                                            charity</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class=" w-100 py-4 ">
                            <input type="checkbox" hidden id="cardcheckbox" />
                            <div onclick="cardselect(this)" data-text="box-8"
                                class="featured-boxes featured-boxes-modern-style-2 featured-boxes-modern-style-2-hover-only featured-boxes-modern-style-primary m-0 mb-4 ">
                                <div class="featured-box featured-box-no-borders shadow-lg">
                                    <span class="box-content px-1 pt-4 mb-0 pb-2  text-center d-block">
                                        <span class="material-symbols-outlined"
                                            style="color: #ff9900; font-size: 50px">
                                            not_accessible_forward
                                        </span>

                                        <span class=" text-3 d-block text-dark ">I want to provide for a special-needs
                                            child or adult.</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="w-100 py-4 ">
                            <input type="checkbox" hidden id="cardcheckbox" />
                            <div onclick="cardselect(this)" data-text="box-9"
                                class="featured-boxes featured-boxes-modern-style-2 featured-boxes-modern-style-2-hover-only featured-boxes-modern-style-primary m-0 mb-4 ">
                                <div class="featured-box featured-box-no-borders shadow-lg">
                                    <span class="box-content px-1 py-4 text-center d-block">
                                        <span class="material-symbols-outlined"
                                            style="color: #ff9900; font-size: 50px">
                                            shield_lock
                                        </span>

                                        <span class=" text-3 d-block text-dark pt-2">I want to keep my affairs
                                            private</span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class=" w-100 py-4 ">
                            <input type="checkbox" hidden id="cardcheckbox" />
                            <div onclick="cardselect(this)" data-text="box-10"
                                class="featured-boxes featured-boxes-modern-style-2 featured-boxes-modern-style-2-hover-only featured-boxes-modern-style-primary m-0 mb-4 ">
                                <div class="featured-box featured-box-no-borders shadow-lg">
                                    <span class="box-content px-1 py-4 text-center d-block">
                                        <!-- <span class="elements-list-shadow-icon text-default">
                                        <span class="material-symbols-outlined">
                                            group
                                            </span>
                                        </span> -->
                                        <span class="material-symbols-outlined"
                                            style="color: #ff9900; font-size: 50px">
                                            gavel
                                        </span>

                                        <span class=" text-3 d-block text-dark pt-2">I want to avoid probate.</span>
                                        <div class="pt-2 mt-3"></div>
                                    </span>
                                </div>
                            </div>
                        </div>

                    </div>


                    <div class="d-flex gap-3 cards-plan">
                        <div class=" w-100 py-4 ">
                            <input type="checkbox" hidden id="cardcheckbox" />
                            <div onclick="cardselect(this)" data-text="box-11"
                                class="featured-boxes featured-boxes-modern-style-2 featured-boxes-modern-style-2-hover-only featured-boxes-modern-style-primary m-0 mb-4 ">
                                <div class="featured-box featured-box-no-borders shadow-lg">
                                    <span class="box-content px-1 py-4 text-center d-block">
                                        <!-- <span class="elements-list-shadow-icon text-default">
                                        <span class="material-symbols-outlined">
                                            group
                                            </span>
                                        </span> -->
                                        <span class="material-symbols-outlined"
                                            style="color: #ff9900; font-size: 50px">
                                            savings
                                        </span>

                                        <span class=" text-3 d-block text-dark pt-2">I want to give assets to a minor
                                            child.</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class=" w-100 py-4 ">
                            <input type="checkbox" hidden id="cardcheckbox" />
                            <div onclick="cardselect(this)" data-text="box-12"
                                class="featured-boxes featured-boxes-modern-style-2 featured-boxes-modern-style-2-hover-only featured-boxes-modern-style-primary m-0 mb-4 ">
                                <div class="featured-box featured-box-no-borders shadow-lg">
                                    <span class="box-content px-1 py-4 text-center d-block">
                                        <!-- <span class="elements-list-shadow-icon text-default">
                                        <span class="material-symbols-outlined">
                                            group
                                            </span>
                                        </span> -->
                                        <span class="material-symbols-outlined"
                                            style="color: #ff9900; font-size: 50px">
                                            support_agent
                                        </span>
                                        <span class=" text-3 d-block text-dark pt-2">I want expert legal and financial
                                            advice while I create my plan</span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class=" w-100 py-4 ">
                            <input type="checkbox" hidden id="cardcheckbox" />
                            <div onclick="cardselect(this)" data-text="box-13"
                                class="featured-boxes featured-boxes-modern-style-2 featured-boxes-modern-style-2-hover-only featured-boxes-modern-style-primary m-0 mb-4 ">
                                <div class="featured-box featured-box-no-borders shadow-lg">
                                    <span class="box-content px-1 py-4 text-center d-block">
                                        <!-- <span class="elements-list-shadow-icon text-default">
                                        <span class="material-symbols-outlined">
                                            group
                                            </span>
                                        </span> -->
                                        <span class="material-symbols-outlined"
                                            style="color: #ff9900; font-size: 50px">
                                            monitoring
                                        </span>

                                        <span class=" text-3 d-block text-dark pt-2">I want to give out an inheritance
                                            over
                                            time</span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class=" w-100 py-4 ">
                            <input type="checkbox" hidden id="cardcheckbox" />
                            <div onclick="cardselect(this)" data-text="box-14"
                                class="featured-boxes featured-boxes-modern-style-2 featured-boxes-modern-style-2-hover-only featured-boxes-modern-style-primary m-0 mb-4 ">
                                <div class="featured-box featured-box-no-borders shadow-lg">
                                    <span class="box-content px-1 py-4 text-center d-block">
                                        <span class="material-symbols-outlined"
                                            style="color: #ff9900; font-size: 50px">
                                            front_hand
                                        </span>
                                        <span class=" text-3 d-block text-dark pt-2">I want to exclude people from
                                            receiving my assets</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- <h3 class="font-weight-semibold text-transform-none text-5 mb-4 pb-2">Not sure which plan is right for you?
					<a href="{{route('frontend.take.quiz')}}"> Take the quiz</a></h3> --}}



                <div class="row mb-4 pricing-table justify-content-center">
                    <div class="row mb-3 justify-content-center hiddentext d-none">
                        <h2 class="text-center text-7">Based on the information you've shared, we've matched
                            you with a plan that is most appropriate for your needs. Share your email to access your
                            recommended plan.</h2>
                        <div class="col-md-5">
                            <div class="card bg-color-light box-shadow-6 anim-hover-translate-top-10px transition-3ms">
                                <div class="card-header">
                                    <h4>Enter your email below
                                        to see result</h4>
                                </div>
                                <form action="" id="promotionalEmail">
                                    <div class="card-body">
                                        <input type="hidden" name="user_id" value="{{ Auth::id() }}">
                                        <div class="col-md-12">
                                            <h5 class="form-label">Email</h5>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="email" class="form-control" required name="email" />
                                            </div>
                                        </div>
                                        <div class="row mb-2 ">
                                            <div class="d-flex mt-3">
                                                <div class="form-check mb-3">
                                                    <input class="form-check-input" type="checkbox" name="is_allowed"
                                                        id="customRadio1" checked>
                                                    <label class="custom-control-label" for="customRadio1">I agree to
                                                        receiving
                                                        promotional and educational content from EstateShield VI
                                                        periodically in the future.</label>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="text-center justify-content-end pb-2 pe-2">
                                        <button type="submit" class="btn btn-primary btn-block">Show recommended Plan
                                        </button>

                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="row justify-content-center mt-3">
                        <div class="col-md-5">
                            <div
                                class="card border-radius-0 bg-color-light box-shadow-6 anim-hover-translate-top-10px transition-3ms">
                                <div class="card-body py-5  {{ request()->has('id') && request('id') == '1' ? 'highlight_plan' : 'd-none hide-plan' }}"
                                    id="will_plan">
                                    <span id="will_plan_recommend" style="color: black;"></span>
                                    <div class="pricing-block">
                                        <div class="text-center">
                                            <h4 class="font-weight-bold">{{ basicPlan()->name ?? 'Basic' }}</h4>

                                            <!-- Payment Options Selection -->
                                            <div class="payment-selection-container mb-4">
                                                <h6 class="text-center mb-3">Choose Payment Option</h6>

                                                <!-- Radio Button Selection -->
                                                <div class="payment-radio-group mb-3">
                                                    <div class="form-check payment-option-radio">
                                                        <input class="form-check-input" type="radio"
                                                            name="payment_type_1" id="installment_1"
                                                            value="installment" checked
                                                            onchange="togglePaymentOptions(1)">
                                                        <label class="form-check-label" for="installment_1">
                                                            <div class="d-flex align-items-center">
                                                                <img src="https://cdn-assets.affirm.com/images/blue_logo-transparent_bg.png"
                                                                    alt="Affirm" class="affirm-logo me-2">
                                                                <div>
                                                                    <strong>Installment Payment</strong>
                                                                    <br><small class="text-muted">Pay over time with
                                                                        Affirm</small>
                                                                </div>
                                                            </div>
                                                        </label>
                                                    </div>

                                                    <div class="form-check payment-option-radio">
                                                        <input class="form-check-input" type="radio"
                                                            name="payment_type_1" id="full_1" value="full"
                                                            onchange="togglePaymentOptions(1)">
                                                        <label class="form-check-label" for="full_1">
                                                            <div class="d-flex align-items-center">
                                                                <img src="https://www.paypalobjects.com/webstatic/mktg/logo/pp_cc_mark_37x23.jpg"
                                                                    alt="PayPal" class="paypal-logo me-2">
                                                                <div>
                                                                    <strong>Full Payment</strong>
                                                                    <br><small class="text-muted">Pay the full amount
                                                                        now - ${{ basicPlan()->amount }}</small>
                                                                </div>
                                                            </div>
                                                        </label>
                                                    </div>
                                                </div>

                                                <!-- Affirm Payment Option (shown when installment is selected) -->
                                                <div id="affirm-option-1" class="payment-option-display">
                                                    <div class="affirm-container">
                                                        <button type="button" class="affirm-payment-btn mb-2"
                                                            data-amount="{{ basicPlan()->amount * 100 }}"
                                                            data-plan-name="Basic Will Plan" data-plan-id="1"
                                                            data-payment-type="installment"
                                                            onclick="initiateAffirmPayment(this)">
                                                            <i class="fas fa-credit-card me-2"></i>
                                                            Pay with Affirm
                                                        </button>

                                                        <!-- Official Affirm "As Low As" Component -->
                                                        <div class="affirm-as-low-as"
                                                            data-affirm-as-low-as="{{ basicPlan()->amount * 100 }}"
                                                            data-amount="{{ basicPlan()->amount * 100 }}"
                                                            data-affirm-modal="true" data-affirm-color="blue">
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- PayPal Payment Option (shown when full payment is selected) -->
                                                <div id="paypal-option-1" class="payment-option-display"
                                                    style="display: none;">
                                                    <div class="paypal-container">
                                                        <button type="button" class="paypal-payment-btn mb-2"
                                                            data-amount="{{ basicPlan()->amount }}"
                                                            data-plan-name="Basic Will Plan" data-plan-id="1"
                                                            data-payment-type="full" onclick="initiateFullPayment(1)">
                                                            <i class="fab fa-paypal me-2"></i>
                                                            Pay Full Amount - ${{ basicPlan()->amount }}
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Pay in Full & Save Big Section -->
                                            <div class="pay-full-save-section mb-4">
                                                <h5 class="text-center mb-3"
                                                    style="color: #28a745; font-weight: bold;">
                                                    Pay in Full & Save Big
                                                </h5>

                                                <div class="pricing-comparison">
                                                    <div class="full-value mb-2">
                                                        <span class="text-muted">Full Value: </span>
                                                        <span class="text-decoration-line-through"
                                                            style="color: #6c757d;">
                                                            ${{ number_format(basicPlan()->amount * 1.25, 0) }}
                                                        </span>
                                                    </div>

                                                    <div class="your-price mb-2">
                                                        <span class="text-muted">Your Price Today: </span>
                                                        <span class="current-price"
                                                            style="color: #28a745; font-size: 1.5em; font-weight: bold;">
                                                            ${{ basicPlan()->amount }}
                                                        </span>
                                                    </div>

                                                    <div class="savings mb-3">
                                                        <span class="text-muted">You Save: </span>
                                                        <span class="savings-amount"
                                                            style="color: #28a745; font-weight: bold;">
                                                            ${{ number_format(basicPlan()->amount * 1.25 - basicPlan()->amount, 0) }}
                                                            — 20% OFF! 🎉
                                                        </span>
                                                    </div>
                                                </div>

                                                <div class="savings-message text-center">
                                                    <p class="mb-0" style="color: #6c757d; font-size: 0.9em;">
                                                        ✨ Lock in exclusive savings by paying in full — secure your
                                                        estate AND financial planning in one solution at the best value
                                                        today.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- <p class="mt-2 mb-2">Flexible Payment Options</p>
                                        <ul>
                                            <li style="opacity: 0.8;"><strong>Pay in up to 12 months, no money
                                                    down</strong></li>
                                            <li style="opacity: 0.8;"><strong>Pay in full
                                                    ${{ basicPlan()->amount }}</strong></li>

                                        </ul>
                                        <p class="my-2">Establish a thorough blueprint for distributing your assets,
                                            stipulating your instructions for medical care during times of need, and
                                            nominating guardians to care for your children.</p>
                                        <p class="mt-2"><strong>Important:</strong> Even with a will, your property
                                            must go into probate court to be settled. Probate is an expensive, long, and
                                            public legal proceeding to resolve a deceased person's estate. In addition,
                                            your will can be challenged in probate court by third parties.</p> -->

                                        <ul class="mx-0 px-4">
                                            {{-- <li>Unlimited plan changes</li>
										 <li>First year of membership included ($35/year thereafter)</li> --}}
                                        </ul>
                                        <div class="text-center mt-4 pt-2">
                                            <a href="#" class="btn btn-dark btn-modern"
                                                id="showButtonone">Learn More</a>

                                            {{-- <a href="{{url('/client/payment/'.base64_encode($user->id).'/'.base64_encode('600').'/'.base64_encode('Wills').'/'.base64_encode('1'))}}"
                                            class="btn btn-icon bg-gradient-dark d-lg-block mt-5 mb-0" style="text-transform:none;">
                                            Get Started
                                            <i class="fas fa-arrow-right ms-1"></i>
                                            </a> --}}
                                            {{-- <button class="btn btn-default btn-modern text-white" style="background-color: #01DE98" onclick="initPayPalButton({{basicPlan()->amount}},'{{basicPlan()->name}}');">Start My Plan</button> --}}
                                            {{-- <a href="{{url('/client/payment/'.base64_encode($user->id).'/'.base64_encode('600').'/'.base64_encode('Will').'/'.base64_encode('1'))}}" class="btn btn-default btn-modern text-white" style="background-color: #01DE98" >Purchase --}}
                                            </a>
                                        </div>
                                        <div id="myDivone" style="display: none;">
                                            <br />
                                            <p><strong>🟢 Foundation Plan </strong></p>
                                            <p>Essential legal protections + a personal financial plan to start building
                                                wisely.</p>

                                            <p><strong>Includes:</strong></p>
                                            <ul>
                                                <li>Will</li>
                                                <li>Power of Attorney</li>
                                                <li>Advance Directives</li>
                                                <li>Personal Financial Plan</li>
                                            </ul>

                                            <p><strong>Best For:</strong></p>
                                            <ul>
                                                <li>People at the start of their wealth journey</li>
                                                <li>Those with no minor children</li>
                                                <li>No business or real estate ownership</li>
                                                <li>Assets under $100k</li>
                                            </ul>


                                            <!-- <ul class="list list-icons list-primary mt-4">
                                                <li style="opacity: 0.8;"><i class="fas fa-check"
                                                        style="color: #05DA93 !important"></i>Nominate who should take
                                                    care
                                                    of your child(ren) and/or pet(s)</li>
                                                <li style="opacity: 0.8;"><i class="fas fa-check"
                                                        style="color: #05DA93 !important"></i>Decide who will handle
                                                    your
                                                    affairs including final arrangements</li>
                                                <li style="opacity: 0.8;"><i class="fas fa-check"
                                                        style="color: #05DA93 !important"></i> Leave specific gifts
                                                    (money,
                                                    personal affects, real estate, etc.)</li>
                                                <li style="opacity: 0.8;"><i class="fas fa-check"
                                                        style="color: #05DA93 !important"></i>Determine who gets what
                                                </li>
                                                <li style="opacity: 0.8;"><i class="fas fa-check"
                                                        style="color: #05DA93 !important"></i>Note any special requests
                                                </li>
                                                <li style="opacity: 0.8;"><i class="fas fa-check"
                                                        style="color: #05DA93 !important"></i> Decide what should
                                                    happen if
                                                    you are incapacitated in a medical emergency</li>
                                                <li style="opacity: 0.8; "><i class="fas fa-check"
                                                        style="color: #05DA93 !important"></i> Name health care agents
                                                    and
                                                    instruct them how to handle difficult medical decisions</li>
                                                <li style="opacity: 0.8;"><i class="fas fa-check"
                                                        style="color: #05DA93 !important"></i> Consultations with legal
                                                    and
                                                    financial experts</li>
                                            </ul>
                                            <h6 class="font-weight-bold text-start">
                                                <h4 class="font-weight-bold">
                                                    Documents and support include:
                                            </h6>
                                            <ul>
                                                <li style="opacity: 0.8;">Last Will & Testament</li>
                                                <li style="opacity: 0.8;">Power Of Attorney For Medical Decisions</li>
                                                <li style="opacity: 0.8;">Advanced Medical Directives</li>
                                                {{-- <li style="opacity: 0.8;"> Beneficiary Assignment Letters</li>
                                   <li style="opacity: 0.8;">Lifetime access to MyEstateShield Online portal to access your estate documents at anytime especially in case of disaster recovery</li>
                                   <li style="opacity: 0.8;">Unlimited will amendments </li> --}}
                                                <li style="opacity: 0.8;">Power Of Attorney For Financial Decisions
                                                </li>
                                                <li style="opacity: 0.8;"> Safeguard your legacy with EverGuard™ - our
                                                    exclusive continuous protection program.
                                                    This optional add-on, at just $250 per year, shields your
                                                    hard-earned assets for generations.</li>

                                            </ul> -->
                                        </div>
                                        <div class="learn-more-section2"></div>


                                    </div>


                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Begin Plan 1 modal --}}
                    <div class="modal mt-5" id="planOneModal" tabindex="-1" role="dialog"
                        data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="formModalLabel"
                        aria-hidden="true">
                        <input type="hidden" id="price_paypal_one" value="{{ basicPlan()->amount }}">
                        <input type="hidden" id="packege_paypal" value="">
                        <input type="hidden" id="user_id_ajax" value="{{ $user->id ?? '' }}">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content p-2" style="border-radius: 10px !important">
                                <div class="modal-header">
                                    <button type="button" class="btn-close" aria-label="Close"
                                        onclick="refresh();"></button>
                                </div>
                                <div class="modal-body">
                                    <h4 class="modal-title text-center" style="padding-inline: 66px;"
                                        id="formModalLabelOne">{{ basicPlan()->name }}</h4>
                                    <p class="text-center">Select Payment Options</p>
                                    <div class="row mb-2">
                                        <div class="input-group input-group-outline">

                                            <input type="text" class="form-control border" id="coupon_code_one"
                                                placeholder="Add coupon code for discount" autocomplete="off">
                                            <button id="submit_coupon_one" class="btn btn-primary">Submit</button>

                                        </div>
                                        <div id="coupon_code_status_one">

                                        </div>
                                    </div>
                                    {{-- <div id="paypal-button-container"></div> --}}
                                    <div id="buttons-div col-lg-12 text-center">

                                        {{-- <a href="{{url('client/payment/installment/'.base64_encode($user->id).'/1/'.base64_encode('full').'/'.base64_encode('1'))}}" class="btn btn-default btn-modern col-lg-3 m-1 text-white" style="background-color: #01DE98">Full Payment
                                        </a>
                                        <a href="{{url('client/payment/installment/'.base64_encode($user->id).'/1/'.base64_encode('one_month').'/'.base64_encode('1'))}}" class="btn btn-default btn-modern col-lg-3 m-1 text-white" style="background-color: #01DE98">Pay In Full
                                        </a>
                                        <a href="{{url('client/payment/installment/'.base64_encode($user->id).'/1/'.base64_encode('six_month').'/'.base64_encode('1'))}}" class="btn btn-default btn-modern col-lg-3 m-1 text-white" style="background-color: #01DE98">Pay in 6 months
                                        </a>
                                        <a href="{{url('client/payment/installment/'.base64_encode($user->id).'/1/'.base64_encode('twelve_month').'/'.base64_encode('1'))}}" class="btn btn-default btn-modern col-lg-3 m-1 text-white" style="background-color: #01DE98">Pay in 12 months
                                        </a>
                                        <a href="{{url('client/payment/installment/'.base64_encode($user->id).'/1/'.base64_encode('twenty_four_month').'/'.base64_encode('1'))}}" class="btn btn-default btn-modern col-lg-3 m-1 text-white" style="background-color: #01DE98">Pay in 24 months
                                        </a> --}}




                                        {{-- <form action="{{route('PaymentSubscribe.Client')}}" method="GET">
                                        <input type="hidden" name="id" value="{{base64_encode($user->id)}}">
                                        <input type="hidden" name="package" value="{{base64_encode('full')}}">
                                        <input type="hidden" name="package_id" value="{{base64_encode('1')}}">
                                        <button type="submit">Full Payment</button>
                                        </form> --}}
                                        <form action="{{ route('PaymentSubscribe.Client') }}" method="GET">
                                            <input type="hidden" name="id"
                                                value="{{ base64_encode($user->id) }}">
                                            <input type="hidden" name="package"
                                                value="{{ base64_encode('one_month') }}">
                                            <input type="hidden" name="package_id"
                                                value="{{ base64_encode('1') }}">
                                            <button type="submit"
                                                class="btn btn-default btn-modern col-lg-3 m-1 text-white float-start"
                                                style="background-color: #01DE98">Pay In Full</button>
                                        </form>
                                        <form action="{{ route('PaymentSubscribe.Client') }}" method="GET">
                                            <input type="hidden" name="id"
                                                value="{{ base64_encode($user->id) }}">
                                            <input type="hidden" name="package"
                                                value="{{ base64_encode('six_month') }}">
                                            <input type="hidden" name="package_id"
                                                value="{{ base64_encode('1') }}">
                                            <button type="submit"
                                                class="btn btn-default btn-modern col-lg-3 m-1 text-white float-start"
                                                style="background-color: #01DE98">Pay in 6 months</button>
                                        </form>
                                        <form action="{{ route('PaymentSubscribe.Client') }}" method="GET">
                                            <input type="hidden" name="id"
                                                value="{{ base64_encode($user->id) }}">
                                            <input type="hidden" name="package"
                                                value="{{ base64_encode('twelve_month') }}">
                                            <input type="hidden" name="package_id"
                                                value="{{ base64_encode('1') }}">
                                            <button type="submit"
                                                class="btn btn-default btn-modern col-lg-3 m-1 text-white float-start"
                                                style="background-color: #01DE98">Pay in 12 months</button>
                                        </form>
                                        <form action="{{ route('PaymentSubscribe.Client') }}" method="GET">
                                            <input type="hidden" name="id"
                                                value="{{ base64_encode($user->id) }}">
                                            <input type="hidden" name="package"
                                                value="{{ base64_encode('twenty_four_month') }}">
                                            <input type="hidden" name="package_id"
                                                value="{{ base64_encode('1') }}">
                                            {{-- <button type="submit" class="btn btn-default btn-modern col-lg-3 m-1 text-white float-start" style="background-color: #01DE98">Pay in 24 months</button> --}}
                                        </form>

                                    </div>

                                </div>

                            </div>
                        </div>
                    </div>
                    {{-- End Plan 1 modal --}}
                    {{-- Begin Plan 2 modal --}}
                    <div class="modal mt-5" id="planTwoModal" tabindex="-1" role="dialog"
                        data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="formModalLabel"
                        aria-hidden="true">
                        <input type="hidden" id="price_paypal_two" value="{{ premiumPlan()->amount }}">
                        <input type="hidden" id="packege_paypal" value="">
                        <input type="hidden" id="user_id_ajax" value="{{ $user->id ?? '' }}">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content p-2" style="border-radius: 10px !important">
                                <div class="modal-header">
                                    <button type="button" class="btn-close" aria-label="Close"
                                        onclick="refresh();"></button>
                                </div>
                                <div class="modal-body">
                                    <h4 class="modal-title text-center" style="padding-inline: 66px;"
                                        id="formModalLabelTwo">{{ premiumPlan()->name }}</h4>
                                    <p class="text-center">Select Payment Options</p>
                                    <div class="row mb-2">
                                        <div class="input-group input-group-outline">

                                            <input type="text" class="form-control border" id="coupon_code_two"
                                                placeholder="Add coupon code for discount" autocomplete="off">
                                            <button id="submit_coupon_two" class="btn btn-primary">Submit</button>

                                        </div>
                                        <div id="coupon_code_status_two">

                                        </div>
                                    </div>

                                    <div id="buttons-div col-lg-12 text-center">

                                        {{-- <a href="{{url('client/payment/installment/'.base64_encode($user->id).'/1/'.base64_encode('full').'/'.base64_encode('2'))}}" class="btn btn-default btn-modern col-lg-3 m-1 text-white" style="background-color: #01DE98">Full Payment
                                        </a>
                                        <a href="{{url('client/payment/installment/'.base64_encode($user->id).'/1/'.base64_encode('one_month').'/'.base64_encode('2'))}}" class="btn btn-default btn-modern col-lg-3 m-1 text-white" style="background-color: #01DE98">Pay In Full
                                        </a>
                                        <a href="{{url('client/payment/installment/'.base64_encode($user->id).'/1/'.base64_encode('six_month').'/'.base64_encode('2'))}}" class="btn btn-default btn-modern col-lg-3 m-1 text-white" style="background-color: #01DE98">Pay in 6 months
                                        </a>
                                        <a href="{{url('client/payment/installment/'.base64_encode($user->id).'/1/'.base64_encode('twelve_month').'/'.base64_encode('2'))}}" class="btn btn-default btn-modern col-lg-3 m-1 text-white" style="background-color: #01DE98">Pay in 12 months
                                        </a>
                                        <a href="{{url('client/payment/installment/'.base64_encode($user->id).'/1/'.base64_encode('twenty_four_month').'/'.base64_encode('2'))}}" class="btn btn-default btn-modern col-lg-3 m-1 text-white" style="background-color: #01DE98">Pay in 24 months
                                        </a> --}}

                                        {{-- <form action="{{route('PaymentSubscribe.Client')}}" method="GET">
                                        <input type="hidden" name="id" value="{{base64_encode($user->id)}}">
                                        <input type="hidden" name="package" value="{{base64_encode('full')}}">
                                        <input type="hidden" name="package_id" value="{{base64_encode('2')}}">
                                        <button type="submit">Full Payment</button>
                                        </form> --}}
                                        <form action="{{ route('PaymentSubscribe.Client') }}" method="GET">
                                            <input type="hidden" name="id"
                                                value="{{ base64_encode($user->id) }}">
                                            <input type="hidden" name="package"
                                                value="{{ base64_encode('one_month') }}">
                                            <input type="hidden" name="package_id"
                                                value="{{ base64_encode('2') }}">
                                            <button type="submit"
                                                class="btn btn-default btn-modern col-lg-3 m-1 text-white float-start"
                                                style="background-color: #01DE98">Pay In Full</button>
                                        </form>
                                        <form action="{{ route('PaymentSubscribe.Client') }}" method="GET">
                                            <input type="hidden" name="id"
                                                value="{{ base64_encode($user->id) }}">
                                            <input type="hidden" name="package"
                                                value="{{ base64_encode('six_month') }}">
                                            <input type="hidden" name="package_id"
                                                value="{{ base64_encode('2') }}">
                                            <button type="submit"
                                                class="btn btn-default btn-modern col-lg-3 m-1 text-white float-start"
                                                style="background-color: #01DE98">Pay in 6 months</button>
                                        </form>
                                        <form action="{{ route('PaymentSubscribe.Client') }}" method="GET">
                                            <input type="hidden" name="id"
                                                value="{{ base64_encode($user->id) }}">
                                            <input type="hidden" name="package"
                                                value="{{ base64_encode('twelve_month') }}">
                                            <input type="hidden" name="package_id"
                                                value="{{ base64_encode('2') }}">
                                            <button type="submit"
                                                class="btn btn-default btn-modern col-lg-3 m-1 text-white float-start"
                                                style="background-color: #01DE98">Pay in 12 months</button>
                                        </form>
                                        <form action="{{ route('PaymentSubscribe.Client') }}" method="GET">
                                            <input type="hidden" name="id"
                                                value="{{ base64_encode($user->id) }}">
                                            <input type="hidden" name="package"
                                                value="{{ base64_encode('twenty_four_month') }}">
                                            <input type="hidden" name="package_id"
                                                value="{{ base64_encode('2') }}">
                                            <button type="submit"
                                                class="btn btn-default btn-modern col-lg-3 m-1 text-white float-start"
                                                style="background-color: #01DE98">Pay in 24 months</button>
                                        </form>

                                    </div>

                                </div>

                            </div>
                        </div>
                    </div>
                    {{-- End Plan 2 modal --}}
                    <div class="row justify-content-center mt-3">
                        <div class="col-md-5">
                            <div class="card border-radius-0 bg-color-light box-shadow-6 anim-hover-translate-top-10px transition-3ms"
                                style="min-height: ">
                                <div class="card-body py-5 {{ request()->has('id') && request('id') == '2' ? 'highlight_plan' : 'd-none hide-plan' }}"
                                    id="trust_plan">
                                    <span id="trust_plan_recommend" style="color: black;"></span>
                                    <div class="pricing-block">
                                        <div style="min-height: 518px;">
                                            <div class="text-center">
                                                <h4 class="font-weight-bold text-color-primary">
                                                    {{ premiumPlan()->name ?? 'Premium' }}
                                                </h4>

                                                <!-- Payment Options Selection -->
                                                <div class="payment-selection-container mb-4">
                                                    <h6 class="text-center mb-3">Choose Payment Option</h6>

                                                    <!-- Radio Button Selection -->
                                                    <div class="payment-radio-group mb-3">
                                                        <div class="form-check payment-option-radio">
                                                            <input class="form-check-input" type="radio"
                                                                name="payment_type_2" id="installment_2"
                                                                value="installment" checked
                                                                onchange="togglePaymentOptions(2)">
                                                            <label class="form-check-label" for="installment_2">
                                                                <div class="d-flex align-items-center">
                                                                    <img src="https://cdn-assets.affirm.com/images/blue_logo-transparent_bg.png"
                                                                        alt="Affirm" class="affirm-logo me-2">
                                                                    <div>
                                                                        <strong>Installment Payment</strong>
                                                                        <br><small class="text-muted">Pay over time
                                                                            with Affirm</small>
                                                                    </div>
                                                                </div>
                                                            </label>
                                                        </div>

                                                        <div class="form-check payment-option-radio">
                                                            <input class="form-check-input" type="radio"
                                                                name="payment_type_2" id="full_2" value="full"
                                                                onchange="togglePaymentOptions(2)">
                                                            <label class="form-check-label" for="full_2">
                                                                <div class="d-flex align-items-center">
                                                                    <img src="https://www.paypalobjects.com/webstatic/mktg/logo/pp_cc_mark_37x23.jpg"
                                                                        alt="PayPal" class="paypal-logo me-2">
                                                                    <div>
                                                                        <strong>Full Payment</strong>
                                                                        <br><small class="text-muted">Pay the full
                                                                            amount now -
                                                                            ${{ premiumPlan()->amount }}</small>
                                                                    </div>
                                                                </div>
                                                            </label>
                                                        </div>
                                                    </div>

                                                    <!-- Affirm Payment Option (shown when installment is selected) -->
                                                    <div id="affirm-option-2" class="payment-option-display">
                                                        <div class="affirm-container">
                                                            <button type="button" class="affirm-payment-btn mb-2"
                                                                data-amount="{{ premiumPlan()->amount * 100 }}"
                                                                data-plan-name="Premium Trust Plan" data-plan-id="2"
                                                                data-payment-type="installment"
                                                                onclick="initiateAffirmPayment(this)">
                                                                <i class="fas fa-credit-card me-2"></i>
                                                                Pay with Affirm
                                                            </button>

                                                            <!-- Official Affirm "As Low As" Component -->
                                                            <div class="affirm-as-low-as"
                                                                data-amount="{{ premiumPlan()->amount * 100 }}"
                                                                data-affirm-as-low-as="{{ premiumPlan()->amount * 100 }}"
                                                                data-affirm-modal="true" data-affirm-color="blue">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- PayPal Payment Option (shown when full payment is selected) -->
                                                    <div id="paypal-option-2" class="payment-option-display"
                                                        style="display: none;">
                                                        <div class="paypal-container">
                                                            <button type="button" class="paypal-payment-btn mb-2"
                                                                data-amount="{{ premiumPlan()->amount }}"
                                                                data-plan-name="Premium Trust Plan" data-plan-id="2"
                                                                data-payment-type="full"
                                                                onclick="initiateFullPayment(2)">
                                                                <i class="fab fa-paypal me-2"></i>
                                                                Pay Full Amount - ${{ premiumPlan()->amount }}
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Pay in Full & Save Big Section -->
                                                <div class="pay-full-save-section mb-4">
                                                    <h5 class="text-center mb-3"
                                                        style="color: #28a745; font-weight: bold;">
                                                        Pay in Full & Save Big
                                                    </h5>

                                                    <div class="pricing-comparison">
                                                        <div class="full-value mb-2">
                                                            <span class="text-muted">Full Value: </span>
                                                            <span class="text-decoration-line-through"
                                                                style="color: #6c757d;">
                                                                ${{ number_format(premiumPlan()->amount * 1.30, 0) }}
                                                            </span>
                                                        </div>

                                                        <div class="your-price mb-2">
                                                            <span class="text-muted">Your Price Today: </span>
                                                            <span class="current-price"
                                                                style="color: #28a745; font-size: 1.5em; font-weight: bold;">
                                                                ${{ premiumPlan()->amount }}
                                                            </span>
                                                        </div>

                                                        <div class="savings mb-3">
                                                            <span class="text-muted">You Save: </span>
                                                            <span class="savings-amount"
                                                                style="color: #28a745; font-weight: bold;">
                                                                ${{ number_format(premiumPlan()->amount * 1.30 - premiumPlan()->amount, 0) }}
                                                                — 23% OFF! 🎉
                                                            </span>
                                                        </div>
                                                    </div>

                                                    <div class="savings-message text-center">
                                                        <p class="mb-0" style="color: #6c757d; font-size: 0.9em;">
                                                            ✨ Lock in exclusive savings by paying in full — secure your
                                                            estate AND financial planning in one solution at the best
                                                            value today.
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- <p class="mt-2 mb-2">Flexible Payment Options</p>
                                            <ul>
                                                <li style="opacity: 0.8;"><strong>Pay in up to 24 months, no money
                                                        down</strong></li>
                                                <li style="opacity: 0.8;"><strong>Pay in full
                                                        ${{ premiumPlan()->amount }}</strong></li>
                                            </ul>
                                            <p class="my-1">Our most comprehensive and complete plan to protect your
                                                assets
                                                and those you love. Control your assets and ease the burden on your
                                                family by
                                                avoiding the complexity, time delays, costs and loss of privacy of
                                                probate court
                                                procedures.</p>
                                            <p class="mt-2"><strong>Important: </strong> Trusts avoid the probate
                                                court, they cannot be challenged and are completely private.
                                            </p> -->
                                            <br />
                                            <ul class="mx-0 px-4">
                                                {{-- <li>Unlimited plan changes</li>
										 <li>First year of membership included ($50/year thereafter)</li> --}}
                                            </ul>
                                        </div>
                                        <div class="text-center mt-4 pt-2">

                                            <a href="#" class="btn btn-dark btn-modern" id="showButton">Learn
                                                more</a>
                                            <!-- Payment options are now directly available above -->
                                            {{-- <a href="{{url('/client/payment/'.base64_encode($user->id).'/'.base64_encode('1500').'/'.base64_encode('Trust').'/'.base64_encode('2'))}}" class="btn btn-default btn-modern text-white" style="background-color: #01DE98" >Purchase
                                            </a> --}}
                                        </div>

                                        <div id="myDiv" style="display: none;">
                                            <br />
                                            <p><strong>🔵 Legacy Plan </strong></p>
                                            <p>Comprehensive trust-based estate and financial planning for full
                                                protection, financial master plan and legacy transfer.</p>

                                            <p><strong>Includes:</strong></p>
                                            <ul>
                                                <li>Trust</li>
                                                <li>Will</li>
                                                <li>Power of Attorney</li>
                                                <li>Advance Directives</li>
                                                <li>Deeds to fund your trust</li>
                                                <li>Personal Financial Plan</li>
                                            </ul>

                                            <p><strong>Best For:</strong></p>
                                            <ul>
                                                <li>Individuals/families who own real estate or a business</li>
                                                <li>Parents of minor children</li>
                                                <li>Those with assets above $100k</li>
                                                <li>Anyone who wants to avoid probate nightmares and ensure a smooth
                                                    wealth transfer</li>
                                            </ul>


                                            <!-- <p class="font-weight-bold mt-4">All the benefits of the Will plan plus:
                                            </p>
                                            <ul class="list list-icons list-primary mt-1">
                                                <li><i class="fas fa-check"
                                                        style="color: rgb(5, 218, 147);"></i>Ensure
                                                    that your assets are managed for the benefit of your heirs,
                                                    according to
                                                    your wishes</li>

                                                <li><i class="fas fa-check" style="color: rgb(5, 218, 147);"></i>Save
                                                    money, time and stress by avoiding probate litigation</li>
                                                <li><i class="fas fa-check" style="color: rgb(5, 218, 147);"></i> Keep
                                                    the
                                                    settlement of your affairs private</li>
                                                <li><i class="fas fa-check" style="color: rgb(5, 218, 147);"></i>Avoid
                                                    legal challenges to your instructions</li>
                                                <li><i class="fas fa-check"
                                                        style="color: rgb(5, 218, 147);"></i>Speedy
                                                    transfer of assets such as money, investments, real estate or
                                                    business
                                                    interest to your heirs or other beneficiaries</li>
                                                <li><i class="fas fa-check"
                                                        style="color: rgb(5, 218, 147);"></i>Parcel
                                                    out inheritances over time</li>
                                                <li><i class="fas fa-check" style="color: rgb(5, 218, 147);"></i> Add
                                                    special conditions for distributing you assets</li>
                                                <li><i class="fas fa-check"
                                                        style="color: rgb(5, 218, 147);"></i>Protect
                                                    and provide for minors and or beneficiaries with special needs</li>
                                                <li><i class="fas fa-check"
                                                        style="color: rgb(5, 218, 147);"></i>Address
                                                    family dynamics such as divorce or blended families, etc.</li>
                                            </ul>
                                            <h6 class="font-weight-bold text-start">
                                                <h4 class="font-weight-bold">
                                                    Documents and support include:
                                            </h6>
                                            <ul style="opacity: 0.8;">
                                                <li style="opacity: 0.8;">Revocable Trust</li>
                                                <li style="opacity: 0.8;">Instructions For Funding Your Trust</li>
                                                <li style="opacity: 0.8;">Last Will & Testament</li>
                                                <li style="opacity: 0.8;">Power Of Attorney For Medical Decisions</li>
                                                <li style="opacity: 0.8;">Advanced Medical Directives</li>
                                                {{-- <li style="opacity: 0.8;">Beneficiary Assignment Letters </li>
                                   <li style="opacity: 0.8;">Lifetime access to MyEstateShield Online portal to access your estate documents at anytime especially in case of disaster recovery</li>
                                   <li style="opacity: 0.8;">Unlimited will amendments  </li> --}}
                                                <li style="opacity: 0.8;">Power Of Attorney For Financial Decisions
                                                </li>
                                                <li style="opacity: 0.8;">Assignment Letters & Deeds To Transfer Assets
                                                    To
                                                    Your Revocable Trust.</li>
                                                <li style="opacity: 0.8;">Schedule Of Trust Assets</li>
                                                <li style="opacity: 0.8;">Schedule Of Non-Trust Assets</li>
                                                <li style="opacity: 0.8;">Safeguard your legacy with EverGuard™ - our
                                                    exclusive continuous protection program.
                                                    This optional add-on, at just $250 per year, shields your
                                                    hard-earned assets for generations.</li>
                                            </ul> -->




                                        </div>
                                        <div class="learn-more-section"></div>


                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>







        <!-- <section class="section section-height-3 border-0 m-0 appear-animation" data-appear-animation="fadeIn"
   id="reviews">
   <div class="container">
    <div class="row">
     <div class="col text-center">
      <h2 class="font-weight-bold line-height-2 text-7 mb-1">Reviews</h2>
      <span class="d-block text-color-dark text-5 pb-2 mb-4 opacity-7">Testimonials</span>
     </div>
    </div>
    <div class="row justify-content-center">
     <div class="col-md-11 appear-animation" data-appear-animation="fadeInUpShorter"
      data-appear-animation-delay="600">
      <div class="owl-carousel owl-theme nav-bottom rounded-nav mb-0"
       data-plugin-options="{'items': 1, 'loop': false}">
       <div>
        <div class="testimonial testimonial-style-2 testimonial-with-quotes mb-0">
         <div class="testimonial-author mb-0">
          <img src="img/person1.png" class="img-fluid rounded-circle mb-1"
           alt="">
         </div>
         <blockquote>
          <p class="text-color-dark opacity-7 mb-0">Lorem ipsum dolor sit amet,
           consectetur adipiscing elit. Sed eget risus porta, tincidunt turpis at,
           interdum tortor. Suspendisse potenti. Lorem ipsum dolor sit amet,
           consectetur adipiscing elit. Sociis natoque penatibus et magnis dis
           parturient montes, nascetur ridiculus mus. Fusce ante tellus, convallis non
           consectetur sed, pharetra nec ex.</p>
         </blockquote>
         <div class="testimonial-author mb-3">
          <p><strong class="font-weight-bold">John Smith</strong><span
            class="font-weight-normal">CEO & Founder - Okler</span></p>
         </div>
        </div>
       </div>
       <div>
        <div class="testimonial testimonial-style-2 testimonial-with-quotes mb-0">
         <div class="testimonial-author mb-0">
          <img src="img/person2.webp" class="img-fluid rounded-circle mb-1"
           alt="">
         </div>
         <blockquote>
          <p class="text-color-dark opacity-7 mb-0">Lorem ipsum dolor sit amet,
           consectetur adipiscing elit. Sed eget risus porta, tincidunt turpis at,
           interdum tortor. Suspendisse potenti. Lorem ipsum dolor sit amet,
           consectetur adipiscing elit.</p>
         </blockquote>
         <div class="testimonial-author">
          <p><strong class="font-weight-bold">Jessica Smith</strong><span
            class="font-weight-normal">Marketing - Okler</span></p>
         </div>
        </div>
       </div>
      </div>
     </div>
    </div>
   </div>
  </section> -->



        <!-- <section class="section border-0 m-0">
     <div class="container">
      <div class="row">
       <div class="col">
        <div class="owl-carousel owl-theme carousel-center-active-item mb-0" data-plugin-options="{'responsive': {'0': {'items': 1}, '476': {'items': 1}, '768': {'items': 5}, '992': {'items': 5}, '1200': {'items': 5}}, 'autoplay': true, 'autoplayTimeout': 3000, 'stagePadding': 0, 'dots': false, 'nav': false}">
         <div class="px-3">
          <img class="img-fluid" src="img/logos/logo-1.png" alt="">
         </div>
         <div class="px-3">
          <img class="img-fluid" src="img/logos/logo-2.png" alt="">
         </div>
         <div class="px-3">
          <img class="img-fluid" src="img/logos/logo-3.png" alt="">
         </div>
         <div class="px-3">
          <img class="img-fluid" src="img/logos/logo-4.png" alt="">
         </div>
         <div class="px-3">
          <img class="img-fluid" src="img/logos/logo-5.png" alt="">
         </div>
         <div class="px-3">
          <img class="img-fluid" src="img/logos/logo-6.png" alt="">
         </div>
         <div class="px-3">
          <img class="img-fluid" src="img/logos/logo-4.png" alt="">
         </div>
         <div class="px-3">
          <img class="img-fluid" src="img/logos/logo-2.png" alt="">
         </div>
        </div>
       </div>
      </div>
     </div>
    </section> -->



        <!-- Form -->
        <form id="demo-form" class="contact-form white-popup-block mfp-hide" action="php/contact-form.php"
            method="POST">
            <div class="row mt-2">
                <div class="col-sm-12">
                    <h2 class="font-weight-bold text-center text-7 mb-4">Get a Quote</h2>
                </div>
            </div>

            <div class="contact-form-success alert alert-success d-none mt-4">
                <strong>Success!</strong> Your message has been sent to us.
            </div>

            <div class="contact-form-error alert alert-danger d-none mt-4">
                <strong>Error!</strong> There was an error sending your message.
                <span class="mail-error-message text-1 d-block"></span>
            </div>

            <div class="custom-form-style-1 custom-form-style-1-rounded">
                <div class="row">
                    <div class="form-group col mb-2">
                        <input type="text" name="name" class="form-control" value=""
                            placeholder="NAME*" data-msg-required="Please enter your name." required>
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col mb-2">
                        <input type="email" name="Email" class="form-control" value=""
                            placeholder="EMAIL*" data-msg-required="Please enter your email address."
                            data-msg-email="Please enter a valid email address." maxlength="100" required>
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col mb-2">
                        <input type="text" name="website" class="form-control" value=""
                            placeholder="WEBSITE*" data-msg-required="Please enter your website address." required>
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col">
                        <input type="text" name="company" class="form-control" value=""
                            placeholder="COMPANY NAME*" data-msg-required="Please enter your company name." required>
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col mb-0">
                        <input type="submit"
                            class="btn btn-primary btn-outline btn-rounded font-weight-semibold text-center text-4 btn-py-2 w-100 mb-3"
                            value="Submit" data-loading-text="Loading...">
                    </div>
                </div>
            </div>

        </form>

    </div>
    <div class="loading-spinner" id="loadingSpinner">
        <div class="spinner-border" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
        <p class="mt-2">Processing your payment...</p>
    </div>
    <div class="success-message" id="successMessage">
        <h5><i class="fas fa-check-circle me-2"></i>Payment Successful!</h5>
        <p>Your estate plan has been activated. You will receive a confirmation email shortly.</p>
    </div>

    <!-- Error Message -->
    <div class="error-message" id="errorMessage">
        <h5><i class="fas fa-exclamation-circle me-2"></i>Payment Failed</h5>
        <p id="errorText">There was an issue processing your payment. Please try again.</p>
    </div>
    @if (session('info'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>{{ session('info') }}<button type="button" class="btn-close" data-bs-dismiss="alert"
                aria-label="Close"></button>
    </div>
    @endif


    </div>


    <!-- Vendor -->
    <script src="{{ asset('plans_assets/vendor/plugins/js/plugins.min.js') }}"></script>
    <script src="{{ asset('plans_assets/vendor/kute/kute.min.js') }}"></script>

    <!-- Theme Base, Components and Settings -->
    <script src="{{ asset('plans_assets/js/theme.js') }}"></script>

    <!-- Current Page Vendor and Views -->
    <script src="{{ asset('plans_assets/js/views/view.contact.js') }}"></script>

    <!-- Demo -->
    <script src="{{ asset('plans_assets/js/demos/demo-seo.js') }}"></script>

    <!-- Theme Custom -->
    <script src="{{ asset('plans_assets/js/custom.js') }}"></script>

    <!-- Theme Initialization Files -->
    <script src="{{ asset('plans_assets/js/theme.init.js') }}"></script>

    {{-- @if (request()->has('id') && request('id') == '1')
    <script>
        // Open the modal using data-bs-toggle and data-bs-target attributes
        $(document).ready(function() {

            $('#willModal').modal('show');
        });
    </script>
    @elseif(request()->has('id') && request('id') == '2')
    <script>
        // Open the modal using data-bs-toggle and data-bs-target attributes
        $(document).ready(function() {

            $('#willModal').modal('show');
        });
    </script>
    @endif --}}
    <script>
        function refresh() {
            const url = new URL(window.location.href);
            const params = url.searchParams;
            params.delete('id');
            window.history.replaceState({}, '', url.toString());
            window.location.reload();
        }
    </script>


    <script
        src="https://www.paypal.com/sdk/js?client-id=AfB9_DndFGv4WIXwFGxMai-kQqyWS3B-c25UZoM1o2Oorcg1ObVQmjNg1s6k0otkR08c5ez1Xj0rv3xD&currency=USD&enable-funding=paylater">
    </script>
    <script>
        $(document).ready(function() {

            const urlParams = "{{ request()->query('id') }}";
            if (urlParams != null && urlParams == 1) {
                $('#planOneModal').modal('show');
                // //    window.onload = initPayPalButton;
                //    initPayPalButton({{ basicPlan()->amount }},'{{ basicPlan()->name }}');

            } else if (urlParams != null && urlParams == 2) {
                // initPayPalButton({{ premiumPlan()->amount }},'{{ premiumPlan()->name }}');
                $('#planTwoModal').modal('show');
            } else {

            }

        });

        function initPayPalButton(type, packege) {
            $("#price_paypal").val(type);
            $("#packege_paypal").val(packege);
            $("#formModalLabel").html(packege);


            var actual_price = $("#price_paypal").val();
            var user_id = $("#user_id_ajax").val();
            paypal.Buttons({
                createOrder: function(data, actions) {
                    // Set up your order details here
                    return actions.order.create({
                        purchase_units: [{
                            amount: {
                                value: actual_price, // Replace with your actual amount
                            }
                        }]
                    });
                },
                onApprove: function(data, actions) {
                    // Handle successful payment here
                    console.log("Payment Successful!", data.paymentID);


                    $.ajax({
                        url: "{{ route('clientPaymentAjax') }}",
                        type: "POST",
                        data: {
                            // Your data to be sent to the server
                            _token: "{{ csrf_token() }}",
                            payment_id: data.paymentID,
                            packege: packege,
                            user_id: user_id,
                            // Additional data if needed
                        },
                        success: function(response) {
                            window.location.href = "{{ route('login') }}";
                        },
                        error: function(xhr) {
                            // Handle errors
                            window.location.reload();
                        }
                    });

                    // Send data.orderID to your server for further processing
                },
                onError: function(err) {
                    // Handle errors here
                    console.error("Error:", err);
                }
            }).render('#paypal-button-container');
        }
    </script>

    <script>
        var count = 0;

        function cardselect(obj) {
            $(obj).prev().click();
            // $(obj).prev().prop("checked", true);

            if ($(obj).prev().is(":checked")) {
                count++;
            } else {
                count--;
            }
            //  slectplan()
        }

        function slectplan() {


            if (count == 0) {
                $("#plan1").removeClass("highlight-plan");
                $("#plan2").removeClass("highlight-plan");
                $("#plan3").removeClass("highlight-plan");
            } else if (count == 1) {
                $("#plan1").addClass("highlight-plan");
                $("#plan2").removeClass("highlight-plan");
                $("#plan3").removeClass("highlight-plan");

            } else if (count == 2 || count == 3) {
                $("#plan1").removeClass("highlight-plan");
                $("#plan2").addClass("highlight-plan");
                $("#plan3").removeClass("highlight-plan");

            } else if (count > 3) {
                $("#plan1").removeClass("highlight-plan");
                $("#plan2").removeClass("highlight-plan");

                $("#plan3").addClass("highlight-plan");

            }
        }
        // Get references to the button and the div
        const showButton = document.getElementById('showButton');
        const myDiv = document.getElementById('myDiv');

        // Add a click event listener to the button
        showButton.addEventListener('click', function() {
            // Check if the div is currently hidden
            if (myDiv.style.display === 'none') {
                // If it's hidden, show it
                myDiv.style.display = 'block';
                const learnMoreSectionOffset = $(".learn-more-section").offset()
                    .top; // Update this selector based on your structure
                // Scroll to the 'Learn More' section
                $("html, body").animate({
                    scrollTop: learnMoreSectionOffset
                }, "slow");
            } else {
                // If it's visible, hide it
                myDiv.style.display = 'none';
            }
        });
        const showButtonone = document.getElementById('showButtonone');
        const myDivone = document.getElementById('myDivone');

        // Add a click event listener to the button
        showButtonone.addEventListener('click', function() {
            // Check if the div is currently hidden
            if (myDivone.style.display === 'none') {
                // If it's hidden, show it
                myDivone.style.display = 'block';
                const learnMoreSectionOffset = $(".learn-more-section2").offset()
                    .top; // Update this selector based on your structure

                // Scroll to the 'Learn More' section
                $("html, body").animate({
                    scrollTop: learnMoreSectionOffset
                }, "slow");
            } else {
                // If it's visible, hide it
                myDivone.style.display = 'none';
            }
        });
        // Get all the card elements for both rows
        const allCards = document.querySelectorAll('.featured-boxes-modern-style-2');


        // Get all the columns in the pricing table
        const columns = document.querySelectorAll('.pricing-table .col-md-4');

        // Add click event listeners to all cards
        allCards.forEach((card, index) => {
            card.addEventListener('click', () => {
                toggleSelection(index);
                //  updateHighlight();
            });
        });

        // Function to toggle the selection of a card
        function toggleSelection(index) {
            // Toggle the 'highlight-card' class of the clicked card
            allCards[index].classList.toggle('highlight-card');
        }

        //  begin plan highlight code
        $(document).ready(function() {
            $(".featured-boxes").on('click', function() {

                // Iterate over each element with the class 'highlight-card'
                let dataArray = [];
                $('.highlight-card').each(function() {
                    // Get the value of the 'data-text' attribute for the current element
                    const dataText = $(this).attr('data-text');
                    dataArray.push(dataText);

                });
                let will_plan = ["box-2", "box-4", "box-6", "box-8", "box-9", "box-10", "box-11", "box-13",
                    "box-15"
                ];
                let check_will_plan = dataArray.some(val => will_plan.includes(val));

                let trust_plan = ["box-1", "box-3", "box-5", "box-7", "box-12", "box-14"];
                let check_trust_plan = dataArray.some(val => trust_plan.includes(val));

                if (check_will_plan && !check_trust_plan) {

                    $("#trust_plan").removeClass("highlight-plan");
                    $("#will_plan").removeClass("highlight-plan");
                    $("#trust_plan").addClass("highlight-plan");
                    $("#trust_plan").removeClass("d-none");
                    $("#trust_plan_recommend").html("Recommended");

                } else {
                    $("#trust_plan").removeClass("highlight-plan");
                    $("#trust_plan").addClass("d-none");
                    $("#trust_plan_recommend").html("");

                }

                if (check_trust_plan && !check_will_plan) {

                    $("#will_plan").removeClass("highlight-plan");
                    $("#will_plan").addClass("highlight-plan");
                    $("#will_plan").removeClass("d-none");
                    $("#will_plan_recommend").html("Recommended");
                    $("#trust_plan").removeClass("highlight-plan");
                } else {

                    $("#will_plan").removeClass("highlight-plan");
                    $("#will_plan").addClass("d-none");
                    $("#will_plan_recommend").html("");


                }
                if (check_trust_plan && check_will_plan) {

                    $("#will_plan").removeClass("highlight-plan");


                    $("#trust_plan_recommend").html("Recommended");
                    $("#trust_plan").addClass("highlight-plan");
                    $("#trust_plan").removeClass("d-none");

                }
                if (check_trust_plan || check_will_plan) {
                    $(".hiddentext").removeClass("d-none");
                } else {
                    $(".hiddentext").addClass("d-none");
                }
            });

            //promotional Email submit form

            $('#promotionalEmail').submit(function(e) {

                e.preventDefault(); // Prevent the default form submission

                var formData = $('#promotionalEmail').serialize(); // Serialize the form data

                var url =
                    "{{ route('promotional.email.store') }}"; // Replace '/your-route' with the actual route URL

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        console.log(response);
                        // toastr.success(response.success);
                        if (response.success) {
                            // $('#liabilities-tab').removeClass('js-active');
                            $(".hide-plan").removeClass("hide-plan");
                            // Calculate scrollBottom position
                            const scrollBottom = $(document).height() - $(window).height();

                            // Scroll to the bottom
                            $("html, body").animate({
                                scrollTop: scrollBottom
                            }, "slow");

                        } else {

                            $.each(response.error, function(key, value) {

                                toastr.error(value);
                            });

                        }
                    },
                    error: function(error) {
                        // Hide the loader if there's an error
                        loader.hide();

                        // Display an error message
                        // message.html('<div class="alert alert-danger">Error updating data</div>');
                        $.each(response.error, function(key, value) {

                            toastr.error(value);
                        });
                        // Handle error responses as needed
                    }
                });
            });

        });
        // end plan highlight code
    </script>
    <script>
        $('#submit_coupon_one').on('click', function() {
            var coupon_code = $('#coupon_code_one').val();
            var price_paypal = $('#price_paypal_one').val();
            var packege_type = $("#formModalLabelOne").html();
            $('#submit_coupon_one').attr('disabled', true);

            $.ajax({
                url: `{{ url('/get_main_coupon/${coupon_code}/${packege_type}') }}`,
                method: 'GET',
                success: function(data) {
                    if (data.success) {
                        var package_price = "{{ basicPlan()->amount }}";
                        if (data.coupon_type == 'flat') {

                            $('#discount_price').val(data.coupon_amount);
                            var discounted_amount = data.coupon_amount;
                        } else {

                            var discount = data.coupon_amount;
                            var discounted_amount = package_price * (discount / 100);

                        }
                        var type = package_price - discounted_amount;

                        var packege = $("#packege_paypal").val();

                        $('#paypal-button-container').empty();
                        // initPayPalButton(type, packege);
                        $('#coupon_code_status_one').html(
                            '<span class="text-success">congrats! you got the discount of $' +
                            discounted_amount + '</span>');
                    } else {
                        $('#submit_coupon_one').attr('disabled', false);
                        $('#coupon_code_status_one').html('<span class="text-danger">' + data.error +
                            '</span>');
                    }
                },
                error: function(data) {

                }
            });
        });
        $('#submit_coupon_two').on('click', function() {
            var coupon_code = $('#coupon_code_two').val();
            var price_paypal = $('#price_paypal_two').val();
            var packege_type = $("#formModalLabelTwo").html();
            $('#submit_coupon_two').attr('disabled', true);

            $.ajax({
                url: `{{ url('/get_main_coupon/${coupon_code}/${packege_type}') }}`,
                method: 'GET',
                success: function(data) {
                    if (data.success) {
                        var package_price = "{{ premiumPlan()->amount }}";

                        if (data.coupon_type == 'flat') {

                            $('#discount_price').val(data.coupon_amount);
                            var discounted_amount = data.coupon_amount;
                        } else {

                            var discount = data.coupon_amount;
                            var discounted_amount = (package_price * discount) / 100;

                        }

                        var type = package_price - discounted_amount;

                        var packege = $("#packege_paypal").val();

                        $('#paypal-button-container').empty();
                        // initPayPalButton(type, packege);
                        $('#coupon_code_status_two').html(
                            '<span class="text-success">congrats! you got the discount of $' +
                            discounted_amount + '</span>');
                    } else {
                        $('#submit_coupon_two').attr('disabled', false);
                        $('#coupon_code_status_two').html('<span class="text-danger">' + data.error +
                            '</span>');
                    }
                },
                error: function(data) {

                }
            });
        });
        $('.start_plan_btn').on('click', function() {


            $.ajax({
                url: `{{ url('/reset_discount_session') }}`,
                method: 'GET',
                success: function(data) {

                },
                error: function(data) {

                }
            });
        });

        $(document).ready(function() {
            const urlParams = new URLSearchParams(window.location.search);
            const showModal = urlParams.get('show_modal');
            const cancelPlan = urlParams.get('cancel');

            if (showModal) {
                // FOR FAILURE: Show modal with Full Payment selected
                const planNumber = showModal;
                const fullRadio = document.getElementById(`full_${planNumber}`);
                if (fullRadio) {
                    fullRadio.checked = true;
                    togglePaymentOptions(planNumber);
                }

                // Show the appropriate modal
                if (planNumber == '1') {
                    $('#planOneModal').modal('show');
                } else if (planNumber == '2') {
                    $('#planTwoModal').modal('show');
                }

                // Clean up the URL
                const newUrl = window.location.pathname;
                window.history.replaceState({}, document.title, newUrl);
            } else if (cancelPlan) {
                // FOR CANCEL: Auto-select exact plan card and fill promotional email
                const planNumber = cancelPlan;
                const emailFromUrl = urlParams.get('email');
                const boxIds = urlParams.get('box') ? urlParams.get('box').split(',') : [];

                // Auto-select the exact plan cards using data-text attribute
                if (boxIds.length > 0) {
                    // Find and select each card that was previously selected
                    boxIds.forEach(boxId => {
                        const exactCard = document.querySelector(`[data-text="${boxId}"]`);
                        if (exactCard) {
                            // Manually trigger the selection process
                            manuallySelectCard(exactCard);
                        }
                    });
                } else {
                    // Fallback to plan number if box ID not available
                    if (planNumber == '1') {
                        const plan1Card = document.querySelector('[data-text="box-1"]');
                        if (plan1Card) {
                            manuallySelectCard(plan1Card);
                        }
                    } else if (planNumber == '2') {
                        const plan2Card = document.querySelector('[data-text="box-2"]');
                        if (plan2Card) {
                            manuallySelectCard(plan2Card);
                        }
                    }
                }

                // Auto-fill promotional email
                const emailInput = document.querySelector('input[name="email"]');
                if (emailInput) {
                    // Set the email that was passed from the controller URL parameter
                    if (emailFromUrl) {
                        emailInput.value = decodeURIComponent(emailFromUrl);
                    } else {
                        // Fallback to user's email if no email in URL
                        emailInput.value = '{{ $user->email ?? "" }}';
                    }
                }

                // Check the agreement checkbox
                const agreementCheckbox = document.querySelector('input[name="is_allowed"]');
                if (agreementCheckbox) {
                    agreementCheckbox.checked = true;
                }

                // Show the promotional form section if it's hidden
                $(".hiddentext").removeClass("d-none");
                setTimeout(() => {
                    console.log('Starting promotional form submission process...');

                    const formData = new FormData();
                    formData.append('_token', '{{ csrf_token() }}');
                    formData.append('email', emailInput.value);
                    formData.append('user_id', '{{ Auth::id() }}');
                    formData.append('is_allowed', agreementCheckbox.checked ? '1' : '0');

                    console.log('Form data prepared:', {
                        email: emailInput.value,
                        user_id: '{{ Auth::id() }}',
                        is_allowed: agreementCheckbox.checked ? '1' : '0'
                    });

                    fetch("{{ route('promotional.email.store') }}", {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            }
                        })
                        .then(response => {
                            console.log('Response received, status:', response.status);
                            return response.json();
                        })
                        .then(data => {
                            console.log('Response data:', data);

                            if (data.success) {
                                console.log('Form submission successful');

                                // Show both plans initially
                                $(".hide-plan").removeClass("hide-plan d-none");
                                console.log('Hidden plans revealed');

                                // Get all selected cards
                                const selectedBoxes = boxIds;
                                console.log('Selected boxes from URL:', selectedBoxes);

                                // Determine which plan to recommend based on your original logic
                                let will_plan_boxes = ["box-2", "box-4", "box-6", "box-8", "box-9", "box-10", "box-11", "box-13", "box-15"];
                                let trust_plan_boxes = ["box-1", "box-3", "box-5", "box-7", "box-12", "box-14"];

                                let has_will_plan_boxes = selectedBoxes.some(val => will_plan_boxes.includes(val));
                                let has_trust_plan_boxes = selectedBoxes.some(val => trust_plan_boxes.includes(val));

                                console.log('Plan analysis:', {
                                    has_will_plan_boxes: has_will_plan_boxes,
                                    has_trust_plan_boxes: has_trust_plan_boxes,
                                    selectedBoxes: selectedBoxes
                                });

                                // Reset both plans first
                                $("#will_plan").removeClass("highlight-plan");
                                $("#trust_plan").removeClass("highlight-plan");
                                $("#will_plan_recommend").html("");
                                $("#trust_plan_recommend").html("");
                                console.log('Plan highlighting reset');

                                // Apply highlighting and show/hide logic
                                if (has_will_plan_boxes && !has_trust_plan_boxes) {
                                    // If only will plan boxes are selected, recommend TRUST plan and HIDE WILL plan
                                    $("#trust_plan").addClass("highlight-plan").removeClass("d-none");
                                    $("#trust_plan_recommend").html("Recommended");
                                    $("#will_plan").removeClass("highlight-plan").addClass("d-none"); // HIDE will plan
                                    console.log('Recommended: TRUST plan, HIDDEN: WILL plan');
                                } else if (has_trust_plan_boxes && !has_will_plan_boxes) {
                                    // If only trust plan boxes are selected, recommend WILL plan and HIDE TRUST plan
                                    $("#will_plan").addClass("highlight-plan").removeClass("d-none");
                                    $("#will_plan_recommend").html("Recommended");
                                    $("#trust_plan").removeClass("highlight-plan").addClass("d-none"); // HIDE trust plan
                                    console.log('Recommended: WILL plan, HIDDEN: TRUST plan');
                                } else if (has_trust_plan_boxes && has_will_plan_boxes) {
                                    // If both types are selected, recommend TRUST plan and HIDE WILL plan
                                    $("#trust_plan").addClass("highlight-plan").removeClass("d-none");
                                    $("#trust_plan_recommend").html("Recommended");
                                    $("#will_plan").removeClass("highlight-plan").addClass("d-none"); // HIDE will plan
                                    console.log('Recommended: TRUST plan, HIDDEN: WILL plan');
                                } else {
                                    // If neither, show both plans but don't highlight any
                                    $("#will_plan").removeClass("d-none");
                                    $("#trust_plan").removeClass("d-none");
                                    console.log('No plan recommended, showing both plans');
                                }

                                // Scroll to the plans section
                                const plansSection = document.querySelector(".pricing-table");
                                if (plansSection) {
                                    setTimeout(() => {
                                        console.log('Scrolling to pricing table section');
                                        plansSection.scrollIntoView({
                                            behavior: 'smooth',
                                            block: 'start'
                                        });
                                    }, 300);
                                }
                            } else {
                                console.error('Form submission failed:', data);
                                // Optionally show error message to user
                            }
                        })
                        .catch(error => {
                            console.error('Error submitting form:', error);
                            console.error('Error details:', error.message, error.stack);
                        });
                }, 500);

                // Clean up the URL
                const newUrl = window.location.pathname;
                window.history.replaceState({}, document.title, newUrl);
            }
        });

        // Helper function to manually select a card (replicates the cardselect function behavior)
        function manuallySelectCard(cardElement) {
            // Find the hidden checkbox
            const checkbox = cardElement.previousElementSibling;

            if (checkbox && checkbox.type === 'checkbox') {
                // Toggle the checkbox state
                checkbox.checked = !checkbox.checked;

                // Update the count
                if (checkbox.checked) {
                    count++;
                } else {
                    count--;
                }

                // Add visual highlight
                cardElement.classList.add('highlight-card');

                // Trigger the plan selection logic
                slectplan();
            }
        }
    </script>
    <script>
        var _affirm_config = {
            public_api_key: "{{ config('affirm.public_key') }}",
            script: "{{ config('affirm.js_urls.' . config('affirm.mode', 'sandbox')) }}",
            locale: "{{ config('affirm.locale', 'en_US') }}",
            country_code: "{{ config('affirm.country', 'USA') }}",
        };

        (function(m, g, n, d, a, e, h, c) {
            var b = m[n] || {},
                k = document.createElement(e),
                p = document.getElementsByTagName(e)[0],
                l = function(a, b, c) {
                    return function() {
                        a[b]._.push([c, arguments])
                    }
                };
            b[d] = l(b, d, "set");
            var f = b[d];
            b[a] = {};
            b[a]._ = [];
            f._ = [];
            b._ = [];
            b[a][h] = l(b, a, h);
            b[c] = function() {
                b._.push([h, arguments])
            };
            a = 0;
            for (c = "set add save post open empty reset on off trigger ready setProduct".split(" "); a < c.length; a++)
                f[c[a]] = l(b, d, c[a]);
            a = 0;
            for (c = ["get", "token", "url", "items"]; a < c.length; a++) f[c[a]] = function() {};
            k.async = !0;
            k.src = g[e];
            p.parentNode.insertBefore(k, p);
            delete g[e];
            f(g);
            m[n] = b
        })(window, _affirm_config, "affirm", "checkout", "ui", "script", "ready", "jsReady");

        // Initialize official Affirm promotional messaging
        affirm.ui.ready(function() {
            // Initialize "As Low As" promotional messaging
            affirm.ui.refresh();
            console.log('Affirm promotional messaging initialized');
        });

        async function initiateAffirmPayment(button) {
            const amount = parseFloat(button.getAttribute('data-amount'));

            const planName = button.getAttribute('data-plan-name');
            const planId = button.getAttribute('data-plan-id');
            const packageType = button.getAttribute('data-package-type');
            const isPlanChange = button.getAttribute('data-is-plan-change') === 'true';

            // Disable button and show loading
            button.disabled = true;
            button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing...';
            hideMessages();

            try {
                // Store payment intent in database
                const response = await fetch('/payment/intent', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                            'content')
                    },
                    body: JSON.stringify({
                        plan_id: planId,
                        amount: amount / 100,
                        is_plan_change: isPlanChange
                    })
                });

                const data = await response.json();

                if (data.success) {
                    // Proceed with Affirm checkout using the persistent token
                    await proceedWithAffirmCheckout(button, data.payment_token, planName, planId, amount);
                } else {
                    throw new Error(data.error || 'Failed to initialize payment');
                }
            } catch (error) {
                console.error('Payment initiation error:', error);
                resetPaymentButton(button);
                showErrorMessage('Failed to initialize payment. Please try again.');
            }
        }

        async function proceedWithAffirmCheckout(button, paymentToken, planName, planId, total_amount = 0) {
            try {
                // Retrieve payment details from backend using token
                const response = await fetch(`/payment/intent/${paymentToken}`);
                const paymentData = await response.json();

                if (!paymentData.success) {
                    throw new Error('Invalid payment session');
                }

                const amountInCents = total_amount;

                // Get selected boxes (highlighted cards)
                const selectedBoxes = [];
                $('.highlight-card').each(function() {
                    const dataText = $(this).attr('data-text');
                    if (dataText) {
                        selectedBoxes.push(dataText);
                    }
                });

                // Get promotional email
                const promotionalEmail = $('#promotional_email').val() || '';

                const cancelParams = new URLSearchParams({
                    payment_token: paymentToken,
                    user_id: btoa("{{ Auth::id() }}"),
                    plan_id: planId,
                    box: selectedBoxes.join(','),
                    promotional_email: promotionalEmail
                });

                const checkoutData = {
                    merchant: {
                        user_confirmation_url: "{{ url('/affirm/confirm') }}?payment_token=" + paymentToken,
                        user_cancel_url: "{{ url('/affirm/cancel') }}?" + cancelParams.toString(),
                        user_confirmation_url_action: "POST",
                        name: "{{ config('affirm.merchant.name', 'EstateShield') }}"
                    },
                    shipping: {
                        name: {
                            first: "{{ $user->first_name ?? 'John' }}",
                            last: "{{ $user->last_name ?? 'Doe' }}"
                        },
                        address: {
                            line1: "{{ $user->address ?? '123 Main Street' }}",
                            city: "{{ $user->city ?? 'Charlotte Amalie' }}",
                            state: "{{ $user->state ?? 'VI' }}",
                            zipcode: "{{ $user->zip_code ?? '00802' }}",
                            country: "USA"
                        },
                        phone_number: "{{ $user->contact ?? '3404567890' }}",
                        email: "{{ $user->email ?? 'test@example.com' }}"
                    },
                    billing: {
                        name: {
                            first: "{{ $user->first_name ?? 'John' }}",
                            last: "{{ $user->last_name ?? 'Doe' }}"
                        },
                        address: {
                            line1: "{{ $user->address ?? '123 Main Street' }}",
                            city: "{{ $user->city ?? 'Charlotte Amalie' }}",
                            state: "{{ $user->state ?? 'VI' }}",
                            zipcode: "{{ $user->zip_code ?? '00802' }}",
                            country: "USA"
                        },
                        phone_number: "{{ $user->contact ?? '3404567890' }}",
                        email: "{{ $user->email ?? 'test@example.com' }}"
                    },
                    items: [{
                        display_name: planName,
                        sku: `ESTATE_PLAN_${planId}`,
                        unit_price: amountInCents,
                        qty: 1,
                        item_image_url: `${window.location.origin}/img/estate-plan-${planId}.jpg`,
                        item_url: `${window.location.origin}/plans/${planId}`,
                        categories: [
                            ["Estate Planning", "Legal Services"]
                        ]
                    }],
                    metadata: {
                        plan_id: planId,
                        customer_id: "{{ $user->id ?? 'guest' }}",
                        order_type: "estate_plan"
                    },
                    total: amountInCents
                };

                console.log('Checkout data being sent to Affirm:', checkoutData);

                // Initialize Affirm checkout
                affirm.checkout(checkoutData);

                // Open checkout - Affirm will handle the success/failure flow
                affirm.checkout.open({
                    onFail: function(reason) {
                        console.error('Affirm checkout failed:', reason);
                        resetPaymentButton(button);

                        // On Affirm failure, redirect back to package page and show modal
                        const planId = button.getAttribute('data-plan-id');
                        const userId = "{{ base64_encode($user->id) }}";

                        // Show message and redirect back to package page with modal trigger
                        showErrorMessage('Affirm payment failed. Redirecting to payment options...');
                        setTimeout(() => {
                            window.location.href =
                                `{{ url('/client/package') }}/${userId}?show_modal=${planId}`;
                        }, 2000);
                    },
                    onCancel: function() {
                        console.log('Affirm checkout cancelled by user');
                        resetPaymentButton(button);

                        // On Affirm cancellation, redirect back to package page with cancel parameter
                        const planId = button.getAttribute('data-plan-id');
                        const userId = "{{ base64_encode($user->id) }}";


                        // Show message and redirect back to package page with cancel parameter
                        showErrorMessage('Affirm payment cancelled. Redirecting to payment options...');
                        setTimeout(() => {
                            window.location.href =
                                `{{ url('/client/package') }}/${userId}?cancel=${planId}&box=${selectedBoxes.join(',')}&email=${promotionalEmail}`;
                        }, 2000);
                    }
                });

            } catch (error) {
                console.error('Error in Affirm checkout:', error);
                resetPaymentButton(button);
                showErrorMessage('Failed to initialize payment. Please check your configuration and try again.');
            }
        }

        // Utility function to reset payment button to original state
        function resetPaymentButton(button) {
            button.disabled = false;
            button.innerHTML = '<i class="fas fa-credit-card me-2"></i>Pay with Affirm';
        }

        // New PayPal payment function for full payment
        function initiatePayPalPayment(button) {
            const amount = parseFloat(button.getAttribute('data-amount'));
            const planName = button.getAttribute('data-plan-name');
            const planId = button.getAttribute('data-plan-id');
            const paymentType = button.getAttribute('data-payment-type');

            // Disable button and show loading
            button.disabled = true;
            button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing...';

            // For full payment, redirect directly to PayPal without popup
            const userId = "{{ base64_encode($user->id) }}";
            const packageType = "{{ base64_encode('full') }}";
            const packageId = base64_encode(planId);

            // Redirect to PayPal payment page
            window.location.href = `{{ url('/client/payment/installment') }}/${userId}/1/${packageType}/${packageId}`;
        }

        // Utility function to reset PayPal payment button
        function resetPayPalButton(button) {
            button.disabled = false;
            button.innerHTML = '<i class="fab fa-paypal me-2"></i>Pay Full Amount - $' + button.getAttribute('data-amount');
        }

        // Toggle payment options based on radio button selection
        function togglePaymentOptions(planNumber) {
            const installmentRadio = document.getElementById(`installment_${planNumber}`);
            const fullRadio = document.getElementById(`full_${planNumber}`);
            const affirmOption = document.getElementById(`affirm-option-${planNumber}`);
            const paypalOption = document.getElementById(`paypal-option-${planNumber}`);

            if (installmentRadio.checked) {
                affirmOption.style.display = 'block';
                paypalOption.style.display = 'none';
            } else if (fullRadio.checked) {
                affirmOption.style.display = 'none';
                paypalOption.style.display = 'block';
            }
        }

        // Handle full payment (works like the current "one month" functionality)
        function initiateFullPayment(planId) {
            const userId = "{{ base64_encode($user->id) }}";
            const packageType = "{{ base64_encode('one_month') }}";
            const packageId = btoa(planId.toString());

            // Redirect to subscription payment page (like the current one month functionality)
            window.location.href =
                `{{ url('/client/subscribe_payment') }}?id=${userId}&package=${packageType}&package_id=${packageId}`;
        }

        function showLoading(show) {
            const spinner = document.getElementById('loadingSpinner');
            if (spinner) {
                if (show) {
                    spinner.style.display = 'block';
                    spinner.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                } else {
                    spinner.style.display = 'none';
                }
            }
        }

        function showSuccessMessage(message) {
            hideMessages();
            const successDiv = document.getElementById('successMessage');
            if (successDiv) {
                successDiv.querySelector('p').textContent = message;
                successDiv.style.display = 'block';
                successDiv.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            }
        }

        function showErrorMessage(message) {
            hideMessages();
            const errorDiv = document.getElementById('errorMessage');
            if (errorDiv) {
                errorDiv.querySelector('#errorText').textContent = message;
                errorDiv.style.display = 'block';
                errorDiv.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            }
        }

        function hideMessages() {
            const successDiv = document.getElementById('successMessage');
            const errorDiv = document.getElementById('errorMessage');

            if (successDiv) successDiv.style.display = 'none';
            if (errorDiv) errorDiv.style.display = 'none';
        }
    </script>

</body>

</html>