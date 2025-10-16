<style>
    .unread-notification {
        background-color: #f8f9fa;
        border-left: 3px solid #5e72e4;
    }

    .unread-notification h6 {
        font-weight: 600 !important;
    }
</style>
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
                        aria-labelledby="notificationDropdown">
                        <div class="p-2 mb-1">
                            <h6 class="d-flex">Notifications
                                <span class="material-symbols-outlined text-sl ms-auto" onclick="markAllAsRead()"
                                    style="cursor: pointer;">done_all</span>
                            </h6>
                            <p class="mb-1">You have <span
                                    id="dropdownUnreadCount">{{ auth()->user()->unreadNotifications()->count() }}</span>
                                unread notifications</p>
                        </div>
                        <hr class="horizontal dark" />

                        <div id="notificationList">
                            @if (auth()->user()->notifications()->count() > 0)
                                <span class="my-1">NEW</span>
                                @foreach (auth()->user()->notifications()->latest()->take(4)->get() as $notification)
                                    <li class="mb-2">
                                        <a class="dropdown-item border-radius-md {{ $notification->status === 'sent' ? 'unread-notification' : '' }}"
                                            href="{{ $notification->data['url'] ?? 'javascript:;' }}"
                                            onclick="markAsRead('{{ $notification->id }}')">
                                            <div class="d-flex py-3">
                                                <div class="my-auto">
                                                    <img src="{{ auth()->user()?->getUserPic() ?? '' }}"
                                                        alt="user-image"
                                                        class="avatar avatar-md rounded-circle profile-image-show" />
                                                </div>
                                                <div class="d-flex flex-column justify-content-center">
                                                    <h6 class="text-sm font-weight-normal mb-1">
                                                        {{ $notification->message }}
                                                    </h6>
                                                    <p class="text-xs text-secondary mb-0">
                                                        <i class="fa fa-clock me-1"></i>
                                                        {{ $notification->created_at->diffForHumans() }}
                                                    </p>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                @endforeach
                            @else
                                <li class="mb-2">
                                    <a class="dropdown-item border-radius-md" href="javascript:;">
                                        <div class="d-flex py-3">
                                            <div class="d-flex flex-column justify-content-center w-100 text-center">
                                                <h6 class="text-sm font-weight-normal mb-1">
                                                    No notifications found
                                                </h6>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                            @endif
                        </div>

                        <hr class="horizontal dark" />
                        <a href="{{ route('notifications.listing') }}"
                            class="text-info font-weight-bold mb-0 text-sm text-center d-block">
                            View All Notifications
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
