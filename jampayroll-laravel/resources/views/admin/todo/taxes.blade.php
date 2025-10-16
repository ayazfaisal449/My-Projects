@extends('admin.layouts.app-auth')
@section('content')
<main class="main-content mt-0 px-5">
    <div class="min-vh-60 m-3 border-radius-xl bg-lightgreen shadow">
        <form id="taxForm" action="{{ route('taxes.store',['company_id' => request()->company_id]) }}" method="POST">
            @csrf
            @php
                $currencies = ['$', '%'];
            @endphp
            <div class="row">
                <div class="col-md-8 col-sm-12 p-6">
                    <h2 class="mb-3">
                        What taxes do you apply in your company?
                    </h2>
                    <div class="w-70 mx-3" id="append_to">
                        <div class="row">
                        @forelse ($taxes as $tax)
                            <div class="col-12">
                                <label class="form-label text-bold text-dark">Tax Name</label>
                                <div class="input-group input-group-outline mb-3 focused is-focused">
                                    <input type="hidden" name="taxes[{{ $loop->index }}][id]" value="{{ $tax->id ?? '' }}" />
                                    <input type="text" name="taxes[{{ $loop->index }}][tax_name]" value="{{ $tax->tax_name ?? '' }}" class="form-control w-100 rounded" placeholder="Tax Name" />
                                </div>
                            </div>
                            <div class="col-8">
                                <label class="form-label text-bold text-dark">Amount</label>
                                <div class="input-group input-group-outline mb-3">
                                    <!-- <span class="right-input-group-text px-3">$</span> -->
                                    <input type="number" name="taxes[{{ $loop->index }}][tax_amount]" value="{{ $tax->tax_amount ?? '' }}" class="form-control w-100 rounded" placeholder="Tax Amount" />
                                </div>
                            </div>
                            <div class="col-4">
                                <label class="form-label text-bold text-dark" style="visibility: hidden;">Amount</label>
                                <div class="input-group input-group-outline mb-3">
                                    <!-- <span class="right-input-group-text px-3">$</span> -->
                                    <select name="taxes[{{ $loop->index }}][amount_currency]" class="form-select px-2 border w-100 rounded">
                                        @foreach ($currencies as $currency)
                                            <option value="{{ $currency }}" @selected($currency == $tax->amount_currency) >{{ $currency }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-8">
                                <label class="form-label text-bold text-dark">Threshold</label>
                                <div class="input-group input-group-outline mb-3">
                                    <!-- <span class="right-input-group-text px-3">$</span> -->
                                    <input type="number" name="taxes[{{ $loop->index }}][tax_threshold]" value="{{ $tax->tax_threshold ?? '' }}" class="form-control w-100 rounded" placeholder="Threshold" />
                                </div>
                            </div>
                            <div class="col-4">
                                <label class="form-label text-bold text-dark" style="visibility: hidden;">Amount</label>
                                <div class="input-group input-group-outline mb-3">
                                    <!-- <span class="right-input-group-text px-3">$</span> -->
                                    <select name="taxes[{{ $loop->index }}][threshold_currency]" class="form-select px-2 border w-100 rounded" id="">
                                        @foreach ($currencies as $currency)
                                            <option value="{{ $currency }}" @selected($currency == $tax->threshold_currency)>{{ $currency }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <label class="form-label text-bold text-dark">Tax Name</label>
                                <div class="input-group input-group-outline mb-3 focused is-focused">
                                     <input type="hidden" name="taxes[0][id]" value="0" />
                                    <input type="text" name="taxes[0][tax_name]" class="form-control w-100 rounded" placeholder="Tax Name" />
                                </div>
                            </div>
                            <div class="col-8">
                                <label class="form-label text-bold text-dark">Amount</label>
                                <div class="input-group input-group-outline mb-3">
                                    <!-- <span class="right-input-group-text px-3">$</span> -->
                                    <input type="number" name="taxes[0][tax_amount]" class="form-control w-100 rounded" placeholder="Tax Amount" />
                                </div>
                            </div>
                            <div class="col-4">
                                <label class="form-label text-bold text-dark" style="visibility: hidden;">Amount</label>
                                <div class="input-group input-group-outline mb-3">
                                    <!-- <span class="right-input-group-text px-3">$</span> -->
                                    <select name="taxes[0][amount_currency]" class="form-select px-2 border w-100 rounded">
                                        @foreach ($currencies as $currency)
                                            <option value="{{ $currency }}">{{ $currency }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-8">
                                <label class="form-label text-bold text-dark">Threshold</label>
                                <div class="input-group input-group-outline mb-3">
                                    <!-- <span class="right-input-group-text px-3">$</span> -->
                                    <input type="number" name="taxes[0][tax_threshold]" class="form-control w-100 rounded" placeholder="Threshold" />
                                </div>
                            </div>
                            <div class="col-4">
                                <label class="form-label text-bold text-dark" style="visibility: hidden;">Amount</label>
                                <div class="input-group input-group-outline mb-3">
                                    <!-- <span class="right-input-group-text px-3">$</span> -->
                                    <select name="taxes[0][threshold_currency]" class="form-select px-2 border w-100 rounded" id="">
                                        @foreach ($currencies as $currency)
                                            <option value="{{ $currency }}">{{ $currency }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        @endforelse
                        </div>
                    </div>
                    <div class="w-70 mx-3">
                        <div class=" row">
                            <div class="col-12">
                                <a href="Javascript:void(0)" onclick="TaxesForm()" class="text-decoration-underline text-info">
                                    + Add More
                                </a>
                            </div>
                            <div class="col-12 text-end">
                                <a href="{{ route('todo.step3',['company_id' => request()->company_id]) }}" class="btn btn-outline-danger ms-3 px-4 py-2 mb-0 skip_btn"> Skip <span class="fa fa-step-forward text-dark"></span> </a>
                                <button class="btn btn-success green-gradient border-radius-md ms-3 px-4 py-2 mb-0" type="submit">
                                    Next
                                </button>
                                {{--
                                <a href="{{url('/todo/step-3')}}">
                                    <button class="btn btn-success green-gradient border-radius-md ms-3 px-4 py-2 mb-0" type="submit">Next</button>
                                </a>
                                --}}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-4 d-lg-inline d-none p-5">
                    <img src="{{asset('assets/img/payroll-setup.png')}}" width="100%" alt="payroll-setup" />
                    <!-- <div class="align-content-end mt-5 text-end px-4">
                        <button data-bs-toggle="modal" data-bs-target="#next-step" class="btn btn-success green-gradient border-radius-md ms-3 px-4 py-2 mb-0" type="submit">Let's go</button>
                    </div> -->
                </div>
            </div>
        </form>
    </div>
</main>
{{-- <div class="modal fade" id="next-step" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true">
    <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="py-3 text-center">
                    <img src="{{asset('assets/img/question.svg')}}" width="25%" alt="questions" />
                    <h5 class="text-gradient text-dark mt-4">Do you want to continue to adding more employees?</h5>
                </div>
                <div class="py-3 my-3 text-center">
                    <a href="{{url('/dashboard')}}" class="btn btn-sm btn-outline-success text-dark my-4 border-radius-md px-2 mx-1">
                        Go to Dashboard
                    </a>
                    <a href="{{url('/addemployee')}}" class="btn btn-sm btn-success my-4 border-radius-md green-gradient px-5">
                        Yes
                    </a>
                </div>
            </div>
        </div>
    </div>
</div> --}}
@endsection 
@section('scripts')
<script>
    let totalTaxCount = {{$taxes->count()}};
    let taxCount = totalTaxCount > 0 ? totalTaxCount : 1;

    function TaxesForm() {
        let wrapper = document.getElementById("append_to");

        let newField = `
        <div class="row tax-row pr-0" id="tax_${taxCount}">
            <div class="col-12">
                <label class="form-label text-bold text-dark">Tax Name</label>
                <div class="input-group input-group-outline mb-3">
                    <input type="hidden" name="taxes[${taxCount}][id]" value="0" />
                    <input type="text" class="form-control w-100 rounded" name="taxes[${taxCount}][tax_name]" placeholder="Health Insurance" required>
                </div>
            </div>

            <div class="col-8">
                <label class="form-label text-bold text-dark">Amount</label>
                <div class="input-group input-group-outline mb-3">
                    <input type="number" class="form-control w-100 rounded" name="taxes[${taxCount}][tax_amount]" placeholder="Amount" required>
                </div>
            </div>
            <div class="col-4">
                <label class="form-label text-bold text-dark" style="visibility: hidden;">Amount </label>
                <div class="input-group input-group-outline mb-3">
                    <select name="taxes[${taxCount}][amount_currency]" class="form-select px-2 border w-100 rounded">
                        <option value="$">$</option>
                        <option value="%">%</option>
                    </select>
                </div>
            </div>

            <div class="col-8">
                <label class="form-label text-bold text-dark">Threshold</label>
                <div class="input-group input-group-outline mb-3">
                    <input type="number" name="taxes[${taxCount}][tax_threshold]" class="form-control w-100 rounded" placeholder="Threshold" required>
                </div>
            </div>
            <div class="col-4">
                <label class="form-label text-bold text-dark" style="visibility: hidden;">Threshold</label>
                <div class="input-group input-group-outline mb-3">
                    <select name="taxes[${taxCount}][threshold_currency]" class="form-select px-2 border w-100 rounded">
                        <option value="$">$</option>
                        <option value="%">%</option>
                    </select>
                </div>
            </div>
        </div>`;


        // Append new deduction form
        wrapper.insertAdjacentHTML("beforeend", newField);

        $(`[name="taxes[${taxCount}][tax_name]"]`).rules("add", {
            required: true,
            messages: {
                required: 'Please enter tax name'
            },
        });
        $(`[name="taxes[${taxCount}][tax_amount]"]`).rules("add", {
            required: true,
            number: true,
            messages: {
                required: 'Please enter tax amount',
            },
        });
        $(`[name="taxes[${taxCount}][amount_currency]"]`).rules("add", {
            required: true,
            messages: {
                required: 'Please select currency'
            },
        });
        $(`[name="taxes[${taxCount}][tax_threshold]"]`).rules("add", {
            required: true,
            number: true,
            messages: {
                required: 'Please enter threshold',
            },
        });
        $(`[name="taxes[${taxCount}][threshold_currency]"]`).rules("add", {
            required: true,
            messages: {
                required: 'Please select currency'
            },
        });

        taxCount++; // Increment counter
    }

    $(document).ready(function () {
        $('#taxForm').validate({
            rules: {
                'taxes[0][tax_name]': {
                    required: true,
                    // minlength: 3,
                    maxlength: 100
                },
                'taxes[0][tax_amount]': {
                    required: true,
                    number: true
                },
                'taxes[0][amount_currency]': {
                    required: true,
                },
                'taxes[0][tax_threshold]': {
                    required: true,
                    number: true
                },
                'taxes[0][threshold_currency]': {
                    required: true,
                }
            },
            messages: {
                'taxes[0][tax_name]': {
                    required: 'Please enter tax name'
                },
                'taxes[0][tax_amount]': {
                    required: 'Please enter tax amount',
                },
                'taxes[0][amount_currency]': {
                    required: 'Please select currency'
                },
                'taxes[0][tax_threshold]': {
                    required: 'Please enter threshold'
                },
                'taxes[0][threshold_currency]': {
                    required: 'Please select currency'
                }
            }
        });
    });
</script>
@endsection
