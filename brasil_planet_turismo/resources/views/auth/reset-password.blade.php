@extends("layout.auth.master")
@section('title')
    Reset Password
@endsection
@section('type')
    User
@endsection
@section('page')
    Reset Password
@endsection
@section('style')@endsection

@section('content')
    <div class="card card-plain custom-auth-form-card">
        <div class="card-header pb-0 text-start">
            <h3 class="font-weight-bolder" style="color: #071230;">
                Change Your Password
            </h3>
            <p class="mb-0" style="color: #8392ab;">
                Update your password to keep your account secure.
            </p>
        </div>
        <div class="card-body">
            <form role="form" class="text-start" method="POST" action="{{ route('password.store') }}">
                @csrf
                @if (session('status'))
                    <div class="alert alert-secondary alert-dismissible fade show text-start" role="alert" style="background: #c5c5c8c2 !important;">
                        <span class="alert-text"><strong>Success!</strong> {{ session('status') ?? 'Success' }}</span>
                        <button type="button" class="btn-close py-0 pt-2 text-dark" data-bs-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif
                {{--@if ($errors->any())
                    <div class="alert alert-danger alert-dismissible text-white" role="alert"
                         style=" margin: 10px 20px 0px 20px; ">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close text-lg py-3 opacity-10" data-bs-dismiss="alert"
                                aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif--}}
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

                <!-- Password Reset Token & Email -->
                <input type="hidden" name="token" value="{{ $request->route('token') }}">
                <input type="hidden" name="email" value="{{ $request->email }}">

                <label for="password">Password</label>
                <div class="mb-3 position-relative">
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password-field" name="password" placeholder="Password" aria-label="Password" autocomplete="new-password" />
                    <span class="toggle-password position-absolute" style="top: 22px; right: 15px; transform: translateY(-50%); cursor: pointer;" onclick="togglePasswordVisibility('password-field', this)">
                       <i class="fas fa-eye"></i>
                    </span>
                    @error('password')
                    <span class="invalid-feedback" role="alert">
                       <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>
                <label for="password-confirm" class="password-confirm">Confirm Password</label>
                <div class="mb-3 position-relative">
                    <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" id="password-confirm" name="password_confirmation" placeholder="Confirm Password" aria-label="Password" autocomplete="new-password" />
                    <span class="toggle-password position-absolute" style="top: 22px; right: 15px; transform: translateY(-50%); cursor: pointer;" onclick="togglePasswordVisibility('password-field', this)">
                       <i class="fas fa-eye"></i>
                    </span>
                    @error('password_confirmation')
                    <span class="invalid-feedback" role="alert">
                       <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>
                <div class="text-center">
                    <button type="submit" class="btn w-100 mt-4 mb-0" style="background-color: #2e5492; color: white;">
                        {{ __('RESET PASSWORD') }}
                    </button>
                </div>
            </form>
        </div>
        @if (Route::has('login'))
            <div class="card-footer text-center pt-0 px-lg-2 px-1">
                <a href="{{ route('login') }}" class="font-weight-bold" style="color: #ec3c66; text-decoration: underline;">Back to Login</a>
            </div>
        @endif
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
