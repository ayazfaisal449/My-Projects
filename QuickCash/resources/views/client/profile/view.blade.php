@extends('layouts.portal.master')
@section('title')
    Seetings
@endsection
@section('type')
    Client
@endsection
@section('style')
    <style>
        @media (min-width: 768px) {
            .col-md-2 {
                flex: 0 0 auto;
                width: 10.666667%;
            }
        }

        .avatar-initials {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background-color: #f0f0f0;
            font-size: 32px;
            color: #333;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            text-transform: uppercase;
            border: 1px solid #ccc;
            overflow: hidden;
            background-size: cover;
            background-position: center;
        }


        .avatar-edit {
            position: relative;
            right: 0;
            bottom: 0;
            /* background-color: #fff; */
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            z-index: 1;
            align-items: center;
            justify-content: center;
            /* border: 2px solid #ddd; */
            cursor: pointer;
        }

        .avatar-profile {
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            border-radius: 50rem;
            height: 90px;
            width: 90px;
            transition: all .2s ease-in-out;
        }

        .avatar-edit input {
            display: none;
        }

        .avatar-edit label {
            display: inline-block;
            width: 150%;
            height: 150%;
            margin-left: 120px;
            margin-top: -20px;
            position: absolute;
            z-index: 1;
            cursor: pointer;
            background: url("{{ asset('portal/assets/images/camera-icon.png') }}") center center no-repeat;
            background-size: 150%;
        }

        .tab-btn.active {
            background-color: #F88B37 !important;
            color: white !important;
            border-radius: 10px !important;
        }
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/order-grey-icon.png') }}" alt="settings Icon" />
            </li>
            <li class="breadcrumb-item text-dark ">Settings</li>
        </ol>

    </nav>
