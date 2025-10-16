@extends('admin.layouts.app') 
@section('page_heading', 'Settings') 
@section('content')
<main class="main-content mt-0 px-2">
    <div class="container-fluid py-1">
        <div class="row mb-5">
            <div class="col-lg-3">
                @include('admin.settings.tabs')
            </div>
            <div class="col-lg-9 mt-lg-0 mt-4">
                <div class="card card-body px-0" id="basic-info">
                    <div class="card-header pb-0">
                        <x-validation-error />
                        <div class="row">
                            <div class="col-6">
                                <h5 class="">Account Configuration</h5>
                            </div>
                            <div class="col-6 text-end"></div>
                            <div class="col-6 align-items-center">
                                <div class="col-lg-12 col-sm-8">
                                    <div class="nav-wrapper position-relative end-0">
                                        <ul class="nav nav-pills nav-fill p-1" role="tablist">
                                            <li class="nav-item" role="presentation">
                                                <a class="nav-link mb-0 px-0 py-1 active" data-bs-toggle="tab" href="#payroll_frequency" role="tab" aria-selected="true">
                                                    Personal Information
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link mb-0 px-0 py-1" data-bs-toggle="tab" href="#shifts" role="tab" aria-selected="false">
                                                    Update Password
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body pt-0 px-3">
                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="payroll_frequency" role="tabpanel" aria-labelledby="home-tab">
                                <form id="updateProfileForm" action="{{ route('settings.account_configurtion.update') }}" method="POST" enctype="multipart/form-data">
                                    @csrf 
                                    @method('PUT')
                            
                                    <div class="row">
                                        <div class="col-12 text-end my-3 pe-4">
                                            <a href="javascript:void(0)" id="editprofile" class="text-success">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                        </div>
                            
                                        <div class="col-md-8 px-4">
                                            <div class="row mb-3">
                                                <div class="col-sm-4 fw-bold">Name</div>
                                                <div class="col-sm-8">
                                                    <span class="profileInfo">{{ $user->name ?? 'N/A' }}</span>
                                                    <div class="input-group input-group-outline editProfile d-none">
                                                        <input type="text" class="form-control w-100 rounded" name="name" value="{{ $user->name ?? '' }}" />
                                                    </div>
                                                </div>
                                            </div>
                            
                                            <div class="row mb-3">
                                                <div class="col-sm-4 fw-bold">Email</div>
                                                <div class="col-sm-8">
                                                    <span class="profileInfo">{{ $user->email ?? '' }}</span>
                                                    <div class="input-group input-group-outline editProfile d-none">
                                                        <input type="email" class="form-control w-100 rounded" readonly name="email" value="{{ $user->email ?? '' }}" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                            
                                        <div class="col-md-4 d-flex justify-content-center align-items-center">
                                            <div class="position-relative d-inline-block">
                                                <img id="profilePreview" src="{{ getProfileImage() }}" alt="profile_image"
                                                     class="shadow-sm border border-2"
                                                     style="width: 130px; height: 130px; object-fit: cover; border-radius: 6px;"> <!-- <- square with slightly rounded edges -->
                                        
                                                <!-- Hidden File Input -->
                                                <input type="file" id="profileImageInput" name="profile_image" accept="image/*" class="d-none" />
                                        
                                                <!-- Clickable Edit Icon -->
                                                <a href="javascript:void(0)"
                                                   id="triggerFileSelect"
                                                   class="edit-icon editProfile d-none position-absolute"
                                                   style="bottom: 8px; right: 8px; background: #fff; border-radius: 50%; width: 30px; height: 30px; display: flex; justify-content: center; align-items: center;">
                                                    <i class="fa fa-edit text-success" style="font-size: 14px;"></i>
                                                </a>
                                            </div>
                                        </div>                                        
                            
                                        <div class="col-12 text-end mt-4 pe-4">
                                            <button type="submit" class="btn btn-sm btn-success editProfile d-none border-radius-md green-gradient px-5">
                                                Update
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="tab-pane fade show Shifts px-3 mt-4" id="shifts" role="tabpanel" aria-labelledby="home-tab">
                                <form id="updatePassForm" method="POST" action="{{ route('settings.update') }}" id="password-form">
                                    @csrf

                                    <label class="form-label text-bold mb-0">Current Password</label>
                                    <div class="input-group input-group-outline my-1">
                                        <input type="password" class="form-control w-100 rounded" name="current_password" placeholder="Current Password" required />
                                    </div>

                                    <label class="form-label text-bold mb-0">New Password</label>
                                    <div class="input-group input-group-outline my-1">
                                        <input type="password" class="form-control w-100 rounded" id="new_password" name="new_password" placeholder="New Password" required />
                                    </div>

                                    <label class="form-label text-bold mb-0">Confirm New Password</label>
                                    <div class="input-group input-group-outline my-1">
                                        <input type="password" class="form-control w-100 rounded" id="confirm_password" name="new_password_confirmation" placeholder="Confirm New Password" required />
                                    </div>

                                    <span id="password-error" class="text-danger" style="display: none;">Passwords do not match</span>

                                    <div class="text-end my-3">
                                        <button type="submit" id="submit-btn" class="btn btn-sm btn-success border-radius-md green-gradient px-5">
                                            Update
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection 
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function () {
        $("#editprofile").click(function () {
            $(".editProfile").toggleClass("d-none");
            $(".profileInfo").toggleClass("d-none");
            $(".form-control").focus();
        });
        
        $('#updateProfileForm').validate({
            rules: {
                name: {
                    required: true,
                    minlength: 3,
                    maxlength: 50
                },
                email: {
                    required: true,
                    email: true
                }
            },
            messages: {
                name: {
                    required: "Please enter your name",
                    minlength: "Name must be at least 3 characters long",
                    maxlength: "Name cannot be longer than 50 characters"
                },
                email: {
                    required: "Please enter your email",
                    email: "Please enter a valid email address"
                }
            }
        });

        $('#updatePassForm').validate({
            rules: {
                current_password: {
                    required: true,
                },
                new_password: {
                    required: true,
                    minlength: 8
                },
                new_password_confirmation: {
                    required: true,
                    equalTo: "#new_password"
                }
            },
            messages: {
                current_password: {
                    required: "Please enter your current password",
                },
                new_password: {
                    required: "Please enter a new password",
                    minlength: "Password must be at least 8 characters long"
                },
                new_password_confirmation: {
                    required: "Please confirm your new password",
                    equalTo: "Passwords do not match"
                }
            }
        });
        // Error display
        @if(session('success'))
            Swal.fire({
                title: "Success!",
                text: @json(session('success')),
                icon: "success",
                confirmButtonText: "OK",
            });
        @endif
        @if(session('error'))
            Swal.fire({
                title: "Error!",
                text: @json(session('error')),
                icon: "error",
                confirmButtonText: "OK",
            });
        @endif
    });
