
<!DOCTYPE html>
<html lang="en">

<head>
    @include('advisor.include.header')
    <title>  MyEstateShield – USVI Wills & Trusts</title>
    @yield('style')
</head>

<body class="g-sidenav-show  bg-white-200">
   <!--Side Navbar -->
  @include('advisor.include.side_navbar')
   <!-- End Side Navbar -->
  <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
    <!--Top Navbar -->
    @include('advisor.include.top_navbar')
    <!-- End Top Navbar -->
    <!-- Content -->
@yield('content')
  </main>
{{-- @include('advisor.include.side_plugin') --}}
 @include('advisor.include.footer')
 @include('advisor.include.scripts')
 @yield('script')
</body>

</html>
