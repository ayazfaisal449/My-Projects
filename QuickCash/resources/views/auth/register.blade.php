@extends('layouts.auth.master')
@section('title')
    Register
@endsection
@section('type')
    Client
@endsection
@section('style')
    <style>
        .form-step {
            display: none;
        }

        .form-step.active {
            display: block;
        }
    </style>
@endsection
@section('content')
    <div class=" col-md-6 align-items-center d-none d-md-flex">
        <div class="  my-auto border-radius-md" style="height: 96vh;width: 50vw;background-color: #eff6fb; ">
            <div class="my-8">
                <img src="{{ asset('portal/assets/images/signup-illusteration.png') }}" class="img-fluid  mx-5 w-80" />
            </div>

        </div>
    </div>
    <div class="col-12 col-md-6 px-5 align-items-center" style="height: 100vh;">
        <form id="registrationForm" method="POST" action="{{ route('register') }}" class="mt-6">
            @csrf
            <h4 class="font-weight-bolder" style="font-size: 44px">
                Sign Up
            </h4>
            <p>Already have an account? <a href="{{ route('login') }}" class="ms-1 font-weight-bold"
                    style="color: #0000EE; text-decoration: underline;">Sign In</a>
            </p>

            <!-- Step 1: Personal Information -->
            <div class="form-step active" id="step1">
                <h6>Personal Information</h6>
                <div class="row">
                    <div class="col-12 col-md-6">
                        <label class="form-label mb-1 opacity-9" style="font-size: 15;">First Name</label>
                        <div class="mb-3">
                            <input type="text" name="first_name" class="form-control form-control-lg" placeholder="John"
                                value="{{ old('first_name') }}" required autocomplete="given-name"
                                style="background-color: #f0f0f021;" />
                            @error('first_name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label mb-1 opacity-9" style="font-size: 15;">Last Name</label>
                        <div class="mb-3">
                            <input type="text" name="last_name" class="form-control form-control-lg" placeholder="Doe"
                                value="{{ old('last_name') }}" required autocomplete="family-name"
                                style="background-color: #f0f0f021;" />
                            @error('last_name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-md-6">
                        <label class="form-label mb-1 opacity-9" style="font-size: 15;">Email</label>
                        <div class="mb-3">
                            <input type="email" name="email" class="form-control form-control-lg"
                                placeholder="john@gmail.com" value="{{ old('email') }}" required autocomplete="email"
                                style="background-color: #f0f0f021;" />
                            @error('email')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label mb-1 opacity-9" style="font-size: 15;">Contact no</label>
                        <div class="mb-3">
                            <input type="tel" name="phone" class="form-control form-control-lg"
                                placeholder="1234567890" value="{{ old('phone') }}" autocomplete="tel"
                                style="background-color: #f0f0f021;" />
                            @error('phone')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
                <h6 class="mt-3">Account Information</h6>
                <div class="row">
                    <div class="col-12 col-md-12">
                        <label class="form-label mb-1 opacity-9" style="font-size: 15;">Username</label>
                        <div class="mb-3">
                            <input type="text" name="username" class="form-control form-control-lg" placeholder="John123"
                                value="{{ old('username') }}" autocomplete="username"
                                style="background-color: #f0f0f021;" />
                            @error('username')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-md-6">
                        <label class="form-label mb-1 opacity-9" style="font-size: 15;">Password</label>
                        <div class="mb-3">
                            <div class="mb-3 position-relative">
                                <input type="password" name="password" id="password" class="form-control form-control-lg"
                                    placeholder="Password" required autocomplete="new-password"
                                    style="background-color: #f0f0f021" />
                                <span class="toggle-password position-absolute"
                                    style="top: 50%; right: 15px; transform: translateY(-50%); cursor: pointer;"
                                    onclick="togglePasswordVisibility('password', this)">
                                    <i class="fas fa-eye"></i>
                                </span>
                                @error('password')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label mb-1 opacity-9" style="font-size: 15;">Confirm Password</label>
                        <div class="mb-3">
                            <div class="mb-3 position-relative">
                                <input type="password" name="password_confirmation" id="confirm-password"
                                    class="form-control form-control-lg" placeholder="Confirm Password" required
                                    autocomplete="new-password" style="background-color: #f0f0f021" />
                                <span class="toggle-password position-absolute"
                                    style="top: 50%; right: 15px; transform: translateY(-50%); cursor: pointer;"
                                    onclick="togglePasswordVisibility('confirm-password', this)">
                                    <i class="fas fa-eye"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="text-end mt-4">
                    <button type="button" class="btn btn-lg mt-4 mb-0 btn-info" onclick="nextStep()">
                        Next
                    </button>
                </div>
            </div>

            <!-- Step 2: Business Information -->
            <div class="form-step" id="step2">
                <h6>Business Information</h6>
                <div class="row">
                    <div class="col-12 col-md-6">
                        <label class="form-label mb-1 opacity-9" style="font-size: 15;">Business Name</label>
                        <div class="mb-3">
                            <input type="text" name="business_name" class="form-control form-control-lg"
                                placeholder="Enter" value="{{ old('business_name') }}"
                                style="background-color: #f0f0f021;" />
                            @error('business_name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label mb-1 opacity-9" style="font-size: 15;">Type of Business</label>
                        <div class="mb-3">
                            <input type="text" name="business_type" class="form-control form-control-lg"
                                placeholder="Enter" value="{{ old('business_type') }}"
                                style="background-color: #f0f0f021;" />
                            @error('business_type')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <h6 class="mt-3">Address Information</h6>
                <div class="row">
                    <div class="col-12 col-md-12">
                        <label class="form-label mb-1 opacity-9" style="font-size: 15;">Address</label>
                        <div class="mb-3">
                            <input type="text" name="address" class="form-control form-control-lg"
                                placeholder="Enter" value="{{ old('address') }}" style="background-color: #f0f0f021;" />
                            @error('address')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label mb-1 opacity-9" style="font-size: 15;">City</label>
                        <div class="mb-3">
                            <input type="text" name="city" class="form-control form-control-lg"
                                placeholder="Enter" value="{{ old('city') }}" style="background-color: #f0f0f021;" />
                            @error('city')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label mb-1 opacity-9" style="font-size: 15;">Country</label>
                        <div class="mb-3">
                            <input type="text" name="country" class="form-control form-control-lg"
                                placeholder="Enter" value="{{ old('country') }}" style="background-color: #f0f0f021;" />
                            @error('country')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label mb-1 opacity-9" style="font-size: 15;">State</label>
                        <div class="mb-3">
                            <input type="text" name="state" class="form-control form-control-lg"
                                placeholder="Enter" value="{{ old('state') }}" style="background-color: #f0f0f021;" />
                            @error('state')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label mb-1 opacity-9" style="font-size: 15;">Zipcode</label>
                        <div class="mb-3">
                            <input type="text" name="zip_code" class="form-control form-control-lg"
                                placeholder="Enter" value="{{ old('zip_code') }}"
                                style="background-color: #f0f0f021;" />
                            @error('zip_code')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <button type="button" class="btn btn-lg text-white mt-4 mb-0"
                        style="background: transparent linear-gradient(90deg, #D1D1D6 0%, #818189 100%) 0% 0% no-repeat padding-box;"
                        onclick="prevStep()">
                        Prev
                    </button>
                    <button type="submit" class="btn btn-lg mt-4 mb-0 btn-info">
                        Sign Up
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection

@section('script')
    <script>
        function nextStep() {
            // Simple validation for step 1
            const step1Inputs = document.querySelectorAll('#step1 input[required]');
            let isValid = true;

            step1Inputs.forEach(input => {
                if (!input.value.trim()) {
                    isValid = false;
                    input.classList.add('is-invalid');
                } else {
                    input.classList.remove('is-invalid');
                }
            });

            // Check if passwords match
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm-password').value;

            if (password !== confirmPassword) {
                isValid = false;
                alert('Passwords do not match!');
                document.getElementById('password').classList.add('is-invalid');
                document.getElementById('confirm-password').classList.add('is-invalid');
            }

            if (isValid) {
                document.getElementById('step1').classList.remove('active');
                document.getElementById('step2').classList.add('active');
            }
        }

        function prevStep() {
            document.getElementById('step2').classList.remove('active');
            document.getElementById('step1').classList.add('active');
        }
    </script>
@endsection
