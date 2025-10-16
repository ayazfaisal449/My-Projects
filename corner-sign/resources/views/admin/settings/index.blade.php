@extends("admin.layout.master")
@section('title')
    Settings
@endsection
@section('type')
    Admin
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
            <li class="breadcrumb-item text-sm text-dark font-weight-bold" aria-current="page">Settings</li>
        </ol>
    </nav>
@endsection
@section('style')
    <style>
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
            background: url("{{ asset('portal/assets/img/camera.svg') }}") center center no-repeat;
            background-size: 128%;
        }

        .tabbable-panel {
            border: 1px solid #eee;
            padding: 10px;
        }

        .tabbable-line > .nav-tabs {
            border: none;
            margin: 0;
        }

        .tabbable-line > .nav-tabs > li {
            margin: 13px;
        }

        .tabbable-line > .nav-tabs > li > a {
            border: 0;
            margin-right: 0;
            color: #737373;
        }

        .tabbable-line > .nav-tabs > li > a > i {
            color: #a6a6a6;
        }

        .tabbable-line > .nav-tabs > li.open > a,
        .tabbable-line > .nav-tabs > li:hover > a {
            border: 0;
            background: none !important;
            color: #2E5069;
        }

        .tabbable-line > .nav-tabs > li.open > a > i,
        .tabbable-line > .nav-tabs > li:hover > a > i {
            color: #a6a6a6;
        }

        .tabbable-line > .nav-tabs > li.open .dropdown-menu,
        .tabbable-line > .nav-tabs > li:hover .dropdown-menu {
            margin-top: 0;
        }

        .tabbable-line > .nav-tabs > li.active {
            border-bottom: 4px solid #2E5069;
            position: relative;
        }

        .tabbable-line > .nav-tabs > li.active > a {
            border: 0;
            color: #2E5069;
            font-weight: bolder !important;

        }

        .tabbable-line > .nav-tabs > li.active > a > i {
            color: #404040;
        }

        .tabbable-line > .tab-content {
            margin-top: -3px;
            background-color: #fff;
            border: 0;
            border-top: 1px solid #eee;
        }

        .portlet .tabbable-line > .tab-content {
            padding-bottom: 0;
        }

        /* Upload area styles */
        .upload-area {
            display: flex;
            justify-content: center;
            align-items: center;
            border: 2px dashed #b7b7b7;
            border-radius: 8px;
            height: 150px;
            background-color: #f9f9f9;
            cursor: pointer;
            text-align: center;
            color: #6c757d;
            transition: background-color 0.3s ease;
        }

        .upload-area:hover {
            background-color: #f1f1f1;
        }

        .upload-icon {
            font-size: 24px;
        }

        .upload-icon p {
            margin: 10px 0 0;
        }

        /* Hide file input */
        .file-input {
            display: none;
        }

        /* Preview section */
        .preview-area {
            margin-top: 16px;
            text-align: center;
        }

        .preview-area h4 {
            margin-bottom: 8px;
            font-size: 16px;
            color: #333;
        }

        #preview-image {
            max-width: 100%;
            max-height: 300px;
            border: 1px solid #ddd;
            border-radius: 4px;
            margin-top: 8px;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid py-4">
        <div class="row ms-2 ">
            <div class="d-lg-flex">
                <h5>Settings</h5>
            </div>
        </div>
        <div class="row mx-2" style="border-radius: 10%;box-shadow:none; ">
            <div class="tabbable-line">
                <ul class="nav nav-tabs">
                    <li data-tab="personal-information" class="{{ request('tab') == 'personal-information' ? 'active' : '' }} tab-link-update px-3">
                        <a href="#tab_personal_information" data-toggle="tab" class="font-weight-bold text-sm">Personal Information</a>
                    </li>
                    <li data-tab="update-password" class="{{ request('tab') == 'update-password' ? 'active' : '' }} tab-link-update px-3">
                        <a href="#tab_update_password" data-toggle="tab" class="font-weight-bold text-sm">Update Password</a>
                    </li>
                    <li data-tab="placement-pricing" class="{{ request('tab') == 'placement-pricing' ? 'active' : '' }} tab-link-update px-3">
                        <a href="#tab_placement_pricing" data-toggle="tab" class="font-weight-bold text-sm">Placement Pricing</a>
                    </li>
                    <li data-tab="guide" class="{{ request('tab') == 'guide' ? 'active' : '' }} tab-link-update px-3">
                        <a href="#tab_guide" data-toggle="tab" class="font-weight-bold text-sm">Guide</a>
                    </li>
                    <li data-tab="promo-code" class="{{ request('tab') == 'promo-code' ? 'active' : '' }} tab-link-update px-3">
                        <a href="#tab_promo_code" data-toggle="tab" class="font-weight-bold text-sm">Promo Code</a>
                    </li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane {{ request('tab') == 'personal-information' ? 'active' : '' }}" id="tab_personal_information">
                        <div class="card p-3">
                            <div class="p-3 me-0 border-radius-lg" style="border: 1px solid rgb(208, 208, 208);">
                                <div class="d-flex gap-3">
                                    <div class="avatar-upload my-auto">
                                        <span id="profile-image-hide">
                                            <div class="avatar-preview">
                                                <img src="{{ $settings['personal_information'] ? $settings['personal_information']->getUserPic() : '' }}" class="avatar-profile profile-image-show"
                                                     alt="Avatar Preview"/>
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
                                    <div class="text-align-center  my-4">
                                        <h6 class="mb-0">{{ $settings['personal_information'] ? $settings['personal_information']->full_name ?? '' : '' }}</h6>
                                        <p class="text-sm font-weight-bold">Admin</p>
                                    </div>
                                </div>
                            </div>
                            <div class="p-3 mt-4 me-0 border-radius-lg" id="divOne" style="border: 1px solid rgb(208, 208, 208);">
                                <div class="d-flex justify-content-between">
                                    <h6>Basic Info</h6>
                                    <div class="cursor-pointer edit-profile-info">
                                        <img src="{{ asset('portal/assets/img/edit.png') }}" width="45px" alt="icon"/>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-5 gap-4">
                                        <p class="text-sm font-weight-bold">First Name</p>
                                        <p class="text-sm font-weight-normal">{{ $settings['personal_information'] ? $settings['personal_information']->first_name ?? '-' : '-' }}</p>
                                    </div>
                                    <div class="col-5 gap-4">
                                        <p class="text-sm font-weight-bold">Last Name</p>
                                        <p class="text-sm font-weight-normal">{{ $settings['personal_information'] ? $settings['personal_information']->last_name ?? '-' : '-' }}</p>
                                    </div>
                                    <div class="col-5 gap-4">
                                        <p class="text-sm font-weight-bold">Email:</p>
                                        <p class="text-sm font-weight-normal">{{ $settings['personal_information'] ? $settings['personal_information']->email ?? '-' : '-' }}</p>
                                    </div>
                                    <div class="col-5 gap-4">
                                        <p class="text-sm font-weight-bold">Phone Number</p>
                                        <p class="text-sm font-weight-normal">{{ $settings['personal_information'] ? $settings['personal_information']->userDetailInfo?->phone_number ?? '-' : '-' }}</p>
                                    </div>
                                    <div class="col-5 gap-4">
                                        <p class="text-sm font-weight-bold">Gender</p>
                                        <p class="text-sm font-weight-normal">{{ $settings['personal_information'] ? $settings['personal_information']->userDetailInfo?->gender ?? '-' : '-' }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="p-3 mt-4 me-0 border-radius-lg" id="divTwo" style="display: none;border: 1px solid rgb(208, 208, 208);">
                                <form id="saveProfileInfo-form">
                                    @csrf
                                    <h6>Basic Info</h6>
                                    <div class="row mt-2">
                                        <div class="col-6">
                                            <label class="form-label mb-0 text-xs font-weight-bold">First Name</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" class="form-control" placeholder="Enter Name" name="first_name"
                                                       value="{{ $settings['personal_information'] ? $settings['personal_information']->first_name ?? '' : '' }}">
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label mb-0 text-xs font-weight-bold">Last Name</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" class="form-control" placeholder="Enter Name" name="last_name"
                                                       value="{{ $settings['personal_information'] ? $settings['personal_information']->last_name ?? '' : '' }}">
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label mb-0 text-xs font-weight-bold">Email</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="email" class="form-control" placeholder="Enter Email" name="email"
                                                       value="{{ $settings['personal_information'] ? $settings['personal_information']->email ?? '' : '' }}">
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label mb-0 text-xs font-weight-bold">Phone Number</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="number" class="form-control" placeholder="000 000-0000" name="phone_number"
                                                       value="{{ $settings['personal_information'] ? $settings['personal_information']->userDetailInfo?->phone_number ?? '' : '' }}">
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label mb-0 text-xs font-weight-bold">Gender</label>
                                            <div class="dropdown d-inline select2-main-option">
                                                <select class="select2-modal-searchable-option" name="gender">
                                                    <option value="" {{ $settings['personal_information'] ? $settings['personal_information']->userDetailInfo?->gender !== null ? '' : 'selected'  : '' }}>
                                                        Select
                                                        Gender
                                                    </option>
                                                    <option {{ $settings['personal_information'] ? $settings['personal_information']->userDetailInfo?->gender == 'Male' ? 'selected' : ''  : '' }} value="Male">
                                                        Male
                                                    </option>
                                                    <option {{ $settings['personal_information'] ? $settings['personal_information']->userDetailInfo?->gender == 'Female' ? 'selected' : ''  : '' }} value="Female">
                                                        Female
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <button type="button" class="btn btn-sm btn-outline-primary mt-4 px-4 edit-profile-info">Cancel</button>
                                        <button type="button" class="btn btn-sm btn-primary save-profile-info mt-4 px-4"
                                                data-action-url="{{ route('admin.setting.update.profile') }}">
                                            <span>Save Changes</span>
                                            <div id="saveProfile-loader"
                                                 class="spinner-border text-green-700 d-none overflow-hidden"
                                                 role="status"
                                                 style="height: 17px !important;width: 17px !important;margin-left: 5px;font-size: 16px;margin-top: 0;color: #ffffff;">
                                                <span class="sr-only">Loading...</span>
                                            </div>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane {{ request('tab') == 'update-password' ? 'active' : '' }}" id="tab_update_password">
                        <div class="card p-3">
                            <div class="p-3 me-0 border-radius-lg" style="border: 1px solid rgb(208, 208, 208);">
                                <div class="d-flex justify-content-between mb-3">
                                    <h6>Change Password</h6>
                                </div>
                                <div class="row">
                                    <form id="changePasswordInfo-form">
                                        @csrf
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3 position-relative">
                                                <input type="password" class="form-control form-control-lg" name="current_password" id="current-password"
                                                       placeholder="Current Password" aria-label="Password"/>
                                                <span class="toggle-password position-absolute" id="toggle-current-password"
                                                      style="top: 50%; right: 15px; transform: translateY(-50%); cursor: pointer;">
                                            <i class="fas fa-eye"></i> <!-- Font Awesome Icon -->
                                        </span>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 col-sm-12 my-3">
                                            <div class="mb-3 position-relative">
                                                <input type="password" class="form-control form-control-lg" name="password" id="password"
                                                       placeholder="New Password" aria-label="Password"/>
                                                <span class="toggle-password position-absolute" id="toggle-password"
                                                      style="top: 50%; right: 15px; transform: translateY(-50%); cursor: pointer;">
                                            <i class="fas fa-eye"></i> <!-- Font Awesome Icon -->
                                        </span>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3 position-relative">
                                                <input type="password" class="form-control form-control-lg" name="password_confirmation" id="password-confirmation"
                                                       placeholder="Confirm New Password" aria-label="Password"/>
                                                <span class="toggle-password position-absolute" id="toggle-password-confirmation"
                                                      style="top: 50%; right: 15px; transform: translateY(-50%); cursor: pointer;">
                                            <i class="fas fa-eye"></i> <!-- Font Awesome Icon -->
                                        </span>
                                            </div>
                                        </div>

                                        <div class="mt-5">
                                            <h6>Password requirements</h6>
                                            <p class="text-sm font-weight-normal">Please follow this guide for a strong
                                                password:</p>
                                            <p class="text-sm font-weight-normal">One special characters<br/> Min 6
                                                characters<br/> One number (2 are recommended)<br/>
                                                Change it often</p>
                                        </div>
                                        <div class="text-end">
                                            <button type="button" class="btn btn-sm btn-primary change-password-info mt-4 px-4"
                                                    data-action-url="{{ route('admin.setting.change.profile.password') }}">
                                                <span>Save Changes</span>
                                                <div id="changePassword-loader"
                                                     class="spinner-border text-green-700 d-none overflow-hidden"
                                                     role="status"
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
                    <div class="tab-pane {{ request('tab') == 'placement-pricing' ? 'active' : '' }}" id="tab_placement_pricing">
                        <div class="card p-3">
                            <div class="p-3 me-0 border-radius-lg" style="border: 1px solid rgb(208, 208, 208);">
                                <div class="d-flex justify-content-between mb-3">
                                    <h6>Placement Pricing</h6>
                                    <div class="ms-auto">
                                        <button type="button" class="btn btn-primary btn-sl mb-0" data-bs-toggle="modal" data-bs-target="#addPlacementPricingModal"
                                        >Add Placement Pricing
                                        </button>
                                    </div>
                                </div>
                                <div class="table-responsive mt-4 mb-3">
                                    <table class="table table-flush" id="placementPricing-table">
                                        <thead style="background-color: #E9EDF0;">
                                        <tr>
                                            <th class="text-dark opacity-9 w-5">No of Signs</th>
                                            <th class="text-dark opacity-9 w-7">Total Cost</th>
                                            <th class="text-dark opacity-9 w-7">Driver's Pay / Full Service</th>
                                            <th class="text-dark opacity-9 w-7">Pickup Only Pay</th>
                                            <th class="text-dark opacity-9 w-7">Dropoff Only Pay</th>
                                            <th class="text-dark opacity-9 w-7">All Asset Gross</th>
                                            <th class="text-dark opacity-9 w-10">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>

                                        @foreach($settings['placement_pricing'] as $key=>$sign_charge)
                                            @php($sign_charge_no = $key+1)
                                            <tr class="remove_charge_no_{{ $sign_charge_no }}">
                                                <td class="text-xs">
                                                    {{ $sign_charge->no_of_signs_start ?? 0 }} - {{ $sign_charge->no_of_signs_end ?? 0 }}
                                                </td>
                                                <td class="text-xs">
                                                    ${{ $sign_charge->total_cost ?? 0.00 }}
                                                </td>
                                                <td class="text-xs">
                                                    ${{ $sign_charge->drivers_pay ?? 0.00 }}
                                                </td>
                                                <td class="text-xs">
                                                    @php($pickupOnlyPay = $sign_charge->drivers_pay > 0 ? $sign_charge->drivers_pay/2 : 0.00)
                                                    ${{ number_format($pickupOnlyPay, 2) ?? 0.00 }}
                                                </td>
                                                <td class="text-xs">
                                                    @php($dropoffOnlyPay = $sign_charge->drivers_pay > 0 ? $sign_charge->drivers_pay/2 : 0.00)
                                                    ${{ number_format($dropoffOnlyPay, 2) ?? 0.00 }}
                                                </td>
                                                <td class="text-xs">
                                                    @php($allAssetGross = $sign_charge->total_cost - ($pickupOnlyPay+$dropoffOnlyPay))
                                                    ${{ number_format($allAssetGross, 2) ?? 0.00 }}
                                                </td>
                                                <td>
                                                    <span class="cursor-pointer delete-info"
                                                          data-removed-class="remove_charge_no_{{ $sign_charge_no ?? '' }}"
                                                          data-action-url="{{ route('admin.setting.delete.placement.pricing', Crypt::encrypt($sign_charge->id)) }}">
                                                        <img alt="icon" src="{{ asset('portal/assets/img/delete-svgrepo-com.png') }}"/>
                                                    </span>
                                                    <span class="cursor-pointer editPlacementPricing-info"
                                                          data-placement-pricing-no-of-signs-start="{{ $sign_charge->no_of_signs_start ?? '' }}"
                                                          data-placement-pricing-no-of-signs-end="{{ $sign_charge->no_of_signs_end ?? '' }}"
                                                          data-placement-pricing-total-cost="{{ $sign_charge->total_cost ?? '' }}"
                                                          data-placement-pricing-drivers-pay="{{ $sign_charge->drivers_pay ?? '' }}"
                                                          data-action-url="{{ route('admin.setting.update.placement.pricing', Crypt::encrypt($sign_charge->id)) }}">
                                                    <img alt="icon" src="{{ asset('portal/assets/img/delete-svgrepo-com-2.png') }}"/>
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane {{ request('tab') == 'guide' ? 'active' : '' }}" id="tab_guide">
                        <div class="card p-3">
                            <div class="p-3 me-0 border-radius-lg" style="border: 1px solid rgb(208, 208, 208);">
                                <div class="d-flex justify-content-between mb-3">
                                    <h6>Guide</h6>
                                </div>
                                <form id="updateGuideTutorial-form">
                                    @csrf
                                    <div class="d-lg-flex my-auto" style="border-block: 1px solid #EBF2F7;">
                                        <p class="mt-3 font-weight-bold text-secondary text-sm ">Upload Tutorial For</p>
                                        <div class="mt-3 ms-auto d-flex">
                                            <div class="form-check">
                                                <input class="form-check-input tutorialFor-info"
                                                       data-guide-title="{{ $settings['guide']['agents'] != null ? $settings['guide']['agents']?->title ?? '' : ''}}"
                                                       data-guide-video="{{ $settings['guide']['agents'] != null ? $settings['guide']['agents']?->getGuideTutorial() ?? '' : ''}}"
                                                       type="radio" name="tutorial_for" value="Agents">
                                                <label class="custom-control-label" for="customRadio1">Agents</label>
                                            </div>
                                            <div class="form-check ms-3">
                                                <input class="form-check-input tutorialFor-info"
                                                       data-guide-title="{{ $settings['guide']['drivers'] != null ? $settings['guide']['drivers']?->title ?? '' : ''}}"
                                                       data-guide-video="{{ $settings['guide']['drivers'] != null ? $settings['guide']['drivers']?->getGuideTutorial() ?? '' : ''}}"
                                                       type="radio" name="tutorial_for" value="Drivers">
                                                <label class="custom-control-label" for="customRadio1">Drivers</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="viewGuideTutorial-loader" class="d-none text-center mt-3">
                                        <span class="spinner-border spinner-border-xl" role="status" aria-hidden="true"></span>
                                    </div>
                                    <div id="updateGuideTutorial-main">
                                        <div class="col-12 mt-2">
                                            <label class="mt-2 font-weight-bold text-secondary text-sm">Guide Title</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" class="form-control" placeholder="Title" name="guide_title" id="guide_title">
                                            </div>
                                        </div>
                                        <div class="col-12 mt-2">
                                            <div class="upload-container">
                                                <label for="fileUpload" class="upload-area">
                                                    <div class="upload-icon">
                                                        <img src="{{ asset('portal/assets/img/upload-svgrepo-com.svg') }}" alt="icon"/>
                                                        <p>Upload File</p>
                                                    </div>
                                                    <input type="file" id="fileUpload" name="guide_tutorial" class="file-input"/>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="previewGuide-tutorial d-none">
                                            <h6 class="mb-0 mt-3 ">Preview</h6>
                                            <div class="col-12 mt-2 mb-0 text-center">
                                                <div id="guide_tutorial"></div>
                                                <p class="showTutorial-error d-none">No tutorial guide is currently available.</p>
                                            </div>
                                        </div>
                                        <div class="previewGuideTutorial-loader d-none text-center mt-3">
                                            <span class="spinner-border spinner-border-xl" role="status" aria-hidden="true"></span>
                                        </div>
                                        <div class="me-0">
                                            <button type="button" class="btn btn-primary float-end btn-md mt-3 mb-0 text-white updateGuideTutorial-info"
                                                    data-action-url="{{ route('admin.setting.save.guide') }}">
                                                <div id="updateGuideTutorial-loader" class="d-none">
                                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                                </div>
                                                <span>Add</span>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                    </div>
                    <div class="tab-pane {{ request('tab') == 'promo-code' ? 'active' : '' }}" id="tab_promo_code">
                        <div class="card p-3">
                            <div class="p-3 me-0 border-radius-lg" style="border: 1px solid rgb(208, 208, 208);">
                                <div class="d-flex justify-content-between mb-3">
                                    <h6>Promo Codes</h6>
                                    <div class="ms-auto">
                                        <button type="button" class="btn btn-primary btn-sl mb-0" data-bs-toggle="modal" data-bs-target="#addPromoCodeModal"
                                        >Add Promo Code
                                        </button>
                                    </div>
                                </div>
                                <div class="table-responsive mt-4 mb-3">
                                    <table class="table table-flush" id="promoCode-table">
                                        <thead style="background-color: #E9EDF0;">
                                        <tr>
                                            <th class="text-dark opacity-9 w-5">Title</th>
                                            <th class="text-dark opacity-9 w-5">Start Date</th>
                                            <th class="text-dark opacity-9 w-5">End Date</th>
                                            <th class="text-dark opacity-9 w-5">Duration</th>
                                            <th class="text-dark opacity-9 w-5">Amount</th>
                                            <th class="text-dark opacity-9 w-5">Allow Users</th>
                                            <th class="text-dark opacity-9 w-10">Description</th>
                                            <th class="text-dark opacity-9 w-5">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>

                                        @foreach($settings['promo_codes'] as $key=>$promo_code)
                                            @php($promo_code_no = $key+1)
                                            @php($humanReadableTime = new App\Helpers\HumanReadableTime())
                                            <tr class="remove_promo_{{ $promo_code_no }}">
                                                <td class="text-xs">
                                                    {{ $promo_code->title ?? '-' }}
                                                </td>
                                                <td class="text-xs">
                                                    {{ $promo_code->start_date ?? '00-00-0000' }}
                                                </td>
                                                <td class="text-xs">
                                                    {{ $promo_code->end_date ?? '00-00-0000' }}
                                                </td>
                                                <td class="text-xs">
                                                    {{ $promo_code->start_date && $promo_code->end_date ? $humanReadableTime->calculateDays($promo_code->start_date, $promo_code->end_date) : '-' }}
                                                </td>
                                                <td class="text-xs">
                                                    ${{ $promo_code->amount ?? '0.00' }}
                                                </td>
                                                <td class="text-xs">
                                                    {{ $promo_code->allow_user ?? '0.00' }}
                                                </td>
                                                <td class="text-xs">
                                                    {{ $promo_code->description ? \Illuminate\Support\Str::limit($promo_code->description, 30, '...') : '-' }}
                                                </td>
                                                <td>
                                                    <span class="cursor-pointer delete-info"
                                                          data-removed-class="remove_promo_{{ $promo_code_no ?? '' }}"
                                                          data-action-url="{{ route('admin.setting.delete.promo.code', Crypt::encrypt($promo_code->id)) }}">
                                                        <img alt="icon" src="{{ asset('portal/assets/img/delete-svgrepo-com.png') }}"/>
                                                    </span>
                                                    <span class="cursor-pointer editPromoCode-info"
                                                          data-promo-title="{{ $promo_code->title ?? '' }}"
                                                          data-promo-start-date="{{ $promo_code->start_date ?? '' }}"
                                                          data-promo-end-date="{{ $promo_code->end_date ?? '' }}"
                                                          data-promo-duration="{{ $promo_code->duration ?? '' }}"
                                                          data-promo-amount="{{ $promo_code->amount ?? '' }}"
                                                          data-promo-allow-user="{{ $promo_code->allow_user ?? '' }}"
                                                          data-promo-description="{{ $promo_code->description ?? '' }}"
                                                          data-action-url="{{ route('admin.setting.update.promo.code', Crypt::encrypt($promo_code->id)) }}">
                                                    <img alt="icon" src="{{ asset('portal/assets/img/delete-svgrepo-com-2.png') }}"/>
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="addPlacementPricingModal" tabindex="-1" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="addPlacementPricingModalLabel"
             aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-md" role="document">
                <div class="modal-content ">
                    <div class="modal-header">
                        <h6 class="pt-1 mb-0">Add Placement Pricing</h6>
                        <button type="button" class="btn-close text-dark float-end" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="addPlacementPricing-form">
                            @csrf
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="form-label mb-0 text-xs font-weight-bold">No of Signs Start <span class="text-danger text-sm text-bold">*</span></label>
                                                <div class="input-group input-group-outline mb-3">
                                                    <input type="number" class="form-control" name="no_of_signs_start" placeholder="No of Signs Start">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label mb-0 text-xs font-weight-bold">No of Signs End <span class="text-danger text-sm text-bold">*</span></label>
                                                <div class="input-group input-group-outline mb-3">
                                                    <input type="number" class="form-control" name="no_of_signs_end" placeholder="No of Signs End">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label mb-0 text-xs font-weight-bold">Total Cost <span class="text-danger text-sm text-bold">*</span></label>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="number" class="form-control" name="total_cost" placeholder="Total Cost">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label mb-0 text-xs font-weight-bold">Driver's Pay / Full Service <span class="text-danger text-sm text-bold">*</span></label>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="number" class="form-control" name="drivers_pay" placeholder="Driver's Pay / Full Service">
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-primary float-end btn-md mt-3 mb-0 text-white addPlacementPricing-info"
                                        data-action-url="{{ route('admin.setting.save.placement.pricing') }}">
                                    <div id="addPlacementPricing-loader" class="d-none">
                                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                    </div>
                                    <span>Add</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="updatePlacementPricingModal" tabindex="-1" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="updatePlacementPricingModalLabel"
             aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-md" role="document">
                <div class="modal-content ">
                    <div class="modal-header">
                        <h6 class="pt-1 mb-0">Update Placement Pricing</h6>
                        <button type="button" class="btn-close text-dark float-end" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div id="editPlacementPricing-loader" class="d-none text-center">
                            <span class="spinner-border spinner-border-lg" role="status" aria-hidden="true"></span>
                        </div>
                        <form id="updatePlacementPricing-form">
                            @csrf
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="form-label mb-0 text-xs font-weight-bold">No of Signs Start <span class="text-danger text-sm text-bold">*</span></label>
                                                <div class="input-group input-group-outline mb-3">
                                                    <input type="number" class="form-control" name="no_of_signs_start" id="no_of_signs_start" placeholder="No of Signs Start">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label mb-0 text-xs font-weight-bold">No of Signs End <span class="text-danger text-sm text-bold">*</span></label>
                                                <div class="input-group input-group-outline mb-3">
                                                    <input type="number" class="form-control" name="no_of_signs_end" id="no_of_signs_end" placeholder="No of Signs End">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label mb-0 text-xs font-weight-bold">Total Cost <span class="text-danger text-sm text-bold">*</span></label>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="number" class="form-control" name="total_cost" id="total_cost" placeholder="Total Cost">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label mb-0 text-xs font-weight-bold">Driver's Pay / Full Service <span class="text-danger text-sm text-bold">*</span></label>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="number" class="form-control" name="drivers_pay" id="drivers_pay" placeholder="Driver's Pay / Full Service">
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-primary float-end btn-md mt-3 mb-0 text-white updatePlacementPricing-info">
                                    <div id="updatePlacementPricing-loader" class="d-none">
                                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                    </div>
                                    <span>Update</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="addPromoCodeModal" tabindex="-1" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="addPromoCodeModalLabel"
             aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-md" role="document">
                <div class="modal-content ">
                    <div class="modal-header">
                        <h6 class="pt-1 mb-0">Add Promo Code</h6>
                        <button type="button" class="btn-close text-dark float-end" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="addPromoCode-form">
                            @csrf
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="form-label mb-0 text-xs font-weight-bold">Title <span class="text-danger text-sm text-bold">*</span></label>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="text" class="form-control" name="title" placeholder="Enter Title">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label mb-0 text-xs font-weight-bold">Amount <span class="text-danger text-sm text-bold">*</span></label>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="number" class="form-control" name="amount" placeholder="Enter Amount">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label mb-0 text-xs font-weight-bold">Start Date <span class="text-danger text-sm text-bold">*</span></label>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="date" class="form-control" name="start_date">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label mb-0 text-xs font-weight-bold">End Date <span class="text-danger text-sm text-bold">*</span></label>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="date" class="form-control" name="end_date">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label mb-0 text-xs font-weight-bold">Number of Allow Users <span class="text-danger text-sm text-bold">*</span></label>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="number" class="form-control" name="allow_user" placeholder="Enter Number of Allow Users">
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label mb-0 text-xs font-weight-bold">Description <span class="text-danger text-sm text-bold">*</span></label>
                                        <div class="input-group input-group-outline mb-3">
                                            <textarea class="form-control" rows="3" name="description"></textarea>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-primary float-end btn-md mt-3 mb-0 text-white addPromoCode-info"
                                        data-action-url="{{ route('admin.setting.save.promo.code') }}">
                                    <div id="addPromoCode-loader" class="d-none">
                                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                    </div>
                                    <span>Add</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="updatePromoCodeModal" tabindex="-1" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="updatePromoCodeModalLabel"
             aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-md" role="document">
                <div class="modal-content ">
                    <div class="modal-header">
                        <h6 class="pt-1 mb-0">Update Promo Code</h6>
                        <button type="button" class="btn-close text-dark float-end" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div id="editPromoCode-loader" class="d-none text-center">
                            <span class="spinner-border spinner-border-lg" role="status" aria-hidden="true"></span>
                        </div>
                        <form id="updatePromoCode-form">
                            @csrf
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="form-label mb-0 text-xs font-weight-bold">Title <span class="text-danger text-sm text-bold">*</span></label>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="text" class="form-control" id="promo_title" name="title" placeholder="Enter Title">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label mb-0 text-xs font-weight-bold">Amount <span class="text-danger text-sm text-bold">*</span></label>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="number" class="form-control" id="promo_amount" name="amount" placeholder="Enter Amount">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label mb-0 text-xs font-weight-bold">Start Date <span class="text-danger text-sm text-bold">*</span></label>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="date" class="form-control" id="promo_start_date" name="start_date">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label mb-0 text-xs font-weight-bold">End Date <span class="text-danger text-sm text-bold">*</span></label>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="date" class="form-control" id="promo_end_date" name="end_date">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label mb-0 text-xs font-weight-bold">Number of Allow Users <span class="text-danger text-sm text-bold">*</span></label>
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="number" class="form-control" id="promo_allow_user" name="allow_user" placeholder="Enter Number of Allow Users">
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label mb-0 text-xs font-weight-bold">Description <span class="text-danger text-sm text-bold">*</span></label>
                                        <div class="input-group input-group-outline mb-3">
                                            <textarea class="form-control" rows="3" id="promo_description" name="description"></textarea>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-primary float-end btn-md mt-3 mb-0 text-white updatePromoCode-info">
                                    <div id="updatePromoCode-loader" class="d-none">
                                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                    </div>
                                    <span>Update</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="deleteInfoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="deleteInfoModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered " role="document" style="">
                <div class="modal-content">
                    <div class="modal-body p-5">
                        <div class="d-flex justify-content-center">
                            <img src="{{ asset('portal/assets/img/Path 79277.png') }}" alt="icon"/>
                        </div>
                        <div class="text-center">
                            <h3>Are you sure?</h3>
                            <p class="text-dark font-weight-bold">You won't be able to revert this!</p>
                        </div>
                        <div class="conformation">
                            <div class="d-flex justify-content-center gap-2">
                                <button type="button" class="btn btn-primary float-end btn-md mt-3 mb-0 text-white removed-data">
                                    <div id="removedData-loader" class="d-none">
                                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                    </div>
                                    <span>YES DELETE IT</span>
                                </button>
                                <button type="button" class="btn btn-danger float-end btn-md mt-3 mb-0 text-white" data-bs-dismiss="modal" aria-label="Close">
                                    <span>CANCEL</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('portal/assets/js/plugins/dropzone.min.js') }}"></script>
    <script src="{{ asset('portal/assets/js/plugins/datatables.js') }}"></script>
    <script src="{{ asset('portal/assets/js/plugins/choices.min.js') }}"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/js/bootstrap.min.js"></script>
    <script>
        /*----------- Update Profile Start -----------*/
        $(document).on('click', '.edit-profile-info', function (e) {
            if ($('#divOne').length) {
                if ($('#divOne').css('display') === 'none') {
                    $('#divOne').show();
                    $('#divTwo').hide();
                } else {
                    $('#divOne').hide();
                    $('#divTwo').show();
                }
            }
        });
        $(document).on('change', '#imageUpload', function (e) {
            let actionType = 'post';
            let file_data = new FormData();
            let file = $(this)[0].files[0];
            file_data.append('image', file);
            file_data.append("_token", '{{csrf_token()}}');

            let loaderId = 'profileImage-loader';
            let hideDataId = 'profile-image-hide';
            let showDataClass = 'profile-image-show';
            let actionURL = $(this).attr('data-action-url');
            let processData = file_data;

            uploadFile(actionURL, actionType, processData, loaderId, hideDataId, showDataClass);
        });
        $(document).on('click', '.save-profile-info', function (e) {
            let actionType = 'post';
            let loaderId = 'saveProfile-loader';
            let actionURL = $(this).attr('data-action-url');
            let showRenderDataClass = 'profile-name-show';
            let processData = $('#saveProfileInfo-form').serialize();

            saveInfo(actionURL, actionType, processData, loaderId, null, showRenderDataClass, null, 'html');
        });
        /*----------- Update Profile End -----------*/

        /*----------- Update Password Start -----------*/
        togglePasswordVisibility("#current-password", "#toggle-current-password"); // Toggle visibility for the current password
        togglePasswordVisibility("#password", "#toggle-password"); // Toggle visibility for the new password
        togglePasswordVisibility("#password-confirmation", "#toggle-password-confirmation"); // Toggle visibility for the password confirmation

        $(document).on('click', '.change-password-info', function (e) {
            let actionType = 'post';
            let loaderId = 'changePassword-loader';
            let formId = 'changePasswordInfo-form';
            let actionURL = $(this).attr('data-action-url');
            let processData = $(`#${formId}`).serialize();

            saveInfo(actionURL, actionType, processData, loaderId, formId);
        });
        /*----------- Update Password End -----------*/

        /*----------- Placement Pricing Start -----------*/
        const placementPricingDatatable = new simpleDatatables.DataTable("#placementPricing-table", {
            searchable: false,
            fixedHeight: false,
            perPageSelect: false
        });
        $(document).on('click', '.addPlacementPricing-info', function (e) {
            let actionType = 'post';
            let loaderId = 'addPlacementPricing-loader';
            let actionURL = $(this).attr('data-action-url');
            let processData = $('#addPlacementPricing-form').serialize();

            saveInfo(actionURL, actionType, processData, loaderId);
        });
        $(document).on('click', '.editPlacementPricing-info', function (e) {
            let no_of_signs_start = $(this).attr('data-placement-pricing-no-of-signs-start');
            let no_of_signs_end = $(this).attr('data-placement-pricing-no-of-signs-end');
            let total_cost = $(this).attr('data-placement-pricing-total-cost');
            let drivers_pay = $(this).attr('data-placement-pricing-drivers-pay');
            let actionURL = $(this).attr('data-action-url');
            let showHide = 'updatePlacementPricing-form';
            let loaderId = 'editPlacementPricing-loader';

            // Set the action URL
            $('#no_of_signs_start').val(no_of_signs_start);
            $('#no_of_signs_end').val(no_of_signs_end);
            $('#total_cost').val(total_cost);
            $('#drivers_pay').val(drivers_pay);
            $('.updatePlacementPricing-info').attr('data-action-url', actionURL);
            $(`#${loaderId}`).removeClass('d-none');
            $(`#${showHide}`).addClass('d-none');
            $('#updatePlacementPricingModal').modal('show');

            // Show success notification after loading
            setTimeout(function () {
                $.notify({
                    title: 'Success!',
                    message: '<br>Placement pricing information retrieved successfully.',
                    icon: 'fa fa-check',
                }, {
                    type: 'success',
                    z_index: 2000,
                    animate: {
                        enter: 'animated bounceInDown',
                        exit: 'animated bounceOutUp'
                    }
                });

                $(`#${loaderId}`).addClass('d-none');
                $(`#${showHide}`).removeClass('d-none');
            }, 1000);
        });
        $(document).on('click', '.updatePlacementPricing-info', function (e) {
            let actionType = 'put';
            let loaderId = 'updatePlacementPricing-loader';
            let actionURL = $(this).attr('data-action-url');
            let processData = $('#updatePlacementPricing-form').serialize();

            saveInfo(actionURL, actionType, processData, loaderId);
        });
        /*----------- Placement Pricing End -----------*/

        /*----------- Guide Start -----------*/
        $(document).on('change', '.tutorialFor-info', function (e) {
            let guide_title = $(this).attr('data-guide-title');
            let guide_video = $(this).attr('data-guide-video');
            let showHide = 'updateGuideTutorial-main';
            let loaderId = 'viewGuideTutorial-loader';
            let previewGuide = 'previewGuide-tutorial';

            //Check if Tutorial exist
            $('#guide_title').val(guide_title);
            if (guide_video === '' || guide_video === '404') {
                $('#guide_tutorial').html('');
                $('.showTutorial-error').removeClass('d-none');
            } else {
                $('#guide_tutorial').val(guide_video);
                $('#guide_tutorial').html(`
                        <video controls style="width: 60%" class="border-radius-lg mb-3 showTutorial-info">
                            <source src="${guide_video}">
                        </video>
                    `);
                $('.showTutorial-error').addClass('d-none');
            }

            // Set the action URL
            $(`#${loaderId}`).removeClass('d-none');
            $(`#${showHide}`).addClass('d-none');
            $(`.${previewGuide}`).removeClass('d-none');

            // Show success notification after loading
            setTimeout(function () {
                $.notify({
                    title: 'Success!',
                    message: '<br>Guide tutorial information retrieved successfully.',
                    icon: 'fa fa-check',
                }, {
                    type: 'success',
                    z_index: 2000,
                    animate: {
                        enter: 'animated bounceInDown',
                        exit: 'animated bounceOutUp'
                    }
                });

                $(`#${loaderId}`).addClass('d-none');
                $(`#${showHide}`).removeClass('d-none');
            }, 1000);
        });
        $(document).on('change', '#fileUpload', function (e) {
            let file = $(this)[0].files[0];
            let showHide_previewGuide = 'previewGuide-tutorial';
            let showHide_tutorialInfo = 'showTutorial-info';
            let showHide_tutorialError = 'showTutorial-error';
            let loaderClass = 'previewGuideTutorial-loader';

            $(`.${showHide_previewGuide}`).addClass('d-none');
            $(`.${loaderClass}`).removeClass('d-none');

            setTimeout(function () {
                $(`.${loaderClass}`).addClass('d-none');
                if (file) {
                    const validVideoTypes = ['video/mp4', 'video/x-matroska', 'video/x-msvideo', 'video/quicktime', 'video/x-ms-wmv']; // Allowed video MIME types

                    if (validVideoTypes.includes(file.type)) {
                        const fileURL = URL.createObjectURL(file); // Create a URL for the video file

                        $('#guide_tutorial').html(`
                        <video controls style="width: 60%" class="border-radius-lg mb-3 showTutorial-info">
                            <source src="${fileURL}" type="${file.type}">
                        </video>
                    `);

                        $(`.${showHide_previewGuide}`).removeClass('d-none');
                        $(`.${showHide_tutorialInfo}`).removeClass('d-none');
                        $(`.${showHide_tutorialError}`).addClass('d-none');
                    } else {
                        $(`.${showHide_previewGuide}`).addClass('d-none');
                        $(`.${showHide_tutorialInfo}`).addClass('d-none');
                        $(`.${showHide_tutorialError}`).removeClass('d-none');
                        // Show error message for invalid file type
                        $.notify({
                            title: '<strong>Error!</strong>',
                            message: `<br>Please upload a valid video file (mp4, webm, ogg).`,
                            icon: 'fa fa-exclamation-triangle',
                        }, {
                            // settings
                            type: 'danger',
                            z_index: 2000,
                            animate: {
                                enter: 'animated bounceInDown',
                                exit: 'animated bounceOutUp'
                            }
                        });
                    }
                } else {
                    $.notify({
                        title: '<strong>Error!</strong>',
                        message: `<br>No file selected.`,
                        icon: 'fa fa-exclamation-triangle',
                    }, {
                        // settings
                        type: 'danger',
                        z_index: 2000,
                        animate: {
                            enter: 'animated bounceInDown',
                            exit: 'animated bounceOutUp'
                        }
                    });
                }
            }, 1000);
        });
        $(document).on('click', '.updateGuideTutorial-info', function (e) {
            let actionType = 'post';
            let loaderId = 'updateGuideTutorial-loader';
            let actionURL = $(this).attr('data-action-url');
            let processData = new FormData($('#updateGuideTutorial-form')[0]);

            uploadFile(actionURL, actionType, processData, loaderId);
        });
        /*----------- Guide Start -----------*/

        /*----------- Promo Code Start -----------*/
        const promoCodeDatatable = new simpleDatatables.DataTable("#promoCode-table", {
            searchable: false,
            fixedHeight: false,
            perPageSelect: false,
        });
        $(document).on('click', '.addPromoCode-info', function (e) {
            let actionType = 'post';
            let loaderId = 'addPromoCode-loader';
            let actionURL = $(this).attr('data-action-url');
            let processData = $('#addPromoCode-form').serialize();

            saveInfo(actionURL, actionType, processData, loaderId);
        });
        $(document).on('click', '.editPromoCode-info', function (e) {
            let title = $(this).attr('data-promo-title');
            let start_date = $(this).attr('data-promo-start-date');
            let end_date = $(this).attr('data-promo-end-date');
            let duration = $(this).attr('data-promo-duration');
            let amount = $(this).attr('data-promo-amount');
            let description = $(this).attr('data-promo-description');
            let allow_user = $(this).attr('data-promo-allow-user');
            let actionURL = $(this).attr('data-action-url');
            let showHide = 'updatePromoCode-form';
            let loaderId = 'editPromoCode-loader';

            // Set the action URL
            $('#promo_title').val(title);
            $('#promo_start_date').val(start_date);
            $('#promo_end_date').val(end_date);
            $('#promo_duration').val(duration);
            $('#promo_amount').val(amount);
            $('#promo_description').html(description);
            $('#promo_allow_user').val(allow_user);
            $('.updatePromoCode-info').attr('data-action-url', actionURL);
            $(`#${loaderId}`).removeClass('d-none');
            $(`#${showHide}`).addClass('d-none');
            $('#updatePromoCodeModal').modal('show');

            // Show success notification after loading
            setTimeout(function () {
                $.notify({
                    title: 'Success!',
                    message: '<br>Promo code information retrieved successfully.',
                    icon: 'fa fa-check',
                }, {
                    type: 'success',
                    z_index: 2000,
                    animate: {
                        enter: 'animated bounceInDown',
                        exit: 'animated bounceOutUp'
                    }
                });

                $(`#${loaderId}`).addClass('d-none');
                $(`#${showHide}`).removeClass('d-none');
            }, 1000);
        });
        $(document).on('click', '.updatePromoCode-info', function (e) {
            let actionType = 'put';
            let loaderId = 'updatePromoCode-loader';
            let actionURL = $(this).attr('data-action-url');
            let processData = $('#updatePromoCode-form').serialize();

            saveInfo(actionURL, actionType, processData, loaderId);
        });
        /*----------- Promo Code End -----------*/

        /*----------- Removed Data Start -----------*/
        $(document).on('click', '.delete-info', function (e) {
            let removedClass = $(this).attr('data-removed-class');
            let actionURL = $(this).attr('data-action-url');
            //let removedName = $(this).attr('data-removed-name');

            $('.removed-data').attr('data-removed-class', removedClass);
            $('.removed-data').attr('data-action-url', actionURL);
            //$('.removed-item-name').html(removedName);
            $('#deleteInfoModal').modal('show');
        });
        $(document).on('click', '.removed-data', function (e) {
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
    </script>
@endsection
