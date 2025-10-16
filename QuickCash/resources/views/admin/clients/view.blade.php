@extends('layouts.portal.master')
@section('title')
    Client
@endsection
@section('type')
    Admin
@endsection
@section('style')
    <style>
        .invoice-card {
            background-color: #F7FAFD;
            padding: 1rem 1.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            margin-bottom: 1rem;
            border: 2px solid transparent;
        }

        .btn:hover:focus {
            background-color: #28a745;
            color: white;
        }

        .invoice-card.active {
            border-color: #007bff;
            /* Blue border */
        }

        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 0.5rem;
            font-weight: 550;
            font-weight: 450 !important;
        }

        .invoice-id {
            font-weight: bold;
            color: #333;
            font-size: small;
        }

        .invoice-date {
            font-size: 0.9rem;
            color: #888;
        }

        .invoice-details {
            font-size: 0.95rem;
            color: #333;
            font-weight: 500;
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }

        .btn-accept {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 5px 15px;
            border-radius: 5px;
        }

        .btn-reject {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 5px 15px;
            border-radius: 5px;
        }

        @media (max-width: 576px) {
            .invoice-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }

            .action-buttons {
                flex-direction: column;
                width: 100%;
            }

            .btn-accept,
            .btn-reject {
                width: 100%;
            }
        }
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/order-grey-icon.png') }}" alt="Dashboard Icon" />
            </li>
            <li class="breadcrumb-item text-dark ">Client Details</li>
        </ol>

    </nav>
@endsection
@section('content')
    <div class="container-fluid py-2">
        <div class="card p-4 ">
            <div style="
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                background-image: url({{ asset('portal/assets/images/Rectangle.png') }});
                background-size: cover;
                background-repeat: no-repeat;
                border-radius: 20px;
                padding: 2rem 3rem;
              "
                class="responsive-container  ">
                <!-- Text Content -->
                <div style="flex: 1;min-width: 260px">
                    <h6 style="font-size: 1.2rem; font-weight: 600;">
                        <a href="{{ route('admin.clients.index') }}" class="text-white"> <i
                                class="fa-solid  fa-arrow-left"></i> Client
                            Details</a>
                    </h6>
                    <p class="ms-4" style="color: white; max-width: 90%;">
                        ID: {{ $client->id }}</p>
                    <div class="min-width: 260px ms-4">
                        @php
                            $statusClasses = [
                                'active' => 'success',
                                'inactive' => 'danger',
                                'pending' => 'warning',
                            ];

                            $statusLabels = [
                                'active' => 'Accepted',
                                'inactive' => 'Rejected',
                                'pending' => 'Pending',
                            ];

                            $status = $client->status ?? 'pending';
                            $badgeClass = $statusClasses[$status] ?? 'warning';
                            $badgeLabel = $statusLabels[$status] ?? 'Pending';
                        @endphp
                        <span class="badge badge-{{ $badgeClass }} w-md-10">{{ $badgeLabel }}</span>
                    </div>


                </div>


            </div>
            <div class="card mt-3" style="border: 1px solid #DBDBDD;">
                <div class="row p-3 ">
                    <div class="col-md-5 mb-3  gap-4">
                        <p class="text-md font-weight-bold text-dark mb-1">Customer Name:</p>
                        <p class="text-md font-weight-normal">{{ $client->first_name }} {{ $client->last_name }}</p>
                    </div>
                    <div class="col-md-5 mb-3  gap-4">
                        <p class="text-md font-weight-bold text-dark mb-1">Email:</p>
                        <p class="text-md font-weight-normal">{{ $client->email }}</p>
                    </div>
                    <div class="col-md-5 mb-3   gap-4">
                        <p class="text-md font-weight-bold text-dark mb-1">Contact no:</p>
                        <p class="text-md font-weight-normal">{{ $client->phone }}</p>
                    </div>
                    <div class="col-md-5 mb-3   gap-4">
                        <p class="text-md font-weight-bold text-dark mb-1">Address:</p>
                        <p class="text-md font-weight-normal">{{ $client->businessInformation?->address }}</p>
                    </div>
                    <div class="col-md-5 mb-3 gap-4">
                        <p class="text-md font-weight-bold text-dark mb-1">Business Location:</p>
                        <p class="text-md font-weight-normal">{{ $client->businessInformation?->address }}</p>
                    </div>
                    <div class="col-md-5 mb-3 gap-4">
                        <p class="text-md font-weight-bold text-dark mb-1">Business Type:</p>
                        <p class="text-md font-weight-normal">{{ $client->businessInformation?->type }}</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
