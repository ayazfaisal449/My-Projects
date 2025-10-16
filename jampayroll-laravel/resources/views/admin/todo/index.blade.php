@extends('admin.layouts.app-auth') @section('content')
<main class="main-content mt-0 px-5">
   <div class="min-vh-60 m-3 border-radius-xl bg-lightgreen shadow">
      <div class="row">
         <div class="col-md-8 col-sm-12 p-6">
            <h2 class="text-success mb-3">
               To Do
            </h2>
            <div class="w-70 mx-3">
               <div class="row bg-white p-3 border-radius-md my-3 shadow">
                  <div class="col-1 text-center"><i class="fa fa-circle-check fa-lg text-success mt-1"></i></div>
                  <div class="col-7 fw-bold">Your Company is completed</div>
                  <div class="col-4 text-end px-3">
                     <a href="{{ route('company', ['company_id' => encrypt_id($company->id)]) }}" class="text-info"> <u>Review</u></a>
                  </div>
               </div>
               <div class="row bg-white p-3 border-radius-md my-3 shadow">
                  <div class="col-1 text-center"><i class="fa fa-circle-check fa-lg text-success mt-1"></i></div>
                  <div class="col-7 fw-bold">Let's Configure Your Payroll</div>
                  @php $view_number=str_replace('step-','',$view); @endphp 
                  @if($view=="step-1")
                     <div class="col-4 text-end">
                        <a href="{{ route('paytypes', ['company_id' => encrypt_id($company->id)]) }}" class="btn btn-success green-gradient border-radius-md ms-3 px-4 py-2 mb-0" type="submit">
                           Let's go
                        </a>
                     </div>
                  @else
                     <div class="col-4 text-end px-3">
                        <a href="{{route('payroll_details', ['company_id' => encrypt_id($company->id)])}}" class="text-info"> <u>Review</u></a>
                     </div>
                  @endif
               </div>
               <div class="row bg-white p-3 border-radius-md my-3 shadow">
                  <div class="col-1 text-center"><i class="fa fa-circle-check fa-lg text-success mt-1"></i></div>
                  <div class="col-7 fw-bold">Add Taxes and Deductions</div>
                  @if($view=="step-2")
                     <div class="col-4 text-end"><a href="{{route('deduction', ['company_id' => encrypt_id($company->id)])}}" class="btn btn-success green-gradient border-radius-md ms-3 px-4 py-2 mb-0" type="submit">Let's go</a></div>
                  @elseif($view_number > 1)
                     <div class="col-4 text-end px-3">
                        <a href="{{route('deduction_taxes', ['company_id' => encrypt_id($company->id)])}}" class="text-info"> <u>Review</u></a>
                     </div>
                  @endif
               </div>
               <div class="row bg-white p-3 border-radius-md my-3 shadow">
                  <div class="col-1 text-center"><i class="fa fa-circle-check fa-lg text-success mt-1"></i></div>
                  <div class="col-7 fw-bold">Add Pay Schedule</div>
                  @if($view=="step-3")
                     <div class="col-4 text-end"><a href="{{route('payschedule',['company_id' => encrypt_id($company->id)])}}" class="btn btn-success green-gradient border-radius-md ms-3 px-4 py-2 mb-0" type="submit">Let's go</a></div>
                  @elseif($view_number > 2)
                     <div class="col-4 text-end px-3">
                        <a href="{{route('payschedule_details',['company_id' => encrypt_id($company->id)]) }}" class="text-info"> <u>Review</u></a>
                     </div>
                  @endif
               </div>
               <div class="row bg-white p-3 border-radius-md my-3 shadow">
                  <div class="col-1 text-center"><i class="fa fa-circle-check fa-lg text-success mt-2"></i></div>
                  <div class="col-7 fw-bold mt-2">Add Employees</div>
                  @if($view=="step-4")
                     <div class="col-4 text-end"><a href="{{ route('employee', ['company_id' => encrypt_id($company->id)]) }}" class="btn btn-success green-gradient border-radius-md ms-3 px-4 py-2 mb-0" type="submit">Let's go</a></div>
                  @endif
               </div>
               <!-- <div class="row bg-white p-3 border-radius-md my-3 shadow">
                                <div class="col-1 text-center"><i class="fa fa-circle-check fa-lg text-success mt-1"></i></div>
                                <div class="col-9 fw-bold ">Add Salary History</div>
                                <div class="col-2 text-center"></div>
                            </div> -->
            </div>
         </div>
         <div class="col-4 d-lg-inline d-none p-5">
            <img src="{{asset('assets/img/payroll-setup.png')}}" width="90%" alt="payroll-setup" />
            
            {{-- <div class="align-content-end mt-5 text-end px-4">
               <button data-bs-toggle="modal" data-bs-target="#next-step" class="btn btn-success green-gradient border-radius-md ms-3 px-4 py-2 mb-0" type="submit">Let's go</button>
            </div> --}}
           
         </div>
      </div>
   </div>
</main>
<div class="modal fade" id="next-step" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true">
   <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
      <div class="modal-content">
         <div class="modal-body">
            <div class="py-3 text-center">
               <img src="{{asset('assets/img/question.svg')}}" width="25%" alt="questions" />
               <h5 class="text-gradient text-dark mt-4">Do you want to continue to adding more employees?</h5>
            </div>
            <div class="py-3 my-3 text-center">
               <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-success text-dark my-4 border-radius-md px-2 mx-1">
                  Go to Dashboard
               </a>
               <a href="{{ route('employee', ['company_id' => encrypt_id($company->id)]) }}" class="btn btn-sm btn-success my-4 border-radius-md green-gradient px-5">
                  Yes
               </a>
            </div>
         </div>
      </div>
   </div>
</div>
@endsection @push('custom-css')
<style>
   body {
      overflow-x: hidden !important;
   }
</style>
@endpush
@section('scripts')
<script>
    $(document).ready(function() {
        let previousUrl = "{{ url()->previous() }}";
        if (previousUrl.includes('employee/employeeSalary')) {
            $('#next-step').modal('show');
        }
    });
</script>
@endsection