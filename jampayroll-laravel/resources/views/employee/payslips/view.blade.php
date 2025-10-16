@extends('employee.layouts.app') 
@section('page_heading','Pay Slips') 
@section('current_page_heading') 
List <span class="text-xxs"><i class="fa-solid fa-circle fa-xs"></i> John Smith</span>
@endsection 
@section('content')
<div class="container-fluid py-2">
    <div class="row mt-1">
        <div class="col-12">
            <div class="card">
                <div class="row px-5">
                    <div class="col-9 my-2">
                        <img src="{{ asset('assets/img/small-logos/logo.png') }}" style="height: 90%; width: 14%;" class="my-2" alt="main_logo" />
                    </div>
                    <div class="col-3 my-2">
                        <h6 class="my-2">TRN:{{ $employee->trn ?? '' }}</h6>
                    </div>
                    <div class="col-8">
                        <div>
                            {{ $employee->address->street_address ?? '' }}, {{ $employee->address->city }}
                        </div>
                    </div>
                    <div class="col-4">
                        <h6>
                            Pay Stub Details:
                        </h6>
                        <div class="px-3">
                            <div class="table-responsive table-borderless">
                                <table class="table">
                                    <tr>
                                        <td class="text-bold">PAY DATE:</td>
                                        <td class="text-bold">{{ \Carbon\Carbon::parse($payroll->check_date)->format('d-m-Y') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-bold">NET PAY:</td>
                                        <td class="text-bold text-success">$ {{ number_format($payItem->net_salary,2) ?? '' }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <h5 class="text-dark px-5">
                    Employee Details
                </h5>
                <div class="row my-2 px-5">
                    <div class="card border shadow-none">
                        <div class="card-body">
                            <div class="card shadow-none bg-lightgreen">
                                <div class="card-body">
                                    <div class="card p-4">
                                        <div class="">
                                            <div class="row py-2">
                                                <div class="col-8 text-bold">Name:</div>
                                                <div class="col-4 text-normal">{{ $employee->first_name ?? '' }} {{ $employee->last_name ?? '' }}</div>
                                            </div>
                                            <div class="row py-2">
                                                <div class="col-8 text-bold">Email:</div>
                                                <div class="col-4 text-normal">{{ $employee->email ?? '' }}</div>
                                            </div>
                                            <div class="row py-2">
                                                <div class="col-8 text-bold">Contact:</div>
                                                <div class="col-4 text-normal">{{ $employee->mobile ?? '' }}</div>
                                            </div>
                                            <div class="row py-2">
                                                <div class="col-8 text-bold">Address:</div>
                                                <div class="col-4 text-normal">
                                                    {{ $employee->address->street_address ?? '' }},<br />
                                                    {{ $employee->address->city }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <h5 class="text-dark px-5 mt-4">
                    Salary Details
                </h5>
                <div class="row my-2 px-5">
                    <div class="card border shadow-none">
                        <div class="card-body">
                            <div class="card shadow-none bg-lightgreen">
                                <div class="card-body">
                                    <div class="row px-4">
                                        <div class="col-4 text-bold px-2">Pay</div>
                                        <div class="col-4 text-bold">Current Salary</div>
                                        <div class="col-4 text-bold">Year To Date</div>
                                    </div>
                                    <div class="card p-4">
                                        <div class="">
                                            <div class="row py-2">
                                                <div class="col-4 text-normal">Salary (Regular)</div>
                                                <div class="col-4 text-bold text-success">$ {{ $payItem->base_salary ?? '' }}</div>
                                                <div class="col-4 text-bold text-success">$ 4,371.67</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <h5 class="text-dark px-5 mt-4">
                    Tax Details
                </h5>
                <div class="row my-2 px-5">
                    <div class="card border shadow-none">
                        <div class="card-body">
                            <div class="card shadow-none bg-lightgreen">
                                <div class="card-body">
                                    <div class="row px-4">
                                        <div class="col-3 text-bold px-2">Tax Name</div>
                                        <div class="col-3 text-bold">Amount</div>
                                        <div class="col-3 text-bold">Applied</div>
                                        <div class="col-3 text-bold">Year To Date</div>
                                    </div>
                                    <div class="card p-4">
                                        <div class="">
                                            @forelse ($taxesApplied as $tax)
                                                <div class="row py-2">
                                                    <div class="col-3 text-normal">{{ ucwords($tax->adjustable->tax_name ?? '')  }}</div>
                                                    <div class="col-3 text-bold text-success">{{ $tax->adjustable->amount_currency }} {{ number_format($tax->adjustable->tax_amount,2) }}</div>
                                                    <div class="col-3 text-bold text-success">$ {{ number_format($tax->amount,2) ?? '' }}</div>
                                                    <div class="col-3 text-bold text-success">$ {{ $tax->amount ?? '' }}</div>
                                                </div>
                                            @empty
                                                <div class="row py-2">
                                                    <div class="col-12 text-muted">No taxes applied.</div>
                                                </div>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <h5 class="text-dark px-5 mt-4">
                    Deduction Details
                </h5>
                <div class="row my-2 px-5">
                    <div class="card border shadow-none">
                        <div class="card-body">
                            <div class="card shadow-none bg-lightgreen">
                                <div class="card-body">
                                    <div class="row px-4">
                                        <div class="col-3 text-bold px-2">Deduction Name</div>
                                        <div class="col-3 text-bold">Amount</div>
                                        <div class="col-3 text-bold">Applied</div>
                                        <div class="col-3 text-bold">Year To Date</div>
                                    </div>
                                    <div class="card p-4">
                                        <div class="">
                                            @forelse ($deductionsApplied as $deduction)
                                            <div class="row py-2">
                                                <div class="col-3 text-normal">{{ ucwords($deduction->adjustable->deducation_name ?? '')  }}</div>
                                                <div class="col-3 text-bold text-success">{{ $deduction->adjustable->amount_currency }} {{ number_format($deduction->adjustable->amount,2) }}</div>
                                                <div class="col-3 text-bold text-success">$ {{ number_format($deduction->amount,2) ?? '' }}</div>
                                                <div class="col-3 text-bold text-success">$ 4,371.67</div>
                                            </div>
                                            @empty
                                                <div class="row py-2">
                                                    <div class="col-12 text-muted">No deductions applied.</div>
                                                </div>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <h5 class="text-dark px-5 mt-4">
                    Summary
                </h5>
                <div class="row my-2 px-5">
                    <div class="card border shadow-none">
                        <div class="card-body">
                            <div class="card shadow-none bg-lightgreen">
                                <div class="card-body">
                                    <div class="card shadow-none">
                                        <div class="row px-4 py-2">
                                            <div class="col-8">Total Pay</div>
                                            <div class="col-4">$ {{ number_format($payItem->gross_salary,2) ?? '' }}</div>
                                        </div>
                                        <div class="row px-4 py-2">
                                            <div class="col-8">Total Taxes</div>
                                            <div class="col-4">$ {{ number_format($payItem->tax,2) ?? '' }}</div>
                                        </div>
                                        <div class="row px-4 py-2">
                                            <div class="col-8">Total Deductions</div>
                                            <div class="col-4">$ {{ number_format($payItem->deductions,2) ?? '' }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="px-5 py-2">
                            <div class="border border-success"></div>
                        </div>
                        <div class="row px-6 mb-4 mt-2">
                            <div class="col-8 px-4">
                                Net Pay
                            </div>
                            <div class="col-4 text-success">
                                $ {{ number_format($payItem->net_salary,2) ?? '' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 
@section('scripts') 
@endsection
