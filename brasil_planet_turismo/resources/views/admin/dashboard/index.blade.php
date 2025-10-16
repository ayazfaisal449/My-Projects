@extends('layout.portal.master')
@section('title')
    Dashboard
@endsection
@section('type')
    Admin
@endsection
@section('page')
    Dashboard
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/dashboard-grey-icon.png') }}" alt="Dashboard Icon" class="mx-1" />
            </li>
            <li class="breadcrumb-item text-dark mt-1"><a class="opacity-5 text-dark" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        </ol>
        <h6 class="mt-0">Dashboard</h6>
    </nav>
@endsection
@section('style')
@endsection

@section('content')
    <div class="container-fluid py-4">
        <div class="responsive-container mb-3"
            style="display: flex;flex-wrap: wrap;align-items: center;justify-content: space-between;padding: 22px 20px;background-image: url('{{ asset('portal/assets/images/welcome-bg.png') }}');background-size: cover;background-position: center;background-repeat: no-repeat;border-radius: 20px;overflow: hidden;">
            <div style="flex: 1 1 50%;" class="custom-welcome-content">
                <h4 style="font-size: 1.4rem; font-weight: 500; margin-bottom: 1rem; color: white;">
                    Welcome to BRASIL PLANET,
                </h4>
                <p style="font-size: 0.9rem; line-height: 1.6; margin-bottom: 0; color: white;">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud.
                </p>
            </div>

            <img src="{{ asset('portal/assets/images/welcome.png') }}" alt="Welcome Image" class="responsive-image" style="top: 75px;flex: 1 1 40%;max-width: 255px;height: auto;object-fit: contain;position: absolute;right: 0;" />
        </div>

        <div class="row g-4">
            <div class="col-lg-3 col-sm-6">
                <div class="card cursor-pointer" onclick="window.location.href = '{{ route('admin.dashboard.services.not.confirmed') }}'">
                    <div class="card-body p-3">
                        <p class="text-sm mb-4 text-capitalize font-weight-bold" style="font-size: 18px;">
                            Services Not Confirmed
                        </p>
                        <div class="row">
                            <div class="col-8 d-flex align-items-end">
                                <div class="numbers">
                                    <h5 class="font-weight-bolder mb-0" style="font-size: 30px;">
                                        65
                                        <span class="text-success text-sm font-weight-bolder">+55%</span>
                                    </h5>
                                </div>
                            </div>
                            <div class="col-4 text-end" style="display: flex; justify-content: end; margin: auto;">
                                <div class="icon icon-shape shadow text-center border-radius-md" style="background-color: #2a4885; width: 54px; height: 54px; display: flex; justify-content: center; align-items: center;">
                                    <img src="{{ asset('portal/assets/images/service-not-confirmed-icon.png') }}" alt="" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="card cursor-pointer" onclick="window.location.href = '{{ route('admin.dashboard.hotels.not.confirmed') }}'">
                    <div class="card-body p-3">
                        <p class="text-sm mb-4 text-capitalize font-weight-bold" style="font-size: 18px;">
                            Hotels Not Confirmed
                        </p>
                        <div class="row">
                            <div class="col-8 d-flex align-items-end">
                                <div class="numbers">
                                    <h5 class="font-weight-bolder mb-0" style="font-size: 30px;">
                                        10
                                        <span class="text-success text-sm font-weight-bolder">+3%</span>
                                    </h5>
                                </div>
                            </div>
                            <div class="col-4 text-end" style="display: flex; justify-content: end; margin: auto;">
                                <div class="icon icon-shape shadow text-center border-radius-md" style="background-color: #2a4885; width: 54px; height: 54px; display: flex; justify-content: center; align-items: center;">
                                    <img src="{{ asset('portal/assets/images/hotels-not-confirmed.png') }}" alt="" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-sm-12">
                <div class="card">
                    <div class="card-body p-3">
                        <h6 style="margin-bottom:0; font-size: 16px;">Currency Exchange</h6>
                        <p class="mb-0" style="font-size: 14px;">Exchange rate for customer sale in</p>
                        <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap mt-0">
                            <div class="d-flex align-items-center gap-2 mt-3">
                                <img src="{{ asset('portal/assets/images/dollar-icon.png') }}" alt="" style="width: 37px;" />
                                <p class="mb-0" style="font-size: 16px;">
                                    <b>USD:</b>
                                    4.78
                                </p>
                            </div>
                            <div class="d-flex align-items-center gap-2 mt-3">
                                <img src="{{ asset('portal/assets/images/euro-icon.png') }}" alt="" style="width: 37px;" />
                                <p class="mb-0" style="font-size: 16px;">
                                    <b>EURO:</b>
                                    4.78
                                </p>
                            </div>
                            <div class="d-flex align-items-center gap-2 mt-3">
                                <img src="{{ asset('portal/assets/images/pound-icon.png') }}" alt="" style="width: 37px;" />
                                <p class="mb-0" style="font-size: 16px;">
                                    <b>GBP:</b>
                                    4.78
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-3 g-3">
            <div class="col-lg-6 mt-lg-0 mt-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
                            <div>
                                <h5>Upcoming Payments</h5>
                                <a href="{{ route('admin.dashboard.upcoming.payments') }}" style="color: #0000ee; font-weight: bold; text-decoration: underline;">View Payments</a>
                            </div>
                            <img src="{{ asset('portal/assets/images/upcoming-payments.png') }}" alt="" style="width: 85px;" />
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 col-md-8 col-sm-12 ms-auto mt-4 mt-lg-0">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
                            <div>
                                <h6>Alerts</h6>
                                <div class="d-flex gap-2 align-items-center">
                                    <img src="{{ asset('portal/assets/images/alert-1.png') }}" alt="" style="width: 16px;" />
                                    <p class="mb-0">
                                        Advance Payment is required for the hotel you choose.
                                    </p>
                                </div>
                                <div class="d-flex gap-2 align-items-center">
                                    <img src="{{ asset('portal/assets/images/alert-2.png') }}" alt="" style="width: 16px;" />
                                    <p class="mb-0">
                                        Advance Payment is required for the hotel you choose.
                                    </p>
                                </div>
                            </div>
                            <img src="{{ asset('portal/assets/images/alert.png') }}" alt="" style="width: 60px" />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-header pb-0">
                        <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
                            <div>
                                <h5 class="mb-0">Upcoming Holidays</h5>
                                <p class="mb-0">Don't miss upcoming scheduled holidays</p>
                            </div>
                            <a href="{{ route('admin.dashboard.upcoming.holiday') }}" style="color: #0000ee; text-decoration: underline; font-weight: bold;">See all</a>
                        </div>
                    </div>
                    @include('admin.dashboard.holidays_card')
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
@endsection
