@extends('admin.layouts.app') 
@section('page_heading', 'Settings') 
@section('content')
<main class="main-content mt-0 px-2">
    <div class="container-fluid py-1">
        <div class="row mb-5">
            <div class="col-lg-3">
                @include('admin.settings.tabs')
            </div>
            <div class="col-lg-9 mt-lg-0 mt-4">
                <div class="card card-body px-0" id="basic-info">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-6">
                                <h5 class="">Payroll Configuration</h5>
                                <x-validation-error />
                            </div>
                            <div class="col-6 text-end"></div>
                            <div class="col-6 align-items-center">
                                <div class="col-lg-12 col-sm-8">
                                    <div class="nav-wrapper position-relative end-0">
                                        <ul class="nav nav-pills nav-fill p-1" role="tablist">
                                            <li class="nav-item" role="presentation">
                                                <a class="nav-link mb-0 px-0 py-1 active" data-bs-toggle="tab" href="#payroll_frequency" role="tab" aria-selected="true">
                                                    Payroll Frequency
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link mb-0 px-0 py-1" data-bs-toggle="tab" href="#shifts" role="tab" aria-selected="false">
                                                    Shift
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link mb-0 px-0 py-1" data-bs-toggle="tab" href="#pay_types" role="tab" aria-selected="false">
                                                    Pay Types
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body pt-0 px-0">
                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="payroll_frequency" role="tabpanel" aria-labelledby="home-tab">
                                {{-- <div class="text-end my-2">
                                    <button data-bs-toggle="modal" data-bs-target="#payroll-modal" class="btn btn-success green-gradient border-radius-md ms-3 px-4 py-2 mb-0 mx-3" type="submit">Add Payroll Frequency</button>
                                </div> --}}
                                <div class="table table-responsive">
                                    <table class="table align-items-center mb-0">
                                        <thead class="bg-lightgreen">
                                            <tr>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Title
                                                </th>
                                                <th class="text-uppercase text-secondary text-end text-xxs font-weight-bolder opacity-7 ps-2">
                                                    Status
                                                </th>

                                                {{-- <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                                    Action
                                                </th> --}}
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                @if (isset($payroll))
                                                    <td class="px-4 py-1">
                                                        {{ strtoupper($payroll->payroll_frequency ?? '') }}
                                                    </td>
                                                    <td class="d-flex align-items-center justify-content-end ">
                                                        @isset($payroll->status)
                                                        <span class="status-label badge {{ $payroll->status ? 'badge-success' : 'badge-danger' }}">
                                                            {{ $payroll->status ? 'Active' : 'Inactive' }}
                                                        </span>
                                                        @endisset
                                                    </td>
                                                @else 
                                                <td colspan="2" class="text-center">
                                                    {{ __('No Payroll Frequency Found !!') }}
                                                </td>
                                                @endif

                                                {{-- <td class="px-2 py-1">
                                                    <a data-bs-toggle="modal" data-bs-target="#payroll-modal-{{ $payroll->id }}" class="btn btn-sm rounded-circle shadow text-success p-2 py-1">
                                                        <i class="fa fa-edit fa-sm"></i>
                                                    </a>

                                                    <a href="javascript:void(0)" class="btn btn-sm rounded-circle shadow text-danger p-2 py-1 delete-payroll" data-id="{{ $payroll->id }}">
                                                        <i class="fa fa-trash fa-sm"></i>
                                                    </a>
                                                    <div class="mx-2 form-check form-switch my-auto is-filled">
                                                        <input class="form-check-input payroll-status" type="checkbox" data-id="{{ $payroll->id }}" {{ $payroll->status ? 'checked' : '' }}>
                                                    </div>
                                                </td> --}}
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="tab-pane fade show" id="pay_types" role="tabpanel" aria-labelledby="home-tab">
                                <div class="text-end my-2">
                                    <button data-bs-toggle="modal" data-bs-target="#add-paytypes" class="btn btn-success green-gradient border-radius-md ms-3 px-4 py-2 mb-0 mx-3" type="submit">Add Pay Types</button>
                                </div>
                                <div class="table table-responsive">
                                    <table class="table align-items-center mb-0">
                                        <thead class="bg-lightgreen">
                                            <tr>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Title
                                                </th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                                    Status
                                                </th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                                    Action
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($paytypes as $paytype)
                                            <tr>
                                                <td class="px-4 py-1">
                                                    {{ $paytype->pay_type }}
                                                </td>
                                                <td class="d-flex align-items-center">
                                                    <span id="pay_type_badge_{{ $paytype->id ?? '' }}" class="status-label badge {{ $paytype->status ? 'badge-success' : 'badge-danger' }}">
                                                        {{ $paytype->status ? 'Active' : 'Inactive' }}
                                                    </span>
                                                    <div class="mx-2 form-check form-switch my-auto is-filled">
                                                        <input class="form-check-input paytype-status" type="checkbox" data-id="{{ $paytype->id }}" {{ $paytype->status ? 'checked' : '' }}>
                                                    </div>
                                                </td>
                                                <td class="px-2 py-1">
                                                    <a href="javascript:void(0)" class="btn btn-sm rounded-circle shadow text-danger p-2 py-1 delete-paytype" data-id="{{ $paytype->id }}">
                                                        <i class="fa fa-trash fa-sm"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="3" class="text-center">
                                                    {{ __('No Pay Types Found !!') }}
                                                </td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="tab-pane fade show Shifts" id="shifts" role="tabpanel" aria-labelledby="home-tab">
                                <div class="text-end my-2">
                                    <button data-bs-toggle="modal" data-bs-target="#add-shifts" class="btn btn-success green-gradient border-radius-md ms-3 px-4 py-2 mb-0 mx-3" type="submit">Add Shift</button>
                                </div>
                                <div class="table table-responsive">
                                    <table class="table align-items-center mb-0">
                                        <thead class="bg-lightgreen">
                                            <tr>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Title
                                                </th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Shift Timing
                                                </th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                                    Working Hours
                                                </th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                                    Break Time
                                                </th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                                    Status
                                                </th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                                    Action
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($shifts as $shift)
                                            @php
                                                $shiftStart = \Carbon\Carbon::parse($shift->shift_start);
                                                $shiftEnd = \Carbon\Carbon::parse($shift->shift_end);
                                                $breakStart = \Carbon\Carbon::parse($shift->break_start);
                                                $breakEnd = \Carbon\Carbon::parse($shift->break_end);
                
                                                $totalShiftMinutes = $shiftEnd->diffInMinutes($shiftStart);
                                                $totalBreakMinutes = $breakEnd->diffInMinutes($breakStart);
                
                                                $workingMinutes = $totalShiftMinutes - $totalBreakMinutes;
                
                                                $hours = floor($workingMinutes / 60);
                                                $minutes = $workingMinutes % 60;
                                            @endphp
                                            <tr>
                                                <td class="px-4 py-1">{{ $shift->title }}</td>
                                                <td>{{ \Carbon\Carbon::parse($shift->shift_start)->format('h:i A') }} to {{ \Carbon\Carbon::parse($shift->shift_end)->format('h:i A') }}</td>
                                                <td>{{ @abs($hours) }} hrs</td>
                                                <td>{{ \Carbon\Carbon::parse($shift->break_start)->format('h:i A') }} to {{ \Carbon\Carbon::parse($shift->break_end)->format('h:i A') }}</td>

                                                <td class="d-flex align-items-center">
                                                    <span id="shift_badge_{{ $shift->id }}" class="status-label badge {{ $shift->status ? 'badge-success' : 'badge-danger' }}">
                                                        {{ $shift->status ? 'Active' : 'Inactive' }}
                                                    </span>
                                                    <div class="mx-2 form-check form-switch my-auto is-filled">
                                                        <input class="form-check-input shift-status" type="checkbox" data-id="{{ $shift->id }}" {{ $shift->status ? 'checked' : '' }}>
                                                    </div>
                                                </td>

                                                <td class="px-2 py-1">
                                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#add-shifts-{{ $shift->id }}" class="btn btn-sm rounded-circle shadow text-success p-2 py-1">
                                                        <i class="fa fa-edit fa-sm"></i>
                                                    </a>

                                                    <a href="javascript:void(0)" class="btn btn-sm rounded-circle shadow text-danger p-2 py-1 delete-shift" data-id="{{ $shift->id }}">
                                                        <i class="fa fa-trash fa-sm"></i>
                                                    </a>

                                                    <div class="modal fade" id="add-shifts-{{ $shift->id }}" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true">
                                                        <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
                                                            <div class="modal-content" style="background: white;">
                                                                <div class="modal-header">
                                                                    <h6 class="modal-title font-weight-normal" id="exampleModalLabel">Add Shift</h6>
                                                                    <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                                                                        <span aria-hidden="true">×</span>
                                                                    </button>
                                                                </div>
                                                                <form id="shift_edit_{{ $shift->id ?? '' }}" action="{{ route('setting.shift.update', $shift->id) }}" method="POST">
                                                                    @csrf
                                                                    @method('PUT')
                                                                    <div class="modal-body">
                                                                        <div class="py-1">
                                                                            <label class="form-label text-bold mb-0">Title</label>
                                                                            <div class="input-group input-group-outline my-1">
                                                                                <input type="text" class="form-control w-100 rounded" name="title" value="{{ old('title', $shift->title ?? '') }}" placeholder="Weekly" required />
                                                                            </div>
                                                                            <h6 class="my-4">
                                                                                Shift Timing
                                                                            </h6>
                                                                            <div class="row">
                                                                                <div class="col-6 d-flex">
                                                                                    <label class="fform-label text-bold mt-3 mx-2">From</label>
                                                                                    <div class="input-group input-group-outline my-1">
                                                                                        <input type="time" class="form-control w-100 rounded" name="shift_start" value="{{ $shift->shift_start ? \Carbon\Carbon::parse($shift->shift_start)->format('H:i') : '' }}" placeholder="Weekly" required />
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-6 d-flex">
                                                                                    <label class="form-label text-bold mt-3 mx-2">To</label>
                                                                                    <div class="input-group input-group-outline my-1">
                                                                                        <input type="time" class="form-control w-100 rounded" name="shift_end" value="{{ $shift->shift_end ? \Carbon\Carbon::parse($shift->shift_end)->format('H:i') : '' }}" placeholder="Weekly" required />
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <h6 class="my-4">
                                                                                Break Time
                                                                            </h6>
                                                                            <div class="row">
                                                                                <div class="col-6 d-flex">
                                                                                    <label class="fform-label text-bold mt-3 mx-2">From</label>
                                                                                    <div class="input-group input-group-outline my-1">
                                                                                        <input type="time" class="form-control w-100 rounded" name="break_start" value="{{ $shift->break_start ? \Carbon\Carbon::parse($shift->break_start)->format('H:i') : '' }}" placeholder="Weekly" required />
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-6 d-flex">
                                                                                    <label class="form-label text-bold mt-3 mx-2">To</label>
                                                                                    <div class="input-group input-group-outline my-1">
                                                                                        <input type="time" class="form-control w-100 rounded" name="break_end" value="{{ $shift->break_end ? \Carbon\Carbon::parse($shift->break_end)->format('H:i') : '' }}" placeholder="Weekly" required />
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            {{-- <h6 class="my-4">
                                                                                Working Hours: 8 hrs
                                                                            </h6> --}}
                                                                            <div>
                                                                                <strong>Note:</strong>
                                                                                <p>Note: Shift Hours - Break Time = Working Hours</p>
                                                                            </div>
                                                                        </div>
                                                                        <div class="py-1 my-3 text-end">
                                                                            <button class="btn btn-sm btn-success border-radius-md green-gradient px-5 btn_edit_shift" type="submit" id="{{ $shift->id ?? '' }}">
                                                                                Update
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="10" class="text-center">
                                                    {{ __('No Shifts Found !!') }}
                                                </td>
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
    </div>

    <!-- Add PayTypes Modal -->
    <div class="modal fade" id="add-paytypes" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true">
        <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title font-weight-normal" id="exampleModalLabel">Add Pay Types</h6>
                    <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="addPayTypeForm" action="{{ route('setting.paytype.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <label class="form-label text-bold text-dark">Select Pay Type</label>
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <select name="pay_types[]" multiple class="form-select select2 w-100 py-2 px-3 rounded select-pay-type" style="width: 430px;">
                                <option value="">Select</option>
                                @foreach ($uniquePayTypes as $payType)
                                    <option {{ in_array($payType, $selectedPayTypes ?? []) ? 'selected' : '' }} value="{{ $payType }}">{{ $payType }}</option>
                                @endforeach
                            </select>
                        </div>
                        <span id="payrollerror"></span>
                        <div class="py-1 my-3 text-end">
                            <button class="btn btn-sm btn-success border-radius-md green-gradient px-5" type="submit">
                                Save
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Add Shift Modal -->
    <div class="modal fade" id="add-shifts" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true">
        <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title font-weight-normal" id="exampleModalLabel">Add Shift</h6>
                    <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="shiftForm" action="{{ route('setting.shift.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="py-1">
                            <label class="form-label text-bold mb-0">Title</label>
                            <div class="input-group input-group-outline my-1">
                                <input type="text" class="form-control w-100 rounded" name="title" placeholder="Daily" />
                            </div>
                            <h6 class="my-4"> 
                                Shift Timing
                            </h6>
                            <div class="row">
                                <div class="col-6 d-flex">
                                    <label class="fform-label text-bold mt-3 mx-2">From</label>
                                    <div class="input-group input-group-outline my-1">
                                        <input type="time" class="form-control w-100 rounded" name="shift_start" placeholder="Weekly" required />
                                    </div>
                                </div>
                                <div class="col-6 d-flex">
                                    <label class="form-label text-bold mt-3 mx-2">To</label>
                                    <div class="input-group input-group-outline my-1">
                                        <input type="time" class="form-control w-100 rounded" name="shift_end" placeholder="Monthly" required />
                                    </div>
                                </div>
                            </div>
                            <h6 class="my-4">
                                Break Time
                            </h6>
                            <div class="row">
                                <div class="col-6 d-flex">
                                    <label class="fform-label text-bold mt-3 mx-2">From</label>
                                    <div class="input-group input-group-outline my-1">
                                        <input type="time" class="form-control w-100 rounded" name="break_start" placeholder="Break Time" required />
                                    </div>
                                </div>
                                <div class="col-6 d-flex">
                                    <label class="form-label text-bold mt-3 mx-2">To</label>
                                    <div class="input-group input-group-outline my-1">
                                        <input type="time" class="form-control w-100 rounded" name="break_end" placeholder="Break End" required />
                                    </div>
                                </div>
                            </div>
                            {{-- <h6 class="my-4">
                                Working Hours: 8 hrs
                            </h6> --}}
                            <div>
                                <strong>Note:</strong>
                                <p>Note: Shift Hours - Break Time = Working Hours</p>
                            </div>
                        </div>
                        <div class="py-1 my-3 text-end">
                            <button class="btn btn-sm btn-success border-radius-md green-gradient px-5" type="submit">
                                Save
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
@endsection 
@section('links')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endsection
@section('scripts') 
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    @include('admin.settings.status.pay_types') 
    @include('admin.settings.status.pay_rolls') 
    @include('admin.settings.status.shift') 
    @include('admin.sweet_alerts.settings.payroll_scripts')
    @include('admin.sweet_alerts.settings.shifts_scripts') 
    @include('admin.sweet_alerts.settings.paytype_scripts') 
    <script>
        @if(session('success'))
            Swal.fire({
                title: "Success!",
                text: @json(session('success')),
                icon: "success",
                confirmButtonText: "OK"
            });
        @endif
        @if(session('error'))
            Swal.fire({
                title: "Error!",
                text: @json(session('error')),
                icon: "error",
                confirmButtonText: "OK"
            });
        @endif
    </script>
@endsection 
@push('custom-css')
<style>
    .small-icon {
        font-size: 20px;
        /* Adjust the size as needed */
    }

    .nav-pills .nav-link {
        color: #333;
        /* Default color for non-active tabs */
        background-color: transparent;
        /* Ensure no background color */
        border-bottom: 2px solid transparent;
        /* Invisible underline for non-active tabs */
    }

    .nav-pills .nav-link.active {
        color: #09c063;
        /* Active tab color */
        background-color: transparent;
        box-shadow: none;
        /* Remove background color */
        border-bottom: 3px solid #09c063;
        border-radius: 0%;
        /* Green underline for active tab */
    }

    .form-switch .form-check-input:checked {
        border-color: #09c063;
        background-color: #09c063;
    }
    .select2-container .select2-search--inline .select2-search__field {
        padding-bottom: 23px;
    }
</style>
@endpush
