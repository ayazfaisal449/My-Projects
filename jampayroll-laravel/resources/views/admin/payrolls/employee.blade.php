@extends('admin.layouts.app')
@section('content')
    <style>
        .bread-crumb-expection {
            display: none !important;
        }
    </style>
    <div class="container-fluid py-1">

        <div class="row mt-2">
            <div class="col-12">
                <div class="card  mx-auto">
                    <!-- Card header -->
                    <div class="card-header pb-0 w-97 mx-auto my-3 ">
                        <div class="row w-97 mx-auto">
                            <div class="col-md-5">
                                <h5 class="text-success">{{ $employee->first_name ?? '' }} {{ $employee->last_name ?? '' }} EMP-{{ $employee->id ?? '' }}</h5>
                            </div>
                            <div class="col-md-3 align-content-end">
                                {{-- <div class="input-group input-group-outline mb-3">
                                    <span class="right-input-group-text px-3"><i class="fas fa fa-search"></i></span>
                                    <input placeholder="Search" id="mysearch" type="text" name="city" class="form-control right-group">
                                </div> --}}
                            </div>
                            <div class="col-md-4 text-end">

                            </div>
                            <div class="col-12 my-2 ">
                                <div class="card border-radius-lg   border-grey  p-3">
                                    <div class="row w-97 mx-auto">
                                        <div class="col-md-6 col-sm-12 ">
                                            <div class="table-responsive">

                                            
                                            <table class="table align-items-center mb-0 table-borderless">
                                                <tr>
                                                    <td> <p class="text-muted my-2"> Employee type </p></td>
                                                    <td class="text-dark fw-bold my-2">Employee</td>
                                                </tr>
                                                <tr>
                                                    <td ><p class="text-muted my-2">Job Title </p></td>
                                                    <td class="text-dark fw-bold my-2">{{ $employee->companyDetails->job_title }}</td>
                                                </tr>
                                                <tr>
                                                    <td > <p class="text-muted my-2"> Pay Date </p></td>
                                                    <td class="text-dark fw-bold my-2">{{ \Carbon\Carbon::parse($payrollItem->payroll->check_date)->format('d/m/Y') }}</td>
                                                </tr>
                                            </table>
                                        </div>
                                        </div>
                                        <div class="col-md-6 col-sm-12">
                                            <table class="w-100">
                                                <tr>
                                                    <td > <p class="text-muted my-2">Department </p></td>
                                                    <td class="text-dark fw-bold my-2">{{ $employee->companyDetails->department->department_name ?? '' }}</td>
                                                </tr>
                                                <tr>
                                                    <td > <p class="text-muted my-2">Payroll Period </p></td>
                                                    <td class="text-dark fw-bold my-2">
                                                        {{ \Carbon\Carbon::parse($payrollItem->payroll->start_date)->format('d/m/Y') }} - 
                                                        {{ \Carbon\Carbon::parse($payrollItem->payroll->end_date)->format('d/m/Y') }}
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 my-2">
                                <div class="card border-radius-lg   border-grey ">
                                    <div class="row card-body">
                                        <div class="col-12">
                                            <h6>Compensation Details</h6>
                                        </div>
                                        @php
                                            $compensations = $payrollItem->employee->compensations;
                                            
                                            // $regular = $compensations->whereHas('payTypes',function($query){
                                            //     $query->where('pay_type','Regular');
                                            // })->first();
                                        @endphp
                                        <div class="col-md-12 col-sm-12 table-responsive">
                                            <table class="table align-items-center mb-0 table-borderless">
                                                @foreach ($compensations as $compensation)
                                                    <tr class="my-1">
                                                        <td class="text-muted" colspan="2">
                                                            @if ($compensation->payTypes->pay_type == 'Regular')
                                                                Regular (Basic Salary)
                                                            @else 
                                                                {{ ucfirst($compensation->payTypes->pay_type) }}
                                                            @endif
                                                        </td>
                                                        <td class="text-dark"><p class="my-2">$ {{ number_format($compensation->amount) }}</p></td>
                                                    </tr>
                                                @endforeach
                                                <tr class="my-1">
                                                    <td class="text-muted" colspan="2">Total Hours</td>
                                                    <td class="text-dark">
                                                        <p class="my-2">
                                                            {{ $payrollItem->total_hours ?? '' }}
                                                        </p>
                                                    </td>
                                                </tr>
                                                <tr class="my-1">
                                                    <td class="text-muted" colspan="2">Overtime Hours</td>
                                                    <td class="my-2">                                         <p class="my-">
                                                            {{ $payrollItem->overtime_hours ?? '' }}
                                                        </p>
                                                    </td>
                                                </tr>
                                                <tr class="border-success green-background my-1">
                                                    <td colspan="2"> <h5 class="text-success" >Gross Income</h5></td>
                                                    <td><h5 class="text-success">$ {{ $payrollItem->gross_salary ?? '' }} </h5></td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 my-2">
                                <div class="card border-radius-lg   border-grey ">
                                    <div class="row card-body">
                                        <div class="col-6">
                                            <h6>Deductions <small class="text-muted mx-3"> <i class="fa fa-info-circle"></i> Deduction can be added from the settings</small></h6>
                                        </div>
                                        <div class="col-6 text-end"></div>
                                        <div class="card-body border rounded">
                                            <div class="row px-4">
                                                <div class="col-4 text-bold px-2">Deduction Name</div>
                                                <div class="col-4 text-bold">Amount</div>
                                                <div class="col-4 text-bold">Applied</div>
                                            </div>
                                            <div class="p-4">
                                                <div class="">
                                                    @forelse ($deductionsApplied as $deduction)
                                                    <div class="row py-2">
                                                        <div class="col-4 text-normal">{{ ucwords($deduction->adjustable->deducation_name ?? '')  }}</div>
                                                        <div class="col-4 text-bold text-success">{{ $deduction->adjustable->amount_currency }} {{ number_format($deduction->adjustable->amount,2) }}</div>
                                                        <div class="col-4 text-bold text-success">$ {{ number_format($deduction->amount,2) ?? '' }}</div>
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
                            <div class="col-12 my-2">
                                <div class="card border-radius-lg   border-grey ">
                                    <div class="row card-body">
                                        <div class="col-6">
                                            <h6>Taxes <small class="text-muted mx-3"> <i class="fa fa-info-circle"></i> Deduction can be added from the settings</small></h6>

                                        </div>
                                        <div class="col-6 text-end"></div>
                                        <div class="card-body border rounded">
                                            <div class="row px-4">
                                                <div class="col-4 text-bold px-2">Tax Name</div>
                                                <div class="col-4 text-bold">Amount</div>
                                                <div class="col-4 text-bold">Applied</div>
                                            </div>
                                            <div class="card p-4">
                                                <div class="">
                                                    @forelse ($taxesApplied as $tax)
                                                        <div class="row py-2">
                                                            <div class="col-4 text-normal">{{ ucwords($tax->adjustable->tax_name ?? '')  }}</div>
                                                            <div class="col-4 text-bold text-success">{{ $tax->adjustable->amount_currency }} {{ number_format($tax->adjustable->tax_amount,2) }}</div>
                                                            <div class="col-4 text-bold text-success">$ {{ number_format($tax->amount,2) ?? '' }}</div>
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
                            <div class="col-12  px-3 mt-2">
                                <div class="border border-success"></div>
                            </div>
                            <div class="col-12 my-2">
                                <div class="card border-0 border-radius-lg   shadow-none ">
                                    <div class="row card-body px-2">
                                        
                                        <div class="col-md-12 col-sm-12 table-responsive">
                                            <table class="table align-items-center mb-0 table-borderless">
                                                <tr class="border-success green-background my-1">
                                                    <td colspan="2"> <h5 class="text-success pe-7" >Net Income</h5></td>
                                                    <td><h5 class="text-success px-1">$ {{ $payrollItem->net_salary }} </h5></td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- <div class="col-12 text-end mt-3">
                                <a href="{{route('payroll-processor.close-process')}}" class="btn btn-sm btn-success  border-radius-md green-gradient px-4">
                                    Save
                                </a>
                            </div> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- <div class="modal fade" id="add-tax" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true">
        <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
            <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title font-weight-normal" id="exampleModalLabel">Add Tax</h6>
                <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
                </div>
            <div class="modal-body">
                <div class="py-1 ">
                <label class="form-label text-bold mb-0">Tax Type</label>
                <div class="input-group input-group-outline my-1">
                    <select class="form-select form-select-sm" aria-label="Tax Type">
                        <option selected>Select Tax Type</option>
                        <option value="1">Income Tax</option>
                        <option value="2">Education Tax</option>
                    </select>
                </div>  
                </div>
                <div class="py-1 my-3 text-end">
                <a href="" class="btn btn-sm btn-success  border-radius-md green-gradient px-5">
                    Add
                    </a>
                </div>
            </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="add-deduction" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true">
        <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
            <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title font-weight-normal" id="exampleModalLabel">Add Deduction</h6>
                <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
                </div>
            <div class="modal-body">
                <div class="py-1 ">
                <label class="form-label text-bold mb-0">Deduction Type</label>
                <div class="input-group input-group-outline my-1">
                    <select class="form-select form-select-sm" aria-label="Tax Type">
                        <option selected>Select Deduction Type</option>
                        <option value="1">Income Tax</option>
                        <option value="2">Education Tax</option>
                    </select>
                </div>  
                </div>
                <div class="py-1 my-3 text-end">
                <a href="" class="btn btn-sm btn-success  border-radius-md green-gradient px-5">
                    Add
                    </a>
                </div>
            </div>
            </div>
        </div>
    </div> --}}
@endsection
@section('scripts')
    <script src="{{asset('assets/js/plugins/choices.min.js')}}"></script>
    <script>
        const dataTableSearch = new simpleDatatables.DataTable("#datatable-search", {
            searchable: false,
            fixedHeight: true,
            perPageSelect: false

        });
        $('#mysearch').on('keyup', function() {
            dataTableSearch.search(this.value).draw();
        });
    </script>
    <script>
        var win = navigator.platform.indexOf('Win') > -1;
        if (win && document.querySelector('#sidenav-scrollbar')) {
            var options = {
                damping: '0.5'
            }
            Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
        }
    </script>
    <script>
        if (document.getElementById('notification-time')) {
          var element = document.getElementById('notification-time');
          const example = new Choices(element, {
            searchEnabled: false
          });
        };
      </script>
@endsection
