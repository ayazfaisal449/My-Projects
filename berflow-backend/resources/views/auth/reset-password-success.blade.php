@extends('layouts.auth.master')
@section('title')
    Password Reset
@endsection
@section('type')
@endsection
@section('style')
@endsection

@section('content')
    <div class="col-xl-5 col-lg-6 col-md-12 col-sm-12  d-flex flex-column">
        <div class="card card-plain mt-2">
            <div class="card-header pb-0 text-start">
                <img src="{{ asset('portal/assets/img/re-set.png') }}" class="my-4  w-20" />
                <h2 class="font-weight-bolder text-info text-gradient text-info">Password Reset</h2>
                <p class="mb-0">Your password has been successfully reset.</p>
            </div>
            <div class="card-body">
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
                            <button type="button" class="btn-close py-0 pt-2 text-dark" data-bs-dismiss="alert"
                                aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @enderror
                    <div class="text-center">
                        <button type="button"
                            onclick="window.location.href = '{{ route('password.reset.magically.login', ['email' => request()->email, 'password' => request()->password]) }}'"
                            class="btn w-100 mt-4 mb-0" style="background-color: #2e5492; color: white;">
                            {{ __('CONTINUE') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-7 col-xl-7 col-lg-7 ">
        <div class="oblique position-absolute top-0 h-100 d-md-none d-lg-block d-none me-0">
            <div class="oblique-image  position-absolute fixed-top  h-100 z-index-0 "
                style="background-image:url('{{ asset('portal/assets/img/image\ 1\ \(1\).png') }}');background-size: contain;background-repeat:no-repeat;">
            </div>
        </div>
    </div>
@endsection

@section('script')
@endsection
