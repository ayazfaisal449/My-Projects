
<!DOCTYPE html>
<html lang="en">

<head>
    @include('attorney.include.header')
    <title>MyEstateShield – USVI Wills & Trusts</title>
    @yield('style')
    <style>
        .swal-modal {
    width: 400px !important;
        }
        .swal-footer{
            text-align: center !important;
        }
        .swal-icon {
            width: 60px !important;
            height: 60px!important;
            border-width: 2px!important;
            margin: 10px auto!important;
            margin-top: 10px !important;

        }
        .swal-icon--warning__body {
            width: 3px !important;
            height: 34px !important;
        }
    </style>
</head>

<body class="g-sidenav-show  bg-white-200">
   <!--Side Navbar -->
  @include('attorney.include.side_navbar')
   <!-- End Side Navbar -->
  <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
    <!--Top Navbar -->
    @include('attorney.include.top_navbar')
    <!-- End Top Navbar -->
    <!-- Content -->
@yield('content')
  </main>
{{-- @include('attorney.include.side_plugin') --}}
 @include('attorney.include.footer')
 @include('attorney.include.scripts')
 @yield('script')
</body>

</html>
