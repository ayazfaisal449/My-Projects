@extends('admin.layouts.app-auth')
@section('content')
<main class="main-content mt-0 px-5">
    <div class="min-vh-60 m-3 border-radius-xl bg-lightgreen shadow">
        <form id="payTypeForm" action="{{ route('paytypes.store',['company_id' => request()->company_id]) }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-8 col-sm-12 p-6 pb-0">
                    <h2 class="mb-3">
                        What pay types are used in your organization?
                    </h2>
                    <div class="w-70 mx-3">
                        <div id="payTypesWrapper">
                            <div class="paytypes-row row">
                                <div class="col-12">
                                    <label class="form-label text-bold text-dark">Select Pay Type</label>
                                    <div class="input-group input-group-outline mb-3 focused is-focused">
                                        <select name="pay_types[]" multiple class="form-control select2 w-100 py-2 px-3 rounded select-pay-type">
                                            <option value="">Select</option>
                                            @foreach ($uniquePayTypes as $payType)
                                                <option {{ in_array($payType, $selectedPayTypes ?? []) ? 'selected' : '' }} value="{{ $payType }}">{{ $payType }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-4 d-lg-inline d-none p-5 pb-0">
                    <img src="{{asset('assets/img/payroll-setup.png')}}" width="100%" alt="payroll-setup" />
                    {{--
                    <div class="align-content-end mt-5 text-end px-4">
                        <button data-bs-toggle="modal" data-bs-target="#next-step" class="btn btn-success green-gradient border-radius-md ms-3 px-4 py-2 mb-0" type="submit">Let's go</button>
                    </div>
                    --}}
                </div>
                <div id="footer-btn" class="col-6 text-end pb-3 px-5 mt-sm-n4">
                    <a href="{{ route('shifts', ['company_id' => request()->company_id]) }}" class="btn btn-outline-danger ms-3 px-4 py-2 mb-0 skip_btn"> Skip <span class="fa fa-step-forward text-dark"></span> </a>
                    <button class="btn btn-success green-gradient border-radius-md ms-3 px-4 py-2 mb-0" type="submit">
                        Next
                    </button>
                </div>
            </div>
        </form>
    </div>
</main>
{{--
<div class="modal fade" id="next-step" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true">
    <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="py-3 text-center">
                    <img src="{{asset('assets/img/question.svg')}}" width="25%" alt="questions" />
                    <h5 class="text-gradient text-dark mt-4">Do you want to continue to adding more employees?</h5>
                </div>
                <div class="py-3 my-3 text-center">
                    <a href="{{url('/dashboard')}}" class="btn btn-sm btn-outline-success text-dark my-4 border-radius-md px-2 mx-1">
                        Go to Dashboard
                    </a>
                    <a href="{{url('/addemployee')}}" class="btn btn-sm btn-success my-4 border-radius-md green-gradient px-5">
                        Yes
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
--}}
@endsection
@section('links')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endsection
@push('custom-css')
<style>
.select2-container--default .select2-selection--multiple {
    background-color: #f1fbf6;
    border: 1px solid #aaa !important;
    border-radius: 4px;
    cursor: text;
    padding-bottom: 13px;
    padding-right: 5px;
    position: relative;
}
.select2-container .select2-search--inline .select2-search__field {
    font-size: 79% !important;
}
.select2-container--default .select2-selection--multiple .select2-selection__choice__display {
    font-size: 14px;
}
</style>
@endpush
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function () {
        $('.select-pay-type').select2({
            placeholder: 'Select or type to add Pay Type',
            tags: true, // Allows adding custom pay types
            allowClear: true,
            tokenSeparators: [',']
        });

        $('#payTypeForm').validate({
            rules: {
                'pay_types[]': {
                    required: true
                }
            },
            messages: {
                'pay_types[]': {
                    required: 'Please select or enter at least one pay type'
                }
            }
        });
    });
</script>

@endsection
