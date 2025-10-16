<nav class="navbar navbar-main navbar-expand-lg position-sticky position-fixed shadow-none z-index-sticky" id="navbarBlur"
    data-scroll="true" style="background-color: #fff;">
    <div class="container-fluid py-1 px-3">
        @yield('breadcrumb')
        <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
            <div class="ms-md-auto pe-md-3 d-flex align-items-center">
            </div>
            <ul class="navbar-nav justify-content-end">

                <li class="nav-item dropdown pe-2 d-flex align-items-center">
                    <a href="javascript:" class="nav-link text-body" id="notificationDropdown" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <img src="{{ asset('portal/assets/img/bell.svg') }}" class="cursor-pointer" alt="icon" />
                        <span
                            class="position-absolute translate-middle badge rounded-pill bg-danger border border-white">
                            <span class="large"
                                id="unreadCount">{{ auth()->user()->unreadNotifications()->count() }}</span>
                            <span class="visually-hidden">unread notifications</span>
                        </span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end px-2 py-3 me-sm-n4" 
                        aria-labelledby="notificationDropdown" style="width: 350px; max-height: 500px;">
                        <div class="p-2 mb-1">
                            <h6 class="d-flex align-items-center">
                                <i class="fas fa-bell me-2"></i>Notifications
                                <span class="material-symbols-outlined text-success ms-auto" onclick="markAllAsRead()"
                                    style="cursor: pointer;" title="Mark all as read">done_all</span>
                            </h6>
                            <p class="mb-1 text-sm">
                                <span id="dropdownUnreadCount">{{ auth()->user()->unreadNotifications()->count() }}</span>
                                unread notifications
                            </p>
                        </div>
                        <hr class="horizontal dark" />

                        <!-- Notification List with Scroller -->
                        <div id="notificationList" style="max-height: 300px; overflow-y: auto;">
                            @if (auth()->user()->unreadNotifications()->count() > 0)
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-primary">UNREAD</span>
                                    <small class="text-muted">{{ auth()->user()->unreadNotifications()->count() }} notifications</small>
                                </div>
                                @foreach (auth()->user()->unreadNotifications()->latest()->take(10)->get() as $notification)
                                    <li class="mb-2">
                                        <a class="dropdown-item border-radius-md unread-notification"
                                            href="{{ $notification->data['url'] ?? 'javascript:;' }}"
                                            onclick="markAsRead('{{ $notification->id }}')">
                                            <div class="d-flex py-2">
                                                <div class="my-auto">
                                                    <div class="avatar avatar-sm rounded-circle bg-primary d-flex align-items-center justify-content-center">
                                                        <i class="fas fa-bell text-white" style="font-size: 12px;"></i>
                                                    </div>
                                                </div>
                                                <div class="d-flex flex-column justify-content-center ms-2" style="flex: 1;">
                                                    <h6 class="text-sm font-weight-normal mb-1 text-dark">
                                                        {{ $notification->message }}
                                                    </h6>
                                                    <p class="text-xs text-secondary mb-0">
                                                        <i class="fa fa-clock me-1"></i>
                                                        {{ $notification->created_at->diffForHumans() }}
                                                    </p>
                                                </div>
                                                <div class="my-auto">
                                                    <div class="badge bg-danger rounded-circle" style="width: 8px; height: 8px;"></div>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                @endforeach
                                
                                <!-- View All Notifications Link -->
                                <div class="text-center mt-3">
                                    <a href="{{ route('admin.notifications.all') }}" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-list me-1"></i>View All Notifications
                                    </a>
                                </div>
                            @else
                                <li class="mb-2">
                                    <a class="dropdown-item border-radius-md" href="javascript:;">
                                        <div class="d-flex py-3">
                                            <div class="d-flex flex-column justify-content-center w-100 text-center">
                                                <i class="fas fa-bell-slash text-muted mb-2" style="font-size: 24px;"></i>
                                                <h6 class="text-sm font-weight-normal mb-1 text-muted">
                                                    No unread notifications
                                                </h6>
                                                <small class="text-muted">You're all caught up!</small>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                            @endif
                        </div>

                        <hr class="horizontal dark" />
                        {{-- <a href="{{ route('notifications.listing') }}"
                            class="text-info font-weight-bold mb-0 text-sm text-center d-block">
                            View All Notifications
                        </a> --}}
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
                <li class="nav-item d-flex align-items-center  d-block">
                    <a href="#" class="nav-link  w-100">
                        <img src="{{ auth()->user()?->getUserPic() ?? '' }}" alt="user-image"
                            class="avatar avatar-md rounded-circle profile-image-show" />
                        <span
                            class="d-sm-inline text-dark font-weight-bold ms-2 d-none">{{ auth()->user()?->full_name ?? '' }}</span>
                    </a>
                </li>
                <li class="nav-item d-flex align-items-center me-3  d-block">
                    <a href="#" class="nav-link" id="dropdownMenuButton" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <i class="fa fa-angle-down" aria-hidden="true"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end px-2 py-3 me-sm-3 mt-n1"
                        aria-labelledby="dropdownMenuButton">
                        <li class="mb-2">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item border-radius-md d-flex py-1">
                                    <div class="my-auto">
                                        <i class="fa fa-sign-out" aria-hidden="true"></i>
                                    </div>
                                    <div class="d-flex flex-column justify-content-center">
                                        <h6 class="text-sm font-weight-normal ms-3 mb-1">
                                            <span class="font-weight-bold">Logout</span>
                                        </h6>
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
