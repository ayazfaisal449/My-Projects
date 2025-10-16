<!DOCTYPE html>
<html lang="en">
    @include('admin.partials.head')

    <body class="g-sidenav-show bg-gray-200 g-sidenav-pinned">
        @include('admin.partials.sidenav')
        <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ps ps--active-y overflow-y-auto">
            @include('admin.partials.navbar')
            <div class="mx-4 px-1">
                <h6 class="mb-0">@yield('page_heading')</h6>
                <p class="font-weight-normal bread-crumb-expection mb-0">Dashboard</p>
            </div>
            @section('content') @show
        </main>
        @include('admin.partials.footer')
    </body>
</html>
