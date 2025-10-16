@extends('employee.layouts.app') 
@section('page_heading','Settings') 
@section('content')
<div class="container-fluid py-1">
   <div class="row mt-2">
      <div class="col-12">
         <div class="card">
            <!-- Card header -->
            <div class="card-header pb-0">
               <x-validation-error />
               <div class="row my-3 px-0">
                  <div class="col-lg-8 col-sm-12 px-0">
                     <div class="nav-wrapper position-relative end-0">
                        <ul class="nav nav-pills nav-fill p-1 text-sm" role="tablist">
                           <li class="nav-item" role="presentation">
                              <a class="nav-link mb-0 px-0 py-1 active" data-bs-toggle="tab" href="#personal" role="tab" aria-selected="false" tabindex="-1">
                                 PERSONAL INFORMATION
                              </a>
                           </li>
                           <li class="nav-item" role="presentation">
                              <a class="nav-link mb-0 px-0 py-1" data-bs-toggle="tab" href="#details" role="tab" aria-selected="false" tabindex="-1">
                                 EMPLOYMENT DETAILS
                              </a>
                           </li>
                           <li class="nav-item" role="presentation">
                              <a class="nav-link mb-0 px-0 py-1" data-bs-toggle="tab" href="#bank_tab" role="tab" aria-selected="false" tabindex="-1">
                                 BANK ACCOUNT DETAILS
                              </a>
                           </li>

                           {{--
                           <div class="moving-tab position-absolute nav-link" style="padding: 0px; transition: 0.5s; transform: translate3d(0px, 0px, 0px); width: 199px;">
                              <a class="nav-link mb-0 px-0 py-1 active" data-bs-toggle="tab" href="#payroll_frequency" role="tab" aria-selected="true">-</a>
                           </div>
                           --}}
                        </ul>
                     </div>
                  </div>
                  <div class="col-12">
                     <div class="tab-content" id="myTabContent">
                        @include('employee.settings.tabs.personal') 
                        @include('employee.settings.tabs.detail') 
                        @include('employee.settings.tabs.bank_info')
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
@endsection 
@push('custom-css')
<style>
   .bread-crumb-expection {
      display: none !important;
   }

   .input-group.input-group-outline .right-group {
      padding: 0.625rem 1.45rem !important;
   }
   .nav-pills .nav-link {
      color: #333;
      /* Default color for non-active tabs */
      background-color: transparent;
      /* Ensure no background color */
      border-bottom: 2px solid transparent;
      /* Invisible underline for non-active tabs */
   }

   .nav-pills .nav-link.active {
      color: #09c063;
      /* Active tab color */
      background-color: transparent;
      box-shadow: none;
      /* Remove background color */
      border-bottom: 3px solid #09c063;
      border-radius: 0%;
      /* Green underline for active tab */
   }
   .form-switch .form-check-input:checked {
         border-color: #09C063;
         background-color: #09C063;
   }
</style>
@endpush 
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
   $("#edit-personal,#cancel-edit").click(function () {
      $(".personal_Info,.edit-personal").toggleClass("d-none");
   });
   $("#cancel-bankedit,#edit-bankInfo").click(function () {
      $(".bank_Info,.edit-bank").toggleClass("d-none");
   });

   // JavaScript for image preview 
   document.getElementById('imageUpload').addEventListener('change', function (event) {
      const file = event.target.files[0];
      if (file && file.type.startsWith('image/')) {
         const reader = new FileReader();
         reader.onload = function (e) {
            document.getElementById('defaultImage').src = e.target.result;
         };
         reader.readAsDataURL(file);
      }
   });
   // Error display
   @if(session('success'))
      Swal.fire({
            title: "Success!",
            text: @json(session('success')),
            icon: "success",
            confirmButtonText: "OK",
      });
   @endif
   @if(session('error'))
      Swal.fire({
            title: "Error!",
            text: @json(session('error')),
            icon: "error",
            confirmButtonText: "OK",
      });
   @endif

   // Validations: 
   $(document).ready(function () {
      $("#profileUpdae").validate({
            rules: {
                trn: {
                    required: true,
                },
                first_name: {
                    required: true,
                    minlength: 3,
                    maxlength: 20,
                },
                last_name: {
                    required: true,
                    minlength: 3,
                    maxlength: 20,
                },
                dob: {
                    required: true,
                    date: true,
                },
                mobile: {
                    required: true,
                    number: true,
                    minlength: 10,
                    maxlength: 15,
                },
                email: {
                    required: true,
                    email: true,
                },
                gender: {
                    required: true,
                },
                martial_status: {
                    required: true,
                },
                nationality: {
                    required: false,
                    minlength: 3,
                    maxlength: 20,
                },
                comment: {
                    required: false,
                    minlength: 10,
                    maxlength: 100,
                },
                city: {
                    required: true,
                    minlength: 3,
                    maxlength: 20,
                },
                street_address: {
                    required: true,
                    minlength: 10,
                    maxlength: 50,
                },
                post_office: {
                    required: true,
                },
                parish_city: {
                    required: true,
                },
            },
            messages: {
                trn: {
                    required: "Please enter TRN",
                },
                nis_id: {
                    required: "Please enter NIS ID",
                },
                first_name: {
                    required: "Please enter First Name",
                },
                last_name: {
                    required: "Please enter Last Name",
                },
                dob: {
                    required: "Please enter Date of Birth",
                },
                mobile: {
                    required: "Please enter Mobile Number",
                    number: "Please enter a valid number",
                    minlength: "Minimum 10 digits required",
                    maxlength: "Maximum 15 digits allowed",
                },
                email: {
                    required: "Please enter Email",
                    email: "Please enter a valid email address",
                },
                gender: {
                    required: "Please select Gender",
                },
                martial_status: {
                    required: "Please select Martial Status",
                },
                nationality: {
                    required: "Please select Nationality",
                    minlength: "Minimum 3 characters required",
                    maxlength: "Maximum 20 characters allowed",
                },
                comment: {
                    required: "Please enter Comment",
                    minlength: "Minimum 10 characters required",
                    maxlength: "Maximum 100 characters allowed",
                },
                city: {
                    required: "Please enter City",
                    minlength: "Minimum 3 characters required",
                    maxlength: "Maximum 20 characters allowed",
                },
                street_address: {
                    required: "Please enter Street Address",
                    minlength: "Minimum 10 characters required",
                    maxlength: "Maximum 50 characters allowed",
                },
                post_office: {
                    required: "Please enter Post Office",
                },
                parish_city: {
                    required: "Please select Parish",
                }
            },
        });
   });
</script>
@endsection
