<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('assets/img/apple-icon.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0, shrink-to-fit=no'
        name='viewport' />
    <title>
        @stack('title')
    </title>
    @include('client.includes.head')
    @yield('style')
</head>

<body>
    <div class="wrapper ">
        @include('client.includes.sidebar')
        <div class="main-panel">
            @include('client.includes.navbar')
            {{-- Content Start --}}
            @yield('content')
            {{-- Content End --}}
        </div>
    </div>


    @include('client.includes.foot')
    @yield('scripts')
</body>

</html>
