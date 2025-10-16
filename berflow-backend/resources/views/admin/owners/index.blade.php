@extends('layouts.portal.master')
@section('title')
    Owners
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
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <!-- Card header -->
                    <div class="card-header pb-0">
                        <div class="d-lg-flex">
                            <div>
                                <h5 class="mb-0">Owners</h5>

                            </div>

                        </div>
                    </div>
                    <div class="card-body px-0 pb-0 pt-0 mt-0">
                        <div class="table-responsive">
                            <table class="table table-flush" id="products-list">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-dark opacity-9">ID</th>
                                        <th class="text-dark opacity-9">OWNER NAME</th>
                                        <th class="text-dark opacity-9">EMAIL</th>
                                        <th class="text-dark opacity-9">HOSPITALS</th>
                                        <th class="text-dark opacity-9">SUBSCRIPTIONS</th>
                                        <th class="text-dark opacity-9">ACTION</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($users as $i => $user)
                                        <tr>
                                            <td>
                                                <h6 class=" my-auto">{{ $i + 1 }}</h6>
                                            </td>
                                            <td>
                                                <div class="d-flex py-1">
                                                    <div>
                                                        <img src="{{ $user->getUserPic() }}"
                                                            class="avatar border-radius-lg me-3 avatar-sm" alt="image">
                                                    </div>
                                                    <div class="d-flex flex-column justify-content-center">
                                                        <h6 class="mb-0">{{ $user->first_name . ' ' . $user->last_name }}
                                                        </h6>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-sm">{{ $user->email }}</td>
                                            <td class="text-sm">
                                                {{ $user->hospital_count }}
                                            </td>
                                            <td class="text-sm"><b
                                                    class="text-dark">{{ $user->activeSubscription?->plan?->name }}</b>
                                            </td>

                                            <td class="">
                                                <a href="{{ route('admin.owner.view', encrypt_id($user->id)) }}">
                                                    <i class="fas fa-eye text-secondary text-lg"></i>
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
@endsection
