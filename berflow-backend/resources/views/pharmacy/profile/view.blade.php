@extends('layouts.portal.master')
@section('title')
    Settings
@endsection
@section('type')
    Pharmacy
@endsection
@section('style')
    <style>
        .fc-event {
            border-radius: 30px !important;
            /* Rounded corners */
            padding: 5px 10px;
            /* Add some padding */
            font-size: 14px;
            /* Adjust font size */
            color: white;
            /* Text color */
            border: none;
            /* Remove borders */
        }

        .position-relative {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 15px;
            transform: translateY(-50%);
            cursor: pointer;
        }

        .nav.nav-pills {
            background: #f4f4f5;
            border-radius: 0.75rem;
            position: relative;
            width: fit-content;
        }

        .active-circle {
            position: absolute;
            margin-left: 45px;
        }

        .nav.nav-pills .nav-link.active {
            animation: 0.2s ease;
            border: 2px solid #AEB9FF;
            color: #1F36C7;
            background: transparent linear-gradient(180deg, #FFFFFF 0%, #FFFFFF 100%) 0% 0% no-repeat padding-box;
        }

        .nav.nav-pills .nav-link.active .nav-link1 {
            font-weight: 500;
            color: #1F36C7;
        }

        .material-symbols-outlined {
            font-variation-settings:
                'FILL' 1,
                'wght' 700,
                'GRAD' 0,
                'opsz' 24
        }


        /* Remove default card styles */
        .banner-container {
            position: relative;
            border-radius: 21px;
            overflow: hidden;
            height: 200px;
            /* Default height */
        }

        /* Background image */
        .banner-background {
            object-fit: cover;
            height: 100%;
        }

        /* Text and content styling */
        .banner-content {
            background: transparent;

            height: 100%;
            padding: 30px;
            z-index: 1;
        }

        .banner-content h4 {
            font-size: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .banner-container {
                height: 150px;
                /* Adjust height for smaller screens */
            }

            .banner-content h4 {
                font-size: 18px;
                /* Adjust font size for smaller screens */
            }
        }

        .avatar-edit {
            position: relative;
            right: 0;
            bottom: 0;
            /* background-color: #fff; */
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            z-index: 1;
            align-items: center;
            justify-content: center;
            /* border: 2px solid #ddd; */
            cursor: pointer;
        }

        /* .avatar-profile {
                                                                        color: #fff;
                                                                        display: inline-flex;
                                                                        align-items: center;
                                                                        justify-content: center;
                                                                        font-size: 1rem;
                                                                        border-radius: 50rem;
                                                                        height: 90px;
                                                                        width: 90px;
                                                                        transition: all .2s ease-in-out;
                                                                    }

                                                                    .avatar-edit input {
                                                                        display: none;
                                                                    }

                                                                    .avatar-edit label {
                                                                        display: inline-block;
                                                                        width: 150%;
                                                                        height: 150%;
                                                                        margin-left: 120px;
                                                                        margin-top: -9px;
                                                                        position: absolute;
                                                                        z-index: 1;
                                                                        cursor: pointer;
                                                                        background: url(../assets/img/camera\ copy.png) center center no-repeat;
                                                                        background-size: 150%;
                                                                    } */
        .avatar-upload {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        .avatar-preview {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            overflow: hidden;
            border: 2px solid #ddd;
        }

        .avatar-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .avatar-edit input {
            display: none;
        }

        .avatar-edit label {
            cursor: pointer;
            display: inline-block;
            padding: 1px 1px;
            margin-left: 50px;
            margin-bottom: 50px;
            /* background-color: white; */
            color: white;
            border-radius: 5px;
            font-size: 14px;
        }
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div>
                <img src="{{ asset('portal/assets/img/Settings gray.png') }}" class="mx-1" />
            </div>
            <li class="breadcrumb-item text-dark mt-1 text-sl" aria-current="page">/
                Settings
            </li>
        </ol>
        <h6>Settings</h6>
    </nav>
@endsection
@section('content')

    <div class="container-fluid py-4">
        <div class="card p-3">
            <div class="row ms-2 ">

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible text-white" role="alert">
                        <span class="text-sm"><b>Success!</b> {{ session('success') ?? 'Success' }}</span>
                        <button type="button" class="btn-close text-lg py-3 opacity-10" data-bs-dismiss="alert"
                            aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                <div class="d-lg-flex">
                    <h5>Settings
                    </h5>

                </div>
            </div>
            <div class="row mx-2" style="border-radius: 10%;box-shadow:none; ">
                <div class="col-md-4">
                    <div class="nav  flex-row nav-pills   my-3 v-links p-1  " id="v-pills-tab" role="tablist"
                        aria-orientation="horizontal">
                        <button class="nav-link h-navlinks py-2 v-links my-0 active " id="v-pills-site-tab"
                            data-bs-toggle="pill" data-bs-target="#v-pills-site" type="button" role="tab"
                            aria-controls="v-pills-profile" aria-selected="false">
                            <a class="nav-link1 d-flex align-items-center px-0 mx-0 ">
                                Sites
                            </a>
                        </button>
                        <button class="nav-link h-navlinks py-2 v-links my-0  " id="v-pills-home-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-home" type="button" role="tab" aria-controls="v-pills-profile"
                            aria-selected="false">
                            <a class="nav-link1 d-flex align-items-center px-0 mx-0 ">
                                Update Account
                            </a>
                        </button>
                        <button class="nav-link h-navlinks py-2 v-links my-0 px-3" id="v-pills-Vaccine-tab"
                            data-bs-toggle="pill" data-bs-target="#v-pills-Vaccine" type="button" role="tab"
                            aria-controls="v-pills-Vaccine" aria-selected="false">
                            <a class="nav-link1  d-flex align-items-center px-0 mx-0">
                                Update Password
                            </a>
                        </button>
                    </div>
                </div>
                <div class="col-md-12 m-auto mt-2">
                    <div class="tab-content" id="v-pills-tabContent">
                        <div class="tab-pane fade show active" id="v-pills-site" role="tabpanel"
                            aria-labelledby="v-pills-site-tab">
                            <div class="  ">
                                <div class="card-header my-0 py-0 pb-0">
                                    <div class="d-lg-flex">
                                        <div>
                                            <h4 class="mb-0">Site</h4>

                                        </div>
                                        <div class="ms-auto my-auto mt-lg-0 ">
                                            <div class="ms-auto my-auto">
                                                <a href="#" class="btn btn-info " data-bs-toggle="modal"
                                                    data-bs-target="#addvaccine"> ADD NEW</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body px-0 pt-0 pb-0">
                                    <div class="table-responsive">
                                        <table class="table table-flush" id="Vaccines-list">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th class="text-dark opacity-9">ID</th>
                                                    <th class="text-dark opacity-9">SITE NAME</th>
                                                    <th class="text-dark opacity-9">LOCATION</th>
                                                    <th class="text-dark opacity-9">STATUS</th>
                                                    <th class="text-dark opacity-9">ACTION</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                @foreach ($pharmacySites as $i => $site)
                                                    <tr>
                                                        <td class="text-sm">
                                                            <h6>{{ $i+1 }}</h6>
                                                        </td>
                                                        <td class="text-sm">
                                                            <h6>{{ $site->name }}</h6>
                                                        </td>
                                                        <td class="text-sm">{{ $site->location }}</td>
                                                        <td class="text-sm">
                                                            <div class="form-check form-switch">
                                                                <input
                                                                class="form-check-input toggle-status"
                                                                type="checkbox"
                                                                id="flexSwitchCheck{{ $i }}"
                                                                data-id="{{ encrypt_id($site->id) }}"
                                                                {{ strtolower($site->status) === 'active' ? 'checked' : '' }}
                                                            >
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <img src="{{ asset('portal/assets/img/edit.png') }}"
                                                                class="edit-site"
                                                                data-id="{{ $site->id }}"
                                                                data-name="{{ $site->name }}"
                                                                data-location="{{ $site->location }}"
                                                                style="cursor:pointer;" />
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>

                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade " id="v-pills-home" role="tabpanel"
                            aria-labelledby="v-pills-home-tab">
                            <div>
                                <div class="p-3 col-md-10 border-radius-lg" style="border: 1px solid rgb(208, 208, 208);">
                                    <div class="d-flex gap-3">
                                        <div class="avatar-upload">
                                           <span id="profile-image-hide">
                                            <div class="avatar-preview">
                                                <img src="{{ $user->getUserPic() }}" id="avatarImage"
                                                    class="avatar-profile profile-image-show" alt="Avatar Preview" />
                                            </div>
                                            <div class="avatar-edit">
                                                <input type="file" id="imageUpload"
                                                    data-action-url="{{ route('pharmacy.profile.update.image') }}">
                                                <label for="imageUpload">
                                                    <img src="{{ asset('portal/assets/img/camera copy.png') }}" /></label>
                                            </div>
                                        </span>
                                        <div id="profileImage-loader" class="d-none">
                                            <span class="spinner-border spinner-border-md" role="status"
                                                aria-hidden="true"></span>
                                        </div>

                                        </div>
                                        <div class="text-align-center  my-4">
                                            <h6 class="mb-0">{{ $user->first_name .' '. $user->last_name }}</h6>
                                            <p class="text-sm font-weight-bold">Owner</p>
                                        </div>

                                    </div>

                                </div>
                                <div class="p-3 mt-2 col-md-10  border-radius-lg" id="Divone"
                                    style="border: 1px solid rgb(208, 208, 208);">
                                    <div class="d-flex justify-content-between">
                                        <h6>Personal Information</h6>
                                        <div>
                                            <img src="{{ asset('portal/assets/img/edit.png') }}"
                                                onclick="switchDocument()"/>
                                        </div>
                                    </div>
                                    <div class="row ">
                                        <div class="col-md-4 mb-3  gap-4">
                                            <p class="text-sm font-weight-bold text-dark">Name</p>
                                            <p class="text-sm font-weight-normal">{{ $user->first_name .' '. $user->last_name }}</p>
                                        </div>
                                        <div class="col-md-4 mb-3 gap-4">
                                            <p class="text-sm font-weight-bold text-dark">Email</p>
                                            <p class="text-sm font-weight-normal">{{ $user->email }}</p>
                                        </div>
                                        <div class="col-md-4 mb-3  gap-4">
                                            <p class="text-sm font-weight-bold text-dark">Role</p>
                                            <p class="text-sm font-weight-normal">Owner</p>
                                        </div>
                                        <div class="col-md-4 mb-3  gap-4">
                                            <p class="text-sm font-weight-bold text-dark">ID Number</p>
                                            <p class="text-sm font-weight-normal">P-001</p>
                                        </div>
                                        <div class="col-md-4 mb-3   gap-4">
                                            <p class="text-sm font-weight-bold text-dark">Gender</p>
                                            <p class="text-sm font-weight-normal">{{ $user->pharmacy?->gender }}</p>
                                        </div>
                                        <div class="col-md-4 mb-3  gap-4">
                                            <p class="text-sm font-weight-bold text-dark">Phone Number</p>
                                            <p class="text-sm font-weight-normal">{{ $user->pharmacy?->phone_number }}</p>
                                        </div>

                                        <div class="col-md-4 mb-3  gap-4">
                                            <p class="text-sm font-weight-bold text-dark">Birth Date</p>
                                            <p class="text-sm font-weight-normal">{{ $user->pharmacy?->dob_month .' '. $user->pharmacy?->dob_day .','. $user->pharmacy?->dob_year }}</p>
                                        </div>
                                        <div class="col-md-4 mb-3 gap-4">
                                            <p class="text-sm font-weight-bold text-dark">Your location</p>
                                            <p class="text-sm font-weight-normal">{{ $user->pharmacy?->your_location }}</p>
                                        </div>
                                        <div class="col-md-4 mb-3 gap-4">
                                            <p class="text-sm font-weight-bold text-dark">License Number</p>
                                            <p class="text-sm font-weight-normal">{{ $user->pharmacy?->license_number }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <form method="POST" action="{{ route('pharmacy.profile.update') }}">
                                        @csrf
                                    <div class="p-3 mt-4 col-md-12 border-radius-lg" id="Divtwo"
                                        style="display: none;border: 1px solid rgb(208, 208, 208);">

                                        <h5>Personal Information</h5>
                                        <div class="row mt-2">
                                            <div class="col-md-4">
                                                <label class="form-label  mb-0 text-xs font-weight-bold">First Name</label>
                                                <div class="input-group input-group-outline mb-3">
                                                    <input type="text" name="first_name" value="{{ $user->first_name }}" class="form-control" placeholder="John">
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <label class="form-label  mb-0 text-xs font-weight-bold">Last Name</label>
                                                <div class="input-group input-group-outline mb-3">
                                                    <input type="text" name="last_name" value="{{ $user->last_name }}" class="form-control" placeholder="John">
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <label class="form-label  mb-0 text-xs font-weight-bold">Email</label>
                                                <div class="input-group input-group-outline mb-3">
                                                    <input type="text" class="form-control" name="email" value="{{ $user->email }}"
                                                        placeholder="RichardDavis@gmail.com">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label  mb-0 text-xs font-weight-bold">License
                                                    Number</label>
                                                <div class="input-group input-group-outline mb-3">
                                                    <input type="text" name="license_number" value="{{ $user->pharmacy?->license_number }}" class="form-control" placeholder="0987654">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label  mb-0 text-xs font-weight-bold">Role</label>
                                                <div class="input-group input-group-outline mb-3">
                                                    <input type="text" class="form-control" placeholder="Owner">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label   mb-0 text-xs font-weight-bold">Gender</label>
                                                <select class="form-control" name="gender"
                                                    id="choices-doctors-one">
                                                    <option value="Male">Male</option>
                                                    <option value="Male">Female</option>
                                                </select>
                                            </div>

                                            <div class="col-md-4">
                                                <label class="form-label mb-0 text-xs font-weight-bold">Phone
                                                    Number</label>
                                                <div class="input-group input-group-outline mb-3">
                                                    <input type="text" class="form-control" name="phone_number" value="{{ $user->pharmacy?->phone_number }}"
                                                        placeholder="(997)236-2925">
                                                </div>
                                            </div>


                                            <div class="col-md-3">
                                                <label class="form-label   mb-0 text-xs font-weight-bold">Birth
                                                    Date</label>
                                                <select class="form-control" name="dob_month" id="choices-doctors-two">
                                                    <option value="January">January</option>
                                                    <option value="February">February</option>
                                                    <option value="March">March</option>
                                                    <option value="April">April</option>
                                                    <option value="May">May</option>
                                                    <option value="June">June</option>
                                                    <option value="July">July</option>
                                                    <option value="August">August</option>
                                                    <option value="September">September</option>
                                                    <option value="October">October</option>
                                                    <option value="November">November</option>
                                                    <option value="December">December</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label   mb-0 text-xs font-weight-bold"></label>
                                                <select class="form-control" name="dob_day" id="choices-hospital-one">
                                                    @for ($i = 1; $i <= 31; $i++)
                                                        <option value="{{ $i }}">{{ $i }}</option>
                                                    @endfor
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label   mb-0 text-xs font-weight-bold"></label>
                                                <select class="form-control" name="dob_year" id="choices-hospital-three">
                                                    @for ($year = 1980; $year <= date('Y'); $year++)
                                                        <option value="{{ $year }}">{{ $year }}</option>
                                                    @endfor
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label mb-0 text-xs font-weight-bold">Your
                                                    location</label>
                                                <div class="input-group input-group-outline mb-3">
                                                    <input type="text" name="your_location" value="{{ $user->pharmacy?->your_location }}" class="form-control" placeholder="Sydney, A">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-end p-3 mt-4 me-10">
                                        <button type="submit" class="btn btn-sm  btn-info btn-lg  ">Save
                                            Changes</button>
                                    </div>
                                    </form>
                                </div>

                            </div>
                        </div>
                        <div class="tab-pane fade  " id="v-pills-Vaccine" role="tabpanel"
                            aria-labelledby="v-pills-Vaccine-tab">
                            <form method="POST" action="{{ route('pharmacy.profile.change.password') }}">
                                @csrf
                                <div class="card p-4 ">
                                    <div class=" p-3  col-md-10 border-radius-lg"
                                        style="border: 1px solid rgb(208, 208, 208);">

                                        <h6>Change Password</h6>
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3 position-relative">
                                                <input type="password" name="current_password"
                                                    class="form-control form-control-lg password-field @error('current_password') is-invalid @enderror"
                                                    id="current-password" value="{{ old('current_password') }}"
                                                    placeholder="Current Password" aria-label="Password" />
                                                <span class="toggle-password"
                                                    onclick="togglePassword('current-password', this)">
                                                    <i class="fas fa-eye"></i> <!-- Font Awesome Icon -->
                                                </span>
                                                @error('current_password')
                                                    <span class="text-danger"><strong>{{ $message }}</strong></span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-lg-12 col-sm-12 my-3">
                                            <div class="mb-3 position-relative">
                                                <input type="password" name="password"
                                                    class="form-control form-control-lg password-field @error('password') is-invalid @enderror"
                                                    id="new-password" value="{{ old('password') }}"
                                                    placeholder="New Password" aria-label="Password" />
                                                <span class="toggle-password"
                                                    onclick="togglePassword('new-password', this)">
                                                    <i class="fas fa-eye"></i> <!-- Font Awesome Icon -->
                                                </span>
                                                @error('password')
                                                    <span class="text-danger"><strong>{{ $message }}</strong></span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3 position-relative">
                                                <input type="password"
                                                    class="form-control form-control-lg password-field @error('password_confirmation') is-invalid @enderror"
                                                    id="confirm-password" name="password_confirmation"
                                                    value="{{ old('password_confirmation') }}"
                                                    placeholder="Confirm New Password" aria-label="Password" />
                                                <span class="toggle-password"
                                                    onclick="togglePassword('confirm-password', this)">
                                                    <i class="fas fa-eye"></i> <!-- Font Awesome Icon -->
                                                </span>
                                                @error('password_confirmation')
                                                    <span class="text-danger"><strong>{{ $message }}</strong></span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="mt-5">
                                            <h6>Password requirements</h6>
                                            <p class="text-sm font-weight-normal">Please follow this guide for a strong
                                                password:</p>
                                            <p class="text-sm font-weight-normal">One special characters<br /> Min 6
                                                characters<br /> One number (2 are recommended)<br />
                                                Change it often</p>
                                        </div>
                                        <div class="text-end">
                                            <button type="submit" class="btn btn-sm  btn-info btn-lg mt-4 mb-0 ">Save
                                                Changes</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- <div class="modal fade" id="addvaccine" tabindex="-1" role="dialog" aria-labelledby="modal-default"
            aria-hidden="true">

            <form method="POST" action="{{ route('pharmacy.profile.store-site') }}">
                @csrf

                <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title" id="modal-title-default">Add New Site</h6>
                            <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="col-md-12">
                                <label class="form-label  mb-0 text-xs font-weight-bold">Site Name<sup
                                        class="text-danger text-sm">*</sup></label>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" name="name" class="form-control" placeholder="Enter Site Name" required>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label  mb-0 text-xs font-weight-bold">Site Location<sup
                                        class="text-danger text-sm">*</sup></label>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" name="location" class="form-control" placeholder="Enter Site Location" required>
                                </div>
                            </div>

                        </div>
                        <div class="modal-footer">

                            <button type="submit" class="btn btn-info  ml-auto" data-bs-dismiss="modal">Add</button>
                        </div>
                    </div>
                </div>
            </form>
        </div> --}}

<div class="modal fade" id="addvaccine" tabindex="-1" role="dialog" aria-labelledby="modal-default" aria-hidden="true">
    <form method="POST" id="siteForm" action="{{ route('pharmacy.profile.store-site') }}">
        @csrf
        <input type="hidden" name="site_id" id="site_id">

        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="modal-title-default">Add New Site</h6>
                    <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="col-md-12">
                        <label class="form-label mb-0 text-xs font-weight-bold">Site Name<sup class="text-danger text-sm">*</sup></label>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" id="site_name" name="name" class="form-control" placeholder="Enter Site Name" required>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label mb-0 text-xs font-weight-bold">Site Location<sup class="text-danger text-sm">*</sup></label>
                        <div class="input-group input-group-outline mb-3">
                            <input type="text" id="site_location" name="location" class="form-control" placeholder="Enter Site Location" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" id="saveBtn" class="btn btn-info ml-auto">Add</button>
                </div>
            </div>
        </div>
    </form>
</div>



    </div>
@endsection
@if (session('active_tab') == 'change_password')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            var triggerEl = document.getElementById('v-pills-Vaccine-tab');
            if (triggerEl) {
                var tab = new bootstrap.Tab(triggerEl);
                tab.show();
            }

        });
    </script>
