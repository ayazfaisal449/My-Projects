@extends('admin.layouts.app-auth')

@section('content')
<style>
  .grey-background-auth {
    background-color: #F5F5F5 !important;
  }

  .input-group .input-group-text {
    position: absolute;
    padding: .65rem 0 0 .35rem !important;
    left: 0;
    border-left: 0 !important;
    border-top: 0 !important;
  }

  .input-group.input-group-outline .form-control.input-padding {
    padding: 0.55rem 1.55rem !important;
  }
</style>
<main class="main-content mt-0">
  <div class="page-header align-items-center min-vh-70 m-3 border-radius-xl">
    <div class="container ms-6 w-100 pt-0">
      <div class="row px-4">
        <div class="col-lg-1"></div>
        <div class="col-lg-5 col-md-12 mx-auto ">
          <div class="card z-index-0 my-auto shadow">
            <div class="card-header text-center pt-0">
              <img class="mb-5 mt-2" width="100" height="80" src="{{asset('assets/img/two_factor.png')}}" alt="">
              <h5>Two Factor Authentication</h5>
              <p>A verification code has been sent to your email. This code will be valid for 15 minutes.</p>

            </div>
            <div class="card-body">
              <form method="POST" action="{{ route('password.email') }}">
                @if (session('status'))
                <div class="alert alert-success" role="alert">
                  {{ session('status') }}
                </div>
                @endif
                {{-- <div class="input-group input-group-static mb-3"> --}}
                {{-- <label>Email</label>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
            </div> --}}
            <div class="col-md-12 col-sm-12">
              {{-- key.png --}}
              <div class="input-group input-group-outline  border border-radius-md border-dark">
                <span class="input-group-text px-3 text-grey"><img src="{{asset('assets/img/key.png')}}" width="5%" class="mt-n1" alt=""></span>
                <input placeholder="Please enter the code here" type="text" name="email" class="form-control border-top-0 input-padding">
              </div>
            </div>
            <div class="text-center">
              <a href="{{url('/employee_portal/dashboard')}}">
                <button type="button" class="btn  green-gradient text-white btn-md w-75 my-4 mb-2">{{ __('Verify') }}</button>
              </a>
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