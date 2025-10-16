<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 col-sm-12">
            <a href="{{ route('payroll-processor.schedule-list.index') }}" class="card {{request()->is('payroll-management/payroll-processor*') ? 'bg-success' : ''}}  text-center ">
                <div class="">
                    <img src="{{ asset('assets/img/MSR.png') }}" class="my-1" style="width: 46%;" />
                </div>
                <h6 class="mb-1  {{request()->is('payroll-management/payroll-processor*') ? 'text-white' : 'text-success'}}">
                    Payroll Processor
                </h6>
            </a>
        </div>
        <div class="col-md-3 col-sm-12">
            <a href="{{ route('deductions.lists') }}" class="card {{ request()->is('payroll-management/deductions*') ? 'bg-success' : ''}}  text-center ">
                <div class="">
                    <img src="{{ asset('assets/img/MSR.png') }}" class="my-1" style="width: 46%;" />
                </div>
                <h6 class="mb-1 {{ request()->is('payroll-management/deductions*') ? 'text-white' : 'text-success'}}">
                    Deductions
                </h6>
            </a>
        </div>
        <div class="col-md-3 col-sm-12">
            <a href="{{ route('taxes.lists') }}" class="card {{request()->is('payroll-management/taxes*') ? 'bg-success' : ''}}  text-center">
                <div class="">
                    <img src="{{ asset('assets/img/MSR.png') }}" class="my-1" style="width: 46%;" />
                </div>
                <h6 class="mb-1 {{request()->is('payroll-management/taxes*') ? 'text-white' : 'text-success'}}">
                    Taxes
                </h6>
            </a>
        </div>
        <div class="col-md-3 col-sm-12">
            <a href="{{ route('reports.lists') }}" class="card {{ in_array(request()->segment(2),['reports','payroll_summary','payroll_cost','salary_statment']) ? 'bg-success' : ''}}  text-center ">
                <div class="">
                    <img src="{{ asset('assets/img/MSR.png') }}" class="my-1" style="width: 46%;" />
                </div>
                <h6 class=" mb-1 {{in_array(request()->segment(2),['reports','payroll_summary','payroll_cost','salary_statment']) ? 'text-white' : 'text-success'}}">
                    Reports
                </h6>
            </a>
        </div>
    </div>
</div>
<style>
    .dataTable-top {
        padding: 0 !important;
    }
</style>
