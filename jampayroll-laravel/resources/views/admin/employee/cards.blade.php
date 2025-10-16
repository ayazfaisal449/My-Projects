<div class="container-fluid ">
    <div class="row">
        <div class="col-md-3 col-sm-12">
            <a href="{{ route('emp.lists') }}"
                class="card  {{ request()->is('employee-management/employee*') ? 'bg-success' : '' }} text-center ">
                <div class="">
                    <img src="{{ asset('assets/img/employees.png') }}" class="my-1" style="width: 46%">
                </div>
                <h6
                    class="mb-1 {{ request()->is('employee-management/employee*') ? 'text-white' : 'text-success' }}">
                    Employee Profiles
                </h6>
            </a>
        </div>
        <div class="col-md-3 col-sm-12">
            <a href="{{ route('emp.time-tracking.lists') }}"
                class="card {{ request()->is('employee-management/time-trackings*')  ? 'bg-success' : '' }}  text-center ">
                <div class="">
                    <img src="{{ asset('assets/img/employees.png') }}" class="my-1" style="width: 46%">
                </div>
                <h6 class="mb-1 {{ request()->is('employee-management/time-trackings*') ? 'text-white' : 'text-success' }}">
                    Time Tracking
                </h6>
            </a>
        </div>
        <div class="col-md-3 col-sm-12">
            <a href="{{ route('emp.leave-applications.lists') }}"
                class="card {{ request()->is('employee-management/leave-applications*') ? 'bg-success' : '' }} text-center ">
                <div class="">
                    <img src="{{ asset('assets/img/employees.png') }}" class="my-1" style="width: 46%">
                </div>
                <h6 class="mb-1 {{ request()->is('employee-management/leave-applications*') ? 'text-white' : 'text-success' }}">
                    Time Off Request
                </h6>
            </a>
        </div>
        <div class="col-md-3 col-sm-12">
            <a href="{{ route('emp.performance-evaluations.lists') }}"
                class="card {{ request()->is('employee-management/performance-evaluations*') ? 'bg-success' : '' }}  text-center ">
                <div class="">
                    <img src="{{ asset('assets/img/employees.png') }}" class="my-1" style="width: 46%">
                </div>
                <h6 class="mb-1 {{ request()->is('employee-management/performance-evaluations*') ? 'text-white' : 'text-success' }}">
                    Performance Evaluation
                </h6>
            </a>
        </div>
    </div>
</div>
<style>
    .dataTable-top {
        padding: 0 !important
    }
</style>
