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
    <form id="updateOrders-form" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="order_id" value="{{ \Illuminate\Support\Facades\Crypt::encrypt($orderInfo->id) }}">
        @php
            $open_house_address_lat_long = json_decode($orderInfo->open_house_address_lat_long ?? '', true);
            $signs_pick_up_address_from_agent_lat_long = json_decode(
                $orderInfo->signs_pick_up_address_from_agent_lat_long ?? '',
                true,
            );
            $signs_drop_off_address_to_agent_lat_long = json_decode(
                $orderInfo->signs_drop_off_address_to_agent_lat_long ?? '',
                true,
            );
            $signs_location = json_decode($orderInfo->signs_location ?? '', true);
            $no_of_signs = explode('-', $orderInfo->no_of_signs ?? '');
            $afterDash = count($no_of_signs) > 0 ? (int) $no_of_signs[1] : 0;
        @endphp
        <div class="container-fluid py-4 createOrder-info">
            <h5 class="mb-3 px-3">Edit Order</h5>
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
                                        <input class="form-control pl-5 google-address" type="text"
                                            value="{{ $orderInfo->open_house_address ?? '' }}"
                                            placeholder="Open House Address" name="open_house_address"
                                            data-id="open_house_address" id="open_house_address" />
                                        <input type="hidden"
                                            value="{{ isset($open_house_address_lat_long['lat']) ? $open_house_address_lat_long['lat'] : '' }}"
                                            name="open_house_address_lat" id="open_house_address_lat" />
                                        <input type="hidden"
                                            value="{{ isset($open_house_address_lat_long['lng']) ? $open_house_address_lat_long['lng'] : '' }}"
                                            name="open_house_address_lng" id="open_house_address_lng" />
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
                                        value="{{ $orderInfo->open_house_address_date ?? '' }}"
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
                                            <option value="{{ $value }}"
                                                {{ $orderInfo->getAttributes()['open_house_address_time'] === $value ? 'selected' : '' }}>
                                                {{ $label }}</option>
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
                                            <option value="{{ $value }}"
                                                {{ $orderInfo->getAttributes()['open_house_address_sign_placement_time'] === $value ? 'selected' : '' }}>
                                                {{ $label }}</option>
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
                                        <input class="form-control pl-5 google-address" type="text"
                                            value="{{ $orderInfo->signs_pick_up_address_from_agent ?? '' }}"
                                            placeholder="Signs pick up address from agent"
                                            name="signs_pick_up_address_from_agent"
                                            data-id="signs_pick_up_address_from_agent"
                                            id="signs_pick_up_address_from_agent" />
                                        <input type="hidden"
                                            value="{{ isset($signs_pick_up_address_from_agent_lat_long['lat']) ? $signs_pick_up_address_from_agent_lat_long['lat'] : '' }}"
                                            name="signs_pick_up_address_from_agent_lat"
                                            id="signs_pick_up_address_from_agent_lat" />
                                        <input type="hidden"
                                            value="{{ isset($signs_pick_up_address_from_agent_lat_long['lng']) ? $signs_pick_up_address_from_agent_lat_long['lng'] : '' }}"
                                            name="signs_pick_up_address_from_agent_lng"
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
                                        value="{{ $orderInfo->signs_pick_up_address_from_agent_date ?? '' }}"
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
                                            <option value="{{ $value }}"
                                                {{ $orderInfo->getAttributes()['signs_pick_up_address_from_agent_time'] === $value ? 'selected' : '' }}>
                                                {{ $label }}</option>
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
                                        <input class="form-control pl-5 google-address" type="text"
                                            value="{{ $orderInfo->signs_drop_off_address_to_agent ?? '' }}"
                                            placeholder="Signs drop off address to agent"
                                            name="signs_drop_off_address_to_agent"
                                            data-id="signs_drop_off_address_to_agent"
                                            id="signs_drop_off_address_to_agent" />
                                        <input type="hidden"
                                            value="{{ isset($signs_drop_off_address_to_agent_lat_long['lat']) ? $signs_drop_off_address_to_agent_lat_long['lat'] : '' }}"
                                            name="signs_drop_off_address_to_agent_lat"
                                            id="signs_drop_off_address_to_agent_lat" />
                                        <input type="hidden"
                                            value="{{ isset($signs_drop_off_address_to_agent_lat_long['lng']) ? $signs_drop_off_address_to_agent_lat_long['lng'] : '' }}"
                                            name="signs_drop_off_address_to_agent_lng"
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
                                        value="{{ $orderInfo->signs_drop_off_address_to_agent_date ?? '' }}"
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
                                            <option value="{{ $value }}"
                                                {{ $orderInfo->getAttributes()['signs_drop_off_address_to_agent_time'] === $value ? 'selected' : '' }}>
                                                {{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-check form-check-info text-start">
                                    <input class="form-check-input" type="checkbox" value="Yes"
                                        name="signs_drop_off_address_to_agent_same_as_pick_up_address"
                                        id="flexCheckDefault" checked>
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
                                                @if ($orderInfo->placement_pricing_id === $no_of_signs_value->id)
                                                    <option data-sings-price="{{ $no_of_signs_value->total_cost ?? 0 }}"
                                                        data-sings-address-no="{{ $no_of_signs_value->no_of_signs_end ?? 0 }}"
                                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($no_of_signs_value->id) }}"
                                                        selected>{{ $no_of_signs_value->no_of_signs_start ?? 0 }}
                                                        - {{ $no_of_signs_value->no_of_signs_end ?? 0 }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-2">
                                    <button class="btn btn-light ms-2 w-95 text-start text-md">
                                        <b>$ <span class="signPrice-info">{{ $orderInfo->charges ?? '0' }}</span></b>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Dynamic Sign Adjustment Section - DISABLED in Edit Mode -->
                        <div class="row mt-3" id="dynamicSignAdjustment" style="display: none;">
                            <div class="col-12">
                                <label class="form-label mb-0 text-xs font-weight-bold">Sign Count (Read Only)</label>
                                <div class="d-flex align-items-center">
                                    <button type="button" class="btn btn-outline-secondary btn-sm" id="decreaseSigns" style="width: 35px; height: 35px;" disabled>
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <div class="mx-3 text-center">
                                        <span class="h5 text-primary font-weight-bold mb-0" id="currentSignCount">0</span>
                                    </div>
                                    <button type="button" class="btn btn-outline-secondary btn-sm" id="increaseSigns" style="width: 35px; height: 35px;" disabled>
                                        <i class="fas fa-plus"></i>
                                    </button>
                                    <span class="ms-3 text-muted" id="signCountInfo">(Base: 0-0, Additional: 0)</span>
                                </div>
                                
                                <div id="signLimitWarning" class="alert alert-info mt-2" style="display: none;">
                                    <i class="fas fa-info-circle"></i>
                                    <span id="warningText">You're adding extra signs beyond the base limit</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Additional Pricing Section - Show if there are additional signs -->
                        @if(isset($orderInfo) && $orderInfo->additional_cost > 0)
                        <div class="row mt-3">
                            <div class="col-12">
                                <div class="alert alert-info">
                                    <h6 class="text-info mb-2"><i class="fas fa-calculator"></i> Additional Sign Pricing</h6>
                                    <div class="row">
                                        <div class="col-6">
                                            <p class="text-sm mb-1"><strong>Base Package:</strong> {{ $orderInfo->placementPricing->no_of_signs_start ?? 0 }}-{{ $orderInfo->placementPricing->no_of_signs_end ?? 0 }} signs - ${{ number_format($orderInfo->placementPricing->total_cost ?? 0, 2) }}</p>
                                            <p class="text-sm mb-1"><strong>Additional Signs:</strong> {{ $orderInfo->additional_sign_count ?? 0 }} signs - ${{ number_format($orderInfo->additional_cost ?? 0, 2) }}</p>
                                        </div>
                                        <div class="col-6">
                                            <p class="text-sm mb-1"><strong>Total Signs:</strong> {{ $orderInfo->agent_requested_sign_count ?? 0 }}</p>
                                            <p class="text-sm mb-1"><strong>Total Cost:</strong> ${{ number_format($orderInfo->total_calculated_price ?? $orderInfo->charges, 2) }}</p>
                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        <small class="text-muted">
                                            <i class="fas fa-info-circle"></i>
                                            Additional signs cost $10 each beyond the base package limit.
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                        
                        <div class="singsAddress-info row">
                            @php($no_key = 0)
                            @for ($i = 1; $i <= $afterDash; $i++)
                                @php($no_key = $no_key + 1)
                                <div class="col-2">
                                    <label class="form-label mb-0 text-xs font-weight-bold">Sign
                                        {{ $no_key }}</label>
                                    <div class="form-group position-relative">
                                        <div class="position-relative">
                                            <input class="form-control pl-5 google-address pac-target-input"
                                                type="text" value="{{ $signs_location[$no_key]['address'] ?? '' }}"
                                                name="signs_value[{{ $no_key }}]" placeholder="Location"
                                                data-id="signs_value_{{ $no_key }}"
                                                id="signs_value_{{ $no_key }}" style=" padding-right: 30px;"
                                                autocomplete="off">
                                            <span class="position-absolute"
                                                style="top: 50%; right: 10px; transform: translateY(-50%); color: #9e9e9e;">
                                                <i class="fas fa-map-marker-alt"></i>
                                            </span>
                                            <input type="hidden" value="{{ $signs_location[$no_key]['lat'] ?? '' }}"
                                                name="signs_value_lat[{{ $no_key }}]"
                                                id="signs_value_{{ $no_key }}_lat">
                                            <input type="hidden" value="{{ $signs_location[$no_key]['lng'] ?? '' }}"
                                                name="signs_value_lng[{{ $no_key }}]"
                                                id="signs_value_{{ $no_key }}_lng">
                                        </div>
                                    </div>
                                </div>
                            @endfor
                        </div>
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
                                    name="instructions" rows="3">{{ $orderInfo->instructions ?? '' }}</textarea>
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




        $(document).on('change', '.noSigns-info', handleSignsChange);


        $(document).ready(function() {

            if ($('.noSigns-info').length) {
                $('.noSigns-info').trigger('change');
            }
        });



        function handleSignsChange() {
            let sings_price = $(this).find(':selected').attr('data-sings-price');
            let sings_address_no = parseInt($(this).find(':selected').attr('data-sings-address-no') ?? 0);

            let sings_price_show = 'signPrice-info';
            let sings_address_show = 'singsAddress-info';
            let loaderId = 'signInfo-loader';

            $(`#${loaderId}`).removeClass('d-none');
            $(`.${sings_price_show}`).html('');
            $(`.${sings_address_show}`).html('');

            setTimeout(function() {
                $(`#${loaderId}`).addClass('d-none');
                $(`.${sings_price_show}`).html(sings_price ?? '0');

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
                    @if (isset($orderInfo) && isset($signs_location))
                        // Make agent's requested sign count available to JavaScript
                        window.agentRequestedSignCount = {{ $orderInfo->agent_requested_sign_count ?? 0 }};
                        displayExistingSignLocations({!! json_encode($signs_location) !!}, sings_address_no);
                    @endif
                } else {

                    $(`.${sings_address_show}`).html('');
                }
            }, 1000);
        }

        /*----------- No of Signs End Faisal -----------*/



        /*----------- Order Review Start -----------*/
        //Get the response of order review
        $(document).on('click', '.orderReviewDetails-info', function(e) {
            let actionType = 'post';
            let loaderId = 'orderReviewDetails-loader';
            let reviewLoaderId = 'reviewOrder-loader';
            let hideDataClass = 'createOrder-info';
            let showDataClass = 'reviewOrder-info';
            let fileInput = $('.file-input')[0];
            let previewClass = 'previewImages';
            let actionURL = $(this).attr('data-action-url');

            // Update form data with dynamic sign fields
            updateFormDataForSubmission();

            let form = $('#updateOrders-form')[0];
            let processData = new FormData(form);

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

        //Show order page (on review page)
        $(document).on('click', '.removeUploadedImage-info', function(e) {
            let removeImage = $(this).attr('data-remove-image');
            let removeImageClass = $(this).attr('data-remove-image-class');
            let removeImageLoaderId = $(this).attr('data-remove-image-loader');
            let formID = 'updateOrders-form';

            $(`#${removeImageLoaderId}`).removeClass('d-none');

            setTimeout(function() {
                $(`#${formID}`).append(
                    `<input type="hidden" name="delete_image[]" value="${removeImage}">`);
                $(`.${removeImageClass}`).remove();
            }, 1000);
        });

        /*----------- Order Review End -----------*/

        /*----------- Update Order Start -----------*/
        $(document).on('click', '.orderUpdate-info', function(e) {
            let actionType = 'post';
            let loaderId = 'orderUpdate-loader';
            let actionURL = $(this).attr('data-action-url');
            let form = $('#updateOrders-form')[0];
            let processData = new FormData(form);

            updateOrderInfo(actionURL, actionType, processData, loaderId);
        });
        
        /*----------- Dynamic Sign Adjustment Start - DISABLED in Edit Mode -----------*/
        // Show current sign count but disable editing functionality
        
        // Override the form data function - no dynamic fields in edit mode
        function updateFormDataForSubmission() {
            // In edit mode, we don't allow changes to dynamic sign fields
            // The review will show existing order data as-is
            // No need to add dynamic fields to form data
        }

        // Initialize with existing order data for display only
        $(document).ready(function() {
            if ($('.noSigns-info').length && $('.noSigns-info').val()) {
                $('.noSigns-info').trigger('change');
                
                // Show existing order data for display only
                @if(isset($orderInfo) && $orderInfo->agent_requested_sign_count)
                    // Display current values but don't allow changes
                    $('#currentSignCount').text({{ $orderInfo->agent_requested_sign_count }});
                    $('#signCountInfo').text('(Base: {{ $orderInfo->placementPricing->no_of_signs_start ?? 0 }}-{{ $orderInfo->placementPricing->no_of_signs_end ?? 0 }}, Additional: {{ $orderInfo->additional_sign_count ?? 0 }})');
                    
                    // Show dynamic adjustment section if there are additional signs
                    @if($orderInfo->additional_cost > 0)
                        $('#dynamicSignAdjustment').show();
                        $('#pricingBreakdown').html(`
                            <strong>Current Pricing:</strong><br>
                            Base: ${{ $orderInfo->placementPricing->total_cost ?? 0 }}<br>
                            Additional: ${{ $orderInfo->additional_cost }}<br>
                            <strong>Total: ${{ $orderInfo->total_calculated_price ?? $orderInfo->charges }}</strong>
                        `);
                    @else
                        $('#pricingBreakdown').html(`
                            <strong>Current Pricing:</strong> ${{ $orderInfo->charges ?? 0 }} (within base limit)
                        `);
                    @endif
                @endif
            }
        });
        /*----------- Dynamic Sign Adjustment End -----------*/
        
        /*----------- Update Order Start -----------*/
    </script>
@endsection
