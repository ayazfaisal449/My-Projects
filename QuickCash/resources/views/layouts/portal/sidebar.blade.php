@auth
    @if (auth()->user()->hasRole('admin'))
        @include('partials.sidebar.admin')
    @elseif (auth()->user()->hasRole('client'))
        @include('partials.sidebar.client')
    @endif
@endauth
