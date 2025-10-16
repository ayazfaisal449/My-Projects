@extends('admin.layouts.master')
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
                            <div>
                                <!-- Nav tabs -->
                                <ul class="nav nav-tabs bg-light">
                                    <li class="nav-item">
                                        <a class="nav-link active" data-text="Personal Information" data-bs-toggle="tab"
                                            href="#Board">Personal
                                            Information</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-text="Update Password" data-bs-toggle="tab"
                                            href="#updatepassword">Update Password</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-text="Templates" data-bs-toggle="tab"
                                            href="#templates">Templates</a>
                                    </li>
                                    {{-- <li class="nav-item">
                                        <a class="nav-link" data-text="Case Types" data-bs-toggle="tab" href="#caseTypes">Case Types</a>
                                    </li> --}}
                                    <li class="nav-item">
                                        <a class="nav-link" data-text="Coupons" data-bs-toggle="tab"
                                            href="#coupons">Coupons</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-text="Website Setting" data-bs-toggle="tab"
                                            href="#wbsite_setting">Website Setting</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-text="Promotional Emails" data-bs-toggle="tab"
                                            href="#promotional_emails">Promotional Emails</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-text="Subscribers" data-bs-toggle="tab"
                                            href="#Subscribers_tab">Subscribers</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-text="Plans" data-bs-toggle="tab"
                                            href="#package_plans">Plans</a>
                                    </li>
                                </ul>

                                <!-- Tab panes -->
                                <div class="tab-content">
                                    <!-- Board -->
                                    <div class="tab-pane container active" id="Board">
                                        <div class=" row mt-2">
                                            <div class="d-flex justify-content-between">
                                                <h6></h6> <a href="{{ route('setting.edit', 120) }}"><span
                                                        class="material-symbols-outlined text-success">
                                                        edit_square
                                                    </span></a>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="row align-items-center">

                                                    <div class="col-lg-2 col-md-2 col-sm-4 mt-sm-0  mb-5">
                                                        <form id="myForm" action="{{ route('admin.image.update') }}"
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
                                                    <div class="col-lg-5 col-md-5 col-sm-4">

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
                                                                    {{ Auth::user()->address ?? '' }}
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
                                        <form action="{{ route('admin.password.update') }}" method="POST"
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
                                    <div class="tab-pane  fade mt-3" id="templates">
                                        <!-- templates -->
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="card">
                                                    <div class="row ">
                                                        <div class="col-lg-12">

                                                            <div class="table-responsive">
                                                                <table class="table align-items-center mb-0">
                                                                    <thead style="background-color: #F4F6F8;">
                                                                        <tr>
                                                                            <th class="text-xs font-weight-bolder  "
                                                                                style="text-transform: none;">
                                                                                <div>
                                                                                    <div class="d-flex px-3 mb-0  ">
                                                                                        <div class="form-check my-auto">
                                                                                            <input
                                                                                                class="form-check-input customCheckhead"
                                                                                                type="checkbox">
                                                                                        </div>
                                                                                        Title
                                                                                    </div>
                                                                                </div>
                                                                            </th>
                                                                            <th class=" text-xs font-weight-bolder  ps-2">
                                                                                Date</th>
                                                                            <th
                                                                                class="text-center  text-xs font-weight-bolder ">
                                                                                Action</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        @foreach ($templates as $template)
                                                                            <tr>
                                                                                <td>
                                                                                    <div>
                                                                                        <div class="d-flex px-3 mb-0  ">
                                                                                            <div
                                                                                                class="form-check my-auto">
                                                                                                <input
                                                                                                    class="form-check-input"
                                                                                                    type="checkbox"
                                                                                                    id="customCheck1">
                                                                                            </div>
                                                                                            <a
                                                                                                href="{{ route('admin.template.edit', encrypt($template->id)) }}">
                                                                                                <p
                                                                                                    class="mb-0 py-1 mx-2 font-weight-normal text-xs">
                                                                                                    {{ $template->title ?? '' }}
                                                                                                </p>
                                                                                            </a>
                                                                                        </div>
                                                                                    </div>
                                                                                </td>
                                                                                <td
                                                                                    class="text-left  font-weight-normal text-xs">
                                                                                    {{ $template->created_at->format('Y-m-d H:i A') }}
                                                                                </td>
                                                                                <td class="align-middle text-center">
                                                                                    <a href="{{ route('admin.template.edit', encrypt($template->id)) }}"
                                                                                        data-bs-toggle="tooltip"
                                                                                        data-bs-original-title="Preview product">
                                                                                        <i
                                                                                            class="material-icons text-secondary position-relative text-lg">visibility</i>
                                                                                    </a>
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
                                    <div class="tab-pane fade mt-3" id="caseTypes">
                                        <!-- Case Type -->
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="card">
                                                    <div class="col-lg-12 mx-2 p-3 d-flex justify-content-end">
                                                        <a>
                                                            {{-- <button type="button" class="btn btn-ls  mb-0 text-white btn_base_color"
                                                          data-bs-toggle="modal"
                                                          data-bs-target="#casetype"
                                                            style="background: #01de98;text-transform: none;margin-left: -10px; ">Add New Case Type</button> --}}
                                                        </a>
                                                    </div>
                                                    <div class="row ">
                                                        <div class="col-lg-12">

                                                            <div class="table-responsive">
                                                                <table class="table align-items-center mb-0">
                                                                    <thead style="background-color: #F4F6F8;">
                                                                        <tr>
                                                                            <th class="text-xs font-weight-bolder  ps-2 ">
                                                                                Title

                                                                            </th>
                                                                            <th class=" text-xs font-weight-bolder  ps-2">
                                                                                Date</th>
                                                                            <th
                                                                                class="text-center  text-xs font-weight-bolder ">
                                                                                Action</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        @foreach ($caseTypes as $type)
                                                                            <tr>
                                                                                <td
                                                                                    class="text-left  font-weight-normal text-xs">
                                                                                    {{ $type->title ?? '' }}

                                                                                </td>
                                                                                <td
                                                                                    class="text-left  font-weight-normal text-xs">
                                                                                    {{ $template->created_at->format('Y-m-d H:i A') }}
                                                                                </td>
                                                                                <td class="align-middle text-center">
                                                                                    <a href="javascript:;"
                                                                                        onclick="editType({{ $type }})">
                                                                                        <i
                                                                                            class="material-icons text-secondary position-relative text-lg">edit</i>
                                                                                    </a>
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
                                    <div class="tab-pane fade mt-3" id="coupons">
                                        <!-- Case Type -->
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="card">
                                                    <div class="col-lg-12 mx-2 p-3 d-flex justify-content-start">
                                                        <div class="row">
                                                            <form action="{{ route('admin.CouponSubmit') }}"
                                                                method="POST">
                                                                @csrf

                                                                <div class="input-group mb-3 col-md-12">
                                                                    <label for="code">Code
                                                                        <input type="text" class="form-control"
                                                                            id="code" name="code"
                                                                            placeholder="Enter Code"
                                                                            style="border: 1px solid rgb(231, 231, 231); padding:3px;"
                                                                            required>
                                                                    </label>
                                                                    &nbsp;&nbsp;&nbsp;
                                                                    <label for="amount">Amount
                                                                        <input type="number" class="form-control"
                                                                            id="amount" name="amount"
                                                                            placeholder="Enter Amount"
                                                                            style="border: 1px solid rgb(231, 231, 231); padding:3px;"
                                                                            required>
                                                                    </label>
                                                                    &nbsp;&nbsp;&nbsp;
                                                                    <label for="type">Type
                                                                        <select name="type" id="type"
                                                                            class="form-control"
                                                                            style="border: 1px solid rgb(231, 231, 231); padding:3px;">
                                                                            <option value="flat">Flat</option>
                                                                            <option value="percentage">Percentage</option>
                                                                        </select>
                                                                    </label>
                                                                    &nbsp;&nbsp;&nbsp;
                                                                    <label for="package">Package
                                                                        <select name="package" id="package"
                                                                            class="form-control"
                                                                            style="border: 1px solid rgb(231, 231, 231); padding:3px;">
                                                                            <option value="{{ basicPlan()->id }}">
                                                                                {{ basicPlan()->name }}</option>
                                                                            <option value="{{ premiumPlan()->id }}">
                                                                                {{ premiumPlan()->name }}</option>
                                                                            <option value="8">Everguard</option>
                                                                            <option value="{{ TrustMaxPlan()->id }}">
                                                                                {{ TrustMaxPlan()->name }}
                                                                            </option>
                                                                        </select>
                                                                    </label>
                                                                    &nbsp;&nbsp;&nbsp;

                                                                    <button type="submit" class="btn btn-primary btn-sm"
                                                                        style="margin-top: 20px;">Save</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    <div class="row ">
                                                        <div class="col-lg-12">

                                                            <div class="table-responsive">
                                                                <table class="table align-items-center mb-0">
                                                                    <thead style="background-color: #F4F6F8;">
                                                                        <tr>
                                                                            <th class="text-sm font-weight-bolder ps-2">
                                                                                Code</th>
                                                                            <th class="text-sm font-weight-bolder ps-2">
                                                                                Amount</th>
                                                                            <th class="text-sm font-weight-bolder ps-2">
                                                                                Type</th>
                                                                            <th class="text-sm font-weight-bolder ps-2">
                                                                                Package</th>
                                                                            <th class="text-sm font-weight-bolder ps-2">
                                                                                Status</th>
                                                                            <th
                                                                                class="text-center text-sm font-weight-bolder">
                                                                                Action</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        @foreach ($coupons as $coupon)
                                                                            <tr>
                                                                                <td
                                                                                    class="text-left font-weight-normal text-sm">
                                                                                    {{ $coupon->coupon_code ?? 'N/A' }}
                                                                                </td>
                                                                                <td
                                                                                    class="text-left font-weight-normal text-sm">
                                                                                    {{ $coupon->amount ?? 'N/A' }}</td>
                                                                                <td
                                                                                    class="text-left font-weight-normal text-sm">
                                                                                    {{ ucwords($coupon->type ?? 'N/A') }}
                                                                                </td>
                                                                                <td
                                                                                    class="text-left font-weight-normal text-sm">
                                                                                    {{ ucwords($coupon->package ?? 'N/A') }}
                                                                                </td>
                                                                                <td
                                                                                    class="text-left font-weight-normal text-sm">
                                                                                    <span
                                                                                        class="text-{{ $coupon->status == 'active' ? 'success' : 'danger' }} text-bold p-1">{{ ucwords($coupon->status ?? 'N/A') }}</span>
                                                                                </td>
                                                                                <td
                                                                                    class="text-left font-weight-normal text-sm">
                                                                                    @php
                                                                                        $status =
                                                                                            $coupon->status == 'active'
                                                                                                ? 'inactive'
                                                                                                : 'active';
                                                                                    @endphp
                                                                                    <a
                                                                                        href="{{ url('admin/setting/status_update/' . $coupon->id . '/' . $status) }}"><i
                                                                                            class="fa fa-{{ $coupon->status == 'active' ? 'toggle-on' : 'toggle-off' }} fa-lg text-success"></i></a>
                                                                                    |
                                                                                    <a href="#"
                                                                                        data-bs-toggle="modal"
                                                                                        data-bs-target="#editCoupon{{ $coupon->id }}"><i
                                                                                            class="fa fa-pencil fa-lg text-success"></i></a>
                                                                                    |
                                                                                    <a href="{{ url('admin/setting/delete_coupon/' . $coupon->id) }}"
                                                                                        onclick="confirm('Do you really want to delete the coupon');"><i
                                                                                            class="fa fa-times fa-lg text-danger"></i></a>
                                                                                    {{-- start edit coupon modal --}}
                                                                                    <div class="modal fade"
                                                                                        id="editCoupon{{ $coupon->id }}"
                                                                                        tabindex="-1"
                                                                                        aria-labelledby="exampleModalLabel"
                                                                                        aria-hidden="true">
                                                                                        <div class="modal-dialog">
                                                                                            <div class="modal-content">
                                                                                                <div class="modal-header">
                                                                                                    <h5 class="modal-title"
                                                                                                        id="exampleModalLabel">
                                                                                                        Edit Coupon</h5>
                                                                                                    <button type="button"
                                                                                                        class="btn-close"
                                                                                                        data-bs-dismiss="modal"
                                                                                                        aria-label="Close"></button>
                                                                                                </div>
                                                                                                <div class="modal-body">
                                                                                                    <form
                                                                                                        action="{{ route('admin.CouponUpdate') }}"
                                                                                                        method="POST">
                                                                                                        @csrf
                                                                                                        <input
                                                                                                            type="hidden"
                                                                                                            name="coupon_id"
                                                                                                            value="{{ $coupon->id }}">
                                                                                                        <div
                                                                                                            class="row mb-2">
                                                                                                            <h6
                                                                                                                class="my-0 text-xs">
                                                                                                                Code<sup
                                                                                                                    class="text-danger">*</sup>
                                                                                                            </h6>
                                                                                                            <div
                                                                                                                class="input-group input-group-outline">
                                                                                                                <input
                                                                                                                    type="text"
                                                                                                                    class="form-control"
                                                                                                                    name="code"
                                                                                                                    required=""
                                                                                                                    autocomplete="off"
                                                                                                                    value="{{ $coupon->coupon_code }}">
                                                                                                            </div>
                                                                                                        </div>
                                                                                                        <div
                                                                                                            class="row mb-2">
                                                                                                            <h6
                                                                                                                class="my-0 text-xs">
                                                                                                                Amount<sup
                                                                                                                    class="text-danger ">*</sup>
                                                                                                            </h6>
                                                                                                            <div
                                                                                                                class="input-group input-group-outline">
                                                                                                                <input
                                                                                                                    type="text"
                                                                                                                    class="form-control"
                                                                                                                    name="amount"
                                                                                                                    required=""
                                                                                                                    autocomplete="off"
                                                                                                                    value="{{ $coupon->amount }}">
                                                                                                            </div>
                                                                                                        </div>
                                                                                                        <div
                                                                                                            class="row mb-2">
                                                                                                            <h6
                                                                                                                class="my-0 text-xs">
                                                                                                                Type<sup
                                                                                                                    class="text-danger ">*</sup>
                                                                                                            </h6>
                                                                                                            <div
                                                                                                                class="input-group input-group-outline">
                                                                                                                <select
                                                                                                                    name="type"
                                                                                                                    id=""
                                                                                                                    class="form-control">
                                                                                                                    <option
                                                                                                                        value="flat"
                                                                                                                        {{ $coupon->type == 'flat' ? 'selected' : '' }}>
                                                                                                                        Flat
                                                                                                                    </option>
                                                                                                                    <option
                                                                                                                        value="percentage"
                                                                                                                        {{ $coupon->type == 'percentage' ? 'selected' : '' }}>
                                                                                                                        Percentage
                                                                                                                    </option>
                                                                                                                </select>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                        <div
                                                                                                            class="row mb-2">
                                                                                                            <h6
                                                                                                                class="my-0 text-xs">
                                                                                                                Package<sup
                                                                                                                    class="text-danger">*</sup>
                                                                                                            </h6>
                                                                                                            <div
                                                                                                                class="input-group input-group-outline">
                                                                                                                <select
                                                                                                                    name="package"
                                                                                                                    id=""
                                                                                                                    class="form-control">
                                                                                                                    <option
                                                                                                                        value="{{ basicPlan()->id }}"
                                                                                                                        {{ $coupon->package == basicPlan()->name ? 'selected' : '' }}>
                                                                                                                        {{ basicPlan()->name }}
                                                                                                                    </option>
                                                                                                                    <option
                                                                                                                        value="{{ premiumPlan()->id }}"
                                                                                                                        {{ $coupon->package == premiumPlan()->name ? 'selected' : '' }}>
                                                                                                                        {{ premiumPlan()->name }}
                                                                                                                    </option>
                                                                                                                    <option
                                                                                                                        value="8"
                                                                                                                        {{ $coupon->package == 'Everguard' ? 'selected' : '' }}>
                                                                                                                        EverGuard
                                                                                                                    </option>
                                                                                                                    <option
                                                                                                                        value="{{ TrustMaxPlan()->id }}"
                                                                                                                        {{ $coupon->package == TrustMaxPlan()->name ? 'selected' : '' }}>
                                                                                                                        {{ TrustMaxPlan()->name }}
                                                                                                                    </option>
                                                                                                                </select>
                                                                                                            </div>
                                                                                                        </div>

                                                                                                </div>
                                                                                                <div class="modal-footer">
                                                                                                    <button type="button"
                                                                                                        class="btn btn-secondary"
                                                                                                        data-bs-dismiss="modal">Close</button>
                                                                                                    <button type="submit"
                                                                                                        class="btn btn-primary">Save
                                                                                                        changes</button>
                                                                                                </div>
                                                                                                </form>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    {{-- End edit coupon modal --}}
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
                                    <div class="tab-pane fade mt-3" id="wbsite_setting">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="card">
                                                    <div class="col-lg-12 mx-2 p-3 d-flex justify-content-start">
                                                        <div class="row">
                                                            <h4>Website Setting</h4>
                                                            <form role="form"
                                                                action="{{ route('admin.website.setting') }}"
                                                                method="POST" enctype="multipart/form-data">
                                                                @csrf
                                                                <div
                                                                    class="row  justify-content-center align-items-center p-4">
                                                                    <div class="row">
                                                                        <div
                                                                            class="col-lg-12 col-sm-12 d-flex flex-wrap justify-content-between">
                                                                            <div class="col-lg-6 px-3 col-sm-6">
                                                                                <h6>Address<span
                                                                                        class="text-danger">*</span></h6>
                                                                                <div class="input-group input-group-outline mb-3"
                                                                                    style="border-color: #384B6B !important;">
                                                                                    <input type="text"
                                                                                        class="form-control"
                                                                                        value="{{ websiteSetting()?->address ?? '' }}"
                                                                                        placeholder="Enter Address"
                                                                                        name="address" required>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-lg-6 col-sm-6 ">
                                                                                <h6>Pnone<span class="text-danger">*</span>
                                                                                </h6>
                                                                                <div
                                                                                    class="input-group input-group-outline mb-3">
                                                                                    <input type="text" name="phone"
                                                                                        value=" {{ websiteSetting()?->phone ?? '' }}"
                                                                                        placeholder="Enter Phone number"
                                                                                        required class="form-control">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mt-2">
                                                                        <div
                                                                            class="col-lg-12 col-sm-12 d-flex flex-wrap justify-content-between">
                                                                            <div class="col-lg-6 col-sm-6 px-3">
                                                                                <h6>Email<span class="text-danger">*</span>
                                                                                </h6>
                                                                                <div
                                                                                    class="input-group input-group-outline mb-3">
                                                                                    <input type="email"
                                                                                        class="form-control"
                                                                                        value="{{ websiteSetting()?->email ?? '' }}"
                                                                                        placeholder="Enter Email"
                                                                                        name="email" required>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-lg-6 col-sm-6 px-1">
                                                                                <h6>Copyright<span
                                                                                        class="text-danger">*</span></h6>
                                                                                <div
                                                                                    class="input-group input-group-outline mb-3">
                                                                                    <input type="text"
                                                                                        value="{{ websiteSetting()?->copyright ?? '' }}"
                                                                                        name="copyright"
                                                                                        placeholder="Enter website copyright"
                                                                                        required class="form-control">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="text-end">
                                                                        {{-- <button type="button" class="btn btn-sm btn-lg mt-4 mb-0 text-dark bg-light " style="text-transform:none">Cancel</button> --}}
                                                                        <button type="submit"
                                                                            class="btn btn-sm btn-lg mt-4 mb-0 text-white"
                                                                            style="background-color: #26B86E;text-transform: none;">Save
                                                                            Changes</button>
                                                                    </div>

                                                                </div>

                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade mt-3" id="promotional_emails">
                                        <div class="row p-3">
                                            <div class="d-sm-flex justify-content-between">
                                                <div>
                                                    <h4>Promotional Emails</h4>
                                                </div>
                                                <div class="d-flex">
                                                    <button class="btn btn-icon btn-outline-dark ms-2 export"
                                                        data-type="csv" type="button">
                                                        <i class="material-icons text-xs position-relative">archive</i>
                                                        Export CSV
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">

                                                <div class="table-responsive">
                                                    <table class="table align-items-center mb-0" id="products-list">
                                                        <thead style="background-color: #F4F6F8;">
                                                            <tr>
                                                                <th class="text-xs font-weight-bolder">
                                                                    #
                                                                </th>
                                                                <th class="text-xs font-weight-bolder  ps-2">
                                                                    Email
                                                                </th>
                                                                <th class=" text-xs font-weight-bolder  ps-2">
                                                                    Date</th>
                                                                <th class="text-center  text-xs font-weight-bolder ">
                                                                    Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach (PromotionalEmails() as $email)
                                                                <tr>
                                                                    <td class="text-left  font-weight-normal text-xs">
                                                                        {{ $loop->iteration }}
                                                                    </td>
                                                                    <td
                                                                        class="text-left  font-weight-normal text-xs  ps-2">
                                                                        {{ $email->email ?? '' }}
                                                                    </td>
                                                                    <td
                                                                        class="text-left  font-weight-normal text-xs  ps-2">
                                                                        {{ $email->created_at->format('Y-m-d H:i A') }}
                                                                    </td>
                                                                    <td class="align-middle text-center">
                                                                        <form class="d-inline-block"
                                                                            action="{{ route('admin.promotional.email.delete', $email->id) }}"
                                                                            method="POST">
                                                                            @csrf
                                                                            @method('DELETE')
                                                                            <button type="submit"
                                                                                class=" dropdown-item  show-alert-delete-box px-0 text-bold"
                                                                                id="delete">
                                                                                <i
                                                                                    class="material-symbols-outlined text-danger position-relative text-lg">delete</i>
                                                                            </button>
                                                                        </form>
                                                                    </td>
                                                                </tr>
                                                            @endforeach

                                                        </tbody>
                                                    </table>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade mt-3" id="Subscribers_tab">
                                        <div class="row p-3">
                                            <div class="d-sm-flex justify-content-between">
                                                <div>
                                                    <h4>Subscribers</h4>
                                                </div>
                                                <div class="d-flex">
                                                    <button class="btn btn-icon btn-outline-dark ms-2 export"
                                                        data-type="csv" type="button">
                                                        <i class="material-icons text-xs position-relative">archive</i>
                                                        Export CSV
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">

                                                <div class="table-responsive">
                                                    <table class="table align-items-center mb-0" id="subscribers-list">
                                                        <thead style="background-color: #F4F6F8;">
                                                            <tr>
                                                                <th class="text-xs font-weight-bolder">
                                                                    #
                                                                </th>
                                                                <th class="text-xs font-weight-bolder  ps-2">
                                                                    Email
                                                                </th>
                                                                <th class=" text-xs font-weight-bolder  ps-2">
                                                                    Subscribe At</th>
                                                                <th class="text-center  text-xs font-weight-bolder ">
                                                                    Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach (subscribers() as $email)
                                                                <tr>
                                                                    <td class="text-left  font-weight-normal text-xs">
                                                                        {{ $loop->iteration }}
                                                                    </td>
                                                                    <td
                                                                        class="text-left  font-weight-normal text-xs  ps-2">
                                                                        {{ $email->email ?? '' }}
                                                                    </td>
                                                                    <td
                                                                        class="text-left  font-weight-normal text-xs  ps-2">
                                                                        {{ $email->created_at->format('Y-m-d H:i A') }}
                                                                    </td>
                                                                    <td class="align-middle text-center">
                                                                        <form class="d-inline-block"
                                                                            action="{{ route('admin.subscriber.email.delete', $email->id) }}"
                                                                            method="POST">
                                                                            @csrf
                                                                            @method('DELETE')
                                                                            <button type="submit"
                                                                                class=" dropdown-item  show-alert-delete-box2 px-0 text-bold"
                                                                                id="delete">
                                                                                <i
                                                                                    class="material-symbols-outlined text-danger position-relative text-lg">delete</i>
                                                                            </button>
                                                                        </form>
                                                                    </td>
                                                                </tr>
                                                            @endforeach

                                                        </tbody>
                                                    </table>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade mt-3" id="package_plans">
                                        <div class="row p-3">
                                            <div class="d-sm-flex justify-content-between">
                                                <div>
                                                    <h4>Package Plans</h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="table-responsive">
                                                    <table class="table align-items-center mb-0" id="products-list">
                                                        <thead style="background-color: #F4F6F8;">
                                                            <tr>
                                                                <th class="text-xs font-weight-bolder  ps-2">
                                                                    #
                                                                </th>
                                                                <th class="text-xs font-weight-bolder  ps-2">
                                                                    Package Name
                                                                </th>
                                                                <th class="text-xs font-weight-bolder  ps-2">
                                                                    Price
                                                                </th>
                                                                <th class=" text-xs font-weight-bolder  ps-2">
                                                                    Date</th>
                                                                <th class="text-center  text-xs font-weight-bolder ">
                                                                    Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach (planList() as $plan)
                                                                <tr>
                                                                    <td class="text-left  font-weight-normal text-xs">
                                                                        {{ $loop->iteration }}
                                                                    </td>
                                                                    <td class="text-left  font-weight-normal text-xs">
                                                                        {{ $plan->name ?? '' }}
                                                                    </td>
                                                                    <td class="text-left  font-weight-normal text-xs">
                                                                        {{ $plan->amount ?? '' }}
                                                                    </td>
                                                                    <td class="text-left  font-weight-normal text-xs">
                                                                        {{ $plan->created_at->format('Y-m-d H:i A') }}
                                                                    </td>
                                                                    <td class="align-middle text-center">
                                                                        <a href="javascript:;"
                                                                            onclick="editPlan({{ $plan }})">
                                                                            <i
                                                                                class="material-icons text-secondary position-relative text-lg">edit</i>
                                                                        </a>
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
        <!-- ------------------------------------------------------------------Modal 1--------------------------------------------------------------------- -->
        <div class="modal fade" id="casetype" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title font-weight-normal" id="exampleModalLabel">Add New Case Type</h5>
                        <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('admin.casetype.store') }}" method="POST">
                            @csrf
                            <div class="row mb-2">
                                <h6 class="my-0 text-xs">Title<sup class="text-danger ">*</sup></h6>
                                <div class="input-group input-group-outline">
                                    <input type="text" class="form-control" name="title" required
                                        autocomplete="off">
                                </div>
                            </div>
                            <div class="modal-footer ">
                                <button type="submit" style="margin-bottom:0px ;    margin-top: 4px;"
                                    data-bs-dismiss="modal" aria-label="Close"
                                    class="btn btn-sm py-2  btn_base_color text-white">Add</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- ------------------------------------------------------------------edit 1--------------------------------------------------------------------- -->
        <div class="modal fade" id="editcasetype" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title font-weight-normal" id="exampleModalLabel">Edit Case Type</h5>
                        <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('admin.casetype.edit') }}" method="POST">
                            @csrf
                            <input type="hidden" id="edit_id" name="id">
                            <div class="row mb-2">
                                <h6 class="my-0 text-xs">Title<sup class="text-danger ">*</sup></h6>
                                <div class="input-group input-group-outline">
                                    <input type="text" id="edit_typetitle" value="" class="form-control"
                                        name="title" required autocomplete="off">
                                </div>
                            </div>
                            <div class="modal-footer ">
                                <button type="submit" style="margin-bottom:0px ;    margin-top: 4px;"
                                    data-bs-dismiss="modal" aria-label="Close"
                                    class="btn btn-sm py-2  btn_base_color text-white">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- ------------------------------------------------------------------Plan 1--------------------------------------------------------------------- -->
        <div class="modal fade" id="planModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title font-weight-normal" id="exampleModalLabel">Edit Plan</h5>
                        <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('admin.plan.update') }}" method="POST">
                            @csrf
                            <input type="hidden" id="plan_id" name="id">
                            <div class="row mb-2">
                                <h6 class="my-0 text-xs">Plan Name<sup class="text-danger ">*</sup></h6>
                                <div class="input-group input-group-outline">
                                    <input type="text" id="edit_name" value="" class="form-control"
                                        name="name" required autocomplete="off">
                                </div>
                            </div>
                            <div class="row mb-2">
                                <h6 class="my-0 text-xs">price<sup class="text-danger ">*</sup></h6>
                                <div class="input-group input-group-outline">
                                    <input type="text" id="edit_price" value="" class="form-control"
                                        name="amount" required autocomplete="off">
                                </div>
                            </div>
                            <div class="modal-footer ">
                                <button type="submit" style="margin-bottom:0px ;    margin-top: 4px;"
                                    data-bs-dismiss="modal" aria-label="Close"
                                    class="btn btn-sm py-2  btn_base_color text-white">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endsection
    @section('script')
        <script>
            $(".nav-tabs .nav-link").on('click', function() {
                let dataText = $(this).attr('data-text');
                $('.tabs_text').text(dataText);
            })
        </script>
        <script>
            function editType(data) {

                $('#edit_id').val(data.id)
                $('#edit_typetitle').val(data.title)
                $('#editcasetype').modal('show');

            }

            function editPlan(data) {

                $('#plan_id').val(data.id)
                $('#edit_name').val(data.name);
                $('#edit_price').val(data.amount);
                $('#planModal').modal('show');

            }
        </script>
        <script>
            if (document.getElementById('products-list')) {
                const dataTableSearch = new simpleDatatables.DataTable("#products-list", {
                    searchable: true,
                    fixedHeight: false,
                    perPage: 5
                });

                document.querySelectorAll(".export").forEach(function(el) {
                    el.addEventListener("click", function(e) {
                        var type = el.dataset.type;

                        var data = {
                            type: type,
                            filename: "material-" + type,
                        };

                        if (type === "csv") {
                            data.columnDelimiter = "|";
                        }

                        dataTableSearch.export(data);
                    });
                });

            };

            if (document.getElementById('subscribers-list')) {
                const dataTableSearch = new simpleDatatables.DataTable("#subscribers-list", {
                    searchable: true,
                    fixedHeight: false,
                    perPage: 5
                });

                document.querySelectorAll(".export").forEach(function(el) {
                    el.addEventListener("click", function(e) {
                        var type = el.dataset.type;

                        var data = {
                            type: type,
                            filename: "material-" + type,
                        };

                        if (type === "csv") {
                            data.columnDelimiter = "|";
                        }

                        dataTableSearch.export(data);
                    });
                });

            };
        </script>
        <script type="text/javascript">
            $('.show-alert-delete-box2').click(function(event) {
                var form = $(this).closest("form");
                var name = $(this).data("name");
                event.preventDefault();
                swal({
                    title: "Are you sure you want to delete this record?",
                    text: "If you delete this, it will be gone forever.",
                    icon: "warning",
                    type: "warning",
                    buttons: ["Cancel","Yes!"],
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((willDelete) => {
                    if (willDelete) {
                        form.submit();
                    }
                });
            });
        </script>
    @endsection
