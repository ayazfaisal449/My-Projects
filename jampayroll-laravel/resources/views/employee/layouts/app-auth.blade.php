<!DOCTYPE html>
<html lang="en">

@include('admin.partials.head')

<body class="grey-background-auth">
    <div class="col-12 my-4 mx-5">
        <!-- Navbar -->
          <div class="container-fluid ps-2 pe-0">
            <a class="navbar-brand font-weight-bolder ms-lg-0 ms-3 " href="/">
                <img src="{{asset('assets\img\small-logos\logo.png')}}" alt="">
            </a>
          </div>
        <!-- End Navbar -->
      </div>
    @section('content')
    @show
 
  @include('admin.partials.footer')
</body>

</html>