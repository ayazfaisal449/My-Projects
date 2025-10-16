@extends('admin.layouts.app-auth') 
@section('content')
<main class="main-content mt-0">
   <div class="page-header align-items-start min-vh-70 m-3 border-radius-xl">
      <div class="container ms-6 w-100">
         <div class="row px-4">
            <div class="col-lg-1"></div>
            <div class="col-lg-5 col-md-12 mx-auto">
               <div class="card z-index-0 my-auto shadow">
                  <div class="card-header text-center">
                     <img class="mb-5 mt-2" width="100" height="80" src="{{asset('assets/img/two_factor.png')}}" alt="" />
                     <h5>Two Factor Authentication</h5>
                     <p>A verification code has been sent to your email. This code will be valid for 15 minutes.</p>
                  </div>
                  <div class="card-body">
                     @if (request()->query('request') != null && request()->query('request') == 'register')
                        @php $route = route('register.two_factor',['token'=>request()->query('token')]); @endphp                        
                     @else
                        @php $route = route('two_factor',['token' => request()->query('token')]); @endphp
                     @endif
                     @if (session('success'))
                           <div class="alert alert-success">{{ session('success') }}</div>
                     @endif 
                     @if (session('error'))
                           <div class="alert alert-danger">{{ session('error') }}</div>
                     @endif 
                     <form id="two_factor_form" method="POST" action="{{ $route }}">
                        @csrf                      
                        <div class="col-md-12 col-sm-12">
                           <div class="input-group input-group-outline ">
                              <span class="input-group-text px-3 text-grey">
                                 <img src="{{ asset('assets/img/key.png') }}" width="5%" class="mt-n1" alt="" />
                              </span>
                              <input type="text" placeholder="Enter OTP Code" name="otp" value="{{ old('otp') }}" class="form-control border-top input-padding w-100 rounded" />
                           </div>
                           @error('otp')
                            <span class="error">{{ $message }}</span>
                           @enderror
                           @error('error_token')
                            <span class="error">{{ $message }}</span>
                           @enderror
                           @error('token')
                            <span class="error">{{ $message }}</span>
                           @enderror
                           @error('email')
                            <span class="error">{{ $message }}</span>
                           @enderror
                        </div>
                        <div class="col-md-12 col-sm-12 text-end">
                           @if (session('otp_expired') == true)
                            <a href="{{ route('resend_otp',['token' => request()->query('token')]) }}" id="handleResetOtp" class="btn btn-link p-0" style="font-size: 13px;margin-bottom: 0px;">
                              Resend OTP
                            </a>
                           @endif
                        </div>

                        <div class="text-center">
                           <button type="submit" class="btn green-gradient text-white btn-md w-75 my-4 mb-2">Verify</button>
                        </div>
                     </form>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</main>
@endsection 
@push('custom-css')
<style>
   .grey-background-auth {
      background-color: #f5f5f5 !important;
   }

   .input-group .input-group-text {
      position: absolute;
      padding: 0.65rem 0 0 0.35rem !important;
      left: 0;
      border-left: 0 !important;
      border-top: 0 !important;
   }

   .input-group.input-group-outline .form-control.input-padding {
      padding: 0.55rem 1.55rem !important;
   }
</style>
@endpush
@section('scripts')
<script>
  $(document).ready(function () {
    $('#two_factor_form').validate({
      rules: {
        otp: {
          required: true,
          number: true,
          minlength: 6,
          maxlength: 6
        }
      },
      messages: {
        otp: {
          required: "Please enter the OTP code",
          number: "Please enter a valid OTP code",
          minlength: "The OTP code must be at least 6 characters long",
          maxlength: "The OTP code must be at most 6 characters long"
        }
      }
    });
  });
</script>
@endsection
