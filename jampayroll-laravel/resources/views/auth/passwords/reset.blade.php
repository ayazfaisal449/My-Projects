@extends('admin.layouts.app-auth') @section('content')
<main class="main-content mt-0">
    <div class="page-header align-items-start min-vh-70 m-3 border-radius-xl">
        <div class="container ms-6 w-100">
            <div class="row">
                <div class="col-lg-1"></div>
                <div class="col-lg-4 col-md-12 mx-auto">
                    <div class="card z-index-0 my-auto shadow">
                        <div class="card-header text-center">
                            <img class="mb-5" width="130" height="50" src="{{asset('assets/img/reqss.png')}}" alt="" />
                            <h5>Request sent successfully!</h5>
                            <p>Reset your Password.</p>
                        </div>
                        <div class="card-body">
                            <form id="password_update" method="POST" action="{{ route('password.update') }}">
                                @csrf
                                <input type="hidden" name="token" value="{{ $token }}" />
                                <input id="email" type="hidden" name="email" value="{{ $email ?? old('email') }}" />

                                @if (session('status'))
                                <div class="alert alert-success" role="alert">
                                    {{ session('status') }}
                                </div>
                                @endif
                                <!-- New Password Input -->
                                <div class="password-container">
                                    <div class="pass-input-group error_password">
                                        <span class="pass-input-group-text">
                                            <i class="fa fa-lock" aria-hidden="true"></i>
                                        </span>
                                        <input type="password" id="password" class="pass-form-control w-100 rounded @error('password') is-invalid @enderror" placeholder="New Password" name="password" required autocomplete="new-password" />
                                        <span class="pass-input-group-text border-0" onclick="togglePasswordVisibility('password', this, 'passwordIcon')">
                                            <i id="passwordIcon" class="fa fa-eye-slash" aria-hidden="true"></i>
                                        </span>
                                    </div>
                                    @error('password')
                                      <span class="error">{{ $message }}</span>
                                    @enderror @error('token')
                                      <span class="error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Confirm Password Input -->
                                <div class="password-container border border-radius-md error_password">
                                    <div class="input-group">
                                        <span class="pass-input-group-text">
                                            <i class="fa fa-lock" aria-hidden="true"></i>
                                        </span>
                                        <input type="password" id="password_confirmation" class="pass-form-control w-100 rounded" name="password_confirmation" required autocomplete="new-password" placeholder="Confirm Password" />
                                        <span class="pass-input-group-text border-0" onclick="togglePasswordVisibility('password_confirmation', this,'passwordConfirmIcon')">
                                            <i id="passwordConfirmIcon" class="fa fa-eye-slash" aria-hidden="true"></i>
                                        </span>
                                    </div>
                                </div>

                                <div class="text-center">
                                    <button type="submit" class="btn text-white btn-md w-70 mt-4 mb-0 green-gradient">Reset Password</button>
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

    .password-container {
        position: relative;
        width: 100%;
        margin-bottom: 15px;
    }

    .pass-input-group {
        display: flex;
        align-items: center;
        border: 1px solid #ced4da;
        border-radius: 4px;
        overflow: hidden;
    }

    .pass-form-control {
        border: none;
        padding: 10px;
        flex: 1;
        outline: none;
    }

    .pass-input-group-text {
        background-color: #fff;
        border-left: 1px solid #ced4da;
        cursor: pointer;
        padding: 10px;
        display: flex;
        align-items: center;
    }

    .pass-input-group-text:first-child {
        border-left: none;
    }

    .pass-input-group-text i {
        font-size: 16px;
        color: #777;
    }
</style>
@endpush @section('scripts')
<script>
    function togglePasswordVisibility(fieldId, iconWrapper, iconId) {
        const input = document.getElementById(fieldId);
        const icon = document.getElementById(iconId); // Use iconId to select the icon directly

        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove("fa-eye-slash");
            icon.classList.add("fa-eye");
        } else {
            input.type = "password";
            icon.classList.remove("fa-eye");
            icon.classList.add("fa-eye-slash");
        }
    }

    $(document).ready(function () {
        $("#password_update").validate({
            rules: {
                password: {
                    required: true,
                    minlength: 8,
                },
                password_confirmation: {
                    required: true,
                    equalTo: "#password",
                },
            },
            messages: {
                password: {
                    required: "Please enter a password",
                    minlength: "Password must be at least 8 characters long",
                },
                password_confirmation: {
                    required: "Please confirm your password",
                    equalTo: "Passwords do not match",
                },
            },
            errorPlacement: function (error, element) {
                error.insertAfter(element.closest(".error_password"));
            },
        });
    });
</script>
@endsection
