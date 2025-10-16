@extends('layouts.portal.master')
@section('title')
    Doctor View
@endsection
@section('type')
    Super Admin
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div><img src="{{ asset('portal/assets/img/dashboard gray.png') }}" class="mx-1 " /></div>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">/
                Doctor
            </li>
        </ol>
        <h6>Doctor</h6>

    </nav>
@endsection
@section('content')
    <div class="container-fluid py-2">
        <div class="row card py-5 px-2 mx-2">
            <div class="col-md-12 m-auto mt-2">
                <!-- Image container -->
                <div class="banner-container position-relative mb-4">
                    <img src="{{ asset('portal/assets/img/header-img.png') }}" alt="pattern-lines"
                        class="banner-background w-100">
                </div>

                <!-- Card content -->
                <div class="card mt-n8 mx-auto" style="max-width: 90%;">
                    <div class="card-header p-0 position-relative mx-3"></div>
                    <div class="card-body">
                        <div class="row">
                            <!-- <div class="d-lg-flex">
                                                                        <div class="d-flex gap-3 text-align-center flex-wrap">
                                                                            <img src="../assets/img/team-3.jpg" class="avatar img-fluid"
                                                                                alt="Header Image" />
                                                                            <div class="my-auto">
                                                                                <h6 class="mb-0">MediSure-<b class="text-success">ID: RB12345</b></h6>
                                                                                <p class="text-sm font-weight-normal">Registration # :<small
                                                                                        class="text-info font-weight-bold">Essentials</small></p>

                                                                            </div>
                                                                        </div>
                                                                        <div class="ms-auto">
                                                                            <p class=" font-weight-normal"><i class="fa fa-map-marker text-danger mx-2"
                                                                                    aria-hidden="true"></i>112 Hawkin Street,US<br /> California,
                                                                                00000</p>
                                                                        </div>
                                                                    </div> -->
                            <div class="d-lg-flex">

                                <div class="row d-flex">
                                    <div class="col-md-2">
                                        <img src="{{ asset('portal/assets/img//team-3.jpg') }}"
                                            class="w-100 img-fluid border-radius-lg" alt="Header Image" />
                                    </div>
                                    <div class="col-md-4">
                                        <div class="my-auto ">
                                            <h6 class="mb-0">{{ $user->first_name . ' ' . $user->last_name }}<b
                                                    class="text-success"></b></h6>
                                            <p class="text-sm font-weight-normal">Registration # :<small
                                                    class="text-info font-weight-bold">{{ $user?->activeSubscription?->plan?->name }}</small>
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="ms-auto">
                                    <div class="col-md-10">
                                        <p class=" font-weight-normal"><i class="fa fa-map-marker text-danger mx-2"
                                                aria-hidden="true"></i>{{ $user->doctor?->street_address . ', ' . $user->doctor?->city . ', ' . $user->doctor?->state . ', ' . $user->doctor?->zip_code }}
                                        </p>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="row ">
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">First Name</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $user->first_name }}</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Email</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $user->email }}</p>
                                </div>
                            </div>

                            <div class="row d-flex   ">
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Last Name</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $user->last_name }}</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Department</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $user->doctor?->department }}</p>
                                </div>
                            </div>
                            <div class="row   ">
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Title</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $user->doctor?->department }}</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Specialist</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $user->doctor?->specialty?->name }}</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Services</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $user->doctor?->services }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="card-body px-0 pb-0">
                            <div class="d-lg-flex">
                                <h5 class="mx-2">Payment History Details</h5>
                                <div class="ms-auto">


                                    <!-- <div class="input-group input-group-outline mb-3" style="position: relative;">
                                                                                <input type="date" class="form-control date-input" placeholder=" "
                                                                                    id="date-input" />
                                                                                <span class="placeholder">Select a date</span>
                                                                            </div> -->

                                    <div class="input-group input-group-outline mb-3">
                                        {{-- <input type="date" class="form-control date-input" value="2025-01-01"
                                            placeholder="Select a date"> --}}
                                    </div>
                                </div>

                            </div>
                            <div class="table-responsive">
                                <table class="table table-flush" id="products-list">
                                    <thead class="thead-light">
                                        <tr>
                                            <th class="text-dark opacity-9">MONTH</th>
                                            <th class="text-dark opacity-9">TRANSACTION DATE</th>
                                            <th class="text-dark opacity-9">STATUS</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($user->subscriptions as $subscription)
                                            <tr>
                                                {{-- <td>{{ $subscription->plan->name ?? 'N/A' }}</td> --}}
                                                <td>{{ $subscription->created_at->format('M Y') }}</td>
                                                <td>{{ $subscription->created_at->format('d M Y H:i') }}</td>
                                                <td>
                                                    @switch($subscription->status)
                                                        @case('active')
                                                            <span class="badge bg-success">Active</span>
                                                        @break

                                                        @case('canceled')
                                                            <span class="badge bg-warning">Canceled</span>
                                                        @break

                                                        @case('expired')
                                                            <span class="badge bg-danger">Expired</span>
                                                        @break

                                                        @case('trialing')
                                                            <span class="badge bg-info">Trialing</span>
                                                        @break

                                                        @default
                                                            <span
                                                                class="badge bg-secondary">{{ ucfirst($subscription->status) }}</span>
                                                    @endswitch
                                                </td>
                                                {{-- <td>{{ ucfirst($subscription->payment_gateway) }}</td>
                                                <td>
                                                    @if ($subscription->ends_at)
                                                        {{ $subscription->ends_at->format('d M Y') }}
                                                        @if ($subscription->status === 'active')
                                                            ({{ now()->diffInDays($subscription->ends_at) }} days
                                                            remaining)
                                                        @endif
                                                    @else
                                                        N/A
                                                    @endif
                                                </td> --}}
                                            </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="6" class="text-center">No subscriptions found</td>
                                                </tr>
                                            @endforelse
                                        </tbody>

                                    </table>
                                </div>
                            </div>


                        </div>
                    </div>



                </div>
            </div>


        </div>
    @endsection
