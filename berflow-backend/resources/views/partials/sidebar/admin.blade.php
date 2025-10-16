@php
    $menuItems = config('sidebar.admin');
@endphp

<x-sidebar.wrapper userType="admin">
    @foreach ($menuItems as $item)
        <x-sidebar.nav-item :route="$item['route']" :activePattern="$item['active_pattern']" :iconActive="$item['icon_active']" :iconInactive="$item['icon_inactive']" :text="$item['text']" />
    @endforeach
</x-sidebar.wrapper>
