@extends('layouts.portal.master')
@section('title')
    Affiliated Hospitals
@endsection
@section('type')
    Pharmacy
@endsection
@section('style')
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div>
                <img src="{{ asset('portal/assets/img/hospital-grey-com.png') }}" class="mx-1" />
            </div>
            <li class="breadcrumb-item text-dark mt-1 text-sl" aria-current="page">/
                Affiliated Hospitals
            </li>
        </ol>
        <h6>Affiliated Hospitals</h6>
    </nav>
@endsection
@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible text-white" role="alert">
            <span class="text-sm"><b>Success!</b> {{ session('success') ?? 'Success' }}</span>
            <button type="button" class="btn-close text-lg py-3 opacity-10" data-bs-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible text-white" role="alert">
            <span class="text-sm"><b>Error!</b> {{ session('error') ?? 'Error' }}</span>
            <button type="button" class="btn-close text-lg py-3 opacity-10" data-bs-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card p-3 mt-3">
                    <div class="row align-items-center">
                        <!-- Left Section -->
                        <div class="col-md-6  ">
                            <h5 class="mb-0">Affiliated Hospitals</h5>
                        </div>
                        <!-- Right Section -->
                        <div class="col-md-3 ms-auto">
                            <div class="d-flex gap-1   flex-wrap ">
                                <!-- Dropdown -->
                                <div class="">
                                    <select id="statusDropdown" onchange="updateStyles(this)"
                                        style="
                                    padding: 7px 10px;
                                    font-size: 16px;
                                    border-radius: 5px;
                                    cursor: pointer;
                                  ">
                                        <option value="Choice 1" selected>Status</option>
                                        <option value="Choice 2">Pending</option>
                                        <option value="Choice 3">Approved</option>
                                    </select>
                                </div>
                                <!-- Button -->
                                <div class="flex-shrink-0">
                                    <a href="#" class="btn btn-info" data-bs-toggle="modal"
                                        data-bs-target="#addvaccine">
                                        NEW REQUEST
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-flush" id="products-list">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-dark opacity-9">ID</th>
                                    <th class="text-dark opacity-9">HOSPITAL NAME</th>
                                    <th class="text-dark opacity-9">LOCATION</th>
                                    <th class="text-dark opacity-9">STATUS</th>
                                    <th class="text-dark opacity-9">ACTION</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($affilliatedHospitals as $i => $affilliatedHospital)
                                    <tr>
                                        <td class="text-sm">
                                            <h6>{{ $i + 1 }}</h6>
                                        </td>
                                        <td>
                                            <div class="d-flex  py-1">
                                                <div>
                                                    <img src="{{ $affilliatedHospital->hospital?->user?->getUserPic() }}"
                                                        class="avatar border-radius-lg me-3 avatar-sm" alt="image">
                                                </div>
                                                <div class="d-flex flex-column justify-content-center">
                                                    <h6 class="text-dark text-secondary mb-0">
                                                        {{ $affilliatedHospital->hospital?->user?->first_name . ' ' . $affilliatedHospital->hospital?->user?->last_name }}
                                                    </h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-sm">
                                            {{ $affilliatedHospital->hospital?->street_address . ' ' . $affilliatedHospital->hospital?->city }}
                                        </td>
                                        <td class="text-sm">
                                            <span
                                                class="badge @if ($affilliatedHospital->request_status == 'Pending') badge-warning
                                                @elseif($affilliatedHospital->request_status == 'Approved') badge-success
                                                @elseif($affilliatedHospital->request_status == 'Rejected') badge-danger
                                                @else badge-info @endif badge-lg w-100">{{ $affilliatedHospital->request_status }}</span>
                                        </td>
                                        <td class="d-flex">
                                            <a
                                                href="{{ route('pharmacy.affiliated-hospitals.view-hospital', encrypt_id($affilliatedHospital->hospital?->id)) }}">
                                                <img src="{{ asset('portal/assets/img/view.png') }}" class="me-2" />
                                            </a>
                                            @if ($affilliatedHospital->request_status == 'Pending')
                                                <form
                                                    action="{{ route('pharmacy.affiliated-hospitals.destroy', encrypt_id($affilliatedHospital->id)) }}"
                                                    method="POST" class="d-inline ms-2">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="btn btn-sm btn-outline-danger border-0 p-1"
                                                        onclick="return confirm('Are you sure you want to remove this request?')"
                                                        title="Remove Request">
                                                        <i class="fas fa-trash  text-lg text-secondary"></i>
                                                    </button>
                                                </form>
                                            @endif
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

    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card p-3 mt-3">
                    <div class="row align-items-center">
                        <!-- Left Section -->
                        <div class="col-md-6 py-3 ">
                            <h5 class="mb-0">Affiliated Doctors</h5>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-flush" id="products-list">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-dark opacity-9">ID</th>
                                    <th class="text-dark opacity-9">Doctor NAME</th>
                                    <th class="text-dark opacity-9">LOCATION</th>
                                    <th class="text-dark opacity-9">STATUS</th>
                                    <th class="text-dark opacity-9">ACTION</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($affilliatedDoctors as $i => $affilatedDoctor)
                                    <tr>
                                        <td class="text-sm">
                                            <h6>{{ $i + 1 }}</h6>
                                        </td>
                                        <td>
                                            <div class="d-flex  py-1">
                                                <div>
                                                    <img src="{{ $affilatedDoctor->doctor?->user?->getUserPic() }}"
                                                        class="avatar border-radius-lg me-3 avatar-sm" alt="image">
                                                </div>
                                                <div class="d-flex flex-column justify-content-center">
                                                    <h6 class="text-dark text-secondary mb-0">
                                                        {{ $affilatedDoctor->doctor?->user?->first_name . ' ' . $affilatedDoctor->doctor?->user?->last_name }}
                                                    </h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-sm">
                                            {{ $affilatedDoctor->doctor?->street_address . ' ' . $affilatedDoctor->doctor?->city }}
                                        </td>
                                        <td class="text-sm">
                                            <span
                                                class="badge badge-lg w-100
                                                @if ($affilatedDoctor->request_status == 'Pending') badge-warning
                                                @elseif($affilatedDoctor->request_status == 'Approved') badge-success
                                                @elseif($affilatedDoctor->request_status == 'Rejected') badge-danger
                                                @else badge-info @endif">
                                                {{ $affilatedDoctor->request_status }}
                                            </span>
                                        </td>
                                        <td class="d-flex">
                                            <a
                                                href="{{ route('pharmacy.affiliated-hospitals.view-doctor', encrypt_id($affilatedDoctor->doctor?->id)) }}">
                                                <img src="{{ asset('portal/assets/img/view.png') }}" class="me-2" />
                                            </a>
                                            @if ($affilatedDoctor->request_status == 'Pending')
                                                <form
                                                    action="{{ route('pharmacy.affiliated-hospitals.destroy', encrypt_id($affilatedDoctor->id)) }}"
                                                    method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-link p-0"
                                                        onclick="return confirm('Are you sure you want to remove this request?')">
                                                        <img src="{{ asset('portal/assets/img/delete-icon.png') }}"
                                                            alt="Remove" title="Remove Request" />
                                                    </button>
                                                </form>
                                            @endif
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

    <form method="POST" id="appointment-form" class="ajax-form"
        action="{{ route('pharmacy.affiliated-hospitals.store') }}" novalidate>
        @csrf
        <div class="modal fade" id="addvaccine" tabindex="-1" role="dialog" aria-labelledby="modal-default"
            aria-hidden="true">
            <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title" id="modal-title-default">Send New Request</h6>
                        <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="col-12 position-relative">
                            <label class="form-label   mb-0 text-xs font-weight-bold">
                                Hospital</label>
                            <select class="form-control mb-3" name="hospital_id" id="hospital_id">
                                <option value="" {{ empty($old['hospital_id']) ? 'selected' : '' }}>Select
                                    Hospital</option>
                                @foreach ($hospitals as $hospital)
                                    <option value="{{ $hospital->id }}"
                                        {{ ($old['hospital_id'] ?? '') == $hospital->user_id ? 'selected' : '' }}>
                                        {{ $hospital->user?->first_name . ' ' . $hospital->user?->last_name }}
                                    </option>
                                @endforeach
                            </select>
                            <i class="fa fa-chevron-down"
                                style="position: absolute;right: 20px;bottom: 5%;transform: translateY(-50%);pointer-events: none;"></i>
                        </div>
                        <div class="col-12 position-relative">
                            <label class="form-label   mb-0 text-xs font-weight-bold">
                                Doctors</label>
                            <select class="form-control mb-3" name="doctor_id" id="doctor_id">
                                <option value="" {{ empty($old['doctor_id']) ? 'selected' : '' }}>Select
                                    Doctors</option>
                                @foreach ($doctors as $doctor)
                                    <option value="{{ $doctor->id }}"
                                        {{ ($old['doctor_id'] ?? '') == $doctor->user_id ? 'selected' : '' }}>
                                        {{ $doctor->user?->first_name . ' ' . $doctor->user?->last_name }}
                                    </option>
                                @endforeach
                            </select>
                            <i class="fa fa-chevron-down"
                                style="position: absolute;right: 20px;bottom: 5%;transform: translateY(-50%);pointer-events: none;"></i>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-info  ml-auto" data-bs-dismiss="modal">Add</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
@section('script')
    <script>
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 2000);
    </script>
@endsection
