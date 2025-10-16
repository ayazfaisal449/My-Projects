@extends('layouts.auth.master')
@section('title', 'Client Login')
@section('type', 'Client')

@section('content')
    <div class=" col-md-6 align-items-center d-none d-md-flex">
        <div class="  my-auto border-radius-md" style="height: 96vh;width: 50vw;background-color: #eff6fb; ">
            <div class="my-8">
                <img src="{{ asset('portal/assets/images/signup-illusteration.png') }}" class="img-fluid  mx-5 w-80" />
            </div>

        </div>
    </div>
    <div class="col-12 col-md-6 d-flex justify-content-center mt-7 align-items-center" style="height: 80vh;">
        <div class="custom-form-container">
            <div class="pb-0">
                <h4 class="font-weight-bolder" style="font-size: 44px">
                    Login
                </h4>
                <p>Don't have an account?<a href="{{ route('register') }}" class="ms-1 font-weight-bold"
                        style="color: #0000EE; text-decoration: underline;">Sign Up</a></p>
            </div>

            <!-- Error Messages -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Success Message -->
            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="mt-4">
                @csrf

                <!-- Email Field -->
                <label class="form-label mb-1 opacity-9" for="email" style="font-size: 15px;">Email</label>
                <div class="mb-3">
                    <input type="email" name="email" id="email"
                        class="form-control form-control-lg @error('email') is-invalid @enderror" placeholder="Email"
                        value="{{ old('email') }}" required autocomplete="email" autofocus />
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- Password Field -->
                <label class="form-label mb-1 opacity-9" for="password" style="font-size: 15px;">Password</label>
                <div class="mb-3 position-relative">
                    <input type="password" id="password" name="password"
                        class="form-control form-control-lg @error('password') is-invalid @enderror" placeholder="Password"
                        required autocomplete="current-password" />
                    <span class="toggle-password position-absolute"
                        style="top: 50%; right: 15px; transform: translateY(-50%); cursor: pointer;"
                        onclick="togglePasswordVisibility('password', this)">
                        <i class="fas fa-eye"></i>
                    </span>
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="d-flex justify-content-between gap-2 align-items-center flex-wrap">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember"
                            {{ old('remember') ? 'checked' : '' }} />
                        <label class="form-check-label mb-0" for="remember">Remember me</label>
                    </div>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                            style="color: #0000EE; font-size: 14px; text-decoration: underline;">
                            Forgot Password?
                        </a>
                    @endif
                </div>

                <!-- Submit Button -->
                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-lg w-100 mt-4 mb-0 btn-info">
                        SIGN IN
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('script')
@endsection