@endif
@section('script')
    <script>
        function togglePassword(inputId, iconElement) {
            const passwordInput = document.getElementById(inputId);
            const icon = iconElement.querySelector("i");

            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            } else {
                passwordInput.type = "password";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            }
        }
        if (document.getElementById('Vaccines-list')) {
            const dataTableSearch = new simpleDatatables.DataTable("#Vaccines-list", {
                searchable: true,
                fixedHeight: false,
                perPage: 7
            });
        }
        if (document.getElementById('choices-doctors-one')) {
            var element = document.getElementById('choices-doctors-one');
            const example = new Choices(element, {
                searchEnabled: false
            });
        };
        if (document.getElementById('choices-hospital-one')) {
            var element = document.getElementById('choices-hospital-one');
            const example = new Choices(element, {
                searchEnabled: false
            });
        };

        if (document.getElementById('choices-doctors-two')) {
            var element = document.getElementById('choices-doctors-two');
            const example = new Choices(element, {
                searchEnabled: false
            });
        };
        if (document.getElementById('choices-hospital-three')) {
            var element = document.getElementById('choices-hospital-three');
            const example = new Choices(element, {
                searchEnabled: false
            });
        };
        document.getElementById("imageUpload").addEventListener("change", function(event) {
            const file = event.target.files[0];

            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById("avatarImage").src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });

        function switchDocument() {
            if (document.getElementById('Divone')) {

                if (document.getElementById('Divone').style.display == 'none') {
                    document.getElementById('Divone').style.display = 'block';
                    document.getElementById('Divtwo').style.display = 'none';
                } else {
                    document.getElementById('Divone').style.display = 'none';
                    document.getElementById('Divtwo').style.display = 'block';
                }
            }
        }

        function switchEditDocument() {
            if (document.getElementById('divthree')) {

                if (document.getElementById('divthree').style.display == 'none') {
                    document.getElementById('divthree').style.display = 'block';
                    document.getElementById('divfour').style.display = 'none';
                } else {
                    document.getElementById('divthree').style.display = 'none';
                    document.getElementById('divfour').style.display = 'block';
                }
            }
        }
    </script>

    <script>
        $(document).on('change', '#imageUpload', function(e) {
            let actionType = 'post';
            let file_data = new FormData();
            let file = $(this)[0].files[0];
            file_data.append('profile_picture', file);
            file_data.append("_token", '{{ csrf_token() }}');

            let loaderId = 'profileImage-loader';
            let hideDataId = 'profile-image-hide';
            let showDataClass = 'profile-image-show';
            let actionURL = $(this).attr('data-action-url');
            let processData = file_data;
            console.log(processData);
            uploadFile(actionURL, actionType, processData, loaderId, hideDataId, showDataClass);
        });

        function uploadFile(action_url, action_type, process_data, loader_id = null, hide_data_id = null, show_value_class =
            null) {
            $.ajax({
                url: action_url,
                type: action_type,
                dataType: 'json',
                contentType: false,
                processData: false,
                cache: false,
                data: process_data,
                beforeSend: function() {
                    //Loader
                    loader_id !== null ? $(`#${loader_id}`).removeClass('d-none') : '';

                    //Hide Data By Id
                    hide_data_id !== null ? $(`#${hide_data_id}`).addClass('d-none') : '';
                },
                success: function(response) {
                    let responseShowVal = response.profile_pic_value ?? '';
                    let responseTitle = response.title;
                    let responseMessage = response.message;
                    let responseIcon = response.icon;
                    let responseStatus = response.status;
                    $.notify({
                        title: responseTitle,
                        message: responseMessage,
                        icon: responseIcon,
                    }, {
                        // settings
                        type: responseStatus,
                        z_index: 2000,
                        animate: {
                            enter: 'animated bounceInDown',
                            exit: 'animated bounceOutUp'
                        },
                        template: `
                <div data-notify="container" class="col-xs-11 col-sm-4 alert alert-{0}" role="alert" style="color: white;">
                    <span data-notify="icon"></span>
                    <span data-notify="title" style="color: white;">{1}</span>
                    <span data-notify="message" style="color: white;">{2}</span>
                </div>
            `
                    });

                    //Show Uploaded File
                    show_value_class !== null ? $(`.${show_value_class}`).attr('src', responseShowVal) : '';

                    //Redirect to URL
                    setTimeout(function() {
                        if (response.redirect_url) {
                            window.location.href = response.redirect_url;
                        }
                    }, 1000);
                },
                error: function(response) {
                    let responseMessage = "An error occurred. Please try again.";

                    if (response.status === 422 && response.responseJSON.errors) {
                        let errors = response.responseJSON.errors;
                        responseMessage = '<ul>';
                        $.each(errors, function(key, value) {
                            if (Array.isArray(value)) {
                                responseMessage += `<li>${value[0]}</li>`;
                            } else {
                                responseMessage += `<li>${value}</li>`;
                            }
                        });
                        responseMessage += '</ul>';
                    } else if (response.responseJSON && response.responseJSON.message) {
                        responseMessage = response.responseJSON.message;
                    }

                    $.notify({
                        title: '<strong>Error!</strong>',
                        message: responseMessage,
                        icon: 'fa fa-exclamation-triangle',
                    }, {
                        type: 'danger',
                        z_index: 2000,
                        animate: {
                            enter: 'animated bounceInDown',
                            exit: 'animated bounceOutUp'
                        },
                        template: `
                    <div data-notify="container" class="col-xs-11 col-sm-4 alert alert-{0}" role="alert" style="color: white;">
                        <span data-notify="icon"></span>
                        <span data-notify="title" style="color: white;">{1}</span>
                        <span data-notify="message" style="color: white;">{2}</span>
                    </div>
                `
                    });
                },
                complete: function(data) {
                    //Loader
                    loader_id !== null ? $(`#${loader_id}`).addClass('d-none') : '';

                    //Hide Data By Id
                    hide_data_id !== null ? $(`#${hide_data_id}`).removeClass('d-none') : '';
                }
            });
        }
    </script>


    <script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.toggle-status').forEach(function (checkbox) {
            checkbox.addEventListener('change', function () {
                let siteId = this.getAttribute('data-id');
                let newStatus = this.checked ? 'Active' : 'In-active';

                fetch(`/pharmacy/profile/update/site/status/${siteId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ status: newStatus })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        console.log('Status updated successfully');
                    } else {
                        alert('Failed to update status');
                        this.checked = !this.checked; // Revert checkbox
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    this.checked = !this.checked;
                });
            });
        });
    });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const editButtons = document.querySelectorAll('.edit-site');
            const modal = new bootstrap.Modal(document.getElementById('addvaccine'));
            const title = document.getElementById('modal-title-default');
            const saveBtn = document.getElementById('saveBtn');

            editButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const siteId = this.dataset.id;
                    const siteName = this.dataset.name;
                    const siteLocation = this.dataset.location;

                    // Fill modal fields
                    document.getElementById('site_id').value = siteId;
                    document.getElementById('site_name').value = siteName;
                    document.getElementById('site_location').value = siteLocation;

                    // Change title and button text for edit mode
                    title.textContent = "Edit Site";
                    saveBtn.textContent = "Update";

                    modal.show();
                });
            });

            // Reset modal when closed for Add mode
            document.getElementById('addvaccine').addEventListener('hidden.bs.modal', function () {
                document.getElementById('siteForm').reset();
                document.getElementById('site_id').value = '';
                title.textContent = "Add New Site";
                saveBtn.textContent = "Add";
            });
        });
    </script>

@endsection
