@extends('layout.portal.master')
@section('title')
    Total Bookings
@endsection
@section('type')
    Admin
@endsection
@section('page')
    Total Bookings
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/booking-grey-icon.png') }}" alt="Bookings Icon" class="mx-1" />
            </li>
            <li class="breadcrumb-item text-dark mt-1"><a class="opacity-5 text-dark" href="{{ route('admin.bookings.index') }}">Bookings</a></li>
        </ol>
        <h6 class="mt-0">Total Bookings</h6>
    </nav>
@endsection
@section('style')
@endsection

@section('content')
    <div class="container-fluid py-4">
        <div class="row mt-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
                            <div class="d-flex gap-2 align-items-center">
                                <a href="{{ route('admin.bookings.index') }}" style="margin-top: 5px">
                                    <i class="bi bi-arrow-left-short" style="font-size: 32px; color: #445573"></i>
                                </a>
                                <h5 class="mb-0">Total Bookings</h5>
                            </div>
                            <div class="d-flex gap-2 align-items-center">

                                <div class="input-group me-2 w-100 w-md-auto">
                                    <span class="input-group-text" id="basic-addon1">
                                        <i class="bi bi-search"></i>
                                    </span>
                                    <input type="text" class="form-control" placeholder="Search" />
                                </div>
                                <button type="button" class="btn mb-0" style="background-color: #2e5492; color: white" onclick="window.location.href='{{ route('admin.bookings.create') }}'">
                                    ADD NEW
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="table-responsive">
                            <table class="table table-flush" id="datatable-basic">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            ID
                                        </th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            DATE
                                        </th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            TIME
                                        </th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            FLIGHT NO
                                        </th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            DESTINATION
                                        </th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            REMARKS
                                        </th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            RESPONSIBLE COLLABORATOR
                                        </th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            BOOKING CREATOR
                                        </th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            SERVICE PRICES
                                        </th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            SERVICE STATUS
                                        </th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            ACTION
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-sm font-weight-normal">01</td>
                                        <td class="text-sm font-weight-normal">
                                            10/12/2024
                                        </td>
                                        <td class="text-sm font-weight-normal">10:00 AM</td>
                                        <td class="text-sm font-weight-normal">F3954</td>
                                        <td class="text-sm font-weight-normal">The Wonders of Brazil</td>
                                        <td class="text-sm font-weight-normal">Lorem...</td>
                                        <td class="text-sm font-weight-normal">Ryan Holland</td>
                                        <td class="text-sm font-weight-normal">Ryan Holland</td>
                                        <td class="text-sm font-weight-normal">$100</td>
                                        <td class="text-sm font-weight-normal">
                                            <div class="custom-status custom-green-status">
                                                CONFIRM
                                            </div>
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="{{ asset('portal/assets/images/edit-icon.png') }}" alt="" class="cursor-pointer">
                                                <img src="{{ asset('portal/assets/images/delete-icon.png') }}" alt="" class="cursor-pointer">
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-sm font-weight-normal">01</td>
                                        <td class="text-sm font-weight-normal">
                                            10/12/2024
                                        </td>
                                        <td class="text-sm font-weight-normal">10:00 AM</td>
                                        <td class="text-sm font-weight-normal">F3954</td>
                                        <td class="text-sm font-weight-normal">The Wonders of Brazil</td>
                                        <td class="text-sm font-weight-normal">Lorem...</td>
                                        <td class="text-sm font-weight-normal">Ryan Holland</td>
                                        <td class="text-sm font-weight-normal">Ryan Holland</td>
                                        <td class="text-sm font-weight-normal">$100</td>
                                        <td class="text-sm font-weight-normal">
                                            <div class="custom-status custom-purple-status">
                                                NOT CONFRIM
                                            </div>
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="{{ asset('portal/assets/images/edit-icon.png') }}" alt="" class="cursor-pointer">
                                                <img src="{{ asset('portal/assets/images/delete-icon.png') }}" alt="" class="cursor-pointer">
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="custom-table-red-row">
                                        <td class="text-sm font-weight-normal">01</td>
                                        <td class="text-sm font-weight-normal">
                                            10/12/2024
                                        </td>
                                        <td class="text-sm font-weight-normal">10:00 AM</td>
                                        <td class="text-sm font-weight-normal">F3954</td>
                                        <td class="text-sm font-weight-normal">The Wonders of Brazil</td>
                                        <td class="text-sm font-weight-normal">Lorem...</td>
                                        <td class="text-sm font-weight-normal">Ryan Holland</td>
                                        <td class="text-sm font-weight-normal">Ryan Holland</td>
                                        <td class="text-sm font-weight-normal">$100</td>
                                        <td class="text-sm font-weight-normal">
                                            <div class="custom-status custom-red-status">
                                                REJECTED
                                            </div>
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="{{ asset('portal/assets/images/edit-icon.png') }}" alt="" class="cursor-pointer">
                                                <img src="{{ asset('portal/assets/images/delete-icon.png') }}" alt="" class="cursor-pointer">
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-sm font-weight-normal">01</td>
                                        <td class="text-sm font-weight-normal">
                                            10/12/2024
                                        </td>
                                        <td class="text-sm font-weight-normal">10:00 AM</td>
                                        <td class="text-sm font-weight-normal">F3954</td>
                                        <td class="text-sm font-weight-normal">The Wonders of Brazil</td>
                                        <td class="text-sm font-weight-normal">Lorem...</td>
                                        <td class="text-sm font-weight-normal">Ryan Holland</td>
                                        <td class="text-sm font-weight-normal">Ryan Holland</td>
                                        <td class="text-sm font-weight-normal">$100</td>
                                        <td class="text-sm font-weight-normal">
                                            <div class="custom-status custom-green-status">
                                                CONFIRM
                                            </div>
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="{{ asset('portal/assets/images/edit-icon.png') }}" alt="" class="cursor-pointer">
                                                <img src="{{ asset('portal/assets/images/delete-icon.png') }}" alt="" class="cursor-pointer">
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-sm font-weight-normal">01</td>
                                        <td class="text-sm font-weight-normal">
                                            10/12/2024
                                        </td>
                                        <td class="text-sm font-weight-normal">10:00 AM</td>
                                        <td class="text-sm font-weight-normal">F3954</td>
                                        <td class="text-sm font-weight-normal">The Wonders of Brazil</td>
                                        <td class="text-sm font-weight-normal">Lorem...</td>
                                        <td class="text-sm font-weight-normal">Ryan Holland</td>
                                        <td class="text-sm font-weight-normal">Ryan Holland</td>
                                        <td class="text-sm font-weight-normal">$100</td>
                                        <td class="text-sm font-weight-normal">
                                            <div class="custom-status custom-purple-status">
                                                NOT CONFRIM
                                            </div>
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="{{ asset('portal/assets/images/edit-icon.png') }}" alt="" class="cursor-pointer">
                                                <img src="{{ asset('portal/assets/images/delete-icon.png') }}" alt="" class="cursor-pointer">
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-sm font-weight-normal">01</td>
                                        <td class="text-sm font-weight-normal">
                                            10/12/2024
                                        </td>
                                        <td class="text-sm font-weight-normal">10:00 AM</td>
                                        <td class="text-sm font-weight-normal">F3954</td>
                                        <td class="text-sm font-weight-normal">The Wonders of Brazil</td>
                                        <td class="text-sm font-weight-normal">Lorem...</td>
                                        <td class="text-sm font-weight-normal">Ryan Holland</td>
                                        <td class="text-sm font-weight-normal">Ryan Holland</td>
                                        <td class="text-sm font-weight-normal">$100</td>
                                        <td class="text-sm font-weight-normal">
                                            <div class="custom-status custom-green-status">
                                                CONFIRM
                                            </div>
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="{{ asset('portal/assets/images/edit-icon.png') }}" alt="" class="cursor-pointer">
                                                <img src="{{ asset('portal/assets/images/delete-icon.png') }}" alt="" class="cursor-pointer">
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-sm font-weight-normal">01</td>
                                        <td class="text-sm font-weight-normal">
                                            10/12/2024
                                        </td>
                                        <td class="text-sm font-weight-normal">10:00 AM</td>
                                        <td class="text-sm font-weight-normal">F3954</td>
                                        <td class="text-sm font-weight-normal">The Wonders of Brazil</td>
                                        <td class="text-sm font-weight-normal">Lorem...</td>
                                        <td class="text-sm font-weight-normal">Ryan Holland</td>
                                        <td class="text-sm font-weight-normal">Ryan Holland</td>
                                        <td class="text-sm font-weight-normal">$100</td>
                                        <td class="text-sm font-weight-normal">
                                            <div class="custom-status custom-purple-status">
                                                NOT CONFRIM
                                            </div>
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="{{ asset('portal/assets/images/edit-icon.png') }}" alt="" class="cursor-pointer">
                                                <img src="{{ asset('portal/assets/images/delete-icon.png') }}" alt="" class="cursor-pointer">
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-sm font-weight-normal">01</td>
                                        <td class="text-sm font-weight-normal">
                                            10/12/2024
                                        </td>
                                        <td class="text-sm font-weight-normal">10:00 AM</td>
                                        <td class="text-sm font-weight-normal">F3954</td>
                                        <td class="text-sm font-weight-normal">The Wonders of Brazil</td>
                                        <td class="text-sm font-weight-normal">Lorem...</td>
                                        <td class="text-sm font-weight-normal">Ryan Holland</td>
                                        <td class="text-sm font-weight-normal">Ryan Holland</td>
                                        <td class="text-sm font-weight-normal">$100</td>
                                        <td class="text-sm font-weight-normal">
                                            <div class="custom-status custom-green-status">
                                                CONFIRM
                                            </div>
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="{{ asset('portal/assets/images/edit-icon.png') }}" alt="" class="cursor-pointer">
                                                <img src="{{ asset('portal/assets/images/delete-icon.png') }}" alt="" class="cursor-pointer">
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="custom-table-red-row">
                                        <td class="text-sm font-weight-normal">01</td>
                                        <td class="text-sm font-weight-normal">
                                            10/12/2024
                                        </td>
                                        <td class="text-sm font-weight-normal">10:00 AM</td>
                                        <td class="text-sm font-weight-normal">F3954</td>
                                        <td class="text-sm font-weight-normal">The Wonders of Brazil</td>
                                        <td class="text-sm font-weight-normal">Lorem...</td>
                                        <td class="text-sm font-weight-normal">Ryan Holland</td>
                                        <td class="text-sm font-weight-normal">Ryan Holland</td>
                                        <td class="text-sm font-weight-normal">$100</td>
                                        <td class="text-sm font-weight-normal">
                                            <div class="custom-status custom-red-status">
                                                REJECTED
                                            </div>
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="{{ asset('portal/assets/images/edit-icon.png') }}" alt="" class="cursor-pointer">
                                                <img src="{{ asset('portal/assets/images/delete-icon.png') }}" alt="" class="cursor-pointer">
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-sm font-weight-normal">01</td>
                                        <td class="text-sm font-weight-normal">
                                            10/12/2024
                                        </td>
                                        <td class="text-sm font-weight-normal">10:00 AM</td>
                                        <td class="text-sm font-weight-normal">F3954</td>
                                        <td class="text-sm font-weight-normal">The Wonders of Brazil</td>
                                        <td class="text-sm font-weight-normal">Lorem...</td>
                                        <td class="text-sm font-weight-normal">Ryan Holland</td>
                                        <td class="text-sm font-weight-normal">Ryan Holland</td>
                                        <td class="text-sm font-weight-normal">$100</td>
                                        <td class="text-sm font-weight-normal">
                                            <div class="custom-status custom-purple-status">
                                                NOT CONFRIM
                                            </div>
                                        </td>
                                        <td class="text-sm font-weight-normal">
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="{{ asset('portal/assets/images/edit-icon.png') }}" alt="" class="cursor-pointer">
                                                <img src="{{ asset('portal/assets/images/delete-icon.png') }}" alt="" class="cursor-pointer">
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
@endsection
