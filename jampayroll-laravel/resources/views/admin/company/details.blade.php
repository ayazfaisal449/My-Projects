@extends('admin.layouts.app-auth') 
@section('content')
<main class="main-content mt-0 px-5">
   <h4 class="m-3">
      <a href="javascript:history.back()">
         <i class="fa fa-arrow-left"></i></a> Company Details 
         <a href="{{ route('location',['company_id'=>encrypt_id($company->id)]) }}" class="avatar avatar-xs shadow"><i class="fa fa-edit text-success"></i></a>
   </h4>

   <div class="row min-vh-60 m-3 border-radius-xl bg-lightgreen shadow justify-content-center">
      <div class="row bg-white my-4 border-radius-md shadow p-2 w-95">
         <div class="col-4"></div>
         <div class="col-4 d-flex justify-content-center"><img src="{{ asset('assets\img\small-logos\logo.png') }}" style="width: 40%; height: 100%;" alt="" /></div>

         <div class="col-4"></div>
      </div>
      <div class="row bg-white mb-4 border-radius-md shadow w-95 py-4">
         <div class="row">
            <div class="col-12">
               <h5>Company Details</h5>
            </div>
            <div class="col-md-6 col-sm-12">
               <table class="w-80 table-responsive">
                  <tr class="my-2">
                     <td class="fw-bold py-3 px-2">Company Name</td>
                     <td class="py-3 px-2">{{ $company->company_name ?? '' }}</td>
                  </tr>

                  <tr class="my-2">
                     <td class="fw-bold py-3 px-2">Email</td>
                     <td class="py-3 px-2">{{ $company->user->email ?? '' }}</td>
                  </tr>
               </table>
            </div>
            <div class="col-md-6 col-sm-12 ps-3">
               <table class="w-90 table-responsive">
                  <tr class="my-2">
                     <td class="fw-bold py-3 px-2">Company NIS#</td>
                     <td class="py-3 px-2">{{ $company->company_nis ?? '' }}</td>
                  </tr>

                  <tr class="my-2">
                     <td class="fw-bold py-3 px-2">Contact#</td>
                     <td class="py-3 px-2">{{ $company->company_phone ?? '' }}</td>
                  </tr>
               </table>
            </div>
            <div class="col-6 offset-3 border my-3"></div>
         </div>
         <div class="row my-3">
            <div class="col-12">
               <h5>Address Details</h5>
            </div>
            <div class="col-md-6 col-sm-12">
               <table class="w-80 table-responsive">
                  <tr class="my-2">
                     <td class="fw-bold py-3 px-2">Street Address / District</td>
                     <td class="py-3 px-2">{{ $company->company_address ?? '' }}</td>
                  </tr>
                  <tr class="my-2">
                     <td class="fw-bold py-3 px-2">Post Office</td>
                     <td class="py-3 px-2">{{ $company->company_post_office }}</td>
                  </tr>
               </table>
            </div>
            <div class="col-md-6 col-sm-12 ps-3">
               <table class="w-90 table-responsive">
                  <tr class="my-2">
                     <td class="fw-bold py-3 px-2">City / Town</td>
                     <td class="py-3 px-2">{{ $company->company_city ?? '' }}</td>
                  </tr>
                  <tr class="my-2">
                     <td class="fw-bold py-3 px-2">Parish#</td>
                     <td class="py-3 px-2">{{ $company->company_parish }}</td>
                  </tr>
               </table>
            </div>
            <div class="col-6 offset-3 border my-3"></div>

            <div class="row">
               <div class="col-12">
                  <h5>Locations Details</h5>
               </div>
               <div class="col-md-12 col-sm-12">
                  @if ($company->locations->isNotEmpty())
                  <div class="row">
                     @foreach ($company->locations as $index => $location)
                     <div class="col-md-6">
                        <div class="p-3">
                           {{ $loop->iteration }}. {{ $location->location_name }}
                           <br />
                           <span style="margin-left: 15px;">{{ $location->location_address }}</span>
                        </div>
                     </div>
                     @endforeach
                  </div>
                  @else
                  <div class="p-3 px-4 text-muted">No location available</div>
                  @endif
               </div>

               <div class="row">
                  <div class="col-12">
                     <h5>Department Details</h5>
                  </div>
                  <div class="col-md-12 col-sm-12">
                     @if ($company->jobsCarer->isNotEmpty())
                     <div class="row">
                        @foreach ($company->jobsCarer as $index => $job)
                        <div class="col-md-6 mb-4">
                           <div class="p-3">
                              {{ $loop->iteration }}. {{ $job->job_title }}
                           </div>
                        </div>
                        @endforeach
                     </div>
                     @else
                     <div class="p-3 px-4 text-muted">No Career available</div>
                     @endif
                  </div>
               </div>
               <div class="row">
                  <div class="col-12">
                     <h5>Administration</h5>
                  </div>
                  <div class="col-md-12 col-sm-12">
                     @if ($company->departments->isNotEmpty())
                     <div class="row">
                        @foreach ($company->departments as $index => $department)
                        <div class="col-md-4 mb-4">
                           <div class="p-3 ml-3">
                              {{ $loop->iteration }}. {{ $department->department_name }}
                           </div>
                        </div>
                        @endforeach
                     </div>
                     @else
                     <div class="p-3 px-4 text-muted">No department available</div>
                     @endif
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</main>
@endsection @push('custom-css')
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
@endpush @section('scripts')
<script>
   $(document).ready(function () {
      $("label").click(function () {
         $(".custom-radio").removeClass("btn-outline-success");
         $(this).addClass("btn-outline-success");
      });
   });
</script>
@endsection
