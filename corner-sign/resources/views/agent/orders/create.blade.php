@extends('agent.layout.master')
@section('title')
Orders
@endsection
@section('type')
Agent
@endsection
@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
        <li class="breadcrumb-item text-sm text-dark font-weight-bold" aria-current="page">Orders</li>
    </ol>
</nav>
@endsection
@section('style')
<style>
    .form-control:disabled {
        background-color: #ffffff !important;
        opacity: 1;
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

    .form-check:not(.form-switch) .form-check-input[type=checkbox]:after {
        transition: opacity .25s ease-in-out;
        font-family: "Font Awesome 5 Free";
        /* Ensure correct FontAwesome font */
        font-weight: 900;
        /* Use this for solid icons */
        content: "\f00c";
        /* Unicode for check icon */
        width: 100%;
        height: 100%;
        color: #fff;
        position: absolute;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 0.67rem;
        opacity: 0;
        /* Adjust based on visibility logic */
    }
</style>
<style>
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
        width: 100%;
        height: 100%;
        margin-left: 120px;
        /* margin-top: 190px; */
        position: absolute;
        z-index: 1;
        cursor: pointer;
        background: url("{{ asset('portal/assets/img/camera.svg') }}") center center no-repeat;
        background-size: 100%;
    }

    .tabbable-panel {
        border: 1px solid #eee;
        padding: 10px;
    }

    .tabbable-line>.nav-tabs {
        border: none;
        margin: 0px;
    }

    .tabbable-line>.nav-tabs>li {
        margin: 13px;
    }

    .tabbable-line>.nav-tabs>li>a {
        border: 0;
        margin-right: 0;
        color: #737373;
    }

    .tabbable-line>.nav-tabs>li>a>i {
        color: #a6a6a6;
    }

    /* .tabbable-line > .nav-tabs > li.open, .tabbable-line > .nav-tabs > li:hover {
                                                                                                                                                                                                                                                                                  border-bottom: 4px solid rgb(80,144,247);
                                                                                                                                                                                                                                                                                } */

    .tabbable-line>.nav-tabs>li.open>a,
    .tabbable-line>.nav-tabs>li:hover>a {
        border: 0;
        background: none !important;
        color: #2E5069;
    }

    .tabbable-line>.nav-tabs>li.open>a>i,
    .tabbable-line>.nav-tabs>li:hover>a>i {
        color: #a6a6a6;
    }

    .tabbable-line>.nav-tabs>li.open .dropdown-menu,
    .tabbable-line>.nav-tabs>li:hover .dropdown-menu {
        margin-top: 0;
    }

    .tabbable-line>.nav-tabs>li.active {
        border-bottom: 4px solid #2E5069;
        position: relative;
    }

    .tabbable-line>.nav-tabs>li.active>a {
        border: 0;
        color: #2E5069;
    }

    .tabbable-line>.nav-tabs>li.active>a>i {
        color: #404040;
    }

    .tabbable-line>.tab-content {
        margin-top: -3px;
        background-color: #fff;
        border: 0;
        border-top: 1px solid #eee;
        /* padding: 15px 0; */
    }

    .portlet .tabbable-line>.tab-content {
        padding-bottom: 0;
    }

     .col-2.border-radius-lg.py-3.mx-1.w-11 {
         width: 170px;
     }

 </style>
