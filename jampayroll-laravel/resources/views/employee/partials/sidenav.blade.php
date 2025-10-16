<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3 ps ps--active-y bg-white z-index-sticky-small" id="sidenav-main">
    <div class="sidenav-header text-center">
        <i class="fas fa-times p-3 cursor-pointer text-white opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
        <a class="text-center m-0 h-100" href="{{route('employee.dashboard')}}">
            <img src="{{ asset('assets/img/small-logos/logo.png') }}" style="height: 82%; width: 48%;" class="my-2 shrink_width" alt="main_logo" />
        </a>
    </div>
    <hr class="offset-1 horizontal success mt-0 mb-2 w-80" />
    <div class="collapse navbar-collapse w-auto h-auto" id="sidenav-collapse-main">
        <ul class="navbar-nav">
            <li class="nav-item mb-1 mt-0 w-80 mx-3">
                <a href="" class="nav-link text-success">
                    <img src="{{ getProfileImage() }}" class="avatar" />
                    <span class="nav-link-text fw-bolder ms-2 ps-1">{{ getFullName() }}</span>
                </a>
            </li>
            <hr class="offset-1 horizontal success mt-0 w-80" />
            <li class="nav-item">
                <a href="{{route('employee.dashboard')}}" class="nav-link {{ request()->route()->named('employee.dashboard') || request()->route()->named('employee.attendance') ? 'active' : 'text-dark'}}">
                    <i class="material-icons-round opacity-10">dashboard</i>
                    <span class="nav-link-text ms-2 ps-1">Dashboard</span>
                </a>
            </li>
            <li class="nav-item mt-3">
                <a href="{{ route('employee.payslips') }}" class="nav-link {{request()->segment(2) == 'payslips' ? 'active' : 'text-dark'}}">
                    <span class="material-icons-round opacity-10">
                        receipt_long
                    </span>
                    <span class="nav-link-text ms-2 ps-1">Payslips</span>
                </a>
            </li>
            <li class="nav-item mt-3">
                <a href="{{ route('employee.leave_requests.lists') }}" class="nav-link {{request()->is('employee/leave_requests*') ? 'active' : 'text-dark'}}">
                    <span class="material-symbols-outlined">
                        calendar_clock
                    </span>
                    <span class="nav-link-text ms-2 ps-1">Leave Requests</span>
                </a>
            </li>
            <li class="nav-item mt-3">
                <a href="{{ route('employee.performance.self_evaluation') }}" class="nav-link {{request()->segment(2) == 'performance' ? 'active' : 'text-dark'}}">
                    <span class="material-symbols-outlined">
                        co_present
                    </span>
                    <span class="nav-link-text ms-2 ps-1">Performance</span>
                </a>
            </li>
            <li class="nav-item mt-3">
                <a href="{{url('/employee/settings')}}" class="nav-link {{request()->segment(2) == 'settings' ? 'active' : 'text-dark'}}">
                    <span class="material-icons-round opacity-10">
                        settings
                    </span>
                    <span class="nav-link-text ms-2 ps-1">Settings</span>
                </a>
            </li>
        </ul>
    </div>
</aside>
