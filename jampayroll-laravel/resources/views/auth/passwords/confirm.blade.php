@extends('admin.layouts.app-auth')

@section('content')
<style>
    .grey-background-auth{
        background-color: #F5F5F5 !important;
    }

    .password-container {
    position: relative;
    width: 100%;
    margin-bottom: 15px;
}

.pass-input-group {
    display: flex;
    align-items: center;
    border: 1px solid #ced4da;
    border-radius: 4px;
    overflow: hidden;
}

.pass-form-control {
    border: none;
    padding: 10px;
    flex: 1;
    outline: none;
}

.pass-input-group-text {
    background-color: #fff;
    border-left: 1px solid #ced4da;
    cursor: pointer;
    padding: 10px;
    display: flex;
    align-items: center;
}

.pass-input-group-text:first-child {
    border-left: none;
}

.pass-input-group-text i {
    font-size: 16px;
    color: #777;
}
</style>
<main class="main-content  mt-0">
    <div class="page-header align-items-start min-vh-70 m-3 border-radius-xl "  >
      <div class="container ms-6 w-100">
        <div class="row px-4">
          <div class="col-lg-1"></div>
          <div class="col-lg-5 col-md-12 mx-auto ">
            <div class="card z-index-0 my-auto shadow">
              <div class="card-header text-center">
                        <img class="mb-5" width="130" height="50" src="{{asset('assets/img/reqss.png')}}" alt="">
                        <h5>Request sent successfully!</h5>
                        <p>Reset your Password.</p>

              </div>
              <div class="card-body">
                <form method="POST" action="{{ route('password.update') }}">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif      
                  {{-- <div class="input-group input-group-static mb-3"> --}}
                    {{-- <label>Email</label>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                  </div> --}}
                  <div class="password-container">
                    <div class="pass-input-group">
                        <span class="pass-input-group-text">
                            <i class="fa fa-lock" aria-hidden="true"></i>
                        </span>
                        <input type="password" id="password" class="pass-form-control" placeholder="Password">
                        <span class="pass-input-group-text border-0" onclick="togglePasswordVisibility('retype-password', this)">
                            <i class="fa fa-eye-slash" aria-hidden="true"></i>
                        </span>
                    </div>
                </div>
                
                <div class="password-container password-container border border-radius-md">
                    <div class="input-group">
                        <span class="pass-input-group-text">
                            <i class="fa fa-lock" aria-hidden="true"></i>
                        </span>
                        <input type="password" id="retype-password" class="pass-form-control " placeholder="Re-type Password">
                        <span class="pass-input-group-text border-0" onclick="togglePasswordVisibility('retype-password', this)">
                            <i class="fa fa-eye-slash" aria-hidden="true"></i>
                        </span>
                    </div>
                </div>
                
                  <div class="text-center">
                    <a href="{{url('/login')}}">
                      <button type="button" class="btn green-gradient text-white btn-md w-75 my-4 mb-2">{{ __('Reset Password') }}</button>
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

