@extends('layouts.auth.master')
@section('title')
    Reset Password
@endsection
@section('type')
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
            right: 2rem;
            transform: translateY(-50%);
            cursor: pointer;
        }
    </style>
@endsection
@section('content')
    <div class="col-xl-5 col-lg-6 col-md-12 col-sm-12  d-flex flex-column">
        <div class="card card-plain mt-4">
            <div class="card-header pb-0 text-start">
                <img src="{{ asset('portal/assets/img/req-send.png') }}" class="my-4  w-20" />
                <h2 class="font-weight-bolder text-info text-gradient text-dark">Request Sent
                    Successfully!</h2>
                <p class="mb-0">Reset your Password.</p>
            </div>
            <div class="card-body">
                <form role="form" class="text-start" method="POST" action="{{ route('password.store') }}">
                    @csrf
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
                            <button type="button" class="btn-close py-0 pt-2 text-dark" data-bs-dismiss="alert"
                                aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @enderror
                    <input type="hidden" name="token" value="{{ $request->route('token') }}">
                    <input type="hidden" name="email" value="{{ $request->email }}">
                    <label> Password</label>
                    <div class="mb-3 position-relative">
                        <input type="password" class="form-control @error('password') is-invalid @enderror"
                            id="password-field" name="password" placeholder="Password" aria-label="Password"
                            autocomplete="new-password" />
                        <span class="toggle-password" onclick="togglePassword('password-field', this)">
                            <i class="fas fa-eye"></i> <!-- Font Awesome Icon -->
                        </span>

                    </div>
                    @error('password')
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                    <label>Confirm Password</label>
                    <div class="mb-3 position-relative">
                        <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror"
                            id="password-confirm" name="password_confirmation" placeholder="Confirm Password"
                            aria-label="Password" autocomplete="new-password" />
                        <span class="toggle-password" onclick="togglePassword('password-confirm', this)">
                            <i class="fas fa-eye"></i> <!-- Font Awesome Icon -->
                        </span>
                        @error('password_confirmation')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="text-center">

                        <button type="submit" class="btn bg-gradient-info w-100 mt-4 mb-0">
                            UPDATE PASSWORD</button>

                    </div>
                </form>
                @if (Route::has('login'))
                    <div class="card-footer text-center pt-0 px-lg-2 px-1">
                        <a href="{{ route('login') }}" class="font-weight-bold"
                            style="color: #ec3c66; text-decoration: underline;">Back to Login</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-7 col-xl-7 col-lg-7 ">
        <div class="oblique position-absolute top-0 h-100 d-md-none d-lg-block d-none me-0">
            <div class="oblique-image  position-absolute fixed-top  h-100 z-index-0 "
                style="background-image:url('{{ asset('portal/assets/img/image.png') }}');background-size:
                contain;background-repeat:no-repeat;">
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        function togglePassword(inputId, toggleElement) {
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
