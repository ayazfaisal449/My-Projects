@extends('employee.layouts.app')
@section('page_heading','Pay Slips')
@section('current_page_heading','List')
@section('content')
<div class="container-fluid ">

    <div class="row mt-n4">
        <div class="col-md-9"></div>
        <div class="col-md-3 col-sm-6 px-3 ">
            <div class="input-group input-group-outline mb-2">
                <span class="right-input-group-text px-3 bg-transparent"><i class="fas fa fa-search"></i></span>
                <input placeholder="Search" id="mysearch" type="text" name="city" class="form-control right-group">
            </div>
        </div>
        <div class="col-12 mt-1">
            <div class="card">
                <div class="table-responsive">
                    <table class="table table-flush" id="datatable-search">
                        <thead class="thead-light bg-lightgreen">
                            <tr>
                                <th class="text-bolder">Pay Period</th>
                                <th class="text-bolder">Duration</th>
                                <th class="text-bolder">Basic Salary</th>
                                <th class="text-bolder">Total Hours</th>
                                <th class="text-bolder">Overtime Hours</th>
                                <th class="text-bolder">Gross Salary</th>
                                <th class="text-bolder">Deductions</th>
                                <th class="text-bolder">Taxes</th>
                                <th class="text-bolder">Net Salary</th>
                                <th class="text-bolder">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($payrollItemps as $item)
                            @php
                                $payCheckDate = \Carbon\Carbon::parse($item->payroll->check_date)->format('M Y');
                                $startDate = \Carbon\Carbon::parse($item->payroll->start_date)->format('d M');
                                $endDate = \Carbon\Carbon::parse($item->payroll->end_date)->format('d M');
                            @endphp
                            <tr>
                                <td class="text-sm font-weight-normal text-center">{{ $payCheckDate ?? '' }}</td>
                                <td class="text-sm font-weight-normal text-center">{{ $startDate ?? '' }} - {{ $endDate ?? '' }}</td>
                                <td class="text-sm font-weight-normal text-center">${{ number_format($item->base_salary,2) ?? '' }}</td>
                                <td class="text-sm font-weight-normal text-center">{{ $item->total_hours ?? '' }}</td>
                                <td class="text-sm font-weight-normal text-center">{{ $item->overtime_hours ?? '' }}</td>
                                <td class="text-sm font-weight-normal text-center">${{ number_format($item->gross_salary,2) ?? '' }}</td>
                                <td class="text-sm font-weight-normal text-center">{{ number_format($item->deductions,2) ?? '' }}</td>
                                <td class="text-sm font-weight-normal text-center">{{ number_format($item->tax,2) ?? '' }}</td>
                                <td class="text-sm font-weight-normal text-center">${{ number_format($item->net_salary,2) ?? '' }}</td>
                                <td class="text-sm font-weight-normal text-center">
                                    <a href="{{ route('employee.payslips.view',['id'=>encrypt_id($item->id),'type'=>'show']) }}">
                                        <i class="text-info fa fa-eye"></i>
                                    </a> &nbsp;
                                    <a href="{{ route('employee.payslips.view',['id'=>encrypt_id($item->id),'type'=>'pdf']) }}">
                                        <i class="text-info fa fa-download"></i>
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
@endsection
@section('scripts')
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
@endsection
@push('custom-css')
<style>
    .bread-crumb-expection {
        display: none !important;
    }
    .table-responsive .text-bolder{
        font-weight: 1000 !important;
    }
</style>
@endpush