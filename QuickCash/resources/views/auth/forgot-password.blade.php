@extends('layouts.auth.master')
@section('title', 'Forgot Password')
@section('type', 'User')

@section('content')
    <div class="d-flex justify-content-center align-items-center mt-7" style="height: 80vh;">
        <div class="col-md-3 col-lg-3">
            <div class="pb-0">
                <div class="d-flex justify-content-start mb-3">
                    <img src="{{ asset('portal/assets/images/forgot-password (2).png') }}" alt="Forgot Password" />
                </div>
                <h4 class="font-weight-bolder" style="font-size: 32px">
                    Forgot Your Password?
                </h4>
                <p class="mb-0" style="font-size: 16px; color: #8392ab">
                    Please enter your email address. You will receive a link to
                    create a password via email.
                </p>
            </div>

            <!-- Status Message -->
            @if (session('status'))
                <div class="alert alert-success mt-3">
                    {{ session('status') }}
                </div>
            @endif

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

            <form method="POST" action="{{ route('password.email') }}" class="mt-4">
                @csrf

                <label for="email">Email</label>
                <div class="mb-3">
                    <input type="email" name="email" id="email"
                        class="form-control form-control-lg @error('email') is-invalid @enderror"
                        placeholder="john@gmail.com" value="{{ old('email') }}" required autocomplete="email" autofocus />
                    @error('email')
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
                    <a href="{{ route('login') }}" style="color: #0000ee; font-size: 14px">Back to Login</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('script')
@endsection
