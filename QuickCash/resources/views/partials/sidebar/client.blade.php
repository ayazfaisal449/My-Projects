@php
    $user = auth()->user();
    $menuItems = config('sidebar.client');
    if ($user->hasRole('client') && $user->status === 'pending') {
        $menuItems = collect($menuItems)
            ->filter(function ($item) {
                return $item['route'] === 'client.profile.view';
            })
            ->values()
            ->toArray();
    }
@endphp

<x-sidebar.wrapper userType="client">
    @foreach ($menuItems as $item)
        <x-sidebar.nav-item :route="$item['route']" :activePattern="$item['active_pattern']" :iconActive="$item['icon_active']" :iconInactive="$item['icon_inactive']" :text="$item['text']" />
    @endforeach
</x-sidebar.wrapper>
