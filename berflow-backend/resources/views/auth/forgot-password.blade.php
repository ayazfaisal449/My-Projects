@extends('layouts.auth.master')
@section('title')
    Forgot Password
@endsection
@section('type')
@endsection
@section('style')
@endsection
@section('content')
    <div class="col-xl-5 col-lg-6 col-md-12 col-sm-12  d-flex flex-column">
        <div class="card card-plain mt-4">
            <div class="card-header pb-0 text-start">
                <img src="{{ asset('portal/assets/img/lock-icon.png') }}" class="my-4  w-20" />
                <h2 class="font-weight-bolder text-info text-gradient text-dark">Forgot Your Password?</h2>
                <p class="mb-0">Please enter your email address. You will receive a link to create a password via email.
                </p>
            </div>
            <div class="card-body">
                <form role="form" method="POST" action="{{ route('password.email') }}" class="text-start">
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
                    <label>Email</label>
                    <div class="mb-3">
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                            placeholder="Email" aria-label="Email">

                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="text-center">

                        <button type="submit" class="btn bg-gradient-info w-100 mt-4 mb-0">
                            RESET PASSWORD</button>

                    </div>
                </form>
                <p class="mb-4 text-sm mx-auto text-center  mt-3">

                    <a href="{{ route('login') }}" class="text-danger  font-weight-bold"> Back to Login</a>
                </p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="oblique position-absolute top-0 h-100 d-md-none d-lg-block d-none me-0">
            <div class="oblique-image  position-absolute fixed-top  h-100 z-index-0 "
                style="background-image:url('{{ asset('portal/assets/img/image\ \(1\).png') }}');background-size:
                contain;background-repeat:no-repeat;">
            </div>
        </div>
    </div>
@endsection
