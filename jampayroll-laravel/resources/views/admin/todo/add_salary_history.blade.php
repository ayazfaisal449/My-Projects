@extends('admin.layouts.app-auth') 
@section('content')
<main class="main-content mt-0 px-5">
    <h4 class="m-3"><i class="fa fa-arrow-left"></i> &nbsp; Add Salary History</h4>
    <form id="salaryHistoryForm" method="POST" action="{{ route('employeeSalary.store', ['company_id' => request()->company_id]) }}">
        @csrf
        <div class="row min-vh-60 m-3 border-radius-xl bg-lightgreen shadow justify-content-center">
            <div class="card bg-white mb-4 border-radius-md shadow w-95 py-4 my-4">
                <div class="row px-4">
                    <div class="col-md-4 col-sm-12">
                        <label class="form-label text-bold">Period </label>
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <input type="text" class="form-control w-100 rounded" name="salary_period" id="date-range" placeholder="Select date range" />
                        </div>
                    </div>

                    <div class="col-md-4 col-sm-12">
                        <label class="form-label text-bold">From </label>
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <input placeholder="12345" type="date" readonly name="salary_from" id="from_date" class="form-control w-100 rounded" />
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-12">
                        <label class="form-label text-bold">To</label>
                        <div class="input-group input-group-outline mb-3 focused is-focused">
                            <input placeholder="John" type="date" readonly name="salary_to" id="to_date" class="form-control w-100 rounded" />
                        </div>
                    </div>
                    <div class="row" style="visibility: hidden;" id="showdiv">
                        <h6 class="my-2">Amount</h6>
                        <div class="col-md-6 col-sm-12">
                            <label class="form-label">Gross Income</label>
                            <div class="input-group input-group-outline mb-3 focused is-focused">
                                <input placeholder="$ Enter Amount" type="number" name="salaryHistory[0][gross_income]" class="form-control w-100 rounded" />
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12">
                            <label class="form-label">Pay Type</label>
                            <div class="input-group input-group-outline mb-3 focused is-focused">
                                @php
                                    $pay_types = ['regular'=>'Regular', 'overtime'=>'Overtime', 'commission'=>'Commission', 'bonus'=>'Bonus', 'holiday'=>'Holiday', 'allowance'=>'Allowance'];
                                @endphp
                                <select class="form-select border px-2 w-100 rounded" name="salaryHistory[0][pay_type]">
                                    @foreach ($pay_types as $key => $pay)
                                        <option value="{{ $key }}">{{ $pay }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6 col-sm-12">
                            <label class="form-label">Deduction Name</label>
                            <div class="input-group input-group-outline mb-3 focused is-focused">
                                <input placeholder="Loan Repayments" type="text" name="salaryHistory[0][deduction_name]" class="form-control w-100 rounded" />
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12">
                            <label class="form-label">Tax Name</label>
                            <div class="input-group input-group-outline mb-3 focused is-focused">
                                <input placeholder="Income Tax" type="text" name="salaryHistory[0][tax_name]" class="form-control w-100 rounded" />
                            </div>
                        </div>

                        <div class="col-md-6 col-sm-12">
                            <label class="form-label">Deduction Amount</label>
                            <div class="input-group input-group-outline mb-3 focused is-focused">
                                <input placeholder="$ Deduction Amount" type="number" name="salaryHistory[0][deduction_amount]" class="form-control w-100 rounded" />
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12">
                            <label class="form-label">Tax Amount</label>
                            <div class="input-group input-group-outline mb-3 focused is-focused">
                                <input placeholder="$ Tax Amount" type="number" name="salaryHistory[0][tax_amount]" class="form-control w-100 rounded" />
                            </div>
                        </div>

                        <div class="col-md-6 col-sm-12">
                            <label class="form-label">Net Income</label>
                            <div class="input-group input-group-outline mb-3 focused is-focused">
                                <input placeholder="$ Net Income" type="number" name="salaryHistory[0][net_income]" class="form-control w-100 rounded" />
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12">
                            <label class="form-label">Status</label>
                            <div class="input-group input-group-outline mb-3 focused is-focused">
                                <select class="form-select border px-2 w-100 rounded" name="salaryHistory[0][status]">
                                    <option value="paid">Paid</option>
                                    <option value="unpaid">Unpaid</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row" id="appendSalaryForm"></div>
                    <div class="col-12">
                        <div class="py-0 my-1 px-3 text-end">
                            <button type="button" id="Addbtn" class="btn btn-sm btn-outline-success border-radius-md p-2 px-4 d-none"> 
                                <i class="fa fa-circle-plus mx-1"></i>Add More 
                            </button>
                            {{--
                            <a href="{{url('/dashboard')}}" class="btn btn-sm btn-success border-radius-md green-gradient p-2 px-4">
                                Save
                            </a>
                            --}}
                            <button type="submit" class="btn btn-sm btn-success border-radius-md green-gradient p-2 px-4">Save</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</main>
@endsection 
@section('links')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" />
@endsection 
@push('custom-css')
<style>
    body {
        overflow-x: hidden !important;
    }

    .radio-container:checked + label .custom-radio {
        background-color: #007bff;
        color: #fff;
    }

    .fs-Small {
        font-size: small !important;
    }

    .upload-btn {
        background: #afafaf 0% 0% no-repeat padding-box;
        opacity: 0.5;
        color: #000000;
    }

    .row-bg-green {
        background: rgba(138, 194, 103, 0.3);
        /* Green background with 30% opacity */
        border-radius: 8px;
    }
</style>
@endpush 
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    $(document).ready(function () {
        let counter = 1;

        $("label").click(function () {
            $(".custom-radio").removeClass("btn-outline-success");
            $(this).addClass("btn-outline-success");
        });
        
        flatpickr("#date-range", {
        mode: "range",
        dateFormat: "Y-m-d",
        onChange: function (selectedDates, dateStr, instance) {
                if (selectedDates.length === 2) {
                    $("#showdiv").css("visibility", "visible");
                    var dates = $('#date-range').val().split(" to ");
                    var startDate = dates[0]; // "2025-04-09"
                    var endDate = dates[1];   // "2025-04-24"

                    $("#from_date").val(startDate);
                    $("#to_date").val(endDate);
                    $('#Addbtn').removeClass('d-none');
                } else {
                    $("#showdiv").css("visibility", "hidden");
                    $('#Addbtn').addClass('d-none');
                    $("#from_date").val("");
                    $("#to_date").val("");
                }
            },
        });      
        
        $("#Addbtn").click(function () {
            var html = '';
            html += `
            <h6 class="my-2">Amount</h6>
            <div class="col-md-6 col-sm-12">
                <label class="form-label">Gross Income</label>
                <div class="input-group input-group-outline mb-3 focused is-focused">
                    <input placeholder="$ Enter Amount" type="number" name="salaryHistory[${counter}][gross_income]" class="form-control w-100 rounded" />
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <label class="form-label">Pay Type</label>
                <div class="input-group input-group-outline mb-3 focused is-focused">
                    <select class="form-select border px-2 w-100 rounded" name="salaryHistory[${counter}][pay_type]">
                        <option value="regular">Regular</option>
                        <option value="overtime">Overtime</option>
                        <option value="commission">Commission</option>
                        <option value="bonus">Bonus</option>
                        <option value="holiday">Holiday</option>
                        <option value="allowance">Allowance</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <label class="form-label">Deduction Name</label>
                <div class="input-group input-group-outline mb-3 focused is-focused">
                    <input placeholder="Loan Repayments" type="text" name="salaryHistory[${counter}][deduction_name]" class="form-control w-100 rounded" />
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <label class="form-label">Tax Name</label>
                <div class="input-group input-group-outline mb-3 focused is-focused">
                    <input placeholder="Income Tax" type="text" name="salaryHistory[${counter}][tax_name]" class="form-control w-100 rounded" />
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <label class="form-label">Deduction Amount</label>
                <div class="input-group input-group-outline mb-3 focused is-focused">
                    <input placeholder="$ Deduction Amount" type="number" name="salaryHistory[${counter}][deduction_amount]" class="form-control w-100 rounded" />
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <label class="form-label">Tax Amount</label>
                <div class="input-group input-group-outline mb-3 focused is-focused">
                    <input placeholder="$ Tax Amount" type="number" name="salaryHistory[${counter}][tax_amount]" class="form-control w-100 rounded" />
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <label class="form-label">Net Income</label>
                <div class="input-group input-group-outline mb-3 focused is-focused">
                    <input placeholder="$ Net Income" type="number" name="salaryHistory[${counter}][net_income]" class="form-control w-100 rounded" />
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <label class="form-label">Status</label>
                <div class="input-group input-group-outline mb-3 focused is-focused">
                    <select class="form-select border px-2 w-100 rounded" name="salaryHistory[${counter}][status]">
                        <option value="paid">Paid</option>
                        <option value="unpaid">Unpaid</option>
                    </select>
                </div>
            </div>
            `;
            $('#appendSalaryForm').append(html);

            $(`[name="salaryHistory[${counter}][gross_income]"]`).rules("add", {
                required: true,
                number: true,
                messages: {
                    required: "Please enter a gross income",
                    number: "Please enter a valid number",
                },
            });
            $(`[name="salaryHistory[${counter}][deduction_name]"]`).rules("add", {
                required: true,
                minlength: 2,
                maxlength: 50,
                messages: {
                    required: "Please enter a deduction name",
                    minlength: "Please enter at least 3 characters",
                    maxlength: "Please enter no more than 50 characters",
                },
            });
            $(`[name="salaryHistory[${counter}][tax_name]"]`).rules("add", {
                required: true,
                minlength: 2,
                maxlength: 50,
                messages: {
                    required: "Please enter a tax name",
                    minlength: "Please enter at least 3 characters",
                    maxlength: "Please enter no more than 50 characters",
                },
            });
            $(`[name="salaryHistory[${counter}][deduction_amount]"]`).rules("add", {
                required: true,
                number: true,
                messages: {
                    required: "Please enter a deduction amount",
                    number: "Please enter a valid number",
                },
            });
            $(`[name="salaryHistory[${counter}][tax_amount]"]`).rules("add", {
                required: true,
                number: true,
                messages: {
                    required: "Please enter a tax amount",
                    number: "Please enter a valid number",
                },
            });
            $(`[name="salaryHistory[${counter}][net_income]"]`).rules("add", {
                required: true,
                number: true,
                messages: {
                    required: "Please enter a net income",
                    number: "Please enter a valid number",
                },
            });

            counter++;
        });
        
        $('#salaryHistoryForm').validate({
            rules: {
                salary_period: {
                    required: true,
                },
                'salaryHistory[0][gross_income]': {
                    required: true,
                    number: true,
                },
                'salaryHistory[0][deduction_name]':{
                    required: true,
                    minlength: 2,
                    maxlength: 50,
                },
                'salaryHistory[0][tax_name]':{
                    required: true,
                    minlength: 2,
                    maxlength: 50,
                },
                'salaryHistory[0][deduction_amount]':{
                    required: true,
                    number: true,
                },
                'salaryHistory[0][tax_amount]': {
                    required: true,
                    number: true,
                },
                'salaryHistory[0][net_income]': {
                    required: true,
                    number: true,
                }
            },
            messages: {
                salary_period: {
                    required: "Please select a salary period",
                },
                'salaryHistory[0][gross_income]': {
                    required: "Please enter a gross income",
                    number: "Please enter a valid number",
                },
                'salaryHistory[0][deduction_name]': {
                    required: "Please enter a deduction name",
                    minlength: "Please enter at least 3 characters",
                    maxlength: "Please enter no more than 50 characters",
                },
                'salaryHistory[0][tax_name]': {
                    required: "Please enter a tax name",
                    minlength: "Please enter at least 3 characters",
                    maxlength: "Please enter no more than 50 characters",
                },
                'salaryHistory[0][deduction_amount]': {
                    required: "Please enter a deduction amount",
                    number: "Please enter a valid number",
                },
                'salaryHistory[0][tax_amount]': {
                    required: "Please enter a tax amount",
                    number: "Please enter a valid number",
                },
                'salaryHistory[0][net_income]': {
                    required: "Please enter a net income",
                    number: "Please enter a valid number",
                }
            }
        }); 
        // $("input:text[name='salary_period']").change(function () {
        //     var salaryPeriod = $(this).val();
        //     explodeDate = salaryPeriod.split('to');
        //     console.log(explodeDate);
            
        //     if (explodeDate.length ==  2) {

        //     }else {
        //         $('#salaryHistoryForm').validate({});
        //     }
        // });
    });
</script>
@endsection
