<!DOCTYPE html>
<html lang="en">
<head>
@include('frontend-web.layouts.includes.header')
<title>MyEstateShield – USVI Wills & Trusts</title>
@yield('style')
</head>
<body data-plugin-scroll-spy data-plugin-options="{'target': '#header'}">
	<div class="body">
		@include('frontend-web.layouts.includes.top-nav')
	@yield('content')	
</div>
	@include('frontend-web.layouts.includes.footer')
    @include('frontend-web.layouts.includes.scripts')
    @yield('script')
</body>
</html>