@endsection
@section('content')
<form id="addOrders-form" enctype="multipart/form-data">
    @csrf
    <div class="container-fluid py-4 createOrder-info">
        <h5 class="mb-3 px-3">Create Order</h5>
        <div class="row mx-3">
            <div class="card p-3 pb-3 px-4">
                <div class="order-details">
                    <h6>Order Details</h6>
                </div>
                <hr class="horizontal dark" />

                <div class="pickup-address-details">
                    <h6>Open House Address</h6>
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group position-relative">
                                <label class="form-label mb-0 text-xs font-weight-bold">Open House Address</label>
                                <div class="position-relative">
                                    <input class="form-control pl-5 google-address" type="text" value=""
                                        placeholder="Open House Address" name="open_house_address"
                                        data-id="open_house_address" id="open_house_address" />
                                    <input type="hidden" value="" name="open_house_address_lat"
                                        id="open_house_address_lat" />
                                    <input type="hidden" value="" name="open_house_address_lng"
                                        id="open_house_address_lng" />
                                    <span class="position-absolute"
                                        style="top: 50%; right: 10px; transform: translateY(-50%); color: #9e9e9e;">
                                        <i class="fas fa-map-marker-alt"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <label class="form-label mb-0 text-xs font-weight-bold">Date</label>
                            <div class="input-group input-group-outline mb-3">
                                <input type="date" class="form-control" placeholder="Date"
                                    name="open_house_address_date">
                            </div>
                        </div>
                        <div class="col-6">
                            <label class="form-label mb-0 text-xs font-weight-bold">Time</label>
                            <div class="dropdown d-inline mb-3" id="allOrders" style=" width: 230px;">
                                <select class="form-control" name="open_house_address_time"
                                    id="choices-open_house_address_time">
                                    <option value="">Select Time</option>
                                    @foreach ($times as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label mb-0 text-xs font-weight-bold">Sign Placement Time</label>
                            <div class="dropdown d-inline mb-3" id="allOrders" style=" width: 230px;">
                                <select class="form-control" name="open_house_address_sign_placement_time"
                                    id="choices-open_house_address_sign_placement_time">
                                    <option value="">Select Time</option>
                                    @foreach ($times as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <hr class="horizontal dark" />

                <div class="pickup-address-details">
                    <h6>Signs Pick Up Address From Agent</h6>
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group position-relative">
                                <label class="form-label mb-0 text-xs font-weight-bold">Signs pick up address from
                                    agent</label>
                                <div class="position-relative">
                                    <input class="form-control pl-5 google-address" type="text" value=""
                                        placeholder="Signs pick up address from agent"
                                        name="signs_pick_up_address_from_agent"
                                        data-id="signs_pick_up_address_from_agent"
                                        id="signs_pick_up_address_from_agent" />
                                    <input type="hidden" value="" name="signs_pick_up_address_from_agent_lat"
                                        id="signs_pick_up_address_from_agent_lat" />
                                    <input type="hidden" value="" name="signs_pick_up_address_from_agent_lng"
                                        id="signs_pick_up_address_from_agent_lng" />
                                    <span class="position-absolute"
                                        style="top: 50%; right: 10px; transform: translateY(-50%); color: #9e9e9e;">
                                        <i class="fas fa-map-marker-alt"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <label class="form-label mb-0 text-xs font-weight-bold">Date</label>
                            <div class="input-group input-group-outline mb-3">
                                <input type="date" class="form-control" placeholder="Date"
                                    name="signs_pick_up_address_from_agent_date">
                            </div>
                        </div>
                        <div class="col-6">
                            <label class="form-label mb-0 text-xs font-weight-bold">Time</label>
                            <div class="dropdown d-inline mb-3" id="allOrders" style=" width: 230px;">
                                <select class="form-control" name="signs_pick_up_address_from_agent_time"
                                    id="choices-signs_pick_up_address_from_agent_time">
                                    <option value="">Select Time</option>
                                    @foreach ($times as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <hr class="horizontal dark" />

                <div class="drop-off-address-details">
                    <h6>Signs Drop Off Address To Agent</h6>
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group position-relative">
                                <label class="form-label mb-0 text-xs font-weight-bold">Signs Drop Off Address To
                                    Agent</label>
                                <div class="position-relative">
                                    <input class="form-control pl-5 google-address" type="text" value=""
                                        placeholder="Signs drop off address to agent"
                                        name="signs_drop_off_address_to_agent"
                                        data-id="signs_drop_off_address_to_agent"
                                        id="signs_drop_off_address_to_agent" />
                                    <input type="hidden" value="" name="signs_drop_off_address_to_agent_lat"
                                        id="signs_drop_off_address_to_agent_lat" />
                                    <input type="hidden" value="" name="signs_drop_off_address_to_agent_lng"
                                        id="signs_drop_off_address_to_agent_lng" />
                                    <span class="position-absolute"
                                        style="top: 50%; right: 10px; transform: translateY(-50%); color: #9e9e9e;">
                                        <i class="fas fa-map-marker-alt"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <label class="form-label mb-0 text-xs font-weight-bold">Date</label>
                            <div class="input-group input-group-outline mb-3">
                                <input type="date" class="form-control" placeholder="Date"
                                    name="signs_drop_off_address_to_agent_date">
                            </div>
                        </div>
                        <div class="col-6">
                            <label class="form-label mb-0 text-xs font-weight-bold">Time</label>
                            <div class="dropdown d-inline mb-3" id="allOrders" style=" width: 230px;">
                                <select class="form-control" name="signs_drop_off_address_to_agent_time"
                                    id="choices-signs_drop_off_address_to_agent_time">
                                    <option value="">Select Time</option>
                                    @foreach ($times as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-check form-check-info text-start">
                                <input class="form-check-input" type="checkbox" value="Yes"
                                    name="signs_drop_off_address_to_agent_same_as_pick_up_address"
                                    id="flexCheckDefault">
                                <label class="form-check-label" for="flexCheckDefault">Same as pick up address</label>
                            </div>
                        </div>
                    </div>
                </div>
                <hr class="horizontal dark" />

                <div class="row">
                    <div class="col-12">
                        <label class="form-label mb-0 text-xs font-weight-bold">No of Signs</label>
                        <div class="d-flex">
                            <div class="col-10">
                                <div class="dropdown d-inline" id="allOrders" style=" width: 230px;">
                                    <select class="form-control noSigns-info" name="no_of_signs">
                                        <option value="">Select No of Signs</option>
                                        @foreach ($no_of_signs_values as $no_of_signs_value)
                                        <option data-sings-price="{{ $no_of_signs_value->total_cost ?? 0 }}"
                                            data-sings-address-no="{{ $no_of_signs_value->no_of_signs_end ?? 0 }}"
                                            value="{{ \Illuminate\Support\Facades\Crypt::encrypt($no_of_signs_value->id) }}">
                                            {{ $no_of_signs_value->no_of_signs_start ?? 0 }}
                                            - {{ $no_of_signs_value->no_of_signs_end ?? 0 }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-2">
                                <button type="button" class="btn btn-light ms-2 w-95 text-start text-md">
                                    <b>$ <span class="signPrice-info">0</span></b>
                                </button>
                            </div>
                        </div>
                    </div>

                     <!-- Dynamic Sign Adjustment Section -->
                     <div class="row mt-3" id="dynamicSignAdjustment" style="display: none;">
                         <div class="col-12">
                             <label class="form-label mb-0 text-xs font-weight-bold">Adjust Sign Count</label>
                             <div class="d-flex align-items-center">
                                 <button type="button" class="btn btn-outline-secondary btn-sm" id="decreaseSigns" style="width: 35px; height: 35px;">
                                     <i class="fas fa-minus"></i>
                                 </button>
                                 <div class="mx-3 text-center">
                                     <span class="h5 text-primary font-weight-bold mb-0" id="currentSignCount">0</span>
                                 </div>
                                 <button type="button" class="btn btn-outline-secondary btn-sm" id="increaseSigns" style="width: 35px; height: 35px;">
                                     <i class="fas fa-plus"></i>
                                 </button>
                                 <span class="ms-3 text-muted" id="signCountInfo">(Base: 0-0, Additional: 0)</span>
                             </div>
                             <div class="mt-2">
                                 <small class="text-info" id="pricingBreakdown">Select a placement tier first</small>
                             </div>
                             <div id="signLimitWarning" class="alert alert-info mt-2" style="display: none;">
                                 <i class="fas fa-info-circle"></i>
                                 <span id="warningText">You're adding extra signs beyond the base limit</span>
                             </div>
                         </div>
                     </div>
                    <div class="singsAddress-info row"></div>
                    <div id="signInfo-loader" class="d-none text-center mt-3">
                        <span class="spinner-border spinner-border-xl" role="status" aria-hidden="true"></span>
                    </div>

                </div>
                <hr class="horizontal dark" />

                <div class="row">
                    <h6>Attachments <span class="text-xs">(Optional)</span></h6>
                    <div class="col-12">
                        {{-- <div action="/file-upload" class="form-control dropzone" id="productImg"></div> --}}
                        <div class="col-12 mt-2">
                            <div class="upload-container">
                                <label for="fileUpload" class="upload-area">
                                    <div class="upload-icon">
                                        <img src="{{ asset('portal/assets/img/upload-svgrepo-com.svg') }}"
                                            alt="icon" />
                                        <p>Please upload pictures of your signs</p>
                                        <p class="pictureSelected-info d-none"
                                            style=" color: #2e5069; font-weight: bold; font-size: 13px; margin-top: 0; ">
                                            Pictures Selected</p>
                                    </div>
                                    <input type="file" id="fileUpload" name="attachments[]" class="file-input"
                                        multiple />
                                </label>
                            </div>

                        </div>
                    </div>
                </div>
                <hr class="horizontal dark" />

                <div class="row">
                    <h6>Instructions</h6>
                    <div class="col-12">
                        <div class="form-group">
                            <textarea class="form-control"
                                placeholder="Describe what your signs look like (color, size, etc) and you can also upload pictures"
                                name="instructions" rows="3"></textarea>
                        </div>
                    </div>
                </div>

                <div class="me-0">
                    <button type="button"
                        class="btn btn-primary float-end btn-md mt-3 mb-0 text-white orderReviewDetails-info"
                        data-action-url="{{ route('agent.orders.review.detail') }}">
                        <span>Review Details</span>
                        <div id="orderReviewDetails-loader" class="d-none">
                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid py-4 d-none" id="reviewOrder-loader">
        <div class="text-center mt-3">
            <span class="spinner-border spinner-border-xl" role="status" aria-hidden="true"
                style=" width: 70px; height: 70px; margin-top: 150px; "></span>
        </div>
    </div>
    <div class="container-fluid py-4 reviewOrder-info d-none"></div>
</form>
@endsection
@section('script')
<script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_API_KEY') }}&libraries=places" defer></script>
<script>
    // console.log('Script loaded successfully!'); // Test if script loads
    // console.log('jQuery version:', $.fn.jquery); // Test if jQuery is loaded
    /*----------- Upload Image Status Start -----------*/
    $(document).on('change', '#fileUpload', function(e) {
        let file = $(this)[0].files[0];

        if (file) {
            $('.pictureSelected-info').removeClass('d-none');
        } else {
            $('.pictureSelected-info').addClass('d-none');
        }
    });
    /*----------- Upload Image Status End -----------*/

    /*----------- Google Address Autofill Start -----------*/
    document.addEventListener("DOMContentLoaded", function() {
        // Wait for a Google script to load
        if (typeof google !== "undefined") {
            initAutocomplete();
        } else {
            let interval = setInterval(() => {
                if (typeof google !== "undefined") {
                    clearInterval(interval);
                    initAutocomplete();
                }
            }, 300);
        }
    });
    /*----------- Google Address Autofill Start -----------*/

    /*----------- No of Signs Start -----------*/
    // $(document).on('change', '.noSigns-info', function(e) {
    //     let sings_price = $(this).find(':selected').attr('data-sings-price');
    //     let sings_address_no = parseInt($(this).find(':selected').attr('data-sings-address-no') ?? 0);

    //     let sings_price_show = 'signPrice-info';
    //     let sings_address_show = 'singsAddress-info';
    //     let loaderId = 'signInfo-loader';

    //     let sings_address_data = '';

    //     for (let i = 1; i <= sings_address_no; i++) {
    //         sings_address_data += `
    //             <div class="col-2">
    //                 <label class="form-label mb-0 text-xs font-weight-bold">Sign ${i}</label>
    //                 <div class="form-group position-relative">
    //                     <div class="position-relative">
    //                         <input class="form-control pl-5 google-address" type="text" value="" name="signs_value[${i}]" placeholder="Location"
    //                             data-id="signs_value_${i}" id="signs_value_${i}" style=" padding-right: 30px;"/>
    //                         <span class="position-absolute" style="top: 50%; right: 10px; transform: translateY(-50%); color: #9e9e9e;">
    //                             <i class="fas fa-map-marker-alt"></i>
    //                         </span>
    //                         <input type="hidden" value="" name="signs_value_lat[${i}]" id="signs_value_${i}_lat"/>
    //                         <input type="hidden" value="" name="signs_value_lng[${i}]" id="signs_value_${i}_lng"/>
    //                     </div>
    //                 </div>
    //             </div>`;
    //     }

    //     // Show loader and clear content
    //     $(`#${loaderId}`).removeClass('d-none');
    //     $(`.${sings_price_show}`).html('');
    //     $(`.${sings_address_show}`).html('');

    //     // Simulate loading and display content
    //     setTimeout(function() {
    //         $(`#${loaderId}`).addClass('d-none');
    //         $(`.${sings_price_show}`).html(sings_price ?? '0');
    //         $(`.${sings_address_show}`).html(sings_address_data);

    //         // Call initAutocomplete after HTML is added
    //         initAutocomplete();
    //     }, 1000);
    // });
    /*----------- No of Signs End -----------*/

    /*----------- No of Signs Start By Faisal -----------*/

    $(document).on('change', '.noSigns-info', function(e) {
        let sings_price = $(this).find(':selected').attr('data-sings-price');
        let sings_address_no = parseInt($(this).find(':selected').attr('data-sings-address-no') ?? 0);

        let sings_price_show = 'signPrice-info';
        let sings_address_show = 'singsAddress-info';
        let loaderId = 'signInfo-loader';

        // Show loader
        $(`#${loaderId}`).removeClass('d-none');
        $(`.${sings_price_show}`).html('');
        $(`.${sings_address_show}`).html('');

        setTimeout(function() {
            $(`#${loaderId}`).addClass('d-none');
            $(`.${sings_price_show}`).html(sings_price ?? '0');

            // Only show map button if sings_address_no is greater than 0
            if (sings_address_no > 0) {
                let mapButtonHtml = `
                <div class="col-12">
                    <button type="button" class="btn btn-primary" onclick="openSignLocationMap(${sings_address_no})">
                        <i class="fas fa-map-marked-alt"></i> Select Sign Locations on Map
                    </button>
                    <div id="selectedSignsCount" class="mt-2 text-muted"></div>
                    <div id="signLocationsList" class="mt-3"></div>
                    <!-- Hidden inputs for coordinates will be added here -->
                    <div id="signHiddenInputs"></div>
                </div>
            `;
                $(`.${sings_address_show}`).html(mapButtonHtml);
            } else {
                // Clear the address show area if no signs needed
                $(`.${sings_address_show}`).html('');
            }
        }, 1000);
    });


    /*----------- No of Signs End Faisal -----------*/

    /*----------- Order Review Start -----------*/
    //Get the response of order review
    $(document).on('click', '.orderReviewDetails-info', function(e) {
        console.log('Review Details button clicked!');
        let actionType = 'post';
        let loaderId = 'orderReviewDetails-loader';
        let reviewLoaderId = 'reviewOrder-loader';
        let hideDataClass = 'createOrder-info';
        let showDataClass = 'reviewOrder-info';
        let fileInput = $('.file-input')[0];
        let previewClass = 'previewImages';
        let actionURL = $(this).attr('data-action-url');

        updateFormFiles();

        let form = $('#addOrders-form')[0];
        let processData = new FormData(form);

        // Debug: Check if files are being sent
        // console.log('Selected files count:', selectedFiles.length);
        // console.log('File input files count:', fileInput.files.length);


        if (!document.getElementById('flexCheckDefault').checked) {
            processData.set(
                'signs_drop_off_address_to_agent_same_as_pick_up_address',
                'No'
            );
        }
        //Review the order Info
        reviewOrderInfo(actionURL, actionType, processData, loaderId, showDataClass, 'html', reviewLoaderId,
            hideDataClass, fileInput, previewClass);
    });

    //Show order page (on review page)
    $(document).on('click', '.showOrder-info', function(e) {
        let loaderId = 'reviewOrder-loader';
        let hideDataClass = 'reviewOrder-info';
        let showDataClass = 'createOrder-info';

        $(`.${hideDataClass}`).addClass('d-none');
        $(`#${loaderId}`).removeClass('d-none');

        setTimeout(function() {
            $(`.${showDataClass}`).removeClass('d-none');
            $(`#${loaderId}`).addClass('d-none');
        }, 1000);
    });
    /*----------- Order Review End -----------*/

    /*----------- Payment Start -----------*/

    //Order Payment Info
    $(document).on('click', '.orderPayment-info', function(e) {
        let loaderId = 'orderPayment-loader';
        let modalId = 'paymentInfoModal';

        $(`#${loaderId}`).removeClass('d-none');

        setTimeout(function() {
            $(`#${modalId}`).modal('show');
            $(`#${loaderId}`).addClass('d-none');
        }, 1000);
    });

    //Payment Method Info
    $(document).on('click', '.paymentMethod-info', function(e) {
        let loaderId = 'cardDetail-loader';
        let showHideClass = 'cardDetail-info';
        let type = $(this).attr('data-method');
        $('#check_payment_method').val(type);

        $(`.${showHideClass}`).addClass('d-none');
        $(`#${loaderId}`).removeClass('d-none');

        setTimeout(function() {
            if (type === "Stripe") {
                $('.stripeDetail').removeClass('d-none');
                $('.paypalDetail').addClass('d-none');
            } else if (type === "PayPal") {
                $('.paypalDetail').removeClass('d-none');
                $('.stripeDetail').addClass('d-none');
            } else {}

            $(`#${loaderId}`).addClass('d-none');
            $(`.${showHideClass}`).removeClass('d-none');
        }, 1000);
    });

    //Order Payment Detail Info
    $(document).on('click', '.orderPaymentDetail-info', function(e) {
        let loaderId = 'orderPaymentDetail-loader';
        let hideClass = 'paymentInfo-show';
        let showClass = 'transferPayment-info';

        $(`#${loaderId}`).removeClass('d-none');

        setTimeout(function() {
            $(`#${loaderId}`).addClass('d-none');
            $(`.${hideClass}`).addClass('d-none');
            $(`.${showClass}`).removeClass('d-none');
        }, 1000);
    });

    //Promo Code Add
    $(document).on('click', '.promoCodeAdd-info', function(e) {
        let promoCode = $('.promoCode-info').val();
        let placementPriceId = $('.placementPriceId').val();
        let actionType = 'post';
        let loaderId = 'promoCodeAdd-loader';
        let actionURL = $(this).attr('data-action-url');
        let processData = {
            "_token": "{{ csrf_token() }}",
            "promo_code": promoCode,
            "placement_price_id": placementPriceId,
        };
        let renderClass = 'newOrderPayment-show';

        getInfo(actionURL, actionType, processData, loaderId, renderClass);
    });

    //Promo Code Remove
    $(document).on('click', '.promoCodeRemove-info', function(e) {
        let placementPriceId = $(this).attr('data-placementpricing-id');
        let promoCodeId = $(this).attr('data-promo-code-id');
        let removeInputValue = 'promoCode-info';
        let actionType = 'post';
        let loaderId = 'promoCodeRemove-loader';
        let actionURL = $(this).attr('data-action-url');
        let processData = {
            "_token": "{{ csrf_token() }}",
            "placement_price_id": placementPriceId,
            "promo_code_id": promoCodeId,
        };
        let renderClass = 'newOrderPayment-show';

        getInfo(actionURL, actionType, processData, loaderId, renderClass, removeInputValue);
    });

    //Transfer Payment and Generate Order
    $(document).on('click', '.transferPaymentGenerateOrder-info', function(e) {
        let selectedPaymentMethod = $('#check_payment_method').val();
        let form = $('#addOrders-form')[0];
        let processData = new FormData(form);
        let actionType = 'post';
        let loaderId = 'transferPaymentGenerateOrder-loader';
        let btnDisableTransferPayment = "_btn_transfer_payment";

        if (selectedPaymentMethod == 'Stripe') {
            let showModalId = 'transferPaymentSuccessInfoModal';
            let hideModalId = 'paymentInfoModal';
            let actionURL = $(this).attr('data-action-url');

            transferPaymentGenerateOrderInfo(actionURL, actionType, processData, loaderId, showModalId, hideModalId, btnDisableTransferPayment);
        }

        if (selectedPaymentMethod == 'PayPal') {
            let paypalActionURL = $(this).attr('data-action-url-paypal');

            handlePaypal(paypalActionURL, actionType, processData, loaderId, btnDisableTransferPayment);
        }
    });
    /*----------- Payment End -----------*/

    /*----------- Same as Pick Up Address Start -----------*/
    $(document).on('change', '#flexCheckDefault', function() {
        if ($(this).is(':checked')) {
            // Copy pickup values into drop-off fields once
            let pickup = $('#signs_pick_up_address_from_agent').val();
            let pickup_lat = $('#signs_pick_up_address_from_agent_lat').val();
            let pickup_lng = $('#signs_pick_up_address_from_agent_lng').val();

            $('#signs_drop_off_address_to_agent').val(pickup);
            $('#signs_drop_off_address_to_agent_lat').val(pickup_lat);
            $('#signs_drop_off_address_to_agent_lng').val(pickup_lng);
        } else {
            // Do not clear; allow user to keep or change drop-off freely
        }
    });

    /*----------- Same as Pick Up Address End -----------*/


    /*--------------- Upload Image Start ---------------*/
    // Array to store all selected files
    let selectedFiles = [];
    let fileCounter = 0;

    /*----------- Enhanced Upload Image Status Start -----------*/
    $(document).on('change', '#fileUpload', function(e) {
        let newFiles = Array.from($(this)[0].files);

        // Add new files to the existing array (don't replace, just add)
        newFiles.forEach(file => {
            // Check if file already exists to avoid duplicates
            let fileExists = selectedFiles.some(existingFile =>
                existingFile.file.name === file.name &&
                existingFile.file.size === file.size
            );

            if (!fileExists) {
                selectedFiles.push({
                    file: file,
                    id: fileCounter++,
                    preview: URL.createObjectURL(file)
                });
            }
        });

        // Update UI
        updateFileUploadUI();
        displayImagePreviews();

        // Clear the input to allow selecting the same files again if needed
        $(this).val('');
    });

    // Function to update the upload UI status
    function updateFileUploadUI() {
        if (selectedFiles.length > 0) {
            $('.pictureSelected-info').removeClass('d-none');
            $('.pictureSelected-info').text(`${selectedFiles.length} Picture(s) Selected`);
            updateUploadAreaAppearance();
        } else {
            $('.pictureSelected-info').addClass('d-none');
            updateUploadAreaAppearance();
        }
    }

    // Function to display image previews in upload area
    function displayImagePreviews() {
        // Create or update preview container below upload area
        let existingPreviewContainer = $('.upload-preview-container');
        if (existingPreviewContainer.length === 0) {
            $('.upload-container').after(
                '<div class="upload-preview-container mt-3"><div class="row preview-images-row"></div></div>');
        }

        let previewContainer = $('.preview-images-row');
        previewContainer.empty();

        selectedFiles.forEach((fileObj, index) => {
            let fileName = fileObj.file.name.length > 15 ? fileObj.file.name.substring(0, 15) + '...' : fileObj
                .file.name;
            let previewHtml = `
                    <div class="col-3 mb-3 text-center image-preview-${fileObj.id}">
                        <div class="position-relative">
                            <img src="${fileObj.preview}" class="border-radius-lg w-100" style="height: 180px; object-fit: cover; border: 2px solid #ddd;"/>
                            <button type="button" class="btn btn-sm btn-danger position-absolute remove-image-btn"
                                    data-file-id="${fileObj.id}"
                                    style="top: 5px; right: 5px; font-size: 10px; width: 25px; height: 25px; padding: 0; border-radius: 50%;">
                                ×
                            </button>
                        </div>
                        <p class="text-xs mt-2 mb-0" title="${fileObj.file.name}">${fileName}</p>
                    </div>
                `;
            previewContainer.append(previewHtml);
        });
    }

    // Remove individual image
    $(document).on('click', '.remove-image-btn', function(e) {
        e.preventDefault();
        let fileId = parseInt($(this).data('file-id'));

        // Remove from selectedFiles array
        selectedFiles = selectedFiles.filter(fileObj => fileObj.id !== fileId);

        // Remove preview element
        $(`.image-preview-${fileId}`).remove();

        updateFileUploadUI();
        updateFormFiles();
    });

    // Function to update the actual form files
    function updateFormFiles() {
        let fileInput = document.getElementById('fileUpload');
        let dt = new DataTransfer();

        console.log('Updating form files, selectedFiles count:', selectedFiles.length);

        selectedFiles.forEach(fileObj => {
            dt.items.add(fileObj.file);
            console.log('Adding file to DataTransfer:', fileObj.file.name);
        });

        fileInput.files = dt.files;
        console.log('Updated file input, files count:', fileInput.files.length);
    }

    // Update upload area appearance based on file selection
    function updateUploadAreaAppearance() {
        if (selectedFiles.length > 0) {
            $('.upload-area').addClass('has-files');
        } else {
            $('.upload-area').removeClass('has-files');
        }
    }

    // Function to display previews on review page
    function displayReviewPagePreviews() {
        // Find the review page preview container
        let reviewPreviewContainer = $('.reviewOrder-info .previewImages, .previewImages');

        console.log('Review container found:', reviewPreviewContainer.length);
        console.log('Files to display:', selectedFiles.length);

        if (reviewPreviewContainer.length && selectedFiles.length > 0) {
            reviewPreviewContainer.empty();

            selectedFiles.forEach((fileObj, index) => {
                let fileName = fileObj.file.name.length > 20 ? fileObj.file.name.substring(0, 20) + '...' :
                    fileObj.file.name;
                let reviewPreviewHtml = `
                        <div class="col-2 mb-3 text-center">
                            <img src="${fileObj.preview}" class="border-radius-lg w-100"
                                 style="height: 100px; object-fit: cover; border: 2px solid #ddd;"/>
                            <p class="text-xs mt-1 mb-0" title="${fileObj.file.name}">${fileName}</p>
                        </div>
                    `;
                reviewPreviewContainer.append(reviewPreviewHtml);
            });

            // Show the "New Attachments" section if it was hidden
            $('.previewImages').closest('.row').show();
        } else if (selectedFiles.length === 0) {
            // Hide the new attachments section if no files
            $('.previewImages').closest('.row').hide();
        }
    }

    // Clean up object URLs when page unloads to prevent memory leaks
    $(window).on('beforeunload', function() {
        selectedFiles.forEach(fileObj => {
            URL.revokeObjectURL(fileObj.preview);
        });
    });
    /*----------- Enhanced Upload Image Status End -----------*/
</script>
@endsection