@extends('admin.layouts.app') 
@section('page_heading', 'Payroll Management') 
@section('content') 
@include('admin.payrolls.tabs')
<div class="container-fluid py-1">
    <div class="row mt-2">
        <div class="col-12">
            <div class="card">
                <!-- Card header -->
                <div class="card-header p-3">
                    <div class="row align-items-stretch">
                        <div class="col-md-5">
                            <h5 class="mb-0">Payroll Schedule</h5>
                        </div>
                    </div>
                </div>
                <div class="card-body pt-0 px-0">
                        <div class="table-responsive">
                            <table class="table table-flush" id="datatable-search">
                                <thead class="thead-light bg-lightgreen">
                                    <tr>
                                        <th>Name</th>
                                        <th>Payroll Frequency</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody style="font-size: 14px;">
                                    @forelse ($paySchedules as $paySchedule)
                                    <tr>
                                        <td class="px-4 py-1">{{ $paySchedule->name ?? '' }}</td>
                                        <td class="px-4 py-1">{{ ucwords($paySchedule->payroll_frequency) ?? '' }}</td>
                                        <td class="px-4 py-1">
                                            <a href="javascript:void(0)" id="{{ $location->id ?? '' }}" data-bs-toggle="modal" data-bs-target="#next-step-{{ $paySchedule->id }}" style="background-color:#8080800d;" class="btn btn-sm text-success p-1 px-2 shadow rounded-circle editLocBtn">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <a href="javascript:void(0)" class="btn btn-sm text-danger p-1 px-2 shadow rounded-circle delete-payschedule" style="background-color:#8080800d;" data-id="{{ $paySchedule->id }}">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                            <a href="{{ route('payroll-processor.schedule-list',['id'=>$paySchedule->id]) }}" class="btn btn-sm text-info p-1 px-2 shadow rounded-circle" style="background-color:#8080800d;" data-id="{{ $paySchedule->id }}">
                                                <i class="fa fa-sync"></i>
                                            </a>
                                            <!-- Edit Location Modal -->
                                            <div class="modal fade" id="next-step-{{ $paySchedule->id }}" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true">
                                                <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h6 class="modal-title font-weight-normal" id="exampleModalLabel">Add Location</h6>
                                                            <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">×</span>
                                                            </button>
                                                        </div>

                                                        <form id="scheduleEditForm_{{ $paySchedule->id ?? '' }}" action="{{ route('settings.payschedule.update',$paySchedule) }}" method="POST">
                                                            @csrf 
                                                            @method('PUT')

                                                            <div class="modal-body">
                                                                <div class="py-1">
                                                                    <label class="form-label mb-0">Pay Frequency </label>
                                                                    <div class="input-group input-group-outline my-1">
                                                                        <input type="text" placeholder="Enter Pay Name" value="{{ $paySchedule->name ?? '' }}" class="form-control w-100 rounded border" name="name" required />
                                                                    </div>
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
                                                                                <option @selected($key == $paySchedule->payroll_frequency) value="{{ $key }}">{{ $value }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                    <label class="form-label mb-0">New Check Date</label>
                                                                    <div class="input-group input-group-outline my-1">
                                                                        <input type="date" class="form-control w-100 rounded border" value="{{ \Carbon\Carbon::create($paySchedule->paycheck_date)->format('Y-m-d') ?? '' }}" name="paycheck_date" required />
                                                                    </div>
                                                                    <label class="form-label mb-0 mt-3">Pay Period</label>
                                                                    <div class="row my-2">
                                                                        <div class="col-6">
                                                                            <div class="input-group input-group-outline my-1">
                                                                                <input type="date" class="form-control w-100 rounded border" value="{{ \Carbon\Carbon::create($paySchedule->pay_start_date)->format('Y-m-d') ?? '' }}" name="pay_start_date" required />
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <div class="input-group input-group-outline my-1">
                                                                                <input type="date" class="form-control w-100 rounded border" value="{{ \Carbon\Carbon::create($paySchedule->pay_end_date)->format('Y-m-d') ?? '' }}" name="pay_end_date" required />
                                                                            </div>
                                                                        </div>
                                                                        <div class="py-1 my-3 text-end">
                                                                        <button class="btn btn-sm btn-success border-radius-md green-gradient px-5 editBtn" id="{{ $paySchedule->id ?? '' }}" type="submit">
                                                                            Update
                                                                        </button>
                                                                </div>
                                                                    </div>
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
@endsection 
@section('scripts')
<script src="{{asset('assets/js/plugins/choices.min.js')}}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const dataTableSearch = new simpleDatatables.DataTable("#datatable-search", {
        searchable: false,
        fixedHeight: true,
        perPageSelect: false,
    });
    $("#mysearch").on("keyup", function () {
        dataTableSearch.search(this.value).draw();
    });
</script>
<script>
    var win = navigator.platform.indexOf("Win") > -1;
    if (win && document.querySelector("#sidenav-scrollbar")) {
        var options = {
            damping: "0.5",
        };
        Scrollbar.init(document.querySelector("#sidenav-scrollbar"), options);
    }
</script>
<script>
    if (document.getElementById("notification-time")) {
        var element = document.getElementById("notification-time");
        const example = new Choices(element, {
            searchEnabled: false,
        });
    }

    $(document).on("click", ".delete-payschedule", function () {
        let payScheduleId = $(this).data("id");
        let url = "{{ route('settings.payschedule.delete',['id' => ':id']) }}".replace(':id',payScheduleId);

        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                let deleteForm = $("<form>", {
                    method: "POST",
                    action: url,
                });

                deleteForm.append('<input type="hidden" name="_token" value="{{ csrf_token() }}">');
                deleteForm.append('<input type="hidden" name="_method" value="DELETE">');

                $("body").append(deleteForm);
                deleteForm.submit();
            }
        });
    });

    $(document).ready(function () {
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
    });
</script>
@endsection
