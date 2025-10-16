@extends('layouts.portal.master')
@section('title')
    Settings
@endsection
@section('type')
    Patient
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
            right: 15px;
            transform: translateY(-50%);
            cursor: pointer;
        }
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div><img src="{{ asset('portal/assets/img/Settings gray.png') }}" class="mx-1 " /></div>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">/
                Settings
            </li>
        </ol>
        <h6>Settings</h6>

    </nav>
@endsection
@section('content')
@php
    use Carbon\Carbon;
@endphp
    <div class="container-fluid py-4">
        <div class="card p-3">
            <div class="row ms-2 ">
                <div class="d-lg-flex">
                    <h5>Settings
                    </h5>

                </div>
            </div>
            <div class="row mx-2" style="border-radius: 10%;box-shadow:none; ">
                <div class="col-md-3">
                    <div class="nav  flex-row nav-pills   my-3 v-links p-1  " id="v-pills-tab" role="tablist"
                        aria-orientation="horizontal">
                        <button class="nav-link h-navlinks py-2 v-links my-0 active " id="v-pills-home-tab"
                            data-bs-toggle="pill" data-bs-target="#v-pills-home" type="button" role="tab"
                            aria-controls="v-pills-profile" aria-selected="false">
                            <a class="nav-link1 d-flex align-items-center px-0 mx-0 ">
                                Profile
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

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible text-white" role="alert">
                        <span class="text-sm"><b>Success!</b> {{ session('success') ?? 'Success' }}</span>
                        <button type="button" class="btn-close text-lg py-3 opacity-10" data-bs-dismiss="alert"
                            aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                <div class=" col-md-12   mt-2">
                    <!-- Image container -->

                    <div class="tab-content" id="v-pills-tabContent">
                        <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel"
                            aria-labelledby="v-pills-home-tab">

                            {{-- <div class="p-3 col-md-10 border-radius-lg" style="border: 1px solid rgb(208, 208, 208);">
                                <div class="d-flex gap-3">
                                    <div class="avatar-upload">
                                        <div class="avatar-preview">
                                            <img src="{{ asset('portal/assets/img/team-2.jpg') }}" id="avatarImage"
                                                class="avatar-profile" alt="Avatar Preview" />
                                        </div>
                                        <div class="avatar-edit">
                                            <input type="file" id="imageUpload" accept=".png, .jpg, .jpeg" />
                                            <label for="imageUpload"><img
                                                    src="{{ asset('portal/assets/img/camera copy.png') }}" /></label>
                                        </div>
                                    </div>
                                    <div class="text-align-center  my-4">
                                        <h6 class="mb-0">{{ $user->first_name}} {{ $user->last_name}}</h6>
                                        <p class="text-sm font-weight-bold"> Patient</p>
                                    </div>

                                </div>

                            </div> --}}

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
                                                    data-action-url="{{ route('patient.profile.update.image') }}">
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
                            <div class="p-3 mt-4 col-md-10  border-radius-lg" id="Divone"
                                style="border: 1px solid rgb(208, 208, 208);">
                                <div class="d-lg-flex">
                                    <h6>Basic Info</h6>
                                    <div class="ms-auto">
                                        <button type="button" class="btn btn-sm  btn-outline-secondary btn-lg  "
                                            onclick="switchDocument()">Edit</button>
                                    </div>
                                </div>
                                <div class="row ">
                                    <div class="col-md-5 mb-1  gap-4">
                                        <p class="text-sm font-weight-bold text-dark">First Name</p>
                                        <p class="text-sm font-weight-normal">{{ $user->first_name }}</p>
                                    </div>
                                    <div class="col-md-5 mb-1 gap-4">
                                        <p class="text-sm font-weight-bold text-dark">Middle Name</p>
                                        <p class="text-sm font-weight-normal">{{$user->middle_name}}</p>
                                    </div>
                                    <div class="col-md-5 mb-1  gap-4">
                                        <p class="text-sm font-weight-bold text-dark">Last Name</p>
                                        <p class="text-sm font-weight-normal">{{$user->last_name}}</p>
                                    </div>
                                    <div class="col-md-5 mb-1  gap-4">
                                        <p class="text-sm font-weight-bold text-dark">Nick Name</p>
                                        <p class="text-sm font-weight-normal">{{$user->nick_name}}</p>
                                    </div>
                                    <div class="col-md-5 mb-3   gap-4">
                                        <p class="text-sm font-weight-bold text-dark">Email Address</p>
                                        <p class="text-sm font-weight-normal">{{$user->email}}</p>
                                    </div>
                                    <div class="col-md-5 mb-1  gap-4">
                                        <p class="text-sm font-weight-bold text-dark">Contact #</p>
                                        <p class="text-sm font-weight-normal">{{$user->patient?->contact}}</p>
                                    </div>
                                    <div class="col-md-5 mb-3   gap-4">
                                        <p class="text-sm font-weight-bold text-dark">DOB</p>
                                        <p class="text-sm font-weight-normal">{{ $user->patient?->dob ? Carbon::parse($user->patient?->dob)->format('d/m/Y') :'' }} </p>
                                    </div>
                                    <div class="col-md-5 mb-1  gap-4">
                                        <p class="text-sm font-weight-bold text-dark">Gender</p>
                                        <p class="text-sm font-weight-normal">{{$user->patient?->gender}}</p>
                                    </div>
                                    <div class="col-md-5 mb-3   gap-4">
                                        <p class="text-sm font-weight-bold text-dark">Marital Status</p>
                                        <p class="text-sm font-weight-normal">{{$user->patient?->material_status}}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="p-3 mt-4 col-md-10 border-radius-lg" id="Divtwo"
                                style="display: none;border: 1px solid rgb(208, 208, 208);">
                                <form method="POST" action="{{ route('patient.profile.update') }}">
                                    @csrf

                                    <h6>Basic Info</h6>
                                    <div class="row mt-2">
                                        <div class="col-md-6">
                                            <label class="form-label  mb-0 text-xs font-weight-bold">First Name</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" value="{{ $user->first_name }}" name="first_name"class="form-control" placeholder="John">
                                            </div>
                                            @error('first_name')
                                                        <span class="text-danger"><strong>{{ $message }}</strong></span>
                                            @enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label  mb-0 text-xs font-weight-bold">Middle Name</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" value="{{ $user->middle_name }}" name="middle_name"class="form-control" placeholder="John">
                                            </div>
                                            @error('middle_name')
                                                <span class="text-danger"><strong>{{ $message }}</strong></span>
                                            @enderror
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label  mb-0 text-xs font-weight-bold">Last
                                                Name</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" value="{{ $user->last_name }}" name="last_name" class="form-control" placeholder="Doe">
                                            </div>
                                            @error('last_name')
                                                        <span class="text-danger"><strong>{{ $message }}</strong></span>
                                            @enderror
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label  mb-0 text-xs font-weight-bold">Nick Name</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" value="{{ $user->nick_name }}" name="nick_name"class="form-control" placeholder="John">
                                            </div>
                                            @error('nick_name')
                                                <span class="text-danger"><strong>{{ $message }}</strong></span>
                                            @enderror
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label  mb-0 text-xs font-weight-bold">Email</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" value="{{ old('email', $user->email) }}" name="email" class="form-control" placeholder="John@gmail.com">
                                            </div>
                                            @error('email')
                                                        <span class="text-danger"><strong>{{ $message }}</strong></span>
                                            @enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label   mb-0 text-xs font-weight-bold">Phone
                                                Number</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" value="{{ old('contact', $user->patient?->contact) }}" name="contact" class="form-control" placeholder="(997)236-2925">
                                            </div>
                                            @error('contact')
                                                <span class="text-danger"><strong>{{ $message }}</strong></span>
                                            @enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label mb-0 text-xs font-weight-bold">DOB</label>
                                            <div class="input-group input-group-outline mb-3">
                                            <input type="date"
                                                {{-- value="{{ old('dob', $user->patient?->dob ? Carbon::parse($user->patient?->dob)->format('d/m/Y') : '') }}" --}}
                                                value="{{ old('dob', $user->patient?->dob) }}"
                                                class="form-control"
                                                name="dob"
                                                placeholder="">

                                        </div>
                                            @error('dob')
                                                <span class="text-danger"><strong>{{ $message }}</strong></span>
                                            @enderror
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label mb-0 text-xs font-weight-bold">Gender</label>
                                            <select class="form-control @error('gender') is-invalid @enderror"
                                                name="gender" id="choices-doctors-one">
                                                <option value="Male"
                                                    {{ old('gender', $user->patient?->gender) == 'Male' ? 'selected' : '' }}>
                                                    Male</option>
                                                <option value="Female"
                                                    {{ old('gender', $user->patient?->gender) == 'Female' ? 'selected' : '' }}>
                                                    Female</option>
                                            </select>
                                            @error('gender')
                                                <span class="text-danger"><strong>{{ $message }}</strong></span>
                                            @enderror
                                        </div>


                                        <div class="col-md-6">
                                                <label class="form-label  mb-0 text-xs font-weight-bold">Marital
                                                    Status</label>
                                                <select class="form-control @error('material_status') is-invalid @enderror"
                                                    name="material_status" id="choices-doctors-one">
                                                    <option value="Yes"
                                                        {{ old('material_status', $user->patient?->material_status) == 'Yes' ? 'selected' : '' }}>
                                                        Yes</option>
                                                    <option value="No"
                                                        {{ old('material_status', $user->patient?->material_status) == 'No' ? 'selected' : '' }}>
                                                        No</option>
                                                </select>
                                                @error('material_status')
                                                    <span class="text-danger"><strong>{{ $message }}</strong></span>
                                                @enderror
                                            </div>

                                        <div class="text-end">
                                            <button type="submit" class="btn btn-sm btn-info btn-lg mt-4">Save
                                                Changes</button>
                                        </div>
                                    </div>

                                    </div>
                                    <div class="p-3 mt-4 col-md-10 border-radius-lg" id="divthree"
                                        style="border: 1px solid rgb(208, 208, 208);">
                                        <div class="d-lg-flex">
                                            <h6>Address Details</h6>
                                            <div class="ms-auto">
                                                <button type="button" class="btn btn-sm  btn-outline-secondary btn-lg  "
                                                    onclick="switchEditDocument()">Edit</button>
                                            </div>

                                        </div>

                                        <div class="row">
                                            <div class="col-md-5 mb-1 gap-4">
                                                <p class="text-sm font-weight-bold text-dark">Street Address</p>
                                                <p class="text-sm font-weight-normal">{{ $user->patient?->street_address }}</p>
                                            </div>
                                            <div class="col-md-5 mb-1  gap-4">
                                                <p class="text-sm font-weight-bold text-dark">City</p>
                                                <p class="text-sm font-weight-normal">{{ $user->patient?->city }}</p>
                                            </div>

                                            <div class="col-md-5 mb-1  gap-4">
                                                <p class="text-sm font-weight-bold text-dark">State</p>
                                                <p class="text-sm font-weight-normal">{{ $user->patient?->state }}</p>
                                            </div>
                                            <div class="col-md-5 mb-1  gap-4">
                                                <p class="text-sm font-weight-bold text-dark">Zip Code</p>
                                                <p class="text-sm font-weight-normal">{{ $user->patient?->zip_code }}</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="p-3 mt-4 col-md-10 border-radius-lg" id="divfour"
                                        style="display: none;border: 1px solid rgb(208, 208, 208);">
                                        <h6>Address Details</h6>
                                        <div class="row mt-2">
                                            <div class="col-md-6">
                                                <label class="form-label  mb-0 text-xs font-weight-bold">Street
                                                    Address</label>
                                                <div class="input-group input-group-outline mb-3">
                                                    <input type="text" value="{{ $user->patient?->street_address }}" name="street_address" class="form-control" placeholder="112 hawkin street">
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label  mb-0 text-xs font-weight-bold">City</label>
                                                <div class="input-group input-group-outline mb-3">
                                                    <input type="text" value="{{ $user->patient?->city }}" name="city" class="form-control" placeholder="California">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label  mb-0 text-xs font-weight-bold">State</label>
                                                <div class="input-group input-group-outline mb-3">
                                                    <input type="text" value="{{ $user->patient?->state }}" name="state" class="form-control" placeholder="united state">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label   mb-0 text-xs font-weight-bold">Zip
                                                    Code</label>
                                                <div class="input-group input-group-outline mb-3">
                                                    <input type="text" value="{{ $user->patient?->zip_code }}" name="zip_code" class="form-control" placeholder="0000">
                                                </div>
                                            </div>


                                        </div>
                                        <div class="text-end">
                                            <button type="submit" class="btn btn-sm btn-info btn-lg mt-4">Save
                                                Changes</button>
                                        </div>
                                    </div>

                                </form>
                        </div>
                        <div class="tab-pane fade  " id="v-pills-Vaccine" role="tabpanel"
                            aria-labelledby="v-pills-Vaccine-tab">
                            <form method="POST" action="{{ route('patient.profile.change.password') }}">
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
@endsection
