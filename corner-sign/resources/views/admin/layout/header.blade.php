<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('portal/assets/img/apple-icon.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('portal/assets/img/fav.png') }}">
    <title>@yield('title') | {{config('app.name')}} </title>
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <!-- Fonts and icons -->
    <link href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,800" rel="stylesheet" />
    <!-- Nucleo Icons -->
    <link href="https://demos.creative-tim.com/argon-dashboard-pro/assets/css/nucleo-icons.css" rel="stylesheet" />
    <link href="https://demos.creative-tim.com/argon-dashboard-pro/assets/css/nucleo-svg.css" rel="stylesheet" />
    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

    <!-- CSS Files -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js@9.0.1/public/assets/styles/choices.min.css"/>
    <link id="pagestyle" href="{{ asset('portal/assets/css/soft-ui-dashboard.css?v=1.2.0') }}" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet"/>
    <script defer src="https://api.nepcha.com/js/nepcha-analytics.js"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=done_all" />

    <style>
        .choices__inner {
            background: #ffffff !important;
            padding: 2px 10px;
        }

        .choices[data-type*=select-one].is-open:after {
            border-color: transparent transparent #333 !important;
            margin-top: -3.5px !important;
        }
        .choices[data-type*=select-one]:after {
            content: "" !important;
            top: 20px !important;
        }

        /* Hide the up and down arrows */
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        /* Firefox */
        input[type="number"] {
            -moz-appearance: textfield;
        }

        /* Notify CSS */
        button.close {
            background: none;
            border: none;
        }
        .col-xs-11.col-sm-4.alert.alert-success.animated.bounceInDown {
            background: #c5c5c8 !important;
            border-color: #c5c5c8 !important;
            color: #27272a !important;
        }
        .col-xs-11.col-sm-4.alert.alert-danger.animated.bounceInDown {
            background: #c5c5c8 !important;
            border-color: #c5c5c8 !important;
            color: #27272a !important;
        }

        /* Select2 Dropdown CSS */
        select.select2-modal-searchable-option {
            border-radius: 7px !important;
            padding-left: 8px; !important;
            height: 40px !important;
            width: 100% !important;
            border-color: #d2d6da !important;
            font-size: 13px !important;
            color: #2F2E2E !important;
        }
        select.select2-modal-searchable-option:focus-visible {
            outline-color: #a1a1aa !important;
        }

        /*//------ Scroll Bar ------\\*/
        ::-webkit-scrollbar {
            width: 10px;
            height: 12px;
        }

        ::-webkit-scrollbar-track
        {
            -webkit-box-shadow: inset 0 0 0 rgba(0,0,0,0.3);
            border-radius: 12px;
            background-color: transparent;
        }

        ::-webkit-scrollbar
        {
            width: 10px;
            background-color: transparent;
        }

        ::-webkit-scrollbar-thumb
        {
            border-radius: 12px;
            -webkit-box-shadow: inset 0 0 0 rgba(0,0,0,.3);
            background-color: rgba(170, 170, 170, 0.63);
        }
        /*//------ Scroll Bar End ------\\*/

        /* Notification Styles */
        .unread-notification {
            background-color: #f8f9fa !important;
            border-left: 4px solid #dc3545 !important;
            font-weight: 600 !important;
        }
        
        .unread-notification h6 {
            color: #dc3545 !important;
        }
        
        .notification-badge {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
    </style>
    @yield('style')
</head>