<nav class="navbar navbar-main navbar-expand-lg position-sticky mt-3 top-1 px-0 mx-4 border-radius-xl z-index-sticky shadow-none mb-0 pb-0" id="navbarBlur" data-scroll="true">
    <div class="container-fluid py-1 px-3">
        <div class="sidenav-toggler sidenav-toggler-inner d-xl-block d-none">
            <a href="javascript:;" id="toggle_nav" class="nav-link p-0 text-body">
                <div class="sidenav-toggler-inner">
                    <i class="sidenav-toggler-line"></i>
                    <i class="sidenav-toggler-line"></i>
                    <i class="sidenav-toggler-line"></i>
                </div>
            </a>
        </div>
        <nav aria-label="breadcrumb" class="mx-3">
            {{-- <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
                <li class="breadcrumb-item text-sm text-dark active h5" aria-current="page">Employee Management</li>
            </ol> --}}
            <h6 class="mb-0">Company: {{ auth()->user()->associatedCompany->company ? auth()->user()->associatedCompany->company->company_name : '' }}</h6>
        </nav>
        <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
            <div class="ms-md-auto pe-md-3 d-flex align-items-center"></div>
            <ul class="navbar-nav justify-content-end">
                <li class="nav-item d-xl-none ps-3 d-flex align-items-center">
                    <a href="javascript:;" class="nav-link p-0 text-body" id="iconNavbarSidenav">
                        <div class="sidenav-toggler-inner">
                            <i class="sidenav-toggler-line"></i>
                            <i class="sidenav-toggler-line"></i>
                            <i class="sidenav-toggler-line"></i>
                        </div>
                    </a>
                </li>

                <li class="nav-item dropdown pe-2">
                    <a href="javascript:;" class="nav-link p-0 position-relative text-body" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="material-icons cursor-pointer">
                            notifications
                        </i>
                        <span class="position-absolute top-5 start-100 translate-middle badge rounded bg-danger border border-white small py-1 px-2">
                            {{-- <span class="small">11</span> --}} {{-- <span class="visually-hidden">unread notifications</span> --}}
                        </span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationDropdown" style="width: 300px;">
                        <li class="dropdown-header border-bottom">
                            <div class="row">
                                <div class="col-10">
                                    <h6 class="m-0">Notifications</h6>
                                    <small>You have 4 unread notifications</small>
                                </div>
                                <div class="col-2 col-2 p-2">
                                    <span class="material-icons-round opacity-10">
                                        done_all
                                    </span>
                                </div>
                            </div>
                        </li>

                        <li>
                            <div>
                                <nav>
                                    <div class="nav nav-tabs border-bottom-0" id="nav-tab" role="tablist">
                                        <button class="nav-link active" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-home" type="button" role="tab" aria-controls="nav-home" aria-selected="true">
                                            All
                                            <p class="badge badge-dark mb-0">22</p>
                                        </button>
                                        <button class="nav-link" id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-profile" type="button" role="tab" aria-controls="nav-profile" aria-selected="false">
                                            Unread
                                            <p class="badge badge-secondary mb-0">22</p>
                                        </button>
                                    </div>
                                </nav>
                                <div class="card my-2 border-radius-xs box-shadow-none">
                                    <table class="table table-borderless align-middle w-100">
                                        <tr class="border-bottom-1">
                                            <td class="text-center" style="width: 50px;">
                                                <img src="{{ asset('assets/img/team-2.jpg') }}" class="avatar avatar-sm" alt="" />
                                            </td>
                                            <td class="w-100">
                                                <table class="table-borderless m-0 p-0 w-100">
                                                    <tbody>
                                                        <tr>
                                                            <td class="text-start small fw-bold">Sadou Mokaté</td>
                                                            <td class="text-end text-muted small">5 unread notifications</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <div class="text-muted small w-100 text-wrap my-1">Payroll for the month of April is coming up on 30 April 2024.</div>
                                                <div class="d-flex justify-content-between">
                                                    <div class="text-muted small"><i class="fa fa-clock"></i> 27 April 2024</div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="border-bottom-1">
                                            <td class="text-center" style="width: 50px;">
                                                <img src="{{ asset('assets/img/team-3.jpg') }}" class="avatar avatar-sm" alt="" />
                                            </td>
                                            <td class="w-100">
                                                <table class="table-borderless m-0 p-0 w-100">
                                                    <tbody>
                                                        <tr>
                                                            <td class="text-start small fw-bold">Sadou Mokaté</td>
                                                            <td class="text-end text-muted small">5 unread notifications</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <div class="text-muted small w-100 text-wrap my-1">Lorem ipsum is a dummy text</div>
                                                <div class="d-flex justify-content-between">
                                                    <div class="text-muted small"><i class="fa fa-clock"></i> 07 Sep 2023</div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="border-bottom-1">
                                            <td class="text-center" style="width: 50px;">
                                                <img src="{{ asset('assets/img/team-5.jpg') }}" class="avatar avatar-sm" alt="" />
                                            </td>
                                            <td class="w-100">
                                                <div class="w-100">
                                                    <table class="table-borderless m-0 p-0 w-100">
                                                        <tbody>
                                                            <tr>
                                                                <td class="text-start small fw-bold">Sadou Mokaté</td>
                                                                <td class="text-end text-muted small">waiting</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="text-muted small w-100 text-wrap my-1">Lorem ipsum is a dummy text</div>
                                                <div class="d-flex justify-content-between">
                                                    <div class="text-muted small"><i class="fa fa-clock"></i> 07 Sep 2020</div>
                                                </div>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </li>
                        <li class="text-center border">
                            <a href="#" class="btn btn-link py-1 text-info mb-0 mt-2">View All</a>
                        </li>
                    </ul>
                </li>

                {{--
                <li class="nav-item">
                    <a href="../../pages/authentication/signin/illustration.html" class="nav-link p-0 position-relative text-body" target="_blank">
                        <i class="material-icons me-sm-1">
                            account_circle
                        </i>
                    </a>
                </li>
                --}}
                <li class="nav-item">
                    <a href="javascript:;" class="nav-link p-0 position-relative text-body" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="{{ getProfileImage() }}" class="avatar avatar-nxs mt-n1" alt="" />
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end mt-1" aria-labelledby="profileDropdown" style="width: 100px;">
                        <li class="dropdown-header">
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                            <a href="javascript:void(0)" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"> <i class="fa-solid fa-power-off text-info"></i> Logout </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
