@extends('layout.portal.master')
@section('title')
    Add New
@endsection
@section('type')
    Admin
@endsection
@section('page')
    Add New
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
                <a class="opacity-5 text-dark" href="javascript:void(0)">Add New</a>
            </li>
        </ol>
        <h6 class="mt-0">Add Hotel</h6>
    </nav>
@endsection
@section('style')
    <style>
        .save-hotel-info:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            pointer-events: none;
        }
        .save-hotel-info:disabled .spinner-border {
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
    <form id="addHotel-form" enctype="multipart/form-data">
        @csrf
        <div id="hotel-step-1">
            <div class="container-fluid py-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0 text-center">Add New Hotel</h5>
                    </div>
                    <div class="card-body pt-0">
                        <div style="border: 1px solid #AFAFAF; border-radius: 16px; padding: 24px;">
                            <h6>Choose Payment Method</h6>
                            <div class="d-flex gap-5 align-items-center flex-wrap">
                                @foreach ($payment_methods as $payment)
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment_method_id" id="payment_method_{{ $payment->name }}" value="{{ Crypt::encrypt($payment->id) }}" {{ $loop->iteration == 1 ? 'checked' : '' }} />
                                        <label class="form-check-label" for="payment_method_{{ $payment->name }}"> Payment in {{ $payment->name }}</label>
                                    </div>
                                @endforeach
                            </div>
                            <div class="container-fluid p-0">
                                <div class="row">
                                    <div class="col-12 col-md-4">
                                        <label>Hotel Name</label>
                                        <input type="text" name="name" class="form-control" placeholder="Hotel Name">
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <label>Contact no</label>
                                        <input type="text" name="contact_no" class="form-control" placeholder="Contact no">
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-12 col-md-6">
                                        <label>Email Addresses</label>
                                        <input type="text" name="email" class="form-control" placeholder="email1@example.com, email2@example.com">
                                        <small class="text-muted">Separate multiple emails with commas</small>
                                        <div class="invalid-feedback" id="email-error"></div>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label>Hotel Website</label>
                                        <input type="text" name="hotel_website" class="form-control" placeholder="Hotel Website">
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-12 col-md-6">
                                        <label>Hotel Image</label>
                                        <input type="file" name="image" class="form-control" accept="image/*">
                                        <small class="text-muted">Upload hotel image (JPG, PNG, GIF)</small>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <label>Room Category</label>
                                        <div class="dropdown">
                                            <button class="btn btn-outline-secondary dropdown-toggle w-100 mb-0" style="height: 38px; border: 1px solid #d2d6da;" type="button" data-bs-toggle="dropdown" aria-expanded="false">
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
                                                        <input type="checkbox" class="select-all-category" />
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
                                                            <input name="room_category_id[]" type="checkbox" class="checkbox-category" value="{{ Crypt::encrypt($category->id) }}" /> {{ $category->name }}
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
                                            <button id="btn-room-types" class="btn btn-outline-secondary dropdown-toggle w-100" style="height: 38px; border: 1px solid #d2d6da;" type="button" data-bs-toggle="dropdown" aria-expanded="false" disabled>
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
                                                        <input type="checkbox" class="select-all-type" />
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
                                                <option value="{{ Crypt::encrypt($country->id) }}">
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
                                        <input type="text" name="address" class="form-control" placeholder="Address 1">
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-12 col-md-4">
                                        <label>Check In Time</label>
                                        <input type="time" name="check_in_time" class="form-control" placeholder="Check In Time">
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <label>Check Out Time</label>
                                        <input type="time" name="check_out_time" class="form-control" placeholder="Check Out Time">
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-12">
                                        <label>Notes</label>
                                        <input type="text" name="notes" class="form-control" placeholder="Notes">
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
                                                <input type="checkbox" name="add_ons[]" id="add_ons_breakfast" value="Breakfast">
                                                <label class="custom-control-label" for="add_ons_breakfast">Breakfast</label>
                                            </div>
                                            <div class="form-check ps-0">
                                                <input type="checkbox" name="add_ons[]" id="add_ons_excursion" value="Excursion">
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
                                                <input class="form-check-input" type="radio" name="payment[]" id="payment_invoice" value="Invoice" checked />
                                                <label class="form-check-label" for="payment_invoice"> Invoice </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="payment[]" id="payment_advance" value="Advance" />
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
                                                <input class="form-check-input" type="radio" name="allow_access" id="allow_access_yes" value="Yes" checked />
                                                <label class="form-check-label" for="allow_access_yes">
                                                    Yes
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="allow_access" id="allow_access_no" value="No" />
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
                                                <input class="form-check-input" type="radio" name="status" id="status_active" value="Active" checked />
                                                <label class="form-check-label" for="status_active">Active</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="status" id="status_in_active" value="In-active" />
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
                                        <input type="text" name="pix_code" class="form-control" placeholder="PIX code">
                                    </div>
                                    <div class="col-12 col-md-8">
                                        <label>Account Detail</label>
                                        <input type="text" name="account_detail" class="form-control" placeholder="Full account details, IBANs, routing numbers, etc...">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-3">
                            <button class="btn step-2" type="button" style="background-color: #004D73; color: white;">
                                <span>NEXT</span>
                                <div id="savehotel-loader" class="spinner-border text-green-700 d-none overflow-hidden" role="status"
                                    style="height: 17px !important;width: 17px !important;margin-left: 5px;font-size: 16px;margin-top: 0;color: #ffffff;">
                                    <span class="sr-only">Loading...</span>
                                </div>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="hotel-step-2" class="d-none">
            <div class="container-fluid py-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0 text-center">Add New Hotel</h5>
                    </div>
                    <div class="card-body pt-0">
                        <div style="border: 1px solid #AFAFAF; border-radius: 16px; padding: 24px;">
                            <h6>Creating Periods</h6>
                            <div class="container-fluid p-0">
                                <div id="dynamic-rows">
                                    <!-- Dynamic row for period creation -->
                                    <div class="row dynamic-row" data-period-id="">
                                        <div class="col-12 col-md-5">
                                            <label>Period Name</label>
                                            <input type="text" class="form-control period-row-info" name="periods[0][name]" placeholder="Period Name">
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <label>From</label>
                                            <input type="date" class="form-control" name="periods[0][from_date]" placeholder="From">
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <label>To</label>
                                            <input type="date" class="form-control" name="periods[0][to_date]" placeholder="To">
                                        </div>
                                        <div class="col-12 col-md-1 d-flex align-items-center" style="margin-top: 24px;">
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="{{ asset('portal/assets/images/add-circle-green-icon.png') }}" alt="" class="cursor-pointer add-icon">
                                                <img src="{{ asset('portal/assets/images/subtract-circle-icon.png') }}" alt="" class="cursor-pointer subtract-icon">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="periods-wrapper" style="border: 1px solid #AFAFAF; border-radius: 16px; padding: 24px;" class="mt-3">
                            <!-- Period tables will be appended here -->
                        </div>

                        <div class="d-flex justify-content-between mt-3">
                            <button class="btn btn-secondary step-1" type="button">BACK</button>
                            <button class="btn save-hotel-info" type="button" style="background-color: #004D73; color: white;" data-action-url="{{ route('admin.hotels.store') }}">
                                ADD
                                <div id="savehotel-loader" class="spinner-border text-green-700 d-none overflow-hidden" role="status"
                                    style="height: 17px !important;width: 17px !important;margin-left: 5px;font-size: 16px;margin-top: 0;color: #ffffff;">
                                    <span class="sr-only">Loading...</span>
                                </div>
                            </button>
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
        // Function to format date from YYYY-MM-DD to DD/MM/YYYY
        function formatDateToEuropean(dateString) {
            if (!dateString) return 'N/A';
            const date = new Date(dateString);
            const day = String(date.getDate()).padStart(2, '0');
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const year = date.getFullYear();
            return `${day}/${month}/${year}`;
        }

        $(document).ready(function() {
            const getRoomsUrl = "{{ route('get.data') }}";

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

            // Load all room types initially so they're available independent of categories
            loadAllRoomTypes();

            $('body').on("click", ".dropdown-menu", function(e) {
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

            $('.select-all-category').click(function() {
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

            $('.checkbox-category').on('change', function() {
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
                $('.dropdown-text-category').text(`${total} Room Categor${total !== 1 ? 'ies' : 'y'} Selected`);
            }

            function fetchRoomTypes() {
                let selected = [];
                $('.checkbox-category:checked').each(function() {
                    selected.push($(this).val());
                });

                let ul = $('.room-type-options');
                ul.find('li:gt(1)').remove();

                // If no categories selected, show all room types in a general group
                if (selected.length === 0) {
                    // Load all room types without category dependency
                    loadAllRoomTypes();
                    return;
                }

                $.ajax({
                    url: getRoomsUrl,
                    method: 'GET',
                    data: {
                        _token: '{{ csrf_token() }}',
                        type: 'getRoomTypes',
                        category_ids: selected,
                    },
                    success: function(response) {
                        console.log('Room types response:', response);
                        let ul = $('.room-type-options');
                        ul.find('li:gt(1)').remove();

                        if (response.success && response.grouped_types && response.grouped_types.length > 0) {
                        response.grouped_types.forEach(group => {
                                ul.append(`<li class="dropdown-header fw-bold px-2 text-secondary" data-category-uid="${group.category_uid}" data-category-id="${group.category_id}" data-category-name="${group.category_name}">${group.category_name}</li>`);

                            group.types.forEach(type => {
                                ul.append(`
                                                <li class="room-type-item">
                                                <label class="form-check-label px-2">
                                                    <input name="room_type_id[]" type="checkbox" class="checkbox-type" value="${type.encrypted_id}" />
                                                    ${type.name}
                                                </label>
                                            </li>
                                        `);
                            });
                        });

                        $('#btn-room-types').prop('disabled', false);
                        } else {
                            console.warn('No room types found for selected categories');
                        }
                        
                        updateTypeCount();
                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching room types:', error);
                        console.error('Response:', xhr.responseText);
                    }

                });
            }

            function loadAllRoomTypes() {
                $.ajax({
                    url: getRoomsUrl,
                    method: 'GET',
                    data: {
                        _token: '{{ csrf_token() }}',
                        type: 'getAllRoomTypes', // New endpoint for getting all room types
                    },
                    success: function(response) {
                        let ul = $('.room-type-options');
                        ul.find('li:gt(1)').remove();

                        if (response.success && response.room_types && response.room_types.length > 0) {
                            // Add a general header for all room types
                            ul.append(`<li class="dropdown-header fw-bold px-2 text-secondary">All Room Types</li>`);

                            response.room_types.forEach(type => {
                                ul.append(`
                                    <li class="room-type-item">
                                        <label class="form-check-label px-2">
                                            <input name="room_type_id[]" type="checkbox" class="checkbox-type" value="${type.encrypted_id}" />
                                            ${type.name}
                                        </label>
                                    </li>
                                `);
                            });

                            $('#btn-room-types').prop('disabled', false);
                        }
                        
                        updateTypeCount();
                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching all room types:', error);
                    }
                });
            }

            $('body').on('click', '.select-all-type', function() {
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
            });

            $('body').on('change', '.checkbox-type', function() {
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
            });

            function updateTypeCount() {
                let total = $('.checkbox-type:checked').length;
                $('.dropdown-text-type').text(`${total} Room Type${total !== 1 ? 's' : ''} Selected`);

                if (total === 0) {
                    $('.select-all-type').prop('checked', false);
                    $('.select-label-type').text(' Select');
                }
            }

            // Make functions globally accessible
            window.updatePricingTablesForNewSelections = function() {
                console.log('=== DEBUG: updatePricingTablesForNewSelections called ===');
                console.log('Current selectedRoomCombos:', window.selectedRoomCombos);
                
                // Use global selectedRoomCombos or fallback to empty array
                const roomCombos = window.selectedRoomCombos || [];
                console.log('Using roomCombos:', roomCombos);
                
                // Find all existing period sections
                const $periodSections = $('#periods-wrapper .period-section');
                console.log('Found period sections:', $periodSections.length);
                
                if ($periodSections.length === 0) {
                    console.log('No period sections found');
                    return;
                }
                
                $periodSections.each(function(index) {
                    const $period = $(this);
                    const periodJsId = $period.attr('id');
                    console.log(`Processing period ${index + 1}: ${periodJsId}`);
                    
                    // Get existing combinations in this period
                    const existingCombos = [];
                    $period.find('tbody tr').each(function() {
                        const $row = $(this);
                        const categoryName = $row.find('td:first').text().trim();
                        const typeName = $row.find('td:nth-child(2)').text().trim();
                        if (categoryName && typeName) {
                            existingCombos.push(categoryName + '_' + typeName);
                        }
                    });
                    
                    console.log(`Period ${periodJsId} existing combos:`, existingCombos);
                    
                    // Check each selected combination
                    roomCombos.forEach(combo => {
                        const comboKey = combo.categoryName + '_' + combo.typeName;
                        if (!existingCombos.includes(comboKey)) {
                            console.log(`Adding new combo to period ${periodJsId}: ${comboKey}`);
                            window.generatePricingRowForCombo(combo, periodJsId);
                        }
                    });
                });
            };

            window.generatePricingRowForCombo = function(combo, periodJsId) {
                const $period = $(`#${periodJsId}`);
                const $tbody = $period.find('tbody');
                
                const rowHtml = `
                    <tr data-category-id="${combo.categoryId}" data-type-id="${combo.typeId}" data-status="new" data-room-id="">
                        <td>${combo.categoryName}</td>
                        <td>${combo.typeName}</td>
                        <td>
                            <input type="number" name="periods[${periodJsId}][rooms][][price]" class="form-control" value="0" min="0" step="0.01" required>
                            <input type="hidden" name="periods[${periodJsId}][rooms][][category_id]" value="${combo.categoryId}">
                            <input type="hidden" name="periods[${periodJsId}][rooms][][type_id]" value="${combo.typeId}">
                        </td>
                        <td>
                            <input type="number" name="periods[${periodJsId}][rooms][][extra]" class="form-control" value="" min="0" step="0.01">
                        </td>
                        <td>
                            <select name="periods[${periodJsId}][rooms][][discount_type]" class="form-select">
                                <option value="Percentage">Percentage</option>
                                <option value="Dollars">Dollars</option>
                            </select>
                        </td>
                    </tr>
                `;
                
                $tbody.append(rowHtml);
            };

        });
    </script>

    <script>
        $(document).ready(function() {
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
            function loadStatesByCountry(countryId) {
                $.ajax({
                    url: '{{ route('get.data') }}',
                    method: 'GET',
                    data: { country_id: countryId, get_states: true },
                    success: function(response) {
                        const stateSelect = $('#state');
                        stateSelect.empty().append('<option value="">Select State</option>');
                        
                        if (response.states && response.states.length > 0) {
                            response.states.forEach(function(state) {
                                stateSelect.append(`<option value="${state.id}">${state.name}</option>`);
                            });
                        }
                    },
                    error: function() {
                        console.error('Failed to load states');
                    }
                });
            }
            
            function loadCitiesByCountry(countryId) {
                $.ajax({
                    url: '{{ route('get.data') }}',
                    method: 'GET',
                    data: { country_id: countryId },
                    success: function(response) {
                        const citySelect = $('#city_id');
                        citySelect.empty().append('<option value="">Select a city</option>');
                        
                        if (response.cities && response.cities.length > 0) {
                            response.cities.forEach(function(city) {
                                citySelect.append(`<option value="${city.id}">${city.name}</option>`);
                            });
                            citySelect.prop('disabled', false);
                        }
                    },
                    error: function() {
                        console.error('Failed to load cities');
                    }
                });
            }
            
            function loadCitiesByState(stateId) {
                $.ajax({
                    url: '{{ route('get.data') }}',
                    method: 'GET',
                    data: { state_id: stateId },
                    success: function(response) {
                        const citySelect = $('#city_id');
                        citySelect.empty().append('<option value="">Select a city</option>');
                        
                        if (response.cities && response.cities.length > 0) {
                            response.cities.forEach(function(city) {
                                citySelect.append(`<option value="${city.id}">${city.name}</option>`);
                            });
                            citySelect.prop('disabled', false);
                        }
                    },
                    error: function() {
                        console.error('Failed to load cities');
                    }
                });
            }

            let selectedRoomCombos = [];
            let periodCounter = 0;

            function collectRoomData() {
                roomTypes = [];

                $('#room_type_id').each(function() {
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

            function initializeValidation() {
                const validator = $('#addHotel-form').validate({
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
                        },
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
                    errorPlacement: function(error, element) {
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
                    highlight: function(element) {
                        $(element).addClass('is-invalid');
                    },
                    unhighlight: function(element) {
                        $(element).removeClass('is-invalid');
                        $(element).next('.invalid-feedback').remove();
                    },
                    ignore: [],
                });
            }

            function setupEventHandlers() {
                $('.save-hotel-info').on('click', handleSaveHotelInfo);
                $(document).on('click', '.step-2', handleGoToStep2);
                $('.step-1').on('click', goToStep1);
                $('#dynamic-rows').on('click', '.add-icon', handleAddPeriod);
                $('#dynamic-rows').on('click', '.subtract-icon', handleRemovePeriod);
                
                // Handle period name changes
                $('#dynamic-rows').on('input', '.dynamic-row input[type="text"]', function () {
                    const $inputRow = $(this).closest('.dynamic-row');
                    const periodId = $inputRow.data('period-id');
                    if (periodId) {
                        const newName = $(this).val();
                        const fromDate = $inputRow.find('input[type="date"]').eq(0).val();
                        const toDate = $inputRow.find('input[type="date"]').eq(1).val();
                        
                        // Update the main period title
                        $(`#${periodId}_section .period-title`).text(`${newName} (${fromDate ? formatDateToEuropean(fromDate) : 'N/A'} to ${toDate ? formatDateToEuropean(toDate) : 'N/A'})`);
                        
                        // Update same-name period titles in grouped headers
                        $(`.period-title[data-period-id="${periodId}"]`).text(`${newName} (${fromDate ? formatDateToEuropean(fromDate) : 'N/A'} to ${toDate ? formatDateToEuropean(toDate) : 'N/A'})`);
                    }
                });
                
                // Handle period date changes
                $('#dynamic-rows').on('change', '.dynamic-row input[type="date"]', function () {
                    const $inputRow = $(this).closest('.dynamic-row');
                    const periodId = $inputRow.data('period-id');
                    if (periodId) {
                        const name = $inputRow.find('input[type="text"]').val();
                        const fromDate = $inputRow.find('input[type="date"]').eq(0).val();
                        const toDate = $inputRow.find('input[type="date"]').eq(1).val();
                        
                        // Update the main period title
                        $(`#${periodId}_section .period-title`).text(`${name} (${fromDate ? formatDateToEuropean(fromDate) : 'N/A'} to ${toDate ? formatDateToEuropean(toDate) : 'N/A'})`);
                        
                        // Update same-name period titles in grouped headers
                        $(`.period-title[data-period-id="${periodId}"]`).text(`${name} (${fromDate ? formatDateToEuropean(fromDate) : 'N/A'} to ${toDate ? formatDateToEuropean(toDate) : 'N/A'})`);
                        
                        // Update hidden inputs in pricing section
                        $(`#${periodId}_section input[name*="[name]"]`).val(name);
                        $(`#${periodId}_section input[name*="[from_date]"]`).val(fromDate);
                        $(`#${periodId}_section input[name*="[to_date]"]`).val(toDate);
                    }
                });
            }

            function handleSaveHotelInfo(e) {
                e.preventDefault();

                if (!validateAllForms()) {
                    return false;
                }

                const $button = $(this);
                const formData = prepareFormData();
                let actionType = 'post';
                let loaderId = 'saveHotel-loader';
                let actionURL = $button.attr('data-action-url');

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

                if (!$('#addHotel-form').valid()) {
                    isValid = false;
                }
                if ($('.period-section').length === 0) {
                    alert("Please add at least one period.");
                    isValid = false;
                } else {
                    $('.period-section').each(function() {
                        const $section = $(this);
                        $section.find('input[name$="[price]"]').each(function() {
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
                    const $firstInvalid = $('.is-invalid').first();
                    if ($firstInvalid.length > 0 && $firstInvalid.offset()) {
                    $('html, body').animate({
                            scrollTop: $firstInvalid.offset().top - 100
                    }, 500);
                    }
                }
                return isValid;
            }

            function collectRoomCategoryTypeRelationships() {
                const relationships = [];
                
                // Get all selected categories
                const selectedCategories = $('.checkbox-category:checked');
                
                selectedCategories.each(function() {
                    const categoryId = $(this).val();
                    const categoryName = $(this).closest('label').text().trim();
                    
                    // Find room types that are specifically associated with this category
                    const categoryTypes = [];
                    
                    // Look for room types under this category's header
                    // Since the checkbox values and header data-category-id don't match, 
                    // we need to find the header by matching the category name
                    let categoryHeader = $(`.dropdown-header`).filter(function() {
                        return $(this).text().trim() === categoryName;
                    });
                    if (categoryHeader.length > 0) {
                        // Find the next room type items until we hit another header or end
                        let nextElement = categoryHeader.next();
                        while (nextElement.length > 0 && !nextElement.hasClass('dropdown-header')) {
                            if (nextElement.hasClass('room-type-item')) {
                                const checkbox = nextElement.find('.checkbox-type');
                                if (checkbox.is(':checked')) {
                                    categoryTypes.push({
                                        id: checkbox.val(),
                                        name: checkbox.closest('label').text().trim()
                                    });
                                }
                            }
                            nextElement = nextElement.next();
                        }
                    }
                    
                    if (categoryTypes.length > 0) {
                        relationships.push({
                            category_id: categoryId,
                            category_name: categoryName,
                            types: categoryTypes
                        });
                    }
                });
                
                return relationships;
            }

            function prepareFormData() {
                const formElement = document.getElementById('addHotel-form');
                const formData = new FormData(formElement);

                // Add current step information to preserve state
                const currentStep = !document.getElementById('hotel-step-1').classList.contains('d-none') ? 'step-1' : 'step-2';
                formData.append('active_tab', currentStep);

                // Clean up any default period fields that shouldn't be submitted
                formData.delete('periods[0][name]');
                formData.delete('periods[0][from_date]');
                formData.delete('periods[0][to_date]');

                // Process hotel periods data
                const hotelPeriods = [];
                $('.period-section').each(function() {
                    const periodId = $(this).attr('id').replace('_section', '');
                    const periodRow = $(`#dynamic-rows .dynamic-row[data-period-id="${periodId}"]`);

                    if (periodRow.length > 0 && periodRow.data('period-id') === periodId) {
                        const periodName = periodRow.find('input[name$="[name]"]').val().trim();
                        const fromDate = periodRow.find('input[name$="[from_date]"]').val();
                        const toDate = periodRow.find('input[name$="[to_date]"]').val();

                        if (periodName && fromDate && toDate) {
                            const periodData = {
                                name: periodName,
                                from_date: fromDate,
                                to_date: toDate,
                                rooms: []
                            };
                            let hasValidRooms = false;

                            $(this).find('tbody tr').each(function() {
                                const roomRow = $(this);
                                const priceInput = roomRow.find('input[name$="[price]"]');
                                const price = priceInput.val().trim();

                                if (price !== '' && $.isNumeric(price)) {
                                    periodData.rooms.push({
                                        category_id: roomRow.find('input[name$="[category_id]"]').val(),
                                        type_id: roomRow.find('input[name$="[type_id]"]').val(),
                                        price: price
                                    });
                                    hasValidRooms = true;
                                }
                            });

                            if (hasValidRooms) {
                                hotelPeriods.push(periodData);
                            }
                        }
                    }
                });

                // Add processed periods data
                if (hotelPeriods.length > 0) {
                    formData.append('hotel_periods', JSON.stringify(hotelPeriods));
                } else {
                    formData.delete('hotel_periods');
                }

                // Collect specific category-type relationships
                const roomRelationships = collectRoomCategoryTypeRelationships();
                if (roomRelationships.length > 0) {
                    formData.append('room_relationships', JSON.stringify(roomRelationships));
                }

                // Add removed combinations for backend deletion
                if (window.removedCombinations && window.removedCombinations.length > 0) {
                    formData.append('removed_combinations', JSON.stringify(window.removedCombinations));
                    console.log('Added removed_combinations to form data:', window.removedCombinations);
                }

                return formData;
            }

            function goToStep1() {
                document.getElementById('hotel-step-2').classList.add('d-none');
                document.getElementById('hotel-step-1').classList.remove('d-none');
                
                // Clear any validation errors
                $('.is-invalid').removeClass('is-invalid');
                $('.invalid-feedback').remove();
                
                // Clear any error messages
                $('#error-room-category').text('');
                $('#error-room-type').text('');
                
                // Clear any pricing validation errors that might exist from previous step
                $('input[name*="[price]"]').removeClass('is-invalid');
                $('input[name*="[price]"]').next('.invalid-feedback').remove();
                
                // Restore room type selections from selectedRoomCombos
                restoreRoomTypeSelections();
                
                // RESET STEP 2 COMPLETELY - This is CREATE form, not EDIT
                // Clear all periods and start fresh
                $('#periods-wrapper').empty();
                $('#dynamic-rows .dynamic-row').remove();
                
                // Add back the initial period row
                const initialRow = `
                    <div class="dynamic-row">
                        <div class="row">
                            <div class="col-12 col-md-4">
                                <label class="form-label">Period Name <span style="color: #f94343">*</span></label>
                                <input type="text" name="periods[0][name]" class="form-control period-name" placeholder="e.g., Summer 2024" required>
                            </div>
                            <div class="col-12 col-md-3">
                                <label class="form-label">From Date <span style="color: #f94343">*</span></label>
                                <input type="date" name="periods[0][from_date]" class="form-control" required>
                            </div>
                            <div class="col-12 col-md-3">
                                <label class="form-label">To Date <span style="color: #f94343">*</span></label>
                                <input type="date" name="periods[0][to_date]" class="form-control" required>
                            </div>
                            <div class="col-12 col-md-2 d-flex align-items-end">
                                <button type="button" class="btn btn-primary add-icon" style="background-color: #004D73; border-color: #004D73;">
                                    <i class="fas fa-plus"></i> Add
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                $('#dynamic-rows').html(initialRow);
                
                // Ensure the Next button is enabled and re-attach event listeners
                $('.step-2').prop('disabled', false).removeClass('disabled');
                
                // Re-attach event listeners to prevent passive listener issues
                $('.step-2').off('click').on('click', function(e) {
                    console.log('=== Next button clicked ===');
                    console.log('Event:', e);
                    console.log('Button element:', this);
                    console.log('Button disabled:', $(this).prop('disabled'));
                    console.log('Button classes:', $(this).attr('class'));
                    
                    e.preventDefault();
                    e.stopPropagation();
                    
                    console.log('Calling handleGoToStep2...');
                    handleGoToStep2(e);
                });
                
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }

            function restoreRoomTypeSelections() {
                // First, uncheck all room types
                $('.room-type-options .checkbox-type').prop('checked', false);
                
                // Then check the ones that are in selectedRoomCombos
                selectedRoomCombos.forEach(function(combo) {
                    $(`.room-type-options .checkbox-type[value="${combo.typeId}"]`).prop('checked', true);
                });
                
                // Update the UI counts and select all state
                if (typeof updateTypeCount === 'function') {
                    updateTypeCount();
                } else {
                    // Fallback: manually update the count
                    let total = $('.checkbox-type:checked').length;
                    $('.dropdown-text-type').text(`${total} Room Type${total !== 1 ? 's' : ''} Selected`);
                }
                
                let totalTypes = $('.checkbox-type').length;
                let checkedTypes = $('.checkbox-type:checked').length;
                $('.select-all-type').prop('checked', totalTypes > 0 && checkedTypes === totalTypes);
                $('.select-label-type').text(checkedTypes === totalTypes ? ' Deselect' : ' Select');
            }

            function checkForRemovedCategoriesWithPricing() {
                console.log('=== Checking for removed categories with pricing data ===');
                
                // Get all existing pricing rows from all periods (these are the saved pricing data)
                const existingPricingRows = [];
                $('.period-section').each(function() {
                    const periodId = $(this).attr('id').replace('_section', '');
                    $(this).find('tbody tr').each(function() {
                        const row = $(this);
                        const categoryName = row.find('td:eq(0)').text().trim();
                        const typeName = row.find('td:eq(1)').text().trim();
                        const categoryId = row.find('input[name$="[category_id]"]').val();
                        const typeId = row.find('input[name$="[type_id]"]').val();
                        
                        if (categoryName && typeName && categoryId && typeId) {
                            existingPricingRows.push({
                                categoryName: categoryName,
                                typeName: typeName,
                                categoryId: categoryId,
                                typeId: typeId,
                                comboKey: categoryName + '_' + typeName
                            });
                        }
                    });
                });
                
                console.log('Existing pricing rows:', existingPricingRows);
                
                // Get currently selected combinations
                const currentCombos = window.selectedRoomCombos || [];
                const currentComboKeys = currentCombos.map(combo => combo.categoryName + '_' + combo.typeName);
                console.log('Current selected combos:', currentComboKeys);
                
                // Find combinations that exist in pricing but are no longer selected
                const removedWithPricing = existingPricingRows.filter(row => 
                    !currentComboKeys.includes(row.comboKey)
                );
                
                console.log('Removed combinations with pricing:', removedWithPricing);
                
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
                    console.log('User confirmed removal of pricing data');
                    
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
                        $(this).find('tbody tr').each(function() {
                            const row = $(this);
                            const categoryName = row.find('td:eq(0)').text().trim();
                            const typeName = row.find('td:eq(1)').text().trim();
                            
                            if (categoryName === combo.categoryName && typeName === combo.typeName) {
                                console.log('Removing pricing row:', categoryName, typeName);
                                row.remove();
                            }
                        });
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
                // This is CREATE form - always start fresh
                // Clear any existing periods and start from scratch
                $('#periods-wrapper').empty();
                
                // Clear dynamic rows and reset to initial state
                const firstPeriodRow = $('#dynamic-rows .dynamic-row').first();
                firstPeriodRow.find('input').val('');
                firstPeriodRow.removeAttr('data-period-id');
                $('#dynamic-rows .dynamic-row:not(:first)').remove();

                document.getElementById('hotel-step-1').classList.add('d-none');
                document.getElementById('hotel-step-2').classList.remove('d-none');
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }

            function handleGoToStep2(e) {
                console.log('=== handleGoToStep2 called ===');
                console.log('Event:', e);
                console.log('validateStep1 result:', validateStep1());
                
                e.preventDefault();

                if (validateStep1()) {
                    console.log('Step 1 validation passed, collecting room combos...');
                    collectSelectedRoomCombos();

                    if (selectedRoomCombos.length === 0) {
                        $('#error-room-category').text('Selection required.');
                        $('#error-room-type').text('Selection required.');
                        return;
                    }

                    $('#error-room-category').text('');
                    $('#error-room-type').text('');

                    // This is CREATE form - no need to check for removed categories
                    // Just proceed to Step 2
                    proceedToStep2();
                }
            }

            function isDuplicatePeriodName(periodRow) {
                const names = [];
                let isDuplicate = false;

                let periodName = periodRow.find('input[type="text"]').eq(0).val();

                $('.period-name').each(function() {
                    let name = $(this).val();
                    if (name) {
                        if (names.includes(name)) {
                            if (name === periodName) {
                                isDuplicate = true;
                                return false; // exit loop
                            }
                        }
                        names.push(name);
                    }
                });

                return isDuplicate;
            }

            function generateSinglePeriodTable(periodRow, uniqueTableId) {
                const periodName = periodRow.find('input[type="text"]').eq(0).val().trim();
                const fromDate = periodRow.find('input[type="date"]').eq(0).val();
                const toDate = periodRow.find('input[type="date"]').eq(1).val();
                const duplicate = isDuplicatePeriodName($(this).closest('.period-row'));

                let  dataPeriodNameClass = periodName.replace(/\s+/g, ''); // remove all spaces
                if (duplicate) {
                    dataPeriodNameClass = periodName.replace(/\s+/g, ''); // remove all spaces
                }

                let periodSectionClassInfo = 0;
                $('.period-row-info').each(function() {
                    console.log($(this).val(),periodName);
                    if ($(this).val() === periodName) {
                        periodSectionClassInfo++;
                    }
                });

                let periodSectionClassHideShow = 'd-block';
                if(periodSectionClassInfo > 1){
                    periodSectionClassHideShow = 'd-none';
                    $(`.${dataPeriodNameClass}PeriodClass`).append(`<div class="d-flex justify-content-between align-items-center gap-2 flex-wrap mb-1 ${uniqueTableId}_periodSectionRemoved">
                            <h6 class="mb-0 period-title" data-period-id="${uniqueTableId}">${periodName} (${fromDate ? formatDateToEuropean(fromDate) : 'N/A'} to ${toDate ? formatDateToEuropean(toDate) : 'N/A'})</h6>
                            <p class="mb-0">Last Updated: ${new Date().toLocaleDateString('en-GB')}</p>
                        </div>`);
                }

                const newPeriodSection = `
                <div id="${uniqueTableId}_section" class="period-section mb-4 ${periodSectionClassHideShow}">
                    <input type="hidden" name="periods[${uniqueTableId}][name]" value="${periodName}">
                    <input type="hidden" name="periods[${uniqueTableId}][from_date]" value="${fromDate}">
                    <input type="hidden" name="periods[${uniqueTableId}][to_date]" value="${toDate}">
                    <div class="${dataPeriodNameClass}PeriodClass mb-3" data-period-name="${periodName}">
                        <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap mb-1">
                            <h6 class="mb-0 period-title">${periodName} (${fromDate ? formatDateToEuropean(fromDate) : 'N/A'} to ${toDate ? formatDateToEuropean(toDate) : 'N/A'})</h6>
                            <p class="mb-0">Last Updated: ${new Date().toLocaleDateString('en-GB')}</p>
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
                                ${generateRoomRows(uniqueTableId, dataPeriodNameClass)}
                            </tbody>
                        </table>
                    </div>
                </div>`;

                $('#periods-wrapper').append(newPeriodSection);
            }

            function generateRoomRows(uniquePeriodId, dataPeriodNameClass) {
                let roomRows = '';

                selectedRoomCombos.forEach((combo, index) => {
                    let priceValueSyncClass = $(`.periods_rooms_${index}_${dataPeriodNameClass}_price`).val() ?? '';
                    let extraValueSyncClass = $(`.periods_rooms_${index}_${dataPeriodNameClass}_extra`).val() ?? '';
                    const priceValue = priceValueSyncClass;
                    const extraValue = extraValueSyncClass;
                    roomRows += `
                    <tr data-combo-index="${index}">
                        <td>${combo.categoryName} <input type="hidden" name="periods[${uniquePeriodId}][rooms][${index}][category_id]" value="${combo.categoryId}"></td>
                        <td>${combo.typeName} <input type="hidden" name="periods[${uniquePeriodId}][rooms][${index}][type_id]" value="${combo.typeId}"></td>
                        <td><input type="number" step="0.01" name="periods[${uniquePeriodId}][rooms][${index}][price]" class="form-control periodsPriceUpdate periods_rooms_${index}_${dataPeriodNameClass}_price" data-periods-price-class="periods_rooms_${index}_${dataPeriodNameClass}_price" value="${priceValue !== undefined && priceValue !== null ? priceValue : ''}" placeholder="Price" required></td>
                        <td><input type="number" step="0.01" name="periods[${uniquePeriodId}][rooms][${index}][extra]" class="form-control periodsPriceUpdate periods_rooms_${index}_${dataPeriodNameClass}_extra" data-periods-price-class="periods_rooms_${index}_${dataPeriodNameClass}_extra" value="${extraValue !== undefined && extraValue !== null ? extraValue : ''}" placeholder="Extra"></td>
                        <td><div style="background-color: #F2F2F2; width: 40px; height: 40px; display: flex; justify-content: center; align-items: center; border-radius: 8px;">%</div></td>
                    </tr>
                `;
                });

                return roomRows;
            }

            function collectSelectedRoomCombos() {
                selectedRoomCombos = [];
                window.selectedRoomCombos = []; // Also store globally
                $('.room-type-options .checkbox-type:checked').each(function() {
                    const typeId = $(this).val();
                    const typeName = $(this).closest('label').text().trim();
                    const typeListItem = $(this).closest('li');

                    const categoryHeader = typeListItem.prevAll('.dropdown-header:first');

                    if (categoryHeader.length) {
                        const categoryId = categoryHeader.data('category-id');
                        const categoryName = categoryHeader.data('category-name');
                        const combo = {
                            categoryId: categoryId,
                            categoryName: categoryName,
                            typeId: typeId,
                            typeName: typeName
                        };

                        selectedRoomCombos.push(combo);
                        window.selectedRoomCombos.push(combo); // Also store globally
                    }
                });
            }

            function generateUniqueId(prefix) {
                return `${prefix}_${periodCounter++}`;
            }

            function handleAddPeriod() {
                const periodRow = $(this).closest('.dynamic-row');
                const periodName = periodRow.find('input[type="text"]').eq(0).val().trim();
                const fromDate = periodRow.find('input[type="date"]').eq(0).val();
                const toDate = periodRow.find('input[type="date"]').eq(1).val();

                if (!periodName) {
                    alert("Please enter Period Name before adding.");
                    return;
                }

                // Ensure we have room combinations before creating pricing table
                if (selectedRoomCombos.length === 0) {
                    collectSelectedRoomCombos();
                    if (selectedRoomCombos.length === 0) {
                        alert("No room types/categories available. Please select room types first.");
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

                const uniqueTableId = generateUniqueId('period');
                periodRow.attr('data-period-id', uniqueTableId);

                generateSinglePeriodTable(periodRow, uniqueTableId);

                const newRow = periodRow.clone();
                newRow.find('input').val('');
                newRow.removeAttr('data-period-id');
                $('#dynamic-rows').append(newRow);

                periodRow.find('.add-icon').hide();
                periodRow.find('.subtract-icon').show();
                newRow.find('.add-icon').show();
                newRow.find('.subtract-icon').toggle($('#dynamic-rows .dynamic-row').length > 1);
            }

            function handleRemovePeriod() {
                const row = $(this).closest('.dynamic-row');
                const periodId = row.attr('data-period-id');

                if (periodId) {
                    $(`#${periodId}_section`).remove();
                    $(`.${periodId}_periodSectionRemoved`).addClass('d-none');
                }

                if ($('#dynamic-rows .dynamic-row').length > 1) {
                    row.remove(); // Remove the definition row
                } else {
                    row.find('input').val('');
                    row.removeAttr('data-period-id');
                    row.find('.subtract-icon').hide();
                }
                $('#dynamic-rows .dynamic-row').last().find('.add-icon').show();
            }

            function validateStep1() {
                console.log('=== validateStep1 called ===');
                
                // Validate multiple emails
                const emailInput = $('input[name="email"]');
                const emailValue = emailInput.val().trim();
                console.log('Email value:', emailValue);
                
                if (!emailValue) {
                    console.log('Email validation failed: No email value');
                    emailInput.addClass('is-invalid');
                    $('#email-error').text('Email addresses are required.');
                    return false;
                }
                
                // Split emails and validate each
                const emails = emailValue.split(',').map(email => email.trim()).filter(email => email);
                console.log('Split emails:', emails);
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                
                for (let email of emails) {
                    console.log('Validating email:', email);
                    if (!emailRegex.test(email)) {
                        console.log('Email validation failed for:', email);
                        emailInput.addClass('is-invalid');
                        $('#email-error').text('Please enter valid email addresses separated by commas.');
                        return false;
                    }
                }
                
                console.log('All emails valid, checking form validation...');
                emailInput.removeClass('is-invalid');
                $('#email-error').text('');
                
                // Only validate form fields that are relevant to Step 1
                // Skip pricing fields since they're only relevant in Step 2
                const formValid = $('#addHotel-form').valid();
                console.log('Form validation result:', formValid);
                
                // If form validation fails, check if it's due to pricing fields
                if (!formValid) {
                    const pricingErrors = [];
                    const otherErrors = [];
                    
                    $('#addHotel-form').find('.is-invalid').each(function() {
                        const fieldName = $(this).attr('name') || $(this).attr('id') || 'unknown';
                        const errorText = $(this).next('.invalid-feedback').text() || 'Invalid field';
                        
                        if (fieldName.includes('[price]') || fieldName.includes('periods[')) {
                            pricingErrors.push(`${fieldName}: ${errorText}`);
                        } else {
                            otherErrors.push(`${fieldName}: ${errorText}`);
                        }
                    });
                    
                    console.log('Pricing errors (should be ignored in Step 1):', pricingErrors);
                    console.log('Other validation errors:', otherErrors);
                    
                    // If only pricing errors exist, consider validation passed for Step 1
                    if (pricingErrors.length > 0 && otherErrors.length === 0) {
                        console.log('Only pricing errors found, allowing Step 1 to proceed');
                        return true;
                    }
                }
                
                if (!formValid) {
                    console.log('Form validation failed, checking for errors...');
                    const errors = [];
                    $('#addHotel-form').find('.is-invalid').each(function() {
                        const fieldName = $(this).attr('name') || $(this).attr('id') || 'unknown';
                        const errorText = $(this).next('.invalid-feedback').text() || 'Invalid field';
                        errors.push(`${fieldName}: ${errorText}`);
                    });
                    console.log('Form validation errors:', errors);
                }
                
                return formValid;
            }

        });

        function syncPeriodsPriceUpdate($input) {
            const price = $input.val();
            const targetClass = $input.data('periods-price-class');
            $(`.${targetClass}`).val(price);
        }

        $(document).on('keyup', '.periodsPriceUpdate', function (e){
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
