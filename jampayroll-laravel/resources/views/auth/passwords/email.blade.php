@extends('admin.layouts.app-auth') @section('content')
<main class="main-content mt-0">
    <div class="page-header align-items-start min-vh-70 m-3 border-radius-xl">
        <div class="container ms-6 w-100">
            <div class="row px-4">
                <div class="col-lg-1"></div>
                <div class="col-lg-5 col-md-12 mx-auto">
                    <div class="card z-index-0 my-auto shadow">
                        <div class="card-header text-center">
                            <img class="mb-5 mt-2" width="95" height="80" src="{{asset('assets/img/forgotpass.png')}}" alt="" />
                            <h5>Forgot Your Password?</h5>
                            <p>Please enter your email address. You will recieve a link to create password via Email</p>
                        </div>
                        <div class="card-body">
                            @if (session('status'))
                            <div class="alert alert-success">{{ session('status') }}</div>
                            @endif
                            <form id="password_email" method="POST" action="{{ route('password.email') }}">
                                @csrf
                                <div class="input-group input-group-outline border-top rounded">
                                    <span class="input-group-text px-3 text-grey"><i class="far fa-envelope"></i></span>
                                    <input
                                        placeholder="Email"
                                        type="email"
                                        name="email"
                                        class="form-control w-100 rounded input-padding @error('email') border-danger @enderror"
                                        value="{{ old('email') }}"
                                        required
                                        autocomplete="email"
                                        autofocus
                                    />
                                </div>
                                @error('email')
                                <span class="error">{{ $message }}</span>
                                @enderror
                                <div class="text-center">
                                    <button type="submit" class="btn text-white btn-md w-60 mt-4 mb-0 green-gradient">Reset Password</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection @push('custom-css')
<style>
    .grey-background-auth {
        background-color: #f5f5f5 !important;
    }

    .input-group .input-group-text {
        position: absolute;
        padding: 0.65rem 0 0 0.35rem !important;
        left: 0;
        border-left: 0 !important;
        border-top: 0 !important;
    }

    .input-group.input-group-outline .form-control.input-padding {
        padding: 0.55rem 1.55rem !important;
    }
</style>
@endpush @section('scripts')
<script>
    $(document).ready(function () {
        $("#password_email").validate({
            rules: {
                email: {
                    required: true,
                    email: true,
                },
            },
            messages: {
                email: {
                    required: "Please enter your email address",
                    email: "Please enter a valid email address",
                },
            },
        });
    });
</script>
@endsection
