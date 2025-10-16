@extends("layout.auth.master")
@section('title')
    Password Reset
@endsection
@section('type')
    User
@endsection
@section('page')
    Password Reset
@endsection
@section('style')@endsection

@section('content')
    <div class="card card-plain custom-auth-form-card">
        <div class="card-header pb-0 text-start">
            <h3 class="font-weight-bolder" style="color: #071230;">
                Password Reset
            </h3>
            <p class="mb-0" style="color: #8392ab;">
                Your password has been successfully reset.
            </p>
        </div>
        <div class="card-body">
            <form method="post">
                @csrf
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
                <div class="text-center">
                    <button type="button" onclick="window.location.href = '{{ route('password.reset.magically.login', ['email'=>request()->email, 'password'=> request()->password]) }}'"
                            class="btn w-100 mt-4 mb-0" style="background-color: #2e5492; color: white;">
                        {{ __('CONTINUE') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('script')@endsection