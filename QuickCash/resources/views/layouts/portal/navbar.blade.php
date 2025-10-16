<!-- Navbar -->
<nav class="navbar navbar-main navbar-expand-lg position-sticky position-fixed shadow-none z-index-sticky" id="navbarBlur"
    data-scroll="true">
    <div class="container-fluid py-1 px-3">

        @yield('breadcrumb')
        <div class="sidenav-toggler sidenav-toggler-inner d-xl-block d-none mx-6 ">
            <a href="javascript:;" class="nav-link text-body p-0">
                <div class="sidenav-toggler-inner">
                    <i class="sidenav-toggler-line"></i>
                    <i class="sidenav-toggler-line"></i>
                    <i class="sidenav-toggler-line"></i>
                </div>
            </a>
        </div>
        <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
            <div class="ms-md-auto pe-md-3 d-flex align-items-center">

            </div>
            <ul class="navbar-nav justify-content-end">

                <li class="nav-item dropdown pe-2 d-flex align-items-center">
                    <a href="javascript:;" class="nav-link text-body" id="dropdownMenuButton" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <i class="fa fa-bell text-lg cursor-pointer" aria-hidden="true"></i>
                        @if (auth()->user()->unreadNotifications->count() > 0)
                            <span
                                class="position-absolute translate-middle badge rounded-pill bg-danger border border-white">
                                {{ auth()->user()->unreadNotifications->count() }}
                                <span class="visually-hidden">unread notifications</span>
                            </span>
                        @endif
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end px-2 py-3 me-sm-n4" aria-labelledby="dropdownMenuButton"
                        style="margin-inline: 10px; width: min(350px, 90vw); max-height: 400px; overflow-y: auto;">
                        <div class="px-2 pt-2 mb-0 pb-0">
                            <div class="d-flex justify-content-between mb-0 pb-0">
                                <h6 class="d-flex text-lg mb-0 pb-0" style="color: #39406E;">Notifications</h6>
                                <a href="javascript:void(0)" onclick="markAllNotificationsAsRead()" class="text-sm">
                                    <i class="fa-solid fa-check-double" style="color: #39406E;"></i>
                                </a>
                            </div>
                            <p class="mt-0 pt-0 text-sm">You have {{ auth()->user()->unreadNotifications->count() }}
                                unread notifications</p>
                        </div>
                        <hr class="horizontal dark my-0 py-0" />

                        @forelse(auth()->user()->notifications->take(5) as $notification)
                            <li class="mb-1 @if ($notification->unread()) bg-light @endif">
                                <a class="dropdown-item border-radius-md"
                                    href="{{ $notification->data['action_url'] ?? '#' }}"
                                    onclick="markNotificationAsRead('{{ $notification->id }}')">
                                    <div class="d-flex py-2">
                                        <div
                                            class="avatar avatar-md bg-light me-3 align-items-center text-center rounded-circle my-auto">
                                            @if (Str::contains($notification->type, 'BrokerConnection'))
                                                @if (isset($notification->data['status']) && $notification->data['status'] === 'approved')
                                                    <i class="fas fa-handshake text-success"></i>
                                                @else
                                                    <i class="fas fa-handshake text-danger"></i>
                                                @endif
                                            @elseif(Str::contains($notification->type, 'Invoice'))
                                                @if (isset($notification->data['status']) && $notification->data['status'] === 'approved')
                                                    <i class="fas fa-file-invoice text-primary"></i>
                                                @elseif(isset($notification->data['status']) && $notification->data['status'] === 'advance_paid')
                                                    <i class="fas fa-money-bill-wave text-success"></i>
                                                @else
                                                    <i class="fas fa-receipt text-info"></i>
                                                @endif
                                            @else
                                                <img
                                                    src="{{ asset('portal/assets/images/background-' . (($loop->index % 4) + 1) . '.png') }}" />
                                            @endif
                                        </div>
                                        <div class="d-flex flex-column justify-content-center"
                                            style="overflow: hidden;">
                                            <h6 class="text-sm font-weight-normal mb-1 text-truncate">
                                                {{ $notification->data['message'] }}
                                                @isset($notification->data['amount'])
                                                    <span
                                                        class="badge bg-success ms-2">${{ number_format($notification->data['amount'], 2) }}</span>
                                                @endisset
                                            </h6>
                                            <p class="text-xs text-secondary mb-0">
                                                <i class="fa fa-clock me-1"></i>
                                                {{ $notification->data['time'] ?? $notification->created_at->diffForHumans() }}
                                                @if (isset($notification->data['status']) &&
                                                        $notification->data['status'] === 'rejected' &&
                                                        isset($notification->data['reason']))
                                                    <span class="text-danger d-block mt-1">
                                                        <i class="fas fa-info-circle me-1"></i>
                                                        {{ $notification->data['reason'] }}
                                                    </span>
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </a>
                            </li>
                        @empty
                            <li class="mb-1">
                                <div class="dropdown-item border-radius-md">
                                    <div class="d-flex py-2">
                                        <div class="d-flex flex-column justify-content-center">
                                            <h6 class="text-sm font-weight-normal mb-1">
                                                No notifications yet
                                            </h6>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        @endforelse

                        <hr class="horizontal dark my-1" />
                        <a href="{{ route('notifications.index') }}">
                            <p class="font-weight-bold text-sm text-center text-decoration-underline"
                                style="color: #0000EE;">
                                View All
                            </p>
                        </a>
                    </ul>
                </li>
                <li class="nav-item d-xl-none ps-3 d-flex align-items-center">
                    <a href="javascript:;" class="nav-link text-body p-0" id="iconNavbarSidenav">
                        <div class="sidenav-toggler-inner">
                            <i class="sidenav-toggler-line"></i>
                            <i class="sidenav-toggler-line"></i>
                            <i class="sidenav-toggler-line"></i>
                        </div>
                    </a>
                </li>

                <li class="nav-item dropdown d-flex align-items-center">
                    <a href="#" class="nav-link w-100" id="profileDropdown" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <div class="avatar avatar-md bg-light align-items-center text-center rounded-circle">
                            <img src="{{ auth()->user()->getUserPic() }}" class="img-fluid rounded-circle"
                                style="object-fit: cover; width: 100%; height: 100%;" />
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end px-2 me-sm-3 mt-1 custom-dropdown-position"
                        style="border-radius: 5px;" aria-labelledby="profileDropdown">
                        <li class="mb-2">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item ">
                                    <div class="d-flex align-items-center">
                                        <img src="{{ asset('portal/assets/images/logout-icon.png') }}" class="me-2"
                                            alt="Logout Icon">
                                        <span>Logout</span>
                                    </div>

                                </button>
                            </form>
                        </li>
                    </ul>
                </li>

            </ul>
        </div>
    </div>
</nav>

<!-- End Navbar -->
