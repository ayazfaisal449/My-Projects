@auth
    @php
        $currentRoute = \Illuminate\Support\Facades\Route::currentRouteName();
    @endphp
    @if (auth()->user()->type === 'Admin')
        @include('partials.sidebar.admin')
    @elseif(auth()->user()->type === 'Owner')
        @include('partials.sidebar.owner')
    @elseif(auth()->user()->type === 'Pharmacy')
        @include('partials.sidebar.pharmacy')
    @elseif(auth()->user()->type === 'Patient')
        @include('partials.sidebar.patient')
    @elseif(auth()->user()->type === 'Doctor' ||
            (auth()->user()->type === 'Nurse' || auth()->user()->addedBy->type == 'Doctor'))
        @include('partials.sidebar.doctor')
    @elseif(auth()->user()->type === 'Hospital' ||
            (auth()->user()->type === 'Nurse' || auth()->user()->addedBy->type == 'Hospital'))
        @include('partials.sidebar.hospital')
    @endif

@endauth
