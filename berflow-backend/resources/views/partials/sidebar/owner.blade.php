@php
    $menuItems = config('sidebar.owner');
@endphp

<x-sidebar.wrapper userType="owner">
    @foreach ($menuItems as $item)
        <x-sidebar.nav-item :route="$item['route']" :activePattern="$item['active_pattern']" :iconActive="$item['icon_active']" :iconInactive="$item['icon_inactive']" :text="$item['text']" />
    @endforeach
</x-sidebar.wrapper>
