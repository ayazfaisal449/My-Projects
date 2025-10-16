@extends('layouts.portal.master')
@section('title')
    Doctor Listing
@endsection
@section('type')
    Super Admin
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div><img src="{{ asset('portal/assets/img/dashboard gray.png') }}" class="mx-1 " /></div>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">/
                Doctors
            </li>
        </ol>
        <h6>Doctors</h6>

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
                                <h5 class="mb-0">Doctors</h5>

                            </div>

                        </div>
                    </div>
                    <div class="card-body px-0 pb-0 mt-0  pt-0">
                        <div class="table-responsive">
                            <table class="table table-flush" id="products-list">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-dark opacity-9">ID</th>
                                        <th class="text-dark opacity-9">DOCTOR NAME</th>
                                        <th class="text-dark opacity-9">EMAIL</th>
                                        <th class="text-dark opacity-9">Clinic</th>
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
                                                <div class="d-flex  py-1">
                                                    <div>
                                                        <img src="{{ $user->getUserPic() }}"
                                                            class="avatar border-radius-lg me-3 avatar-sm" alt="image">
                                                    </div>
                                                    <div class="d-flex flex-column justify-content-center">
                                                        <h6 class=" mb-0">{{ $user->first_name . ' ' . $user->last_name }}
                                                        </h6>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-sm">{{ $user->email }}</td>
                                            <td class="text-sm">
                                                {{ $user->doctor?->doctorClinics?->name ?? 'N/A' }}
                                            </td>
                                            <td class="text-sm"><b
                                                    class="text-dark">{{ $user?->activeSubscription?->plan?->name }}</b>
                                            </td>

                                            <td class="">
                                                <a href="{{ route('admin.doctor.view', encrypt_id($user->id)) }}">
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
