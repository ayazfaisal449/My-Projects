@extends('layouts.auth.master')
@section('title')
    Register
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
            right: 15px;
            transform: translateY(-50%);
            cursor: pointer;
        }
    </style>
@endsection
@section('content')
    <div class="col-xl-5 col-lg-6 col-md-12 col-sm-12  d-flex flex-column">
        <div class="card card-plain mt-8">
            <div class="card-header pb-0 text-start">
                <h2 class="font-weight-bolder text-info text-gradient text-dark">Welcome </h2>
                <p class="mb-0">Enter your details to sign up</p>
            </div>
            <div class="card-body">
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
                <form role="form" class="text-start" method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- Role Selection (Horizontal Layout) -->
                    <label class="mb-2">Choose Role</label>
                    <div class="mb-4 d-flex gap-4 flex-wrap">
                        @php $roles = ['Doctor' => 'Doctor', 'Patient' => 'Patient', 'Pharmacy' => 'Pharmacy', 'Owner' => 'Owner']; @endphp

                        @foreach ($roles as $value => $label)
                            <div class="form-check">
                                <input class="form-check-input @error('role') is-invalid @enderror" type="radio"
                                    name="role" id="role_{{ $value }}" value="{{ $value }}"
                                    {{ old('role') === $value ? 'checked' : '' }}>
                                <label class="form-check-label" for="role_{{ $value }}">{{ $label }}</label>
                            </div>
                        @endforeach

                        @error('role')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">

                        <div class="mb-3">
                            <label>First name</label>
                            <input type="text" name="first_name"
                                class="form-control @error('first_name') is-invalid @enderror"
                                value="{{ old('first_name') }}" placeholder="First Name" aria-label="Email">
                            @error('first_name')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label>Last Name</label>
                            <input type="text" class="form-control @error('last_name') is-invalid @enderror "
                                name="last_name" value="{{ old('last_name') }}" placeholder="Last Name"
                                aria-label="Last Name">
                            @error('last_name')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <label>Email</label>
                    <div class="mb-3">
                        <input type="email" class="form-control @error('email') is-invalid @enderror " name="email"
                            placeholder="Email" value="{{ old('email') }}" aria-label="Email">
                        @error('email')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                    </div>
                    <label>Password</label>
                    <div class="mb-3 position-relative">
                        <input type="password" class="form-control @error('password') is-invalid @enderror " name="password"
                            placeholder="Password" id="password-field" aria-label="Password">
                        <span class="toggle-password" onclick="togglePasswordVisibility('password-field', this)">
                            <i class="fas fa-eye"></i>
                        </span>
                        @error('password')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                    </div>
                    <label>Confirm Password</label>
                    <div class="mb-3 position-relative">
                        <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror "
                            name="password_confirmation" id="confirm-password-field" placeholder="Confirm Password"
                            aria-label="Password">
                        <span class="toggle-password" onclick="togglePasswordVisibility('confirm-password-field', this)">
                            <!-- SVG eye icon -->
                            <i class="fas fa-eye"></i>


                        </span>

                        @error('password_confirmation')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                    </div>


                    <div class="text-center">
                        <button type="submit" class="btn bg-gradient-info w-100 mt-4 mb-0">Sign
                            Up</button>
                    </div>
                </form>
                <p class="mb-4 text-sm mx-auto mt-3">
                    Already have an account?
                    <a href="{{ route('login') }}" class="text-info text-gradient font-weight-bold">Sign In</a>
                </p>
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
