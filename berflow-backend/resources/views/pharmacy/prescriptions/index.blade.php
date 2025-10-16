@extends('layouts.portal.master')
@section('title')
    Prescriptions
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
                <img src="{{ asset('portal/assets/img/Prescriptions.png') }}" class="mx-1" />
            </div>
            <li class="breadcrumb-item text-dark mt-1 text-sl" aria-current="page">/
                Prescriptions
            </li>
        </ol>
        <h6>Prescriptions</h6>
    </nav>
@endsection
@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card p-3 mt-3">
                    <div class="d-lg-flex">
                        <div class="col-md-8">
                            <h5 class="mb-0">Prescriptions</h5>

                        </div>

                        <div class="col-md-4 my-auto d-flex gap-1">
                            <div class="col-md-6">
                                <select class="form-control" name="choices-category" id="choices-category">
                                    <option value="Choice 1" selected="">Filter by Site</option>
                                    <option value="Choice 2">Site 1</option>
                                    <option value="Choice 2">Site 2</option>
                                    <option value="Choice 3">Site 3</option>
                                    <option value="Choice 4">Site 4</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <select class="form-control" name="choices-status" id="choices-status">
                                    <option value="Choice 1" selected="">Staus</option>
                                    <option value="Choice 2">Completed</option>
                                    <option value="Choice 2">Pending</option>
                                    <option value="Choice 3">Cancelled</option>
                                    <option value="Choice 5">Completed</option>
                                </select>
                            </div>
                        </div>

                    </div>
                    <div class="table-responsive">
                        <table class="table table-flush" id="products-list">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-dark opacity-9">ID</th>
                                    <th class="text-dark opacity-9">PATIENT NAME</th>
                                    <th class="text-dark opacity-9">DATE</th>
                                    <th class="text-dark opacity-9">SITE</th>
                                    <th class="text-dark opacity-9">BILL</th>
                                    <th class="text-dark opacity-9">DOCTOR NAME</th>
                                    <th class="text-dark opacity-9">STATUS</th>
                                    <th class="text-dark opacity-9">ACTION</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($appointments as $i => $appointment)
                                    <tr>
                                        <td class="text-sm">
                                            <h6>{{ $i+1 }}</h6>
                                        </td>
                                        <td>
                                            <div class="d-flex  py-1">
                                                <div>
                                                    <img src="{{ $appointment?->patient?->user?->getUserPic() }}"
                                                        class="avatar border-radius-lg me-3 avatar-sm" alt="image">
                                                </div>
                                                <div class="d-flex flex-column justify-content-center">
                                                    <h6 class="text-dark text-secondary mb-0">{{ $appointment?->patient?->user?->first_name .' '. $appointment?->patient?->user?->last_name }}</h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-sm">
                                            <h6>{{ $appointment?->date }}</h6>
                                        </td>
                                        <td class="text-sm">
                                            <h6>site</h6>
                                        </td>
                                        <td class="text-sm">
                                            <div class="input-group input-group-outline mb-3">
                                                @if($appointment->prescription?->status == 'Completed')
                                                    <h6>${{ $appointment->prescription?->bill }} </h6>
                                                @else
                                                <input type="text"
                                                    name="bill"
                                                    value="{{ $appointment->prescription?->bill }}"
                                                    class="form-control bill-input"
                                                    placeholder="$0.00"
                                                    data-id="{{ $appointment->id }}">
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex  py-1">
                                                <div>
                                                    <img src="{{ $appointment?->doctor?->user?->getUserPic() }}"
                                                        class="avatar border-radius-lg me-3 avatar-sm" alt="image">
                                                </div>
                                                <div class="d-flex flex-column justify-content-center">
                                                    <h6 class="text-dark text-secondary mb-0">{{ $appointment?->doctor?->user?->first_name .' '. $appointment?->doctor?->user?->last_name }}</h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="dropleft ">
                                                @php
                                                    $statusClasses = [
                                                        'Pending'     => 'badge-primary',
                                                        'Completed'   => 'badge-success',
                                                        'Cancelled'   => 'badge-danger',
                                                        // 'In-progress' => 'badge-info',
                                                        // 'start'       => 'btn-info',
                                                    ];

                                                    $badgeClass = $statusClasses[$appointment->prescription?->status] ?? 'badge-secondary';
                                                @endphp

                                                <div class="dropdown">
                                                    {{-- @if ($appointment->prescription?->status == 'Completed')
                                                    <button class="btn badge {{ $badgeClass }}" type="button"
                                                            id="dropdownImport{{ $appointment->id }}"
                                                            aria-expanded="false">
                                                        {{ ucfirst($appointment->prescription?->status) }}
                                                    </button>
                                                    @else --}}
                                                    <button class="btn dropdown-toggle py-2 badge {{ $badgeClass }}" type="button"
                                                            id="dropdownImport{{ $appointment->id }}" data-bs-toggle="dropdown"
                                                            aria-expanded="false">
                                                        {{ ucfirst($appointment->prescription?->status) }}
                                                    </button>
                                                    {{-- @endif --}}
                                                    <ul class="dropdown-menu" aria-labelledby="dropdownImport{{ $appointment->id }}">
                                                        <li><a class="dropdown-item status-update" href="javascript:;" data-id="{{ $appointment->id }}" data-status="Pending">Pending</a></li>
                                                        <li><a class="dropdown-item status-update" href="javascript:;" data-id="{{ $appointment->id }}" data-status="Completed">Completed</a></li>
                                                        <li><a class="dropdown-item status-update" href="javascript:;" data-id="{{ $appointment->id }}" data-status="Cancelled">Cancelled</a></li>
                                                    </ul>
                                                </div>


                                                <ul class="dropdown-menu" aria-labelledby="dropdownImport">
                                                    {{-- <li><a class="dropdown-item" href="javascript:;">Pending</a></li> --}}
                                                    <li><a class="dropdown-item" href="javascript:;">Completed</a></li>
                                                    <li><a class="dropdown-item" href="javascript:;">Cancelled</a></li>
                                                </ul>

                                            </div>
                                        </td>
                                        <td class="">
                                            <a href="{{ route('pharmacy.prescription.view',$appointment->id) }}">
                                                <i class="fas fa-eye text-secondary text-lg"></i>
                                            </a>
                                            <a href="">
                                                <i class="fas fa-trash  text-lg text-secondary"></i>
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
                    <div class="col-md-12">
                        <label class="form-label  mb-0 text-xs font-weight-bold"> Hospital Name<sup
                                class="text-danger text-sm">*</sup></label>
                        <select class="form-control" name="choices-doctors" id="choices-doctors-one">
                            <option value="Choice 2">Lakeside Hospital</option>
                            <option value="Choice 3">Greenside Hospital</option>
                            <option value="Choice 4">Medical Meadow Hospital</option>
                            <option value="Choice 5">Riverbend Hospital</option>
                            <option value="Choice 6">Beacon Hill Hospital</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">

                    <button type="button" class="btn btn-info  ml-auto" data-bs-dismiss="modal">Add</button>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')

<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    });

    // Existing status update handler
    $(document).on('click', '.status-update', function () {
        const appointmentId = $(this).data('id');
        const newStatus = $(this).data('status');

        $.ajax({
            url: '{{ route("pharmacy.prescription.update") }}',
            type: 'POST',
            data: {
                id: appointmentId,
                status: newStatus
            },
            success: function (response) {
                location.reload();
            },
            error: function () {
                alert('Status update failed.');
            }
        });
    });

    // New handler for bill input on Enter key press
    $(document).on('keydown', '.bill-input', function (event) {
        if (event.key === 'Enter') {
            event.preventDefault();

            const appointmentId = $(this).data('id');
            const billValue = $(this).val();

            $.ajax({
                url: '{{ route("pharmacy.prescription.updateBill") }}',
                type: 'POST',
                data: {
                    id: appointmentId,
                    bill: billValue
                },
                success: function (response) {
                    location.reload();
                },
                error: function () {
                    alert('Bill update failed.');
                }
            });
        }
    });
</script>

@endsection
