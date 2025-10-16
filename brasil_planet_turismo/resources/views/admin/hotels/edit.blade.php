@php use Illuminate\Support\Facades\Crypt; @endphp
@extends('layout.portal.master')
@section('title')
    Edit Hotel - {{ $hotel->name ?? 'No Name' }}
@endsection
@section('type')
    Admin
@endsection
@section('page')
    Edit Hotel - {{ $hotel->name ?? 'No Name' }}
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/dashboard-grey-icon.png') }}" alt="Dashboard Icon" class="mx-1"/>
            </li>
            <li class="breadcrumb-item text-dark mt-1">
                <a class="opacity-5 text-dark" href="{{ route('admin.hotels.index') }}">Hotels</a>
            </li>
            <li class="breadcrumb-item text-dark mt-1">
                <a class="opacity-5 text-dark" href="javascript:void(0)">Edit Hotel - {{ $hotel->name ?? 'No Name' }}</a>
            </li>
        </ol>
        <h6 class="mt-0">Edit Hotel - {{ $hotel->name ?? 'No Name' }}</h6>
    </nav>
@endsection
@section('style')
    <style>
        .update-hotel-info:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            pointer-events: none;
        }
        .update-hotel-info:disabled .spinner-border {
            display: inline-block !important;
        }
        
        /* Disable mouse wheel on number inputs */
        input[type="number"] {
            -moz-appearance: textfield;
        }
        input[type="number"]::-webkit-outer-spin-button,
        input[type="number"]::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        
        /* Ensure search input is visible */
        #categorySearch, #roomTypeSearch {
            display: block !important;
            visibility: visible !important;
            opacity: 1 !important;
            position: relative !important;
            z-index: 1000 !important;
        }
        
        /* .dropdown-menu li:first-child {
            display: block !important;
            visibility: visible !important;
        } */
    </style>
@endsection

