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
            margin-top: 0px;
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
    <div class="container-fluid py-4">
        <div class="row mx-3 mb-3">
            <div class="d-lg-flex">
                <h5>Order Details</h5>
            </div>
        </div>
        <div class="row card py-2 pb-3 mx-3">
            <div class="col-lg-12 col-md-10 col-12 m-auto ">
                <!-- Image container -->
                <div class="border-radius-lg pt-1 position-relative pb-3">
                    <img src="{{ asset('portal/assets/img/Group 54114.png') }}" class="w-100 img-fluid"
                        alt="Header Image" />
                </div>

                <!-- Card content -->
                <div class="card mt-n7 mx-5">
                    <div class="card-body">
                        <div class="row">
                            <div class="d-flex text-align-center">
                                <div class="col-1">
                                    <h5 class="text-primary me-auto font-weight-bold mb-0">{{ $orderInfo->order_id ?? '' }}
                                    </h5>
                                    <p class="mb-0 text-xs pt-1">Order ID</p>
                                </div>
                                <div class="col-4">
                                    <span
                                        class="badge {{ $orderInfo->request_status === 'Cancelled' ? 'badge-danger' : 'badge-info' }} ms-2 rounded-pill">
                                        Order type - {{ $orderInfo->request_status ?? '-' }}
                                    </span>

                                    <span
                                        class="badge {{ $orderInfo->status === 'Cancelled' ? 'badge-danger' : 'badge-info' }} ms-2 rounded-pill">{{ $orderInfo->status ?? '-' }}
                                    </span>
                                    @if ($orderInfo->status === 'Completed' || $orderInfo->status === 'Cancelled')
                                        <button type="button" class="btn btn-sm btn-success px-3 mb-0 py-2" disabled>
                                            <span>
                                                <img alt="icon" src="{{ asset('portal/assets/img/chat_white.svg') }}"
                                                    style="width: 20px;">
                                                <span class="text-md">Chat</span>
                                            </span>
                                        </button>
                                    @else
                                        <a href="{{ route('agent.chat', ['order_id' => $orderInfo->id]) }}">
                                            <button type="button" class="btn btn-sm btn-success px-3 mb-0 py-2">
                                                <span>
                                                    <img alt="icon"
                                                        src="{{ asset('portal/assets/img/chat_white.svg') }}"
                                                        style="width: 20px;">
                                                    <span class="text-md">Chat</span>
                                                </span>
                                            </button>
                                        </a>
                                    @endif
                                </div>
                                <div class="col-7 mt-n7 text-end">
                                    <img alt="icon" src="{{ asset('portal/assets/img/Main design.png') }}"
                                        width="200px" />
                                </div>
                            </div>
                        </div>

                        <div class="row mt-1">
                            <h6>Order</h6>
                            <hr class="horizontal dark my-3">
                            <div class="row">
                                <div class="col-6">
                                    <div class="row">
                                        <div class="col-6">
                                            <p class="text-sm font-weight-normal pb-0">Open House Address:</p>
                                        </div>
                                        <div class="col-6">
                                            <p class="text-sm font-weight-bold">{{ $orderInfo->open_house_address ?? '' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="row">
                                                <div class="col-6">
                                                    <p class="text-sm font-weight-normal pb-0">Date :</p>
                                                </div>
                                                <div class="col-6">
                                                    <p class="text-sm font-weight-bold">
                                                        {{ $orderInfo->open_house_address_date ?? '' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="row">
                                                <div class="col-6">
                                                    <p class="text-sm font-weight-normal pb-0">Time :</p>
                                                </div>
                                                <div class="col-6">
                                                    <p class="text-sm font-weight-bold">
                                                        {{ $orderInfo->open_house_address_time ?? '' }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr class="horizontal dark my-3">
                            <div class="row">
                                <div class="col-6">
                                    <div class="row">
                                        <div class="col-6">
                                            <p class="text-sm font-weight-normal pb-0">Signs Placement Time:</p>
                                        </div>
                                        <div class="col-6">
                                            <p class="text-sm font-weight-bold">
                                                {{ $orderInfo->open_house_address_sign_placement_time ?? '' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr class="horizontal dark my-3">
                        <div class="row">
                            <div class="col-6">
                                <div class="row">
                                    <div class="col-6">
                                        <p class="text-sm font-weight-normal pb-0">Signs Pick Up Address From Agent:</p>
                                    </div>
                                    <div class="col-6">
                                        <p class="text-sm font-weight-bold">
                                            {{ $orderInfo->signs_pick_up_address_from_agent ?? '' }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="row">
                                            <div class="col-6">
                                                <p class="text-sm font-weight-normal pb-0">Date :</p>
                                            </div>
                                            <div class="col-6">
                                                <p class="text-sm font-weight-bold">
                                                    {{ $orderInfo->signs_pick_up_address_from_agent_date ?? '' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="row">
                                            <div class="col-6">
                                                <p class="text-sm font-weight-normal pb-0">Time :</p>
                                            </div>
                                            <div class="col-6">
                                                <p class="text-sm font-weight-bold">
                                                    {{ $orderInfo->signs_pick_up_address_from_agent_time ?? '' }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr class="horizontal dark my-3">
                        <div class="row">
                            <div class="col-6">
                                <div class="row">
                                    <div class="col-6">
                                        <p class="text-sm font-weight-normal pb-0">Signs Drop Off Address To Agent:</p>
                                    </div>
                                    <div class="col-6">
                                        <p class="text-sm font-weight-bold">
                                            {{ $orderInfo->signs_drop_off_address_to_agent ?? '' }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="row">
                                            <div class="col-6">
                                                <p class="text-sm font-weight-normal pb-0">Date :</p>
                                            </div>
                                            <div class="col-6">
                                                <p class="text-sm font-weight-bold">
                                                    {{ $orderInfo->signs_drop_off_address_to_agent_date ?? '' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="row">
                                            <div class="col-6">
                                                <p class="text-sm font-weight-normal pb-0">Time :</p>
                                            </div>
                                            <div class="col-6">
                                                <p class="text-sm font-weight-bold">
                                                    {{ $orderInfo->signs_drop_off_address_to_agent_time ?? '-' }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 mt-3">
                            <div class="row">
                                <div class="col-6">
                                    <p class="text-sm font-weight-bold pb-0">No of Signs:</p>
                                </div>
                                <div class="col-6">
                                    <p class="text-sm font-weight-normal">{{ $orderInfo->no_of_signs ?? '' }}</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Dynamic Sign Adjustment Details - Show if there are additional signs -->
                        @if($orderInfo->additional_cost > 0)
                        <div class="col-12 mt-3">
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
                        @endif
                    </div>
                    <hr class="horizontal dark my-3">
                    <div class="row">
                        <div class="row mx-2">
                            @foreach (json_decode($orderInfo->signs_location, true) ?? [] as $key => $signs_value)
                                @if ($signs_value !== null)
                                    <div class="col-2 border-radius-lg py-3 mx-1 w-11 mb-2"
                                        style="border: 1px solid rgb(194, 194, 194);">
                                        <div class="d-flex justify-content-center">
                                            <img alt="icon" src="{{ asset('portal/assets/img/signs.png') }}"
                                                width="50px" />
                                        </div>
                                        <h6 class="text-center mb-0">Sign {{ $loop->iteration }}</h6>
                                        <p class="text-center">{{ $signs_value['address'] ?? '' }}</p>
                                    </div>
                                @endif
                            @endforeach
                            <div class="col-2 border-radius-lg py-3 mx-1 w-11 mb-2 viewSignLocations-info"
                                style="border: 2px solid #007bff; padding: 35px !important; cursor: pointer; background-color: #f8f9fa; transition: all 0.3s ease;"
                                onclick="viewSignLocationsOnMap()"
                                onmouseover="this.style.backgroundColor='#e3f2fd'; this.style.transform='scale(1.05)'"
                                onmouseout="this.style.backgroundColor='#f8f9fa'; this.style.transform='scale(1)'">
                                <div class="d-flex justify-content-center">
                                    <img alt="icon" src="{{ asset('portal/assets/img/signs.png') }}"
                                        width="80px" />
                                </div>
                                <h6 class="text-center mb-0">All Signs</h6>
                                <p class="text-center text-xs text-primary mb-0">Click to View on Map</p>
                            </div>
                        </div>

                        <hr class="horizontal dark my-3">
                        <h6 class="mx-3">Attachments</h6>
                        <hr class="horizontal dark my-3 mb-4">
                        <div class="row mb-3 mx-0 previewImages">
                            @foreach (json_decode($orderInfo->attachments, true) ?? [] as $key => $attachment)
                                <div class="col-2 mb-3">
                                    <img alt="icon" src="{{ $orderInfo->getOrderPic($attachment) }}"
                                        class="border-radius-lg w-100" />
                                </div>
                            @endforeach
                        </div>

                        <hr class="horizontal dark my-3">
                        <h6 class="mx-3">Sign Placed Images</h6>
                        <hr class="horizontal dark my-3 mb-4">
                        <div class="row mb-3 mx-0 previewImages">
                            @foreach (json_decode($orderInfo->sign_placed, true) ?? [] as $key => $sign_placed)
                                <div class="col-2 mb-3">
                                    <img alt="icon" src="{{ $orderInfo->getOrderPic($sign_placed) }}"
                                        class="border-radius-lg w-100" />
                                </div>
                            @endforeach
                        </div>

                        <hr class="horizontal dark my-3">
                        <h6 class="mx-3">Sign Dropoff Images</h6>
                        <hr class="horizontal dark my-3 mb-4">
                        <div class="row mb-3 mx-0 previewImages">
                            @foreach (json_decode($orderInfo->sign_dropoff, true) ?? [] as $key => $sign_dropoff)
                                <div class="col-2 mb-3">
                                    <img alt="icon" src="{{ $orderInfo->getOrderPic($sign_dropoff) }}"
                                        class="border-radius-lg w-100" />
                                </div>
                            @endforeach
                        </div>

                        <div class="row mt-3 mx-2">
                            <h6>Instructions</h6>
                            <hr class="horizontal dark my-2">
                            <p class="text-secondary text-sm">
                                {{ $orderInfo->instructions ?? '' }}
                            </p>
                        </div>

                        @if ($orderInfo->status === 'Signs Placed For Open House')
                            <form id="reviewOrderForm-{{ $orderInfo->id }}"
                                action="{{ route('orders.approve-or-complete', $orderInfo->id) }}" method="POST"
                                class="d-inline">
                                @csrf
                                <input type="hidden" name="action" value="review">
                                <input type="hidden" name="feedback" id="feedbackInput">
                                
                                <button style="margin-left: 10px;" type="button" class="btn btn-warning"
                                    onclick="reviewWork({{ $orderInfo->id }})">
                                    <i class="fas fa-redo"></i> Review
                                </button>
                            </form>
                            
                            <form id="completeOrderForm-{{ $orderInfo->id }}"
                                action="{{ route('orders.approve-or-complete', $orderInfo->id) }}" method="POST"
                                class="d-inline">
                                @csrf
                                <input type="hidden" name="action" value="approve">
                                <input type="hidden" name="driver_tip" id="driverTipInput">
                                <input type="hidden" name="rating" id="ratingInput">
                                <input type="hidden" name="comments" id="commentsInput">
                                
                                <button style="margin-left: 10px;" type="button" class="btn btn-success"
                                    onclick="@if ($orderInfo->request_status === 'Sign Pickup only') showDriverTipModal({{ $orderInfo->id }}) @else $('#completeOrderForm-{{ $orderInfo->id }}').submit() @endif">
                                    <i class="fas fa-check"></i> Approve Placement
                                </button>
                            </form>
                        @endif

                        @if ($orderInfo->status === 'Signs Dropped Off To Agent')
                            <form id="completeOrderForm-{{ $orderInfo->id }}"
                                action="{{ route('orders.approve-or-complete', $orderInfo->id) }}" method="POST"
                                class="d-inline">
                                @csrf
                                <input type="hidden" name="driver_tip" id="driverTipInput">
                                <input type="hidden" name="rating" id="ratingInput">
                                <input type="hidden" name="comments" id="commentsInput">
                                <button style="margin-left: 10px;" type="button" class="btn btn-primary"
                                    onclick="showDriverTipModal({{ $orderInfo->id }})">
                                    <i class="fas fa-flag-checkered"></i> Complete Order
                                </button>
                            </form>
                        @endif

                        <!-- Driver Tip Modal -->
                        <div class="modal fade" id="driverTipModal" tabindex="-1" aria-labelledby="driverTipLabel"
                            aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content p-3 text-center">
                                    <!-- Close Button (top-right corner) -->
                                    <button type="button" class="btn-close position-absolute end-0 m-3"
                                        data-bs-dismiss="modal" aria-label="Close"></button>

                                    <!-- Top Icon -->
                                    <div class="mb-3">
                                        <img src="{{ asset('portal/assets/img/payment.png') }}" alt="Driver Tip Icon"
                                            style="width: 60px; height: 60px;">
                                    </div>

                                    <!-- Heading -->
                                    <h5 class="fw-bold" id="driverTipLabel">Driver's Tip</h5>
                                    <p class="text-muted mb-3">Show your Appreciation</p>

                                    <!-- Dynamic Amount Box -->
                                    <div class="bg-light rounded py-3 mb-3" style="font-size: 2rem; font-weight: bold;"
                                        id="dynamicTipAmount">
                                        $0
                                    </div>

                                    <!-- Input -->
                                    <div class="input-group mb-3">
                                        <span class="input-group-text">$</span>
                                        <input type="number" class="form-control" id="driverTipAmount" placeholder="20"
                                            min="0" oninput="updateTipAmount(this.value)">
                                    </div>

                                    <!-- Submit -->
                                    <button type="button" class="btn btn-dark w-100"
                                        onclick="submitWithTip()">Submit</button>
                                </div>
                            </div>
                        </div>
                        {{-- Tip Model End --}}

                        {{-- Feedback Model Start --}}
                        <div class="modal fade" id="feedbackModal" tabindex="-1" aria-labelledby="feedbackLabel"
                            aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content"
                                    style="border-radius:15px; padding:25px; text-align:center; position:relative;">
                                    <!-- Close Button -->
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                                        style="position:absolute; top:15px; right:15px;"></button>

                                    <!-- Illustration -->
                                    <div style="margin-bottom:15px;">
                                        <img src="{{ asset('portal/assets/img/payment.png') }}" alt="Feedback Icon"
                                            style="width:100px; height:100px;">
                                    </div>

                                    <!-- Heading -->
                                    <h5 id="feedbackLabel" style="font-weight:600; margin-bottom:5px;">Give Feedback</h5>
                                    <p style="color:gray; font-size:14px; margin-bottom:20px;">How was your experience?</p>

                                    <!-- Rating -->
                                    <div class="star-rating mb-3" style="font-size:28px; color:#f5c518;">
                                        <span class="star" data-value="1">★</span>
                                        <span class="star" data-value="2">★</span>
                                        <span class="star" data-value="3">★</span>
                                        <span class="star" data-value="4">★</span>
                                        <span class="star" data-value="5">★</span>
                                        <input type="hidden" id="ratingValue" name="rating" value="5">
                                    </div>

                                    <!-- Comments -->
                                    <div class="mb-3">
                                        <textarea class="form-control" id="feedbackComments" rows="3" placeholder="Type here..."
                                            style="resize:none; border-radius:10px; border:1px solid #ccc; padding:10px; font-size:14px;"></textarea>
                                    </div>

                                    <!-- Submit Button -->
                                    <button type="button" class="btn btn-dark w-100" onclick="submitFeedback()"
                                        style="border-radius:10px; padding:10px; font-weight:500;">Submit Feedback</button>
                                </div>
                            </div>
                        </div>
                        {{-- Feedback Model End --}}

                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Google Maps Modal for Viewing Sign Locations -->
    <div class="modal fade" id="viewSignLocationsModal" tabindex="-1" role="dialog" aria-labelledby="viewSignLocationsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewSignLocationsModalLabel">
                        <i class="fas fa-map-marked-alt"></i> Sign Locations View
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <strong>View Mode:</strong> This map shows all sign locations for this order. You can zoom, pan, and click on markers to see details.
                    </div>
                    <div class="map-controls mb-3">
                        <div class="row">
                            <div class="col-md-8">
                                <input id="viewMap-search-input" class="form-control" type="text" placeholder="Search for a location..." readonly>
                            </div>
                            <div class="col-md-4">
                                <button class="btn btn-info btn-sm" onclick="fitMapToAllMarkers()">
                                    <i class="fas fa-expand-arrows-alt"></i> Fit to All Markers
                                </button>
                            </div>
                        </div>
                        <div class="mt-2">
                            <span class="badge badge-info">Signs Displayed: <span id="viewSignCount">0</span></span>
                        </div>
                    </div>
                    <div id="viewSignMap" style="height: 500px; width: 100%;"></div>
                    <div id="viewSignLocationSummary" class="mt-3"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection

<script>
    // Make sign locations available to JavaScript
    window.orderSignLocations = @json(json_decode($orderInfo->signs_location, true) ?? []);
</script>

<script>
    // Add this to your JavaScript file or script section
    document.addEventListener('DOMContentLoaded', function() {
        // For approve placement button
        const approveForms = document.querySelectorAll('form[action*="approve-or-complete"]');

        approveForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                const statusText = form.querySelector('button').textContent.includes(
                        'Approve') ?
                    'approve this placement' :
                    'mark this order as complete';

                // Show confirmation modal instead of basic confirm
                if (!confirm(`Are you sure you want to ${statusText}?`)) {
                    e.preventDefault();
                }
            });
        });
    });
</script>


<script>
    function showTransferPayment(orderId) {
        const paymentSection = document.querySelector('.transferPayment-info');
        if (paymentSection) {
            paymentSection.classList.remove('d-none');
            paymentSection.scrollIntoView({
                behavior: 'smooth'
            });

            // Store orderId in a hidden input or as a data attribute if needed
            document.getElementById('completeOrderId').value = orderId;
        }
    }

    document.addEventListener("DOMContentLoaded", function() {
        document.querySelector('.transferPaymentGenerateOrder-info')?.addEventListener('click', function() {
            const orderId = document.getElementById('completeOrderId').value;
            const form = document.getElementById(`completeOrderForm-${orderId}`);
            if (form) {
                form.submit();
            }
        });
    });
</script>

{{-- TIP model script --}}
<script>
    function showDriverTipModal(orderId) {
        // Store orderId in data attribute
        $('#driverTipModal').data('order-id', orderId);

        // Show the modal
        var modal = new bootstrap.Modal(document.getElementById('driverTipModal'));
        modal.show();
    }

    function submitWithTip() {
        // Get the tip amount
        const tipAmount = $('#driverTipAmount').val() || 0;

        // Set the tip value in the hidden input
        $('#driverTipInput').val(tipAmount);

        // Get the order ID from modal data
        const orderId = $('#driverTipModal').data('order-id');

        // Submit the form
        $(`#completeOrderForm-${orderId}`).submit();

        // Hide the modal
        var modal = bootstrap.Modal.getInstance(document.getElementById('driverTipModal'));
        modal.hide();
    }

    // Update the displayed tip amount in real-time
    function updateTipAmount(amount) {
        const displayAmount = amount || 0;
        document.getElementById('dynamicTipAmount').textContent = `$${displayAmount}`;
    }

    // Combined and optimized functions
    function showDriverTipModal(orderId) {
        // Reset the input and display
        document.getElementById('driverTipAmount').value = '';
        document.getElementById('dynamicTipAmount').textContent = '$0';

        // Store orderId in data attribute
        $('#driverTipModal').data('order-id', orderId);

        // Show the modal
        var modal = new bootstrap.Modal(document.getElementById('driverTipModal'));
        modal.show();
    }

    function submitWithTip() {
        // Get the tip amount
        const tipAmount = $('#driverTipAmount').val() || 0;

        // Set the tip value in the hidden input
        $('#driverTipInput').val(tipAmount);

        // Hide the tip modal
        var tipModal = bootstrap.Modal.getInstance(document.getElementById('driverTipModal'));
        tipModal.hide();

        // Show feedback modal after a slight delay
        setTimeout(() => {
            var feedbackModal = new bootstrap.Modal(document.getElementById('feedbackModal'));
            feedbackModal.show();
        }, 300);
    }

    function submitFeedback() {
        const rating = $('#ratingValue').val();
        const comments = $('#feedbackComments').val();

        // Set the hidden input values
        $('#ratingInput').val(rating);
        $('#commentsInput').val(comments);
        console.log(rating, comments);
        // Get the order ID from modal data
        const orderId = $('#driverTipModal').data('order-id');

        // Submit the form
        $(`#completeOrderForm-${orderId}`).submit();

        // Hide the feedback modal
        var feedbackModal = bootstrap.Modal.getInstance(document.getElementById('feedbackModal'));
        feedbackModal.hide();

        // Show success message
        showToast('Thank you for your feedback!', 'success');
    }
    // Star rating and tip amount display functions remain the same
    document.addEventListener('DOMContentLoaded', function() {
        const stars = document.querySelectorAll('.star-rating .star');

        stars.forEach(star => {
            star.addEventListener('click', function() {
                const value = this.getAttribute('data-value');
                document.getElementById('ratingValue').value = value;

                stars.forEach((s, index) => {
                    s.style.color = index < value ? '#f5c518' : '#e4e5e9';
                });
            });
        });
    });

    function updateTipAmount(amount) {
        document.getElementById('dynamicTipAmount').textContent = `$${amount || 0}`;
    }

    // Review functions with beautiful modals
    function reviewWork(orderId) {
        showRejectModal(orderId);
    }

    function showApproveModal(orderId) {
        const modal = document.getElementById('approveReviewModal');
        const orderIdInput = document.getElementById('approveOrderId');
        orderIdInput.value = orderId;
        
        // Show the modal
        const bsModal = new bootstrap.Modal(modal);
        bsModal.show();
    }

    function showRejectModal(orderId) {
        const modal = document.getElementById('rejectReviewModal');
        const orderIdInput = document.getElementById('rejectOrderId');
        orderIdInput.value = orderId;
        
        // Clear previous feedback
        document.getElementById('rejectFeedback').value = '';
        
        // Show the modal
        const bsModal = new bootstrap.Modal(modal);
        bsModal.show();
    }

    function confirmApprove() {
        const orderId = document.getElementById('approveOrderId').value;
        const form = document.getElementById(`reviewOrderForm-${orderId}`);
        const actionInput = document.createElement('input');
        actionInput.type = 'hidden';
        actionInput.name = 'action';
        actionInput.value = 'approve';
        form.appendChild(actionInput);
        form.submit();
    }

    function confirmReject() {
        const orderId = document.getElementById('rejectOrderId').value;
        const feedback = document.getElementById('rejectFeedback').value.trim();
        
        if (feedback === '') {
            showToast('Please provide feedback for the driver.', 'warning');
            return;
        }
        
        const form = document.getElementById(`reviewOrderForm-${orderId}`);
        const actionInput = document.createElement('input');
        actionInput.type = 'hidden';
        actionInput.name = 'action';
        actionInput.value = 'review';
        form.appendChild(actionInput);
        
        const feedbackInput = document.getElementById('feedbackInput');
        feedbackInput.value = feedback;
        
        form.submit();
    }

    function showToast(message, type = 'info') {
        // Create toast element
        const toast = document.createElement('div');
        toast.className = `toast align-items-center text-white bg-${type} border-0`;
        toast.setAttribute('role', 'alert');
        toast.setAttribute('aria-live', 'assertive');
        toast.setAttribute('aria-atomic', 'true');
        
        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'warning' ? 'exclamation-triangle' : 'info-circle'} me-2"></i>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        `;
        
        // Add to toast container
        let toastContainer = document.getElementById('toastContainer');
        if (!toastContainer) {
            toastContainer = document.createElement('div');
            toastContainer.id = 'toastContainer';
            toastContainer.className = 'toast-container position-fixed top-0 end-0 p-3';
            toastContainer.style.zIndex = '9999';
            document.body.appendChild(toastContainer);
        }
        
        toastContainer.appendChild(toast);
        
        // Show toast
        const bsToast = new bootstrap.Toast(toast);
        bsToast.show();
        
        // Remove toast after it's hidden
        toast.addEventListener('hidden.bs.toast', function() {
            toast.remove();
        });
    }
</script>

<!-- Beautiful Review Modals -->
<!-- Approve Review Modal -->
<div class="modal fade" id="approveReviewModal" tabindex="-1" aria-labelledby="approveReviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 15px; border: none; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);">
            <div class="modal-header" style="border-bottom: 1px solid #e9ecef; padding: 1.5rem 1.5rem 1rem;">
                <div class="d-flex align-items-center">
                    <div class="icon icon-shape icon-shape-success rounded-circle me-3" style="width: 50px; height: 50px; background: linear-gradient(135deg, #28a745, #20c997); display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-check text-white" style="font-size: 1.2rem;"></i>
                    </div>
                    <div>
                        <h5 class="modal-title mb-0" id="approveReviewModalLabel" style="color: #2d3748; font-weight: 600;">Approve Review</h5>
                        <p class="text-sm text-muted mb-0">Confirm your decision to approve this work</p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="background: none; border: none; font-size: 1.2rem; color: #6c757d;"></button>
            </div>
            <div class="modal-body" style="padding: 1.5rem;">
                <div class="alert alert-success d-flex align-items-center" style="border-radius: 10px; border: none; background: linear-gradient(135deg, #d4edda, #c3e6cb);">
                    <i class="fas fa-info-circle me-2" style="color: #155724;"></i>
                    <div>
                        <strong>Are you sure?</strong> This will approve the driver's work and mark the order as completed. This action cannot be undone.
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="form-group">
                            <label class="form-label text-sm font-weight-bold">Additional Comments (Optional)</label>
                            <textarea class="form-control" id="approveComments" rows="3" placeholder="Add any additional comments for the driver..." style="border-radius: 10px; border: 1px solid #e9ecef; resize: none;"></textarea>
                        </div>
                    </div>
                </div>
                <input type="hidden" id="approveOrderId" value="">
            </div>
            <div class="modal-footer" style="border-top: 1px solid #e9ecef; padding: 1rem 1.5rem 1.5rem;">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" style="border-radius: 10px; padding: 0.75rem 1.5rem; font-weight: 500;">
                    <i class="fas fa-times me-2"></i>Cancel
                </button>
                <button type="button" class="btn btn-success" onclick="confirmApprove()" style="border-radius: 10px; padding: 0.75rem 1.5rem; font-weight: 500; background: linear-gradient(135deg, #28a745, #20c997); border: none;">
                    <i class="fas fa-check me-2"></i>Approve Review
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Reject Review Modal -->
<div class="modal fade" id="rejectReviewModal" tabindex="-1" aria-labelledby="rejectReviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 15px; border: none; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);">
            <div class="modal-header" style="border-bottom: 1px solid #e9ecef; padding: 1.5rem 1.5rem 1rem;">
                <div class="d-flex align-items-center">
                    <div class="icon icon-shape icon-shape-warning rounded-circle me-3" style="width: 50px; height: 50px; background: linear-gradient(135deg, #ffc107, #fd7e14); display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-redo text-white" style="font-size: 1.2rem;"></i>
                    </div>
                    <div>
                        <h5 class="modal-title mb-0" id="rejectReviewModalLabel" style="color: #2d3748; font-weight: 600;">Review Work</h5>
                        <p class="text-sm text-muted mb-0">Provide feedback for the driver</p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="background: none; border: none; font-size: 1.2rem; color: #6c757d;"></button>
            </div>
            <div class="modal-body" style="padding: 1.5rem;">
                <div class="alert alert-warning d-flex align-items-center" style="border-radius: 10px; border: none; background: linear-gradient(135deg, #fff3cd, #ffeaa7);">
                    <i class="fas fa-exclamation-triangle me-2" style="color: #856404;"></i>
                    <div>
                        <strong>Review the work</strong> and provide feedback to help the driver understand what needs to be improved.
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="form-group">
                            <label class="form-label text-sm font-weight-bold">Feedback for Driver <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="rejectFeedback" rows="4" placeholder="Please explain what needs to be improved..." style="border-radius: 10px; border: 1px solid #e9ecef; resize: none;" required></textarea>
                            <div class="form-text">This feedback will be sent to the driver to help them improve their work.</div>
                        </div>
                    </div>
                </div>
                <input type="hidden" id="rejectOrderId" value="">
            </div>
            <div class="modal-footer" style="border-top: 1px solid #e9ecef; padding: 1rem 1.5rem 1.5rem;">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" style="border-radius: 10px; padding: 0.75rem 1.5rem; font-weight: 500;">
                    <i class="fas fa-times me-2"></i>Cancel
                </button>
                <button type="button" class="btn btn-warning" onclick="confirmReject()" style="border-radius: 10px; padding: 0.75rem 1.5rem; font-weight: 500; background: linear-gradient(135deg, #ffc107, #fd7e14); border: none;">
                    <i class="fas fa-redo me-2"></i>Review & Send Feedback
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Success Toast Container -->
<div id="toastContainer" class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999;"></div>

@section('script')
    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_API_KEY') }}&libraries=places" defer></script>
    
    <!-- Pass sign locations data to JavaScript -->
    <script>
        // Make sign locations available to JavaScript for review modal
        window.orderSignLocations = @json($signsLocation ?? []);
    </script>
@endsection
