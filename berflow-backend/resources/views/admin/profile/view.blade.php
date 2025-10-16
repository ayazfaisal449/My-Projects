@extends('layouts.portal.master')
@section('title')
    Profile
@endsection
@section('type')
    Super Admin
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

        .position-relative {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 2rem;
            /* place to the left of error icon */
            transform: translateY(-50%);
            cursor: pointer;
            z-index: 2;
            font-size: 1rem;
            line-height: 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div><img src="{{ asset('portal/assets/img/Settings gray.png') }}" class="mx-1 " /></div>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">/
                Profile
            </li>
        </ol>
        <h6>Profile</h6>

    </nav>
@endsection
@section('content')
    <div class="container-fluid py-4">
        <div class="card p-3">
            <div class="row ms-2 ">
                <div class="d-lg-flex">
                    <h5>Settings
                    </h5>

                </div>
            </div>
            <div class="row mx-2" style="border-radius: 10%;box-shadow:none; ">
                <div class="col-md-7">
                    <div class="nav  flex-row nav-pills   my-3 v-links p-1  " id="v-pills-tab" role="tablist"
                        aria-orientation="horizontal">
                        <button class="nav-link h-navlinks py-2 v-links my-0 active " id="v-pills-home-tab"
                            data-bs-toggle="pill" data-bs-target="#v-pills-home" type="button" role="tab"
                            aria-controls="v-pills-profile" aria-selected="false">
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
                        {{-- <button class="nav-link h-navlinks py-2 v-links my-0 px-3" id="v-pills-DoctorNotes-tab"
                            data-bs-toggle="pill" data-bs-target="#v-pills-DoctorNotes" type="button" role="tab"
                            aria-controls="v-pills-DoctorNotes" aria-selected="false">
                            <a class="nav-link1  d-flex align-items-center px-0 mx-0">
                                Roles and Permissions
                            </a>
                        </button> --}}
                    </div>
                </div>
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible text-white" role="alert">
                        <span class="text-sm"><b>Success!</b> {{ session('success') ?? 'Success' }}</span>
                        <button type="button" class="btn-close text-lg py-3 opacity-10" data-bs-dismiss="alert"
                            aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif
                <div class="col-md-12  ">
                    <!-- Image container -->

                    <div class="tab-content" id="v-pills-tabContent">
                        <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel"
                            aria-labelledby="v-pills-home-tab">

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
                                                    data-action-url="{{ route('admin.profile.update.image') }}">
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
                                        <h6 class="mb-0">{{ $user->first_name . ' ' . $user->last_name }}</h6>
                                        <p class="text-sm font-weight-bold">{{ $user->type }}</p>
                                    </div>

                                </div>

                            </div>
                            <div class="p-3 mt-4 col-md-10 border-radius-lg" id="Divone"
                                style="border: 1px solid rgb(208, 208, 208);">
                                <div class="d-flex justify-content-between">
                                    <h6>Personal Information</h6>
                                    <div>
                                        <img src="{{ asset('portal/assets/img/edit.png') }}" onclick="switchDocument()" />
                                    </div>
                                </div>
                                <div class="row ">
                                    <div class="col-md-4 mb-3  gap-4">
                                        <p class="text-sm font-weight-bold text-dark">Name</p>
                                        <p class="text-sm font-weight-normal">
                                            {{ $user?->first_name . ' ' . $user?->last_name }}</p>
                                    </div>
                                    <div class="col-md-4 mb-3 gap-4">
                                        <p class="text-sm font-weight-bold text-dark">Email</p>
                                        <p class="text-sm font-weight-normal">{{ $user?->email }}</p>
                                    </div>
                                    <div class="col-md-4 mb-3  gap-4">
                                        <p class="text-sm font-weight-bold text-dark">Role</p>
                                        <p class="text-sm font-weight-normal">{{ $user?->type }}</p>
                                    </div>
                                    <div class="col-md-4 mb-3  gap-4">
                                        <p class="text-sm font-weight-bold text-dark">ID Number</p>
                                        <p class="text-sm font-weight-normal">ID-{{ $user?->id }}</p>
                                    </div>
                                    <div class="col-md-4 mb-3   gap-4">
                                        <p class="text-sm font-weight-bold text-dark">Gender</p>
                                        <p class="text-sm font-weight-normal">{{ $admin?->gender ?? '' }}</p>
                                    </div>
                                    <div class="col-md-4 mb-3  gap-4">
                                        <p class="text-sm font-weight-bold text-dark">Phone Number</p>
                                        <p class="text-sm font-weight-normal">{{ $admin?->phone_number ?? '' }}</p>
                                    </div>
                                    <div class="col-md-4 mb-3   gap-4">
                                        <p class="text-sm font-weight-bold text-dark">Your location</p>
                                        <p class="text-sm font-weight-normal">{{ $admin?->your_location ?? '' }}</p>
                                    </div>
                                    <div class="col-md-4 mb-3  gap-4">
                                        <p class="text-sm font-weight-bold text-dark">Birth Date</p>
                                        <p class="text-sm font-weight-normal">{{ $admin?->formatted_birth_date ?? '' }}
                                        </p>
                                    </div>

                                </div>
                            </div>
                            <form method="POST" action="{{ route('admin.profile.update') }}">
                                @csrf
                                <div class="p-3 mt-4 col-md-10 border-radius-lg" id="Divtwo"
                                    style="display: none;border: 1px solid rgb(208, 208, 208);">

                                    <h6>Personal Information</h6>
                                    <div class="row mt-2">
                                        <div class="col-md-4">
                                            <label class="form-label mb-0 text-xs font-weight-bold">Name</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" name="name"
                                                    value="{{ old('name', $user->first_name . ' ' . $user->last_name) }}"
                                                    class="form-control @error('name') is-invalid @enderror"
                                                    placeholder="John">
                                            </div>
                                            @error('name')
                                                <span class="text-danger"><strong>{{ $message }}</strong></span>
                                            @enderror
                                        </div>


                                        <div class="col-md-4">
                                            <label class="form-label mb-0 text-xs font-weight-bold">Email</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="email" name="email"
                                                    pattern="^[a-zA-Z0-9._%+-]+@(?!.*\.([a-z]{2,})\.\1)(?:[a-zA-Z0-9-]+\.)+[a-zA-Z]{2,}$"
                                                    class="form-control @error('email') is-invalid @enderror"
                                                    value="{{ old('email', $user->email) }}"
                                                    placeholder="example@mail.com">
                                            </div>
                                            @error('email')
                                                <span class="text-danger"><strong>{{ $message }}</strong></span>
                                            @enderror
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label mb-0 text-xs font-weight-bold">Role</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" value="{{ $user->type }}" class="form-control"
                                                    readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label mb-0 text-xs font-weight-bold">Gender</label>
                                            <select class="form-control @error('gender') is-invalid @enderror"
                                                name="gender" id="choices-doctors-one">
                                                <option value="Male"
                                                    {{ old('gender', $admin?->gender) == 'Male' ? 'selected' : '' }}>
                                                    Male</option>
                                                <option value="Female"
                                                    {{ old('gender', $admin?->gender) == 'Female' ? 'selected' : '' }}>
                                                    Female</option>
                                            </select>
                                            @error('gender')
                                                <span class="text-danger"><strong>{{ $message }}</strong></span>
                                            @enderror
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label mb-0 text-xs font-weight-bold">Phone
                                                Number</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" name="phone_number"
                                                    class="form-control @error('phone_number') is-invalid @enderror"
                                                    value="{{ old('phone_number', $admin?->phone_number) }}"
                                                    placeholder="(123)456-7890">
                                            </div>
                                            @error('phone_number')
                                                <span class="text-danger"><strong>{{ $message }}</strong></span>
                                            @enderror
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label mb-0 text-xs font-weight-bold">Your
                                                location</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" name="your_location"
                                                    class="form-control @error('your_location') is-invalid @enderror"
                                                    value="{{ old('your_location', $admin?->your_location) }}"
                                                    placeholder="City, Country">
                                            </div>
                                            @error('your_location')
                                                <span class="text-danger"><strong>{{ $message }}</strong></span>
                                            @enderror
                                        </div>

                                        {{-- DOB Month --}}
                                        <div class="col-md-4">
                                            <label class="form-label mb-0 text-xs font-weight-bold">Birth Month</label>
                                            <select class="form-control @error('dob_month') is-invalid @enderror"
                                                name="dob_month" id="choices-doctors-two">
                                                @foreach ($months as $num => $name)
                                                    <option value="{{ $num }}"
                                                        {{ old('dob_month', $admin?->dob_month) == $num ? 'selected' : '' }}>
                                                        {{ $name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        {{-- DOB Day --}}
                                        <div class="col-md-4">
                                            <label class="form-label mb-0 text-xs font-weight-bold">Birth Day</label>
                                            <select class="form-control" name="dob_day" id="choices-hospital-one">
                                                @foreach ($days as $day)
                                                    <option value="{{ $day }}"
                                                        {{ old('dob_day', $admin?->dob_day) == $day ? 'selected' : '' }}>
                                                        {{ $day }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        {{-- DOB Year --}}
                                        <div class="col-md-4">
                                            <label class="form-label mb-0 text-xs font-weight-bold">Birth Year</label>
                                            <select class="form-control" name="dob_year" id="choices-hospital-three">
                                                @foreach ($years as $year)
                                                    <option value="{{ $year }}"
                                                        {{ old('dob_year', $admin?->dob_year) == $year ? 'selected' : '' }}>
                                                        {{ $year }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                {{-- Submit Button --}}
                                <div class="text-end p-3 mt-4 col-md-10">
                                    <button type="submit" class="btn btn-sm btn-info btn-lg mt-4 mb-0">Save
                                        Changes</button>
                                </div>
                            </form>


                        </div>
                        <div class="tab-pane fade  " id="v-pills-Vaccine" role="tabpanel"
                            aria-labelledby="v-pills-Vaccine-tab">

                            <div class=" p-3 col-md-10 border-radius-lg" style="border: 1px solid rgb(208, 208, 208);">

                                <form method="POST" action="{{ route('admin.profile.change.password') }}">
                                    @csrf
                                    <div class=" p-3  col-md-10 border-radius-lg"
                                        style="border: 1px solid rgb(208, 208, 208);">

                                        <h6>Change Password</h6>
                                        <div class="col-lg-12 col-sm-12">
                                            <!-- Wrap only input + icon in position-relative -->
                                            <div class="mb-1 position-relative">
                                                <input type="password" name="current_password" id="current-password"
                                                    class="form-control form-control-lg password-field @error('current_password') is-invalid @enderror"
                                                    value="{{ old('current_password') }}" placeholder="Current Password"
                                                    aria-label="Password" style="padding-right: 45px;" />

                                                <span class="toggle-password"
                                                    onclick="togglePassword('current-password', this)">
                                                    <i class="fas fa-eye"></i>
                                                </span>
                                            </div>

                                            @error('current_password')
                                                <span
                                                    class="text-danger d-block mt-1"><strong>{{ $message }}</strong></span>
                                            @enderror
                                        </div>


                                        <div class="col-lg-12 col-sm-12 my-3">
                                            <!-- Only input + icon are inside position-relative -->
                                            <div class="mb-1 position-relative">
                                                <input type="password" name="password"
                                                    class="form-control form-control-lg password-field @error('password') is-invalid @enderror"
                                                    id="new-password" value="{{ old('password') }}"
                                                    placeholder="New Password" aria-label="Password"
                                                    style="padding-right: 45px;" />

                                                <span class="toggle-password"
                                                    onclick="togglePassword('new-password', this)">
                                                    <i class="fas fa-eye"></i>
                                                </span>
                                            </div>

                                            @error('password')
                                                <span
                                                    class="text-danger d-block mt-1"><strong>{{ $message }}</strong></span>
                                            @enderror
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
                                </form>
                            </div>


                        </div>
                        {{-- <div class="tab-pane fade  " id="v-pills-DoctorNotes" role="tabpanel"
                            aria-labelledby="v-pills-DoctorNotes-tab">
                            <div class="card">
                                <!-- Card header -->
                                <div class="card-header pb-0">
                                    <div class="d-lg-flex">
                                        <div>
                                            <h5 class="mb-0">Roles and Permissions</h5>

                                        </div>
                                        <div class="ms-auto my-auto mt-lg-0 mt-4">
                                            <div class="ms-auto my-auto">
                                                <a href="#" class="btn btn-info " data-bs-toggle="modal"
                                                    data-bs-target="#addpermission"> ADD NEW</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body px-0 pb-0">
                                    <div class="table-responsive">
                                        <table class="table table-flush" id="permission-list">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th class="text-dark opacity-9">NAME</th>
                                                    <th class="text-dark opacity-9">EMAIL</th>
                                                    <th class="text-dark opacity-9"> ACCESS</th>
                                                    <th class="text-dark opacity-9">ACTION</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="text-sm">
                                                        <h6>Beverly Matthews</h6>
                                                    </td>
                                                    <td class="text-sm">beverlymatthews@gmail.com</td>
                                                    <td class="text-sm">
                                                        <h6>Dashboard, Appointments</h6>
                                                    </td>
                                                    <td class="">
                                                        <img src="{{ asset('portal/assets/img/edit.png') }}"
                                                            data-bs-toggle="modal" data-bs-target="#editpermission" />
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-sm">
                                                        <h6>Beverly Matthews</h6>
                                                    </td>
                                                    <td class="text-sm">beverlymatthews@gmail.com</td>
                                                    <td class="text-sm">
                                                        <h6>Dashboard, Appointments</h6>
                                                    </td>
                                                    <td class="">
                                                        <img src="{{ asset('portal/assets/img/edit.png') }}"
                                                            data-bs-toggle="modal" data-bs-target="#editpermission" />
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-sm">
                                                        <h6>Beverly Matthews</h6>
                                                    </td>
                                                    <td class="text-sm">beverlymatthews@gmail.com</td>
                                                    <td class="text-sm">
                                                        <h6>Dashboard, Appointments</h6>
                                                    </td>
                                                    <td class="">
                                                        <img src="{{ asset('portal/assets/img/edit.png') }}"
                                                            data-bs-toggle="modal" data-bs-target="#editpermission" />
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-sm">
                                                        <h6>Beverly Matthews</h6>
                                                    </td>
                                                    <td class="text-sm">beverlymatthews@gmail.com</td>
                                                    <td class="text-sm">
                                                        <h6>Dashboard, Appointments</h6>
                                                    </td>
                                                    <td class="">
                                                        <img src="{{ asset('portal/assets/img/edit.png') }}"
                                                            data-bs-toggle="modal" data-bs-target="#editpermission" />
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-sm">
                                                        <h6>Beverly Matthews</h6>
                                                    </td>
                                                    <td class="text-sm">beverlymatthews@gmail.com</td>
                                                    <td class="text-sm">
                                                        <h6>Dashboard, Appointments</h6>
                                                    </td>
                                                    <td class="">
                                                        <img src="{{ asset('portal/assets/img/edit.png') }}"
                                                            data-bs-toggle="modal" data-bs-target="#editpermission" />
                                                    </td>
                                                </tr>
                                            </tbody>

                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="addpermission" tabindex="-1" role="dialog" aria-labelledby="modal-default"
            aria-hidden="true">
            <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title" id="modal-title-default">Add Permissions</h6>
                        <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <label class="form-label  mb-0 text-xs font-weight-bold">Name<sup
                                        class="text-danger text-sm">*</sup></label>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control" placeholder="Enter Name">
                                </div>
                            </div>
                            <div class="col-md-12 ">
                                <label class="form-label  mb-0 text-xs font-weight-bold">Email<sup
                                        class="text-danger text-sm">*</sup></label>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control" placeholder="Enter Email">
                                </div>
                            </div>


                        </div>

                        <div class="row">
                            <h6>Access</h6>
                            <div class="col-6">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="customCheckDisabled">
                                    <label class="custom-control-label font-weight-normal"
                                        for="customCheckDisabled">Dashboard</label>
                                </div>

                            </div>

                            <div class="col-6">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="customCheckDisabled">
                                    <label class="custom-control-label font-weight-normal"
                                        for="customCheckDisabled">Owner</label>
                                </div>

                            </div>
                            <div class="col-6">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="customCheckDisabled" checked>
                                    <label class="custom-control-label font-weight-normal"
                                        for="customCheckDisabled">Doctors</label>
                                </div>

                            </div>
                            <div class="col-6">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="customCheckDisabled">
                                    <label class="custom-control-label font-weight-normal"
                                        for="customCheckDisabled">Pharmacies</label>
                                </div>

                            </div>
                            <div class="col-6">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="customCheckDisabled" checked>
                                    <label class="custom-control-label font-weight-normal"
                                        for="customCheckDisabled">Patients</label>
                                </div>

                            </div>

                            <div class="col-6">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="customCheckDisabled">
                                    <label class="custom-control-label font-weight-normal"
                                        for="customCheckDisabled">Settings</label>
                                </div>

                            </div>
                            <div class="col-6">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="customCheckDisabled">
                                    <label class="custom-control-label font-weight-normal"
                                        for="customCheckDisabled">Frequently asked questions</label>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="modal-footer"> <button type="button" class="btn btn-info  ml-auto"
                            data-bs-dismiss="modal">Add</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="editpermission" tabindex="-1" role="dialog" aria-labelledby="modal-default"
            aria-hidden="true">
            <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title" id="modal-title-default">Edit Permissions</h6>
                        <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <label class="form-label  mb-0 text-xs font-weight-bold">Name<sup
                                        class="text-danger text-sm">*</sup></label>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control" placeholder="Enter Name">
                                </div>
                            </div>
                            <div class="col-md-12 ">
                                <label class="form-label  mb-0 text-xs font-weight-bold">Email<sup
                                        class="text-danger text-sm">*</sup></label>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="text" class="form-control" placeholder="Enter Email">
                                </div>
                            </div>


                        </div>

                        <div class="row">
                            <h6>Access</h6>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="customCheckDisabled">
                                    <label class="custom-control-label font-weight-normal"
                                        for="customCheckDisabled">Dashboard</label>
                                </div>

                            </div>

                            <div class="col-md-6">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="customCheckDisabled">
                                    <label class="custom-control-label font-weight-normal"
                                        for="customCheckDisabled">Pharmacies</label>
                                </div>

                            </div>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="customCheckDisabled" checked>
                                    <label class="custom-control-label font-weight-normal"
                                        for="customCheckDisabled">Appointments</label>
                                </div>

                            </div>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="customCheckDisabled">
                                    <label class="custom-control-label font-weight-normal"
                                        for="customCheckDisabled">Labs</label>
                                </div>

                            </div>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="customCheckDisabled" checked>
                                    <label class="custom-control-label font-weight-normal"
                                        for="customCheckDisabled">Patients</label>
                                </div>

                            </div>

                            <div class="col-md-6">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="customCheckDisabled">
                                    <label class="custom-control-label font-weight-normal"
                                        for="customCheckDisabled">Reports</label>
                                </div>

                            </div>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="customCheckDisabled">
                                    <label class="custom-control-label font-weight-normal"
                                        for="customCheckDisabled">Communication</label>
                                </div>

                            </div>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="customCheckDisabled">
                                    <label class="custom-control-label font-weight-normal"
                                        for="customCheckDisabled">Settings</label>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">

                        <button type="button" class="btn btn-info text-white ml-auto"
                            data-bs-dismiss="modal">Save</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@if (session('active_tab') == 'profile')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            var triggerEl = document.getElementById('v-pills-home-tab');
            if (triggerEl) {
                var tab = new bootstrap.Tab(triggerEl);
                tab.show();
            }
            switchDocument();
        });
    </script>
@endif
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
        if (document.getElementById('permission-list')) {
            const dataTableSearch = new simpleDatatables.DataTable("#permission-list", {
                searchable: true,
                fixedHeight: false,
                perPage: 7
            });
        }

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
        // document.getElementById("imageUpload").addEventListener("change", function(event) {
        //     const file = event.target.files[0];

        //     if (file) {
        //         const reader = new FileReader();
        //         reader.onload = function(e) {
        //             document.getElementById("avatarImage").src = e.target.result;
        //         };
        //         reader.readAsDataURL(file);
        //     }
        // });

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

            uploadFile(actionURL, actionType, processData, loaderId, hideDataId, showDataClass);
        });
        F
    </script>
@endsection