@section('content')
    <form id="editHotel-form" enctype="multipart/form-data">
        @csrf
        <div id="hotel-step-1" @if(isset($rates_only) && $rates_only) class="d-none" @endif>
            <div class="container-fluid py-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0 text-center">Edit Hotel - {{ $hotel->name ?? 'No Name' }}</h5>
                    </div>
                    <div class="card-body pt-0">
                        <div style="border: 1px solid #AFAFAF; border-radius: 16px; padding: 24px;">
                            <h6>Choose Payment Method</h6>
                            <div class="d-flex gap-5 align-items-center flex-wrap">
                                @foreach ($payment_methods as $payment)
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment_method_id" id="payment_method_{{ $payment->name }}" value="{{ Crypt::encrypt($payment->id) }}"
                                                {{ $hotel->payment_method_id == $payment->id ? 'checked' : '' }} />
                                        <label class="form-check-label" for="payment_method_{{ $payment->name }}"> Payment in {{ $payment->name }}</label>
                                    </div>
                                @endforeach
                            </div>
                            <div class="container-fluid p-0">
                                <div class="row">
                                    <div class="col-12 col-md-4">
                                        <label>Hotel Name</label>
                                        <input type="text" name="name" class="form-control" placeholder="Hotel Name" value="{{ $hotel->name }}">
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <label>Contact no</label>
                                        <input type="text" name="contact_no" class="form-control" placeholder="Contact no" value="{{ $hotel->contact_no }}">
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-12 col-md-6">
                                        <label>Email Addresses</label>
                                        <input type="text" name="email" class="form-control" placeholder="email1@example.com, email2@example.com" value="{{ $hotel->emails }}">
                                        <small class="text-muted">Separate multiple emails with commas</small>
                                        <div class="invalid-feedback" id="email-error"></div>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label>Hotel Website</label>
                                        <input type="text" name="hotel_website" class="form-control" placeholder="Hotel Website" value="{{ $hotel->hotel_website }}">
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-12 col-md-6">
                                        <label>Hotel Image</label>
                                        <input type="file" name="image" class="form-control" accept="image/*">
                                        @if($hotel->image)
                                            <div class="mt-2">
                                                <img src="{{ $hotel->image_url }}" alt="Current Hotel Image" style="width: 100px; height: 60px; object-fit: cover; border-radius: 4px;">
                                                <small class="text-muted d-block">Current image</small>
                                            </div>
                                        @endif
                                        <small class="text-muted">Upload new hotel image (JPG, PNG, GIF)</small>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <label>Room Category</label>
                                        <div class="dropdown">
                                            <button class="btn btn-outline-secondary dropdown-toggle w-100" style="height: 38px; border: 1px solid #d2d6da;" type="button" data-bs-toggle="dropdown"
                                                    aria-expanded="false">
                                                <span class="dropdown-text-category">Select Room Category</span>
                                            </button>
                                            <span class="error-message text-danger" id="error-room-category"></span>
                                            <ul class="dropdown-menu w-100" style="max-height: 300px; overflow-y: auto;">
                                                <li class="px-2 py-2" style="display: block !important; visibility: visible !important;">
                                                    <input type="text" class="form-control" id="categorySearch" placeholder="🔍 Search categories..." style="font-size: 14px; border: 2px solid #007bff; border-radius: 5px; background-color: #f8f9fa; display: block !important; visibility: visible !important; width: 100% !important; height: 38px !important;">
                                                </li>
                                                <li>
                                                    <hr class="dropdown-divider">
                                                </li>
                                                <li>
                                                    <label class="form-check-label px-2">
                                                        <input type="checkbox" class="select-all-category"/>
                                                        <span class="select-label-category"> Select</span> All
                                                    </label>
                                                </li>
                                                <li>
                                                    <hr class="dropdown-divider">
                                                </li>
                                                <div id="categoryList">
                                                @foreach ($room_categories as $category)
                                                        <li class="category-item">
                                                        <label class="form-check-label px-2">
                                                            <input name="room_category_id[]" type="checkbox" class="checkbox-category" value="{{ Crypt::encrypt($category->id) }}"
                                                                    {{ $hotel->roomCategories->contains('id', $category->id) ? 'checked' : '' }} />
                                                            {{ $category->name }}
                                                        </label>
                                                    </li>
                                                @endforeach
                                                </div>
                                            </ul>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <label>Room Type</label>
                                        <div class="dropdown" id="dropdown-room-types">
                                            <button id="btn-room-types" class="btn btn-outline-secondary dropdown-toggle w-100" style="height: 38px; border: 1px solid #d2d6da;" type="button"
                                                    data-bs-toggle="dropdown" aria-expanded="false" disabled>
                                                <span class="dropdown-text-type">Select Room Type</span>
                                            </button>
                                            <span class="error-message text-danger" id="error-room-type"></span>
                                            <ul class="dropdown-menu w-100 room-type-options" style="max-height: 250px; overflow-y: auto;">
                                                <li class="px-2 py-2" style="display: block !important; visibility: visible !important;">
                                                    <input type="text" class="form-control" id="roomTypeSearch" placeholder="🔍 Search room types..." style="font-size: 14px; border: 2px solid #007bff; border-radius: 5px; background-color: #f8f9fa; display: block !important; visibility: visible !important; width: 100% !important; height: 38px !important;">
                                                </li>
                                                <li>
                                                    <hr class="dropdown-divider">
                                                </li>
                                                <li>
                                                    <label class="form-check-label px-2">
                                                        <input type="checkbox" class="select-all-type"/>
                                                        <span class="select-label-type"> Select</span> All
                                                    </label>
                                                </li>
                                                <li>
                                                    <hr class="dropdown-divider">
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-12 col-md-4">
                                        <label>Country <span class="text-danger">*</span></label>
                                        <select id="country" name="country_id" class="form-select" required>
                                            <option value="">Select Country</option>
                                            @foreach ($countries as $country)
                                                <option value="{{ Crypt::encrypt($country->id) }}"
                                                    {{ $hotel->country_id == $country->id ? 'selected' : '' }}>
                                                    {{ $country->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-12 col-md-4" id="state-field" style="display: none;">
                                        <label>State <span class="text-danger">*</span></label>
                                        <select id="state" name="state_id" class="form-select">
                                            <option value="">Select State</option>
                                        </select>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <label>City <span class="text-danger">*</span></label>
                                        <select id="city_id" name="city_id" class="form-control" disabled>
                                            <option value="">Select a city</option>
                                        </select>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <label>Address</label>
                                        <input type="text" name="address" class="form-control" placeholder="Address" value="{{ $hotel->address }}">
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-12 col-md-4">
                                        <label>Check In Time</label>
                                        <input type="time" name="check_in_time" class="form-control" placeholder="Check In Time" value="{{ $hotel->check_in_time }}">
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <label>Check Out Time</label>
                                        <input type="time" name="check_out_time" class="form-control" placeholder="Check Out Time" value="{{ $hotel->check_out_time }}">
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-12">
                                        <label>Notes</label>
                                        <input type="text" name="notes" class="form-control" placeholder="Notes" value="{{ $hotel->notes }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div style="border: 1px solid #AFAFAF; border-radius: 16px; padding: 24px;" class="mt-3">
                            <div class="container-fluid p-0">
                                <div class="row">
                                    <div class="col-12 col-md-2">
                                        <p class="mb-0">Select Add ons</p>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <div class="d-flex gap-5">
                                            <div class="form-check ps-0">
                                                <input type="checkbox" name="add_ons[]" id="add_ons_breakfast"
                                                       value="Breakfast" {{ in_array('Breakfast', json_decode($hotel->add_ons, true) ?? []) ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="add_ons_breakfast">Breakfast</label>
                                            </div>

                                            <div class="form-check ps-0">
                                                <input type="checkbox" name="add_ons[]" id="add_ons_excursion"
                                                       value="Excursion" {{ in_array('Excursion', json_decode($hotel->add_ons, true) ?? []) ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="add_ons_excursion">Excursions</label>
                                            </div>
                                        </div>
                                        <label id="add_ons[]-error" class="error invalid-feedback" for="add_ons[]"></label>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 col-md-2">
                                        <p class="mb-0">Select Payment</p>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <div class="d-flex gap-3 align-items-center flex-wrap">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="payment[]" id="payment_invoice"
                                                       value="Invoice" {{ in_array('Invoice', json_decode($hotel->payment, true) ?? []) ? 'checked' : '' }}/>
                                                <label class="form-check-label" for="payment_invoice"> Invoice </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="payment[]" id="payment_advance"
                                                       value="Advance" {{ in_array('Advance', json_decode($hotel->payment, true) ?? []) ? 'checked' : '' }}/>
                                                <label class="form-check-label" for="payment_advance"> Advance </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 col-md-2">
                                        <p class="mb-0">Allow Access</p>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <div class="d-flex gap-3 align-items-center flex-wrap">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="allow_access" id="allow_access_yes"
                                                       value="Yes" {{ $hotel->allow_access == 'Yes' ? 'checked' : '' }} />
                                                <label class="form-check-label" for="allow_access_yes"> Yes</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="allow_access" id="allow_access_no" value="No" {{ $hotel->allow_access == 'No' ? 'checked' : '' }} />
                                                <label class="form-check-label" for="allow_access_no"> No </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 col-md-2">
                                        <p class="mb-0">Hotel Status</p>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <div class="d-flex gap-4 align-items-center flex-wrap">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="status" id="status_active" value="Active" {{ $hotel->status == 'Active' ? 'checked' : '' }} />
                                                <label class="form-check-label" for="status_active">Active</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="status" id="status_in_active"
                                                       value="In-active" {{ $hotel->status == 'In-active' ? 'checked' : '' }} />
                                                <label class="form-check-label" for="status_in_active">In Active</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div style="border: 1px solid #AFAFAF; border-radius: 16px; padding: 24px;" class="mt-3">
                            <h6>Bank Details</h6>
                            <div class="container-fluid p-0">
                                <div class="row">
                                    <div class="col-12 col-md-4">
                                        <label>PIX</label>
                                        <input type="text" name="pix_code" class="form-control" placeholder="PIX code" value="{{ $hotel->pix_code }}">
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <label>Account Detail</label>
                                        <input type="text" name="account_detail" class="form-control" placeholder="Full account details, IBANs, routing numbers, etc..."
                                               value="{{ $hotel->account_detail }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-3">
                            <button class="btn step-2" type="button" style="background-color: #004D73; color: white;">
                                <span>NEXT</span>
                                <div id="updateHotel-loader" class="spinner-border text-green-700 d-none overflow-hidden" role="status"
                                     style="height: 17px !important;width: 17px !important;margin-left: 5px;font-size: 16px;margin-top: 0;color: #ffffff;">
                                    <span class="sr-only">Loading...</span>
                                </div>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="hotel-step-2" @if(isset($rates_only) && $rates_only) class="" @else class="d-none" @endif>
            <div class="container-fluid py-4">
                @if(isset($rates_only) && $rates_only)
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="mb-0">Change Hotel Rates - {{ $hotel->name }}</h4>
                        <a href="{{ route('admin.hotels.edit', Crypt::encrypt($hotel->id)) }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-arrow-left me-1"></i> Back to Hotel Info
                        </a>
                    </div>
                @endif

                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0 text-center">@if(isset($rates_only) && $rates_only) Hotel Rates & Pricing @else Edit Hotel - {{ $hotel->name }} @endif</h5>
                    </div>
                    <div class="card-body pt-0">
                        <div style="border: 1px solid #AFAFAF; border-radius: 16px; padding: 24px;">
                            <h6>Edit Periods</h6>
                            <div class="container-fluid p-0">

                                <div id="existing-period-inputs">
                                    @foreach ($hotel_periods as $period)
                                        <div class="row dynamic-row existing-period-row mb-2" data-period-id="period_{{ $period->id }}">
                                            <input type="hidden" name="periods[{{ $loop->index }}][period_id]" value="{{ Crypt::encrypt($period->id) }}">
                                            <div class="col-12 col-md-5">
                                                <label>Period Name</label>
                                                <input type="text" name="periods[{{ $loop->index }}][name]" class="form-control period-row-info" placeholder="Period Name" value="{{ $period->name }}">
                                            </div>
                                            <div class="col-12 col-md-3">
                                                <label>From</label>
                                                <input type="date" name="periods[{{ $loop->index }}][from_date]" class="form-control" placeholder="From" value="{{ $period->from }}">
                                            </div>
                                            <div class="col-12 col-md-3">
                                                <label>To</label>
                                                <input type="date" name="periods[{{ $loop->index }}][to_date]" class="form-control" placeholder="To" value="{{ $period->to }}">
                                            </div>
                                            <div class="col-12 col-md-1 d-flex align-items-end pb-1">
                                                <div class="d-flex align-items-center gap-3">
                                                    <img src="{{ asset('portal/assets/images/subtract-circle-icon.png') }}" alt="Remove Period" class="cursor-pointer period-subtract-icon"
                                                         data-period-id="{{ $period->id }}">
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <div id="new-period-input-template">
                                    <div class="row dynamic-row new-period-row">
                                        <div class="col-12 col-md-5">
                                            <label>Period Name</label>
                                            <input type="text" class="form-control period-name-input" placeholder="Period Name">
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <label>From</label>
                                            <input type="date" class="form-control period-from-input" placeholder="From">
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <label>To</label>
                                            <input type="date" class="form-control period-to-input" placeholder="To">
                                        </div>
                                        <div class="col-12 col-md-1 d-flex align-items-end pb-1">
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="{{ asset('portal/assets/images/add-circle-green-icon.png') }}" alt="Add Period" class="cursor-pointer period-add-icon">
                                                <img src="{{ asset('portal/assets/images/subtract-circle-icon.png') }}" alt="Clear Row" class="cursor-pointer period-clear-icon">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="periods-wrapper" style="border: 1px solid #AFAFAF; border-radius: 16px; padding: 24px;" class="mt-3">
                            @php
                                $periodGroups = $hotel_periods->groupBy('name');
                            @endphp

                            @foreach ($periodGroups as $periodName => $periodsWithSameName)
                                @foreach ($periodsWithSameName as $index => $period)
                                    @php
                                        $periodId  = 'period_' . $period->id;
                                        $periodJsId = 'period_' . $period->id;
                                        $periodNameString = preg_replace('/\s+/', '', $periodName);
                                        $isFirst = $index === 0;
                                    @endphp

                                    <div class="period-section mb-4 existing-period {{ $isFirst ? '' : 'd-none' }}" id="{{ $periodJsId }}_section" data-period-id="{{ $periodId }}">
                                        <div class="{{ $periodNameString }}PeriodClass mb-3" data-period-name="{{ $periodNameString }}">
                                            @foreach ($periodsWithSameName as $periodInfo)
                                                <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap mb-3 {{ $periodInfo->id }}_periodSectionRemoved">
                                                    <h6 class="mb-0 period-title">
                                                        {{ $periodInfo->name }} ({{ $periodInfo->from ? \Carbon\Carbon::parse($periodInfo->from)->format('d/m/Y') : 'N/A' }} to {{ $periodInfo->to ? \Carbon\Carbon::parse($periodInfo->to)->format('d/m/Y') : 'N/A' }})
                                                    </h6>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <p class="mb-0">Last Updated: {{ $periodInfo->updated_at->format('d/m/Y') }}</p>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        <div class="table-responsive custom-table-header">
                                            <table class="table table-flush">
                                                <thead class="thead-light">
                                                <tr>
                                                    <th class="w-25">Room Category</th>
                                                    <th class="w-25">Room Type</th>
                                                    <th class="w-25">Set Price</th>
                                                    <th class="w-15"></th>
                                                    <th class="w-10">%</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @foreach ($period->rooms as $key=>$room)
                                                    @php
                                                        $dyNo = $key+1;
                                                        $roomId = Crypt::encrypt($room->id);
                                                        $room_category_name = str_replace(' ', '', $room->category->name);
                                                        $room_type_name = str_replace(' ', '', $room->type->name);
                                                        $period_name = str_replace(' ', '', $period->name);
                                                    @endphp
                                                    <tr data-category-id="{{ Crypt::encrypt($room->category_id) }}"
                                                        data-type-id="{{ Crypt::encrypt($room->type_id) }}" data-room-id="{{ $roomId }}" data-status="existing">
                                                        <td>{{ $room->category->name }}
                                                            <input type="hidden" name="pricing[{{ $periodJsId }}][{{ $roomId }}][category_id]" value="{{ Crypt::encrypt($room->category_id) }}">
                                                        </td>
                                                        <td>{{ $room->type->name }}
                                                            <input type="hidden" name="pricing[{{ $periodJsId }}][{{ $roomId }}][type_id]" value="{{ Crypt::encrypt($room->type_id) }}">
                                                        </td>
                                                        <td>
                                                            <input type="number" step="0.01" name="pricing[{{ $periodJsId }}][{{ $roomId }}][price]"
                                                                   class="form-control periodsPriceUpdate periods_update_{{ $period_name }}_{{ $dyNo }}_{{ $room->room_category_id }}_{{ $room_category_name }}_{{ $room_type_name }}_price"
                                                                   data-periods-price-class="periods_update_{{ $period_name }}_{{ $dyNo }}_{{ $room->room_category_id }}_{{ $room_category_name }}_{{ $room_type_name }}_price"
                                                                   value="{{ $room->price }}" required>
                                                        </td>
                                                        <td>
                                                            <input type="number" step="0.01" name="pricing[{{ $periodJsId }}][{{ $roomId }}][extra]"
                                                                   class="form-control periodsPriceUpdate periods_update_{{ $period_name }}_{{ $dyNo }}_{{ $room->room_category_id }}_{{ $room_category_name }}_{{ $room_type_name }}_extra"
                                                                   data-periods-price-class="periods_update_{{ $period_name }}_{{ $dyNo }}_{{ $room->room_category_id }}_{{ $room_category_name }}_{{ $room_type_name }}_extra"
                                                                   value="{{ $room->extra }}">
                                                        </td>
                                                        <td>
                                                            <div style="background-color: #F2F2F2; width: 40px; height: 40px; display: flex; justify-content: center; align-items: center; border-radius: 8px;">
                                                                %
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                @endforeach
                            @endforeach

                            {{--Hotel Periods--}}
                            {{--@foreach ($hotel_periods as $period)
                                @php
                                    $periodId = 'period_' . $period->id;
                                    $periodJsId = 'period_' . $period->id;
                                @endphp
                                <div class="period-section mb-4 existing-period" id="{{ $periodJsId }}_section" data-period-id="{{ $periodId }}">
                                    <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap mb-3">
                                        <h6 class="mb-0 period-title">{{ $period->name }} ({{ $period->from ? \Carbon\Carbon::parse($period->from)->format('d/m/Y') : 'N/A' }} to {{ $period->to ? \Carbon\Carbon::parse($period->to)->format('d/m/Y') : 'N/A' }})</h6>
                                        <div class="d-flex align-items-center gap-2">
                                            <p class="mb-0">Last Updated: {{ $period->updated_at->format('d/m/Y') }}</p>
                                        </div>
                                    </div>
                                    <div class="table-responsive custom-table-header">
                                        <table class="table table-flush">
                                            <thead class="thead-light">
                                            <tr>
                                                <th class="w-25">Room Category</th>
                                                <th class="w-25">Room Type</th>
                                                <th class="w-25">Set Price</th>
                                                <th class="w-15"></th>
                                                <th class="w-10">%</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach ($period->rooms as $key=>$room)
                                                @php
                                                    $dyNo = $key+1;
                                                    $roomId = Crypt::encrypt($room->id);
                                                    $room_category_name = str_replace(' ', '', $room->category->name);
                                                    $room_type_name = str_replace(' ', '', $room->type->name);
                                                    $period_name = str_replace(' ', '', $period->name);
                                                @endphp
                                                <tr data-category-id="{{ Crypt::encrypt($room->category_id) }}"
                                                    data-type-id="{{ Crypt::encrypt($room->type_id) }}" data-room-id="{{ $roomId }}" data-status="existing">
                                                    <td>{{ $room->category->name }}
                                                        <input type="hidden" name="pricing[{{ $periodJsId }}][{{ $roomId }}][category_id]" value="{{ Crypt::encrypt($room->category_id) }}">
                                                    </td>
                                                    <td>{{ $room->type->name }}
                                                        <input type="hidden" name="pricing[{{ $periodJsId }}][{{ $roomId }}][type_id]" value="{{ Crypt::encrypt($room->type_id) }}">
                                                    </td>
                                                    <td>
                                                        <input type="number" step="0.01" name="pricing[{{ $periodJsId }}][{{ $roomId }}][price]"
                                                               class="form-control periodsPriceUpdate periods_update_{{ $period_name }}_{{ $dyNo }}_{{ $room->room_category_id }}_{{ $room_category_name }}_{{ $room_type_name }}_price"
                                                               data-periods-price-class="periods_update_{{ $period_name }}_{{ $dyNo }}_{{ $room->room_category_id }}_{{ $room_category_name }}_{{ $room_type_name }}_price"
                                                               value="{{ $room->price }}" required>
                                                    </td>
                                                    <td>
                                                        <input type="number" step="0.01" name="pricing[{{ $periodJsId }}][{{ $roomId }}][extra]"
                                                               class="form-control periodsPriceUpdate periods_update_{{ $period_name }}_{{ $dyNo }}_{{ $room->room_category_id }}_{{ $room_category_name }}_{{ $room_type_name }}_extra"
                                                               data-periods-price-class="periods_update_{{ $period_name }}_{{ $dyNo }}_{{ $room->room_category_id }}_{{ $room_category_name }}_{{ $room_type_name }}_extra"
                                                               value="{{ $room->extra }}">
                                                    </td>
                                                    <td>
                                                        <div style="background-color: #F2F2F2; width: 40px; height: 40px; display: flex; justify-content: center; align-items: center; border-radius: 8px;">
                                                            %
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endforeach--}}
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-between mt-3">
                            @if(!isset($rates_only) || !$rates_only)
                            <button class="btn btn-secondary step-1" type="button">BACK</button>
                            @else
                                <a href="{{ route('admin.hotels.index') }}" class="btn btn-secondary">Back to Hotels</a>
                            @endif
                            <div class="justify-items-end">
                                @if(isset($rates_only) && $rates_only)
                                    <button class="btn update-hotel-info" type="button" style="background-color: #004d73; color: white"
                                            data-action-url="{{ route('admin.hotels.update.save.rates', Crypt::encrypt($hotel->id)) }}" data-loader-id="updateHotelRates-loader">
                                        <span>SAVE RATES</span>
                                        <div id="updateHotelRates-loader" class="spinner-border text-white d-none overflow-hidden" role="status"
                                             style="height: 17px !important;width: 17px !important;margin-left: 5px;font-size: 16px;margin-top: 0;">
                                            <span class="sr-only">Loading...</span>
                                        </div>
                                    </button>
                                @else
                                <button class="btn update-hotel-info" type="button" style="background-color: white;color: #004d73;border: 2px solid #004d73;padding: 10px 20px;"
                                        data-action-url="{{ route('admin.hotels.update.save.rates', Crypt::encrypt($hotel->id)) }}" data-loader-id="updateHotelRates-loader">
                                    <span>SAVE RATES</span>
                                    <div id="updateHotelRates-loader" class="spinner-border d-none overflow-hidden" role="status"
                                         style="height: 17px !important;width: 17px !important;margin-left: 5px;font-size: 16px;margin-top: 0; color: #004d73 !important;">
                                        <span class="sr-only">Loading...</span>
                                    </div>
                                </button>
                                <button class="btn update-hotel-info" type="button" style="background-color: #004d73; color: white"
                                        data-action-url="{{ route('admin.hotels.update', Crypt::encrypt($hotel->id)) }}" data-loader-id="updateHotel-loader">
                                    <span>UPDATE</span>
                                    <div id="updateHotel-loader" class="spinner-border text-white d-none overflow-hidden" role="status"
                                         style="height: 17px !important;width: 17px !important;margin-left: 5px;font-size: 16px;margin-top: 0;">
                                        <span class="sr-only">Loading...</span>
                                    </div>
                                </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <!-- TODO: MODAL  -->
    <div class="modal fade" id="priceModal" tabindex="-1" aria-labelledby="addContentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-0" style="background-color: #2E5492;">
                    <div class="d-flex flex-column justify-content-center align-items-center py-5">
                        <img src="{{ asset('portal/assets/images/bell.png') }}" alt="">
                        <h4 style="color: white;">
                            "Outdated Prices"</h4>
                    </div>
                    <a href="javascript:void(0)" style="color: #0000EE; display: block; background-color: white; text-align: center; padding: 16px;">
                        Continue
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        // Initialize global variables at the very beginning
        let selectedRoomCombos = [];
        
        // Function to format date from YYYY-MM-DD to DD/MM/YYYY
        function formatDateToEuropean(dateString) {
            if (!dateString) return 'N/A';
            const date = new Date(dateString);
            const day = String(date.getDate()).padStart(2, '0');
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const year = date.getFullYear();
            return `${day}/${month}/${year}`;
        }

        $(document).ready(function () {
            // Initialize location fields based on existing data
            const selectedCountryId = $('#country').val();
            const selectedStateRawId = '{{ $hotel->state_id ?? '' }}';
            const selectedCityRawId = '{{ $hotel->city_id ?? '' }}';
            const selectedStateId = '{{ $hotel->state_id ? Crypt::encrypt($hotel->state_id) : '' }}';
            const selectedCityId = '{{ $hotel->city_id ? Crypt::encrypt($hotel->city_id) : '' }}';
            
            // Wait for DOM to be ready, then initialize
            setTimeout(function() {
                if (selectedCountryId) {
                    // Get the selected country name
                    const selectedCountryName = $('#country option:selected').text().trim();
                    console.log('Initial country name:', selectedCountryName);
                    console.log('Selected country ID:', selectedCountryId);
                    console.log('Selected state ID:', selectedStateId);
                    console.log('Selected city ID:', selectedCityId);
                    
                    // Check if it's Brazil
                    if (selectedCountryName === 'Brazil') {
                        console.log('Initializing Brazil - showing state field');
                        // Show state field for Brazil
                        $('#state-field').show();
                        $('#state').prop('required', true);
                        
                        // Load states and set selected state
                        loadStatesByCountry(selectedCountryId, selectedStateId, selectedStateRawId);
                    } else {
                        console.log('Initializing non-Brazil - hiding state field');
                        // Hide state field for other countries
                        $('#state-field').hide();
                        $('#state').prop('required', false);
                        
                        // Load cities directly
                        loadCitiesByCountry(selectedCountryId, selectedCityId, selectedCityRawId);
                    }
                }
            }, 100); // 100ms delay

            // Dynamic location logic
            $('#country').on('change', function() {
                const countryId = $(this).val();
                const stateField = $('#state-field');
                const stateSelect = $('#state');
                const citySelect = $('#city_id');
                
                // Reset state and city
                stateSelect.empty().append('<option value="">Select State</option>');
                citySelect.empty().append('<option value="">Select a city</option>').prop('disabled', true);
                
                if (countryId) {
                    // Get the selected country name
                    const selectedCountryName = $('#country option:selected').text().trim();
                    console.log('Selected country name:', selectedCountryName);
                    
                    if (selectedCountryName === 'Brazil') {
                        console.log('Showing state field for Brazil');
                        // Show state field for Brazil
                        stateField.show();
                        stateSelect.prop('required', true);
                        
                        // Load states for Brazil
                        loadStatesByCountry(countryId);
                    } else {
                        console.log('Hiding state field for non-Brazil country');
                        // Hide state field for other countries
                        stateField.hide();
                        stateSelect.prop('required', false);
                        
                        // Load cities directly for non-Brazil countries
                        loadCitiesByCountry(countryId);
                    }
                } else {
                    stateField.hide();
                    stateSelect.prop('required', false);
                }
            });
            
            $('#state').on('change', function() {
                const stateId = $(this).val();
                if (stateId) {
                    loadCitiesByState(stateId);
                } else {
                    $('#city_id').empty().append('<option value="">Select a city</option>').prop('disabled', true);
                }
            });
            
            // Helper functions
            function loadStatesByCountry(countryId, selectedStateId = null, selectedStateRawId = null) {
                $.ajax({
                    url: '{{ route('get.data') }}',
                    method: 'GET',
                    data: { country_id: countryId, get_states: true },
                    success: function(response) {
                        const stateSelect = $('#state');
                        stateSelect.empty().append('<option value="">Select State</option>');
                        
                        if (response.states && response.states.length > 0) {
                            response.states.forEach(function(state) {
                                console.log('Comparing raw IDs:', state.raw_id == selectedStateRawId,
                                    " state.raw_id:", state.raw_id, "selectedStateRawId:", selectedStateRawId);
                                const isSelected = selectedStateId && state.raw_id == selectedStateRawId;
                                stateSelect.append(
                                    `<option value="${state.id}" ${isSelected ? 'selected' : ''}>${state.name}</option>`
                                );
                            });
                            
                            // If we have a selected state, load its cities
            if (selectedStateId) {
                                loadCitiesByState(selectedStateId, selectedCityId, selectedCityRawId);
                            }
                        }
                    },
                    error: function() {
                        console.error('Failed to load states');
                    }
                });
            }
            
            function loadCitiesByCountry(countryId, selectedCityId = null, selectedCityRawId = null) {
                $.ajax({
                    url: '{{ route('get.data') }}',
                    method: 'GET',
                    data: { country_id: countryId },
                    success: function(response) {
                        const citySelect = $('#city_id');
                        citySelect.empty().append('<option value="">Select a city</option>');
                        
                        if (response.cities && response.cities.length > 0) {
                            response.cities.forEach(function(city) {
                                console.log('Comparing city raw IDs:', city.raw_id == selectedCityRawId,
                                    " city.raw_id:", city.raw_id, "selectedCityRawId:", selectedCityRawId);
                                const isSelected = selectedCityId && city.raw_id == selectedCityRawId;
                                citySelect.append(
                                    `<option value="${city.id}" ${isSelected ? 'selected' : ''}>${city.name}</option>`
                                );
                            });
                            citySelect.prop('disabled', false);
                        }
                    },
                    error: function() {
                        console.error('Failed to load cities');
                    }
                });
            }
            
            function loadCitiesByState(stateId, selectedCityId = null, selectedCityRawId = null) {
                $.ajax({
                    url: '{{ route('get.data') }}',
                    method: 'GET',
                    data: { state_id: stateId },
                    success: function(response) {
                        const citySelect = $('#city_id');
                        citySelect.empty().append('<option value="">Select a city</option>');
                        
                        if (response.cities && response.cities.length > 0) {
                            response.cities.forEach(function(city) {
                                console.log('Comparing city raw IDs:', city.raw_id == selectedCityRawId,
                                    " city.raw_id:", city.raw_id, "selectedCityRawId:", selectedCityRawId);
                                const isSelected = selectedCityId && city.raw_id == selectedCityRawId;
                                citySelect.append(
                                    `<option value="${city.id}" ${isSelected ? 'selected' : ''}>${city.name}</option>`
                                );
                            });
                            citySelect.prop('disabled', false);
                        }
                    },
                    error: function() {
                        console.error('Failed to load cities');
                    }
                });
            }

            // Email validation on input
            $('input[name="email"]').on('input', function() {
                const emailInput = $(this);
                const emailValue = emailInput.val().trim();
                
                if (!emailValue) {
                    emailInput.removeClass('is-invalid');
                    $('#email-error').text('');
                    return;
                }
                
                // Split emails and validate each
                const emails = emailValue.split(',').map(email => email.trim()).filter(email => email);
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                
                for (let email of emails) {
                    if (!emailRegex.test(email)) {
                        emailInput.addClass('is-invalid');
                        $('#email-error').text('Please enter valid email addresses separated by commas.');
                        return;
                    }
                }
                
                emailInput.removeClass('is-invalid');
                $('#email-error').text('');
            });

            $('#state').on('change', function () {
                getCitiesByState(url, $(this).val(), 'city_id');
            });
        });
    </script>
    <script>
        $(document).ready(function () {
            // Get selected type IDs grouped by category for proper category-type relationships
            // Use unencrypted IDs for comparison since encryption creates different values each time
            const selectedTypeIdsByCategory = @json($hotel->roomCategoryTypes->groupBy('room_category_id')->map(function($items) {
                return $items->pluck('room_type_id')->toArray();
            }));
            let getDataUrl = '{{ route('get.data') }}';

            // Check for step hash in URL and navigate to that step
            const hash = window.location.hash;
            if (hash === '#step-2') {
                // Make sure we're on step 2 after redirect
                setTimeout(function() {
                    document.getElementById('hotel-step-1').classList.add('d-none');
                    document.getElementById('hotel-step-2').classList.remove('d-none');
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }, 100);
            }


            $('body').on("click", ".dropdown-menu", function (e) {
                e.stopPropagation();
            });

            // Ensure search field is visible when dropdown opens
            $('.dropdown-toggle').on('click', function() {
                setTimeout(function() {
                    $('#categorySearch').show().css({
                        'display': 'block !important',
                        'visibility': 'visible !important',
                        'opacity': '1 !important'
                    });
                }, 100);
            });

            // Show room type search when dropdown opens
            $('#btn-room-types').on('click', function() {
                setTimeout(function() {
                    $('#roomTypeSearch').show().css({
                        'display': 'block !important',
                        'visibility': 'visible !important',
                        'opacity': '1 !important'
                    });
                }, 100);
            });

            // Search functionality for room categories
            $('#categorySearch').on('input', function() {
                const searchTerm = $(this).val().toLowerCase().trim();
                console.log('🔍 Searching for:', searchTerm); // Debug log
                console.log('📊 Total category items:', $('.category-item').length); // Debug log
                
                let visibleCount = 0;
                
                $('.category-item').each(function() {
                    const $item = $(this);
                    const categoryText = $item.find('label').text().toLowerCase().trim();
                    const checkboxValue = $item.find('input[type="checkbox"]').val();
                    
                    console.log('🔍 Checking category:', categoryText, '| Value:', checkboxValue, '| Search term:', searchTerm);
                    
                    if (searchTerm === '' || categoryText.includes(searchTerm)) {
                        $item.show();
                        visibleCount++;
                        console.log('✅ Showing:', categoryText);
                    } else {
                        $item.hide();
                        console.log('❌ Hiding:', categoryText);
                    }
                });
                
                console.log('📈 Visible items after search:', visibleCount);
                
                // Update Select All state based on visible items
                if (searchTerm) {
                    // In search mode: update select all based on visible items
                    let visibleChecked = $('.category-item:visible .checkbox-category:checked').length;
                    if (visibleCount > 0) {
                        $('.select-all-category').prop('checked', visibleChecked === visibleCount);
                        $('.select-label-category').text(visibleChecked === visibleCount ? ' Deselect' : ' Select');
                    } else {
                        $('.select-all-category').prop('checked', false);
                        $('.select-label-category').text(' Select');
                    }
                } else {
                    // Normal mode: update select all based on all items
                    let totalChecked = $('.checkbox-category:checked').length;
                    let totalItems = $('.checkbox-category').length;
                    $('.select-all-category').prop('checked', totalChecked === totalItems);
                    $('.select-label-category').text(totalChecked === totalItems ? ' Deselect' : ' Select');
                }
                
                // Show "No results" message if no items are visible
                if (searchTerm && visibleCount === 0) {
                    if ($('#no-results-message').length === 0) {
                        $('#categoryList').append('<li id="no-results-message" class="px-2 py-2 text-muted text-center"><i class="fas fa-search"></i> No categories found matching "' + searchTerm + '"</li>');
                    }
                } else {
                    $('#no-results-message').remove();
                }
            });

            // Search functionality for room types
            $('#roomTypeSearch').on('input', function() {
                const searchTerm = $(this).val().toLowerCase().trim();
                console.log('🔍 Searching room types for:', searchTerm); // Debug log
                console.log('📊 Total room type items:', $('.room-type-item').length); // Debug log
                
                let visibleCount = 0;
                let visibleCategories = new Set();
                
                // First, hide all room type items and check which ones match
                $('.room-type-item').each(function() {
                    const $item = $(this);
                    const roomTypeText = $item.find('label').text().toLowerCase().trim();
                    const checkboxValue = $item.find('input[type="checkbox"]').val();
                    
                    console.log('🔍 Checking room type:', roomTypeText, '| Value:', checkboxValue, '| Search term:', searchTerm);
                    
                    if (searchTerm === '' || roomTypeText.includes(searchTerm)) {
                        $item.show();
                        visibleCount++;
                        console.log('✅ Showing:', roomTypeText);
                        
                        // Track which category this item belongs to
                        const categoryHeader = $item.prevAll('.dropdown-header:first');
                        if (categoryHeader.length) {
                            visibleCategories.add(categoryHeader[0]);
                        }
                    } else {
                        $item.hide();
                        console.log('❌ Hiding:', roomTypeText);
                    }
                });
                
                // Show/hide category headers based on visible items
                $('.dropdown-header').each(function() {
                    const $header = $(this);
                    const hasVisibleItems = $header.nextUntil('.dropdown-header').filter('.room-type-item:visible').length > 0;
                    
                    if (searchTerm === '' || hasVisibleItems) {
                        $header.show();
                    } else {
                        $header.hide();
                    }
                });
                
                console.log('📈 Visible room type items after search:', visibleCount);
                
                // Update Select All state based on visible items
                if (searchTerm) {
                    // In search mode: update select all based on visible items
                    let visibleChecked = $('.room-type-item:visible .checkbox-type:checked').length;
                    if (visibleCount > 0) {
                        $('.select-all-type').prop('checked', visibleChecked === visibleCount);
                        $('.select-label-type').text(visibleChecked === visibleCount ? ' Deselect' : ' Select');
                    } else {
                        $('.select-all-type').prop('checked', false);
                        $('.select-label-type').text(' Select');
                    }
                } else {
                    // Normal mode: update select all based on all items
                    let totalChecked = $('.checkbox-type:checked').length;
                    let totalItems = $('.checkbox-type').length;
                    $('.select-all-type').prop('checked', totalChecked === totalItems);
                    $('.select-label-type').text(totalChecked === totalItems ? ' Deselect' : ' Select');
                }
                
                // Show "No results" message if no items are visible
                if (searchTerm && visibleCount === 0) {
                    if ($('#no-room-type-results-message').length === 0) {
                        $('.room-type-options').append('<li id="no-room-type-results-message" class="px-2 py-2 text-muted text-center"><i class="fas fa-search"></i> No room types found matching "' + searchTerm + '"</li>');
                    }
                } else {
                    $('#no-room-type-results-message').remove();
                }
            });

            $('.select-all-category').click(function () {
                let checked = $(this).is(':checked');
                
                // Only affect visible categories (search results)
                $('.category-item:visible .checkbox-category').prop('checked', checked);
                
                // Update the select all checkbox state based on visible items
                let visibleCheckboxes = $('.category-item:visible .checkbox-category');
                let visibleChecked = $('.category-item:visible .checkbox-category:checked');
                
                if (visibleCheckboxes.length > 0) {
                    // If all visible items are checked, check the select all
                    // If no visible items are checked, uncheck the select all
                    // If some are checked, keep the current state
                    if (visibleChecked.length === visibleCheckboxes.length) {
                        $(this).prop('checked', true);
                        $('.select-label-category').text(' Deselect');
                    } else if (visibleChecked.length === 0) {
                        $(this).prop('checked', false);
                        $('.select-label-category').text(' Select');
                    }
                }
                
                updateCategoryCount();
                fetchRoomTypes();
            });

            $('.checkbox-category').on('change', function () {
                // Check if we're in search mode (search field has value)
                let searchTerm = $('#categorySearch').val().trim();
                
                if (searchTerm) {
                    // In search mode: only consider visible items for select all state
                    let visibleTotal = $('.category-item:visible .checkbox-category').length;
                    let visibleChecked = $('.category-item:visible .checkbox-category:checked').length;
                    
                    if (visibleTotal > 0) {
                        $('.select-all-category').prop('checked', visibleChecked === visibleTotal);
                        $('.select-label-category').text(visibleChecked === visibleTotal ? ' Deselect' : ' Select');
                    }
                } else {
                    // Normal mode: consider all items
                let total = $('.checkbox-category:checked').length;
                let all = $('.checkbox-category').length;
                $('.select-all-category').prop('checked', total === all);
                $('.select-label-category').text(total === all ? ' Deselect' : ' Select');
                }
                
                updateCategoryCount();
                fetchRoomTypes();
            });

            function updateCategoryCount() {
                let total = $('.checkbox-category:checked').length;
                console.log('Updating category count:', total);
                $('.dropdown-text-category').text(`${total} Room Categor${total !== 1 ? 'ies' : 'y'} Selected`);
            }

            function updateTypeCount() {
                let total = $('.checkbox-type:checked').length;
                $('.dropdown-text-type').text(`${total} Room Type${total !== 1 ? 's' : ''} Selected`);
            }

            function fetchRoomTypes() {
                let selectedCategories = $('.checkbox-category:checked').map(function () {
                    return $(this).val();
                }).get();
                console.log('fetchRoomTypes called with categories:', selectedCategories);

                let ul = $('.room-type-options');
                ul.find('li:gt(1)').remove();

                // If no categories selected, clear room types and disable dropdown
                if (selectedCategories.length === 0) {
                    let ul = $('.room-type-options');
                    ul.find('li:gt(1)').remove();
                    $('#btn-room-types').prop('disabled', true);
                    updateTypeCount();
                    return;
                }

                $.ajax({
                    url: getDataUrl,
                    method: 'GET',
                    data: {
                        _token: '{{ csrf_token() }}',
                        type: 'getRoomTypes',
                        category_ids: selectedCategories,
                        hotelId: '{{ Crypt::encrypt($hotel->id) }}',
                    },
                    success: function (response) {
                        console.log('Room types response:', response);
                        let ul = $('.room-type-options');
                        ul.find('li:gt(1)').remove();

                        if (response.success && response.grouped_types && response.grouped_types.length > 0) {
                        console.log('selectedTypeIdsByCategory:', selectedTypeIdsByCategory);
                        response.grouped_types.forEach(group => {
                            ul.append(`<li class="dropdown-header fw-bold px-2 text-secondary" data-category-uid="${group.category_uid}" data-category-id="${group.category_id}" data-category-name="${group.category_name}">${group.category_name}</li>`);

                            group.types.forEach(type => {
                                    // Check if this type is selected for this specific category
                                    const categorySelectedTypes = selectedTypeIdsByCategory[group.category_uid] || [];
                                    console.log(`Category ${group.category_uid} selected types:`, categorySelectedTypes);
                                    console.log(`Type ${type.uid} should be checked:`, categorySelectedTypes.includes(type.uid));
                                    const isChecked = categorySelectedTypes.includes(type.uid) ? 'checked' : '';
                                    
                                    ul.append(`<li class="room-type-item">
                                        <label class="form-check-label px-2 d-block">
                                            <input name="room_type_id[]" type="checkbox" class="checkbox-type" value="${type.encrypted_id}" data-type-uid="${type.uid}" ${isChecked} />
                                            ${type.name}
                                        </label>
                                    </li>`);
                            });
                        });

                        $('#btn-room-types').prop('disabled', false);
                        } else {
                            console.warn('No room types found for selected categories');
                        }
                        
                        updateTypeCount();
                        let totalTypes = $('.checkbox-type').length;
                        $('.select-all-type').prop('checked', totalTypes > 0 && $('.checkbox-type:checked').length === totalTypes);
                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching room types:', error);
                        console.error('Response:', xhr.responseText);
                    }
                });
            }


            $('body').on('click', '.select-all-type', function () {
                let checked = $(this).is(':checked');
                
                // Only affect visible room types (search results)
                $('.room-type-item:visible .checkbox-type').prop('checked', checked);
                
                // Update the select all checkbox state based on visible items
                let visibleCheckboxes = $('.room-type-item:visible .checkbox-type');
                let visibleChecked = $('.room-type-item:visible .checkbox-type:checked');
                
                if (visibleCheckboxes.length > 0) {
                    // If all visible items are checked, check the select all
                    // If no visible items are checked, uncheck the select all
                    // If some are checked, keep the current state
                    if (visibleChecked.length === visibleCheckboxes.length) {
                        $(this).prop('checked', true);
                        $('.select-label-type').text(' Deselect');
                    } else if (visibleChecked.length === 0) {
                        $(this).prop('checked', false);
                        $('.select-label-type').text(' Select');
                    }
                }
                
                updateTypeCount();
                
                // Note: Pricing table updates will happen when user clicks Next button
            });

            let totalCategories = $('.checkbox-category:checked').length;
            let allCategories = $('.checkbox-category').length;

            if (totalCategories > 0) {
                fetchRoomTypes();
                $('.select-all-category').prop('checked', totalCategories === allCategories);
                $('.select-label-category').text(totalCategories === allCategories ? ' Deselect' : ' Select');
                updateCategoryCount();
            // Enable room type dropdown if categories are selected
            $('#btn-room-types').prop('disabled', false);
            
            // Note: Pricing table updates will happen when user clicks Next button
        } else {
            // Disable room type dropdown if no categories selected
            $('#btn-room-types').prop('disabled', true);
            updateCategoryCount();
        }

            $('#state').on('change', function () {
                getCitiesByState(getDataUrl, $(this).val(), 'city_id');
            });

            // Initialize other variables
            let newPeriodJsCounter = 0;
            let newPeriodInputCounter = {{ $hotel_periods->count() }};
            const $form = $('#editHotel-form');
            const loaderId = 'updateHotel-loader';

            function collectRoomData() {
                roomTypes = [];
                $('#room_type_id').each(function () {
                    const roomTypeId = $(this).val();
                    const roomTypeName = $(this).find('option:selected').text();
                    roomTypes.push({
                        id: roomTypeId,
                        name: roomTypeName
                    });
                });
            }

            initializeValidation();
            setupEventHandlers();
            addValidationRulesForPeriods();
            addValidationRulesForPricing();

            function initializeValidation() {
                $('#periods-wrapper .period-section tbody tr').each(function () {
                    const $row = $(this);
                    if (!$row.data('category-name')) {
                        const categoryName = $row.find('td:first-child').text().trim();
                        const typeName = $row.find('td:nth-child(2)').text().trim();
                        $row.attr('data-category-name', categoryName);
                        $row.attr('data-type-name', typeName);
                    }
                });

                const validator = $form.validate({
                    rules: {
                        payment_method_id: {
                            required: true
                        },
                        name: {
                            required: true
                        },
                        email: {
                            required: true
                        },
                        contact_no: {
                            required: true,
                            digits: true,
                            minlength: 10,
                            maxlength: 15
                        },
                        hotel_website: {
                            required: true
                        },
                        'room_type_id[]': {
                            required: true
                        },
                        'room_category_id[]': {
                            required: true
                        },
                        country_id: {
                            required: true
                        },
                        state_id: {
                            required: function() {
                                return $('#country option:selected').text().trim() === 'Brazil';
                            }
                        },
                        city_id: {
                            required: true
                        },
                        address: {
                            required: true
                        },
                        check_in_time: {
                            required: true
                        },
                        check_out_time: {
                            required: true
                        },
                        'add_ons[]': {
                            required: true
                        },
                        'payment[]': {
                            required: true
                        },
                        allow_access: {
                            required: true
                        },
                        status: {
                            required: true
                        }
                    },
                    messages: {
                        payment_method_id: {
                            required: "Please select a payment method."
                        },
                        name: {
                            required: "Hotel name is required."
                        },
                        email: {
                            required: "Email addresses are required."
                        },
                        contact_no: {
                            required: "Contact number is required.",
                            digits: "Please enter only digits.",
                            minlength: "Contact number must be at least 10 digits.",
                            maxlength: "Contact number cannot exceed 15 digits."
                        },
                        hotel_website: {
                            required: "Hotel website is required."
                        },
                        room_type: {
                            required: "Please select at least one room type."
                        },
                        room_category: {
                            required: "Please select at least one room category."
                        },
                        country_id: {
                            required: "Country is required."
                        },
                        state_id: {
                            required: "State is required for Brazil."
                        },
                        city_id: {
                            required: "City is required."
                        },
                        address: {
                            required: "Address is required."
                        },
                        check_in_time: {
                            required: "Check-in time is required."
                        },
                        check_out_time: {
                            required: "Check-out time is required."
                        },
                        add_ons: {
                            required: "Please list available add-ons."
                        },
                        payment: {
                            required: "Payment information is required."
                        },
                        allow_access: {
                            required: "Please indicate if access is allowed."
                        },
                        status: {
                            required: "Please select the hotel status."
                        }
                    },
                    errorPlacement: function (error, element) {
                        error.addClass('invalid-feedback');
                        if (element.attr('name') === 'room_category_id[]') {
                            error.appendTo('#error-room-category');
                        } else if (element.attr('name') === 'room_type_id[]') {
                            error.appendTo('#error-room-type');
                        } else if (element.parent('.input-group').length) {
                            error.insertAfter(element.parent());
                        } else if (element.is(':checkbox') || element.is(':radio')) {
                            error.insertAfter(element.closest('.form-check'));
                        } else {
                            error.insertAfter(element);
                        }
                    },
                    highlight: function (element) {
                        $(element).addClass('is-invalid');
                    },
                    unhighlight: function (element) {
                        $(element).removeClass('is-invalid');
                        $(element).next('.invalid-feedback').remove();
                    },
                    ignore: [],
                });
            }

            function handleSaveHotelInfo(e) {
                e.preventDefault();

                /*if (!validateAllForms()) {
                    return false;
                }*/

                const $button = $(this);
                const formData = prepareFormData();
                console.log('Form data being sent:', formData);
                let actionType = 'POST';
                let actionURL = $button.attr('data-action-url');
                let loaderId = $button.attr('data-loader-id');

                // Disable button and show loader
                $button.prop('disabled', true);
                if (loaderId) {
                    $(`#${loaderId}`).removeClass('d-none');
                }

                // Make AJAX call with custom handlers
                $.ajax({
                    url: actionURL,
                    type: actionType,
                    contentType: false,
                    processData: false,
                    dataType: 'json',
                    cache: false,
                    data: formData,
                    success: function (response) {
                        let responseTitle = response.title;
                        let responseMessage = response.message;
                        let responseIcon = response.icon;
                        let responseStatus = response.status;

                        $.notify({
                            title: responseTitle,
                            message: responseMessage,
                            icon: responseIcon,
                        }, {
                            type: responseStatus,
                            z_index: 2000,
                            animate: {
                                enter: 'animated bounceInDown',
                                exit: 'animated bounceOutUp'
                            },
                            template: `
                            <div data-notify="container" class="col-xs-11 col-sm-4 alert alert-{0}" role="alert" style="color: white;">
                                <span data-notify="icon"></span>
                                <span data-notify="title" style="color: white;">{1}</span>
                                <span data-notify="message" style="color: white;">{2}</span>
                            </div>
                        `
                        });

                        // Redirect to URL if provided
                        setTimeout(function () {
                            if (response.redirect_url) {
                                window.location.href = response.redirect_url;
                            }
                        }, 1000);
                    },
                    error: function (response) {
                        let responseMessage = "An error occurred. Please try again.";

                        if (response.status === 422 && response.responseJSON.errors) {
                            let errors = response.responseJSON.errors;
                            responseMessage = '<ul>';
                            $.each(errors, function (key, value) {
                                if (Array.isArray(value)) {
                                    responseMessage += `<li>${value[0]}</li>`;
                                } else {
                                    responseMessage += `<li>${value}</li>`;
                                }
                            });
                            responseMessage += '</ul>';
                        } else if (response.responseJSON && response.responseJSON.message) {
                            responseMessage = response.responseJSON.message;
                        }

                        $.notify({
                            title: '<strong>Error!</strong>',
                            message: responseMessage,
                            icon: 'fa fa-exclamation-triangle',
                        }, {
                            type: 'danger',
                            z_index: 2000,
                            animate: {
                                enter: 'animated bounceInDown',
                                exit: 'animated bounceOutUp'
                            },
                            template: `
                                <div data-notify="container" class="col-xs-11 col-sm-4 alert alert-{0}" role="alert" style="color: white;">
                                    <span data-notify="icon"></span>
                                    <span data-notify="title" style="color: white;">{1}</span>
                                    <span data-notify="message" style="color: white;">{2}</span>
                                </div>
                            `
                        });
                    },
                    complete: function () {
                        // Re-enable button and hide loader
                        $button.prop('disabled', false);
                        if (loaderId) {
                            $(`#${loaderId}`).addClass('d-none');
                        }
                    }
                });
            }

            function validateAllForms() {
                let isValid = true;

                if (!$form.valid()) {
                    isValid = false;
                }

                if ($('#existing-period-inputs .dynamic-row:not([style*="display: none"])').length === 0 && $('#new-period-input-template .period-name-input').val().trim() === '') {
                    alert("Please add at least one period.");
                    isValid = false;
                } else {
                    $('.period-section').each(function () {
                        const $section = $(this);
                        $section.find('input[name$="[price]"]').each(function () {
                            const priceInput = $(this);
                            priceInput.removeClass('is-invalid');
                            priceInput.next('.invalid-feedback').remove();

                            if (priceInput.val().trim() === '' || !$.isNumeric(priceInput.val().trim())) {
                                isValid = false;
                                priceInput.addClass('is-invalid');
                                priceInput.after('<div class="invalid-feedback">Price is required and must be numeric.</div>');
                            }
                        });
                    });
                }

                if (!isValid) {
                    $('html, body').animate({
                        scrollTop: $('.is-invalid').first().offset().top - 100
                    }, 500);
                }
                return isValid;
            }

            function escapeHtml(unsafe) {
                if (typeof unsafe !== 'string') return unsafe;
                return unsafe
                    .replace(/&/g, "&amp;")
                    .replace(/</g, "&lt;")
                    .replace(/>/g, "&gt;")
                    .replace(/"/g, "&quot;")
                    .replace(/'/g, "&#039;");
            }

            function unescapeHtml(str) {
                const txt = document.createElement("textarea");
                txt.innerHTML = str;
                return txt.value;
            }

            function generateSingleRoomRowHtml(periodJsId, combo, isNew = true, price = '', extra = '') {
                const rowIdentifier = `${combo.categoryName}_${combo.typeName}`.replace(/[^a-zA-Z0-9_]/g, '_'); // Sanitize the key for attribute use
                const statusAttribute = 'data-status="new"';

                return `
                        <tr data-category-id="${escapeHtml(combo.categoryId)}" data-type-id="${escapeHtml(combo.typeId)}" data-category-name="${escapeHtml(combo.categoryName)}" data-type-name="${escapeHtml(combo.typeName)}" ${statusAttribute}>
                            <td>${escapeHtml(combo.categoryName)} <input type="hidden" name="pricing[${periodJsId}][${rowIdentifier}][category_id]" value="${escapeHtml(combo.categoryId)}"></td>
                            <td>${escapeHtml(combo.typeName)} <input type="hidden" name="pricing[${periodJsId}][${rowIdentifier}][type_id]" value="${escapeHtml(combo.typeId)}"></td>
                            <td><input type="number" step="0.01" name="pricing[${periodJsId}][${rowIdentifier}][price]" class="form-control" placeholder="Price" value="${price}" required></td>
                            <td><input type="number" step="0.01" name="pricing[${periodJsId}][${rowIdentifier}][extra]" class="form-control" placeholder="Extra" value="${extra}"></td>
                            <td><div style="background-color: #F2F2F2; width: 40px; height: 40px; display: flex; justify-content: center; align-items: center; border-radius: 8px;">%</div></td>
                        </tr>
                    `;
            }

            function addValidationRulesToRow($row) {
                addValidationRulesForPricingRow($row);
            }

            function collectRoomCategoryTypeRelationships() {
                const relationships = [];
                console.log('collectRoomCategoryTypeRelationships called');
                
                // Get all selected categories
                const selectedCategories = $('.checkbox-category:checked');
                console.log('Selected categories:', selectedCategories.length);
                
                selectedCategories.each(function() {
                    const categoryId = $(this).val();
                    const categoryName = $(this).closest('label').text().trim();
                    
                    // Find room types that are specifically associated with this category
                    const categoryTypes = [];
                    
                    // Debug: Log all existing headers
                    console.log('All existing headers:');
                    $('.dropdown-header').each(function() {
                        console.log('Header:', $(this).text(), 'data-category-id:', $(this).attr('data-category-id'), 'data-category-uid:', $(this).attr('data-category-uid'));
                    });
                    
                    // Look for room types under this category's header
                    // Since the checkbox values and header data-category-id don't match, 
                    // we need to find the header by matching the category name or using a different approach
                    let categoryHeader = $(`.dropdown-header`).filter(function() {
                        return $(this).text().trim() === categoryName;
                    });
                    console.log(`Looking for category header for categoryName: ${categoryName}`, categoryHeader.length);
                    
                    if (categoryHeader.length > 0) {
                        console.log(`Found category header for ${categoryId}`);
                        // Find the next room type items until we hit another header or end
                        let nextElement = categoryHeader.next();
                        let roomTypeCount = 0;
                        while (nextElement.length > 0 && !nextElement.hasClass('dropdown-header')) {
                            if (nextElement.hasClass('room-type-item')) {
                                roomTypeCount++;
                                const checkbox = nextElement.find('.checkbox-type');
                                console.log(`Room type item found, checked: ${checkbox.is(':checked')}`);
                                if (checkbox.is(':checked')) {
                                    categoryTypes.push({
                                        id: checkbox.val(),
                                        name: checkbox.closest('label').text().trim()
                                    });
                                }
                            }
                            nextElement = nextElement.next();
                        }
                        console.log(`Found ${roomTypeCount} room type items for category ${categoryId}`);
                    } else {
                        console.log(`No category header found for categoryId: ${categoryId}`);
                    }
                    
                    if (categoryTypes.length > 0) {
                        relationships.push({
                            category_id: categoryId,
                            category_name: categoryName,
                            types: categoryTypes
                        });
                    }
                });
                
                console.log('Room relationships collected:', relationships);
                return relationships;
            }

            function prepareFormData() {
                const formElement = document.getElementById('editHotel-form');
                const formData = new FormData(formElement);
                formData.append('_method', 'PUT');
                
                // Add current step information to preserve state
                const currentStep = !document.getElementById('hotel-step-1').classList.contains('d-none') ? 'step-1' : 'step-2';
                formData.append('active_tab', currentStep);

                const keysToDelete = [];
                for (let key of formData.keys()) {
                    if (key.startsWith('periods[') || key.startsWith('pricing[')) {
                        if (!key.endsWith('[period_id]') && !key.endsWith('[is_new]') && !key.endsWith('[delete]') && !key.endsWith('[category_id]') && !key.endsWith('[type_id]')) {
                            keysToDelete.push(key);
                        }
                    }
                }
                keysToDelete.forEach(key => formData.delete(key));

                const hotelPeriodsData = [];
                $('#existing-period-inputs .dynamic-row').each(function () {
                    const $periodInputRow = $(this);
                    const periodJsId = $periodInputRow.data('period-id');
                    const encryptedPeriodId = $periodInputRow.find('input[name$="[period_id]"]').val();
                    const isNewPeriod = $periodInputRow.find('input[name$="[is_new]"]').val() === '1';
                    const isMarkedForDelete = $periodInputRow.find('input[name$="[delete]"]').val() === '1';
                    const $pricingSection = $('#' + periodJsId + '_section');

                    if (isMarkedForDelete) {
                        if (encryptedPeriodId) {
                            hotelPeriodsData.push({
                                period_id: encryptedPeriodId,
                                delete: true
                            });
                        }
                    } else {
                        const periodData = {
                            name: $periodInputRow.find('input[name$="[name]"]').val().trim(),
                            from_date: $periodInputRow.find('input[name$="[from_date]"]').val(),
                            to_date: $periodInputRow.find('input[name$="[to_date]"]').val(),
                            is_new: isNewPeriod,
                            rooms: []
                        };
                        if (encryptedPeriodId) {
                            periodData.period_id = encryptedPeriodId;
                        }

                        $pricingSection.find('tbody tr').each(function () {
                            const $pricingRow = $(this);
                            const roomId = $pricingRow.data('room-id');
                            const status = $pricingRow.data('status');

                            periodData.rooms.push({
                                room_id: roomId,
                                category_id: $pricingRow.find('input[name$="[category_id]"]').val(),
                                type_id: $pricingRow.find('input[name$="[type_id]"]').val(),
                                price: $pricingRow.find('input[name$="[price]"]').val(),
                                extra: $pricingRow.find('input[name$="[extra]"]').val(),
                                status: status
                            });
                        });
                        hotelPeriodsData.push(periodData);
                    }
                });

                formData.append('hotel_periods', JSON.stringify(hotelPeriodsData));
                
                // Collect specific category-type relationships
                const roomRelationships = collectRoomCategoryTypeRelationships();
                console.log('Room relationships to send:', roomRelationships);
                if (roomRelationships.length > 0) {
                    formData.append('room_relationships', JSON.stringify(roomRelationships));
                    console.log('Added room_relationships to form data');
                } else {
                    console.log('No room relationships to send');
                }
                
                // Add removed combinations for backend deletion
                if (window.removedCombinations && window.removedCombinations.length > 0) {
                    formData.append('removed_combinations', JSON.stringify(window.removedCombinations));
                    console.log('Added removed_combinations to form data:', window.removedCombinations);
                }
                
                return formData;
            }

            function updatePricingTablesForNewSelections() {
                console.log('=== DEBUG: updatePricingTablesForNewSelections called ===');
                
                // Safety check for selectedRoomCombos
                if (typeof selectedRoomCombos === 'undefined' || !Array.isArray(selectedRoomCombos)) {
                    console.log('selectedRoomCombos not initialized, skipping update');
                    return;
                }
                
                console.log('Current selectedRoomCombos:', selectedRoomCombos);
                
                // Get all existing period sections (not just visible ones)
                const periodSections = $('#periods-wrapper .period-section');
                console.log('Found period sections:', periodSections.length);
                console.log('Period sections:', periodSections);
                
                periodSections.each(function () {
                    const $section = $(this);
                    const periodJsId = $section.data('period-id');
                    const $tbody = $section.find('tbody');
                    
                    console.log(`Processing period ${periodJsId}`);
                    console.log('Period section element:', $section);
                    console.log('Tbody element:', $tbody);
                    
                    // Get existing combinations in this period
                    const existingCombos = new Set();
                    $tbody.find('tr').each(function() {
                        const categoryName = $(this).find('td:first').text().trim();
                        const typeName = $(this).find('td:nth-child(2)').text().trim();
                        const comboKey = `${categoryName}_${typeName}`;
                        existingCombos.add(comboKey);
                    });
                    
                    console.log(`Existing combos in period ${periodJsId}:`, Array.from(existingCombos));
                    
                    // Add new combinations that don't exist yet
                    selectedRoomCombos.forEach(combo => {
                        const comboKey = `${combo.categoryName}_${combo.typeName}`;
                        
                        if (!existingCombos.has(comboKey)) {
                            console.log(`Adding new combo to period ${periodJsId}: ${comboKey}`);
                            
                            // Generate new row for this combination
                            const newRow = generatePricingRowForCombo(combo, periodJsId);
                            $tbody.append(newRow);
                            
                            // Add validation rules for the new row
                            const $newRow = $tbody.find('tr').last();
                            addValidationRulesForPricingRow($newRow);
                        }
                    });
                });
            }

            function generatePricingRowForCombo(combo, periodJsId) {
                const rowId = `new_${Date.now()}_${Math.random().toString(36).substr(2, 9)}`;
                const dataPeriodNameClass = periodJsId.replace(/[^a-zA-Z0-9]/g, '');
                const comboCategoryName = combo.categoryName.replace(/\s+/g, '');
                const comboTypeName = combo.typeName.replace(/\s+/g, '');
                
                return `
                    <tr data-category-id="${combo.categoryId}" data-type-id="${combo.typeId}" data-room-id="" data-status="new">
                        <td>${combo.categoryName} <input type="hidden" name="pricing[${periodJsId}][${rowId}][category_id]" value="${combo.categoryId}"></td>
                        <td>${combo.typeName} <input type="hidden" name="pricing[${periodJsId}][${rowId}][type_id]" value="${combo.typeId}"></td>
                        <td><input type="number" step="0.01" name="pricing[${periodJsId}][${rowId}][price]" class="form-control periodsPriceUpdate" placeholder="Price" value="0" required></td>
                        <td><input type="number" step="0.01" name="pricing[${periodJsId}][${rowId}][extra]" class="form-control periodsPriceUpdate" placeholder="Extra" value=""></td>
                        <td><div style="background-color: #F2F2F2; width: 40px; height: 40px; display: flex; justify-content: center; align-items: center; border-radius: 8px;">%</div></td>
                    </tr>
                `;
            }

            function syncPricingTablesWithSelectedRooms() {
                console.log('=== DEBUG: syncPricingTablesWithSelectedRooms called ===');
                
                // Safety check for selectedRoomCombos
                if (typeof selectedRoomCombos === 'undefined' || !Array.isArray(selectedRoomCombos)) {
                    console.log('selectedRoomCombos not initialized, skipping sync');
                    return;
                }
                
                console.log('Current selectedRoomCombos:', selectedRoomCombos);
                
                const selectedCombosMap = new Map();
                selectedRoomCombos.forEach(combo => {
                    const key = `${combo.categoryName}_${combo.typeName}`;
                    if (!selectedCombosMap.has(key)) {
                        selectedCombosMap.set(key, combo);
                    } else {
                    }
                });

                console.log('Selected combos map:', selectedCombosMap);

                $('#periods-wrapper .period-section:visible').each(function () {
                    const $section = $(this);
                    const periodJsId = $section.data('period-id');
                    const $tbody = $section.find('tbody');
                    const handledComboKeys = new Set();

                    $tbody.find('tr').each(function () {
                        const $row = $(this);
                        const status = $row.data('status');
                        const categoryName = $row.data('category-name');
                        const typeName = $row.data('type-name');

                        if (categoryName && typeName) {
                            const comboKey = `${categoryName}_${typeName}`;

                            const priceValBefore = $row.find('input[name$="[price]"]').val();
                            const extraValBefore = $row.find('input[name$="[extra]"]').val();

                            if (selectedCombosMap.has(comboKey)) {
                                if (!$row.is(':visible')) {
                                    addValidationRulesToRow($row);
                                }
                                $row.show();
                                handledComboKeys.add(comboKey);
                            } else {
                                if (status === 'existing') {
                                    $row.find(':input').each(function () {
                                        $(this).rules('remove');
                                        $(this).removeClass('is-invalid').next('.invalid-feedback').remove();
                                    });
                                    $row.hide();
                                } else {
                                    $row.remove();
                                }
                            }

                            if ($row.closest('body').length) {
                                const priceValAfter = $row.find('input[name$="[price]"]').val();
                                const extraValAfter = $row.find('input[name$="[extra]"]').val();
                            }
                        }
                    });

                    selectedCombosMap.forEach((combo, comboKey) => {
                        if (!handledComboKeys.has(comboKey)) {

                            try {
                                const newRowHtml = generateSingleRoomRowHtml(periodJsId, combo, true);
                                const $newRow = $(newRowHtml).appendTo($tbody);

                                setTimeout(() => {
                                    addValidationRulesToRow($newRow);
                                }, 0);
                            } catch (error) {
                                $tbody.append(`<tr><td colspan="5" style="color:red;">ERROR adding row for ${comboKey}</td></tr>`);
                            }
                        }
                    });
                });
            }

            function goToStep1() {
                document.getElementById('hotel-step-2').classList.add('d-none');
                document.getElementById('hotel-step-1').classList.remove('d-none');
                
                // Restore room type selections from selectedRoomCombos
                restoreRoomTypeSelections();
                
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }

            function restoreRoomTypeSelections() {
                console.log('Restoring room type selections...');
                
                // Safety check for selectedRoomCombos
                if (typeof selectedRoomCombos === 'undefined' || !Array.isArray(selectedRoomCombos)) {
                    console.log('selectedRoomCombos not initialized, initializing as empty array');
                    selectedRoomCombos = [];
                }
                
                console.log('selectedRoomCombos:', selectedRoomCombos);
                
                // Check if categories are selected
                let totalCategories = $('.checkbox-category:checked').length;
                if (totalCategories > 0) {
                    console.log('Categories are selected, re-fetching room types to restore selections...');
                    // Re-fetch room types to get the dropdown options
                    fetchRoomTypes();
                    
                    // After fetching, restore the current selections from selectedRoomCombos
                    setTimeout(() => {
                        console.log('Restoring current selections from selectedRoomCombos:', selectedRoomCombos);
                        restoreCurrentSelections();
                    }, 500); // Small delay to ensure fetchRoomTypes completes
                } else {
                    console.log('No categories selected, clearing room types...');
                    // Clear room types if no categories selected
                    let ul = $('.room-type-options');
                    ul.find('li:gt(1)').remove();
                    $('#btn-room-types').prop('disabled', true);
                    updateTypeCount();
                }
                
                // Note: Pricing table updates will happen when user clicks Next button
            }

            function restoreCurrentSelections() {
                console.log('=== DEBUG: restoreCurrentSelections called ===');
                console.log('Current selectedRoomCombos:', selectedRoomCombos);
                
                if (!selectedRoomCombos || selectedRoomCombos.length === 0) {
                    console.log('No current selections to restore');
                    return;
                }
                
                // Debug: Check what checkboxes are available
                console.log('Available checkboxes:');
                $('.checkbox-type').each(function() {
                    console.log(`Checkbox: ${$(this).attr('value')} - ${$(this).next('label').text().trim()}`);
                });
                
                // Restore room type checkboxes based on selectedRoomCombos
                selectedRoomCombos.forEach(combo => {
                    console.log(`Restoring selection: ${combo.categoryName} -> ${combo.typeName} (Category UID: ${combo.categoryUId}, Type UID: ${combo.typeUId})`);
                    
                    // Find the category header first
                    const $categoryHeader = $(`.dropdown-header[data-category-uid="${combo.categoryUId}"]`);
                    
                    if ($categoryHeader.length === 0) {
                        console.log(`Category header not found for ${combo.categoryName} (UID: ${combo.categoryUId})`);
                        return;
                    }
                    
                    // Find the checkbox within this category's section
                    let $checkbox = $categoryHeader.nextUntil('.dropdown-header').find(`.checkbox-type[data-type-uid="${combo.typeUId}"]`);
                    
                    if ($checkbox.length === 0) {
                        // If not found by UID, try to find by encrypted ID within the same category
                        console.log(`Not found by UID in category ${combo.categoryName}, trying encrypted ID: ${combo.typeId}`);
                        $checkbox = $categoryHeader.nextUntil('.dropdown-header').find(`.checkbox-type[value="${combo.typeId}"]`);
                    }
                    
                    if ($checkbox.length > 0) {
                        $checkbox.prop('checked', true);
                        console.log(`Checked ${combo.typeName} checkbox in category ${combo.categoryName} (UID: ${combo.typeUId})`);
                    } else {
                        console.log(`Could not find checkbox for ${combo.typeName} in category ${combo.categoryName} (UID: ${combo.typeUId}, Encrypted: ${combo.typeId})`);
                    }
                });
                
                // Update the type count display
                updateTypeCount();
                console.log('Restored current selections');
            }

            function checkForRemovedCategoriesWithPricing() {
                console.log('=== Checking for removed categories with pricing data ===');
                
                // Get all existing pricing rows from all periods (these are the saved pricing data)
                const existingPricingRows = [];
                $('.period-section').each(function() {
                    const $period = $(this);
                    const periodId = $period.data('period-id');
                    
                    // Find all pricing rows in this period
                    $period.find('tbody tr').each(function() {
                        const $row = $(this);
                        const categoryId = $row.data('category-id');
                        const typeId = $row.data('type-id');
                        const categoryName = $row.find('td:first').text().trim();
                        const typeName = $row.find('td:nth-child(2)').text().trim();
                        const price = $row.find('input[name$="[price]"]').val();
                        
                        // Only include rows that have actual pricing data (not empty/zero)
                        if (categoryId && typeId && price && parseFloat(price) > 0) {
                            existingPricingRows.push({
                                periodId: periodId,
                                categoryId: categoryId,
                                typeId: typeId,
                                categoryName: categoryName,
                                typeName: typeName,
                                price: price,
                                comboKey: categoryId + '_' + typeId
                            });
                        }
                    });
                });
                
                console.log('Existing pricing rows with actual prices:', existingPricingRows);
                
                // Get current selected combinations from Step 1 (using names instead of IDs)
                const currentCombos = selectedRoomCombos.map(combo => 
                    combo.categoryName + '_' + combo.typeName
                );
                
                console.log('Current selected combinations (by name):', currentCombos);
                console.log('Current selected combinations details:', selectedRoomCombos);
                
                // Debug: Show each pricing row and its comparison
                console.log('=== DETAILED COMPARISON ===');
                existingPricingRows.forEach((row, index) => {
                    const pricingComboKey = row.categoryName + '_' + row.typeName;
                    const isInCurrent = currentCombos.includes(pricingComboKey);
                    console.log(`Row ${index + 1}:`);
                    console.log(`  - Pricing: ${row.categoryName} + ${row.typeName}`);
                    console.log(`  - Pricing comboKey (by name): "${pricingComboKey}"`);
                    console.log(`  - Current combos: [${currentCombos.join(', ')}]`);
                    console.log(`  - Is in current: ${isInCurrent}`);
                    console.log(`  - Will be removed: ${!isInCurrent}`);
                    console.log('---');
                });
                
                // Find pricing rows that exist but are NOT in current selections
                const removedWithPricing = existingPricingRows.filter(row => {
                    const pricingComboKey = row.categoryName + '_' + row.typeName;
                    const isRemoved = !currentCombos.includes(pricingComboKey);
                    return isRemoved;
                });
                
                console.log('Combinations that will be removed and have pricing:', removedWithPricing);
                
                if (removedWithPricing.length > 0) {
                    console.log('Found removed combinations with pricing - showing warning');
                    showRemovedCategoriesWarning(removedWithPricing);
                } else {
                    console.log('No removed combinations with pricing - proceeding normally');
                    proceedToStep2();
                }
            }

            function showRemovedCategoriesWarning(removedCombos) {
                const uniqueCombos = [...new Set(removedCombos.map(combo => 
                    combo.categoryName + ' + ' + combo.typeName
                ))];
                
                const message = `The following room combinations have existing pricing data and will be removed:\n\n${uniqueCombos.join('\n')}\n\nDo you want to continue? This will delete all pricing data for these combinations.`;
                
                if (confirm(message)) {
                    console.log('User confirmed deletion of pricing data for removed combinations');
                    
                    // Remove the pricing rows from frontend immediately
                    removePricingRowsFromFrontend(removedCombos);
                    
                    // Mark these combinations for backend deletion
                    markCombinationsForDeletion(removedCombos);
                    
                    proceedToStep2();
                } else {
                    console.log('User cancelled - not proceeding to step 2');
                    return false;
                }
            }

            function removePricingRowsFromFrontend(removedCombos) {
                console.log('Removing pricing rows from frontend:', removedCombos);
                
                removedCombos.forEach(combo => {
                    // Find and remove pricing rows for this combination
                    $('.period-section').each(function() {
                        const $period = $(this);
                        $period.find(`tbody tr[data-category-id="${combo.categoryId}"][data-type-id="${combo.typeId}"]`).remove();
                    });
                });
            }

            function markCombinationsForDeletion(removedCombos) {
                // Store the combinations to be deleted in a global variable
                window.removedCombinations = removedCombos.map(combo => ({
                    categoryId: combo.categoryId,
                    typeId: combo.typeId,
                    categoryName: combo.categoryName,
                    typeName: combo.typeName
                }));
                
                console.log('Marked combinations for deletion:', window.removedCombinations);
            }

            function proceedToStep2() {
                console.log('Proceeding to step 2...');
                
                // Update pricing tables for new selections
                updatePricingTablesForNewSelections();
                
                // Proceed to step 2
                document.getElementById('hotel-step-1').classList.add('d-none');
                document.getElementById('hotel-step-2').classList.remove('d-none');
                
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }

            function handleGoToStep2(e) {
                e.preventDefault();
                $form.validate().settings.ignore = ":hidden";

                if (validateStep1()) {
                    collectSelectedRoomCombos();
                    
                    if (selectedRoomCombos.length === 0) {
                        $('#error-room-category').text('Selection required.');
                        $('#error-room-type').text('Selection required.');
                        return;
                    }
                    
                    // Check for removed categories/types with existing pricing data
                    checkForRemovedCategoriesWithPricing();
                }
            }

            function validateStep1() {
                // Validate multiple emails
                const emailInput = $('input[name="email"]');
                const emailValue = emailInput.val().trim();
                
                if (!emailValue) {
                    emailInput.addClass('is-invalid');
                    $('#email-error').text('Email addresses are required.');
                    $form.validate().settings.ignore = "#hotel-step-2 :input";
                    let isValid = $form.valid();
                    $form.validate().settings.ignore = ":hidden";
                    return false;
                }
                
                // Split emails and validate each
                const emails = emailValue.split(',').map(email => email.trim()).filter(email => email);
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                
                for (let email of emails) {
                    if (!emailRegex.test(email)) {
                        emailInput.addClass('is-invalid');
                        $('#email-error').text('Please enter valid email addresses separated by commas.');
                        $form.validate().settings.ignore = "#hotel-step-2 :input";
                        let isValid = $form.valid();
                        $form.validate().settings.ignore = ":hidden";
                        return false;
                    }
                }
                
                emailInput.removeClass('is-invalid');
                $('#email-error').text('');
                
                $form.validate().settings.ignore = "#hotel-step-2 :input";
                let isValid = $form.valid();
                $form.validate().settings.ignore = ":hidden";

                if (!isValid) {
                    $('html, body').animate({
                        scrollTop: $('.is-invalid').first().offset().top - 100
                    }, 500);
                }
                return isValid;
            }

            function collectSelectedRoomCombos() {
                selectedRoomCombos = [];
                console.log('Collecting selected room combos...');
                
                $('.room-type-options .checkbox-type:checked').each(function () {
                    const typeId = $(this).val();
                    const typeName = $(this).closest('label').text().trim();
                    const typeListItem = $(this).closest('li');
                    const categoryHeader = typeListItem.prevAll('.dropdown-header:first');

                    if (categoryHeader.length) {
                        const categoryId = categoryHeader.data('category-id');
                        const categoryUId = categoryHeader.data('category-uid');
                        // Get the unencrypted type UID from the checkbox data attribute
                        const typeUId = $(this).data('type-uid');
                        const categoryName = categoryHeader.data('category-name');
                        selectedRoomCombos.push({
                            categoryUId: categoryUId,
                            categoryId: categoryId,
                            categoryName: categoryName,
                            typeId: typeId,
                            typeUId: typeUId,
                            typeName: typeName
                        });
                        console.log(`Collected: ${categoryName} -> ${typeName}`);
                    } else {
                        console.log(`No category header found for type: ${typeName}`);
                    }
                });
                
                console.log(`Total selected room combos: ${selectedRoomCombos.length}`);
                
                // If no room combos found (e.g., rates-only mode), ensure we have the combinations for existing periods
                if (selectedRoomCombos.length === 0) {
                    console.log('No room combos found, collecting existing ones...');
                    collectExistingRoomCombos();
                }
            }

            function collectExistingRoomCombos() {
                // Collect room combinations from existing period pricing tables
                const existingCombos = new Set();
                $('.period-section tbody tr[data-status="existing"]').each(function() {
                    const categoryId = $(this).data('category-id');
                    const typeId = $(this).data('type-id');
                    const categoryName = $(this).find('td:first').text().trim();
                    const typeName = $(this).find('td:nth-child(2)').text().trim();
                    
                    const comboKey = `${categoryId}_${typeId}`;
                    if (!existingCombos.has(comboKey)) {
                        existingCombos.add(comboKey);
                        selectedRoomCombos.push({
                            categoryUId: categoryId,
                            categoryId: categoryId,
                            categoryName: categoryName,
                            typeId: typeId,
                            typeUId: typeId,
                            typeName: typeName
                        });
                    }
                });
            }

            function generateSinglePeriodTable(periodName, fromDate, toDate, uniquePeriodId, isNew = true) {
                const lastUpdatedText = isNew ? 'Newly Added' : `Last Updated: ${new Date().toLocaleDateString('en-GB')}`;
                const periodClass = isNew ? 'new-period' : 'existing-period';

                const $inputRow = $(`#existing-period-inputs .dynamic-row[data-period-id="${uniquePeriodId}"]`);
                const currentPeriodName = $inputRow.find('input[name$="[name]"]').val() || periodName;
                const currentFromDate = $inputRow.find('input[name$="[from_date]"]').val() || fromDate;
                const currentToDate = $inputRow.find('input[name$="[to_date]"]').val() || toDate;

                const dataPeriodNameClass = periodName.replace(/\s+/g, '');

                let periodSectionClassInfo = 0;
                $('.period-row-info').each(function () {
                    console.log($(this).val(), periodName);
                    if ($(this).val() === periodName) {
                        periodSectionClassInfo++;
                    }
                });
                //console.log(periodSectionClassInfo);
                let periodSectionClassHideShow = 'd-block';
                if (periodSectionClassInfo > 1) {
                    periodSectionClassHideShow = 'd-none';
                    $(`.${dataPeriodNameClass}PeriodClass`).append(`<div class="d-flex justify-content-between align-items-center gap-2 flex-wrap mb-1 ${uniquePeriodId}_periodSectionRemoved">
                            <h6 class="mb-0 period-title" data-period-id="${uniquePeriodId}">${periodName} (${currentFromDate ? formatDateToEuropean(currentFromDate) : 'N/A'} to ${currentToDate ? formatDateToEuropean(currentToDate) : 'N/A'})</h6>
                            <p class="mb-0">${lastUpdatedText}</p>
                        </div>`);
                }

                const newPeriodSection = `<div id="${uniquePeriodId}_section" class="period-section mb-4 ${periodClass} ${periodSectionClassHideShow}" data-period-id="${uniquePeriodId}" style="${isNew ? '' : 'display: block;'}">
                                        <div class="${dataPeriodNameClass}PeriodClass mb-3" data-period-name="${periodName}">
                                            <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap mb-3">
                                                <h6 class="mb-0 period-title">${periodName} (${currentFromDate ? formatDateToEuropean(currentFromDate) : 'N/A'} to ${currentToDate ? formatDateToEuropean(currentToDate) : 'N/A'})</h6>
                                                <p class="mb-0">${lastUpdatedText}</p>
                                            </div>
                                        </div>
                                        <div class="table-responsive custom-table-header">
                                            <table class="table table-flush">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th class="w-25">Room Category</th>
                                                        <th class="w-25">Room Type</th>
                                                        <th class="w-25">Set Price</th>
                                                        <th class="w-15"></th>
                                                        <th class="w-10">%</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    ${generateRoomRowsForPeriod(uniquePeriodId, selectedRoomCombos, {}, dataPeriodNameClass)}
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>`;

                $('#periods-wrapper').append(newPeriodSection);
            }

            /*function generateRoomRowsForPeriod(uniquePeriodId, roomCombos, existingData = {}, dataPeriodNameClass) {
                let roomRows = '';
                let rowsIndex = 0;
                roomCombos.forEach((combo, index) => {
                    rowsIndex = rowsIndex + 1;
                    const dataKey = `${combo.categoryId}_${combo.typeId}`;
                    const currentData = existingData[dataKey] || {};
                    const priceValue = currentData.price || '';
                    const extraValue = currentData.extra || '';
                    const roomId = currentData.roomId;
                    const isExisting = !!roomId || (existingData[dataKey] !== undefined);
                    const statusAttribute = isExisting ? 'data-status="existing"' : 'data-status="new"';
                    const roomIdAttribute = isExisting && roomId ? `data-room-id="${roomId}"` : '';
                    const rowIdentifier = roomId || `new_${combo.categoryId}_${combo.typeId}`;

                    let combo_categoryName = combo.categoryName;
                    let combo_typeName = combo.typeName;
                    let comboCategoryName = combo_categoryName.replace(/\s+/g, '');
                    let comboTypeName = combo_typeName.replace(/\s+/g, '');

                    roomRows += `<tr data-category-id="${combo.categoryId}" data-type-id="${combo.typeId}" ${roomIdAttribute} ${statusAttribute}>
                        <td>${combo.categoryName} <input type="hidden" name="pricing[${uniquePeriodId}][${rowIdentifier}][category_id]" value="${combo.categoryId}"></td>
                        <td>${combo.typeName} <input type="hidden" name="pricing[${uniquePeriodId}][${rowIdentifier}][type_id]" value="${combo.typeId}"></td>
                        <td><input type="number" step="0.01" name="pricing[${uniquePeriodId}][${rowIdentifier}][price]" class="form-control periodsPriceUpdate periods_update_${dataPeriodNameClass}_${rowsIndex}_${combo.categoryUId}_${comboCategoryName}_${comboTypeName}_price" data-periods-price-class="periods_update_${dataPeriodNameClass}_${rowsIndex}_${combo.categoryUId}_${comboCategoryName}_${comboTypeName}_price" placeholder="Price" value="${priceValue !== undefined && priceValue !== null ? priceValue : ''}" required></td>
                        <td><input type="number" step="0.01" name="pricing[${uniquePeriodId}][${rowIdentifier}][extra]" class="form-control periodsPriceUpdate periods_update_${dataPeriodNameClass}_${rowsIndex}_${combo.categoryUId}_${comboCategoryName}_${comboTypeName}_extra" data-periods-price-class="periods_update_${dataPeriodNameClass}_${rowsIndex}_${combo.categoryUId}_${comboCategoryName}_${comboTypeName}_extra" placeholder="Extra" value="${extraValue !== undefined && extraValue !== null ? extraValue : ''}"></td>
                        <td><div style="background-color: #F2F2F2; width: 40px; height: 40px; display: flex; justify-content: center; align-items: center; border-radius: 8px;">%</div></td>
                    </tr>
                `;
                });
                return roomRows;
            }*/
            function generateRoomRowsForPeriod(uniquePeriodId, roomCombos, existingData = {}, dataPeriodNameClass) {
                let roomRows = '';
                let rowsIndex = 0;
                roomCombos.forEach((combo, index) => {
                    rowsIndex = rowsIndex + 1;
                    const dataKey = `${combo.categoryId}_${combo.typeId}`;
                    const currentData = existingData[dataKey] || {};
                    const roomId = currentData.roomId;
                    const isExisting = !!roomId || (existingData[dataKey] !== undefined);
                    const statusAttribute = isExisting ? 'data-status="existing"' : 'data-status="new"';
                    const roomIdAttribute = isExisting && roomId ? `data-room-id="${roomId}"` : '';
                    const rowIdentifier = roomId || `new_${combo.categoryId}_${combo.typeId}`;

                    let combo_categoryName = combo.categoryName;
                    let combo_typeName = combo.typeName;
                    let comboCategoryName = combo_categoryName.replace(/[^a-zA-Z0-9]/g, '');
                    let comboTypeName = combo_typeName.replace(/[^a-zA-Z0-9]/g, '');

                    let priceValueSyncClass = $(`.periods_update_${dataPeriodNameClass}_${rowsIndex}_${combo.categoryUId}_${comboCategoryName}_${comboTypeName}_price`).val() ?? '';
                    let extraValueSyncClass = $(`.periods_update_${dataPeriodNameClass}_${rowsIndex}_${combo.categoryUId}_${comboCategoryName}_${comboTypeName}_extra`).val() ?? '';

                    const priceValue = currentData.price || priceValueSyncClass;
                    const extraValue = currentData.extra || extraValueSyncClass;

                    roomRows += `<tr data-category-id="${combo.categoryId}" data-type-id="${combo.typeId}" ${roomIdAttribute} ${statusAttribute}>
                        <td>${combo.categoryName} <input type="hidden" name="pricing[${uniquePeriodId}][${rowIdentifier}][category_id]" value="${combo.categoryId}"></td>
                        <td>${combo.typeName} <input type="hidden" name="pricing[${uniquePeriodId}][${rowIdentifier}][type_id]" value="${combo.typeId}"></td>
                        <td><input type="number" step="0.01" name="pricing[${uniquePeriodId}][${rowIdentifier}][price]" class="form-control periodsPriceUpdate periods_update_${dataPeriodNameClass}_${rowsIndex}_${combo.categoryUId}_${comboCategoryName}_${comboTypeName}_price" data-periods-price-class="periods_update_${dataPeriodNameClass}_${rowsIndex}_${combo.categoryUId}_${comboCategoryName}_${comboTypeName}_price" placeholder="Price" value="${priceValue !== undefined && priceValue !== null ? priceValue : ''}"></td>
                        <td><input type="number" step="0.01" name="pricing[${uniquePeriodId}][${rowIdentifier}][extra]" class="form-control periodsPriceUpdate periods_update_${dataPeriodNameClass}_${rowsIndex}_${combo.categoryUId}_${comboCategoryName}_${comboTypeName}_extra" data-periods-price-class="periods_update_${dataPeriodNameClass}_${rowsIndex}_${combo.categoryUId}_${comboCategoryName}_${comboTypeName}_extra" placeholder="Extra" value="${extraValue !== undefined && extraValue !== null ? extraValue : ''}"></td>
                        <td><div style="background-color: #F2F2F2; width: 40px; height: 40px; display: flex; justify-content: center; align-items: center; border-radius: 8px;">%</div></td>
                    </tr>
                `;
                });
                return roomRows;
            }

            function handleAddPeriodInputRow() {
                const $templateContainer = $('#new-period-input-template');
                const $templateRow = $templateContainer.find('.dynamic-row');
                const periodName = $templateRow.find('.period-name-input').val().trim();
                const fromDate = $templateRow.find('.period-from-input').val();
                const toDate = $templateRow.find('.period-to-input').val();

                if (!periodName) {
                    alert("Please enter Period Name before adding.");
                    return;
                }

                // Ensure we have room combinations before creating pricing table
                if (selectedRoomCombos.length === 0) {
                    collectSelectedRoomCombos();
                    if (selectedRoomCombos.length === 0) {
                        alert("No room types/categories available. Please select room types first or ensure hotel has existing periods with room configurations.");
                        return;
                    }
                }

                /*if (!fromDate) {
                    alert("Please enter From date before adding.");
                    return;
                }
                if (!toDate) {
                    alert("Please enter To date before adding.");
                    return;
                }*/

                if (fromDate && toDate && new Date(toDate) < new Date(fromDate)) {
                    alert("The 'To' date cannot be earlier than the 'From' date.");
                    $templateRow.find('.period-to-input').addClass('is-invalid');
                    return;
                }
                $templateRow.find('.is-invalid').removeClass('is-invalid');

                const newPeriodIndex = newPeriodInputCounter;
                const uniqueJsPeriodId = `period_new_${newPeriodJsCounter}`;

                const $newInputRow = $templateRow.clone();
                $newInputRow.removeClass('new-period-row').addClass('existing-period-row mb-2');
                $newInputRow.attr('data-period-id', uniqueJsPeriodId);
                $newInputRow.find('.period-add-icon').remove();
                $newInputRow.find('.period-clear-icon').replaceWith('<img src="{{ asset('portal/assets/images/subtract-circle-icon.png') }}" alt="Remove Period" class="cursor-pointer period-subtract-icon">');

                $newInputRow.find('.period-name-input').attr('name', `periods[${newPeriodIndex}][name]`);
                $newInputRow.find('.period-name-input').addClass('period-row-info');
                $newInputRow.find('.period-from-input').attr('name', `periods[${newPeriodIndex}][from_date]`);
                $newInputRow.find('.period-to-input').attr('name', `periods[${newPeriodIndex}][to_date]`);
                $newInputRow.prepend(`<input type="hidden" name="periods[${newPeriodIndex}][is_new]" value="1">`);

                $('#existing-period-inputs').append($newInputRow);
                addValidationRulesForPeriods();

                generateSinglePeriodTable(periodName, fromDate, toDate, uniqueJsPeriodId, true);
                addValidationRulesForPricingSection($(`#${uniqueJsPeriodId}_section`));

                $templateRow.find('input').val('');
                $templateRow.find('.is-invalid').removeClass('is-invalid');

                newPeriodJsCounter++;
                newPeriodInputCounter++;
            }

            function handleRemovePeriodInputRow() {
                const $rowToRemove = $(this).closest('.dynamic-row');
                const periodId = $rowToRemove.data('period-id');

                if (periodId) {
                    $(`#${periodId}_section`).remove();
                    $(`.${periodId}_periodSectionRemoved`).addClass('d-none');
                }

                $rowToRemove.find(':input').each(function () {
                    $(this).rules('remove');
                    $(this).removeClass('is-invalid').next('.invalid-feedback').remove();
                });

                const existingPeriodInput = $rowToRemove.find('input[name$="[period_id]"]');
                if (existingPeriodInput.length > 0) {
                    const nameAttr = $rowToRemove.find('[name^="periods["]').first().attr('name');
                    const match = nameAttr ? nameAttr.match(/\[(\d+)\]/) : null;
                    if (match) {
                        const periodIndex = match[1];
                        let deleteInput = $rowToRemove.find(`input[name="periods[${periodIndex}][delete]"]`);
                        if (deleteInput.length === 0) {
                            $rowToRemove.append(`<input type="hidden" name="periods[${periodIndex}][delete]" value="1">`);
                        } else {
                            deleteInput.val('1');
                        }
                        $rowToRemove.hide();
                    } else {
                        $rowToRemove.remove();
                    }
                } else {
                    $rowToRemove.remove();
                }
            }

            function handleClearPeriodInputRow() {
                $(this).closest('.dynamic-row.new-period-row').find('input').val('');
                $(this).closest('.dynamic-row.new-period-row').find('.is-invalid').removeClass('is-invalid');
            }

            function addValidationRulesForPeriods() {
                $('#existing-period-inputs .dynamic-row').each(function () {
                    const $row = $(this);
                    if ($row.is(':hidden') || $row.hasClass('new-period-row')) {
                        return;
                    }

                    const nameAttr = $row.find('[name^="periods["]').first().attr('name');
                    const match = nameAttr ? nameAttr.match(/\[(\d+)\]/) : null;
                    if (!match) return;
                    const index = match[1];
                    const baseName = `periods[${index}]`;

                    $row.find(`input[name="${baseName}[name]"]`).rules('add', {
                        required: true,
                        messages: {
                            required: "Period name is required."
                        }
                    });
                    $row.find(`input[name="${baseName}[from_date]"]`).rules('add', {
                        required: true,
                        dateISO: true,
                        messages: {
                            required: "From date is required.",
                            dateISO: "Invalid date."
                        }
                    });
                    $row.find(`input[name="${baseName}[to_date]"]`).rules('add', {
                        required: true,
                        dateISO: true,
                        messages: {
                            required: "To date is required.",
                            dateISO: "Invalid date."
                        }
                    });
                });
            }

            function addValidationRulesForPricing() {
                $('#periods-wrapper .period-section').each(function () {
                    const $section = $(this);
                    const periodId = $section.data('period-id');
                    if ($(`#existing-period-inputs .dynamic-row[data-period-id="${periodId}"]`).is(':hidden')) {
                        return;
                    }

                    $section.find('tbody tr').each(function () {
                        addValidationRulesForPricingSection($section);
                    });
                });
            }

            function addValidationRulesForPricingSection($section) {
                $section.find('tbody tr').each(function () {
                    const $row = $(this);
                    const $priceInput = $row.find('input[name$="[price]"]');
                    $priceInput.rules('add', {
                        required: true,
                        number: true,
                        messages: {
                            required: "Price required.",
                            number: "Invalid number."
                        }
                    });
                    const $extraInput = $row.find('input[name$="[extra]"]');
                    $extraInput.rules('add', {
                        required: false,
                        number: true,
                        messages: {
                            number: "Invalid number."
                        }
                    });
                });
            }

            function addValidationRulesForPricingRow($row) {
                try {
                    const $priceInput = $row.find('input[name$="[price]"]');
                    $priceInput.rules('remove');
                    if ($priceInput.length) {
                        $priceInput.rules('add', {
                            required: true,
                            number: true,
                            messages: {
                                required: "Price required.",
                                number: "Invalid number."
                            }
                        });
                    }

                    const $extraInput = $row.find('input[name$="[extra]"]');
                    $extraInput.rules('remove');
                    if ($extraInput.length) {
                        $extraInput.rules('add', {
                            required: false,
                            number: true,
                            messages: {
                                number: "Invalid number."
                            }
                        });
                    }
                } catch (error) {
                    console.error("  ERROR adding validation rules to row:", $row[0], error);
                }
            }

            function setupEventHandlers() {
                $('.update-hotel-info').on('click', handleSaveHotelInfo);
                $('.step-2').on('click', handleGoToStep2);
                $('.step-1').on('click', goToStep1);

                // Auto-advance to Step 2 if in rates-only mode
                @if(isset($rates_only) && $rates_only)
                    // Skip validation and go directly to Step 2
                    document.getElementById('hotel-step-1').classList.add('d-none');
                    document.getElementById('hotel-step-2').classList.remove('d-none');
                    // Ensure room combinations are collected for rates-only mode
                    collectSelectedRoomCombos();
                @endif

                $('#existing-period-inputs').on('click', '.period-subtract-icon', handleRemovePeriodInputRow);
                $('#new-period-input-template').on('click', '.period-add-icon', handleAddPeriodInputRow);
                $('#new-period-input-template').on('click', '.period-clear-icon', handleClearPeriodInputRow);

                $('#existing-period-inputs').on('input', '.existing-period-row input[name$="[name]"]', function () {
                    const $inputRow = $(this).closest('.dynamic-row');
                    const periodId = $inputRow.data('period-id');
                    const newName = $(this).val();
                    const fromDate = $inputRow.find('input[name$="[from_date]"]').val();
                    const toDate = $inputRow.find('input[name$="[to_date]"]').val();
                    
                    // Update the main period title
                    $(`#${periodId}_section .period-title`).text(`${newName} (${fromDate ? formatDateToEuropean(fromDate) : 'N/A'} to ${toDate ? formatDateToEuropean(toDate) : 'N/A'})`);
                    
                    // Update same-name period titles in grouped headers
                    $(`.period-title[data-period-id="${periodId}"]`).text(`${newName} (${fromDate ? formatDateToEuropean(fromDate) : 'N/A'} to ${toDate ? formatDateToEuropean(toDate) : 'N/A'})`);
                });

                $('#existing-period-inputs').on('change', '.existing-period-row input[type="date"]', function () {
                    const $inputRow = $(this).closest('.dynamic-row');
                    const periodId = $inputRow.data('period-id');
                    const name = $inputRow.find('input[name$="[name]"]').val();
                    const fromDate = $inputRow.find('input[name$="[from_date]"]').val();
                    const toDate = $inputRow.find('input[name$="[to_date]"]').val();
                    
                    // Update the main period title
                    $(`#${periodId}_section .period-title`).text(`${name} (${fromDate ? formatDateToEuropean(fromDate) : 'N/A'} to ${toDate ? formatDateToEuropean(toDate) : 'N/A'})`);
                    
                    // Update same-name period titles in grouped headers
                    $(`.period-title[data-period-id="${periodId}"]`).text(`${name} (${fromDate ? formatDateToEuropean(fromDate) : 'N/A'} to ${toDate ? formatDateToEuropean(toDate) : 'N/A'})`);
                });

                $('body').on('change', '.checkbox-type', function () {
                    const $checkbox = $(this);
                    const isChecked = $checkbox.is(':checked');
                    const typeId = $checkbox.val();
                    const typeName = $checkbox.closest('label').text().trim();
                    const typeListItem = $checkbox.closest('li');
                    const categoryHeader = typeListItem.prevAll('.dropdown-header:first');
                    const categoryId = categoryHeader.data('category-id');
                    const categoryName = categoryHeader.data('category-name');

                    // Check if we're in search mode (search field has value)
                    let searchTerm = $('#roomTypeSearch').val().trim();
                    
                    if (searchTerm) {
                        // In search mode: only consider visible items for select all state
                        let visibleTotal = $('.room-type-item:visible .checkbox-type').length;
                        let visibleChecked = $('.room-type-item:visible .checkbox-type:checked').length;
                        
                        if (visibleTotal > 0) {
                            $('.select-all-type').prop('checked', visibleChecked === visibleTotal);
                            $('.select-label-type').text(visibleChecked === visibleTotal ? ' Deselect' : ' Select');
                        }
                    } else {
                        // Normal mode: consider all items
                    let total = $('.checkbox-type:checked').length;
                    let all = $('.checkbox-type').length;
                    $('.select-all-type').prop('checked', total === all);
                    $('.select-label-type').text(total === all ? ' Deselect' : ' Select');
                    }
                    
                    updateTypeCount();

                    collectSelectedRoomCombos();
                });
            }
        });

        $(document).on('keyup', '.periodsPriceUpdate', function (e) {
            let periods_price_class = $(this).attr('data-periods-price-class');
            let price = $(this).val();

            $(`.${periods_price_class}`).val(price);
        });

        // Disable mouse wheel scroll on number inputs
        $(document).on('wheel', 'input[type="number"]', function (e) {
            e.preventDefault();
        });

        // Also disable on focus to prevent any wheel events
        $(document).on('focus', 'input[type="number"]', function (e) {
            $(this).on('wheel', function (e) {
                e.preventDefault();
            });
        });

        // Remove wheel event listener when input loses focus
        $(document).on('blur', 'input[type="number"]', function (e) {
            $(this).off('wheel');
        });
    </script>
@endsection