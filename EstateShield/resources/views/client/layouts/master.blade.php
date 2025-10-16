
<!DOCTYPE html>
<html lang="en">

<head>
    @include('client.include.header')
    <title>MyEstateShield – USVI Wills & Trusts</title>
    @yield('style')
</head>

<body class="g-sidenav-show  bg-white">
   <!--Side Navbar -->
  @include('client.include.side_navbar')
   <!-- End Side Navbar -->
  <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
    <!--Top Navbar -->
    @include('client.include.top_navbar')
    <!-- End Top Navbar -->
    <!-- Content -->
@yield('content')
  </main>
{{-- @include('client.include.side_plugin') --}}
 @include('client.include.footer')
 @include('client.include.scripts')
 @yield('script')
</body>

</html>
