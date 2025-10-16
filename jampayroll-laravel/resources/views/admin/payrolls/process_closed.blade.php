@extends('admin.layouts.app')
@section('page_heading', 'Payroll Management')
@section('content')
    @include('admin.payrolls.tabs')

    <div class="container-fluid py-1">

        <div class="row mt-2">
            <div class="col-12">
                <div class="card">
                    <!-- Card header -->
                    <div class="card-header pb-0 ">
                        <div class="row ">
                            <div class="col-md-5">
                                <h5 class="mb-0 text-success">Payroll Process</h5>
                            </div>
                            <div class="col-md-3 align-content-end">
                            </div>
                            <div class="col-md-4 text-end">

                            </div>
                            <div class="co-12  my-3 ">
                                <div class="card green-background p-2">
                                    <div class="row  text-dark">
                                        <div class="col-md-10 px-3">
                                            <div class="fw-bold">Regular Payroll</div>
                                            <div>
                                                Pay Period: {{ \Carbon\Carbon::parse($payroll->start_date)->format('d/m/Y') }} - 
                                                {{ \Carbon\Carbon::parse($payroll->end_date)->format('d/m/Y') }}
                                            </div>
                                        </div>
                                        <div class="col-md-2 text-center p-2">
                                            <h5 class="mb-0 mt-1">Payroll ID: {{ $payroll->id }}</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 my-2">
                                <div class="row justify-content-center align-items-stretch">
                            <div class="col-md-3 col-sm-12 mb-3">
                            <div class="card bg-lightgreen text-center border-radius-2xl p-4 h-100">
                                <h4 class="text-success text-center">Pay Period</h4>
                                <span class="d-block text-center" style="font-size: 13px;">
                                {{ \Carbon\Carbon::parse($payroll->start_date)->format('d M, Y') }} - 
                                {{ \Carbon\Carbon::parse($payroll->end_date)->format('d M, Y') }}
                                </span>
                            </div>
                            </div>
                            <div class="col-md-3 col-sm-12 mb-3">
                            <div class="card bg-lightgreen text-center border-radius-2xl p-4 h-100">
                                <h4 class="text-success text-center">Payroll Cost</h4>
                                <span class="d-block text-center" style="font-size: 13px;">
                                ${{ number_format($payrollCost, 2) }}
                                </span>
                            </div>
                            </div>
                            <div class="col-md-3 col-sm-12 mb-3">
                            <div class="card bg-lightgreen text-center border-radius-2xl p-4 h-100">
                                <h4 class="text-success text-center">Check Date</h4>
                                <span class="d-block text-center" style="font-size: 13px;">{{ \Carbon\Carbon::parse($payroll->check_date)->format('d M, Y') }}</span>
                            </div>
                            </div>
                        </div>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-flush" id="datatable-search">
                            <thead class="thead-light bg-lightgreen">
                                <tr>
                                    <th>Employee Name</th>
                                    <th>Base Salary</th>
                                    <th>Total Hours</th>
                                    <th>Overtime Hours</th>
                                    <th>Gross Income</th>
                                    <th>Deductions</th>
                                    <th>Taxes</th>
                                    <th>Net Income</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($rows as $row)
                                    <tr>
                                        <td class="text-sm font-weight-normal">{{ $row['name'] }}</td>
                                        <td class="text-sm font-weight-normal">${{ number_format($row['base_salary'], 2) }}</td>
                                        <td class="text-sm font-weight-normal">{{ $row['total_hours'] }}</td>
                                        <td class="text-sm font-weight-normal">{{ $row['overtime_hours'] }}</td>
                                        <td class="text-sm font-weight-normal">${{ number_format($row['gross_salary'], 2) }}</td>
                                        <td class="text-sm font-weight-normal">${{ number_format($row['deductions'], 2) }}</td>
                                        <td class="text-sm font-weight-normal">${{ number_format($row['taxes'], 2) }}</td>
                                        <td class="text-sm font-weight-normal">${{ number_format($row['net_salary'], 2) }}</td>
                                        <td class="text-sm font-weight-normal">
                                            <a href="{{ route('payroll-processor.payroll.employee',['payroll' => encrypt_id($row['payroll_id'])]) }}">
                                                <i class="text-info fa fa-eye"></i>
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
    <script>
        var win = navigator.platform.indexOf('Win') > -1;
        if (win && document.querySelector('#sidenav-scrollbar')) {
            var options = {
                damping: '0.5'
            }
            Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
        }
    </script>
@endsection
