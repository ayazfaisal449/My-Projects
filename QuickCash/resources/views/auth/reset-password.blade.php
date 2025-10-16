@extends('layouts.auth.master')
@section('title', 'Reset Password')
@section('type', 'User')

@section('content')
    <div class="d-flex justify-content-center align-items-center mt-7" style="height: 80vh;">
        <div class="col-md-3 col-lg-3">
            <div class="pb-0">
                <h4 class="font-weight-bolder" style="font-size: 32px">
                    Reset Your Password
                </h4>
                <p class="mb-0" style="font-size: 16px; color: #8392ab">
                    Enter your new password below.
                </p>
            </div>

            <!-- Error Messages -->
            @if ($errors->any())
                <div class="alert alert-danger mt-3">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form role="form" class="text-start" method="POST" action="{{ route('password.store') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $request->route('token') }}">
                <input type="hidden" name="email" value="{{ $request->email }}">

                <label for="email">Email</label>
                <div class="mb-3">
                    <input type="email" id="email" name="email"
                        class="form-control form-control-lg @error('email') is-invalid @enderror"
                        value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus>
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <label for="password">Password</label>
                <div class="mb-3 position-relative">
                    <input type="password" id="password" name="password"
                        class="form-control form-control-lg @error('password') is-invalid @enderror" placeholder="Password"
                        required autocomplete="new-password">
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

                <label for="password-confirm">Confirm Password</label>
                <div class="mb-3 position-relative">
                    <input type="password" id="password-confirm" name="password_confirmation"
                        class="form-control form-control-lg  @error('password_confirmation') is-invalid @enderror"
                        placeholder="Confirm Password" required autocomplete="new-password">
                    <span class="toggle-password position-absolute"
                        style="top: 50%; right: 15px; transform: translateY(-50%); cursor: pointer;"
                        onclick="togglePasswordVisibility('password-confirm', this)">
                        <i class="fas fa-eye"></i>
                    </span>
                    @error('password_confirmation')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-lg w-100 mt-4 mb-0 btn-info">
                        Reset Password
                    </button>
                </div>

                <div class="d-flex justify-content-center mt-4">
                    <a href="{{ route('login') }}" style="color: #0000EE; font-size: 14px;">Back to Login</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('script')

@endsection
