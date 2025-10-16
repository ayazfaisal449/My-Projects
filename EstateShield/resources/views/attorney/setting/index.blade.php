@extends('attorney.layouts.master')
@section('style')
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Sharp:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />

    <style>
        .choices__inner {
            border: 1px solid #d2d6da;
        }

        .choices__input {
            background-image: none !important;
        }

        .nav-link {
            color: inherit;
        }

        .nav-tabs .nav-link.active {
            border-bottom: 4px solid #26B86E;
            background: inherit;
        }

        .nav-tabs .nav-link {
            border: none;
        }
    </style>
@endsection
@section('content')
    <div class="container-fluid py-2" style="overflow: hidden;">
        <div class="">
            <div class="d-flex justify-content-between">
                <div class="col-lg-8">
                    <h6 class="mb-0">Settings </h6>
                    <div class="d-flex">
                        <p class="font-weight-bolder text-xs">Settings</p>
                        <ul>
                            <li class="text-xs tabs_text">Personal Information</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="row  ">
                        <div class="col-lg-12">
                            <div class="container" style="padding: 0px;">
                                <!-- Nav tabs -->
                                <ul class="nav nav-tabs bg-light">
                                    <li class="nav-item">
                                        <a class="nav-link active" data-text="Personal Information" data-bs-toggle="tab"
                                            href="#Board">Personal Information</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-text="Update Password" data-bs-toggle="tab"
                                            href="#updatepassword">Update Password</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-text="Update Password" data-bs-toggle="tab"
                                            href="#connectedDevices">Connected Devices </a>
                                    </li>
                                </ul>

                                <!-- Tab panes -->
                                <div class="tab-content">
                                    <!-- Board -->
                                    <div class="tab-pane container active" id="Board">
                                        <div class=" row mt-2">
                                            <div class="d-flex justify-content-between">
                                                <h6></h6> <a href="{{ route('atsetting.edit', encrypt(Auth::id())) }}"><span
                                                        class="material-symbols-outlined text-success">
                                                        edit_square
                                                    </span></a>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="row align-items-center">
                                                    <div class="col-lg-2 col-md-2 col-sm-4 mt-sm-0  mb-5">

                                                        <form id="myForm" action="{{ route('attorney.image.update') }}"
                                                            method="POST" enctype="multipart/form-data"
                                                            style="text-align:center">
                                                            @csrf
                                                            <input type="hidden" name="id"
                                                                value="{{ Auth::user()->id }}">
                                                            <div class="avatar avatar-xl position-relative mt-2"
                                                                style="width: 100px !important">
                                                                <div class=" position-relative image-box cursor-pointer">
                                                                    @if (auth::user()->image)
                                                                        <img src="{{ auth::user()->image ?? '' }}"
                                                                            style="width: 100px !important;height: 100px !important">
                                                                    @else
                                                                        <img style="width: 100px !important;height: 100px !important"
                                                                            src="{{ asset('backend/assets/img/default_icon.png') }}"
                                                                            alt="bruce" class="w-100 rounded shadow-sm">
                                                                    @endif
                                                                </div>
                                                                <div class="controls" style="display: none;">
                                                                    <input type="file" class="form-control"
                                                                        id="profile_img" name="image" />
                                                                </div>
                                                            </div>
                                                        </form>
                                                        {{-- <h6 class="mb-1 mt-3 font-weight-bolder">
                                                       Update Image
                                                    </h6> --}}
                                                    </div>
                                                    <div class="col-lg-5  col-md-5 col-sm-4">

                                                        <div class="row">
                                                            <div class="col-md-4 col-4">
                                                                <p class="mb-0 font-weight-normal text-sm">
                                                                    Name :
                                                                </p>
                                                                <p class="mb-0 font-weight-normal text-sm mt-3">
                                                                    Contact# :
                                                                </p>
                                                            </div>
                                                            <div class="col-md-8 col-8">
                                                                <p class="mb-0 font-weight-normal text-sm ">
                                                                    {{ Auth::user()->full_name ?? '' }}
                                                                </p>
                                                                <p class="mb-0 font-weight-normal text-sm mt-3">
                                                                    {{ Auth::user()->contact ?? '' }}
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-5  col-md-5 col-sm-4">

                                                        <div class="row">
                                                            <div class="col-md-4 col-4">
                                                                <p class="mb-0 font-weight-normal text-sm">
                                                                    Email :
                                                                </p>
                                                                <p class="mb-0 font-weight-normal text-sm mt-3">
                                                                    Address# :
                                                                </p>
                                                            </div>
                                                            <div class="col-md-8 col-8">
                                                                <p class="mb-0 font-weight-normal text-sm ">
                                                                    {{ Auth::user()->email ?? '' }}
                                                                </p>
                                                                <p class="mb-0 font-weight-normal text-sm mt-3">
                                                                    {{ Auth::user()->address ?? 'NA' }}
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- List -->
                                    <div class="tab-pane container conta fade mt-3" id="updatepassword">
                                        <form action="{{ route('attorney.password.update') }}" method="POST"
                                            enctype="multipart/form-data">
                                            @csrf
                                            <div class="col-lg-12">
                                                <h5 class="font-weight-bold text-ls">Update Password</h5>
                                            </div>
                                            <div class="row my-1">
                                                <div class="col-lg-12 col-sm-12">

                                                    <div class="input-group input-group-outline mb-1">
                                                        <label class="form-label">Old Password</label>
                                                        <input type="password"
                                                            class="form-control @error('old_password') is-invalid @enderror"
                                                            id="oldPasswordInput" name="old_password">
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="row my-1">
                                                <div class="col-lg-12 col-sm-12 ">

                                                    <div class="input-group input-group-outline mb-1">
                                                        <label class="form-label">New Password</label>
                                                        <input type="password"
                                                            class="form-control  @error('new_password') is-invalid @enderror"
                                                            id="newPasswordInput" name="new_password">
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="row ">
                                                <div class="col-lg-12 col-sm-12 ">

                                                    <div class="input-group input-group-outline mb-1">
                                                        <label class="form-label">Confirm New Password</label>
                                                        <input type="password" class="form-control"
                                                            name="new_password_confirmation" id="confirmNewPasswordInput">
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="text-end">
                                                <button type="submit" class="btn btn-ls mt-2   text-white"
                                                    style="background-color: #01de98; text-transform: none; ">

                                                    <span class=" ">Save Changes</span></button>
                                            </div>
                                        </form>
                                    </div>
                                    <!-- History -->
                                    <div class="tab-pane container conta fade mt-3" id="connectedDevices">
                                        <div class="row mt-3 mb-3">
                                            <div class="card">
                                                <div class="row  ">
                                                    <div class="col-lg-12">

                                                        <div class="table-responsive" id="filterClients">
                                                            <table class="table align-items-center mb-0"
                                                                id="products-list">
                                                                <thead
                                                                    style="background-color: #F4F6F8;border-radius: 10px !important;">
                                                                    <tr>
                                                                        <th class="text-xs font-weight-bolder ps-1"
                                                                            style="text-transform: none;">#
                                                                        </th>
                                                                        <th class="text-xs font-weight-bolder ps-1"
                                                                            style="text-transform: none;">IP
                                                                        </th>
                                                                        <th class="text-xs font-weight-bolder ps-1"
                                                                            style="text-transform: none;">Token</th>
                                                                        <th class="text-xs font-weight-bolder ps-1"
                                                                            style="text-transform: none;"> Connected At
                                                                        </th>

                                                                        <th class="text-xs font-weight-bolder ps-1"
                                                                            style="text-transform: none;">Action</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach (userIpHistory() as $history)
                                                                        <tr>
                                                                            <td class="text-xs text-dark">
                                                                                {{ $loop->iteration }}</td>
                                                                            <td class="text-xs text-dark">
                                                                                {{ $history->ip_address ?? '' }}</td>
                                                                            <td class="text-xs text-dark">
                                                                                {{ $history->device_fingerprint ?? '' }}</td>
                                                                            <td class="text-xs text-dark">
                                                                                {{ $history->created_at->format('d-m-Y') ?? '' }}
                                                                            </td>
                                                                            <td class="text-xs text-dark">
                                                                                <div class="d-flex">
                                                                                    <form id="deleteform"
                                                                                        class="d-inline-block"
                                                                                        action="{{ route('common.ip.history.destroy', $history->id) }}"
                                                                                        method="post">
                                                                                        @csrf
                                                                                        @method('DELETE')
                                                                                        <button type="button"
                                                                                            onclick="showAlertDeleteBox(event, this)"
                                                                                            class="btn p-0 m-0  btn-sm show-alert-delete-box"
                                                                                            id="delete">
                                                                                            <span
                                                                                                class="material-symbols-outlined text-danger ">
                                                                                                delete
                                                                                            </span>
                                                                                        </button>
                                                                                    </form>
                                                                                </div>
                                                                            </td>
                                                                        </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <!--Multiple Select!-->
    {{-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script> --}}
    <script>
        document.querySelectorAll('.nav-tabs .nav-link').forEach(function(element) {
            element.addEventListener('click', function() {
                var dataText = this.getAttribute('data-text');
                document.querySelectorAll('.tabs_text').forEach(function(element) {
                    element.textContent = dataText;
                });
            });
        });
    </script>
@endsection
