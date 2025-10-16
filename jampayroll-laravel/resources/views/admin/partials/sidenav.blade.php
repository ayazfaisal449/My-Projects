<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3 ps ps--active-y bg-white z-index-sticky-small" id="sidenav-main">
    <div class="sidenav-header text-center">
        <i class="fas fa-times p-3 cursor-pointer text-white opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
        <a class="text-center m-0 h-100" href="{{ route('dashboard') }}">
            <img src="{{ asset('assets/img/small-logos/logo.png') }}" style="height: 82%; width: 48%;" class="my-2 shrink_width" alt="main_logo" />
        </a>
    </div>

    <hr class="offset-1 horizontal success mt-0 mb-2 w-80" />
    <div class="collapse navbar-collapse w-auto h-auto" id="sidenav-collapse-main">
        <ul class="navbar-nav">
            <li class="nav-item mb-1 mt-0 w-80 mx-3">
                <a href="{{ url('/dashboard') }}" class="nav-link text-success d-flex align-items-center">
                    <img src="{{ getProfileImage() }}" class="avatar me-2" alt="Profile" />
                    <span class="nav-link-text fw-bolder">{{ getFullName() }}</span>
                </a>
            </li>
            <hr class="offset-1 horizontal success mt-0 w-80" />
            @if (isAdmin() || getRole()->hasAnyPermission(['dashboard_full']))
                <li class="nav-item">
                    <a href="{{ url('/dashboard') }}" class="nav-link {{ request()->segment(1) == 'dashboard' ? 'active' : 'text-dark' }}">
                        <i class="material-icons-round opacity-10">dashboard</i>
                        <span class="nav-link-text ms-2 ps-1">Dashboard</span>
                    </a>
                </li>
            @endif
            @if (isAdmin() || getRole()->hasAnyPermission(['payroll_full','report_full']))
            <li class="nav-item mt-3">
                <a class="nav-link  {{request()->is('payroll-management*') == 'payroll' ? 'active' : 'text-dark'}}" href="{{ route('payroll-processor.schedule-list.index') }}">
                    <span class="material-icons-round opacity-10">
                        receipt_long
                    </span>
                    <span class="nav-link-text ms-2 ps-1">Payroll Management</span>
                </a>
            </li>
            @endif
            @if (isAdmin() || getRole()->hasAnyPermission(['employee_full','timeoff_full','performance_full']))
            <li class="nav-item mt-3">
                <a class="nav-link  {{ request()->is('employee-management*') ? 'active' : 'text-dark'}}" href="{{ route('emp.lists') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="23.76" height="24.367" viewBox="0 0 23.76 24.367">
                        <g id="Employee_Management" data-name="Employee Management" transform="translate(-3.696)">
                            <path
                                id="Path_15824"
                                data-name="Path 15824"
                                d="M14.811,139.992v-4.754a3.091,3.091,0,0,0-2.116-2.936l-.874-.268a.693.693,0,0,0-.855.425l-.959,2.632s-.332-1.461-.343-1.488l.574-.995a.449.449,0,0,0-.388-.673H8.658a.449.449,0,0,0-.388.673l.574.995c-.012.026-.344,1.488-.344,1.488l-.959-2.632a.693.693,0,0,0-.855-.425l-.874.268A3.091,3.091,0,0,0,3.7,135.238v4.754a.693.693,0,0,0,.693.693h9.728A.693.693,0,0,0,14.811,139.992ZM5.083,139.3v-4.061a1.706,1.706,0,0,1,1.161-1.618l.22-.068L8.558,139.3Zm8.342,0H9.949l2.095-5.747.22.068a1.706,1.706,0,0,1,1.161,1.618Z"
                                transform="translate(0 -121.111)"
                                fill="#666"
                            />
                            <path
                                id="Path_15825"
                                data-name="Path 15825"
                                d="M36.465,55.026A3.125,3.125,0,1,0,33.34,51.9,3.129,3.129,0,0,0,36.465,55.026Zm0-4.864A1.739,1.739,0,1,1,34.727,51.9,1.741,1.741,0,0,1,36.465,50.162Z"
                                transform="translate(-27.212 -44.773)"
                                fill="#666"
                            />
                            <path
                                id="Path_15826"
                                data-name="Path 15826"
                                d="M166.828,132.3l-.874-.268a.693.693,0,0,0-.855.425l-.959,2.632s-.332-1.461-.344-1.488l.574-.995a.449.449,0,0,0-.388-.673h-1.191a.449.449,0,0,0-.388.673l.574.995c-.012.026-.344,1.488-.344,1.488l-.959-2.632a.693.693,0,0,0-.855-.425l-.874.268a3.091,3.091,0,0,0-2.116,2.936v4.754a.693.693,0,0,0,.693.693h9.728a.693.693,0,0,0,.693-.693v-4.754A3.091,3.091,0,0,0,166.828,132.3Zm-7.612,7v-4.061a1.706,1.706,0,0,1,1.161-1.618l.22-.068,2.095,5.747Zm8.342,0h-3.476l2.095-5.747.22.068a1.706,1.706,0,0,1,1.161,1.618V139.3Z"
                                transform="translate(-141.487 -121.111)"
                                fill="#666"
                            />
                            <path
                                id="Path_15827"
                                data-name="Path 15827"
                                d="M187.474,51.9a3.125,3.125,0,1,0,3.125-3.125A3.129,3.129,0,0,0,187.474,51.9Zm3.125-1.739a1.739,1.739,0,1,1-1.739,1.739A1.741,1.741,0,0,1,190.6,50.162Z"
                                transform="translate(-168.7 -44.773)"
                                fill="#666"
                            />
                            <path
                                id="Path_15828"
                                data-name="Path 15828"
                                d="M90.37,3.219a.612.612,0,0,0,.857-.115,4.77,4.77,0,0,1,6.7-.9.612.612,0,0,0,.177,1.2h1.346a.612.612,0,0,0,.612-.612V1.448a.611.611,0,0,0-1.218-.076,6,6,0,0,0-8.586.99A.612.612,0,0,0,90.37,3.219Z"
                                transform="translate(-79.342)"
                                fill="#666"
                            />
                            <path
                                id="Path_15829"
                                data-name="Path 15829"
                                d="M99.819,255.682a.612.612,0,0,0-.857.115,4.77,4.77,0,0,1-6.7.9.612.612,0,0,0-.177-1.2H90.742a.612.612,0,0,0-.612.612v1.346a.611.611,0,0,0,1.218.076,6,6,0,0,0,8.586-.99A.612.612,0,0,0,99.819,255.682Z"
                                transform="translate(-79.343 -234.533)"
                                fill="#666"
                            />
                        </g>
                    </svg>
                    <span class="nav-link-text ms-2 ps-1">Employee Management</span>
                </a>
            </li>
            @endif
            @if (isAdmin() || getRole()->hasAnyPermission(['recruitment_full']))
            <li class="nav-item mt-3">
                <a class="nav-link {{ request()->is('recruitment-onboarding/*') ? 'active' : 'text-dark'}}" href="{{ route('recruitment-onboarding.job-posting.lists') }}">
                    <span class="material-icons-round opacity-10">
                        person_add
                    </span>
                    <span class="nav-link-text ms-2 ps-1">Recruitment & Onboarding</span>
                </a>
            </li>
            @endif
            @if (isAdmin() || getRole()->hasAnyPermission(['settings_full']))
            <li class="nav-item mt-3">
                <a class="nav-link  {{request()->segment(1) == 'settings' ? 'active' : 'text-dark'}}" href="{{ route('details') }}  ">

                    <span class="material-icons-round opacity-10">
                        settings
                    </span>
                    <span class="nav-link-text ms-2 ps-1">Settings</span>
                </a>
            </li>
            @endif
        </ul>
    </div>
</aside>
