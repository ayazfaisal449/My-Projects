@extends('layouts.portal.master')
@section('title')
    Owner View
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

        .active-circle {
            position: absolute;
            margin-left: 45px;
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
            height: 170px;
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
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div><img src="{{ asset('portal/assets/img/dashboard gray.png') }}" class="mx-1 " /></div>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">/
                Owners
            </li>
        </ol>
        <h6>Owners</h6>
    </nav>
@endsection
@section('content')
    <div class="container-fluid py-2">
        <div class="row card py-5 px-2 mx-2">
            <div class="col-lg-12 col-md-10 col-12 m-auto mt-2">
                <!-- Image container -->
                <div class="banner-container position-relative mb-4">
                    <img src="{{ asset('portal/assets/img/header-img.png') }}" alt="pattern-lines"
                        class="banner-background w-100">
                </div>

                <!-- Card content -->
                <div class="card mt-n8 mx-auto" style="max-width: 90%;">
                    <div class="card-header p-0 position-relative mx-3"></div>
                    <div class="card-body">
                        <!-- <div class="row">
                                                                                                    <div class="d-lg-flex">
                                                                                                        <div class="d-flex gap-3 text-align-center flex-wrap">
                                                                                                            <img src="../assets/img/team-3.jpg" class="avatar img-fluid border-radius-lg"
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
                                                                                                    </div>
                                                                                                </div> -->
                        <div class="d-lg-flex">

                            <div class="row d-flex">
                                <div class="col-md-2">
                                    <img src="{{ $user->getUserPic() }}" class="w-100 img-fluid border-radius-lg"
                                        alt="Header Image" />
                                </div>
                                <div class="col-md-4">
                                    <div class="my-auto ">
                                        <h6 class="mb-0">{{ $user->first_name . ' ' . $user->last_name }} -<b
                                                class="text-success"></b></h6>
                                        <p class="text-sm font-weight-normal">Registration # :<small
                                                class="text-info font-weight-bold">{{ $user->activeSubscription?->plan?->name }}</small>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="ms-auto">
                                <div class="col-md-10">
                                    <p class=" font-weight-normal"><i class="fa fa-map-marker text-danger mx-2"
                                            aria-hidden="true"></i>{{ $user->your_location }}
                                    </p>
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
                                    <p class="text-sm font-weight-bold text-dark">Contact #:</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $user->owner?->phone_number }}</p>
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
                                    <p class="text-sm font-weight-bold text-dark">Email</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $user->email }}</p>
                                </div>
                            </div>
                            <div class="row d-flex   ">
                                {{-- <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Gender</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">{{ $user->owner?->gender }}</p>
                                </div> --}}
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Hospitals</p>
                                </div>
                                <div class="col-md-3">
                                    <a href="{{ route('admin.owner.hospitalsView', encrypt_id($user->id)) }}">
                                        <p class="text-sm font-weight-normal text-info text-decoration-underline">
                                            {{ $user->hospital_count }}</p>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body px-0 pb-0">
                            <div class="d-lg-flex">
                                <h5 class="mx-2">Payment History Details</h5>
                                <div class="ms-auto">
                                    <div class="input-group input-group-outline mb-3">
                                        {{-- <input type="date" class="form-control" placeholder="RichardDavis@gmail.com"> --}}
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-flush" id="products-list">
                                    <thead class="thead-light">
                                        <tr>
                                            {{-- <th class="text-dark opacity-9">PLAN NAME</th> --}}
                                            <th class="text-dark opacity-9">MONTH</th>
                                            <th class="text-dark opacity-9">TRANSACTION DATE</th>
                                            <th class="text-dark opacity-9">STATUS</th>
                                            {{-- <th class="text-dark opacity-9">PAYMENT GATEWAY</th>
                                            <th class="text-dark opacity-9">EXPIRATION DATE</th> --}}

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
