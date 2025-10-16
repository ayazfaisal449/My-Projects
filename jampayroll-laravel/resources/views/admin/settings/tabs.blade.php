<div class="card position-sticky top-1">
    <ul class="nav flex-column bg-white border-radius-lg p-3">
        <li class="nav-item pt-2">
            <a class="nav-link text-dark d-flex {{ request()->route()->named('details') ? 'bg-lightgreen' : '' }}" data-scroll="" href="{{route('details')}}">
                <i class="material-icons text-lg me-2">domain</i>
                <span class="text-sm px-3">Company Details</span>
            </a>
        </li>
        <li class="nav-item pt-2">
            <a class="nav-link text-dark d-flex rounded {{ request()->route()->named('setting.location') ? 'bg-lightgreen' : '' }}" href="{{ route('setting.location') }}">
                <span class="material-symbols-outlined me-2 small-icon">distance</span>
                <span class="text-sm px-3">Locations</span>
            </a>
        </li>

        <li class="nav-item pt-2">
            <a class="nav-link text-dark d-flex rounded {{ request()->route()->named('setting.job.index') ? 'bg-lightgreen' : '' }}" href="{{ route('setting.job.index') }}">
                <span class="material-symbols-outlined me-2 small-icon">work</span>
                <span class="text-sm px-3">Jobs</span>
            </a>
        </li>

        <li class="nav-item pt-2">
            <a class="nav-link text-dark d-flex rounded {{ request()->route()->named('setting.department') ? 'bg-lightgreen' : '' }}" data-scroll="" href="{{route('setting.department')}}">
                <span class="material-symbols-outlined me-2 small-icon">
                    trip
                </span>
                <span class="text-sm px-3">Departments</span>
            </a>
        </li>
        
        <li class="nav-item pt-2">
            <a class="nav-link text-dark d-flex rounded {{ request()->route()->named('setting.payroll.configuration') ? 'bg-lightgreen' : '' }}" href="{{ route('setting.payroll.configuration') }}">
                <span class="material-symbols-outlined me small-icon">
                    pace
                </span>
                <span class="text-sm px-3">Payroll Configuration</span>
            </a>
        </li>

        <li class="nav-item pt-2">
            <a class="nav-link text-dark d-flex {{ request()->route()->named('settings.salary.step') ? 'bg-lightgreen' : '' }}" data-scroll="" href="{{route('settings.salary.step')}}">
                <i class="material-icons text-lg me-2">badge</i>
                <span class="text-sm px-3">Salary Setup</span>
            </a>
        </li>
        <li class="nav-item pt-2">
            <a class="nav-link text-dark d-flex {{ request()->route()->named('settings.payschedule.index') || request()->route()->named('settings.payschedule') ? 'bg-lightgreen' : '' }}" data-scroll="" href="{{route('settings.payschedule.index')}}">
                <i class="material-icons text-lg me-2">campaign</i>
                <span class="text-sm px-3">Pay Schedule</span>
            </a>
        </li>
        <li class="nav-item pt-2">
            <a class="nav-link text-dark d-flex {{ request()->route()->named('settings.leave_type') ? 'bg-lightgreen' : '' }}" data-scroll="" href="{{route('settings.leave_type')}}">
                <i class="material-icons text-lg me-2">event</i>
                <span class="text-sm px-3">Leave Types</span>
            </a>
        </li>

        <li class="nav-item pt-2">
            <a class="nav-link text-dark d-flex {{ request()->route()->named('settings.accrual_policies') ? 'bg-lightgreen' : '' }}" data-scroll="" href="{{route('settings.accrual_policies')}}">
                <i class="material-icons text-lg me-2">trending_up</i>
                <span class="text-sm px-3">Accrual Policies</span>
            </a>
        </li>
        {{-- <li class="nav-item  pt-2">
            <a class="nav-link text-dark d-flex {{request()->segment(2) == 'accural' ? 'bg-lightgreen ' : ''}}"
                data-scroll="" href="{{route('settings.view','accural')}}">
                <i class="material-icons text-lg me-2">settings_applications</i>
                <span class="text-sm px-3">Accrual Policies</span>
            </a>
        </li> --}}
        <li class="nav-item pt-2">
            <a class="nav-link text-dark d-flex {{request()->segment(2) == 'user-roles' ? 'bg-lightgreen ' : ''}}" data-scroll="" href="{{ route('settings.users.roles') }}">
                <i class="material-icons text-lg me-2">group</i>

                <span class="text-sm px-3">Users and Roles</span>
            </a>
        </li>
        <li class="nav-item pt-2">
            <a class="nav-link text-dark d-flex {{ request()->route()->named('settings.account_configurtion') ? 'bg-lightgreen' : '' }}"  data-scroll="" href="{{ route('settings.account_configurtion') }}">
                <i class="material-icons">manage_accounts</i>

                <span class="text-sm px-3">Account configuration</span>
            </a>
        </li>
    </ul>
</div>
