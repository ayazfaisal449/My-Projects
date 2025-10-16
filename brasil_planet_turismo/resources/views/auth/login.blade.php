@extends("layout.auth.master")
@section('title')
    Login
@endsection
@section('type')
    User
@endsection
@section('page')
    Login
@endsection
@section('style')@endsection

@section('content')
    <div class="card card-plain custom-auth-form-card">
        <div class="card-header pb-0 text-start">
            <h3 class="font-weight-bolder" style="color: #071230;">
                Welcome Back
            </h3>
            <p class="mb-0" style="color: #8392ab;">
                Enter your email and password to sign in
            </p>
        </div>
        <div class="card-body">
            @if (session('status'))
                <div class="alert alert-secondary alert-dismissible fade show text-start" role="alert" style="background: #c5c5c8c2 !important;">
                    <span class="alert-text"><strong>Success!</strong> {{ session('status') ?? 'Success' }}</span>
                    <button type="button" class="btn-close py-0 pt-2 text-dark" data-bs-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-secondary alert-dismissible fade show text-start" role="alert" style="background: #c5c5c8c2 !important;">
                    <span class="alert-text"><strong>Error!</strong> {{ session('error') ?? 'Error' }}</span>
                    <button type="button" class="btn-close py-0 pt-2 text-dark" data-bs-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
            @error('error')
            <div class="alert alert-secondary alert-dismissible fade show text-start" role="alert" style="background: #c5c5c8c2 !important;">
                <span class="alert-text"><strong>Error!</strong> {{ $message ?? 'Error' }}</span>
                <button type="button" class="btn-close py-0 pt-2 text-dark" data-bs-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            @enderror
            <form role="form" class="text-start" method="POST" action="{{ route('login') }}">
                @csrf
                <label for="email">Email or ID</label>
                <div class="mb-3">
                    <input type="email" class="form-control @error('email') is-invalid @enderror" placeholder="Email or ID" aria-label="Email" name="email" value="{{ old('email') }}" autocomplete="email" autofocus/>
                    @error('email')
                    <span class="invalid-feedback" role="alert">
                       <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>
                <label for="password">Password</label>
                <div class="mb-3">
                    <div class="mb-3 position-relative">
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password-field" name="password" placeholder="Password" aria-label="Password" autocomplete="current-password"/>
                        <span class="toggle-password position-absolute" style="
                            top: 22px;
                            right: 15px;
                            transform: translateY(-50%);
                            cursor: pointer;
                          " onclick="togglePasswordVisibility('password-field', this)" >
                          <i class="fas fa-eye"></i>
                        </span>
                        @error('password')
                        <span class="invalid-feedback" role="alert">
                           <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div class="form-check form-switch custom-switch-color">
                        <input class="form-check-input" type="checkbox" id="rememberMe" name="remember" {{ old('remember') ? 'checked' : '' }} />
                        <label class="form-check-label" for="remember">Remember me</label>
                    </div>
                    @if (Route::has('password.request'))
                        <a style="color: #1f36c7;" href="{{ route('password.request') }}">
                            Forgot Password?
                        </a>
                    @endif
                </div>
                <div class="text-center">
                    <button type="submit" class="btn w-100 mt-4 mb-0" style="background-color: #2e5492; color: white;">
                        Sign in
                    </button>
                </div>
            </form>
        </div>
        {{--@if (Route::has('register'))
            <div class="card-footer text-center pt-0 px-lg-2 px-1">
                <p class="mb-4 text-sm mx-auto">
                    Don't have an account?
                    <a href="{{ route('register') }}" class="font-weight-bold" style="color: #2e5492;">Sign up</a>
                </p>
            </div>
        @endif--}}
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
