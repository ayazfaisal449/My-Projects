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
    @if (empty($subItems))
        <a class="nav-link {{ request()->routeIs($activePattern) ? 'active' : '' }}" href="{{ route($route) }}">
            <div
                class="icon icon-sm border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                <img src="{{ request()->routeIs($activePattern) ? asset($iconActive) : asset($iconInactive) }}" />
            </div>
            <span class="nav-link-text ms-1">{{ $text }}</span>
        </a>
    @else
        <div class="d-flex justify-content-between align-items-center nav-link {{ request()->routeIs($activePattern) ? 'active' : '' }}"
            style="margin: 0;padding-left: 0;">
            <div class="d-flex ms-4">
                <div
                    class="icon icon-sm shadow-sm border-radius-md bg-gradient-light text-center d-flex align-items-center justify-content-center me-2">
                    <img src="{{ request()->routeIs($activePattern) ? asset($iconActive) : asset($iconInactive) }}" />
                </div>
                <span class="ms-1 text-center font-weight-normal my-2"
                    style="color: #27272aa8;font-size: 0.75rem; cursor:pointer;"
                    onclick="event.stopPropagation(); location.href='{{ route($route) }}';">
                    <a href="{{ route($route) }}"
                        style="color: #27272aa8;font-size: 0.75rem;font-weight: 500;">{{ $text }}</a>
                </span>
            </div>

            <a data-bs-toggle="collapse" href="#{{ $collapseId }}" class="nav-link"
                aria-controls="{{ $collapseId }}" role="button" aria-expanded="false">
                {{-- <i class="fas fa-chevron-down"></i> --}}
            </a>
        </div>

        <div class="collapse {{ request()->routeIs($activePattern) ? 'show' : '' }}" id="{{ $collapseId }}">
            <ul class="nav ms-4 ps-4">
                @foreach ($subItems as $subItem)
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs($subItem['active_pattern'] ?? $subItem['route']) ? 'active' : '' }}"
                            href="{{ route($subItem['route']) }}">
                            <span class="sidenav-mini-icon">{{ $subItem['mini'] ?? '' }}</span>
                            <span class="sidenav-normal">{{ $subItem['text'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
</li>
