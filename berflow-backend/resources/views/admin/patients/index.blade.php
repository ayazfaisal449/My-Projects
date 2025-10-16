@extends('layouts.portal.master')
@section('title')
    Patients
@endsection
@section('type')
    Super Admin
@endsection
@section('breadcrumb')
<nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
                        <div><img src="{{asset('portal/assets/img/dashboard gray.png')}}" class="mx-1 " /></div>
                        <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">/
                            Patients
                        </li>
                    </ol>
                    <h6>Patients</h6>

                </nav>
@endsection
@section('content')

    @if (session('success'))
        <div class="alert alert-success alert-dismissible text-white" role="alert">
            <span class="text-sm"><b>Success!</b> {{ session('success') ?? 'Success' }}</span>
            <button type="button" class="btn-close text-lg py-3 opacity-10" data-bs-dismiss="alert"
                aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible text-white" role="alert">
            <span class="text-sm"><b>Error!</b> {{ session('error') ?? 'Error' }}</span>
            <button type="button" class="btn-close text-lg py-3 opacity-10" data-bs-dismiss="alert"
                aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif


<div class="container-fluid py-4">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <!-- Card header -->
                        <div class="card-header pb-0">
                            <div class="d-lg-flex">
                                <div>
                                    <h5 class="mb-0">Patients</h5>

                                </div>

                            </div>
                        </div>
                        <div class="card-body px-0 pb-0 mt-0  pt-0">
                            <div class="table-responsive">
                                <table class="table table-flush" id="products-list">
                                    <thead class="thead-light">
                                        <tr>
                                            <th class="text-dark opacity-9">ID</th>
                                            <th class="text-dark opacity-9">PATIENT NAME</th>
                                            <th class="text-dark opacity-9">EMAIL</th>
                                            <th class="text-dark opacity-9">CONTACT</th>
                                            <th class="text-dark opacity-9">STATUS</th>

                                        </tr>
                                    </thead>
                                    <tbody>

                                        @foreach ($users as $i => $user)
                                        
                                            <tr>
                                                <td>
                                                    <h6 class=" my-auto">{{ $i+1 }}</h6>
                                                </td>
                                                <td>
                                                    <div class="d-flex  py-1">
                                                        <div>
                                                            <img src="{{ $user->getUserPic() }}"
                                                                class="avatar border-radius-lg me-3 avatar-sm" alt="image">
                                                        </div>
                                                        <div class="d-flex flex-column justify-content-center">
                                                            <h6 class=" mb-0">{{ $user->first_name .' '. $user->last_name }}</h6>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-sm">{{ $user->email }}</td>
                                                <td class="text-sm">
                                                    {{ $user->patient?->contact }}
                                                </td>
                                                <td>
                                                    <div class="dropleft ms-3">
                                                        <button class="btn dropdown-toggle" type="button"
                                                            id="dropdownStatus{{ $user->patient?->id }}" data-bs-toggle="dropdown"
                                                            aria-expanded="false"
                                                            style="background: {{ $user->patient?->status === 'Active' ? '#C8FFDC' : '#FFC8C8' }};
                                                            color: {{ $user->patient?->status === 'Active' ? '#2DB25E' : '#DB2525' }};">
                                                            {{ $user->patient?->status }}
                                                        </button>
                                                        <ul class="dropdown-menu"
                                                            aria-labelledby="dropdownStatus{{ $user->patient?->id }}">
                                                            <li>
                                                                <form
                                                                    action="{{ route('admin.patients.status-update', encrypt_id($user->patient?->id)) }}"
                                                                    method="POST">
                                                                    @csrf
                                                                    @method('PUT')
                                                                    <input type="hidden" name="status" value="Active">
                                                                    <button type="submit"
                                                                        class="dropdown-item">Active</button>
                                                                </form>
                                                            </li>
                                                            <li>
                                                                <form
                                                                    action="{{ route('admin.patients.status-update', encrypt_id($user->patient?->id)) }}"
                                                                    method="POST">
                                                                    @csrf
                                                                    @method('PUT')
                                                                    <input type="hidden" name="status" value="In-active">
                                                                    <button type="submit"
                                                                        class="dropdown-item">Inactive</button>
                                                                </form>
                                                            </li>
                                                        </ul>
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
@endsection

@section('script')

<script>
    setTimeout(() => $('.alert').fadeOut('slow'), 2000);
</script>

@endsection
