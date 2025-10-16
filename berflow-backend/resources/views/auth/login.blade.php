@extends('layouts.auth.master')
@section('title')
    Login
@endsection
@section('type')
    User
@endsection

@section('style')
    <style>
        .toggle-password {
            color: #9e9e9e;
            font-size: 18px;
        }

        .toggle-password:hover {
            color: #007bff;
        }

        .position-relative {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 15px;
            transform: translateY(-50%);
            cursor: pointer;
        }
    </style>
@endsection
@section('content')
    <div class="col-xl-5 col-lg-6 col-md-12 col-sm-12 d-flex flex-column py-8">
        <div class="card card-plain mt-4">
            <div class="card-header pb-0 text-start">
                <h2 class="font-weight-bolder text-info text-gradient text-dark ">Welcome </h2>
                <p class="mb-0">Enter your email and password to sign in</p>
            </div>
            <div class="card-body">
                @if (session('status'))
                    <div class="alert alert-secondary alert-dismissible fade show text-start" role="alert"
                        style="background: #c5c5c8c2 !important;">
                        <span class="alert-text"><strong>Success!</strong> {{ session('status') ?? 'Success' }}</span>
                        <button type="button" class="btn-close py-0 pt-2 text-dark" data-bs-dismiss="alert"
                            aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-secondary alert-dismissible fade show text-start" role="alert"
                        style="background: #c5c5c8c2 !important;">
                        <span class="alert-text"><strong>Error!</strong> {{ session('error') ?? 'Error' }}</span>
                        <button type="button" class="btn-close py-0 pt-2 text-dark" data-bs-dismiss="alert"
                            aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif
                @error('error')
                    <div class="alert alert-secondary alert-dismissible fade show text-start" role="alert"
                        style="background: #c5c5c8c2 !important;">
                        <span class="alert-text"><strong>Error!</strong> {{ $message ?? 'Error' }}</span>
                        <button type="button" class="btn-close py-0 pt-2 text-dark" data-bs-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @enderror
                <form role="form" class="text-start" method="POST" action="{{ route('login') }}">
                    @csrf
                    <label>Email</label>
                    <div class="mb-3">
                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                            placeholder="Email or ID" aria-label="Email" name="email" value="{{ old('email') }}"
                            autocomplete="email" autofocus />
                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <label>Password</label>
                    <div class="mb-3 position-relative">
                        <input type="password" class="form-control @error('password') is-invalid @enderror"
                            id="password-field" name="password" placeholder="Password" aria-label="Password"
                            autocomplete="current-password" />
                        <span class="toggle-password" onclick="togglePasswordVisibility('password-field', this)">
                            <i class="fas fa-eye"></i>
                        </span>
                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="d-flex  justify-content-between">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="rememberMe" checked="">
                            <label class="form-check-label" for="rememberMe">Remember me</label>
                        </div>
                        @if (Route::has('password.request'))
                            <a style="color: #1f36c7;" href="{{ route('password.request') }}">
                                Forgot Password?
                            </a>
                        @endif
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn bg-gradient-info w-100 mt-4 mb-0">Sign
                            in</button>
                    </div>
                </form>
                <p class="mb-4 text-sm mx-auto mt-3">
                    Don't have an account?
                    <a href="{{ route('register') }}" class="text-info text-gradient font-weight-bold">Sign
                        Up</a>
                </p>

            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="oblique position-absolute top-0 h-100 d-md-none d-lg-block d-none me-0">
            <div class="oblique-image  position-absolute fixed-top  h-100 z-index-0 "
                style="background-image:url('{{ asset('portal/assets/img/signin-img.png') }}');background-size: contain;background-repeat:no-repeat;">
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        function togglePasswordVisibility(inputId, toggleElement) {
            const input = document.getElementById(inputId);
            const icon = toggleElement.querySelector("i");
            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            } else {
                input.type = "password";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            }
        }
    </script>
@endsection
