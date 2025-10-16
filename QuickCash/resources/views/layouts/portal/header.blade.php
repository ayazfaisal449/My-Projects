<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <!-- Favicon & Icons -->
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('portal/assets/images/6.svg') }}" />
    <link rel="icon" type="image/png" href="{{ asset('portal/assets/images/6.png') }}" />

    <title>Quick Cash</title>

    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,800" rel="stylesheet" />
    <link href="https://demos.creative-tim.com/argon-dashboard-pro/assets/css/nucleo-icons.css" rel="stylesheet" />
    <link href="https://demos.creative-tim.com/argon-dashboard-pro/assets/css/nucleo-svg.css" rel="stylesheet" />
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css"
        rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet" />

    <!-- Local CSS -->
    <link id="pagestyle" href="{{ asset('portal/assets/css/soft-ui-dashboard.css?v=1.2.0') }}" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('portal/assets/css/style.css') }}" />

    <!-- Nepcha Analytics -->
    <script defer data-site="YOUR_DOMAIN_HERE" src="https://api.nepcha.com/js/nepcha-analytics.js"></script>

    <!-- Custom Styles -->
    <style>
        .dob-input-wrapper {
            display: flex;
            align-items: center;
            border: 1px solid #ccc;
            padding: 6px 12px;
            border-radius: 10px;
            background: #fff;
            min-width: 80px;
            gap: 8px;
            color: #adb5bd;
        }

        .dob-input-wrapper img {
            height: 16px;
            opacity: 0.6;
        }

        .dob-label {
            font-weight: 500;
            font-size: 12px;
            color: #adb5bd;
        }

        .dob-input-wrapper input[type="date"] {
            border: none;
            outline: none;
            background: transparent;
            font-size: 14px;
            color: #495057;
            flex-grow: 1;
        }

        .dob-input-wrapper input[type="date"]::-webkit-calendar-picker-indicator {
            opacity: 0;
            display: none;
        }

        .calendar-icon {
            cursor: pointer;
        }

        .card .card-body {
            padding-inline: 1.5rem !important;
            padding-block: 10px !important;
        }

        .card .card-header {
            padding-inline: 1.5rem !important;
            padding-bottom: 0px !important;
        }

        .placeholder {
            display: none;
        }

        .form-select option:hover,
        .form-select option:focus {
            background-color: green !important;
            color: white;
        }

        .status-indicator {
            width: 10px;
            height: 10px;
            border-radius: 20px;
        }

        .card-header {
            overflow-x: auto;
            white-space: nowrap;
        }

        .form-group {
            flex-shrink: 0;
        }

        .popover {
            background-color: #d9edff !important;
            color: #343434 !important;
            border-radius: 8px;
            border: none !important;
        }

        .popover-header {
            background-color: #d9edff !important;
            color: #343434 !important;
            border-bottom: none !important;
        }

        .popover-body {
            background-color: #d9edff !important;
            color: #343434 !important;
        }

        .popover.bs-popover-right>.popover-arrow::before {
            border-right-color: #d9edff !important;
        }

        .popover.bs-popover-right>.popover-arrow::after {
            border-right-color: #d9edff !important;
        }

        .settings-tooltip {
            position: relative;
            display: inline-block;
        }

        .settings-tooltip .tooltip-menu {
            display: none;
            position: absolute;
            top: 100%;
            right: 0;
            background-color: #fff;
            border-radius: 50px;
            box-shadow: -20px 20px 40px #00000029;
            z-index: 999;
            padding: 10px 20px;
            white-space: nowrap;
        }

        .settings-tooltip:hover .tooltip-menu {
            display: block;
        }

        .tooltip-menu a {
            text-decoration: none;
            color: #14141436;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .tooltip-menu a span {
            color: #000;
        }
    </style>
    @yield('style')
</head>
