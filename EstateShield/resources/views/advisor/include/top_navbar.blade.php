<nav class="navbar navbar-main navbar-expand-lg position-sticky top-1 px-0 mx-4 shadow-none border-radius-xl z-index-sticky"
    id="navbarBlur" data-scroll="true">
    <div class="container-fluid py-1 px-3">
        <div class="sidenav-toggler sidenav-toggler-inner d-xl-block d-none ">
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
            <ul class="navbar-nav  justify-content-end">
                <li class="nav-item dropdown pe-2 pt-2" onclick="readMessage()">
                    <a href="javascript:;" class="nav-link text-body p-0 position-relative" id="dropdownMenuButton"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="material-icons cursor-pointer" style="font-size: 30px; ">
                            notifications
                        </i>
                        @if (unreadNotifications() > 0)
                            <span
                                class="position-absolute top-5 start-100 translate-middle badge rounded-pill bg-danger border border-white small py-1 px-2 readClasss">
                                <span class="small">{{ unreadNotifications() }}</span>
                                <span class="visually-hidden">unread notifications</span>
                            </span>
                        @endif
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end p-2 me-sm-n4" aria-labelledby="dropdownMenuButton" style="max-height: 350px !important;overflow: auto;" >
                        @forelse (notifications() as $notification)
                            @php

                                $relatedModel = $notification->notificationable_type;
                                $route = 'javascript:;';

                                if ($relatedModel == 'App\Models\ClientCase') {
                                    $route = route('advisor.ckanban.case', [
                                        $notification->notificationable_id,
                                        $notification->stage ?? '1',
                                    ]);
                                } elseif ($relatedModel == 'App\Models\Task') {
                                    $route = route('my.task');
                                }
                            @endphp
                            <li
                                class="mb-2 {{ $notification->is_read == 0 ? 'bg-gradient-faded-light-vertical opacity-7' : '' }}">

                                <a class="dropdown-item border-radius-md" href="{{ $route }}">
                                    <div class="d-flex align-items-center py-1">
                                        {{-- <span class="material-icons">email</span> --}}
                                        <div class="ms-2">
                                            <h6 class="text-sm font-weight-normal my-auto ">
                                                {{ $notification->message ?? '' }}
                                            </h6>
                                        </div>
                                    </div>
                                </a>
                            </li>
                        @empty
                            <li class="mb-2">
                                <a class="dropdown-item border-radius-md" href="javascript:;">
                                    <div class="d-flex align-items-center py-1">
                                        <div class="ms-2">
                                            <h6 class="text-sm font-weight-normal my-auto">
                                                Notifications not found
                                            </h6>
                                        </div>
                                    </div>
                                </a>
                            </li>
                        @endforelse
                    </ul>
                </li>
                <li class="nav-item dropdown pe-2 pt-2">
                    <a href="javascript:;" class="nav-link text-body p-0 position-relative" id="dropdownMenuButton"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        @if (Auth::user()->image)
                            <img src="{{ Auth::user()->image }}" class="avatar avatar_custom" alt="profile">
                        @else
                            <img src="{{ asset('/backend/assets/img/default_icon.png') }}" class="avatar avatar_custom">
                        @endif
                        <span class="nav-link-text ms-2 ps-1">{{ Auth::user()->full_name }}
                            {{ Auth::user()->last_name }}</span>

                    </a>
                    <ul class="dropdown-menu dropdown-menu-end p-2 me-sm-n4" aria-labelledby="dropdownMenuButton">
                        <li class="mb-2">
                            <a class="dropdown-item border-radius-md" href="{{ route('adsetting.index') }}">
                                <div class="d-flex align-items-center py-1">
                                    <span class="material-symbols-outlined">
                                        settings
                                    </span>
                                    <div class="ms-2">
                                        <h6 class="text-sm font-weight-normal my-auto">
                                            Setting
                                        </h6>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <li class="mb-2">
                            <a class="dropdown-item border-radius-md" href="{{ route('logout') }}"
                                onclick="event.preventDefault();
                      document.getElementById('form_id').submit();">
                                <div class="d-flex align-items-center py-1">
                                    <span class="material-icons">logout</span>
                                    <div class="ms-2">
                                        <h6 class="text-sm font-weight-normal my-auto">
                                            Logout
                                        </h6>
                                    </div>
                                </div>
                            </a>
                            <form id="form_id" method="POST" action="{{ route('logout') }}">
                                @csrf
                                <!-- Form fields here -->
                            </form>
                        </li>
                    </ul>
                    {{-- <a href="#" class="nav-link text-body p-0 position-relative" role="button">
                        @if (Auth::user()->image)
                            <img src="" class="avatar avatar_custom" alt="profile">
                        @else
                            <img src="{{ asset('/backend/assets/img/default_icon.png') }}" class="avatar avatar_custom">
                        @endif

                    </a> --}}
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
            </ul>
        </div>
    </div>
</nav>

<script>
    function readMessage() {

        $.ajax({
            url: "{{ route('common.read.message') }}",
            type: "GET",
            success: function(data) {
                $('.readClasss').addClass('d-none');
            }
        });
    }

    const iconNavbarSidenav = document.getElementById('iconNavbarSidenav');
const iconSidenav = document.getElementById('iconSidenav');
const sidenav = document.getElementById('sidenav-main');
let body = document.getElementsByTagName('body')[0];
let className = 'g-sidenav-pinned';

if (iconNavbarSidenav) {
  iconNavbarSidenav.addEventListener("click", toggleSidenav);
}

if (iconSidenav) {
  iconSidenav.addEventListener("click", toggleSidenav);
}

function toggleSidenav() {
  if (body.classList.contains(className)) {
    body.classList.remove(className);
    setTimeout(function() {
      sidenav.classList.remove('bg-white');
    }, 100);
    sidenav.classList.remove('bg-transparent');

  } else {
    body.classList.add(className);
    sidenav.classList.remove('bg-transparent');
    iconSidenav.classList.remove('d-none');
  }
}
</script>
