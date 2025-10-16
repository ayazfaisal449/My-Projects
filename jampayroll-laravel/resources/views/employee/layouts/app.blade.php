<!DOCTYPE html>
<html lang="en">

@include('admin.partials.head')

<body class="g-sidenav-show bg-gray-200 g-sidenav-pinned">
    @include('employee.partials.sidenav')
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ps ps--active-y">
        @include('employee.partials.navbar')
        <div class="mx-4 px-1">
            <h6 class="mb-1">@yield('page_heading')</h6>
            <div class="row">
            <div class="col-6">
                <p class="font-weight-normal mb-0">@yield('current_page_heading')</p>
            </div>
            <div class="col-6 px-4">
                @yield('add_on_crumbs')
            </div>    
            </div>
          </div>
        @section('content')
        @show
    </main>
    @include('admin.partials.footer')
</body>

</html>
