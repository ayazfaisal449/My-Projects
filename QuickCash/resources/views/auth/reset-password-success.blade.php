@extends('layouts.auth.master')
@section('title')
    Password Reset
@endsection
@section('type')
    User
@endsection
@section('style')
@endsection

@section('content')
    <div class="d-flex justify-content-center align-items-center mt-7" style="height: 80vh;">
        <div class=" col-md-3 col-lg-3 ">
            <div class="pb-0 ">
                <div class="d-flex justify-content-start mb-3">
                    <img src="{{ asset('portal/assets/images/reset-password.png') }}" />
                </div>
                <h4 class="font-weight-bolder" style="font-size: 32px">
                    Password Reset
                </h4>
                <p class="mb-0" style="font-size: 16px; color: #8392ab">
                    Your password has been successfully reset.
                </p>
            </div>
            <form method="post">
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
                        <button type="button" class="btn-close py-0 pt-2 text-dark" data-bs-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @enderror
                <div class="text-center">
                    <button type="button" class="btn btn-lg w-100 mt-4 mb-0 btn-info"
                        onclick="window.location.href = '{{ route('password.reset.magically.login', ['email' => request()->email, 'password' => request()->password]) }}'">
                        Continue
                    </button>
                </div>
                <div class="d-flex justify-content-center mt-4">
                    <a href="signin.html" style="color: #0000ee; font-size: 14px">Back to Login</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('script')
@endsection
