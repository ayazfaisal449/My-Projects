
<!DOCTYPE html>
<html lang="en">

<head>
    @include('admin.include.header')
    <title>  MyEstateShield – USVI Wills & Trusts</title>
    @yield('style')
</head>

<body class="g-sidenav-show  bg-white-200">
   <!--Side Navbar -->
  @include('admin.include.side_navbar')
   <!-- End Side Navbar -->
  <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
    <!--Top Navbar -->
    @include('admin.include.top_navbar')
    <!-- End Top Navbar -->
    <!-- Content -->
@yield('content')
  </main>
{{-- @include('admin.include.side_plugin') --}}
 @include('admin.include.footer')
 @include('admin.include.scripts')
 @yield('script')
</body>

</html>
