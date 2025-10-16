@extends("agent.layout.master")
@section('title')
    Settings
@endsection
@section('type')
    Agent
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

        /* Payment Method */
        .payment-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .payment-card.selected {
            transform: translateY(-5px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            border: 2px solid #2E5069;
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
                    <li data-tab="payment" class="{{ request('tab') == 'payment' ? 'active' : '' }} tab-link-update px-3 payment-tab-info">
                        <a href="#tab_payment" data-toggle="tab" class="font-weight-bold text-sm">Payment</a>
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
                                                <input type="file" id="imageUpload" data-action-url="{{ route('agent.setting.update.profile.image') }}">
                                                <label for="imageUpload"></label>
                                            </div>
                                        </span>
                                        <div id="profileImage-loader" class="d-none">
                                            <span class="spinner-border spinner-border-md" role="status" aria-hidden="true"></span>
                                        </div>
                                    </div>
                                    <div class="text-align-center  my-4">
                                        <h6 class="mb-0">{{ $settings['personal_information'] ? $settings['personal_information']->full_name ?? '' : '' }}</h6>
                                        <p class="text-sm font-weight-bold">Agent</p>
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
                                    <div class="col-4 gap-4">
                                        <p class="text-sm font-weight-bold">First Name</p>
                                        <p class="text-sm font-weight-normal">{{ $settings['personal_information'] ? $settings['personal_information']->first_name ?? '-' : '-' }}</p>
                                    </div>
                                    <div class="col-4 gap-4">
                                        <p class="text-sm font-weight-bold">Last Name</p>
                                        <p class="text-sm font-weight-normal">{{ $settings['personal_information'] ? $settings['personal_information']->last_name ?? '-' : '-' }}</p>
                                    </div>
                                    <div class="col-4 gap-4">
                                        <p class="text-sm font-weight-bold">Email:</p>
                                        <p class="text-sm font-weight-normal">{{ $settings['personal_information'] ? $settings['personal_information']->email ?? '-' : '-' }}</p>
                                    </div>
                                    <div class="col-4 gap-4">
                                        <p class="text-sm font-weight-bold">User Name</p>
                                        <p class="text-sm font-weight-normal">{{ $settings['personal_information'] ? $settings['personal_information']->user_name ?? '-' : '-' }}</p>
                                    </div>
                                    <div class="col-4 gap-4">
                                        <p class="text-sm font-weight-bold">Phone Number</p>
                                        <p class="text-sm font-weight-normal">{{ $settings['personal_information'] ? $settings['personal_information']->userDetailInfo?->phone_number ?? '-' : '-' }}</p>
                                    </div>
                                    <div class="col-4 gap-4">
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
                                            <label class="form-label mb-0 text-xs font-weight-bold">User Name</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" class="form-control" placeholder="Username" name="user_name"
                                                       value="{{ $settings['personal_information'] ? $settings['personal_information']->user_name ?? '' : '' }}">
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label mb-0 text-xs font-weight-bold">Phone Number</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="number" class="form-control" placeholder="000 000-0000" name="phone_number"
                                                       value="{{ $settings['personal_information'] ? $settings['personal_information']->userDetailInfo?->phone_number ?? '' : '' }}">
                                            </div>
                                        </div>
                                        <div class="col-6">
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
                                        <button type="button" class="btn btn-outline-primary btn-sl mb-0 mt-4 edit-profile-info">Cancel</button>
                                        <button type="button" class="btn btn-primary btn-sl mb-0 save-profile-info mt-4"
                                                data-action-url="{{ route('agent.setting.update.profile') }}">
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
                                            <button type="button" class="btn btn-primary btn-sl mb-0 change-password-info mt-4"
                                                    data-action-url="{{ route('agent.setting.change.profile.password') }}">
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
                    <div class="tab-pane {{ request('tab') == 'payment' ? 'active' : '' }}" id="tab_payment">
                        <div class="card p-3">
                            <div class="p-3 me-0 border-radius-lg" style="border: 1px solid rgb(208, 208, 208);">
                                <div class="d-flex justify-content-between mb-3">
                                    <h6>Payment Method</h6>
                                </div>
                                <form id="savePaymentMethodInfo-form">
                                    @csrf
                                    <input type="hidden" name="payment_method" id="selected_payment_method">
                                    <div class="row gap-4 m-2 border-radius-lg ">
                                        <div class="col-2 card payment-card payment-card-stripe" data-type="Stripe" data-action-url="{{ route('agent.setting.get.payment.method') }}" style="height: 75px;">
                                            <div class="d-flex justify-content-center my-auto py-2">
                                                <img alt="icon" src="{{ asset('portal/assets/img/Path 25168.png') }}" width="50%"/>
                                            </div>
                                        </div>
                                        <div class="col-2 card payment-card payment-card-paypal selected" data-type="PayPal" data-action-url="{{ route('agent.setting.get.payment.method') }}" style="height: 75px;">
                                            <div class="d-flex justify-content-center my-auto py-2">
                                                <img alt="icon" src="{{ asset('portal/assets/img/Group 54120.png') }}" width="50%"/>
                                            </div>
                                        </div>
                                        <div id="cardDetails-loader" class="text-center d-none" style="margin-left: 34px;">
                                            <img src="{{ asset('portal/assets/img/loader.gif') }}" width="120px" alt="loader"/>
                                        </div>
                                        <div class="row card-details px-0" style="display: block;">
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="https://js.stripe.com/v3/"></script>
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

        /*----------- Payment Start -----------*/
        $(document).ready(function () {
            let url = window.location.href;

            if (url.includes('tab=payment')) {
                $('.payment-card-stripe').one('click', function () {
                }).trigger('click');
            }
        });

        $(document).on('click', '.payment-tab-info', function (e) {
            $('.payment-card-stripe').click();
        });

        $(document).on('click', '.payment-card', function (e) {
            const $paymentCards = $(".payment-card");
            const paymentType = $(this).data("type");

            $paymentCards.removeClass("selected");
            $(this).addClass("selected");

            if (paymentType === "Stripe")
                $('#selected_payment_method').val('Stripe')
            else
                $('#selected_payment_method').val('PayPal')

            let actionType = 'post';
            let loaderId = 'cardDetails-loader';
            let actionURL = $(this).attr('data-action-url');
            let processData = {
                "_token": "{{ csrf_token() }}",
                "payment_method": paymentType,
            };
            let renderClass = 'card-details';
            let showDataType = paymentType;

            getInfo(actionURL, actionType, processData, loaderId, renderClass, null, showDataType);
        });

        $(document).on('click', '.save-paymentMethod-info', function (e) {
            e.preventDefault();
            $('#savePaymentMethod-loader').removeClass('d-none');
            $.get("{{ route('stripe.setupIntent') }}", function (res) {
                stripe.confirmCardSetup(res.client_secret, {
                    payment_method: {
                        card: cardNumber,
                        billing_details: {
                            name: "{{ auth()->user()->name }}",
                            email: "{{ auth()->user()->email }}"
                        }
                    }
                }).then(function (result) {
                    if (result.error) {
                        $('#card-errors').text(result.error.message);
                    } else {
                        let actionType = 'post';
                        let loaderId = 'savePaymentMethod-loader';
                        let actionURL = "{{ route('stripe.saveCard') }}";
                        let processData = {
                            "_token": "{{ csrf_token() }}",
                            'payment_method': result.setupIntent.payment_method
                        };

                        saveInfo(actionURL, actionType, processData, loaderId);
                    }
                });
            });
        });
        /*----------- Payment End -----------*/
    </script>
@endsection
