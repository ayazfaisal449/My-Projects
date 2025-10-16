
<!DOCTYPE html>
<html lang="en">

<head>
    @include('case-manager.include.header')
    <title>MyEstateShield – USVI Wills & Trusts</title>
    @yield('style')
</head>

<body class="g-sidenav-show  bg-white-200">
   <!--Side Navbar -->
  @include('case-manager.include.side_navbar')
   <!-- End Side Navbar -->
  <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
    <!--Top Navbar -->
    @include('case-manager.include.top_navbar')
    <!-- End Top Navbar -->
    <!-- Content -->
@yield('content')
  </main>
{{-- @include('case-manager.include.side_plugin') --}}
 @include('case-manager.include.footer')
 @include('case-manager.include.scripts')
 @yield('script')
</body>

</html>
