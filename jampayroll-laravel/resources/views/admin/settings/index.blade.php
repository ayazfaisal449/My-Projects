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
                <div class="card card-body" id="basic-info">
                    <div class="card-header text-center">
                        <x-validation-error />
                        <h5 class="border-radius-xl green-gradient-background shadow">
                            <img src="{{ asset('assets/img/small-logos/logo.png') }}" style="height: 82%; width: 16%;" class="my-2" alt="main_logo" />
                        </h5>
                    </div>
                    <div class="card-body pt-0">
                        <div class="row">
                            <div class="col-6">
                                <h4>Company Details</h4>
                            </div>
                            <div class="col-6 text-end">
                                <a href="javascript:void(0)" id="editInfo" class="avatar avatar-xs shadow text-success">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </div>
                        </div>
                        <form id="company_detail_form" action="{{ route('settingDetails.store')}}" method="POST">
                            @csrf
                            <div class="row mt-2">
                                <div class="col-sm-3 col-3">
                                    <label class="form-label ms-0">Company Name</label>
                                </div>
                                <div class="col-sm-3 col-3">
                                    <span class="infoClass">{{ $company->company_name ?? '' }}</span>
                                    <div class="input-group input-group-outline editinfoClass mb-3 d-none">
                                        <input type="text" class="form-control w-100 rounded" value="{{ $company->company_name ?? '' }}" name="company_name" id="" />
                                    </div>
                                </div>
                                <div class="col-sm-3 col-3 text-end">
                                    <label class="form-label ms-0">Company TRN</label>
                                </div>
                                <div class="col-sm-3 col-3 text-center">
                                    <span class="infoClass">{{ $company->company_trn ?? '' }}</span>
                                    <div class="input-group input-group-outline editinfoClass mb-3 d-none">
                                        <input type="number" class="form-control w-100 rounded" value="{{ $company->company_trn ?? '' }}" name="company_trn" id="" />
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-sm-3 col-3">
                                    <label class="form-label ms-0">NIS #</label>
                                </div>
                                <div class="col-sm-3 col-3">
                                    <span class="infoClass">{{ $company->company_nis ?? '' }}</span>
                                    <div class="input-group input-group-outline mb-3 editinfoClass d-none">
                                        <input type="number" class="form-control w-100 rounded" value="{{ $company->company_nis ?? '' }}" name="company_nis" id="" />
                                    </div>
                                </div>
                                <div class="col-sm-3 col-3 text-end">
                                    <label class="form-label ms-0">Email Address</label>
                                </div>
                                <div class="col-sm-3 col-3 text-center">
                                    <span class="infoClass">{{ $company->user->email }}</span>
                                    <div class="input-group input-group-outline mb-3 editinfoClass d-none">
                                        <input type="text" class="form-control w-100 rounded" value="{{ $company->user->email }}" name="email" id="" />
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-sm-3 col-3">
                                    <label class="form-label ms-0">Rep Name</label>
                                </div>
                                <div class="col-sm-3 col-3">
                                    <span class="infoClass">{{ $company->rep_name ?? 'N/A' }}</span>
                                    <div class="input-group input-group-outline mb-3 editinfoClass d-none">
                                        <input type="text" class="form-control w-100 rounded" value="{{ $company->rep_name ?? '' }}" name="rep_name" id="" />
                                    </div>
                                </div>
                                <div class="col-sm-3 col-3 text-end">
                                    <label class="form-label ms-0">Contact #</label>
                                </div>
                                <div class="col-sm-3 col-3 text-center">
                                    <span class="infoClass">{{ $company->company_phone ?? '' }}</span>
                                    <div class="input-group input-group-outline mb-3 editinfoClass d-none">
                                        <input type="number" class="form-control w-100 rounded" value="{{ $company->company_phone ?? '' }}" name="company_phone" id="" />
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-6">
                                    <h4>Address Details</h4>
                                </div>
                                <div class="col-6"></div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-sm-3 col-3">
                                    <label class="form-label ms-0">Street Address</label>
                                </div>
                                <div class="col-sm-3 col-3">
                                    <span class="infoClass">{{ $company->company_address }}</span>
                                    <div class="input-group input-group-outline mb-3 editinfoClass d-none">
                                        <input type="text" class="form-control w-100 rounded" value="{{ $company->company_address }}" name="company_address" id="" />
                                    </div>
                                </div>
                                <div class="col-sm-3 col-3 text-end">
                                    <label class="form-label ms-0">City/Town</label>
                                </div>
                                <div class="col-sm-3 col-3 text-center">
                                    <span class="infoClass">{{ $company->company_city }}</span>
                                    <div class="input-group input-group-outline mb-3 editinfoClass d-none">
                                        <input type="text" class="form-control w-100 rounded" value="{{ $company->company_city }}" name="company_city" id="" />
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-sm-3 col-3">
                                    <label class="form-label ms-0">Post Office</label>
                                </div>
                                <div class="col-sm-3 col-3">
                                    <span class="infoClass">{{ $company->company_post_office }}</span>
                                    <div class="input-group input-group-outline mb-3 editinfoClass d-none">
                                        <input type="text" class="form-control w-100 rounded" value="{{ $company->company_post_office }}" name="company_post_office" id="" />
                                    </div>
                                </div>
                                <div class="col-sm-3 col-3 text-end">
                                    <label class="form-label ms-0">Parish#</label>
                                </div>
                                <div class="col-sm-3 col-3 text-center">
                                    <span class="infoClass">{{ $company->company_parish }}</span>
                                    <div class="input-group input-group-outline mb-3 editinfoClass d-none">
                                        <input type="text" class="form-control w-100 rounded" value="{{ $company->company_parish }}" name="company_parish" id="" />
                                    </div>
                                </div>
                                <div class="col-sm-12 col-12 text-end my-4">
                                    <button class="btn btn-success green-gradient border-radius-md ms-3 px-4 py-2 mb-0 editinfoClass d-none" type="submit">Update</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection 
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function () {
        @if(session('success'))
            Swal.fire({
                title: "Success!",
                text: @json(session('success')),
                icon: "success",
                confirmButtonText: "OK"
            });
        @endif
        @if(session('error'))
            Swal.fire({
                title: "Error!",
                text: @json(session('error')),
                icon: "error",
                confirmButtonText: "OK"
            });
        @endif
        $("#editInfo").on("click", function () {
            $(".editinfoClass").toggleClass("d-none");
            $(".infoClass").toggleClass("d-none");
        }); 
        $('#company_detail_form').validate({
            rules: {
                company_name: {
                    required: true,
                    minlength: 3,
                    maxlength: 50,
                },
                company_trn:{
                    required: true, 
                    number: true,
                },
                company_nis:{
                    required: true,
                    number: true,
                },
                email: {
                    required: true,
                    email: true,
                },
                company_phone: {
                    required: true,
                    number: true,
                    minlength: 10,
                    maxlength: 15,
                },
                company_address:{
                    required: true,
                },
                company_city:{
                    required: true,
                },
                company_post_office:{
                    required: true,
                    minlength: 3,
                    maxlength: 50,
                },
                company_parish:{
                    required: true,
                },
            },
            messages: {
                company_name: {
                    required: "Please enter company name",
                },
                company_trn:{
                    required: "Please enter company TRN",
                },
                company_nis:{
                    required: "Please enter company NIS",
                },
                email: {
                    required: "Please enter email",
                },
                company_phone: {
                    required: "Please enter phone number",
                    minlength: "Phone number must be at least 10 digits",
                    maxlength: "Phone number must be at most 15 digits",
                },
                company_address:{
                    required: "Please enter company address",
                },
                company_city:{
                    required: "Please enter city",
                },
                company_post_office:{
                    required: "Please enter post office",
                },
                company_parish:{
                    required: "Please enter parish",
                }
            }
        });
    });
</script>
@endsection @push('custom-css')
<style>
    .small-icon {
        font-size: 20px;
        /* Adjust the size as needed */
    }
</style>
@endpush
