@extends('admin.layouts.app-auth') 
@section('content')
<main class="main-content mt-0 px-5">
    <h4 class="m-3">
        <a href="javascript:history.back()"><i class="fa fa-arrow-left"></i></a> &nbsp; Pay Schedule 
        <a href="{{ route('payschedule',encrypt_id($company->id)) }}" class="avatar avatar-xs shadow"><i class="fa fa-edit text-success"></i></a>
    </h4>

    <div class="row min-vh-60 m-3 border-radius-xl bg-lightgreen shadow justify-content-center">
        <div class="row bg-white mb-4 border-radius-md shadow w-95 py-4 my-4">
            <div class="col-12">
                <h5>Have You payed Employees in 2024?</h5>
                <p class="fw-bold">{{ $paySchedule->have_paid == 1 ? 'Yes' : 'No' }}</p>
            </div>
            <div class="col-6 offset-3 border my-3"></div>
            <div class="col-12">
                <h5>What pay frequency you want to set?</h5>
                <p class="fw-bold">{{ ucwords($paySchedule->payroll_frequency ?? '') }}</p>
            </div>
            <div class="col-6 offset-3 border my-3"></div>
            <div class="col-12">
                <h5>What is your next check date?</h5>
                <p class="fw-bold">{{ $paySchedule->paycheck_date }}</p>
            </div>
            <div class="col-6 offset-3 border my-3"></div>
            <div class="col-12">
                <h5>What is your pay period associated with this check date?</h5>
                <p class=""><b>Start Date: </b>{{ $paySchedule->pay_start_date }}</p>
                <p class=""><b>End Date: </b>{{ $paySchedule->pay_end_date }}</p>
            </div>
            <div class="col-6 offset-3 border my-3"></div>
        </div>

        <div class="card w-95 px-0 my-3">
            <h6 class="text-success p-3">Payroll Schedule</h6>

            <div class="table-responsive">
                <table class="table align-items-center mb-0">
                    <thead class="bg-lightgreen">
                        <tr>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">From</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                To
                            </th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                Check Date
                            </th>
                            <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                Status
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- <tr>
                            <td>
                                <div class="text-uppercase text-xs font-weight-bolder px-3">
                                    {{ $paySchedule->pay_start_date }}
                                </div>
                            </td>
                            <td>
                                <p class="text-xs font-weight-bold mb-0">{{ $paySchedule->pay_end_date }}</p>
                            </td>
                            <td>
                                <p class="text-xs font-weight-bold mb-0">{{ $paySchedule->paycheck_date }}</p>
                            </td>
                            <td class="align-middle text-center text-sm">
                                <span class="badge badge-sm badge-success p-2 px-4">Current</span>
                            </td>
                        </tr> --}}
                        @foreach ($periods as $period)
                        <tr>
                            <td>
                                <div class="text-uppercase text-xs font-weight-bolder px-3">
                                    {{ $period['from'] }}
                                </div>
                            </td>
                            <td>
                                <p class="text-xs font-weight-bold mb-0">{{ $period['to'] }}</p>
                            </td>
                            <td>
                                <p class="text-xs font-weight-bold mb-0">{{ $period['check_date'] }}</p>
                            </td>
                            <td class="align-middle text-center text-sm">
                                <span class="badge badge-sm w-30 {{ $period['status'] == 'Current' ? 'badge-success' : 'badge-info' }} p-2 px-4">{{ $period['status'] }}</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
@endsection 
@push('custom-css')
<style>
    body {
        overflow-x: hidden !important;
    }

    .radio-container:checked + label .custom-radio {
        background-color: #007bff;
        color: #fff;
    }

    .fs-Small {
        font-size: small !important;
    }
</style>
@endpush 
@section('scripts')
<script>
    $(document).ready(function () {
        $("label").click(function () {
            $(".custom-radio").removeClass("btn-outline-success");
            $(this).addClass("btn-outline-success");
        });
    });
</script>
@endsection
