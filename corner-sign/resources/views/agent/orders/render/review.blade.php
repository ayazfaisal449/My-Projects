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
                <img src="{{ asset('portal/assets/img/Group 54114.png') }}" class="w-100 img-fluid" alt="Header Image"/>
            </div>

            <!-- Card content -->
            <div class="card mt-n7 mx-5">
                <div class="card-body">
                    <div class="row">
                        <div class="d-flex text-align-center">
                            <div class="col-1">
                                <h5 class="text-primary me-auto font-weight-bold mb-0">{{ $orderNumber ?? '' }}</h5>
                                <p class="mb-0 text-xs pt-1">Order ID</p>
                            </div>
                            <div class="col-4">
                                <button type="button" class="btn btn-sm btn-dark px-4 showOrder-info">
                                    <span><img alt="icon" src="{{ asset('portal/assets/img/edit.svg') }}" style=" width: 15px; margin-right: 5px;"/><span class="text-md">Edit Order</span></span>
                                </button>
                            </div>
                            <div class="col-7 mt-n7 text-end">
                                <img alt="icon" src="{{ asset('portal/assets/img/Main design.png') }}" width="200px"/>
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
                                        <p class="text-sm font-weight-bold">{{ $reviewOrderInfo['open_house_address'] ?? '' }}</p>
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
                                                <p class="text-sm font-weight-bold">{{ $reviewOrderInfo['open_house_address_date'] ?? '' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="row">
                                            <div class="col-6">
                                                <p class="text-sm font-weight-normal pb-0">Time :</p>
                                            </div>
                                            <div class="col-6">
                                                <p class="text-sm font-weight-bold">{{ $reviewOrderInfo['open_house_address_time'] ? \Carbon\Carbon::createFromFormat('H:i', $reviewOrderInfo['open_house_address_time'] ?? '')->format('h:i A') : '' }}</p>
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
                                        <p class="text-sm font-weight-bold">{{ $reviewOrderInfo['open_house_address_sign_placement_time'] ? \Carbon\Carbon::createFromFormat('H:i', $reviewOrderInfo['open_house_address_sign_placement_time'] ?? '')->format('h:i A') : '' }}</p>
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
                                    <p class="text-sm font-weight-bold">{{ $reviewOrderInfo['signs_pick_up_address_from_agent'] ?? '' }}</p>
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
                                            <p class="text-sm font-weight-bold">{{ $reviewOrderInfo['signs_pick_up_address_from_agent_date'] ?? '' }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="row">
                                        <div class="col-6">
                                            <p class="text-sm font-weight-normal pb-0">Time :</p>
                                        </div>
                                        <div class="col-6">
                                            <p class="text-sm font-weight-bold">{{ $reviewOrderInfo['signs_pick_up_address_from_agent_time'] ? \Carbon\Carbon::createFromFormat('H:i', $reviewOrderInfo['signs_pick_up_address_from_agent_time'] ?? '')->format('h:i A') : '' }}</p>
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
                                    <p class="text-sm font-weight-bold">{{ $reviewOrderInfo['signs_drop_off_address_to_agent'] ?? '' }}</p>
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
                                            <p class="text-sm font-weight-bold">{{ $reviewOrderInfo['signs_drop_off_address_to_agent_date'] ?? '' }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="row">
                                        <div class="col-6">
                                            <p class="text-sm font-weight-normal pb-0">Time :</p>
                                        </div>
                                        <div class="col-6">
                                            <p class="text-sm font-weight-bold">{{ $reviewOrderInfo['signs_drop_off_address_to_agent_time'] ? \Carbon\Carbon::createFromFormat('H:i', $reviewOrderInfo['signs_drop_off_address_to_agent_time'] ?? '')->format('h:i A') : '' }}</p>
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
                                <p class="text-sm font-weight-normal">{{ $reviewOrderInfo['no_of_signs'] ?? '' }}</p>
                            </div>
                        </div>
                    </div>
                    
                    @if(isset($dynamicPricingData) && $dynamicPricingData['additional_cost'] > 0)
                    <div class="col-12 mt-3">
                        <div class="row">
                            <div class="col-6">
                                <p class="text-sm font-weight-bold pb-0">Agent Requested Signs:</p>
                            </div>
                            <div class="col-6">
                                <p class="text-sm font-weight-normal">{{ $dynamicPricingData['agent_requested_sign_count'] }} signs</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <p class="text-sm font-weight-bold pb-0">Additional Signs:</p>
                            </div>
                            <div class="col-6">
                                <p class="text-sm font-weight-normal">{{ $dynamicPricingData['additional_sign_count'] }} signs (+${{ number_format($dynamicPricingData['additional_cost'], 2) }})</p>
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    @if(isset($dynamicPricingData) && $dynamicPricingData['additional_cost'] > 0)
                    <div class="col-12 mt-3">
                        <div class="alert alert-info">
                            <h6 class="text-info mb-2"><i class="fas fa-calculator"></i> Additional Sign Pricing</h6>
                            <div class="row">
                                <div class="col-6">
                                    <p class="text-sm mb-1"><strong>Base Package:</strong> {{ $dynamicPricingData['base_sign_count'] }} signs - ${{ number_format($dynamicPricingData['base_price'], 2) }}</p>
                                    <p class="text-sm mb-1"><strong>Additional Signs:</strong> {{ $dynamicPricingData['additional_sign_count'] }} signs - ${{ number_format($dynamicPricingData['additional_cost'], 2) }}</p>
                                </div>
                                <div class="col-6">
                                    <p class="text-sm mb-1"><strong>Total Signs:</strong> {{ $dynamicPricingData['agent_requested_sign_count'] }}</p>
                                    <p class="text-sm mb-1"><strong>Total Cost:</strong> ${{ number_format($dynamicPricingData['total_price'], 2) }}</p>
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
                        @isset($reviewOrderInfo['signs_value'])
                            @foreach($reviewOrderInfo['signs_value'] as $key=>$signs_value)
                                @if($signs_value !== null)
                                    <div class="col-2 border-radius-lg py-3 mx-1 w-11 mb-2" style="border: 1px solid rgb(194, 194, 194);">
                                        <div class="d-flex justify-content-center">
                                            <img alt="icon" src="{{ asset('portal/assets/img/signs.png') }}" width="50px"/>
                                        </div>
                                        <h6 class="text-center mb-0">Sign {{ $loop->iteration }}</h6>
                                        <p class="text-center">{{ $signs_value ?? '' }}</p>
                                    </div>
                                @endif
                            @endforeach
                        @endisset
                        <div class="col-2 border-radius-lg py-3 mx-1 w-11 mb-2 viewSignLocations-info"
                             style="border: 2px solid #007bff; padding: 35px !important; cursor: pointer; background-color: #f8f9fa; transition: all 0.3s ease;"
                             onclick="viewSignLocationsOnMap()"
                             onmouseover="this.style.backgroundColor='#e3f2fd'; this.style.transform='scale(1.05)'"
                             onmouseout="this.style.backgroundColor='#f8f9fa'; this.style.transform='scale(1)'">
                            <div class="d-flex justify-content-center">
                                <img alt="icon" src="{{ asset('portal/assets/img/signs.png') }}" width="80px"/>
                            </div>
                            <h6 class="text-center mb-0">All Signs</h6>
                            <p class="text-center text-xs text-primary mb-0">Click to View on Map</p>
                        </div>
                    </div>

                    <hr class="horizontal dark my-3">
                    <h6 class="mx-3">Attachments</h6>
                    <hr class="horizontal dark my-3 mb-4">
                    <div class="row mb-3 mx-2">
                        <h6 style=" font-size: 13px;">New Attachments</h6>
                        <div class="row previewImages text-center">
                            <div class="col-2 ">
                                <img alt="icon" src="" class="border-radius-lg w-100"/>
                            </div>
                        </div>
                    </div>
                    @if(isset($reviewOrderInfo['order_id']))
                        <div class="row mb-3 mx-2">
                            <h6 style=" font-size: 13px;">Uploaded Attachments</h6>
                            @if(isset($reviewOrderInfo['order_attachments']))
                                @foreach($reviewOrderInfo['order_attachments'] as $key=>$attachment)
                                    <div class="col-2 mb-3 text-center removeImage{{$key}}-info">
                                        <img alt="icon" src="{{ $attachment ?? '' }}" class="border-radius-lg w-100"/>
                                        <a href="javascript:" class="removeUploadedImage-info" style=" font-size: 13px; color: red; font-weight: bolder; "
                                           data-remove-image-loader="removeImage{{$key}}-loader" data-remove-image-class="removeImage{{$key}}-info"
                                           data-remove-image="{{ \Illuminate\Support\Facades\Crypt::encrypt($key) }}"
                                        ><span>Remove Image</span>
                                            <div id="removeImage{{$key}}-loader" class="d-none">
                                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            @else
                                <div class="col-12 text-center">
                                    <p class="text-sm">No uploaded attachments found.</p>
                                </div>
                            @endif
                        </div>
                    @endif

                    <div class="row mt-3 mx-2">
                        <h6>Instructions</h6>
                        <hr class="horizontal dark my-2">
                        <p class="text-secondary text-sm">
                            {{ $reviewOrderInfo['instructions'] }}
                        </p>
                    </div>

                    @if(isset($reviewOrderInfo['order_id']))
                        <div class="text-end px-5">
                            <button type="button" class="btn btn-primary float-end btn-md mt-3 mb-3 text-white orderUpdate-info" data-action-url="{{ route('agent.orders.update') }}">
                                <span>Update Order</span>
                                <div id="orderUpdate-loader" class="d-none">
                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                </div>
                            </button>
                        </div>
                    @else
                        <div class="text-end px-5">
                            <button type="button" class="btn btn-primary float-end btn-md mt-3 mb-3 text-white orderPayment-info">
                                <span>Create Order</span>
                                <div id="orderPayment-loader" class="d-none">
                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                </div>
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="paymentInfoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="paymentInfoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered " role="document" style="">
        <div class="modal-content p-3 pb-0">
            {{--<div class="">
                <button type="button" class="btn-close float-end text-dark" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>--}}
            <input type="hidden" name="placement_price_id" class="placementPriceId" value="{{ $reviewOrderInfo['no_of_signs_id'] ?? '' }}">
            <input type="hidden" name="check_payment_method" id="check_payment_method" value="Stripe" />
            <div class="modal-body px-2 pb-0">
                <div class="d-flex justify-content-center">
                    <img alt="icon" src="{{ asset('portal/assets/img/payment.png') }}" style=" width: 165px; "/>
                </div>
                <div class="paymentInfo-show">
                    <div class="text-start">
                        <h6>Payment Method</h6>
                        <div class="border-radius-lg p-2" style="border: 1px solid #a6a6a6;">
                            <div class="form-check">
                                <input class="form-check-input paymentMethod-info" type="radio" name="payment_method"
                                       id="cardPayment" value="Stripe" checked
                                       data-method="Stripe">
                                <img alt="icon" src="{{ asset('portal/assets/img/Path 25168.png') }}" width="55px"/>
                            </div>
                        </div>
                        <div class="border-radius-lg p-2 my-2" style="border: 1px solid #a6a6a6;">
                            <div class="form-check">
                                <input class="form-check-input paymentMethod-info" type="radio" name="payment_method"
                                       id="anotherPayment" value="PayPal"
                                       data-method="PayPal">
                                <img alt="icon" src="{{ asset('portal/assets/img/Group 54120.png') }}" width="55px"/>
                            </div>
                        </div>
                        <div class="border-radius-lg p-2 mt-3 cardDetail-info" style="border: 1px solid #a6a6a6; display: block;">
                            <div class="row stripeDetail">
                                <h6>Register Card Information</h6>
                                <div class="col-12">
                                    <div class="row">
                                        <div class="col-5 font-weight-bold">Brand</div>
                                        <div class="col-2">:</div>
                                        <div class="col-5 text-capitalize">{{ $paymentMethods['Stripe']['brand'] ?? '' }}</div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="row">
                                        <div class="col-5 font-weight-bold">Card last 4 Digits</div>
                                        <div class="col-2">:</div>
                                        <div class="col-5">{{ $paymentMethods['Stripe']['last4'] ?? '' }}</div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="row">
                                        <div class="col-5 font-weight-bold">Card Expire Month</div>
                                        <div class="col-2">:</div>
                                        <div class="col-5">{{ $paymentMethods['Stripe']['exp_month'] ?? '' }}</div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="row">
                                        <div class="col-5 font-weight-bold">Card Expire Year</div>
                                        <div class="col-2">:</div>
                                        <div class="col-5">{{ $paymentMethods['Stripe']['exp_year'] ?? '' }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="row paypalDetail d-none">
                                <div class="col-12">
                                    <div style="text-align: center;">
                                        <img src="{{ asset('portal/assets/img/paypal.png') }}" alt="PayPal Logo" style="width: 100px; height: auto; margin-bottom: 15px;">
                                        <br> 
                                        <p class="font-weight-bold text-sm">Press “Pay” to proceed using PayPal.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="cardDetail-loader" class="d-none text-center mt-3">
                            <span class="spinner-border spinner-border-xl" role="status" aria-hidden="true"></span>
                        </div>
                    </div>
                    <div class="mt-3 mb-2">
                        <div class="d-flex justify-content-end gap-4 orderPaymentDetail-info">
                            <button type="button" class="btn bg-primary btn-md text-white mb-2">
                                <span>Pay</span>
                                <div id="orderPaymentDetail-loader" class="d-none">
                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                </div>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="transferPayment-info d-none">
                    <div class="text-center py-3">
                        <h5 class="text-primary">Payment Total</h5>
                    </div>
                    <div class="border-radius-lg p-3 mx-3" style="background-color: #D8E7E9;">
                        <h1 class="text-center text-primary">$<span class="newOrderPayment-show">{{ $orderPrice ?? '0.00' }}</span></h1>
                        @if(isset($dynamicPricingData) && $dynamicPricingData['additional_cost'] > 0)
                        <div class="text-center mt-2">
                            <div class="alert alert-light p-2">
                                <small class="text-muted">
                                    <strong>Pricing Breakdown:</strong><br>
                                    Base Package: ${{ number_format($dynamicPricingData['base_price'], 2) }}<br>
                                    Additional Signs: ${{ number_format($dynamicPricingData['additional_cost'], 2) }}<br>
                                    <strong>Total: ${{ number_format($dynamicPricingData['total_price'], 2) }}</strong>
                                </small>
                            </div>
                        </div>
                        @endif
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="d-flex">
                                <div class="col-10">
                                    <div class="form-group" style="margin-left: 16px;">
                                        <input class="form-control promoCode-info" type="text" name="promo_code" placeholder="Enter Promo Code">
                                    </div>
                                </div>
                                <div class="col-2">
                                    <button type="button" class="btn btn-primary ms-2 w-95 text-start text-md promoCodeAdd-info"
                                            data-action-url="{{ route('agent.orders.promo.code.add') }}"
                                            style="margin-left: -13px !important;">
                                        <span>Add</span>
                                        <div id="promoCodeAdd-loader" class="d-none">
                                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                        </div>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="singsAddress-info row"></div>
                        <div id="signInfo-loader" class="d-none text-center mt-3">
                            <span class="spinner-border spinner-border-xl" role="status" aria-hidden="true"></span>
                        </div>
                    </div>
                    <div class="d-flex justify-content-center gap-4 mt-0">
                        <button 
                            id="_btn_transfer_payment"
                            type="button" 
                            class="btn btn-md btn-primary transferPaymentGenerateOrder-info mt-4 px-4 w-55"
                            data-action-url-paypal={{ route('paypal.create') }}
                            data-action-url="{{ route('agent.orders.transfer.payment.generate.order') }}"
                        >
                            <span>Transfer Payment</span>
                            <div id="transferPaymentGenerateOrder-loader" class="d-none">
                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                            </div>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="transferPaymentSuccessInfoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog"
     aria-labelledby="transferPaymentSuccessInfoModalLabel" aria-hidden="true">
    <div class="modal-dialog  modal-dialog-centered" role="document">
        <div class="modal-content p-3">
            <div class="">
                <a href="{{ route('agent.orders') }}?tab=all-orders">
                    <button type="button" class="btn-close float-end text-dark" data-bs-dismiss="modal" aria-label="Close"></button>
                </a>
            </div>
            <div class="modal-body p-2">
                <div class="d-flex justify-content-center">
                    <img alt="icon" src="{{ asset('portal/assets/img/payment-transferred-successfully.svg') }}" width="200px"/>
                </div>

                <div class="text-center mt-4">
                    <h5 class="text-success">Transfer Payment</h5>
                    <p class="text-lg font-weight-bold">Amount has been transferred
                        <br>
                        <b class="text-dark font-weight-bolder"> successfully</b>
                    </p>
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

<script>
    // Make sign locations available to JavaScript
    window.orderSignLocations = @json($signsLocation ?? []);
</script>
