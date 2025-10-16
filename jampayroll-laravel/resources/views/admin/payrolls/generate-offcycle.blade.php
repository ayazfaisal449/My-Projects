@extends('admin.layouts.app') 
@section('page_heading', 'Payroll Management') 
@section('content') 
@include('admin.payrolls.tabs')
<div class="container-fluid py-1">
    <div class="row mt-2">
        <div class="col-12">
            <div class="card">
                <!-- Card header -->
                <div class="card-header pb-0">
                    <div class="row">
                        <div class="col-md-5">
                            <h5 class="mb-0 text-success">Payroll Process</h5>
                        </div>
                        <div class="col-md-3 align-content-end">
                            {{--
                            <div class="input-group input-group-outline mb-3">
                                <span class="right-input-group-text px-3"><i class="fas fa fa-search"></i></span>
                                <input placeholder="Search" id="mysearch" type="text" name="city" class="form-control right-group" />
                            </div>
                            --}}
                        </div>
                        <div class="col-md-4 text-end"></div>
                        <div class="co-12 my-3">
                            <div class="card green-background p-2">
                                <div class="row text-dark">
                                    <div class="col-md-10 px-3 my-2">
                                        <div class="fw-bold text">Off-Cycle <span class="text-success">(Custom)</span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <form id="add_off_cycle" action="{{ route('payroll-processor.off-cycle.generate') }}" method="post">
                            @csrf
                            <div class="col-12 my-2">

                                <div class="row">
                                    <div class="col-md-4 col-sm-12 d-flex mt-2">
                                        <label for="employee-select" class="text-bold">Employee Name:</label>
                                        <select id="employee-select" class="pt-2 w-100" multiple name="employees[]">
                                            <option value="select-all" id="select-all">Select All</option>
                                            @foreach ($employees as $employee)
                                                <option value="{{ $employee->employeeDetails->id ?? '' }}">{{ $employee->employeeDetails->first_name ?? '' }} {{ $employee->employeeDetails->last_name ?? '' }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4 col-sm-12 d-flex justify-content-center align-items-center">
                                        <label for="employee-select" class="mx-2 text-bold">Pay Period:</label>
                                        <div class="input-group input-group-outline my-1 mx-1 w-100">
                                            <input type="date" name="start_date" class="form-control w-100 rounded" />
                                        </div>
                                        <div class="input-group input-group-outline my-1 mx-2 w-100">
                                            <input type="date" name="end_date" class="form-control w-100 rounded" />
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12 d-flex justify-content-start align-items-center">
                                        <label for="employee-select" class="mx-2 text-bold">Paycheck Date:</label>
                                        <div class="input-group input-group-outline my-1 mx-1 w-100">
                                            <input type="date" class="form-control w-100 rounded" name="paycheck_date" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 text-end my-2">
                                <button type="submit" class="btn btn-sm btn-success text-xxs border-radius-md green-gradient px-3">
                                    Generate Payroll
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 
@section('scripts')
<script src="{{ asset('assets/js/select2.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $("#employee-select").select2({
        placeholder: "Select Employees",
        allowClear: true,
        width: "300px",
    });

    // Select all option
    $("#employee-select").on("select2:select", function (e) {
        var selectedValue = e.params.data.id;
        if (selectedValue === "select-all") {
            var allOptions = $("#employee-select option");
            var selectedOptions = [];
            allOptions.each(function () {
                if (this.value !== "select-all") {
                    selectedOptions.push(this.value);
                }
            });
            $("#employee-select").val(selectedOptions).trigger("change");
        }
    });

    $('#add_off_cycle').validate({
        rules: {
            'employees[]':{required:true},
            paycheck_date:{ required: true },
            start_date:{ required: true},
            end_date:{ required: true }
        },
        messages: {
            paycheck_date:{ required: 'Please select a Pay Check date.' },
            start_date:{ required: 'Please select Start Date.' },
            end_date:{ required: 'Please select End Date.' }
        },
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
@push('custom-css')
<link rel="stylesheet" href="{{ asset('assets/css/select2.css') }}" />
<style>
    .select2-container--default .select2-selection--multiple .select2-selection__rendered li {
        list-style: none;
        font-size: 13px;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__rendered {
        box-sizing: border-box;
        list-style: none;
        margin: 0;
        padding: 2px 5px;
        width: 100%;
    }
</style>
@endpush
