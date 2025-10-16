@extends('layouts.portal.master')
@section('title')
    Pharmacies
@endsection
@section('type')
    Super Admin
@endsection

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div><img src="{{ asset('portal/assets/img/dashboard gray.png') }}" class="mx-1 " /></div>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">/
                Pharmacies
            </li>
        </ol>
        <h6>Pharmacies</h6>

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
                                <h5 class="mb-0">Pharmacies</h5>

                            </div>

                        </div>
                    </div>
                    <div class="card-body px-0 pb-0 mt-0  pt-0">
                        <div class="table-responsive">
                            <table class="table table-flush" id="products-list">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-dark opacity-9">ID</th>
                                        <th class="text-dark opacity-9">PHARMACY NAME</th>
                                        <th class="text-dark opacity-9">EMAIL</th>
                                        <th class="text-dark opacity-9">LOCATION</th>
                                        <th class="text-dark opacity-9">SUBSCRIPTIONS</th>
                                        <th class="text-dark opacity-9">Action</th>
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
                                            <td class="text-sm">{{ $user->pharmacy?->your_location }}</td>
                                            <td class="text-sm"><b
                                                    class="text-dark">{{ $user->activeSubscription?->plan?->name }}</b></td>

                                            <td class="">
                                                <a href="{{ route('admin.pharmacies.view', encrypt_id($user->id)) }}">
                                                    <i class="fas fa-eye text-secondary text-lg"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                    {{-- <tr>
                                        <td>
                                            <h6 class=" my-auto">02</h6>
                                        </td>
                                        <td>
                                            <div class="d-flex  py-1">
                                                <div>
                                                    <img src="{{ asset('portal/assets/img/team-3.jpg') }}"
                                                        class="avatar border-radius-lg me-3 avatar-sm" alt="image">
                                                </div>
                                                <div class="d-flex flex-column justify-content-center">
                                                    <h6 class=" mb-0">Beverly Matthews</h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-sm">Beverlymatthews@gmail.com</td>
                                        <td class="text-sm">
                                            112 hawkin street </td>
                                        <td class="text-sm"><b class="text-info">Essentials</b></td>
                                        <td class="">
                                            <a href="{{ route('admin.pharmacies.view') }}">
                                                <i class="fas fa-eye text-secondary text-lg"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <h6 class=" my-auto">03</h6>
                                        </td>
                                        <td>
                                            <div class="d-flex  py-1">
                                                <div>
                                                    <img src="{{ asset('portal/assets/img/team-3.jpg') }}"
                                                        class="avatar border-radius-lg me-3 avatar-sm" alt="image">
                                                </div>
                                                <div class="d-flex flex-column justify-content-center">
                                                    <h6 class=" mb-0">Beverly Matthews</h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-sm">Beverlymatthews@gmail.com</td>
                                        <td class="text-sm">
                                            112 hawkin street </td>
                                        <td class="text-sm"><b class="text-dark">Enterprise</b></td>

                                        <td class="">
                                            <a href="{{ route('admin.pharmacies.view') }}">
                                                <i class="fas fa-eye text-secondary text-lg"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <h6 class=" my-auto">04</h6>
                                        </td>
                                        <td>
                                            <div class="d-flex  py-1">
                                                <div>
                                                    <img src="{{ asset('portal/assets/img/team-3.jpg') }}"
                                                        class="avatar border-radius-lg me-3 avatar-sm" alt="image">
                                                </div>
                                                <div class="d-flex flex-column justify-content-center">
                                                    <h6 class=" mb-0">Beverly Matthews</h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-sm">Beverlymatthews@gmail.com</td>
                                        <td class="text-sm">
                                            112 hawkin street </td>
                                        <td class="text-sm"><b class="text-info">Essentials</b></td>
                                        <td class="">
                                            <a href="{{ route('admin.pharmacies.view') }}">
                                                <i class="fas fa-eye text-secondary text-lg"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <h6 class=" my-auto">05</h6>
                                        </td>
                                        <td>
                                            <div class="d-flex  py-1">
                                                <div>
                                                    <img src="{{ asset('portal/assets/img/team-3.jpg') }}"
                                                        class="avatar border-radius-lg me-3 avatar-sm" alt="image">
                                                </div>
                                                <div class="d-flex flex-column justify-content-center">
                                                    <h6 class=" mb-0">Beverly Matthews</h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-sm">Beverlymatthews@gmail.com</td>
                                        <td class="text-sm">
                                            112 hawkin street </td>
                                        <td class="text-sm"><b class="text-dark">Enterprise</b></td>

                                        <td class="">
                                            <a href="{{ route('admin.pharmacies.view') }}">
                                                <i class="fas fa-eye text-secondary text-lg"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <h6 class=" my-auto">06</h6>
                                        </td>
                                        <td>
                                            <div class="d-flex  py-1">
                                                <div>
                                                    <img src="{{ asset('portal/assets/img/team-3.jpg') }}"
                                                        class="avatar border-radius-lg me-3 avatar-sm" alt="image">
                                                </div>
                                                <div class="d-flex flex-column justify-content-center">
                                                    <h6 class=" mb-0">Beverly Matthews</h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-sm">Beverlymatthews@gmail.com</td>
                                        <td class="text-sm">
                                            112 hawkin street </td>
                                        <td class="text-sm"><b class="text-info">Essentials</b></td>
                                        <td class="">
                                            <a href="{{ route('admin.pharmacies.view') }}">
                                                <i class="fas fa-eye text-secondary text-lg"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <h6 class=" my-auto">07</h6>
                                        </td>
                                        <td>
                                            <div class="d-flex  py-1">
                                                <div>
                                                    <img src="{{ asset('portal/assets/img/team-3.jpg') }}"
                                                        class="avatar border-radius-lg me-3 avatar-sm" alt="image">
                                                </div>
                                                <div class="d-flex flex-column justify-content-center">
                                                    <h6 class=" mb-0">Beverly Matthews</h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-sm">Beverlymatthews@gmail.com</td>
                                        <td class="text-sm">
                                            112 hawkin street </td>
                                        <td class="text-sm"><b class="text-dark">Enterprise</b></td>
                                        <td class="">
                                            <a href="{{ route('admin.pharmacies.view') }}">
                                                <i class="fas fa-eye text-secondary text-lg"></i>
                                            </a>
                                        </td>
                                    </tr> --}}

                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
