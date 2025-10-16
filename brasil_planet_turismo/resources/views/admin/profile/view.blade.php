@extends('layout.portal.master')
@section('title')
    Settings
@endsection
@section('type')
    Admin
@endsection
@section('page')
    Settings
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/settings-grey-icon.png') }}" alt="Settings Icon" class="mx-1" />
            </li>
            <li class="breadcrumb-item text-dark mt-1"><a class="opacity-5 text-dark" href="{{ route('admin.profile.view') }}?tab=update-profile">Settings</a></li>
        </ol>
        <h6 class="mt-0">Settings</h6>
    </nav>
@endsection
@section('style')
    <style>
        .tab-link-update {
            background-color: white;
            color: #67748e;
            box-shadow: none;
        }

        .tab-link-update.active {
            background-color: #2e5492 !important;
            color: white !important;
        }

        .avatar-edit {
            position: relative;
            right: 0;
            bottom: 0;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            z-index: 1;
            align-items: center;
            justify-content: center;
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
            margin-left: 140px;
            margin-top: -15px;
            position: absolute;
            z-index: 1;
            cursor: pointer;
            background: url("{{ asset('portal/assets/images/camera.png') }}") center center no-repeat;
            background-size: 128%;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid py-4">
        <div id="profile-tab-wrapper" role="tablist" style="background-color: white; padding: 16px; border-radius: 8px; display: inline;">
            <button data-tab="update-profile" class="btn btn-sm mb-0 text-capitalize tab-link-update {{ request('tab') == 'update-profile' ? 'active' : '' }}" id="update-profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button"
                role="tab" aria-selected="{{ request('tab') == 'update-profile' ? 'true' : 'false' }}">
                Update Profile
            </button>

            <button data-tab="update-password" class="btn btn-sm mb-0 text-capitalize tab-link-update {{ request('tab') == 'update-password' ? 'active' : '' }}" id="update-password-tab" data-bs-toggle="tab" data-bs-target="#password" type="button"
                role="tab" aria-selected="{{ request('tab') == 'update-password' ? 'true' : 'false' }}">
                Update Password
            </button>

            <button data-tab="update-staff-members" class="btn btn-sm mb-0 text-capitalize tab-link-update {{ request('tab') == 'update-staff-members' ? 'active' : '' }}" id="update-staff-members-tab" data-bs-toggle="tab" data-bs-target="#staff"
                type="button" role="tab" aria-selected="{{ request('tab') == 'update-staff-members' ? 'true' : 'false' }}">
                Staff Members
            </button>

            <button data-tab="itineraries" class="btn btn-sm mb-0 text-capitalize tab-link-update {{ request('tab') == 'itineraries' ? 'active' : '' }}" id="itineraries-tab" data-bs-toggle="tab" data-bs-target="#itineraries"
                type="button" role="tab" aria-selected="{{ request('tab') == 'itineraries' ? 'true' : 'false' }}">
                Itineraries
            </button>

            <button data-tab="how-know-about-us" class="btn btn-sm mb-0 text-capitalize tab-link-update {{ request('tab') == 'how-know-about-us' ? 'active' : '' }}" id="how-know-about-us-tab" data-bs-toggle="tab" data-bs-target="#how-know-about-us"
                type="button" role="tab" aria-selected="{{ request('tab') == 'how-know-about-us' ? 'true' : 'false' }}">
                How You Hear From Us
            </button>
        </div>

        <div class="tab-content" id="profileContent">
            <div class="tab-pane fade {{ request('tab') == 'update-profile' ? 'show active' : '' }}" id="profile" role="tabpanel" aria-labelledby="update-profile-tab">
                <div class="card mt-4">
                    <div class="card-body">
                        <div style="border: 1px solid #afafaf; border-radius: 16px; padding: 24px; ">
                            <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">
                                <div class="d-flex gap-3 align-items-center">
                                    <div class="avatar-upload my-auto">
                                        <span id="profile-image-hide">
                                            <div class="avatar-preview">
                                                <img src="{{ $user->getUserPic() }}" class="avatar-profile profile-image-show" alt="Avatar Preview" />
                                            </div>
                                            <div class="avatar-edit mt-n3" id="cameraIcon">
                                                <input type="file" id="imageUpload" data-action-url="{{ route('admin.setting.update.profile.image') }}">
                                                <label for="imageUpload"></label>
                                            </div>
                                        </span>
                                        <div id="profileImage-loader" class="d-none">
                                            <span class="spinner-border spinner-border-md" role="status" aria-hidden="true"></span>
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">{{ $user->name }}</h6>
                                        <p class="mb-0">{{ $user->type }}</p>
                                    </div>
                                </div>
                                <img src="{{ asset('portal/assets/images/edit-green-icon.png') }}" alt="Edit Profile" class="edit-icon" style="cursor: pointer;" />
                            </div>
                        </div>

                        <div class="mt-3" style="border: 1px solid #afafaf; border-radius: 16px; padding: 24px; ">
                            <h6 class="mb-3">Update Profile</h6>

                            <div id="divOne" class="container-fluid px-0 custom-data-profile">
                                <div class="row">
                                    <div class="col-12 col-md-4">
                                        <p class="mb-0">Name</p>
                                        <h6 class="mb-0">{{ $user->name ?? 'n/a' }}</h6>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <p class="mb-0">Email</p>
                                        <h6 class="mb-0">{{ $user->email ?? 'n/a' }}</h6>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <p class="mb-0">Contact no</p>
                                        <h6 class="mb-0">{{ $user->contact_no ?? 'n/a' }}</h6>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-12 col-md-4">
                                        <p class="mb-0">State</p>
                                        <h6 class="mb-0">{{ $user->state->name ?? 'n/a' }}</h6>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <p class="mb-0">City</p>
                                        <h6 class="mb-0">{{ $user->city->name ?? 'n/a' }}</h6>
                                    </div>
                                </div>
                            </div>

                            <div id="divTwo" class="container-fluid px-0 custom-edit-profile" style="display: none;">
                                <form id="saveProfileInfo-form">
                                    @csrf
                                    <div class="row">
                                        <div class="col-12 col-md-4">
                                            <label for="name" class="mb-0">Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="name" placeholder="Name" value="{{ $user->name ?? '' }}">
                                            @error('email')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <label for="email" class="mb-0">Email <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="email" placeholder="Email" value="{{ $user->email ?? '' }}">
                                            @error('email')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <label for="contact_no" class="mb-0">Contact No. <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="contact_no" placeholder="Contact no" value="{{ $user->contact_no ?? '' }}">

                                        </div>
                                        <div class="col-12 col-md-4 mt-3">
                                            <label for="state" class="mb-0">State <span class="text-danger">*</span></label>
                                            <select id="state" name="state_id" class="form-control">
                                                <option value="">Select a state</option>
                                                @foreach ($states as $state)
                                                    <option value="{{ Crypt::encrypt($state->id) }}" {{ $state->id == $user->state_id ? 'selected' : '' }}>{{ $state->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('state_id')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                        <div class="col-12 col-md-4 mt-3">
                                            <label for="city_id" class="mb-0">City <span class="text-danger">*</span></label>
                                            <select id="city_id" name="city_id" class="form-control" disabled>
                                                <option value="">Select a city</option>
                                            </select>
                                            @error('city_id')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="justify-content-end mt-3 custom-edit-profile-btn" style="display: none;">
                                        <button type="button" class="btn btn-secondary edit-profile-info mx-1">Cancel</button>
                                        <button type="button" class="btn save-profile-info mx-1" style="background-color: #004d73; color: white" data-action-url="{{ route('admin.profile.update') }}">
                                            <span>Update</span>
                                            <div id="saveProfile-loader" class="spinner-border text-green-700 d-none overflow-hidden" role="status"
                                                style="height: 17px !important;width: 17px !important;margin-left: 5px;font-size: 16px;margin-top: 0;color: #ffffff;">
                                                <span class="sr-only">Loading...</span>
                                            </div>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade {{ request('tab') == 'update-password' ? 'show active' : '' }}" id="password" role="tabpanel" aria-labelledby="update-password-tab">
                <div class="card mt-4">
                    <div class="card-body">
                        <form id="changePasswordInfo-form">
                            @csrf
                            <div class="mt-3" style="border: 1px solid #afafaf; border-radius: 16px; padding: 24px; ">
                                <h6 class="mb-3">Update Password</h6>

                                <div class="container-fluid px-0">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="position-relative">
                                                <label class="mb-0">Current Password</label>
                                                <input type="password" class="form-control form-control-lg" name="current_password" id="current-password" placeholder="Current Password" aria-label="Password" />
                                                <span class="toggle-password password-eye-icon" id="toggle-current-password">
                                                    <i class="fas fa-eye"></i>
                                                </span>
                                                @error('current_password')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-12 mt-2">
                                            <div class="position-relative">
                                                <label class="mb-0">New Password</label>
                                                <input type="password" class="form-control form-control-lg" name="password" id="new-password" placeholder="New Password" aria-label="Password" />
                                                <span class="toggle-password password-eye-icon" id="toggle-new-password">
                                                    <i class="fas fa-eye"></i>
                                                </span>
                                                @error('password')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-12 mt-2">
                                            <div class="position-relative">
                                                <label class="mb-0">Confirm New Password</label>
                                                <input type="password" class="form-control form-control-lg" name="password_confirmation" id="password-confirmation" placeholder="Confirm New Password" aria-label="Password" />
                                                <span class="toggle-password password-eye-icon" id="toggle-password-confirmation">
                                                    <i class="fas fa-eye"></i>
                                                </span>
                                                @error('password_confirmation')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <h6 class="mb-0 mt-3">Password requirements</h6>
                            <p>Please follow this guide for a strong password:</p>
                            <p class="mb-0 text-sm">One special characters</p>
                            <p class="mb-0 text-sm">Min 6 characters</p>
                            <p class="mb-0 text-sm">One number (2 are recommended)</p>
                            <p class="mb-0 text-sm">Change it often</p>

                            <div class="d-flex justify-content-end mt-3">
                                <button type="button" class="btn change-password-info" data-action-url="{{ route('admin.profile.change.password.udpate') }}" style="background-color: #004d73; color: white">
                                    Update
                                    <div id="changePassword-loader" class="spinner-border text-green-700 d-none overflow-hidden" role="status"
                                        style="height: 17px !important;width: 17px !important;margin-left: 5px;font-size: 16px;margin-top: 0;color: #ffffff;">
                                        <span class="sr-only">Loading...</span>
                                    </div>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade {{ request('tab') == 'update-staff-members' ? 'show active' : '' }}" id="staff" role="tabpanel" aria-labelledby="update-staff-members-tab">
                <div class="card mt-4">
                    <div class="card-header">
                        <div class="card-header">
                            <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
                                <div class="d-flex gap-2 align-items-center">
                                    <h5 class="mb-0">Staff Members</h5>
                                </div>
                                <div class="d-flex gap-1 align-items-center">
                                    <div class="input-group me-2 w-100">
                                        <span class="input-group-text" id="basic-addon1">
                                            <i class="bi bi-search"></i>
                                        </span>
                                        <input type="text" id="dataTableSearchBox" class="form-control" placeholder="Search" />
                                    </div>
                                    <button type="button" class="btn mb-0 w-50" style="background-color: #2e5492; color: white" data-bs-toggle="modal" data-bs-target="#addNewStaffMemberModal">
                                        ADD NEW
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-flush" id="staff-members-table">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bold opacity-7">
                                            id
                                        </th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bold opacity-7">
                                            name
                                        </th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bold opacity-7">
                                            email
                                        </th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bold opacity-7">
                                            contact
                                        </th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bold opacity-7">
                                            type
                                        </th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bold opacity-7">
                                            status
                                        </th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bold opacity-7">
                                            action
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php($member_no = 0)
                                    @foreach ($staff as $member)
                                        @php($member_no++)
                                        <tr class="remove_staff_{{ $member_no }}">
                                            <td class="text-sm font-weight-normal">{{ $member_no }}</td>
                                            <td class="text-sm font-weight-normal">{{ $member->name }}</td>
                                            <td class="text-sm font-weight-normal">{{ $member->email }}</td>
                                            <td class="text-sm font-weight-normal">{{ $member->contact_no }}</td>
                                            <td class="text-sm font-weight-normal">{{ $member->type }}</td>
                                            <td class="text-sm font-weight-normal">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input change-status" type="checkbox" data-id="{{ $member->id }}" data-action-url="{{ route('admin.staff.update.status', $member->id) }}"
                                                        {{ $member->status == 'Active' ? 'checked' : '' }} />
                                                </div>
                                            </td>
                                            <td class="text-sm font-weight-normal">
                                                <div class="d-flex gap-3 align-items-center">
                                                    <img src="{{ asset('portal/assets/images/edit-icon.png') }}" alt="" class="cursor-pointer table-action-icon editStaffMember-info" data-user-id="{{ $member->id }}"
                                                        data-user-name="{{ $member->name }}" data-user-email="{{ $member->email }}" data-user-contact="{{ $member->contact_no }}" data-user-status="{{ $member->status }}"
                                                        data-action-url="{{ route('admin.staff.update', Crypt::encrypt($member->id)) }}">

                                                    <img src="{{ asset('portal/assets/images/delete-icon.png') }}" alt="" class="cursor-pointer table-action-icon delete-staff-info" data-removed-class="remove_staff_{{ $member_no }}"
                                                        data-action-url="{{ route('admin.staff.delete', Crypt::encrypt($member->id)) }}">
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- MODALS  -->
                <div class="modal fade" id="addNewStaffMemberModal" tabindex="-1" aria-labelledby="addNewStaffMemberLabel" aria-hidden="true" data-bs-backdrop="static">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header d-flex justify-content-between align-items-center">
                                <h5 class="modal-title" id="addContentModalLabel">
                                    Add New Staff Member
                                </h5>
                                <img src="{{ asset('portal/assets/images/close-icon.png') }}" data-bs-dismiss="modal" aria-label="Close" style="cursor: pointer" alt="" />
                            </div>
                            <form id="addStaffMember-form">
                                @csrf
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-12 mt-3">
                                            <label class="form-label mb-0">Name <span style="color: #f94343">*</span></label>
                                            <input type="text" name="name" class="form-control" placeholder="Enter Name" />
                                            @error('name')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                        <div class="col-12 mt-3">
                                            <label class="form-label mb-0">Email <span style="color: #f94343">*</span></label>
                                            <input type="email" name="email" class="form-control" placeholder="Enter Email" />
                                            @error('email')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                        <div class="col-12 mt-3">
                                            <label class="form-label mb-0">Contact <span style="color: #f94343">*</span></label>
                                            <input type="text" name="contact_no" class="form-control" placeholder="Enter Contact" />
                                            @error('contact_no')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                        <div class="col-12 mt-3">
                                            <label class="form-label mb-0">Password <span style="color: #f94343">*</span></label>
                                            <input type="password" name="password" id="staff-password" class="form-control" placeholder="Enter Password" />
                                            @error('password')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                        <div class="col-12 mt-3">
                                            <label class="form-label mb-0">Confirm Password <span style="color: #f94343">*</span></label>
                                            <input type="password" name="password_confirmation" class="form-control" placeholder="Enter Password" />
                                            @error('password_confirmation')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                        <div class="col-12 mt-3">
                                            <label class="form-label mb-0">Status</label>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" name="status" id="flexSwitchCheckDefault" checked="" />
                                            </div>
                                            @error('status')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer" style="border-top: 0">
                                    <button type="button" class="btn add-staff-member" style="background-color: #2e5492; color: white" data-action-url="{{ route('admin.staff.store') }}">
                                        ADD
                                        <div id="addStaff-loader" class="spinner-border text-green-700 d-none overflow-hidden" role="status"
                                            style="height: 17px !important;width: 17px !important;margin-left: 5px;font-size: 16px;margin-top: 0;color: #ffffff;">
                                            <span class="sr-only">Loading...</span>
                                        </div>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="updateStaffMemberModal" tabindex="-1" aria-labelledby="updateStaffMemberLabel" aria-hidden="true" data-bs-backdrop="static">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header d-flex justify-content-between align-items-center">
                                <h5 class="modal-title" id="addContentModalLabel">
                                    Update Staff Member
                                </h5>
                                <img src="{{ asset('portal/assets/images/close-icon.png') }}" data-bs-dismiss="modal" aria-label="Close" style="cursor: pointer" alt="" />
                            </div>
                            <div id="editStaffMember-loader" class="d-none text-center">
                                <span class="spinner-border spinner-border-lg" role="status" aria-hidden="true"></span>
                            </div>
                            <form id="updateStaffMember-form">
                                @csrf
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-12 mt-3">
                                            <label class="form-label mb-0">Name <span style="color: #f94343">*</span></label>
                                            <input type="text" name="name" id="editName" class="form-control" placeholder="Enter Name" />
                                        </div>
                                        <div class="col-12 mt-3">
                                            <label class="form-label mb-0">Email <span style="color: #f94343">*</span></label>
                                            <input type="email" name="email" id="editEmail" class="form-control" placeholder="Enter Email" />
                                        </div>
                                        <div class="col-12 mt-3">
                                            <label class="form-label mb-0">Contact <span style="color: #f94343">*</span></label>
                                            <input type="text" name="contact_no" id="editContactNo" class="form-control" placeholder="Enter Contact" />
                                        </div>
                                        <div class="col-12 mt-3">
                                            <label class="form-label mb-0">Status</label>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" name="status" id="editStatus" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer" style="border-top: 0">
                                    <button type="button" class="btn updateStaffMember-info" style="background-color: #2e5492; color: white" data-action-url="">
                                        UPDATE
                                        <div id="updateStaffMember-loader" class="spinner-border text-green-700 d-none overflow-hidden" role="status"
                                            style="height: 17px !important;width: 17px !important;margin-left: 5px;font-size: 16px;margin-top: 0;color: #ffffff;">
                                            <span class="sr-only">Loading...</span>
                                        </div>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="deleteInfoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="deleteInfoModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered " role="document" style="">
                        <div class="modal-content">
                            <div class="modal-body p-5">
                                <div class="d-flex justify-content-center">
                                    <img src="{{ asset('portal/assets/images/warning.png') }}" alt="icon" />
                                </div>
                                <div class="text-center">
                                    <h3>Are you sure?</h3>
                                    <p class="text-dark font-weight-bold">You won't be able to revert this!</p>
                                </div>
                                <div class="conformation">
                                    <div class="d-flex justify-content-center gap-2">
                                        <button type="button" class="btn btn-danger float-end btn-md mt-3 mb-0 text-white removed-data">
                                            <div id="removedData-loader" class="d-none">
                                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                            </div>
                                            <span>YES DELETE IT</span>
                                        </button>
                                        <button type="button" class="btn btn-secondary float-end btn-md mt-3 mb-0 text-white" data-bs-dismiss="modal" aria-label="Close">
                                            <span>CANCEL</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Itineraries Tab -->
            <div class="tab-pane fade {{ request('tab') == 'itineraries' ? 'show active' : '' }}" id="itineraries" role="tabpanel" aria-labelledby="itineraries-tab">
                <div class="card mt-4">
                    <div class="card-header pb-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">Itineraries Management</h6>
                            <a href="{{ route('admin.settings.itineraries.create') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus"></i> Add New Itinerary
                            </a>
                        </div>
                    </div>
                    <div class="card-body px-0 pt-0 pb-2">
                        <div class="table-responsive p-0">
                            <table class="table align-items-center mb-0">
                                <thead>
                                    <tr>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Name</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Created At</th>
                                        <th class="text-secondary opacity-7">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($itineraries as $itinerary)
                                        <tr class="itinerary-row-{{ $itinerary->id }}">
                                            <td>
                                                <div class="d-flex px-2 py-1">
                                                    <div class="d-flex flex-column justify-content-center">
                                                        <h6 class="mb-0 text-sm">{{ $itinerary->name }}</h6>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <p class="text-xs font-weight-bold mb-0">{{ $itinerary->created_at->format('M d, Y') }}</p>
                                            </td>
                                            <td class="align-middle">
                                                <div class="d-flex gap-2">
                                                    <a href="{{ route('admin.settings.itineraries.edit', Crypt::encrypt($itinerary->id)) }}" 
                                                       class="btn btn-warning btn-sm" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-danger btn-sm delete-itinerary-info" 
                                                            data-action-url="{{ route('admin.settings.itineraries.destroy', Crypt::encrypt($itinerary->id)) }}"
                                                            data-removed-class="itinerary-row-{{ $itinerary->id }}" title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center py-4">
                                                <p class="text-muted">No itineraries found.</p>
                                                <a href="{{ route('admin.settings.itineraries.create') }}" class="btn btn-primary btn-sm">
                                                    <i class="fas fa-plus"></i> Add First Itinerary
                                                </a>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- How Know About Us Tab -->
            <div class="tab-pane fade {{ request('tab') == 'how-know-about-us' ? 'show active' : '' }}" id="how-know-about-us" role="tabpanel" aria-labelledby="how-know-about-us-tab">
                <div class="card mt-4">
                    <div class="card-header pb-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">How You Hear From Us Management</h6>
                            <a href="{{ route('admin.settings.how-know-about-us.create') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus"></i> Add New Option
                            </a>
                        </div>
                    </div>
                    <div class="card-body px-0 pt-0 pb-2">
                        <div class="table-responsive p-0">
                            <table class="table align-items-center mb-0">
                                <thead>
                                    <tr>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Name</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Created At</th>
                                        <th class="text-secondary opacity-7">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($how_know_about_us as $item)
                                        <tr class="how-know-about-us-row-{{ $item->id }}">
                                            <td>
                                                <div class="d-flex px-2 py-1">
                                                    <div class="d-flex flex-column justify-content-center">
                                                        <h6 class="mb-0 text-sm">{{ $item->name }}</h6>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <p class="text-xs font-weight-bold mb-0">{{ $item->created_at->format('M d, Y') }}</p>
                                            </td>
                                            <td class="align-middle">
                                                <div class="d-flex gap-2">
                                                    <a href="{{ route('admin.settings.how-know-about-us.edit', Crypt::encrypt($item->id)) }}" 
                                                       class="btn btn-warning btn-sm" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-danger btn-sm delete-how-know-about-us-info" 
                                                            data-action-url="{{ route('admin.settings.how-know-about-us.destroy', Crypt::encrypt($item->id)) }}"
                                                            data-removed-class="how-know-about-us-row-{{ $item->id }}" title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center py-4">
                                                <p class="text-muted">No options found.</p>
                                                <a href="{{ route('admin.settings.how-know-about-us.create') }}" class="btn btn-primary btn-sm">
                                                    <i class="fas fa-plus"></i> Add First Option
                                                </a>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteInfoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="deleteInfoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered " role="document" style="">
            <div class="modal-content">
                <div class="modal-body p-5">
                    <div class="d-flex justify-content-center">
                        <img src="{{ asset('portal/assets/images/warning.png') }}" alt="icon" />
                    </div>
                    <div class="text-center">
                        <h3>Are you sure?</h3>
                        <p class="text-dark font-weight-bold">You won't be able to revert this!</p>
                    </div>
                    <div class="conformation">
                        <div class="d-flex justify-content-center gap-2">
                            <button type="button" class="btn btn-danger float-end btn-md mt-3 mb-0 text-white removed-data">
                                <div id="removedData-loader" class="d-none">
                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                </div>
                                <span>YES DELETE IT</span>
                            </button>
                            <button type="button" class="btn btn-secondary float-end btn-md mt-3 mb-0 text-white" data-bs-dismiss="modal" aria-label="Close">
                                <span>CANCEL</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('portal/assets/js/plugins/datatables.js') }}"></script>
    <script>
        $(document).ready(function() {

            let selectedCityId = '{{ Crypt::encrypt($user->city_id) ?? '' }}';
            let selectedStateId = $('#state').val();
            let url = '{{ route('get.data') }}';

            if (selectedStateId) {
                getCitiesByState(url, selectedStateId, 'city_id', selectedCityId);
            }
            $('#state').on('change', function() {
                getCitiesByState(url, $(this).val(), 'city_id');
            });

            const $editIcon = $(".edit-icon");
            const $editProfileBtn = $(".custom-edit-profile-btn");
            const $editProfileDiv = $("#divTwo");
            const $dataProfileDiv = $("#divOne");

            $editIcon.on("click", function() {
                $editProfileDiv.show();
                $dataProfileDiv.hide();
                $editProfileBtn.show().css("display", "flex");
                $editIcon.hide();
            });

            $(document).on("click", ".edit-profile-info", function() {
                $editProfileDiv.hide();
                $dataProfileDiv.show();
                $editProfileBtn.hide();
                $editIcon.show();
            });

            /*----------- Update Profile Start -----------*/

            $(document).on('change', '#imageUpload', function(e) {
                let actionType = 'post';
                let file_data = new FormData();
                let file = $(this)[0].files[0];
                file_data.append('image', file);
                file_data.append("_token", '{{ csrf_token() }}');

                let loaderId = 'profileImage-loader';
                let hideDataId = 'profile-image-hide';
                let showDataClass = 'profile-image-show';
                let actionURL = $(this).attr('data-action-url');
                let processData = file_data;

                uploadFile(actionURL, actionType, processData, loaderId, hideDataId, showDataClass);
            });

            $('#saveProfileInfo-form').validate({
                rules: {
                    name: {
                        required: true
                    },
                    email: {
                        required: true,
                        email: true
                    },
                    contact_no: {
                        required: true,
                        digits: true,
                        minlength: 10,
                        maxlength: 15
                    },
                    state_id: {
                        required: true
                    },
                    city_id: {
                        required: true
                    }
                },
                messages: {
                    name: {
                        required: "Name is required"
                    },
                    email: {
                        required: "Email is required",
                        email: "Please enter a valid email address"
                    },
                    contact_no: {
                        required: "Contact number is required",
                        minlength: "Minimum 10 digits",
                        maxlength: "Maximum 15 digits"
                    },
                    state_id: {
                        required: "State is required"
                    },
                    city_id: {
                        required: "City is required"
                    }
                },
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    if (element.parent('.input-group').length) {
                        error.insertAfter(element.parent());
                    } else {
                        error.insertAfter(element);
                    }
                },
                highlight: function(element) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element) {
                    $(element).removeClass('is-invalid');
                }
            });


            $(document).on('click', '.save-profile-info', function(e) {
                if ($('#saveProfileInfo-form').valid()) {
                    let actionType = 'post';
                    let loaderId = 'saveProfile-loader';
                    let actionURL = $(this).attr('data-action-url');
                    let showRenderDataClass = 'profile-name-show';
                    let processData = $('#saveProfileInfo-form').serialize();
                    saveInfo(actionURL, actionType, processData, loaderId, null, showRenderDataClass, null, 'html');
                }
            });

            /*----------- Update Profile End -----------*/

            /*----------- Update Password Start -----------*/
            togglePasswordVisibility("#current-password", "#toggle-current-password");
            togglePasswordVisibility("#new-password", "#toggle-new-password");
            togglePasswordVisibility("#password-confirmation", "#toggle-password-confirmation");

            $('#changePasswordInfo-form').validate({
                rules: {
                    current_password: {
                        required: true
                    },
                    password: {
                        required: true,
                        minlength: 6
                    },
                    password_confirmation: {
                        required: true,
                        equalTo: '#new-password'
                    }
                },
                messages: {
                    current_password: {
                        required: "Current password is required"
                    },
                    password: {
                        required: "New password is required",
                        minlength: "Password must be at least 6 characters long"
                    },
                    password_confirmation: {
                        required: "Please confirm your new password",
                        equalTo: "Passwords do not match"
                    }
                },
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    error.insertAfter(element);
                },
                highlight: function(element) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element) {
                    $(element).removeClass('is-invalid');
                }
            });

            $(document).on('click', '.change-password-info', function(e) {
                if ($('#changePasswordInfo-form').valid()) {
                    let actionType = 'post';
                    let loaderId = 'changePassword-loader';
                    let actionURL = $(this).attr('data-action-url');
                    let showRenderDataClass = 'profile-name-show';
                    let processData = $(`#changePasswordInfo-form`).serialize();
                    saveInfo(actionURL, actionType, processData, loaderId, null, showRenderDataClass, null, 'html');
                }
            });

            /*----------- Update Password End -----------*/

            /*----------- Add Member Start -----------*/
            $('#addStaffMember-form').validate({
                rules: {
                    name: {
                        required: true
                    },
                    email: {
                        required: true,
                        email: true
                    },
                    contact_no: {
                        required: true,
                        digits: true,
                        minlength: 10,
                        maxlength: 15
                    },
                    password: {
                        required: true,
                        minlength: 6
                    },
                    password_confirmation: {
                        required: true,
                        equalTo: '#staff-password'
                    }
                },
                messages: {
                    name: {
                        required: "Name is required"
                    },
                    email: {
                        required: "Email is required",
                        email: "Please enter a valid email address"
                    },
                    contact_no: {
                        required: "Contact number is required",
                        minlength: "Minimum 10 digits",
                        maxlength: "Maximum 15 digits"
                    },
                    password: {
                        required: "New password is required",
                        minlength: "Password must be at least 6 characters long"
                    },
                    password_confirmation: {
                        required: "Please confirm your new password",
                        equalTo: "Passwords do not match"
                    }
                },
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    error.insertAfter(element);
                },
                highlight: function(element) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element) {
                    $(element).removeClass('is-invalid');
                }
            });

            $(document).on('click', '.add-staff-member', function(e) {
                if ($('#addStaffMember-form').valid()) {
                    let actionType = 'post';
                    let loaderId = 'addStaff-loader';
                    let actionURL = $(this).attr('data-action-url');
                    let reset_form_id = 'addStaffMember-form';
                    let close_modal_id = 'addNewStaffMemberModal';
                    let processData = $('#addStaffMember-form').serialize();

                    saveInfo(actionURL, actionType, processData, loaderId, reset_form_id, null, close_modal_id);
                }
            });

            /*----------- Add Member end -----------*/

            $(document).on('change', '.change-status', function(e) {
                const isChecked = $(this).is(':checked') ? 1 : 0;
                const memberId = $(this).data('id');
                const actionURL = $(this).data('action-url');

                const processData = {
                    id: memberId,
                    status: isChecked,
                    _token: $('meta[name="csrf-token"]').attr('content')
                };

                const actionType = 'post';

                saveInfo(actionURL, actionType, processData);

            });

            // Initialize the DataTable
            const staffTableSearch = new simpleDatatables.DataTable("#staff-members-table", {
                searchable: true,
                fixedHeight: false,
                perPage: 10,
                labels: {
                    placeholder: "Search...", // Default search placeholder text
                    perPage: "{select} entries per page", // Entries per page dropdown text
                    noRows: `<div style="text-align: center;">
                            <img src="{{ asset('portal/assets/img/no-data-found.png') }}" alt="No Data Available" style="width: 200px; height: auto; margin: 20px 0;" />
                            <br />
                            <p class="font-weight-bold">No entries found</p>
                        </div> `, // Shown when there are no rows
                    info: "Showing {start} to {end} of {rows} entries" // Table info text
                }
            });

            // Search Box Functionality
            document.getElementById('dataTableSearchBox').addEventListener('input', function(e) {
                staffTableSearch.search(e.target.value); // Perform the search
            });

            /*----------- Edit Member Start -----------*/
            $(document).on('click', '.editStaffMember-info', function(e) {
                let id = $(this).attr('data-user-id');
                let name = $(this).attr('data-user-name');
                let email = $(this).attr('data-user-email');
                let contact_no = $(this).attr('data-user-contact');
                let status = $(this).attr('data-user-status');
                let actionURL = $(this).attr('data-action-url');
                let showHide = 'updateStaffMember-form';
                let loaderId = 'editStaffMember-loader';

                // Set the form values
                $('#editName').val(name);
                $('#editEmail').val(email);
                $('#editContactNo').val(contact_no);
                $('#editStatus').prop('checked', status === 'Active');
                $('.updateStaffMember-info').attr('data-action-url', actionURL);
                $(`#${loaderId}`).removeClass('d-none');
                $(`#${showHide}`).addClass('d-none');
                $('#updateStaffMemberModal').modal('show');

                // Simulate loading
                setTimeout(function() {
                    $.notify({
                        title: 'Success!',
                        message: '<br>Staff Member information retrieved successfully.',
                        icon: 'fa fa-check',
                    }, {
                        type: 'success',
                        z_index: 2000,
                        animate: {
                            enter: 'animated bounceInDown',
                            exit: 'animated bounceOutUp'
                        },
                        template: `<div data-notify="container" class="col-xs-11 col-sm-4 alert alert-{0}" role="alert" style="color: white;">
                    <span data-notify="icon"></span>
                    <span data-notify="title" style="color: white;">{1}</span>
                    <span data-notify="message" style="color: white;">{2}</span></div>`
                    });

                    $(`#${loaderId}`).addClass('d-none');
                    $(`#${showHide}`).removeClass('d-none');
                }, 1000);

            });
            $('#updateStaffMember-form').validate({
                rules: {
                    name: {
                        required: true
                    },
                    email: {
                        required: true,
                        email: true
                    },
                    contact_no: {
                        required: true,
                        digits: true,
                        minlength: 10,
                        maxlength: 15
                    },
                },
                messages: {
                    name: {
                        required: "Name is required"
                    },
                    email: {
                        required: "Email is required",
                        email: "Please enter a valid email address"
                    },
                    contact_no: {
                        required: "Contact number is required",
                        minlength: "Minimum 10 digits",
                        maxlength: "Maximum 15 digits"
                    }
                },
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    error.insertAfter(element);
                },
                highlight: function(element) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element) {
                    $(element).removeClass('is-invalid');
                }
            });

            $(document).on('click', '.updateStaffMember-info', function(e) {
                if ($('#updateStaffMember-form').valid()) {
                    let actionType = 'put';
                    let loaderId = 'updateStaffMember-loader';
                    let actionURL = $(this).attr('data-action-url');
                    let processData = $('#updateStaffMember-form').serialize();
                    let close_modal_id = 'updateStaffMemberModal';
                    let reset_form_id = 'updateStaffMember-form';

                    saveInfo(actionURL, actionType, processData, loaderId, reset_form_id, null, close_modal_id);
                }
            });
            /*----------- Edit Member end -----------*/

            /*----------- Removed Data Start -----------*/
            $(document).on('click', '.delete-staff-info', function(e) {
                let removedClass = $(this).attr('data-removed-class');
                let actionURL = $(this).attr('data-action-url');

                $('.removed-data').attr('data-removed-class', removedClass);
                $('.removed-data').attr('data-action-url', actionURL);
                $('#deleteInfoModal').modal('show');
            });
            $(document).on('click', '.removed-data', function(e) {
                let actionType = 'delete';
                let loaderId = 'removedData-loader';
                let closedModalId = 'deleteInfoModal';
                let removedClass = $(this).attr('data-removed-class');
                let actionURL = $(this).attr('data-action-url');
                let processData = {
                    "_token": "{{ csrf_token() }}",
                };

                removeInfo(actionURL, actionType, processData, removedClass, closedModalId, loaderId);
            });
            /*----------- Removed Data End -----------*/

            /*----------- Delete Itinerary Start -----------*/
            $(document).on('click', '.delete-itinerary-info', function(e) {
                let removedClass = $(this).attr('data-removed-class');
                let actionURL = $(this).attr('data-action-url');

                $('.removed-data').attr('data-removed-class', removedClass);
                $('.removed-data').attr('data-action-url', actionURL);
                $('#deleteInfoModal').modal('show');
            });

            /*----------- Delete How Know About Us Start -----------*/
            $(document).on('click', '.delete-how-know-about-us-info', function(e) {
                let removedClass = $(this).attr('data-removed-class');
                let actionURL = $(this).attr('data-action-url');

                $('.removed-data').attr('data-removed-class', removedClass);
                $('.removed-data').attr('data-action-url', actionURL);
                $('#deleteInfoModal').modal('show');
            });

            /*----------- Delete Confirmation Start -----------*/
            $(document).on('click', '.removed-data', function(e) {
                let actionType = 'delete';
                let loaderId = 'removedData-loader';
                let closedModalId = 'deleteInfoModal';
                let removedClass = $(this).attr('data-removed-class');
                let actionURL = $(this).attr('data-action-url');
                let processData = {
                    "_token": "{{ csrf_token() }}",
                };

                removeInfo(actionURL, actionType, processData, removedClass, closedModalId, loaderId);
            });
            /*----------- Delete Confirmation End -----------*/
        });
    </script>
@endsection