</script>
<script>
    document.getElementById('triggerFileSelect').addEventListener('click', function () {
        document.getElementById('profileImageInput').click();
    });

    // Preview selected image
    document.getElementById('profileImageInput').addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById('profilePreview').src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection @push('custom-css')
<style>
    .small-icon {
        font-size: 20px;
        /* Adjust the size as needed */
    }

    .nav-pills .nav-link {
        color: #333;
        /* Default color for non-active tabs */
        background-color: transparent;
        /* Ensure no background color */
        border-bottom: 2px solid transparent;
        /* Invisible underline for non-active tabs */
    }

    .nav-pills .nav-link.active {
        color: #09c063;
        /* Active tab color */
        background-color: transparent;
        box-shadow: none;
        /* Remove background color */
        border-bottom: 3px solid #09c063;
        border-radius: 0%;
        /* Green underline for active tab */
    }

    .form-switch .form-check-input:checked {
        border-color: #09c063;
        background-color: #09c063;
    }

    .bg-greengradient {
        background: #8ac267;
    }

    .avatar {
        position: relative;
    }

    .edit-icon {
        position: absolute;
        bottom: -5px;
        left: -7px;
        background-color: transparent;
        border-radius: 50%;
        padding: 5px;
        background-color: white;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.2);
    }
</style>
@endpush
