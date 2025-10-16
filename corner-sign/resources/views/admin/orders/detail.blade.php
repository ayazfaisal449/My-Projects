@extends("admin.layout.master")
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

        .tabbable-line > .nav-tabs {
            border: none;
            margin: 0px;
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

        /* .tabbable-line > .nav-tabs > li.open, .tabbable-line > .nav-tabs > li:hover {
      border-bottom: 4px solid rgb(80,144,247);
    } */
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
            margin-top: 0px;
        }

        .tabbable-line > .nav-tabs > li.active {
            border-bottom: 4px solid #2E5069;
            position: relative;
        }

        .tabbable-line > .nav-tabs > li.active > a {
            border: 0;
            color: #2E5069;
        }

        .tabbable-line > .nav-tabs > li.active > a > i {
            color: #404040;
        }

        .tabbable-line > .tab-content {
            margin-top: -3px;
            background-color: #fff;
            border: 0;
            border-top: 1px solid #eee;
            /* padding: 15px 0; */
        }

        .portlet .tabbable-line > .tab-content {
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
                    <img src="{{ asset('portal/assets/img/Group 54114.png') }}" class="w-100 img-fluid" alt="Header Image"/>
                </div>

                <!-- Card content -->
                <div class="card mt-n7 mx-5">
                    <div class="card-body">
                        <div class="row">
                            <div class="d-flex text-align-center">
                                <div class="col-1">
                                    <h5 class="text-primary me-auto font-weight-bold mb-0">{{ $orderInfo->order_id ?? '' }}</h5>
                                    <p class="mb-0 text-xs pt-1">Order ID</p>
                                </div>
                                <div class="col-4">
                                    <span class="badge {{ $orderInfo->status === 'Cancelled' ? 'badge-danger' : 'badge-info' }} ms-2 rounded-pill">{{ $orderInfo->status ?? '-' }}</span>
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
                                            <p class="text-sm font-weight-bold">{{ $orderInfo->open_house_address ?? '' }}</p>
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
                                                    <p class="text-sm font-weight-bold">{{ $orderInfo->open_house_address_date ?? '' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="row">
                                                <div class="col-6">
                                                    <p class="text-sm font-weight-normal pb-0">Time :</p>
                                                </div>
                                                <div class="col-6">
                                                    <p class="text-sm font-weight-bold">{{ $orderInfo->open_house_address_time ?? '' }}</p>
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
                                            <p class="text-sm font-weight-bold">{{ $orderInfo->open_house_address_sign_placement_time ?? '' }}</p>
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
                                        <p class="text-sm font-weight-bold">{{ $orderInfo->signs_pick_up_address_from_agent ?? '' }}</p>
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
                                                <p class="text-sm font-weight-bold">{{ $orderInfo->signs_pick_up_address_from_agent_date  ?? '' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="row">
                                            <div class="col-6">
                                                <p class="text-sm font-weight-normal pb-0">Time :</p>
                                            </div>
                                            <div class="col-6">
                                                <p class="text-sm font-weight-bold">{{ $orderInfo->signs_pick_up_address_from_agent_time ?? '' }}</p>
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
                                        <p class="text-sm font-weight-bold">{{ $orderInfo->signs_drop_off_address_to_agent ?? '' }}</p>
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
                                                <p class="text-sm font-weight-bold">{{ $orderInfo->signs_drop_off_address_to_agent_date ?? '' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="row">
                                            <div class="col-6">
                                                <p class="text-sm font-weight-normal pb-0">Time :</p>
                                            </div>
                                            <div class="col-6">
                                                <p class="text-sm font-weight-bold">{{ $orderInfo->signs_drop_off_address_to_agent_time ?? '' }}</p>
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
                            @foreach(json_decode($orderInfo->signs_location, true) ?? [] as $key=>$signs_value)
                                @if($signs_value !== null)
                                    <div class="col-2 border-radius-lg py-3 mx-1 w-11 mb-2" style="border: 1px solid rgb(194, 194, 194);">
                                        <div class="d-flex justify-content-center">
                                            <img alt="icon" src="{{ asset('portal/assets/img/signs.png') }}" width="50px"/>
                                        </div>
                                        <h6 class="text-center mb-0">Sign {{ $loop->iteration }}</h6>
                                        <p class="text-center">{{ $signs_value['address'] ?? '' }}</p>
                                    </div>
                                @endif
                            @endforeach
                            <div class="col-2 border-radius-lg py-3 mx-1 w-11 mb-2" style="border: 1px solid rgb(194, 194, 194);padding: 35px !important;">
                                <div class="d-flex justify-content-center">
                                    <img alt="icon" src="{{ asset('portal/assets/img/signs.png') }}" width="80px"/>
                                </div>
                                <h6 class="text-center mb-0">All Signs</h6>
                            </div>
                        </div>

                        <hr class="horizontal dark my-3">
                        <h6 class="mx-3">Attachments</h6>
                        <hr class="horizontal dark my-3 mb-4">
                        <div class="row mb-3 mx-0 previewImages">
                            @foreach(json_decode($orderInfo->attachments, true) ?? [] as $key=>$attachment)
                                <div class="col-2 mb-3">
                                    <img alt="icon" src="{{ $orderInfo->getOrderPic($attachment) }}" class="border-radius-lg w-100"/>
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
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
@endsection
