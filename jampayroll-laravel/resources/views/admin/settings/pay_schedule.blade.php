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
                                <h5 class="">Pay Schedule</h5>
                            </div>
                            <div class="col-6 text-end align-content-end">
                                <div class="d-inline-flex">
                                    <button data-bs-toggle="modal" @disabled(!isset($paySchedule)) data-bs-target="#next-step" class="btn btn-warning border-radius-md ms-3 px-4 py-2 mb-0" type="submit">Add Reminders</button>
                                    <button data-bs-toggle="modal" data-bs-target="#add-payschedule" class="btn btn-success green-gradient border-radius-md ms-1 px-3 py-2 mb-0" type="submit">
                                        Add Pay Schedule
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div> 
                    <div class="card-body pt-0 px-0">
                        <div class="table-responsive">
                            <table class="table table-flush" id="datatable-search">
                                <thead class="thead-light bg-lightgreen">
                                    <tr>
                                        <th>From</th>
                                        <th>To</th>
                                        <th>Check Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody style="font-size: 14px;">
                                    @forelse ($periods as $period)
                                    <tr>
                                        <td class="px-4 py-1">{{ $period['from'] }}</td>
                                        <td class="px-4 py-1">{{ $period['to'] }}</td>
                                        <td class="px-4 py-1">{{ $period['check_date'] }}</td>
                                        <td>
                                            <div class="badge w-70 py-2
                                                @if($period['status'] === 'Current')
                                                    badge-success
                                                @elseif($period['status'] === 'Upcoming')
                                                    badge-info
                                                @else
                                                    badge-secondary
                                                @endif">
                                                {{ $period['status'] }}
                                            </div>
                                        </td>                                
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="text-center">No data found !!</td>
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
    @isset($paySchedule)
        <div class="modal fade" id="next-step" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true">
            <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title font-weight-normal" id="exampleModalLabel">
                            <span class="mx-2 text-success"><i class="fa fa-bell"></i></span> Notification
                        </h6>
                        <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="payNotificationForm" action="{{ route('settings.payschedule.update.notification',$paySchedule) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="py-1">
                                <label class="form-label text-bold mb-0">When do you want to be notified for the upcoming payroll?</label>
                                <div class="input-group input-group-outline my-1">
                                    <div class="input-group input-group-outline my-1">
                                        @php
                                            $payrollNotifications = [
                                                '3_days' => '3 Days Before',
                                                '4_days' => '4 Days Before',
                                                '5_days' => '5 Days Before',
                                            ];
                                        @endphp
                                        <select class="form-select px-2 my-1 border rounded w-100" name="upcoming_payroll" required>
                                            <option disabled value="">Select Notification</option>
                                            @foreach ($payrollNotifications as $key => $value)
                                                <option @selected($key == $paySchedule->upcoming_payroll) value="{{ $key }}">{{ $value }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="py-1 my-3 text-end">
                                <button type="submit" class="btn btn-sm btn-success border-radius-md green-gradient px-5">
                                    Update
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endisset
    <div class="modal fade" id="add-payschedule" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true">
        <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title font-weight-normal" id="exampleModalLabel">Add Pay Schedule</h6>
                    <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="payScheduleUpdateForm" action="{{ route('settings.payschedule.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="py-1">
                            <label class="form-label mb-0">Pay Frequency </label>
                            <div class="input-group input-group-outline my-1">
                                @php
                                    $payroll_frequenies = [
                                        'weekly' => 'Weekly',
                                        'bi-weekly' => 'Bi-Weekly',
                                        'semi-monthly' => 'Semi-Monthly',
                                        'monthly' => 'Monthly',
                                        'quarterly' => 'Quarterly',
                                        'semi-annually' => 'Semi-Annually',
                                        'annually' => 'Annually',
                                    ];
                                @endphp
                                <select class="form-select px-2 my-1 w-100 rounded border" name="payroll_frequency">
                                    <option disabled value="">Select Pay Frequency</option>
                                    @foreach ($payroll_frequenies as $key => $value)
                                        <option value="{{ $key }}">{{ $value }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <label class="form-label mb-0">New Check Date</label>
                            <div class="input-group input-group-outline my-1">
                                <input type="date" class="form-control w-100 rounded border" name="paycheck_date" required />
                            </div>
                            <label class="form-label mb-0 mt-3">Pay Period</label>
                            <div class="row my-2">
                                <div class="col-6">
                                    <div class="input-group input-group-outline my-1">
                                        <input type="date" class="form-control w-100 rounded border" name="pay_start_date" required />
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="input-group input-group-outline my-1">
                                        <input type="date" class="form-control w-100 rounded border" name="pay_end_date" required />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="py-1 my-3 px-2 text-end">
                        <button class="btn btn-sm btn-success border-radius-md green-gradient px-5" type="submit">
                        Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
@endsection 
@section('scripts') 
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>

    $('#payNotificationForm').validate({
        rules: {
            upcoming_payroll:{ required: true},
        },
        messages: {
            upcoming_payroll:{ required: 'Please select a Payroll Notification.'},
        }
    });

    // Error display
    @if(session('success'))
        Swal.fire({
            title: "Success!",
            text: @json(session('success')),
            icon: "success",
            confirmButtonText: "OK",
        });
    @endif
    @if(session('error'))
        Swal.fire({
            title: "Error!",
            text: @json(session('error')),
            icon: "error",
            confirmButtonText: "OK",
        });
    @endif
</script>
@endsection 
@push('custom-css')
<style>
    .small-icon {
        font-size: 20px;
    }
</style>
@endpush
