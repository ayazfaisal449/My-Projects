<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('portal/assets/img/favicon.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('portal/assets/img/favicon.png') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <title>@yield('title') | @yield('type') - {{config('app.name')}} </title>
    <link href="{{ asset('portal/assets/css/nucleo-icons.css') }}" rel="stylesheet"/>
    <link href="{{ asset('portal/assets/css/nucleo-svg.css') }}" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet"/>
    {{--<script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>--}}
    <link id="pagestyle" href="{{ asset('portal/assets/css/soft-ui-dashboard.css?v=1.1.1') }}" rel="stylesheet"/>
    <script defer data-site="YOUR_DOMAIN_HERE" src="https://api.nepcha.com/js/nepcha-analytics.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="{{ asset('portal/assets/css/style.css') }}"/>
    <style>
        .card-header {
            background-color: transparent !important;
        }

        .invalid-feedback {
            font-size: 12px !important;
        }
        .card {
            box-shadow: 0 4px 25px 1px rgb(0 0 0 / 5%), 0 1px 2px 1px rgb(0 0 0 / 6%);
        }
    </style>
    @yield('style')
</head>
