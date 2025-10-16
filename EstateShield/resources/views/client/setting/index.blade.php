@extends('client.layouts.master')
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
                                            href="#Board">Personal Information</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-text="Update Password" data-bs-toggle="tab"
                                            href="#updatepassword">Update Password</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-text="Subscription" data-bs-toggle="tab"
                                            href="#subscription">Plan</a>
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
                                                <h6></h6> <a href="{{ route('csetting.edit', encrypt(Auth::id())) }}"><span
                                                        class="material-symbols-outlined text-success edit_square">
                                                        edit_square
                                                    </span></a>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="row align-items-center">
                                                    <div class="col-lg-2 col-md-2 col-sm-4 mt-sm-0  mb-5">

                                                        <form id="myForm" action="{{ route('client.image.update') }}"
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
                                                                    {{ Auth::user()->first_name ?? '' }}
                                                                    {{ Auth::user()->last_name ?? '' }}
                                                                </p>
                                                                <p class="mb-0 font-weight-normal text-sm mt-3">
                                                                    {{ Auth::user()->contact ?? 'NA' }}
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
                                                                    {{ Auth::user()->email ?? '-' }}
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
                                        <form action="{{ route('client.password.update') }}" method="POST"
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
                                    <div class="tab-pane container fade mt-3" id="subscription">
                                        <div class="row">
                                            <div class="col-md-8 col-sm-12">
                                                <div class=" mt-3">
                                                    <div class="card">
                                                        <div class="row">
                                                            <div class="col-md-8 col-sm-12 px-5 py-2  ">
                                                                <p>Subscription Plans</p>

                                                                <div class="row  ">
                                                                    <div class="col-lg-12">

                                                                        <div class="table-responsive">
                                                                            <table class="table align-items-center mb-0">
                                                                                <thead>
                                                                                    <tr>
                                                                                        <th class=" text-xs font-weight-bolder px-2"
                                                                                            style="text-transform: none;">
                                                                                            Plan Name
                                                                                        </th>
                                                                                        <th class=" text-xs font-weight-bolder px-2"
                                                                                            style="text-transform: none;">
                                                                                            Payment
                                                                                            Type</th>
                                                                                        <th class="text-xs font-weight-bolder px-2"
                                                                                            style="text-transform: none;">
                                                                                            Total
                                                                                            Package Price</th>
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody>

                                                                                    @php
                                                                                        if (
                                                                                            Auth::user()->Plan->id ==
                                                                                                '3' ||
                                                                                            Auth::user()->Plan->id ==
                                                                                                '5'
                                                                                        ) {
                                                                                            $monthly_price =
                                                                                                '$' .
                                                                                                Auth::user()->Plan
                                                                                                    ->amount /
                                                                                                    6;
                                                                                        } elseif (
                                                                                            Auth::user()->Plan->id ==
                                                                                                '4' ||
                                                                                            Auth::user()->Plan->id ==
                                                                                                '6'
                                                                                        ) {
                                                                                            $monthly_price =
                                                                                                '$' .
                                                                                                Auth::user()->Plan
                                                                                                    ->amount /
                                                                                                    12;
                                                                                        } else {
                                                                                            $monthly_price = '';
                                                                                        }
                                                                                    @endphp
                                                                                <tbody>
                                                                                    <tr>
                                                                                        <td class="text-xs">
                                                                                            <h4>{{ Auth::user()->Plan->name ?? '' }}
                                                                                            </h4>
                                                                                        </td>
                                                                                        <td class="text-xs">
                                                                                            {{ ucwords(Auth::user()->Subscription->payment_type ?? Auth::user()->Plan->plan_type) }}
                                                                                        </td>
                                                                                        <td class="text-xs ">
                                                                                            <h2 class="text-primary">
                                                                                                ${{ Auth::user()->Plan->amount ?? '0' }}
                                                                                            </h2>
                                                                                        </td>
                                                                                    </tr>

                                                                                </tbody>

                                                                                </tbody>
                                                                            </table>
                                                                        </div>

                                                                    </div>
                                                                </div>
                                                            </div>
                                                            {{-- <div class="col-md-4 col-sm-12 px-5 py-2  ">
                                    <div class="d-flex">
                                    <p >Subscription Plans</p>

                                </div>
                                <p class="fw-bold">{{Auth::user()->Plan->name ?? ''}}</p>
                                  </div>
                                  <div class="col-md-4 col-sm-12 ">
                                    <h2 style="color:#00dd97;line-height: 88px;">${{Auth::user()->Plan->amount ?? ''}} <sub class="text-xs "  style="color: #b7b7b7">/{{Auth::user()->Plan->plan_type ?? ''}}</sub></h2>
                                  </div> --}}
                                                            <div class="col-md-4 col-sm-12">
                                                                <span style="float:left"><img class=""
                                                                        src="{{ asset('backend/assets/img/Card Illustration.png') }}"
                                                                        style="width: 80px;margin-top: -40px;"
                                                                        alt=""></span>



                                                                @php
                                                                    $checkSUbscriptionTime = App\Models\Subscription::where(
                                                                        'id',
                                                                        Auth::user()->Subscription->id,
                                                                    )->first();

                                                                    // $get_create_time =
                                                                    //     $checkSUbscriptionTime->created_at;
                                                                    // if (
                                                                    //     \Carbon\Carbon::now()->diffInDays(
                                                                    //         $get_create_time,
                                                                    //     ) < 15
                                                                    // ) {
                                                                    //     if (
                                                                    //         \Carbon\Carbon::now()->diffInMinutes(
                                                                    //             $get_create_time,
                                                                    //         ) > 2
                                                                    //     ) {
                                                                    //         echo '<button class="btn btn-primary mt-4" data-bs-toggle="modal" data-bs-target="#changePlanModal" id="change_btn">Change Plan</button>';
                                                                    //     } else {
                                                                    //         echo '<span class="text-danger">Please wait for 2 minutes before changing the plan. Thanks</span><button class="btn btn-primary mt-4" id="change_btn">Change Plan</button>';
                                                                    //     }
                                                                    // } else {
                                                                    // }

                                                                @endphp
                                                                <div class="modal fade modal-lg" id="changePlanModal"
                                                                    tabindex="-1" role="dialog"
                                                                    aria-labelledby="myModalLabel" aria-hidden="true">
                                                                    <div class="modal-dialog modal-dialog-centered"
                                                                        role="document">
                                                                        <div class="modal-content">
                                                                            <div class="modal-header">
                                                                                <h5 class="modal-title font-weight-normal"
                                                                                    id="exampleModalLabel">Change Plan</h5>
                                                                                <button type="button"
                                                                                    class="btn-close text-dark"
                                                                                    data-bs-dismiss="modal"
                                                                                    aria-label="Close">
                                                                                    <span aria-hidden="true">&times;</span>
                                                                                </button>
                                                                            </div>
                                                                            @php
                                                                                // begin calculate the paid amount and gross total amount for plan change
                                                                                if (
                                                                                    Auth::user()->Plan->id == 1 ||
                                                                                    Auth::user()->Plan->id == 3 ||
                                                                                    Auth::user()->Plan->id == 4
                                                                                ) {
                                                                                    $plan = 'Trust';
                                                                                    $id_1 = '2';
                                                                                    $id_2 = '5';
                                                                                    $id_3 = '6';

                                                                                    $price_1 = 1500;
                                                                                    $price_2 = 1725;
                                                                                    $price_3 = 1875;
                                                                                    $installment = 'yes';
                                                                                } else {
                                                                                    $plan = 'Will';
                                                                                    $id_1 = '1';
                                                                                    $id_2 = '3';
                                                                                    $id_3 = '4';
                                                                                    $price_1 = 600;
                                                                                    $price_2 = 690;
                                                                                    $price_3 = 750;
                                                                                    $installment = 'yes';
                                                                                }

                                                                                // end calculate the paid amount and gross total amount for plan change

                                                                            @endphp
                                                                            <div class="modal-body">
                                                                                {{-- <a href="{{url('/subscription_cron_job')}}" type="button" class="btn btn-primary btn-sm"> <i class="fa fa-redo"></i> refresh</a> --}}
                                                                                <div class="col-lg-6">
                                                                                    @php
                                                                                        $current_plan = Auth::user()
                                                                                            ->package_id;

                                                                                        if ($current_plan == '1') {
                                                                                            $next_plan_name = premiumPlan()
                                                                                                ->name;
                                                                                            $next_plan_amount = premiumPlan()
                                                                                                ->amount;
                                                                                            $next_plan_id = premiumPlan()
                                                                                                ->id;
                                                                                        } elseif (
                                                                                            $current_plan == '2'
                                                                                        ) {
                                                                                            $next_plan_name = basicPlan()
                                                                                                ->name;
                                                                                            $next_plan_amount = basicPlan()
                                                                                                ->amount;
                                                                                            $next_plan_id = basicPlan()
                                                                                                ->id;
                                                                                        }

                                                                                    @endphp
                                                                                    <table class="table">
                                                                                        <tbody>
                                                                                            <tr>
                                                                                                <td><strong>Current Package:
                                                                                                    </strong></td>
                                                                                                <td>{{ Auth::user()->Plan->name }}
                                                                                                </td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td><strong>Current Package
                                                                                                        Price:
                                                                                                    </strong></td>
                                                                                                <td>${{ Auth::user()->Plan->amount }}
                                                                                                </td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td><strong>New Package:
                                                                                                    </strong>
                                                                                                </td>
                                                                                                <td>{{ $next_plan_name }}
                                                                                                </td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td><strong>New Package
                                                                                                        Price:
                                                                                                    </strong></td>
                                                                                                <td>${{ $next_plan_amount }}
                                                                                                </td>
                                                                                            </tr>
                                                                                        </tbody>
                                                                                    </table>
                                                                                </div>
                                                                                <div id="buttons-div col-lg-12">
                                                                                    <div class="card col-lg-12">
                                                                                        <h3 class="text-center mt-2">
                                                                                            {{ $next_plan_name }}</h3>
                                                                                        <div class="row">
                                                                                            <div
                                                                                                class="card-body col-lg-4 text-center">

                                                                                                {{-- <a href="{{ url('/client/payment/' . base64_encode(Auth::user()->id) . '/' . base64_encode($price_1) . '/' . base64_encode($plan) . '/' . base64_encode($id_1) . '?change_plan=' . $installment) }}"
                                                                                                    class="btn btn-default btn-modern col-lg-4 text-white"
                                                                                                    style="background-color: #01DE98"
                                                                                                    id="full_payment_btn"
                                                                                                    onclick="DisabledButton();">Full
                                                                                                    Payment</a> --}}

                                                                                                <form
                                                                                                    action="{{ route('ChangePlanSubscription.Client') }}"
                                                                                                    method="GET">
                                                                                                    <input type="hidden"
                                                                                                        name="package"
                                                                                                        value="{{ base64_encode('one_month') }}">
                                                                                                    <input type="hidden"
                                                                                                        name="package_id"
                                                                                                        value="{{ base64_encode($next_plan_id) }}">
                                                                                                    <input type="hidden"
                                                                                                        name="change_plan"
                                                                                                        value="yes">
                                                                                                    <button type="submit"
                                                                                                        class="btn btn-default btn-modern col-lg-3 m-1 text-white float-start"
                                                                                                        style="background-color: #01DE98">Pay
                                                                                                        in 1 month</button>
                                                                                                </form>
                                                                                                <form
                                                                                                    action="{{ route('ChangePlanSubscription.Client') }}"
                                                                                                    method="GET">
                                                                                                    <input type="hidden"
                                                                                                        name="package"
                                                                                                        value="{{ base64_encode('six_month') }}">
                                                                                                    <input type="hidden"
                                                                                                        name="package_id"
                                                                                                        value="{{ base64_encode($next_plan_id) }}">
                                                                                                    <input type="hidden"
                                                                                                        name="change_plan"
                                                                                                        value="yes">
                                                                                                    <button type="submit"
                                                                                                        class="btn btn-default btn-modern col-lg-3 m-1 text-white float-start"
                                                                                                        style="background-color: #01DE98">Pay
                                                                                                        in 6 months</button>
                                                                                                </form>
                                                                                                <form
                                                                                                    action="{{ route('ChangePlanSubscription.Client') }}"
                                                                                                    method="GET">
                                                                                                    <input type="hidden"
                                                                                                        name="package"
                                                                                                        value="{{ base64_encode('twelve_month') }}">
                                                                                                    <input type="hidden"
                                                                                                        name="package_id"
                                                                                                        value="{{ base64_encode($next_plan_id) }}">
                                                                                                    <input type="hidden"
                                                                                                        name="change_plan"
                                                                                                        value="yes">
                                                                                                    <button type="submit"
                                                                                                        class="btn btn-default btn-modern col-lg-3 m-1 text-white float-start"
                                                                                                        style="background-color: #01DE98">Pay
                                                                                                        in 12
                                                                                                        months</button>
                                                                                                </form>
                                                                                                @if ($next_plan_id == '2')
                                                                                                    <form
                                                                                                        action="{{ route('ChangePlanSubscription.Client') }}"
                                                                                                        method="GET">
                                                                                                        <input
                                                                                                            type="hidden"
                                                                                                            name="package"
                                                                                                            value="{{ base64_encode('twenty_four_month') }}">
                                                                                                        <input
                                                                                                            type="hidden"
                                                                                                            name="package_id"
                                                                                                            value="{{ base64_encode($next_plan_id) }}">
                                                                                                        <input
                                                                                                            type="hidden"
                                                                                                            name="change_plan"
                                                                                                            value="yes">
                                                                                                        <button
                                                                                                            type="submit"
                                                                                                            class="btn btn-default btn-modern col-lg-3 m-1 text-white float-start"
                                                                                                            style="background-color: #01DE98">Pay
                                                                                                            in 24
                                                                                                            months</button>
                                                                                                    </form>
                                                                                                @endif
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
                                                @php
                                                    $getSubscription = App\Models\Subscription::where(
                                                        'user_id',
                                                        Auth::user()->id,
                                                    )
                                                        ->with('Installment')
                                                        ->first();
                                                    // dd($getSubscription);
                                                    $check_estate_guard_subscription = App\Models\EstateGuardSubscription::where(
                                                        'user_id',
                                                        Auth::user()->id,
                                                    )->first();
                                                    $check_trust_maximizer_subscription = App\Models\TrustMaximizerSubscription::where(
                                                        'user_id',
                                                        Auth::user()->id,
                                                    )->first();
                                                    $get_installments = App\Models\Subscription::where(
                                                        'user_id',
                                                        Auth::user()->id,
                                                    )
                                                        ->where('payment_type', '!=', 'full')
                                                        ->get();
                                                    // dd($get_installments,Auth::user()->id);
                                                @endphp
                                                <div class="row mt-4  ">
                                                    <div class="col-lg-12">

                                                        <div class="card">
                                                            <div class="table-responsive">
                                                                <table class="table align-items-center mb-0">
                                                                    <thead
                                                                        style="background-color: #F4F6F8;border-radius: 10px !important;">
                                                                        <tr>
                                                                            <th class="text-xs font-weight-bolder"
                                                                                style="text-transform: none;">Package Name
                                                                            </th>
                                                                            <th class="text-xs font-weight-bolder px-2"
                                                                                style="text-transform: none;">Date</th>

                                                                            <th class="text-xs font-weight-bolder px-2"
                                                                                style="text-transform: none;">Price</th>
                                                                            <th class="text-xs font-weight-bolder px-2"
                                                                                style="text-transform: none;">Month</th>
                                                                            <th class="text-xs font-weight-bolder px-2"
                                                                                style="text-transform: none;">Status</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        @if ($getSubscription->payment_type == 'full')
                                                                            <tr>
                                                                                <td>
                                                                                    <div>
                                                                                        <div class="d-flex px-3 mb-0">
                                                                                            {{-- <div class="form-check my-auto">
                                                                                        <input class="form-check-input"
                                                                                            type="checkbox" id="customCheck1">
                                                                                    </div> --}}
                                                                                            <a href="#">
                                                                                                <p
                                                                                                    class="mb-0 py-1 mx-2 font-weight-normal text-xs text-dark">
                                                                                                    {{ $getSubscription->Plan->name ?? '' }}
                                                                                                </p>
                                                                                            </a>
                                                                                        </div>
                                                                                    </div>
                                                                                </td>
                                                                                <td class="text-xs">
                                                                                    {{ Carbon\Carbon::parse($getSubscription->created_at)->format('d-m-Y h:i A') ?? '' }}
                                                                                </td>
                                                                                <td class="text-xs">
                                                                                    ${{ $getSubscription->Plan->amount ?? '0' }}
                                                                                </td>
                                                                                <td class="text-xs text-dark">
                                                                                    {{ $getSubscription->month ?? '' }}
                                                                                </td>
                                                                                <td class="text-dark">
                                                                                    <button
                                                                                        class="badge border-none badge-success px-3 py-2"
                                                                                        style="border:none;min-width:66px">{{ $getSubscription->status ?? '' }}</button>
                                                                                </td>

                                                                            </tr>
                                                                        @else
                                                                            @foreach ($get_installments as $SubscriptionKeys => $SubscriptionValues)
                                                                                <tr>
                                                                                    <td>
                                                                                        <div>
                                                                                            <div class="d-flex px-3 mb-0">
                                                                                                <div
                                                                                                    class="form-check my-auto">
                                                                                                    <input
                                                                                                        class="form-check-input"
                                                                                                        type="checkbox"
                                                                                                        id="customCheck1">
                                                                                                </div>
                                                                                                <a href="#">
                                                                                                    <p
                                                                                                        class="mb-0 py-1 mx-2 font-weight-normal text-xs text-dark">
                                                                                                        {{ $SubscriptionValues->Plan->name ?? '' }}
                                                                                                    </p>
                                                                                                </a>
                                                                                            </div>
                                                                                        </div>
                                                                                    </td>
                                                                                    <td class="text-xs">
                                                                                        {{ $SubscriptionValues->created_at->format('m/d/Y h:i A') }}
                                                                                    </td>
                                                                                    <td class="text-xs">
                                                                                        ${{ $SubscriptionValues->paid_amount ?? '0' }}
                                                                                    </td>
                                                                                    <td class="text-xs text-dark">
                                                                                        {{ $SubscriptionValues->month ?? '' }}
                                                                                    </td>
                                                                                    <td class="text-dark">
                                                                                        <button
                                                                                            class="badge border-none badge-{{ $SubscriptionValues->status == 'completed' || $SubscriptionValues->status == 'paid' ? 'success' : 'danger' }}  px-3 py-2"
                                                                                            style="border:none;min-width:66px">{{ $SubscriptionValues->status ?? '' }}</button>
                                                                                    </td>

                                                                                </tr>
                                                                            @endforeach
                                                                        @endif

                                                                    </tbody>
                                                                </table>

                                                            </div>
                                                        </div>
                                                        @if ($check_estate_guard_subscription == null)
                                                        @else
                                                            <hr class="text-dark">
                                                            <div class="row">

                                                                <div class="col-md-12">

                                                                    <h4 class="float-start">EverGuard</h4>
                                                                    @if ($check_estate_guard_subscription->status == 'active')
                                                                        <a href="{{ url('client/cancel_everGuard_sub/' . Auth::user()->id) }}"
                                                                            class="btn btn-danger btn-sm float-end"
                                                                            onclick="return confirm('Do You really want to cancel the susbsription?');">Cancel
                                                                            Subscription</a>
                                                                    @else
                                                                        <strong class="float-end text-danger">Susbcription
                                                                            Cancelled</strong>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12">

                                                                <div class="table-responsive">
                                                                    <table class="table align-items-center mb-0">
                                                                        <thead
                                                                            style="background-color: #F4F6F8;border-radius: 10px !important;">
                                                                            <tr>
                                                                                <th class="text-xs font-weight-bolder"
                                                                                    style="text-transform: none;">Package
                                                                                    Name
                                                                                </th>
                                                                                <th class="text-xs font-weight-bolder"
                                                                                    style="text-transform: none;">Payment
                                                                                    Date
                                                                                </th>
                                                                                <th class="text-xs font-weight-bolder"
                                                                                    style="text-transform: none;">Price
                                                                                </th>
                                                                                <th class="text-xs font-weight-bolder"
                                                                                    style="text-transform: none;">Status
                                                                                </th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            @php
                                                                                $get_history = App\Models\EstateGuardSubHistory::where(
                                                                                    'sub_id',
                                                                                    $check_estate_guard_subscription->id,
                                                                                )->get();
                                                                                // dd($get_history,$check_estate_guard_subscription->id);
                                                                            @endphp
                                                                            @if ($check_estate_guard_subscription->plan_id == 7)
                                                                                <tr>
                                                                                    <td
                                                                                        class="text-xs mb-0 py-1 mx-2 font-weight-normal text-xs text-dark">
                                                                                        <p
                                                                                            class="mb-0 py-1 mx-4 font-weight-normal text-xs text-dark">
                                                                                            {{ TrustMaxPlan()->name }}</p>
                                                                                    </td>
                                                                                    <td class="text-xs">
                                                                                        {{ $check_estate_guard_subscription->created_at ?? '' }}
                                                                                    </td>
                                                                                    <td class="text-xs">
                                                                                        ${{ TrustMaxPlan()->amount }}</td>
                                                                                    <td class="text-xs"><button
                                                                                            class="badge border-none badge-success px-3 py-2"
                                                                                            style="border:none;min-width:66px">Paid</button>
                                                                                    </td>
                                                                                </tr>
                                                                            @elseif($check_estate_guard_subscription->plan_id == 8)
                                                                                @if (count($get_history) < 1)
                                                                                    <tr>
                                                                                        <td class="text-xs text-center"
                                                                                            colspan="4">
                                                                                            <p
                                                                                                class="mb-0 py-1 mx-4 font-weight-normal text-xs text-dark">
                                                                                                Wait for few minutes for
                                                                                                payment
                                                                                                response...</p>
                                                                                        </td>
                                                                                    </tr>
                                                                                @else
                                                                                    @foreach ($get_history as $get_history_keys => $get_history_values)
                                                                                        <tr>
                                                                                            <td class="text-xs">
                                                                                                <p
                                                                                                    class="mb-0 py-1 mx-4 font-weight-normal text-xs text-dark">
                                                                                                    Monthly</p>
                                                                                            </td>
                                                                                            <td class="text-xs">
                                                                                                {{ Carbon\Carbon::parse($get_history_values->payment_date)->format('m/d/Y h:i A') }}
                                                                                            </td>
                                                                                            <td class="text-xs">
                                                                                                ${{ $get_history_values->amount ?? '' }}
                                                                                                / mo</td>
                                                                                            <td class="text-xs"><button
                                                                                                    class="badge border-none badge-success px-3 py-2"
                                                                                                    style="border:none;min-width:66px">{{ $get_history_values->payment_status ?? '' }}</button>
                                                                                            </td>
                                                                                        </tr>
                                                                                    @endforeach
                                                                                @endif
                                                                            @elseif($check_estate_guard_subscription->plan_id == 9)
                                                                                @if (count($get_history) < 1)
                                                                                    <tr>
                                                                                        <td class="text-xs text-center"
                                                                                            colspan="4">
                                                                                            <p
                                                                                                class="mb-0 py-1 mx-4 font-weight-normal text-xs text-dark">
                                                                                                Wait for few minutes for
                                                                                                payment
                                                                                                response...</p>
                                                                                        </td>
                                                                                    </tr>
                                                                                @else
                                                                                    @foreach ($get_history as $get_history_keys => $get_history_values)
                                                                                        <tr>
                                                                                            <td class="text-xs">
                                                                                                <p
                                                                                                    class="mb-0 py-1 mx-4 font-weight-normal text-xs text-dark">
                                                                                                    Yearly</p>
                                                                                            </td>
                                                                                            <td class="text-xs">
                                                                                                {{ Carbon\Carbon::parse($get_history_values->payment_date)->format('m/d/Y h:i A') }}
                                                                                            </td>
                                                                                            <td class="text-xs">
                                                                                                ${{ $get_history_values->amount ?? '' }}
                                                                                                / yr</td>
                                                                                            <td class="text-xs"><button
                                                                                                    class="badge border-none badge-success px-3 py-2"
                                                                                                    style="border:none;min-width:66px">{{ $get_history_values->payment_status ?? '' }}</button>
                                                                                            </td>
                                                                                        </tr>
                                                                                    @endforeach
                                                                                @endif
                                                                            @endif
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        @endif

                                                        @if ($check_trust_maximizer_subscription == null)
                                                        @else
                                                            <hr class="text-dark">
                                                            <h4>TrustMaximizer</h4>
                                                            <div class="table-responsive">
                                                                <table class="table align-items-center mb-0">
                                                                    <thead
                                                                        style="background-color: #F4F6F8;border-radius: 10px !important;">
                                                                        <tr>
                                                                            <th class="text-xs font-weight-bolder"
                                                                                style="text-transform: none;">Package Name
                                                                            </th>
                                                                            <th class="text-xs font-weight-bolder"
                                                                                style="text-transform: none;">Payment Date
                                                                            </th>
                                                                            <th class="text-xs font-weight-bolder"
                                                                                style="text-transform: none;">Price</th>
                                                                            <th class="text-xs font-weight-bolder"
                                                                                style="text-transform: none;">Status</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr>
                                                                            <td
                                                                                class="text-xs mb-0 py-1 mx-2 font-weight-normal text-xs text-dark">
                                                                                <p
                                                                                    class="mb-0 py-1 mx-4 font-weight-normal text-xs text-dark">
                                                                                    {{ TrustMaxPlan()->name }}</p>
                                                                            </td>
                                                                            <td
                                                                                class="text-xs mb-0 py-1 mx-2 font-weight-normal text-xs text-dark">
                                                                                {{ \Carbon\Carbon::parse($check_trust_maximizer_subscription->created_at)->format('m/d/Y h:i A') }}
                                                                            </td>
                                                                            <td
                                                                                class="text-xs mb-0 py-1 mx-2 font-weight-normal text-xs text-dark">
                                                                                ${{ TrustMaxPlan()->amount }}</td>
                                                                            <td><button
                                                                                    class="badge border-none badge-success px-3 py-2"
                                                                                    style="border:none;min-width:66px">Paid</button>
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        @endif

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12">

                                                <div class="row round overflow-auto "
                                                    style="background-color: #F0F2F5;height:35vh">

                                                    <h6 class="text-center mt-3" style="color: #6a91a8"><strong>Become a
                                                            Everguard Member Today</strong></h6>
                                                    <h5 class="text-center" style="color:#00dd97;">
                                                        ${{ EverGuardMonthly()->amount }}/ mo -
                                                        ${{ EverGuardYearly()->amount }}/ yr
                                                        {{-- <sub><small
                                                                style="font-size:15px; color:#00dd97;">($21/ mo - $250/
                                                                yr)</small></sub> --}}
                                                    </h5>

                                                    <p class="text-sm">For less than $1/day, get continuous estate support,
                                                        up-to-date protection, and unmatched peace of mind</p>
                                                    {{-- <p><a href="#estateGuardSeeMoreModal" data-bs-toggle="modal" class="btn btn-primary mt-4">See More</a>...</p> --}}
                                                    <div class="text-center">
                                                        <a href="#estateGuardSeeMoreModal" data-bs-toggle="modal"
                                                            class="btn btn-primary mt-4">See More</a>
                                                        @if ($check_estate_guard_subscription == null)
                                                            <a href="#estateGuardSubModal" data-bs-toggle="modal"
                                                                class="btn btn-primary mt-4">Enroll Today</a>
                                                        @else
                                                            <a href="#" class="btn btn-primary mt-4">Already
                                                                purchased</a>
                                                        @endif

                                                        <div class="modal fade modal-lg" id="estateGuardSubModal"
                                                            tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
                                                            aria-hidden="true">
                                                            <div class="modal-dialog modal-dialog-centered"
                                                                role="document">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title font-weight-normal"
                                                                            id="exampleModalLabel">EverGuard Subscription
                                                                        </h5>
                                                                        <button type="button" class="btn-close text-dark"
                                                                            data-bs-dismiss="modal" aria-label="Close">
                                                                            <span aria-hidden="true">&times;</span>
                                                                        </button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div class="col-md-12">
                                                                            <div class="row justify-content-center">
                                                                                {{-- <div class="col-md-3 form-group">

                                                                                    <a href="{{ url('/client/payment/' . base64_encode(Auth::user()->id) . '/' . base64_encode(500) . '/' . base64_encode('One Time') . '/' . base64_encode('7')) }}"
                                                                                        class="btn btn-primary mt-4 col-md-12">$500/one-time</a>
                                                                                </div> --}}
                                                                                <div class="row">
                                                                                    <div
                                                                                        class="input-group input-group-outline">

                                                                                        <input type="text"
                                                                                            class="form-control"
                                                                                            id="everguard_coupon_code"
                                                                                            placeholder="Add coupon code for discount"
                                                                                            autocomplete="off"
                                                                                            style="height: 40px;">
                                                                                        <button
                                                                                            id="everguard_submit_coupon"
                                                                                            class="btn btn-primary">Submit</button>

                                                                                    </div>
                                                                                    <div id="coupon_code_status">

                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-3 form-group">
                                                                                    <input type="hidden"
                                                                                        id="min_val_packege_paypal"
                                                                                        value="{{ EverGuardMonthly()->amount }}">
                                                                                    <a id="everguardminval"
                                                                                        href="{{ url('/client/payment/installment/' . Auth::user()->id . '/' . EverGuardMonthly()->amount . '/monthly' . '/' . base64_encode('8')) }}"
                                                                                        class="btn btn-primary mt-4 col-md-12">$
                                                                                        <span
                                                                                            id="min_val_span">{{ EverGuardMonthly()->amount }}</span>
                                                                                        /mo</a>
                                                                                </div>
                                                                                <div class="col-md-3 form-group">
                                                                                    <input type="hidden"
                                                                                        id="max_val_packege_paypal"
                                                                                        value="{{ EverGuardYearly()->amount }}">
                                                                                    <a id="everguardmaxval"
                                                                                        href="{{ url('/client/payment/installment/' . Auth::user()->id . '/' . EverGuardYearly()->amount . '/yearly' . '/' . base64_encode('9')) }}"
                                                                                        class="btn btn-primary mt-4 col-md-12">$<span
                                                                                            id="max_val_span">{{ EverGuardYearly()->amount }}</span>
                                                                                        /yr </a>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="modal fade modal-lg" id="estateGuardSeeMoreModal"
                                                            tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
                                                            aria-hidden="true">
                                                            <div class="modal-dialog modal-dialog-centered"
                                                                role="document">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title font-weight-normal"
                                                                            id="exampleModalLabel">EverGuard Membership
                                                                        </h5>
                                                                        <button type="button" class="btn-close text-dark"
                                                                            data-bs-dismiss="modal" aria-label="Close">
                                                                            <span aria-hidden="true">&times;</span>
                                                                        </button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div class="col-md-12">
                                                                            <div class="row" style="text-align: left;">

                                                                                <h5 class="text-center mt-3"
                                                                                    style="color: #6a91a8"><strong>Become A
                                                                                        EverGuard Member Today</strong></h5>
                                                                                <h4 class="text-center"
                                                                                    style="color:#00dd97;">
                                                                                    ${{ EverGuardMonthly()->amount }}/ mo -
                                                                                    ${{ EverGuardYearly()->amount }}/ yr
                                                                                    {{-- <sub><small
                                                                                        style="font-size:15px; color:#00dd97;">($21/ mo - $250/
                                                                                        yr)</small></sub> --}}
                                                                                </h4>
                                                                                <p>Your Legacy, Always Protected</p>
                                                                                <p><strong>Description:</strong></p>
                                                                                <p>For less than $1/day, get continuous
                                                                                    estate support, up-to-date protection,
                                                                                    and unmatched peace of mind.</p>
                                                                                <p><strong>Exclusive Benefits:</strong></p>
                                                                                <ul class="ps-4">
                                                                                    <li>Annual Plan Review & Updates: to
                                                                                        keep your
                                                                                        documents current as your life
                                                                                        changes, hassle-free.</li>
                                                                                    <li>Amendments to estate documents
                                                                                        included.</li>
                                                                                    <li>Secure Digital Vault: 24/7/365
                                                                                        access to vital estate documents.
                                                                                    </li>
                                                                                    <li>Immediate Access to Healthcare
                                                                                        Directives & Emergency Medical
                                                                                        Information — Anywhere, Anytime,
                                                                                        24/7/365: Critical info when your
                                                                                        physicians need it via DocuBank.<a
                                                                                            class="text-primary"
                                                                                            href=" https://www.docubank.com/index.cfm?event=about"
                                                                                            target="_blank">Click here to
                                                                                            learn more.</a>
                                                                                    </li>
                                                                                </ul>
                                                                                <p>Continuously Maintain Your Legacy!</p>
                                                                                <p><strong>Enroll today! </strong></p>
                                                                            </div>
                                                                        </div>

                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="row round overflow-auto mt-2"
                                                    style="background-color: #F0F2F5;max-height:350vh">

                                                    <h6 class="text-center mt-3" style="color: #6a91a8"><strong>Unlock
                                                            Your Trust's Full Potential</strong></h6>

                                                    <h5 class="text-center" style="color:#00dd97;">Price:
                                                        ${{ TrustMaxPlan()->amount }}</h5>

                                                    <p class="text-sm">Don't Let a Common Mistake Render Your Trust
                                                        Useless.</p>
                                                    <div class="text-center">
                                                        <a href="#TrustMaximizerSeeMoreModal" data-bs-toggle="modal"
                                                            class="btn btn-primary mt-4">See More</a>
                                                        @if ($check_trust_maximizer_subscription == null)
                                                            {{-- <a href="{{ url('/client/payment/' . base64_encode(Auth::user()->id) . '/' . base64_encode(600) . '/' . base64_encode('One Time') . '/' . base64_encode('7')) }}"
                                                            class="btn btn-primary mt-4">Enroll Today</a> --}}
                                                            <a data-bs-toggle="modal"
                                                                data-bs-target="#TrustMaximizerModal"
                                                                class="btn btn-primary mt-4">Enroll Today</a>
                                                            <div class="modal fade" id="TrustMaximizerModal"
                                                                tabindex="-1" aria-labelledby="exampleModalLabel"
                                                                aria-hidden="true">
                                                                <div class="modal-dialog">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h5 class="modal-title"
                                                                                id="exampleModalLabel">TrustMaximizer</h5>
                                                                            <button type="button" class="btn-close"
                                                                                data-bs-dismiss="modal"
                                                                                aria-label="Close"></button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            <input type="hidden" id="price_paypal"
                                                                                value="{{ TrustMaxPlan()->amount }}">
                                                                            <input type="hidden" id="packege_paypal"
                                                                                value="">
                                                                            <input type="hidden" id="user_id_ajax"
                                                                                value="{{ $user->id ?? Auth::user()->id }}">
                                                                            <div class="row mb-2">
                                                                                <div
                                                                                    class="input-group input-group-outline">

                                                                                    <input type="text"
                                                                                        class="form-control border"
                                                                                        id="coupon_code"
                                                                                        placeholder="Add coupon code for discount"
                                                                                        autocomplete="off"
                                                                                        style="height: 40px;">
                                                                                    <button id="submit_coupon"
                                                                                        class="btn btn-primary">Submit</button>

                                                                                </div>
                                                                                <div
                                                                                    id="coupon_code_status_trust_maximizer">

                                                                                </div>
                                                                            </div>
                                                                            <div id="paypal-button-container"></div>
                                                                        </div>
                                                                        {{-- <div class="modal-footer">
                                                                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                                      <button type="button" class="btn btn-primary">Save changes</button>
                                                                    </div> --}}
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @else
                                                            <a href="javascript:void(0)"
                                                                class="btn btn-primary mt-4">Already Purchased</a>
                                                        @endif
                                                        <div class="modal fade modal-lg" id="TrustMaximizerSeeMoreModal"
                                                            tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
                                                            aria-hidden="true">
                                                            <div class="modal-dialog modal-dialog-centered"
                                                                role="document">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h4 class="modal-title font-weight-normal"
                                                                            id="exampleModalLabel">TrustMaximizer
                                                                            Subscription</h4>
                                                                        <button type="button" class="btn-close text-dark"
                                                                            data-bs-dismiss="modal" aria-label="Close">
                                                                            <span aria-hidden="true">&times;</span>
                                                                        </button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div class="col-md-12">
                                                                            <div class="row" style="text-align: left;">
                                                                                <h6 class="text-center mt-3"
                                                                                    style="color: #6a91a8"><strong>Service:
                                                                                        TrustMaximizer</strong></h6>
                                                                                <h5 class="text-center"
                                                                                    style="color:#00dd97;">Price:
                                                                                    ${{ TrustMaxPlan()->amount }}</h5>
                                                                                <h6 class="text-center mt-3"
                                                                                    style="color: #6a91a8"><strong>Unlock
                                                                                        Your Trust's Full Potential</strong>
                                                                                </h6>
                                                                                <p><strong>Description:</strong></p>
                                                                                <p><strong>Don't Let a Common Mistake Render
                                                                                        Your Trust Useless.</strong></p>
                                                                                <p>Many trusts fail due to improper asset
                                                                                    titling. We ensure your:</p>
                                                                                <p>
                                                                                <ul class="ps-4">
                                                                                    <li>Real estate</li>
                                                                                    <li>Investments</li>
                                                                                    <li>Insurance policies</li>
                                                                                    <li>Bank accounts</li>
                                                                                </ul>
                                                                                </p>
                                                                                <p>are properly titled to your trust,
                                                                                    avoiding:</p>
                                                                                <p>
                                                                                <ul class="ps-4">
                                                                                    <li>Probate costs and delays</li>
                                                                                    <li>Invalidated wishes</li>
                                                                                    <li>Unnecessary taxes</li>
                                                                                    <li>Family conflicts</li>
                                                                                </ul>
                                                                                </p>
                                                                                <p><strong>Our concierge service
                                                                                        includes:</strong></p>
                                                                                <p>
                                                                                <ul class="ps-4">
                                                                                    <li>Asset retitling (homes, investments,
                                                                                        vehicles)</li>
                                                                                    <li>Beneficiary updates (retirement
                                                                                        plans, insurance)</li>
                                                                                    <li>All required documentation handlings
                                                                                    </li>

                                                                                </ul>
                                                                                </p>
                                                                                <p><strong>Exclusive Benefits:</strong></p>
                                                                                <p>
                                                                                <ul class="ps-4">
                                                                                    <li>Avoid probate</li>
                                                                                    <li>Total asset protection</li>
                                                                                    <li>Hassle-free distribution</li>
                                                                                    <li>Peace of mind</li>
                                                                                    <li>Time savings</li>
                                                                                </ul>
                                                                                </p>
                                                                                <p>Don't risk your legacy. Maximize your
                                                                                    trust's effectiveness today!</p>
                                                                                <p><strong>Enroll Now! </strong></p>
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
                                                                                {{ $history->device_fingerprint ?? '' }}
                                                                            </td>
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
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script>
        $(document).ready(function() {
            $(document).on('click', '#change_btn', function() {
                $.ajax({
                    type: 'GET',
                    url: "{{ route('SubscriptionTransactionDetails.get') }}",
                    success: function(data) {
                        // console.log(data);

                    },
                    error: function(error) {
                        console.log(error);
                        // Handle the error
                    }
                });
            });
        });
    </script>
    <script>
        $('#everguard_submit_coupon').on('click', function() {
            var coupon_code = $('#everguard_coupon_code').val();

            var packege_type = "Everguard";
            var auth_id = {{ Auth::user()->id }};
            var packege_id = "{{ base64_encode(8) }}";
            var package_price_min = $("#min_val_packege_paypal").val();
            var package_price_max = $("#max_val_packege_paypal").val();
            $('#everguard_submit_coupon').attr('disabled', true);

            $.ajax({
                url: `{{ url('/get_main_coupon/${coupon_code}/${packege_type}') }}`,
                method: 'GET',
                success: function(data) {
                    if (data.success) {

                        if (data.coupon_type == 'flat') {

                            // $('#discount_price').val(data.coupon_amount);
                            var min_discounted_amount = data.coupon_amount;
                            var max_discounted_amount = data.coupon_amount;
                            var discount_type = "$";

                        } else {

                            var discount = data.coupon_amount;
                            var min_discounted_amount = (package_price_min * discount) / 100;
                            var max_discounted_amount = (package_price_max * discount) / 100;
                            var discount_type = "%";
                        }

                        var type_min = package_price_min - parseInt(min_discounted_amount);
                        var type_max = package_price_max - parseInt(max_discounted_amount);

                        var type_min_url = "{{ url('/client/payment') }}" + "/" + auth_id + "/" +
                            type_min + "/monthly/" + packege_id;
                        var type_max_url = "{{ url('/client/payment') }}" + "/" + auth_id + "/" +
                            type_max + "/monthly/" + packege_id;
                        $('#everguardminval').attr("href", type_min_url);
                        $('#everguardmaxval').attr("href", type_max_url);
                        $('#min_val_span').html(type_min);
                        $('#max_val_span').html(type_max);


                        $('#coupon_code_status').html(
                            '<span class="text-success">congrats! you got the discount of ' +
                            discount_type + discount + '</span>');
                    } else {
                        $('#everguard_submit_coupon').attr('disabled', false);
                        $('#coupon_code_status').html('<span class="text-danger">' + data.error +
                            '</span>');
                    }
                },
                error: function(data) {

                }
            });
        });
    </script>
    <script
        src="https://www.paypal.com/sdk/js?client-id=AfB9_DndFGv4WIXwFGxMai-kQqyWS3B-c25UZoM1o2Oorcg1ObVQmjNg1s6k0otkR08c5ez1Xj0rv3xD&currency=USD&enable-funding=paylater">
    </script>
    <script>
        $(document).ready(function() {
            initPayPalButton({{ TrustMaxPlan()->amount }});
        });

        function initPayPalButton(type) {
            $("#price_paypal").val(type);
            // $("#packege_paypal").val(packege);
            // $("#formModalLabel").html(packege);

            $('#willModal').modal('show');

            var actual_price = $("#price_paypal").val();
            var user_id = $("#user_id_ajax").val();

            paypal.Buttons({
                createOrder: function(data, actions) {
                    // Set up your order details here
                    return actions.order.create({
                        purchase_units: [{
                            amount: {
                                value: actual_price, // Replace with your actual amount
                            }
                        }]
                    });
                },
                onApprove: function(data, actions) {
                    // Handle successful payment here
                    console.log("Payment Successful!", data.paymentID);


                    $.ajax({
                        url: "{{ route('TrustMaximizerClientPaymentAjax') }}",
                        type: "POST",
                        data: {
                            // Your data to be sent to the server
                            _token: "{{ csrf_token() }}",
                            payment_id: data.paymentID,
                            user_id: user_id,
                            // Additional data if needed
                        },
                        success: function(response) {
                            window.location.href = "{{ url('client/csetting') }}";
                        },
                        error: function(xhr) {
                            // Handle errors
                            window.location.reload();
                        }
                    });

                    // Send data.orderID to your server for further processing
                },
                onError: function(err) {
                    // Handle errors here
                    console.error("Error:", err);
                }
            }).render('#paypal-button-container');
        }
    </script>
    <script>
        $('#submit_coupon').on('click', function() {
            var coupon_code = $('#coupon_code').val();
            var price_paypal = $('#price_paypal').val();
            var packege_type = "TrustMaximizer";
            $('#submit_coupon').attr('disabled', true);

            $.ajax({
                url: `{{ url('/get_main_coupon/${coupon_code}/${packege_type}') }}`,
                method: 'GET',
                success: function(data) {
                    if (data.success) {
                        var package_price = $("#price_paypal").val();
                        if (data.coupon_type == 'flat') {

                            $('#discount_price').val(data.coupon_amount);
                            var discounted_amount = data.coupon_amount;
                        } else {

                            var discount = data.coupon_amount;
                            var discounted_amount = (package_price * discount) / 100;

                        }

                        var type = package_price - discounted_amount;

                        var packege = $("#packege_paypal").val();

                        $('#paypal-button-container').empty();
                        initPayPalButton(type);
                        $('#coupon_code_status_trust_maximizer').html(
                            '<span class="text-success">congrats! you got the discount of $' +
                            discounted_amount + '</span>');
                    } else {
                        $('#submit_coupon').attr('disabled', false);
                        $('#coupon_code_status_trust_maximizer').html('<span class="text-danger">' +
                            data.error + '</span>');
                    }
                },
                error: function(data) {

                }
            });
        });
    </script>

    {{-- <script>
    function DisabledButton(){
        $("#full_payment").attr('disabled',true);
        $("#semi_yearly_payment").attr('disabled',true);
        $("#yearly_payment").attr('disabled',true);
    }
    $("#full_payment").on('click',function(){

        $("#full_payment").attr('disabled',true);
        $("#semi_yearly_payment").attr('disabled',true);
        $("#yearly_payment").attr('disabled',true);

        $("#full_payment").html('<div class="spinner-border text-success" role="status"><span class="visually-hidden">Loading...</span></div>');
        $("#semi_yearly_payment").html('<div class="spinner-border text-success" role="status"><span class="visually-hidden">Loading...</span></div>');
        $("#yearly_payment").html('<div class="spinner-border text-success" role="status"><span class="visually-hidden">Loading...</span></div>');
    });
    $("#semi_yearly_payment").on('click',function(){
        $("#full_payment").attr('disabled',true);
        $("#semi_yearly_payment").attr('disabled',true);
        $("#yearly_payment").attr('disabled',true);
        $("#full_payment").html('<div class="spinner-border text-success" role="status"><span class="visually-hidden">Loading...</span></div>');
        $("#semi_yearly_payment").html('<div class="spinner-border text-success" role="status"><span class="visually-hidden">Loading...</span></div>');
        $("#yearly_payment").html('<div class="spinner-border text-success" role="status"><span class="visually-hidden">Loading...</span></div>');
    });
    $("#yearly_payment").on('click',function(){
        $("#full_payment").attr('disabled',true);
        $("#semi_yearly_payment").attr('disabled',true);
        $("#yearly_payment").attr('disabled',true);
        $("#full_payment").html('<div class="spinner-border text-success" role="status"><span class="visually-hidden">Loading...</span></div>');
        $("#semi_yearly_payment").html('<div class="spinner-border text-success" role="status"><span class="visually-hidden">Loading...</span></div>');
        $("#yearly_payment").html('<div class="spinner-border text-success" role="status"><span class="visually-hidden">Loading...</span></div>');
    });
</script> --}}
@endsection
