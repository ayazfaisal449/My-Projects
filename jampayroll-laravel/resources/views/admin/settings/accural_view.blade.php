@extends('admin.layouts.app')
@section('page_heading', 'Settings')
@section('content')
<main class="main-content mt-0 px-2">
    <div class="container-fluid py-1">
        <div class="row mb-5">
            <div class="col-lg-3">
                @include('admin.settings.tabs')
            </div>
            <div class="col-lg-9 mt-lg-0 mt-4">
                <div class="card card-body px-0" id="basic-info">
                    <div class="card-header px-3 py-2">
                        <div class="row">
                            <div class="col-6">
                                <h5 class="">{{ $accrualPolicy->policy_name ?? 'N/A' }} Accrual Policy</h5>
                            </div>
                        </div>
                    </div>
                    <div class="card-body pt-0 px-0">
                        <div class="row px-3">
                            <div class="col-12">
                                <label class="custom-control-label text-bolder" for="customCheck1">Policy Name</label>
                                <p class="px-1">{{ $accrualPolicy->policy_name ?? 'N/A' }}</p>
                            </div>
                            <div class="col-12">
                                <label class="custom-control-label text-bolder" for="customCheck1">Description</label>
                                <p class="px-1 text-justify">{{ $accrualPolicy->description ?? 'N/A' }}</p>
                            </div>
                        </div>

                        <div class="row px-3">
                            <div class="col-12">
                                <label class="custom-control-label text-bolder" for="customCheck1">Year Of Experience</label>
                                <p class="px-1">{{ $accrualPolicy->year_of_experience ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Leave Types Section -->
                @if($accrualPolicy->leaveTypes->isNotEmpty())
                    <div class="card card-body px-0 my-2">
                        <div class="card-header px-3 py-2">
                            <div class="row">
                                <div class="col-6">
                                    <h5 class="mb-0">Leave Types</h5>
                                </div>
                            </div>
                        </div>
                        <div class="card-body px-0 pt-0">
                            <div class="table table-responsive py-2">
                                <table class="table align-items-center mb-0">
                                    <thead class="bg-lightgreen">
                                        <tr>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Leave Type</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">is enabled</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">auto approve</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-end">View Details</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($accrualPolicy->leaveTypes as $leaveType)
                                        <tr>
                                            <td class="px-4 py-1">{{ $leaveType->leaveType->title ?? 'N/A' }}</td>
                                            <td class="px-4 py-1">
                                                @isset($leaveType->is_enabled)
                                                    {{ $leaveType->is_enabled ? 'Yes' : 'No' }}
                                                @else
                                                    N/A
                                                @endisset
                                            </td>
                                            <td class="px-4 py-1">
                                                @isset($leaveType->auto_approve_requests)
                                                    {{ $leaveType->auto_approve_requests ? 'Yes' : 'No' }}
                                                @else
                                                    N/A
                                                @endisset
                                            </td>
                                            <td class="px-4 py-1 text-end">
                                                <a href="javascript:void(0)" class="view-details" data-leave-type-id="{{ $leaveType->id }}">Detail</a>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Detailed Leave Type Settings -->
                @if($accrualPolicy->leaveTypes->isNotEmpty())
                <div class="card card-body px-0 my-2">
                    <div class="card-header px-3 py-2">
                        <div class="row">
                            <div class="col-6">
                                <h5 class="mb-0">Leave Type Details</h5>
                            </div>
                        </div>
                    </div>
                    <div class="card-body px-0 pt-0">
                        @foreach($accrualPolicy->leaveTypes as $leaveType)
                        <div class="row px-3 mb-3 leave-type-details {{ $loop->first ? '' : 'd-none' }}" id="leave-type-details-{{ $leaveType->id }}">
                            <div class="col-12">
                                <h6>{{ $leaveType->leaveType->title ?? 'N/A' }}</h6>
                            </div>
                            <div class="col-12">
                                <label class="custom-control-label text-bolder">Auto Accrual Enabled</label>
                                @if (isset($leaveType->auto_accrual_enabled))
                                    <p class="px-1">
                                        {{ $leaveType->auto_accrual_enabled ? 'Yes' : 'No' }}
                                    </p>
                                    @if ($leaveType->auto_accrual_enabled == 1)
                                        <div class="table table-responsive">
                                            <table class="table align-items-center mb-0 border">
                                                <thead class="bg-lightgreen">
                                                    <tr>
                                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">annual accrual amount</th>
                                                        <td class="px-4 py-1">{{ $leaveType->annual_accrual_amount ?? 'N/A' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">annual accrual unit</th>
                                                        <td class="px-4 py-1">{{ ucfirst($leaveType->annual_accrual_unit ?? 'N/A') }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                            accrual start condition
                                                        </th>
                                                        <td class="px-4 py-1">
                                                            @php
                                                                $accuralCond = $leaveType->accrual_start_condition; 
                                                            @endphp
                                                            @if ($accuralCond == 'every_x_months')
                                                                Every x months
                                                            @elseif ($accuralCond == 'every_x_days')
                                                                Every x days
                                                            @elseif ($accuralCond == 'every_x_weeks')
                                                                Every x weeks
                                                            @elseif ($accuralCond == 'mid_month_twice')
                                                                1st and 15th of each month
                                                            @elseif ($accuralCond == 'after_probation')
                                                                After Probationary Period (110 days after hired)
                                                            @elseif ($accuralCond == 'end_of_month')
                                                                End of Month
                                                            @elseif ($accuralCond == 'start_of_month')
                                                                Start of Month
                                                            @elseif ($accuralCond == 'start_of_year')
                                                                Start of Year
                                                            @else    
                                                                N/A
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    @if ($accuralCond == 'every_x_months' || $accuralCond == 'every_x_days' || $accuralCond == 'every_x_weeks')
                                                    <tr>
                                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                            Value of x
                                                        </th>
                                                        <td class="px-4 py-1">{{ $leaveType->accrual_condition_val ?? 'N/A' }}</td>
                                                    </tr>
                                                    @endif
                                                </thead>
                                            </table>
                                        </div>
                                    @endif 
                                @else
                                    <p class="px-1">N/A</p>
                                @endif
                            </div>
                            <div class="col-12">
                                <label class="custom-control-label text-bolder">Carry Negative as Borrowed</label>
                                <p class="px-1">
                                    @isset($leaveType->carry_negative_as_borrowed)
                                        {{ $leaveType->carry_negative_as_borrowed ? 'Yes' : 'No' }}
                                    @else
                                        N/A
                                    @endisset
                                </p>
                            </div>
                            <div class="col-12">
                                <label class="custom-control-label text-bolder">Rollover Details</label>
                                @if (isset($leaveType->is_rollover_allowed))
                                    <p class="px-1">
                                        {{ $leaveType->is_rollover_allowed ? 'Yes' : 'No' }}
                                    </p>
                                    @if ($leaveType->is_rollover_allowed == 1)
                                        <div class="table table-responsive">
                                        <table class="table align-items-center mb-0 border">
                                            <thead class="bg-lightgreen">
                                                <tr>
                                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">rollover amount</th>
                                                    <td class="px-4 py-1">{{ $leaveType->rollover_amount ?? 'N/A' }}</td>
                                                </tr>
                                                <tr>
                                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">rollover unit</th>
                                                    <td class="px-4 py-1">{{ ucfirst($leaveType->rollover_unit ?? 'N/A') }}</td>
                                                </tr>
                                                <tr>
                                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                        rollover expiry enabled
                                                    </th>
                                                    <td class="px-4 py-1">
                                                        @isset($leaveType->rollover_expiry_enabled)
                                                            {{ $leaveType->rollover_expiry_enabled ? 'Yes' : 'No' }}
                                                        @else   
                                                            N/A
                                                        @endisset
                                                    </td>
                                                </tr>
                                                @if (isset($leaveType->rollover_expiry_enabled) && $leaveType->rollover_expiry_enabled == 1)
                                                <tr>
                                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                        Expiry Value
                                                    </th>
                                                    <td class="px-4 py-1">
                                                        @if ($leaveType->rollover_expiry == 'when_year_end')
                                                            {{ __('When Year End') }}
                                                        @elseif ($leaveType->rollover_expiry == 'specefic_date')
                                                            {{ __('Specefic Date') }}
                                                        @else    
                                                        N/A
                                                        @endif
                                                    </td>
                                                </tr>
                                                @if($leaveType->rollover_expiry == 'specefic_date')
                                                <tr>
                                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                        Expiry Date
                                                    </th>
                                                    <td class="px-4 py-1">
                                                        {{ $leaveType->rollover_expiry_date ?? 'N/A' }}
                                                    </td>
                                                </tr>
                                                @endif
                                                @endif
                                            </thead>
                                        </table>
                                    </div>
                                    @endif 
                                @else
                                    <p class="px-1">N/A</p>
                                @endif
                            </div>
                            <div class="col-12">
                                <label class="custom-control-label text-bolder">Accrual Cap</label>
                                @isset($leaveType->has_accrual_cap)
                                    <p class="px-1">{{ $leaveType->has_accrual_cap ? 'Yes' : 'No' }}</p>
                                    @if ($leaveType->has_accrual_cap == 1)
                                        <div class="table table-responsive">
                                            <table class="table align-items-center mb-0 border">
                                                <thead class="bg-lightgreen">
                                                    <tr>
                                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">accrual cap amount</th>
                                                        <td class="px-4 py-1">{{ $leaveType->accrual_cap_amount ?? 'N/A' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">accrual cap unit</th>
                                                        <td class="px-4 py-1">{{ ucfirst($leaveType->accrual_cap_unit ?? 'N/A') }}</td>
                                                    </tr>
                                                </thead>
                                            </table>
                                        </div>
                                    @endif
                                @else
                                    <p class="px-1">N/A</p>
                                @endisset
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</main>
@endsection
@push('custom-css')
<style>
    .small-icon {
        font-size: 20px;
    }
    .view-details {
        color: #007bff;
        text-decoration: none;
    }
    .view-details:hover {
        text-decoration: underline;
    }
</style>
@endpush
@section('scripts')
<script>
    $(document).ready(function () {
        // Handle click on "Detail" link
        $('.view-details').on('click', function () {
            // Get the leave type ID from the data attribute
            var leaveTypeId = $(this).data('leave-type-id');
            // Hide all leave type details sections
            $('.leave-type-details').addClass('d-none');
            // Show the specific leave type details section
            $('#leave-type-details-' + leaveTypeId).removeClass('d-none');
        });
    });
</script>
@endsection