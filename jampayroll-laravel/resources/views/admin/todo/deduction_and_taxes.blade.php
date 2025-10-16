@extends('admin.layouts.app-auth')
@section('content')
<main class="main-content  mt-0 px-5">
    <h4 class="m-3"> 
        <a href="javascript:history.back()"><i class="fa fa-arrow-left"></i></a> Taxes and Deductions Details 
        <a href="{{ route('deduction',encrypt_id($company->id)) }}" class="avatar avatar-xs shadow">
            <i class="fa fa-edit text-success"></i>
        </a>
    </h4>
    <div class="row min-vh-60 m-3 border-radius-xl bg-lightgreen shadow justify-content-center">
    <div class="row bg-white my-4  border-radius-md shadow p-2 w-95">
        <div class="col-4"></div>
        <div class="col-4 d-flex justify-content-center"><img src="{{asset('assets\img\small-logos\logo.png')}}" style="width: 40%; height:100% " alt=""></div>
        <div class="col-4"></div>
    </div>
    <div class="row bg-white  mb-4  border-radius-md shadow w-95 py-4">
        <div class="row my-3">
            <div class="col-12">
                <h5>Deductions</h5>
            </div>
            @foreach ($deductions as $deduction)
            <div class="col-md-6 col-sm-12 ">
                <table class="w-80 table-responsive ">
                    <tr class="my-2">
                        <td class=" fw-bold py-3 px-2">Deduction Name</td>
                        <td class=" py-3 px-2">{{ $deduction->deducation_name ?? '' }}</td>
                    </tr>
                </table>
                <div class=" px-2">
                    <table class="w-80 table-responsive px-2">
                        <tr class="my-2">
                            <td class=" fw-bold py-3 px-2">Amount</td>
                            <td class=" py-3 px-2">{{ $deduction->amount ?? '' }}</td>
                        </tr>
                        <tr class="my-2">
                            <td class=" fw-bold py-3 px-2">Threshold</td>
                            <td class=" py-3 px-2">{{ $deduction->threshold ?? '' }}%</td>
                        </tr>
                        <tr class="my-2">
                            <td class=" fw-bold py-3 px-2">Deduction Type</td>
                            <td class=" py-3 px-2">{{ $deduction->deduction_type ?? '' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
            @endforeach
        </div>
        <hr class="horizontal dark my-3">
        <div class="row my-3">
            <div class="col-12">
                <h5> Taxes</h5>
            </div>
            @foreach ($tax_Details as $tax)
            <div class="col-md-6 col-sm-12 mb-4">
                <table class="table table-borderless w-100">
                    <tr>
                        <td class="fw-bold py-2 pr-3" style="width: 40%;">Tax Name:</td>
                        <td class="py-2">{{ $tax->tax_name }}</td>
                    </tr>
                </table>
                <table class="table table-borderless w-100">
                    <tr>
                        <td class="fw-bold py-2 pr-3" style="width: 40%;">Amount:</td>
                        <td class="py-2">{{ $tax->tax_amount }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold py-2 pr-3">Threshold:</td>
                        <td class="py-2">{{ $tax->tax_threshold }}%</td>
                    </tr>
                </table>
            </div>
            @endforeach
        </div>
    </div>
</main>
@endsection
@push('custom-css')
<style>
    body {
    overflow-x: hidden !important;
    }
    .radio-container:checked+label .custom-radio {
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
    $(document).ready(function() {
        $('label').click(function() {
            $('.custom-radio').removeClass('btn-outline-success');
            $(this).addClass('btn-outline-success');
        });
    });
</script>
@endsection