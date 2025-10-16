@extends('layouts.portal.master')
@section('title')
    Prescription
@endsection
@section('type')
    Patient
@endsection
@section('style')
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div><img src="{{ asset('portal/assets/img/Settings gray.png') }}" class="mx-1 " /></div>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">/
                Prescriptions
            </li>
        </ol>
        <h6>Prescriptions</h6>

    </nav>
@endsection
@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible text-white fade show" role="alert" id="success-alert">
            <span class="text-sm"><b>Success!</b> {{ session('success') ?? 'Success' }}</span>
            <button type="button" class="btn-close text-lg py-3 opacity-10" data-bs-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card">

                    <div class="card-header pb-0">
                        <div class="d-lg-flex">
                            <div>
                                <h5 class="mb-0">Prescriptions</h5>
                            </div>
                        </div>
                    </div>
                    <div class="card-body px-0 pb-0">
                        <div class="table-responsive">
                            <table class="table table-flush" id="products-list">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-dark opacity-9">ID</th>
                                        <th class="text-dark opacity-9">DATE</th>
                                        <th class="text-dark opacity-9">DOCTOR</th>
                                        <th class="text-dark opacity-9">ACTION</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($user->patient->appointments as $index => $appointment)
                                            @if ($appointment->prescription && $appointment->prescription?->pharmacy_id === null)
                                                <tr>
                                                    <td><h6 class="my-auto">{{ $index + 1 }}</h6></td>
                                                    <td><h6>{{ $appointment->date }}</h6></td>
                                                    <td class="text-sm">
                                                        {{ $appointment->doctor?->user?->first_name .' '. $appointment->doctor?->user?->last_name }}
                                                    </td>
                                                    <td>
                                                        <button type="button" class="btn btn-sm btn-lg mt-4 mb-0 text-white"
                                                                style="background-color: #22C7B8;" data-bs-toggle="modal"
                                                                data-bs-target="#addimport-{{ $index }}">SELECT PHARMACY</button>
                                                    </td>
                                                </tr>

                                                <!-- Modal -->
                                                <div class="modal fade" id="addimport-{{ $index }}" tabindex="-1" role="dialog" aria-labelledby="modal-default"
                                                    aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h6 class="modal-title" id="modal-title-default">Add New Prescription</h6>
                                                                <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">×</span>
                                                                </button>
                                                            </div>

                                                            @if ($appointment?->appointmentPrescriptions)
                                                                @foreach ($appointment->appointmentPrescriptions as $i => $p)
                                                                    <div class="modal-body">
                                                                        <div class="p-3 border-radius-lg" style="background-color: #f4fcfc;">
                                                                            <h5 class="mt-3 text-info">Treatment Details ~ <b>{{ $i + 1 }}</b></h5>
                                                                            <div class="row mt-2">
                                                                                <div class="row">
                                                                                    <div class="col-md-3"><p class="text-sm font-weight-bold text-dark">Medicine Name</p></div>
                                                                                    <div class="col-md-3"><p class="text-sm font-weight-normal">{{ $p->medicine_name }}</p></div>
                                                                                    <div class="col-md-3"><p class="text-sm font-weight-bold text-dark">Medicine Type</p></div>
                                                                                    <div class="col-md-3"><p class="text-sm font-weight-normal">{{ $p->medicine_type }}</p></div>
                                                                                </div>
                                                                                <div class="row my-2">
                                                                                    <div class="col-md-3"><p class="text-sm font-weight-bold text-dark">Dosage</p></div>
                                                                                    <div class="col-md-3"><p class="text-sm font-weight-normal">{{ $p->dosage }}</p></div>
                                                                                    <div class="col-md-3"><p class="text-sm font-weight-bold text-dark">Length of Treatment</p></div>
                                                                                    <div class="col-md-3"><p class="text-sm font-weight-normal">{{ $p->length_treatment }}</p></div>
                                                                                </div>
                                                                                <div class="row my-2">
                                                                                    <div class="col-md-3"><p class="text-sm font-weight-bold text-dark">Warning</p></div>
                                                                                    <div class="col-md-3"><p class="text-sm font-weight-normal">{{ $p->warning }}</p></div>
                                                                                    <div class="col-md-3"><p class="text-sm font-weight-bold text-dark">Description</p></div>
                                                                                    <div class="col-md-3"><p class="text-sm font-weight-normal">{{ $p->description }}</p></div>
                                                                                </div>
                                                                                <div class="row d-flex justify-content-between">
                                                                                    <div class="col-md-12">
                                                                                        <p class="text-sm font-weight-bold text-dark">Notes :</p>
                                                                                    </div>
                                                                                    <div class="col-md-12">
                                                                                        <p class="text-sm font-weight-normal">{{ $p->description }}</p>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                            @endif

                                                            <form method="post" action="{{ route('patient.prescription.update') }}">
                                                                @csrf
                                                                <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
                                                                <div class="col-md-12 mt-3">
                                                                    <label class="form-label mb-0 text-xs font-weight-bold">Select Pharmacy</label>
                                                                    <select class="form-control" name="pharmacy_id" required>
                                                                        <option value="">Select Pharmacy</option>
                                                                        @foreach ($pharmacies as $pharmacy)
                                                                            <option value="{{ $pharmacy->id }}">
                                                                                {{ $pharmacy->user?->first_name .' '. $pharmacy->user?->last_name .' ('. $pharmacy->your_location .')' }}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="submit" class="btn btn-info ml-auto">SEND RESPONSE</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    @endsection
    @section('script')
     <script>
        setTimeout(() => {
            const alert = document.getElementById('success-alert');
            if (alert) {
                alert.classList.remove('show');
                alert.classList.add('fade');
                setTimeout(() => alert.remove(), 600);
            }
        }, 2000);
    </script>
    @endsection
