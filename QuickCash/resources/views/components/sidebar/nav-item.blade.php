@props([
    'route' => null,
    'subItems' => [],
    'activePattern',
    'iconActive',
    'iconInactive',
    'text',
    'collapseId' => null,
])
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs($activePattern) ? 'active' : '' }}" href="{{ route($route) }}">
        <div class="custom-icon-container">
            <img src="{{ request()->routeIs($activePattern) ? asset($iconActive) : asset($iconInactive) }}" />
        </div>
        <span class="nav-link-text ms-1">{{ $text }}</span>
    </a>
</li>