@endsection
@section('content')
    <div class="container-fluid pb-5">
        <div class="card p-3">
            <div class="row">
                <div class="col-12">
                    <!-- Tab Navigation -->
                    <div style="
            background-color: #f5f5f5;
            border-radius: 10px;
            width: fit-content;
          "
                        class="col-12 d-flex flex-wrap p-2">
                        <button class="btn mb-0 tab-btn active" data-tab="profile"
                            style="background-color: transparent; box-shadow: none">
                            Update Profile
                        </button>
                        <button class="btn mb-0 tab-btn" data-tab="password"
                            style="background-color: transparent; box-shadow: none">
                            Update Password
                        </button>
                        <button class="btn mb-0 tab-btn" data-tab="payment"
                            style="background-color: transparent; box-shadow: none">
                            Payment Setup
                        </button>
                    </div>
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if (session('warning'))
                        <div class="alert alert-warning text-center py-2 px-4">
                            {{ session('warning') }}
                        </div>
                    @endif
                    <!-- Profile Tab Content -->
                    <div class="tab-content active" data-tab-content="profile">
                        <div style="border: 1px solid #afafaf; border-radius: 8px" class="p-3 mt-3">
                            <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">
                                <div class="d-flex gap-2 align-items-center">
                                    <div class="avatar-upload my-auto">
                                        <span id="profile-image-hide">
                                            <div class="avatar-preview">
                                                <img src="{{ $user->getUserPic() }}" id="avatarImage"
                                                    class="avatar-profile profile-image-show" alt="Avatar Preview" />
                                            </div>
                                            <div class="avatar-edit">
                                                <input type="file" id="imageUpload"
                                                    data-action-url="{{ route('client.profile.update.image') }}">
                                                <label for="imageUpload">
                                                </label>
                                            </div>
                                        </span>
                                        <div id="profileImage-loader" class="d-none">
                                            <span class="spinner-border spinner-border-md" role="status"
                                                aria-hidden="true"></span>
                                        </div>
                                    </div>

                                    <div>
                                        <h6 class="mb-0">{{ $user?->first_name }} {{ $user?->last_name }}</h6>
                                        <p class="mb-0">Client</p>
                                    </div>
                                </div>
                                <img src="{{ asset('portal/assets/images/edit-icon.png') }}" alt=""
                                    class="custom-edit-user-data cursor-pointer edit-toggle" />
                            </div>
                        </div>

                        <!-- View Mode -->
                        <div class="view-mode p-3 mt-3 pb-5 mb-8" style="border: 1px solid #afafaf; border-radius: 8px">
                            <div class="container-fluid px-0">
                                <div class="row">
                                    <div class="col-12 col-md-2">
                                        <h6 class="mb-3">Name</h6>
                                    </div>
                                    <div class="col-12 col-md-5">
                                        <p class="mb-3">{{ $user?->first_name }} {{ $user?->last_name }}</p>
                                    </div>
                                    <div class="col-12 col-md-2">
                                        <h6 class="mb-3">Email</h6>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <p class="mb-3">{{ $user?->email }}</p>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-12 col-md-2">
                                        <h6 class="mb-3">Contact no</h6>
                                    </div>
                                    <div class="col-12 col-md-5">
                                        <p class="mb-3">{{ $user?->phone }}</p>
                                    </div>
                                    <div class="col-12 col-md-2">
                                        <h6 class="mb-0">City</h6>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <p class="mb-3">{{ $user?->businessInformation?->city }}</p>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-12 col-md-2">
                                        <h6 class="mb-3">State</h6>
                                    </div>
                                    <div class="col-12 col-md-5">
                                        <p class="mb-3">{{ $user?->businessInformation?->state }}</p>
                                    </div>
                                    <div class="col-12 col-md-2">
                                        <h6 class="mb-3">Country</h6>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <p class="mb-3">{{ $user?->businessInformation?->country }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Edit Mode -->
                        <div class="edit-mode" style="display: none">
                            <form method="POST" action="{{ route('client.profile.update') }}">
                                @csrf


                                <div style="border: 1px solid #afafaf; border-radius: 8px" class="p-3 mt-3">
                                    <div class="row">
                                        <div class="col-12 col-md-1">
                                            <label class="form-label mb-1 opacity-9">Name</label>
                                        </div>
                                        <div class="col-12 col-md-5">
                                            <input type="text" name="name" class="form-control"
                                                value="{{ old('name', auth()->user()->first_name . ' ' . auth()->user()->last_name) }}"
                                                placeholder="John Doe" style="background-color: #f0f0f021" />
                                            @error('name')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="col-12 col-md-1">
                                            <label class="form-label mb-1 opacity-9">Email</label>
                                        </div>
                                        <div class="col-12 col-md-5">
                                            <input type="text" name="email" class="form-control"
                                                value="{{ old('email', auth()->user()->email) }}"
                                                placeholder="john@gmail.com" style="background-color: #f0f0f021" />
                                            @error('email')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-12 col-md-1">
                                            <label class="form-label mb-1 opacity-9">Contact no</label>
                                        </div>
                                        <div class="col-12 col-md-5">
                                            <input type="text" name="phone" class="form-control"
                                                value="{{ old('phone', auth()->user()->phone) }}"
                                                placeholder="123 456 7890" style="background-color: #f0f0f021" />
                                            @error('phone')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="col-12 col-md-1">
                                            <label class="form-label mb-1 opacity-9">City</label>
                                        </div>
                                        <div class="col-12 col-md-5">
                                            <input type="text" name="city" class="form-control"
                                                value="{{ old('city', auth()->user()->businessInformation?->city) }}"
                                                placeholder="New York" style="background-color: #f0f0f021" />
                                            @error('city')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-12 col-md-1">
                                            <label class="form-label mb-1 opacity-9">State</label>
                                        </div>
                                        <div class="col-12 col-md-5">
                                            <input type="text" name="state" class="form-control"
                                                value="{{ old('state', auth()->user()->businessInformation?->state) }}"
                                                placeholder="California" style="background-color: #f0f0f021" />
                                            @error('state')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="col-12 col-md-1">
                                            <label class="form-label mb-1 opacity-9">Country</label>
                                        </div>
                                        <div class="col-12 col-md-5">
                                            <input type="text" name="country" class="form-control"
                                                value="{{ old('country', auth()->user()->businessInformation?->country) }}"
                                                placeholder="United States" style="background-color: #f0f0f021"
                                                required />
                                            @error('country')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end my-4">
                                    <div class="">
                                        <button type="submit" class="btn btn-lg btn-info save-profile-btn">
                                            Save Changes
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Password Tab Content -->
                    <div class="tab-content" data-tab-content="password" style="display:none;">
                        <form method="POST" action="{{ route('client.profile.change.password') }}">
                            @csrf
                            <div style="border: 1px solid #afafaf; border-radius: 8px" class="p-3 mt-3">
                                <div class="container-fluid px-0">
                                    <!-- Current Password -->
                                    <div class="row">
                                        <div class="col-12 col-md-2">
                                            <label for="current_password" class="form-label mb-1 opacity-9">Current
                                                Password</label>
                                        </div>
                                        <div class="col-12 col-md-10">
                                            <div class="mb-3 position-relative">
                                                <input type="password" name="current_password"
                                                    class="form-control form-control-lg @error('current_password') is-invalid @enderror"
                                                    id="current_password" placeholder="Current password"
                                                    aria-label="Current password" style="background-color: #f0f0f021" />
                                                <span class="toggle-password position-absolute"
                                                    style="top: 50%; right: 15px; transform: translateY(-50%); cursor: pointer;"
                                                    onclick="togglePasswordVisibility('current_password', this)">
                                                    <i class="fas fa-eye"></i>
                                                </span>
                                                @error('current_password')
                                                    <div class="invalid-feedback d-block">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <!-- New Password -->
                                    <div class="row mt-3">
                                        <div class="col-12 col-md-2">
                                            <label for="password" class="form-label mb-1 opacity-9">New Password</label>
                                        </div>
                                        <div class="col-12 col-md-10">
                                            <div class="mb-3 position-relative">
                                                <input type="password" name="password"
                                                    class="form-control form-control-lg @error('password') is-invalid @enderror"
                                                    id="password" placeholder="New password" aria-label="New password"
                                                    style="background-color: #f0f0f021" />
                                                <span class="toggle-password position-absolute"
                                                    style="top: 50%; right: 15px; transform: translateY(-50%); cursor: pointer;"
                                                    onclick="togglePasswordVisibility('password', this)">
                                                    <i class="fas fa-eye"></i>
                                                </span>
                                                @error('password')
                                                    <div class="invalid-feedback d-block">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Confirm New Password -->
                                    <div class="row mt-3">
                                        <div class="col-12 col-md-2">
                                            <label for="password_confirmation" class="form-label mb-1 opacity-9">Confirm
                                                New Password</label>
                                        </div>
                                        <div class="col-12 col-md-10">
                                            <div class="mb-3 position-relative">
                                                <input type="password" name="password_confirmation"
                                                    class="form-control form-control-lg" id="password_confirmation"
                                                    placeholder="Confirm New password" aria-label="Confirm New password"
                                                    style="background-color: #f0f0f021" />
                                                <span class="toggle-password position-absolute"
                                                    style="top: 50%; right: 15px; transform: translateY(-50%); cursor: pointer;"
                                                    onclick="togglePasswordVisibility('password_confirmation', this)">
                                                    <i class="fas fa-eye"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-5">
                                <h6>Password requirements</h6>
                                <p>Please follow this guide for a strong password:</p>
                                <div>
                                    <p class="mb-0 text-sm @error('password') text-danger @enderror">One special
                                        characters.</p>
                                    <p class="mb-0 text-sm @error('password') text-danger @enderror">Min 6 characters.</p>
                                    <p class="mb-0 text-sm @error('password') text-danger @enderror">One number (2 are
                                        recommended).</p>
                                    <p class="mb-0 text-sm">Change it often</p>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end mt-3">
                                <button type="submit" class="btn btn-lg btn-info save-password-btn">
                                    Save Changes
                                </button>
                            </div>
                        </form>
                    </div>


                    <!-- Payment Setup Tab Content -->
                    <div class="tab-content" data-tab-content="payment" style="display:none;">
                        <div style="border: 1px solid #afafaf; border-radius: 8px" class="p-3 mt-3">
                            <h5>Payment Account Setup</h5>

                            @if ($stripeAccount && $stripeAccount->charges_enabled)
                                <div class="success">
                                    <p>Your Stripe account is connected and ready to receive payments!</p>
                                    <p>Account ID: {{ $stripeAccount->account_id }}</p>
                                </div>
                            @else
                                <div id="stripe-setup-container">
                                    <p>To receive payments, you need to connect your Stripe account. This process will:</p>
                                    <ul>
                                        <li>Create a Stripe Express account for you</li>
                                        <li>Allow us to transfer funds directly to your bank account</li>
                                        <li>Take about 5 minutes to complete</li>
                                    </ul>

                                    <a href="{{ route('client.profile.payment.connect') }}" id="setup-stripe-button"
                                        class="btn btn-info">
                                        <i class="fas fa-plug me-2"></i> Connect Stripe Account
                                    </a>

                                    @if ($stripeAccount && !$stripeAccount->charges_enabled)
                                        <div class="alert alert-warning mt-3">
                                            <p>Your account setup is incomplete. Please complete the onboarding process with
                                                Stripe.</p>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>







                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        // Update tab initialization
        document.addEventListener("DOMContentLoaded", function() {
            // Tab functionality
            const tabButtons = document.querySelectorAll(".tab-btn");
            const tabContents = document.querySelectorAll("[data-tab-content]");

            // Activate tab from URL parameter
            const urlParams = new URLSearchParams(window.location.search);
            const activeTabParam = urlParams.get('tab');

            tabButtons.forEach((button) => {
                const tabId = button.getAttribute("data-tab");

                // Check if this tab should be active
                if (activeTabParam === tabId || "{{ $activeTab ?? '' }}" === tabId) {
                    button.classList.add("active");
                    document.querySelector(`[data-tab-content="${tabId}"]`).style.display = "block";
                } else {
                    if (button.classList.contains("active")) {
                        button.classList.remove("active");
                    }
                }

                button.addEventListener("click", function() {
                    const tabId = this.getAttribute("data-tab");

                    // Update active state of buttons
                    tabButtons.forEach((btn) => btn.classList.remove("active"));
                    this.classList.add("active");

                    // Show/hide tab contents
                    tabContents.forEach((content) => {
                        if (content.getAttribute("data-tab-content") === tabId) {
                            content.style.display = "block";
                        } else {
                            content.style.display = "none";
                        }
                    });
                });
            });
        });
    </script>

    <script>
        const editToggle = document.querySelector('.edit-toggle');
        const viewMode = document.querySelector('.view-mode');
        const editMode = document.querySelector('.edit-mode');

        if (editToggle && viewMode && editMode) {
            editToggle.addEventListener('click', function() {
                // Toggle between view and edit modes
                if (viewMode.style.display === 'none') {
                    viewMode.style.display = 'block';
                    editMode.style.display = 'none';
                } else {
                    viewMode.style.display = 'none';
                    editMode.style.display = 'block';
                }
            });
        }


        $(document).on('change', '#imageUpload', function(e) {
            let actionType = 'post';
            let file_data = new FormData();
            let file = $(this)[0].files[0];
            file_data.append('profile_picture', file);
            file_data.append("_token", '{{ csrf_token() }}');

            let loaderId = 'profileImage-loader';
            let hideDataId = 'profile-image-hide';
            let showDataClass = 'profile-image-show';
            let actionURL = $(this).attr('data-action-url');
            let processData = file_data;

            uploadFile(actionURL, actionType, processData, loaderId, hideDataId, showDataClass);
        });



        // document.getElementById('setup-stripe-button').addEventListener('click', function() {
        //     const loader = document.getElementById('stripe-loader');
        //     const container = document.getElementById('stripe-setup-container');

        //     loader.classList.remove('d-none');
        //     container.classList.add('d-none');

        //     window.location.href = "{{ route('client.profile.payment.connect') }}";
        // });
    </script>
    @if (session('active_tab') === 'profile')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Automatically show edit mode if coming back with validation errors
                const viewMode = document.querySelector('.view-mode');
                const editMode = document.querySelector('.edit-mode');

                if (viewMode && editMode) {
                    viewMode.style.display = 'none';
                    editMode.style.display = 'block';
                }
            });
        </script>
    @endif
    @if (session('active_tab') === 'change_password')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Hide all tab contents
                document.querySelectorAll('[data-tab-content]').forEach(tab => {
                    tab.style.display = 'none';
                });
                // Show password tab
                document.querySelector('[data-tab-content="password"]').style.display = 'block';
            });
        </script>
    @endif
@endsection
