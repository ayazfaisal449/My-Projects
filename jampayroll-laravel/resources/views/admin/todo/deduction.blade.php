@extends('admin.layouts.app-auth')
@section('content')
<main class="main-content mt-0 px-5">
    <div class="min-vh-60 m-3 border-radius-xl bg-lightgreen shadow">
        <form id="deductionForm" action="{{ route('deduction.store', ['company_id' => request()->company_id]) }}" method="POST">
            @csrf
            @php
                $currencies = ['$', '%'];
                $ferquencies = ['monthly'=>'Monthly', 'per_period'=>'Per Pay Period'];
                $deductionTypes = ['Pre-Tax', 'Post-Tax'];
            @endphp
            <div class="row">
                <div class="col-md-8 col-sm-12 p-6">
                    <h2 class="mb-3">What deductions do you apply in your organization?</h2>
                    <div class="w-70 mx-3">
                        <div class="row" id="append_to">
                            @forelse ($deductions as $deduction)
                            <div class="row deduction-row" id="deduction_{{ $loop->index }}">
                                <div class="col-12 mb-3">
                                    <div class="py-1 d-flex row-bg-green border-radius-lg">
                                        @for ($ded=0; $ded < count($deductionTypes); $ded++)
                                            <div class="form-check mt-2 ps-2 text-dark">
                                                <input class="form-check-input" {{ $deductionTypes[$ded] == $deduction->deduction_type ? 'checked' : '' }} value="{{ $deductionTypes[$ded] ?? '' }}" type="radio" name="deductions[{{ $loop->index }}][deduction_type]" />
                                                <label class="custom-control-label">{{ $deductionTypes[$ded] ?? '' }}</label>
                                            </div>
                                        @endfor
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="hidden" name="deductions[{{ $loop->index }}][id]" value="{{ $deduction->id ?? '' }}" />
                                        <input type="text" placeholder="e.g., Health Insurance, Retirement Plan, Loan Repayment" class="form-control w-100 rounded" value="{{ $deduction->deducation_name ?? '' }}" name="deductions[{{ $loop->index }}][deducation_name]" required />
                                    </div>
                                </div>

                                <div class="col-8">
                                    <label class="form-label text-bold text-dark">Amount</label>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="number" class="form-control w-100 rounded" value="{{ $deduction->amount ?? '' }}" name="deductions[{{ $loop->index }}][amount]" placeholder="Amount" required />
                                    </div>
                                </div>
                                <div class="col-4">
                                    <label class="form-label text-bold text-dark" style="margin-bottom: 26px;"></label>
                                    <div class="input-group input-group-outline mb-3">
                                        <select name="deductions[{{ $loop->index }}][amount_currency]" class="form-select px-2 border w-100 rounded">
                                            @foreach ($currencies as $currency)
                                            <option value="{{ $currency }}" @selected($currency == $deduction->amount_currency)>{{ $currency }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-8">
                                    <label class="form-label text-bold text-dark">Threshold</label>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="number" name="deductions[{{ $loop->index }}][threshold]" value="{{ $deduction->threshold ?? '' }}" class="form-control w-100 rounded" placeholder="Threshold" required />
                                    </div>
                                </div>
                                <div class="col-4">
                                    <label class="form-label text-bold text-dark" style="margin-bottom: 26px;"></label>
                                    <div class="input-group input-group-outline mb-3">
                                        <select name="deductions[{{ $loop->index }}][threshold_currency]" class="form-select px-2 border w-100 rounded">
                                            @foreach ($currencies as $currency)
                                                <option value="{{ $currency }}" @selected($currency == $deduction->threshold_currency)>{{ $currency }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label text-bold text-dark">Frequency</label>
                                    <div class="input-group input-group-outline mb-3">
                                        <select name="deductions[{{ $loop->index }}][frequency]" class="form-select px-2 border w-100 rounded">
                                            @foreach ($ferquencies as $key => $ferquency)
                                                <option value="{{ $key }}" @selected($key == $deduction->frequency)>{{ $ferquency }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-6">
                                    <label class="form-label text-bold text-dark">Start Date</label>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="date" name="deductions[{{ $loop->index }}][start_date]" value="{{ $deduction->start_date ?? '' }}" class="form-control w-100 rounded" required />
                                    </div>
                                </div>
                                <div class="col-6">
                                    <label class="form-label text-bold text-dark">End Date</label>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="date" name="deductions[{{ $loop->index }}][end_date]" value="{{ $deduction->end_date ?? '' }}" class="form-control w-100 rounded" />
                                    </div>
                                </div>
                            </div>
                            @empty
                            <div class="row deduction-row" id="deduction_0">
                                <div class="col-12">
                                    <div class="py-1 d-flex row-bg-green border-radius-lg">
                                        @foreach ($deductionTypes as $deductionType)
                                            <div class="form-check mt-2 ps-2 text-dark">
                                                <input class="form-check-input" @checked($loop->first) value="{{ $deductionType ?? '' }}" type="radio" name="deductions[0][deduction_type]" />
                                                <label class="custom-control-label">{{ $deductionType ?? '' }}</label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label text-bold text-dark">Deduction Name</label>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="hidden" name="deductions[0][id]" value="0" />
                                        <input type="text" placeholder="e.g., Health Insurance, Retirement Plan, Loan Repayment" class="form-control w-100 rounded" name="deductions[0][deducation_name]" required />
                                    </div>
                                </div>

                                <div class="col-8">
                                    <label class="form-label text-bold text-dark">Amount</label>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="number" class="form-control w-100 rounded" name="deductions[0][amount]" placeholder="Amount" required />
                                    </div>
                                </div>
                                <div class="col-4">
                                    <label class="form-label text-bold text-dark" style="margin-bottom: 26px;"></label>
                                    <div class="input-group input-group-outline mb-3">
                                        <select name="deductions[0][amount_currency]" class="form-select px-2 border w-100 rounded">
                                            @foreach ($currencies as $currency)
                                                <option value="{{ $currency }}">{{ $currency }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-8">
                                    <label class="form-label text-bold text-dark">Threshold</label>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="number" name="deductions[0][threshold]" class="form-control w-100 rounded" placeholder="Threshold" required />
                                    </div>
                                </div>
                                <div class="col-4">
                                    <label class="form-label text-bold text-dark" style="margin-bottom: 26px;"></label>
                                    <div class="input-group input-group-outline mb-3">
                                        <select name="deductions[0][threshold_currency]" class="form-select px-2 border w-100 rounded">
                                            @foreach ($currencies as $currency)
                                                <option value="{{ $currency }}">{{ $currency }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label text-bold text-dark">Frequency</label>
                                    <div class="input-group input-group-outline mb-3">
                                        <select name="deductions[0][frequency]" class="form-select px-2 border w-100 rounded">
                                            @foreach ($ferquencies as $key => $ferquency)
                                                <option value="{{ $key }}">{{ $ferquency }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-6">
                                    <label class="form-label text-bold text-dark">Start Date</label>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="date" name="deductions[0][start_date]" class="form-control w-100 rounded" required />
                                    </div>
                                </div>
                                <div class="col-6">
                                    <label class="form-label text-bold text-dark">End Date</label>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="date" name="deductions[0][end_date]" class="form-control w-100 rounded" />
                                    </div>
                                </div>
                            </div>
                            @endforelse
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <a href="javascript:void(0)" onclick="duplicateForm()" class="text-decoration-underline text-info">+ Add More</a>
                            </div>

                            <div class="col-12 text-end">
                                <a href="{{ route('taxes', ['company_id' => request()->company_id]) }}" class="btn btn-outline-danger ms-3 px-4 py-2 mb-0"> Skip <span class="fa fa-step-forward text-dark"></span> </a>
                                <button class="btn btn-success green-gradient border-radius-md ms-3 px-4 py-2 mb-0" type="submit">
                                    Next
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-4 d-lg-inline d-none p-5">
                    <img src="{{ asset('assets/img/payroll-setup.png') }}" width="100%" alt="payroll-setup" />
                </div>
            </div>
        </form>
    </div>
</main>
{{--
<div class="modal fade" id="next-step" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true">
    <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="py-3 text-center">
                    <img src="{{ asset('assets/img/question.svg') }}" width="25%" alt="questions" />
                    <h5 class="text-gradient text-dark mt-4">Do you want to continue to adding more employees?</h5>
                </div>
                <div class="py-3 my-3 text-center">
                    <a href="{{ url('/dashboard') }}" class="btn btn-sm btn-outline-success text-dark my-4 border-radius-md px-2 mx-1">
                        Go to Dashboard
                    </a>
                    <a href="{{ url('/addemployee') }}" class="btn btn-sm btn-success my-4 border-radius-md green-gradient px-5">
                        Yes
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
--}} @endsection @section('scripts')
<script>
    let dedCount = {{ count($deductions) }};
    let deductionCount = dedCount > 0 ? dedCount : 1;

    function duplicateForm() {
        let wrapper = document.getElementById("append_to");

        let newField = `
        <div class="row deduction-row" id="deduction_${deductionCount}">
            <div class="col-12">
                <div class="py-1 d-flex row-bg-green border-radius-lg">
                    <div class="form-check mt-2 ps-2 text-dark">
                        <input class="form-check-input" checked value="Pre-Tax" type="radio" name="deductions[${deductionCount}][deduction_type]" />
                        <label class="custom-control-label">Pre-Tax</label>
                    </div>
                    <div class="form-check mt-2 ps-2 text-dark">
                        <input class="form-check-input" value="Post-Tax" type="radio" name="deductions[${deductionCount}][deduction_type]" />
                        <label class="custom-control-label">Post-Tax</label>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <label class="form-label text-bold text-dark">Deduction Name</label>
                <div class="input-group input-group-outline mb-3">
                    <input type="hidden" name="deductions[${deductionCount}][id]" value="0" />
                    <input type="text" placeholder="e.g., Health Insurance, Retirement Plan, Loan Repayment" class="form-control w-100 rounded" name="deductions[${deductionCount}][deducation_name]" required />
                </div>
            </div>

            <div class="col-8">
                <label class="form-label text-bold text-dark">Amount</label>
                <div class="input-group input-group-outline mb-3">
                    <input type="number" class="form-control w-100 rounded" name="deductions[${deductionCount}][amount]" placeholder="Amount" required />
                </div>
            </div>
            <div class="col-4">
                <label class="form-label text-bold text-dark" style="margin-bottom: 26px;"></label>
                <div class="input-group input-group-outline mb-3">
                    <select name="deductions[${deductionCount}][amount_currency]" class="form-select px-2 border w-100 rounded">
                        <option value="$">$</option>
                        <option value="%">%</option>
                    </select>
                </div>
            </div>

            <div class="col-8">
                <label class="form-label text-bold text-dark">Threshold</label>
                <div class="input-group input-group-outline mb-3">
                    <input type="number" name="deductions[${deductionCount}][threshold]" class="form-control w-100 rounded" placeholder="Threshold" required />
                </div>
            </div>
            <div class="col-4">
                <label class="form-label text-bold text-dark" style="margin-bottom: 26px;"></label>
                <div class="input-group input-group-outline mb-3">
                    <select name="deductions[${deductionCount}][threshold_currency]" class="form-select px-2 border w-100 rounded">
                        <option value="$">$</option>
                        <option value="%">%</option>
                    </select>
                </div>
            </div>

            <div class="col-12">
                <label class="form-label text-bold text-dark">Frequency</label>
                <div class="input-group input-group-outline mb-3">
                    <select name="deductions[${deductionCount}][frequency]" class="form-select px-2 border w-100 rounded">
                        <option value="monthly">Monthly</option>
                        <option value="per_period">Per Pay Period</option>
                    </select>
                </div>
            </div>

            <div class="col-6">
                <label class="form-label text-bold text-dark">Start Date</label>
                <div class="input-group input-group-outline mb-3">
                    <input type="date" name="deductions[${deductionCount}][start_date]" class="form-control w-100 rounded" required />
                </div>
            </div>
            <div class="col-6">
                <label class="form-label text-bold text-dark">End Date</label>
                <div class="input-group input-group-outline mb-3">
                    <input type="date" name="deductions[${deductionCount}][end_date]" class="form-control w-100 rounded" />
                </div>
            </div>
        </div>`;

        wrapper.insertAdjacentHTML("beforeend", newField);

        $(`[name="deductions[${deductionCount}][deducation_name]"]`).rules("add", {
            required: true,
            messages: {
                required: 'Please enter deduction name'
            },
        });
        $(`[name="deductions[${deductionCount}][amount]"]`).rules("add", {
            required: true,
            number: true,
            messages: {
                 required: 'Please enter amount'
            },
        });
        $(`[name="deductions[${deductionCount}][amount_currency]"]`).rules("add", {
            required: true,
            messages: {
                 required: 'Please select currency'
            },
        });
        $(`[name="deductions[${deductionCount}][threshold]"]`).rules("add", {
            required: true,
            number: true,
            messages: {
                 required: 'Please enter threshold'
            },
        });
        $(`[name="deductions[${deductionCount}][threshold_currency]"]`).rules("add", {
            required: true,
            messages: {
                 required: 'Please select currency'
            },
        });
        $(`[name="deductions[${deductionCount}][frequency]"]`).rules("add", {
            required: true,
            messages: {
                 required: 'Please select frequency'
            },
        });
        $(`[name="deductions[${deductionCount}][start_date]"]`).rules("add", {
            required: true,
            messages: {
                 required: 'Please select start date'
            },
        });
        $(`[name="deductions[${deductionCount}][end_date]"]`).rules("add", {
            required: true,
            afterDate: `[name="deductions[${deductionCount}][start_date]"]`,
            messages: {
                 required: 'Please select start date'
            },
        });

        deductionCount++;
    }

    $(document).ready(function () {
        // Check if end is after start
        jQuery.validator.addMethod("afterDate", function (value, element, params) {
            const startVal = $(params).val();
            return value > startVal;
        }, "End date must be after start date");

        $('#deductionForm').validate({
            rules: {
                'deductions[0][deducation_name]': {
                    required: true,
                    minlength: 3,
                    maxlength: 100,
                },
                'deductions[0][amount]': {
                    required: true,
                    number: true,
                },
                'deductions[0][amount_currency]': {
                    required: true,
                },
                'deductions[0][threshold]':{
                    required: true,
                    number: true,
                },
                'deductions[0][threshold_currency]': {
                    required: true,
                },
                'deductions[0][frequency]': {
                    required: true,
                },
                'deductions[0][start_date]':{
                    required: true,
                },
                'deductions[0][end_date]': {
                    required: true,
                    afterDate: '[name="deductions[0][start_date]"]'
                }
            },
            messages: {
                'deductions[0][deducation_name]': {
                    required: 'Please enter deduction name'
                },
                'deductions[0][amount]': {
                    required: 'Please enter amount'
                },
                'deductions[0][amount_currency]': {
                    required: 'Please select currency'
                },
                'deductions[0][threshold]': {
                    required: 'Please enter threshold'
                },
                'deductions[0][threshold_currency]': {
                    required: 'Please select currency'
                },
                'deductions[0][frequency]': {
                    required: 'Please select frequency'
                },
                'deductions[0][start_date]': {
                    required: 'Please select start date'
                },
                'deductions[0][end_date]': {
                    required: 'Please select end date'
                }
            }
        });
    });
</script>
@endsection
