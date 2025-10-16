@extends('layout.portal.master')
@section('title')
Bookings
@endsection
@section('type')
Admin
@endsection
@section('page')
Bookings
@endsection
@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
        <li class="breadcrumb-item">
            <img src="{{ asset('portal/assets/images/booking-grey-icon.png') }}" alt="Bookings Icon" class="mx-1" />
        </li>
        <li class="breadcrumb-item text-dark mt-1"><a class="opacity-5 text-dark"
                href="{{ route('admin.bookings.index') }}">Bookings</a></li>
        <li class="breadcrumb-item text-dark mt-1"><a class="opacity-5 text-dark"
                href="{{ route('admin.bookings.create') }}">Add New</a></li>
    </ol>
    <h6 class="mt-0">Add New</h6>
</nav>
@endsection
@section('style')
@endsection

@section('content')
<div class="container-fluid py-4 bookingsCreate-info">
    <div
        style="background-image: url({{ asset('portal/assets/images/service-details.png') }}); background-size: cover; background-repeat: no-repeat; background-position: center; text-align: center; padding: 2rem; ">
        <h5 style="margin: 0; font-size: 1.5rem; color: white">
            Add Booking
        </h5>
    </div>

    <div class="row">
        <div class="col-12 text-center">
            <div class="multisteps-form mb-5">
                <!-- Progress Bar -->
                <div class="row">
                    <div class="col-12 col-lg-10 mx-auto my-5">
                        <div class="multisteps-form__progress">
                            <button class="multisteps-form__progress-btn text-sm js-active" type="button">
                                <span>BASIC INFO</span>
                            </button>
                            <button class="multisteps-form__progress-btn text-sm" type="button">
                                <span>USER INFO</span>
                            </button>
                            <button class="multisteps-form__progress-btn text-sm" type="button">
                                <span>BOOKING INFO</span>
                            </button>
                            <button class="multisteps-form__progress-btn text-sm" type="button">
                                <span>ROOMING LIST</span>
                            </button>
                            <button class="multisteps-form__progress-btn text-sm" type="button">
                                <span>INSERT HOTEL</span>
                            </button>
                            <button class="multisteps-form__progress-btn text-sm" type="button">
                                <span>INSERT SERVICE</span>
                            </button>
                            <button class="multisteps-form__progress-btn text-sm" type="button">
                                <span>PREVIEW</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Form -->
                <div class="row">
                    <div class="col-12 col-lg-10 m-auto">
                        <form class="multisteps-form__form" id="addBooking-form">
                            <input type="hidden" name="step" id="current_step_input" value="1">

                            <!-- STEP 1: Basic Info -->
                            @include('admin.bookings.form_steps.step-1')

                            <!-- STEP 2: User Info -->
                            @include('admin.bookings.form_steps.step-2')

                            <!-- STEP 3: Booking Info -->
                            @include('admin.bookings.form_steps.step-3')

                            <!-- STEP 4: Rooming List -->
                            @include('admin.bookings.form_steps.step-4')

                            <!-- STEP 5: Insert Hotel -->
                            @include('admin.bookings.form_steps.step-5')

                            <!-- STEP 6: Insert Service -->
                            @include('admin.bookings.form_steps.step-6')

                            <!-- STEP 7: Insert Service -->
                            @include('admin.bookings.form_steps.step-7')
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- COMMENTED OUT: Draft Delete Modal - Client requested removal as it's annoying
    @if (isset($trip) && request()->query('step') !== '7')
        <div class="modal fade" id="deleteInfoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="deleteInfoModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered " role="document" style="">
                <div class="modal-content">
                    <div class="modal-body p-5">
                        <div class="d-flex justify-content-center">
                            <img src="{{ asset('portal/assets/images/warning.png') }}" alt="icon" />
</div>
<div class="text-center">
    <h3>Are you sure?</h3>
    <p class="text-dark font-weight-bold">You have a Draft Booking. Do you want to continue or Delete that? <br>You won't be able to revert this!</p>
</div>
<div class="conformation">
    <div class="d-flex justify-content-center gap-2">
        <button type="button" class="btn btn-danger float-end btn-md mt-3 mb-0 text-white removed-data" data-delete-url="{{ route('admin.bookings.draft.delete', ['id' => Crypt::encrypt($trip->id)]) }}">
            <div id="removedData-loader" class="d-none">
                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
            </div>
            <span>YES DELETE IT</span>
        </button>
        <button type="button" class="btn btn-secondary float-end btn-md mt-3 mb-0 text-white" data-bs-dismiss="modal" aria-label="Close">
            <span>Continue Draft</span>
        </button>
    </div>
</div>
</div>
</div>
</div>
</div>
@endif
--}}
@php
$paymentCount = optional(optional(optional($trip)->booking)->payments)->count() ?: 1;
@endphp
@endsection

@section('script')
<script>
    $(document).on('change', '.bookingHotelAutoPopulate', function(e) {
        e.preventDefault();

        let $select = $(this);
        let $selectedOption = $select.find('option:selected');
        let optionValue = $selectedOption.val();
        let tripId = $('#trip_id').val();
        let displayClassInfo = $selectedOption.attr('data-display-class-info');
        let actionURL = "{{ route('admin.bookings.hotel.room.info') }}";

        $.ajax({
            url: actionURL,
            type: 'GET',
            dataType: 'json',
            cache: false,
            data: {
                "_token": "{{ csrf_token() }}",
                "option_value": optionValue,
                "trip_id": tripId,
            },
            success: function(response) {
                let responseRoomInfo = response.room_info;
                $(`.${displayClassInfo}`).html(responseRoomInfo);
            },
            error: function(xhr, status, error) {}
        });
    });


    /*----------- Removed Data End -----------*/
    const BookingFormManager = {
        config: {
            getDataUrl: '{{ route('get.data') }}',
            bookingFormStoreUrl: '{{ route('admin.bookings.store') }}',
            assetBaseUrl: '{{ asset('') }}',
            csrfToken: $('meta[name="csrf-token"]').attr('content'),
        },
        state: {
            paymentIndex: 1,
            personsDataFromServer: [],
            currentBookingPersons: [],
            roomAssignments: [],
            allRoomCategoriesForViewJS: @json($all_room_categories_for_view ?? []),
            allRoomTypesForViewJS: @json($all_room_types_for_view ?? []),
            allHotelAssignments: [],
            bookingNoteIndex: 1,
            lastKnownStep4Persons: null, // Track previous person state for Step 4
        },
        elements: {
            $form: null,
            $hotelBlocksContainer: null,
            $tourOperatorCheckbox: null,
            $tourOperatorField: null,
            $personsInTripContainer: null,
            $dropdownContainer: null,
            $roomingSummaryContainer: null,
            $bookingNotesContainer: null,
            $paymentContainer: null,
            $tripIdInput: null,
            $serviceBlocksContainer: null,
            $bookingIdInput: null,
            $nationalityDropdown: null,
            $stateDropdown: null,
            $cityDropdown: null,
            $locationContainer: null,
        },

        init: function() {
            this.elements.$form = $('#addBooking-form');
            this.elements.$hotelBlocksContainer = $('#hotel-blocks-container');
            this.elements.$tourOperatorCheckbox = $('#tour-operator');
            this.elements.$tourOperatorField = $('#tour-operator-field');
            this.elements.$personsInTripContainer = $('.persons-in-trip-container');
            this.elements.$dropdownContainer = $('#dropdown-container');
            this.elements.$roomingSummaryContainer = $('#rooming-summary-container');
            this.elements.$bookingNotesContainer = $('#booking-notes-container');
            this.elements.$paymentContainer = $('#payment-container');
            this.elements.$tripIdInput = $('#trip_id');
            this.elements.$serviceBlocksContainer = $('#service-trip-container');
            this.elements.$bookingIdInput = $('#booking_id');
            this.elements.$nationalityDropdown = $('#nationality_id');
            this.elements.$stateDropdown = $('#state');
            this.elements.$cityDropdown = $('#city_id');
            this.elements.$locationContainer = $('#location-container');

            this.state.currentBookingPersons = [];
            this.state.bookingNoteIndex = this.elements.$bookingNotesContainer.find('.booking-note-field')
                .length > 0 ? this.elements.$bookingNotesContainer.find('.booking-note-field').length : 1;

            this.bindEvents();

            const urlParams = new URLSearchParams(window.location.search);
            let stepParam = parseInt(urlParams.get('step')) || 1;

            // Validate step parameter from URL
            const maxSteps = $('.multisteps-form__panel').length;
            if (stepParam < 1 || stepParam > maxSteps) {
                console.warn(`Invalid step ${stepParam} in URL. Valid range is 1-${maxSteps}. Using step 7.`);
                stepParam = Math.min(maxSteps, 7);
            }

            this.steps.show(stepParam);


            /*-- COMMENTED OUT: Auto-initialization that might populate data
            this.hotelManagement.init();
            this.serviceManagement.init();
            --*/
            // Skip auto-initialization for clean form

            // Initialize location fields (empty for create form)
            this.initializeLocationFields();
        },

        showRedirectLoader: function() {
            // Create simple loading overlay
            const loaderHtml = `
                <div id="redirect-loader" style="
                    position: fixed;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    background: rgba(0, 0, 0, 0.5);
                    z-index: 9999;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                ">
                    <div style="
                        width: 50px;
                        height: 50px;
                        border: 4px solid #f3f3f3;
                        border-top: 4px solid #6bbf50;
                        border-radius: 50%;
                        animation: spin 1s linear infinite;
                    "></div>
                </div>
                <style>
                    @keyframes spin {
                        0% { transform: rotate(0deg); }
                        100% { transform: rotate(360deg); }
                    }
                </style>
            `;
            
            // Add loader to body
            $('body').append(loaderHtml);
            
            // Disable form interactions
            $('#addBooking-form').find('input, select, button, textarea').prop('disabled', true);
        },

        utils: {
            getRoomCategoriesForDropdown: function() {
                if (!BookingFormManager.state.allRoomCategoriesForViewJS || !Array.isArray(BookingFormManager
                        .state.allRoomCategoriesForViewJS)) {
                    return [];
                }
                return BookingFormManager.state.allRoomCategoriesForViewJS.map(rc => ({
                    id: rc.encrypted_id,
                    name: rc.name
                }));
            },

            getRoomTypesForDropdown: function() {
                if (!BookingFormManager.state.allRoomTypesForViewJS || !Array.isArray(BookingFormManager.state
                        .allRoomTypesForViewJS)) {
                    return [];
                }
                return BookingFormManager.state.allRoomTypesForViewJS.map(rt => ({
                    id: rt.encrypted_id,
                    name: rt.name
                }));
            },

            // Clean location handling functions
            loadStatesByCountry: function(countryId, stateToSelect = null, cityToSelect = null) {
                const self = BookingFormManager;
                if (!countryId) {
                    self.elements.$stateDropdown.html('<option value="">Select State</option>').prop('disabled',
                        true);
                    self.elements.$cityDropdown.html('<option value="">Select a city</option>').prop('disabled',
                        true);
                    return;
                }

                $.ajax({
                    url: self.config.getDataUrl,
                    method: 'GET',
                    data: {
                        country_id: countryId,
                        get_states: true
                    },
                    success: function(response) {
                        if (response.success && response.data && response.data.length > 0) {
                            let stateOptions = '<option value="">Select State</option>';
                            response.data.forEach(function(state) {
                                const isSelected = stateToSelect && state.id ===
                                    stateToSelect;
                                stateOptions +=
                                    `<option value="${state.id}" ${isSelected ? 'selected' : ''}>${state.name}</option>`;
                            });
                            self.elements.$stateDropdown.html(stateOptions).prop('disabled', false);

                            if (stateToSelect) {
                                self.utils.loadCitiesByState(stateToSelect, cityToSelect);
                            }
                        } else {
                            self.elements.$stateDropdown.html(
                                '<option value="">No states available</option>').prop(
                                'disabled', true);
                            self.elements.$cityDropdown.html(
                                '<option value="">Select a city</option>').prop('disabled',
                                true);
                        }
                    },
                    error: function() {
                        self.elements.$stateDropdown.html(
                            '<option value="">Error loading states</option>').prop('disabled',
                            true);
                        self.elements.$cityDropdown.html('<option value="">Select a city</option>')
                            .prop('disabled', true);
                    }
                });
            },

            loadCitiesByState: function(stateId, cityToSelect = null) {
                const self = BookingFormManager;
                if (!stateId) {
                    self.elements.$cityDropdown.html('<option value="">Select State First</option>').prop(
                        'disabled', true);
                    return;
                }

                $.ajax({
                    url: self.config.getDataUrl,
                    type: 'GET',
                    data: {
                        state_id: stateId
                    },
                    dataType: 'json',
                    success: function(response) {
                        let options = '<option value="">Select City</option>';
                        if (response.success && response.data && response.data.length > 0) {
                            response.data.forEach(function(city) {
                                const isSelected = cityToSelect && cityToSelect == city.id;
                                options +=
                                    `<option value="${city.id}" ${isSelected ? 'selected' : ''}>${city.name}</option>`;
                            });
                            self.elements.$cityDropdown.prop('disabled', false);
                        } else {
                            options += '<option value="">No cities found</option>';
                            self.elements.$cityDropdown.prop('disabled', true);
                        }
                        self.elements.$cityDropdown.html(options);
                    },
                    error: function() {
                        self.elements.$cityDropdown.html(
                            '<option value="">Error loading cities</option>').prop('disabled',
                            true);
                    }
                });
            },

            loadCitiesByCountry: function(countryId, cityToSelect = null) {
                const self = BookingFormManager;
                if (!countryId) {
                    self.elements.$cityDropdown.html('<option value="">Select Country First</option>').prop(
                        'disabled', true);
                    return;
                }

                $.ajax({
                    url: self.config.getDataUrl,
                    method: 'GET',
                    data: {
                        country_id: countryId
                    },
                    success: function(response) {
                        let options = '<option value="">Select City</option>';
                        if (response.success && response.data && response.data.length > 0) {
                            response.data.forEach(function(city) {
                                const isSelected = cityToSelect && city.id === cityToSelect;
                                options +=
                                    `<option value="${city.id}" ${isSelected ? 'selected' : ''}>${city.name}</option>`;
                            });
                            self.elements.$cityDropdown.prop('disabled', false);
                        } else {
                            options += '<option value="">No cities found</option>';
                            self.elements.$cityDropdown.prop('disabled', true);
                        }
                        self.elements.$cityDropdown.html(options);
                    },
                    error: function() {
                        self.elements.$cityDropdown.html(
                            '<option value="">Error loading cities</option>').prop('disabled',
                            true);
                    }
                });
            }


        },

        initializeLocationFields: function() {
            const self = BookingFormManager;

            // For create form, this is just a placeholder
            // No saved data to initialize
        },

        steps: {
            show: function(index) {
                const $steps = $('.multisteps-form__panel');
                const $progressBtns = $('.multisteps-form__progress-btn');
                const maxSteps = $steps.length;

                // Validate step number
                if (index < 1 || index > maxSteps) {
                    console.warn(`Invalid step ${index}. Valid range is 1-${maxSteps}. Redirecting to step 7.`);
                    index = Math.min(maxSteps, 7); // Default to step 7 if invalid
                }

                const arrayIndex = index - 1;

                $steps.removeClass('js-active');
                $progressBtns.removeClass('js-active');

                $steps.eq(arrayIndex).addClass('js-active');
                $progressBtns.eq(arrayIndex).addClass('js-active');

                $('#current_step_input').val(index);
                if (index === 2) {
                    $('input[name="contact_name"]').val($('input[name="trip_name"]').val());
                }
                if (index === 4) {
                    BookingFormManager.roomingList.onShow();
                    BookingFormManager.roomingList.updateNoteAddIconVisibility();

                    // Scroll to trip-container when moving to step 4 (with debounce)
                    if (window.step4ScrollTimeout) {
                        clearTimeout(window.step4ScrollTimeout);
                    }

                    window.step4ScrollTimeout = setTimeout(() => {
                        console.log('📜 Starting scroll process...');

                        const tripContainer = document.getElementById('trip-container');
                        if (tripContainer) {
                            console.log('📜 Found trip-container:', tripContainer);

                            // Simple and effective scroll method
                            try {
                                // Use scrollIntoView with proper options
                                tripContainer.scrollIntoView({
                                    behavior: 'smooth',
                                    block: 'start',
                                    inline: 'nearest'
                                });
                                console.log('📜 scrollIntoView executed successfully');

                                // Add a small offset after scroll
                                setTimeout(() => {
                                    const currentScroll = window.pageYOffset;
                                    const targetScroll = Math.max(0, currentScroll - 200);
                                    window.scrollTo({
                                        top: targetScroll,
                                        behavior: 'smooth'
                                    });
                                    console.log('📜 Applied 200px offset, final position:',
                                        targetScroll);
                                }, 300);

                            } catch (error) {
                                console.log('📜 Scroll error:', error);
                            }

                        } else {
                            console.log('📜 trip-container not found');
                        }
                    }, 800);
                }
                if (index === 5) {
                    // Initialize Step 5 hotel management
                    if (typeof window.hotelManagement !== 'undefined') {
                        window.hotelManagement.init();
                        // Update person fields for override mode
                        window.hotelManagement.updateOverridePersonFields();
                    }
                }
                if (index === 6) {
                    BookingFormManager.serviceManagement.init();
                }

                const newUrl = `${window.location.pathname}?step=${index}`;
                window.history.pushState({
                    step: index
                }, '', newUrl);
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            },

            handleResponse: function(response) {
                if (response.trip_id) {
                    BookingFormManager.elements.$tripIdInput.val(response.trip_id);
                }
                if (response.booking_id) {
                    BookingFormManager.elements.$bookingIdInput.val(response.booking_id);
                }

                // Handle booking persons data from step 4
                if (response.booking_persons && response.booking_persons.length > 0) {
                    window.savedPersons = response.booking_persons;
                    console.log('🏨 Updated savedPersons from step 4:', window.savedPersons);
                }

                if (response.step === 1 && response.no_of_persons && !isNaN(parseInt(response.no_of_persons))) {
                    const numberOfPersons = parseInt(response.no_of_persons);
                    const personsArray = response.persons || [];
                    BookingFormManager.basicInfo.updatePersonsList(numberOfPersons, personsArray);
                }

                if (response.step === 2 && response.persons) {
                    BookingFormManager.state.currentBookingPersons = response.persons.map(p => ({
                        id: p.id,
                        raw_id: p.raw_id,
                        person_name: p.person_name
                    }));
                    if ($('.step-4').hasClass('js-active')) {
                        BookingFormManager.roomingList.populateAllPersonDropdowns();
                        BookingFormManager.roomingList.updateSummary();
                    }
                    if ($('.step-5').hasClass('js-active')) {
                        // Step 5 hotel management will handle its own updates
                        if (typeof hotelManagement !== 'undefined') {
                            hotelManagement.updateHotelSummary();
                            // Update person fields in override mode
                            hotelManagement.updateOverridePersonFields();
                        }
                    }
                    if ($('.step-6').hasClass('js-active')) {
                        // Step 6 service management will handle its own updates
                    }
                }

                if (response.success) {
                    this.show(parseInt(response.step) + 1);
                }
            },

            saveData: function(stepToSave) {
                const self = BookingFormManager;
                const $currentStepPanel = $(`.step-${stepToSave}`);

                // Step 4 custom validation
                if (stepToSave === 4) {
                    const validation = self.roomingList.validateAllAssignments();
                    if (!validation.isValid) {
                        // Show validation errors
                        validation.errors.forEach(error => {
                            console.error('Step 4 Validation Error:', error);
                        });

                        // Show alert with errors
                        alert('Please fix the following issues:\n\n' + validation.errors.join('\n'));
                        return;
                    }
                }

                // Step 5 custom validation
                if (stepToSave === 5) {
                    if (typeof validateStep5 === 'function') {
                        const validation = validateStep5();
                        if (!validation.isValid) {
                            return;
                        }
                    }
                }

                $currentStepPanel.find('.is-invalid').removeClass('is-invalid');
                $currentStepPanel.find('.invalid-feedback').remove();

                let isValid = true;
                $currentStepPanel.find(':input[required]').each(function() {
                    const $input = $(this);
                    if (!$input.val()) {
                        isValid = false;
                        $input.addClass('is-invalid');
                        $input.after(`<div class="invalid-feedback">This field is required</div>`);
                    }
                    if ($input.attr('type') === 'email' && $input.val()) {
                        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                        if (!emailRegex.test($input.val())) {
                            isValid = false;
                            $input.addClass('is-invalid');
                            $input.next('.invalid-feedback').remove();
                            $input.after(
                                `<div class="invalid-feedback">Please enter a valid email address</div>`
                            );
                        }
                    }
                    if ($input.attr('type') === 'number' && $input.attr('min') && $input.val()) {
                        const minValue = parseFloat($input.attr('min'));
                        if (parseFloat($input.val()) < minValue) {
                            isValid = false;
                            $input.addClass('is-invalid');
                            $input.next('.invalid-feedback').remove();
                            $input.after(
                                `<div class="invalid-feedback">Value must be at least ${minValue}</div>`
                            );
                        }
                    }
                });

                if (!isValid) return;

                const formData = new FormData();

                // Step 5 custom data collection
                if (stepToSave === 5) {
                    if (typeof collectStep5Data === 'function') {
                        const step5Data = collectStep5Data();
                        formData.append('hotels', JSON.stringify(step5Data.hotels));
                    }
                }

                // Standard form data collection for other steps
                $currentStepPanel.find(':input').each(function() {
                    const $input = $(this);
                    if ($input.attr('name')) {
                        if ($input.is(':checkbox') || $input.is(':radio')) {
                            if ($input.is(':checked')) {
                                formData.append($input.attr('name'), $input.val());
                            }
                        } else if ($input.attr('type') !== 'file') {
                            formData.append($input.attr('name'), $input.val());
                        }
                    }
                });

                formData.append('step', stepToSave);
                if (self.elements.$tripIdInput.val()) formData.append('trip_id', self.elements.$tripIdInput
                    .val());
                if (self.elements.$bookingIdInput.val()) formData.append('booking_id', self.elements
                    .$bookingIdInput.val());

                // Use different URL for Step 5
                let ajaxUrl = self.config.bookingFormStoreUrl;
                if (stepToSave === 5) {
                    ajaxUrl = '{{ route('admin.bookings.save-step', 5) }}';
                }

                $.ajax({
                    url: ajaxUrl,
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': self.config.csrfToken
                    },
                    beforeSend: function() {
                        $('.save-booking-info').prop('disabled', true).html(
                            '<i class="fas fa-spinner fa-spin"></i> Processing...');
                    },
                    success: function(response) {
                        self.steps.handleResponse(response);
                        responseMessage = response.message;
                        $.notify({
                            title: '<strong>Success!</strong>',
                            message: responseMessage,
                            icon: 'fa fa-check',
                        }, {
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
                        if (response.redirect_url && response.redirect_url !== 'Yes') {
                            // Show loading indicator
                            self.showRedirectLoader();
                            // Redirect to next step
                            setTimeout(() => {
                                window.location.href = response.redirect_url;
                            }, 500);
                        } else {
                            // Stay on current step after successful submission
                        }
                    },
                    error: function(response) {
                        let responseMessage = "An error occurred. Please try again.";
                        if (response.status === 422 && response.responseJSON.errors) {
                            let errors = response.responseJSON.errors;
                            $currentStepPanel.find('.is-invalid').removeClass('is-invalid');
                            $currentStepPanel.find('.invalid-feedback').remove();
                            $.each(errors, function(fieldName, messages) {
                                const $input = $currentStepPanel.find(
                                    `[name="${fieldName}"]`);
                                if ($input.length) {
                                    $input.addClass('is-invalid');
                                    $input.after(
                                        `<div class="invalid-feedback">${messages.join('<br>')}</div>`
                                    );
                                }
                            });
                            $('html, body').animate({
                                scrollTop: $currentStepPanel.find('.is-invalid').first()
                                    .offset().top - 100
                            }, 500);
                            return;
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
                            template: `<div data-notify="container" class="col-xs-11 col-sm-4 alert alert-{0}" role="alert" style="color: white;">
                                            <span data-notify="icon"></span>
                                            <span data-notify="title" style="color: white;">{1}</span>
                                            <span data-notify="message" style="color: white;">{2}</span>
                                        </div>`
                        });
                    },
                    complete: function() {
                        $('.save-booking-info').prop('disabled', false).html('Next');
                    }
                });
            }
        },

        basicInfo: {
            updatePersonsList: function(count, personsData = []) {
                const self = BookingFormManager;
                self.elements.$personsInTripContainer.empty();
                for (let i = 0; i < count; i++) {
                    const person = personsData[i] || {};
                    const personIdValue = person.id || '';
                    const personNameValue = person.person_name || '';
                    const personDobValue = person.person_dob || '';
                    const personPassportNoValue = person.person_passport_no || '';
                    const personPhoneValue = person.person_phone || '';

                    const personHtml = `
                            <div class="person-details-block">
                                <h6 class="mt-4 person-title" style="text-align: left">Person ${i + 1}</h6>
                                <div class="row">
                                    <input type="hidden" name="person_id[${i}]" value="${personIdValue}">
                                    <div class="col-12 col-sm-4 mt-4 mt-sm-0 text-start">
                                        <label for="person_name_${i}">Name <span style="color: red">*</span></label>
                                        <input class="multisteps-form__input form-control mb-3" type="text" name="person_name[${i}]" id="person_name_${i}" placeholder="Name" value="${personNameValue}" required />
                                    </div>
                                    <div class="col-12 col-sm-4 mt-4 mt-sm-0 text-start">
                                        <label for="person_dob_${i}">DOB</label>
                                        <input class="multisteps-form__input form-control mb-3" type="date" name="person_dob[${i}]" id="person_dob_${i}" placeholder="DOB" value="${personDobValue}" />
                                    </div>
                                    <div class="col-12 col-sm-4 mt-4 mt-sm-0 text-start">
                                        <label for="person_passport_no_${i}">Passport no</label>
                                        <input class="multisteps-form__input form-control mb-3" type="text" name="person_passport_no[${i}]" id="person_passport_no_${i}" placeholder="Passport no" value="${personPassportNoValue}" />
                                    </div>
                                    <div class="col-12 col-sm-4 mt-4 mt-sm-0 text-start">
                                        <label for="person_phone_${i}">Phone Number</label>
                                        <input class="multisteps-form__input form-control mb-3" type="tel" name="person_phone[${i}]" id="person_phone_${i}" placeholder="Phone Number" value="${personPhoneValue}" />
                                    </div>
                                </div>
                            </div>`;
                    self.elements.$personsInTripContainer.append(personHtml);
                }
            },



        },

        roomingList: {
            onShow: function() {
                /*-- COMMENTED OUT: Auto-initialization from DOM - Client wants clean form
                if (BookingFormManager.state.roomAssignments.length === 0) {
                    this.initializeFromDOM();
                }
                --*/
                // Skip auto-initialization from DOM for clean form
                this.populateAllPersonDropdowns();
                this.updateSummary();
                this.updateAssignmentIcons();
                this.addValidationListeners();
            },

            initializeFromDOM: function() {
                /*-- COMMENTED OUT: DOM initialization that reads pre-filled values - Client wants clean form
                const self = BookingFormManager;
                self.state.roomAssignments = [];
                self.elements.$dropdownContainer.find('.dropdown-field').each(function(index) {
                    const $currentField = $(this);
                    const selectedPersons = [];
                    $currentField.find(`input[type="checkbox"][name^="room_persons[${index}][]"]:checked`).each(function() {
                        selectedPersons.push({
                            id: $(this).val(),
                            name: $(this).data('person-name') || $(this).closest('li').find('label').text().trim()
                        });
                    });
                    const $roomCategorySelect = $currentField.find(`select[name^="hotel_room_categories[${index}]"]`);
                    const roomCategoryId = $roomCategorySelect.val();
                    const roomCategoryName = roomCategoryId ? $roomCategorySelect.find('option:selected').text() : null;

                    self.state.roomAssignments.push({
                        persons: selectedPersons,
                        roomCategory: roomCategoryId ? {
                            id: roomCategoryId,
                            name: roomCategoryName
                        } : null,
                        roomElement: $currentField
                    });
                });
                --*/
                // Skip DOM initialization for clean form
                const self = BookingFormManager;
                self.state.roomAssignments = []; // Keep empty for clean form
            },

            updateSummary: function() {
                const self = BookingFormManager;
                self.elements.$roomingSummaryContainer.empty();

                if (self.state.roomAssignments.length === 0) {
                    self.elements.$roomingSummaryContainer.html(
                        '<p class="text-muted">No room assignments yet. Add persons and room types above.</p>'
                    );
                    return;
                }

                let summaryHtml = '<div class="row">';
                self.state.roomAssignments.forEach((assignment, index) => {
                    if (assignment.persons.length > 0 && assignment.roomType) {
                        let personsText = assignment.persons.map(p => p.name).join(', ');
                        const summaryItemHtml = `
                                <div class="col-md-6 mb-3">
                                    <div class="card">
                                        <div class="card-body">
                                            <h6 class="card-title">Room ${index + 1}</h6>
                                            <p class="card-text">
                                                <strong>Persons:</strong> ${personsText}<br>
                                                <strong>Room Type:</strong> ${assignment.roomType.name}
                                            </p>
                                        </div>
                                    </div>
                                </div>`;
                        summaryHtml += summaryItemHtml;
                    }
                    if (assignment.roomElement) {
                        const $personDropdownButtonSpan = assignment.roomElement.find(
                            '.custom-dropdown button span').first();
                        $personDropdownButtonSpan.text(assignment.persons.length > 0 ? assignment
                            .persons.map(p => p.name).join(', ') : 'Select');
                    }
                });
                summaryHtml += '</div>';
                self.elements.$roomingSummaryContainer.html(summaryHtml);
            },

            updateAssignmentIcons: function() {
                const $fields = BookingFormManager.elements.$dropdownContainer.find('.dropdown-field');
                const numFields = $fields.length;
                $fields.each(function(index) {
                    const $field = $(this);
                    const $addIconContainer = $field.find('.icon-container-add');
                    const $removeIconContainer = $field.find('.icon-container-remove');
                    $addIconContainer.find('.add-circle').toggle(index === 0 || numFields === 0);
                    $addIconContainer.find('.remove-dropdown-field').toggle(index === numFields - 1 &&
                        numFields > 1);
                });
            },

            // Max occupancy validation
            validateMaxOccupancy: function(roomIndex, selectedPersons, roomTypeId) {
                const self = BookingFormManager;

                // Get room type data from server data
                const roomType = self.state.allRoomTypesForViewJS.find(rt => rt.encrypted_id === roomTypeId);
                if (!roomType) {
                    console.warn('Room type not found for validation:', roomTypeId);
                    return {
                        isValid: true
                    };
                }

                const maxGuests = roomType.max_guests || 1;
                const selectedCount = selectedPersons.length;

                if (selectedCount > maxGuests) {
                    return {
                        isValid: false,
                        message: `Room type "${roomType.name}" allows maximum ${maxGuests} person(s), but ${selectedCount} person(s) selected.`
                    };
                }

                return {
                    isValid: true
                };
            },

            // Person count validation
            validatePersonCount: function() {
                const self = BookingFormManager;
                const totalPersons = self.state.currentBookingPersons.length;
                let assignedPersons = new Set();

                // Check all room assignments
                self.elements.$dropdownContainer.find('.dropdown-field').each(function(index) {
                    const $field = $(this);
                    const selectedPersons = $field.find('input[name*="room_persons"]:checked');
                    selectedPersons.each(function() {
                        const personId = $(this).val();
                        if (assignedPersons.has(personId)) {
                            return false; // Duplicate person found
                        }
                        assignedPersons.add(personId);
                    });
                });

                const assignedCount = assignedPersons.size;
                const unassignedCount = totalPersons - assignedCount;

                return {
                    totalPersons,
                    assignedCount,
                    unassignedCount,
                    hasDuplicates: assignedCount !== assignedPersons.size,
                    isValid: assignedCount === totalPersons && assignedCount === assignedPersons.size
                };
            },

            // Show validation errors
            showValidationError: function(message, element) {
                // Remove existing error
                element.siblings('.validation-error').remove();

                // Add new error
                const errorDiv = $(`<div class="validation-error text-danger small mt-1">${message}</div>`);
                element.after(errorDiv);

                // Add error styling
                element.addClass('is-invalid');
            },

            // Clear validation errors
            clearValidationError: function(element) {
                element.siblings('.validation-error').remove();
                element.removeClass('is-invalid');
            },

            // Validate all room assignments
            validateAllAssignments: function() {
                const self = BookingFormManager;
                let isValid = true;
                const errors = [];

                // Clear all existing errors
                self.elements.$dropdownContainer.find('.validation-error').remove();
                self.elements.$dropdownContainer.find('.is-invalid').removeClass('is-invalid');

                // Validate each room assignment
                self.elements.$dropdownContainer.find('.dropdown-field').each(function(index) {
                    const $field = $(this);
                    const $roomTypeSelect = $field.find('select[name*="room_types"]');
                    const $personCheckboxes = $field.find('input[name*="room_persons"]:checked');

                    const roomTypeId = $roomTypeSelect.val();
                    const selectedPersons = Array.from($personCheckboxes).map(cb => ({
                        id: cb.value,
                        name: cb.dataset.personName
                    }));

                    // Validate max occupancy
                    if (roomTypeId && selectedPersons.length > 0) {
                        const occupancyValidation = self.roomingList.validateMaxOccupancy(index,
                            selectedPersons, roomTypeId);
                        if (!occupancyValidation.isValid) {
                            self.roomingList.showValidationError(occupancyValidation.message,
                                $roomTypeSelect);
                            errors.push(occupancyValidation.message);
                            isValid = false;
                        }
                    }
                });

                // Validate person count
                const personValidation = self.roomingList.validatePersonCount();
                if (!personValidation.isValid) {
                    if (personValidation.hasDuplicates) {
                        errors.push('Some persons are assigned to multiple rooms.');
                    }
                    if (personValidation.unassignedCount > 0) {
                        errors.push(
                            `${personValidation.unassignedCount} person(s) are not assigned to any room.`);
                    }
                    isValid = false;
                }

                return {
                    isValid,
                    errors
                };
            },

            // Add validation event listeners
            addValidationListeners: function() {
                const self = BookingFormManager;

                // Room type change validation
                self.elements.$dropdownContainer.on('change', 'select[name*="room_types"]', function() {
                    const $field = $(this).closest('.dropdown-field');
                    const $personCheckboxes = $field.find('input[name*="room_persons"]:checked');
                    const selectedPersons = Array.from($personCheckboxes).map(cb => ({
                        id: cb.value,
                        name: cb.dataset.personName
                    }));

                    if (selectedPersons.length > 0) {
                        const roomTypeId = $(this).val();
                        const occupancyValidation = self.roomingList.validateMaxOccupancy(0,
                            selectedPersons, roomTypeId);

                        if (!occupancyValidation.isValid) {
                            self.roomingList.showValidationError(occupancyValidation.message, $(this));
                        } else {
                            self.roomingList.clearValidationError($(this));
                        }
                    }
                });

                // Person selection change validation
                self.elements.$dropdownContainer.on('change', 'input[name*="room_persons"]', function() {
                    const $field = $(this).closest('.dropdown-field');
                    const $roomTypeSelect = $field.find('select[name*="room_types"]');
                    const $personCheckboxes = $field.find('input[name*="room_persons"]:checked');
                    const selectedPersons = Array.from($personCheckboxes).map(cb => ({
                        id: cb.value,
                        name: cb.dataset.personName
                    }));

                    const roomTypeId = $roomTypeSelect.val();
                    if (roomTypeId && selectedPersons.length > 0) {
                        const occupancyValidation = self.roomingList.validateMaxOccupancy(0,
                            selectedPersons, roomTypeId);

                        if (!occupancyValidation.isValid) {
                            self.roomingList.showValidationError(occupancyValidation.message,
                                $roomTypeSelect);
                        } else {
                            self.roomingList.clearValidationError($roomTypeSelect);
                        }
                    }

                    // Update cross person functionality when selections change
                    self.roomingList.updateCrossPersonFunctionality();
                });
            },

            // Update cross person functionality when selections change
            updateCrossPersonFunctionality: function() {
                const self = BookingFormManager;

                // Update all room dropdowns to reflect current assignments
                self.elements.$dropdownContainer.find('.dropdown-field').each(function(index) {
                    const $roomField = $(this);
                    const $userListContainer = $roomField.find('.userListContainer');
                    const currentRoomAssignment = self.state.roomAssignments[index] || {
                        persons: []
                    };
                    const personIdsSelectedInThisRoom = currentRoomAssignment.persons.map(p => p.id);

                    // Get persons assigned to OTHER rooms (not current room)
                    const personsAssignedToOtherRooms = [];
                    self.state.roomAssignments.forEach((assignment, roomIndex) => {
                        if (roomIndex !== index && assignment.persons) {
                            assignment.persons.forEach(person => {
                                if (!personsAssignedToOtherRooms.includes(person.id)) {
                                    personsAssignedToOtherRooms.push(person.id);
                                }
                            });
                        }
                    });

                    // Update each person option in this room
                    $userListContainer.find('li').each(function() {
                        const $li = $(this);
                        const $checkbox = $li.find('input[type="checkbox"]');
                        const $label = $li.find('label');
                        const personId = $checkbox.val();

                        if (personId) {
                            const isChecked = personIdsSelectedInThisRoom.includes(personId);
                            const isDisabled = personsAssignedToOtherRooms.includes(personId);

                            // Update checkbox state
                            $checkbox.prop('checked', isChecked);
                            $checkbox.prop('disabled', isDisabled);

                            // Update visual state
                            if (isDisabled) {
                                $li.addClass('disabled-person-li');
                                $li.css('opacity', '0.6');
                                $li.css('pointer-events', 'none');
                                $label.css('text-decoration', 'line-through');
                            } else {
                                $li.removeClass('disabled-person-li');
                                $li.css('opacity', '1');
                                $li.css('pointer-events', 'auto');
                                $label.css('text-decoration', 'none');
                            }
                        }
                    });
                });
            },

            populateAllPersonDropdowns: function() {
                const self = BookingFormManager;

                // Ensure state is initialized
                if (!self.state) {
                    self.state = self.state || {};
                    self.state.currentBookingPersons = [];
                }

                if (!self.state.currentBookingPersons) return;

                // Ensure dropdown container is initialized
                if (!self.elements || !self.elements.$dropdownContainer) {
                    self.elements = self.elements || {};
                    self.elements.$dropdownContainer = $('#dropdown-container');
                }

                // Check if we're in Step 4 context and use smart population
                if (this.isStep4Context()) {
                    this.smartPopulateStep4Persons();
                } else {
                    this.performStandardPopulation();
                }
            },

            // Check if we're in Step 4 context
            isStep4Context: function() {
                if (!this.elements || !this.elements.$dropdownContainer) {
                    this.elements = this.elements || {};
                    this.elements.$dropdownContainer = $('#dropdown-container');
                }
                return $('.step-4').hasClass('js-active') &&
                    this.elements.$dropdownContainer &&
                    this.elements.$dropdownContainer.length > 0;
            },

            // Smart population for Step 4 - handles person changes gracefully
            smartPopulateStep4Persons: function() {
                const self = BookingFormManager;

                // 1. Preserve current selections
                const preservedSelections = this.preserveStep4Selections();

                // 2. Check if persons data actually changed
                if (!this.shouldResetStep4Persons()) {
                    // No reset needed, just update summary
                    this.updateSummary();
                    this.updateAssignmentIcons();
                    return;
                }

                // 3. Clean up assignments for removed persons
                this.cleanupRemovedPersons(preservedSelections);

                // 4. Perform standard population
                this.performStandardPopulation();

                // 5. Restore preserved selections (only for remaining persons) - with delay to ensure DOM is ready
                setTimeout(() => {
                    this.restoreStep4Selections(preservedSelections);
                    this.updateSummary();
                    this.updateAssignmentIcons();
                }, 200);
            },

            // Preserve current selections from DOM
            preserveStep4Selections: function() {
                const preserved = {};

                this.elements.$dropdownContainer.find('.dropdown-field').each(function(index) {
                    const $roomField = $(this);
                    const selectedPersons = [];
                    const selectedRoomType = $roomField.find('select[name*="room_types"]').val();

                    $roomField.find('input[name*="room_persons"]:checked').each(function() {
                        selectedPersons.push({
                            id: $(this).val(),
                            name: $(this).data('person-name')
                        });
                    });

                    preserved[index] = {
                        persons: selectedPersons,
                        roomType: selectedRoomType
                    };
                });

                return preserved;
            },

            // Check if persons data changed and reset is needed
            shouldResetStep4Persons: function() {
                // Ensure state is initialized
                if (!this.state) {
                    this.state = this.state || {};
                    this.state.currentBookingPersons = [];
                    this.state.lastKnownStep4Persons = null;
                }

                const currentPersons = this.state.currentBookingPersons;
                const lastPersons = this.state.lastKnownStep4Persons;

                // If no previous persons data, definitely reset
                if (!lastPersons) {
                    this.state.lastKnownStep4Persons = [...currentPersons];
                    return true;
                }

                // Check if number of persons changed
                if (currentPersons.length !== lastPersons.length) {
                    this.state.lastKnownStep4Persons = [...currentPersons];
                    return true;
                }

                // Check if any person IDs changed
                const currentIds = currentPersons.map(p => p.id).sort();
                const lastIds = lastPersons.map(p => p.id).sort();

                if (JSON.stringify(currentIds) !== JSON.stringify(lastIds)) {
                    this.state.lastKnownStep4Persons = [...currentPersons];
                    return true;
                }

                return false;
            },

            // Clean up assignments for removed persons
            cleanupRemovedPersons: function(preservedSelections) {
                // Ensure state is initialized
                if (!this.state) {
                    this.state = this.state || {};
                    this.state.currentBookingPersons = [];
                }

                const currentPersonIds = this.state.currentBookingPersons.map(p => p.id);

                // Clean up room assignments
                if (this.state.roomAssignments) {
                    this.state.roomAssignments.forEach((assignment, roomIndex) => {
                        if (assignment.persons) {
                            // Filter out persons that no longer exist
                            assignment.persons = assignment.persons.filter(person =>
                                currentPersonIds.includes(person.id)
                            );

                            // If no persons left but we have a room type, try to assign any available person
                            if (assignment.persons.length === 0 && assignment.roomType && this.state
                                .currentBookingPersons.length > 0) {
                                // Find the first available person not already assigned to another room
                                const availablePerson = this.state.currentBookingPersons.find(
                                    person => {
                                        return !this.state.roomAssignments.some(room =>
                                            room.persons && room.persons.some(p => p.id ===
                                                person.id)
                                        );
                                    });

                                if (availablePerson) {
                                    assignment.persons = [availablePerson];

                                    // Update the preserved selections to include this auto-assigned person
                                    const formattedPerson = {
                                        id: availablePerson.id,
                                        name: availablePerson.person_name
                                    };

                                    if (preservedSelections[roomIndex]) {
                                        preservedSelections[roomIndex].persons = [formattedPerson];
                                    }
                                }
                            }
                        }
                    });
                }

                // Clean up preserved selections
                Object.keys(preservedSelections).forEach(roomIndex => {
                    const selection = preservedSelections[roomIndex];
                    if (selection.persons) {
                        selection.persons = selection.persons.filter(person =>
                            currentPersonIds.includes(person.id)
                        );
                    }
                });
            },

            // Restore preserved selections to DOM
            restoreStep4Selections: function(preservedSelections) {
                const self = BookingFormManager;

                Object.keys(preservedSelections).forEach(index => {
                    const $roomField = this.elements.$dropdownContainer.find('.dropdown-field').eq(
                        index);
                    const selection = preservedSelections[index];

                    // Restore person selections
                    if (selection.persons && selection.persons.length > 0) {
                        selection.persons.forEach(person => {
                            const $checkbox = $roomField.find(`input[value="${person.id}"]`);
                            if ($checkbox.length > 0) {
                                $checkbox.prop('checked', true);
                            }
                        });

                        // Update dropdown button text
                        const personNames = selection.persons.map(p => p.name).join(', ');
                        const $buttonSpan = $roomField.find('.custom-dropdown button span');
                        $buttonSpan.text(personNames);

                        // Also trigger the change event to update any other UI elements
                        $roomField.find('input[name*="room_persons"]:checked').trigger('change');

                        // Update state to reflect the restored selections
                        if (!self.state.roomAssignments[index]) {
                            self.state.roomAssignments[index] = {
                                persons: []
                            };
                        }

                        // Convert preserved persons to state format
                        const statePersons = selection.persons.map(p => ({
                            id: p.id,
                            person_name: p.name
                        }));

                        self.state.roomAssignments[index].persons = statePersons;
                    }

                    // Restore room type selection
                    if (selection.roomType) {
                        const $roomTypeSelect = $roomField.find('select[name*="room_types"]');
                        $roomTypeSelect.val(selection.roomType);

                        // Update state
                        if (!self.state.roomAssignments[index]) {
                            self.state.roomAssignments[index] = {
                                persons: []
                            };
                        }
                        self.state.roomAssignments[index].roomType = selection.roomType;

                        // Also trigger the change event to update any other UI elements
                        $roomTypeSelect.trigger('change');
                    }
                });
            },

            // Standard population for non-Step 4 contexts
            performStandardPopulation: function() {
                const self = BookingFormManager;

                // Ensure state is initialized
                if (!self.state) {
                    self.state = self.state || {};
                    self.state.currentBookingPersons = [];
                }

                if (!self.state.currentBookingPersons) return;

                self.elements.$dropdownContainer.find('.dropdown-field').each(function(index) {
                    const $roomField = $(this);
                    const $userListContainer = $roomField.find('.userListContainer');
                    const currentRoomAssignment = self.state.roomAssignments[index] || {
                        persons: []
                    };
                    currentRoomAssignment.persons = currentRoomAssignment.persons || [];
                    const personIdsSelectedInThisRoom = currentRoomAssignment.persons.map(p => p.id);

                    // Get persons assigned to OTHER rooms (not current room)
                    const personsAssignedToOtherRooms = [];
                    self.state.roomAssignments.forEach((assignment, roomIndex) => {
                        if (roomIndex !== index && assignment.persons) {
                            assignment.persons.forEach(person => {
                                if (!personsAssignedToOtherRooms.includes(person.id)) {
                                    personsAssignedToOtherRooms.push(person.id);
                                }
                            });
                        }
                    });

                    let personOptionsHtml = '';
                    if (self.state.currentBookingPersons && self.state.currentBookingPersons.length >
                        0) {
                        self.state.currentBookingPersons.forEach(function(person, personKey) {
                            const isChecked = personIdsSelectedInThisRoom.includes(person.id);
                            const isDisabled = personsAssignedToOtherRooms.includes(person.id);
                            const checkboxId = `person_${index}_${personKey}`;
                            personOptionsHtml += `
                                    <li class="d-flex gap-2 align-items-center ${isDisabled ? 'disabled-person-li' : ''}" style="${isDisabled ? 'opacity: 0.6; pointer-events: none;' : ''}">
                                        <div style="margin-top: 7px">
                                            <input type="checkbox" name="room_persons[${index}][]" value="${person.id}"
                                                   id="${checkboxId}" data-person-name="${person.person_name}"
                                                   ${isChecked ? 'checked' : ''} ${isDisabled ? 'disabled' : ''} />
                                        </div>
                                        <label for="${checkboxId}" style="cursor: pointer; margin-top: 10px; ${isDisabled ? 'text-decoration: line-through;' : ''}">${person.person_name}</label>
                                    </li>`;
                        });
                    } else {
                        personOptionsHtml = '<li class="text-muted p-2">No persons available.</li>';
                    }
                    $userListContainer.html(personOptionsHtml);
                });
            },

            addRoomField: function() {
                const self = BookingFormManager;
                const roomSelectionIndex = self.elements.$dropdownContainer.find('.dropdown-field').length;
                const roomCategoriesForJs = self.utils.getRoomCategoriesForDropdown();
                const roomTypesForJs = self.utils.getRoomTypesForDropdown();

                let roomCategoryOptionsHtml = '<option value="">Select Category</option>';
                roomCategoriesForJs.forEach(function(rc) {
                    roomCategoryOptionsHtml += `<option value="${rc.id}">${rc.name}</option>`;
                });

                let roomTypeOptionsHtml = '<option value="">Select Type</option>';
                roomTypesForJs.forEach(function(rt) {
                    roomTypeOptionsHtml += `<option value="${rt.id}">${rt.name}</option>`;
                });

                const newDropdownField = `
                        <div class="row dropdown-field align-items-center mt-3">
                            <div class="col-12 col-sm-6 mt-4 mt-sm-0 text-start" style="margin-top: -15px !important">
                                <label>Select Person</label>
                                <div class="dropdown custom-dropdown">
                                    <button class="btn mb-0" type="button" id="userDropdown_${roomSelectionIndex}" data-bs-toggle="dropdown" aria-expanded="false" style="box-shadow: none">
                                        <span style="text-transform: capitalize">Select</span> <i class="bi bi-caret-down-fill"></i>
                                    </button>
                                    <div class="dropdown-menu custom-dropdown-menus" aria-labelledby="userDropdown_${roomSelectionIndex}">
                                        <div class="custom-dropdown-search-container">
                                            <input type="text" class="form-control userSearchInput" placeholder="Search" aria-label="Search user" />
                                        </div>
                                        <ul class="list-unstyled mt-2 p-2 mb-0 userListContainer"></ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-sm-2 mt-4 mt-sm-0 text-start">
                                <label>Select Room Type</label>
                                <div class="form-group mb-3 me-2 w-100">
                                    <select class="form-select" name="room_types[${roomSelectionIndex}]">${roomTypeOptionsHtml}</select>
                                </div>
                            </div>
                            <div class="col-12 col-sm-1 mt-4 mt-sm-0 text-start icon-container-add" style="padding-left: 0;">

                                <img src="${self.config.assetBaseUrl}portal/assets/images/subtract-circle-icon.png" alt="Remove Field" class="remove-dropdown-field" style="cursor: pointer; margin-top: 10px; width: 24px;" />
                            </div>
                        </div>`;
                self.elements.$dropdownContainer.append(newDropdownField);
                const $newlyAddedField = self.elements.$dropdownContainer.find('.dropdown-field').last();
                self.state.roomAssignments.push({
                    persons: [],
                    roomCategory: null,
                    roomElement: $newlyAddedField
                });

                // Force standard population for the newly added field
                this.populateNewlyAddedField($newlyAddedField, roomSelectionIndex);
                this.updateSummary();
                this.updateAssignmentIcons();
            },

            // Populate person dropdown for newly added field
            populateNewlyAddedField: function($newlyAddedField, roomIndex) {
                const self = BookingFormManager;

                // Ensure state is initialized
                if (!self.state) {
                    self.state = self.state || {};
                    self.state.currentBookingPersons = [];
                }

                if (!self.state.currentBookingPersons) return;

                const $userListContainer = $newlyAddedField.find('.userListContainer');

                // Get persons assigned to OTHER rooms (not the newly added room)
                const personsAssignedToOtherRooms = [];
                self.state.roomAssignments.forEach((assignment, existingRoomIndex) => {
                    if (existingRoomIndex !== roomIndex && assignment.persons) {
                        assignment.persons.forEach(person => {
                            if (!personsAssignedToOtherRooms.includes(person.id)) {
                                personsAssignedToOtherRooms.push(person.id);
                            }
                        });
                    }
                });

                let personOptionsHtml = '';
                if (self.state.currentBookingPersons && self.state.currentBookingPersons.length > 0) {
                    self.state.currentBookingPersons.forEach(function(person, personKey) {
                        // For newly added fields, check if person is already assigned to other rooms
                        const isDisabled = personsAssignedToOtherRooms.includes(person.id);
                        const checkboxId = `person_${roomIndex}_${personKey}`;
                        personOptionsHtml += `
                                <li class="d-flex gap-2 align-items-center ${isDisabled ? 'disabled-person-li' : ''}" style="${isDisabled ? 'opacity: 0.6; pointer-events: none;' : ''}">
                                    <div style="margin-top: 7px">
                                        <input type="checkbox" name="room_persons[${roomIndex}][]" value="${person.id}"
                                               id="${checkboxId}" data-person-name="${person.person_name}"
                                               ${isDisabled ? 'disabled' : ''} />
                                    </div>
                                    <label for="${checkboxId}" style="cursor: pointer; margin-top: 10px; ${isDisabled ? 'text-decoration: line-through;' : ''}">${person.person_name}</label>
                                </li>`;
                    });
                } else {
                    personOptionsHtml = '<li class="text-muted p-2">No persons available.</li>';
                }
                $userListContainer.html(personOptionsHtml);
            },

            removeRoomField: function($fieldToRemove) {
                const self = BookingFormManager;
                const roomIndexToRemove = self.elements.$dropdownContainer.find('.dropdown-field').index(
                    $fieldToRemove);
                if (roomIndexToRemove !== -1) {
                    $fieldToRemove.remove();
                    self.state.roomAssignments.splice(roomIndexToRemove, 1);
                    self.elements.$dropdownContainer.find('.dropdown-field').each(function(newIndex) {
                        if (self.state.roomAssignments[newIndex]) {
                            self.state.roomAssignments[newIndex].roomElement = $(this);
                            $(this).find('input[name^="room_persons"]').attr('name',
                                `room_persons[${newIndex}][]`);
                            $(this).find('select[name^="hotel_room_categories"]').attr('name',
                                `hotel_room_categories[${newIndex}]`);
                        }
                    });
                }
                this.populateAllPersonDropdowns();
                this.updateSummary();
                this.updateAssignmentIcons();
            },

            handleSelectionChange: function($changedElement) {
                const self = BookingFormManager;
                const $roomField = $changedElement.closest('.dropdown-field');
                const roomIndex = self.elements.$dropdownContainer.find('.dropdown-field').index($roomField);
                if (roomIndex === -1) return;

                const selectedPersons = [];
                $roomField.find('input[type="checkbox"][name^="room_persons"]:checked').each(function() {
                    selectedPersons.push({
                        id: $(this).val(),
                        name: $(this).data('person-name') || $(this).closest('li').find('label')
                            .text().trim()
                    });
                });

                const $roomTypeSelect = $roomField.find('select[name^="room_types"]');
                const roomTypeId = $roomTypeSelect.val();
                const roomTypeName = roomTypeId ? $roomTypeSelect.find('option:selected').text() : null;

                if (!self.state.roomAssignments[roomIndex]) {
                    self.state.roomAssignments[roomIndex] = {
                        persons: [],
                        roomType: null,
                        roomElement: $roomField
                    };
                }
                self.state.roomAssignments[roomIndex] = {
                    ...self.state.roomAssignments[roomIndex],
                    persons: selectedPersons,
                    roomType: roomTypeId ? {
                        id: roomTypeId,
                        name: roomTypeName
                    } : null,
                    roomElement: $roomField
                };
                this.populateAllPersonDropdowns();
                this.updateSummary();
            },

            removeSummaryItem: function(roomIndexToRemove) {
                const self = BookingFormManager;
                if (self.state.roomAssignments[roomIndexToRemove]) {
                    const assignmentToClear = self.state.roomAssignments[roomIndexToRemove];
                    const $targetRoomField = assignmentToClear.roomElement;
                    if ($targetRoomField && $targetRoomField.length) {
                        $targetRoomField.find('input[type="checkbox"][name^="room_persons"]').prop('checked',
                            false);
                        $targetRoomField.find('select[name^="hotel_room_categories"]').val('');
                        $targetRoomField.find('.custom-dropdown button span').first().text('Select');
                    }
                    assignmentToClear.persons = [];
                    assignmentToClear.roomCategory = null;
                    this.populateAllPersonDropdowns();
                    this.updateSummary();
                    this.updateAssignmentIcons();
                }
            },

            addNoteField: function() {
                const self = BookingFormManager;
                const newNoteField = `
                        <div class="row booking-note-field d-flex align-items-center mt-2">
                            <input type="hidden" name="rooming_booking_note_ids[${self.state.bookingNoteIndex}]" value="">
                            <div class="col-12 col-sm-11 mt-4 mt-sm-0 text-start">
                                <textarea class="multisteps-form__input form-control mb-3" name="rooming_booking_notes[${self.state.bookingNoteIndex}]" type="text" placeholder="Add Booking Notes"></textarea>
                            </div>
                            <div class="col-12 col-sm-1 mt-4 mt-sm-0 text-start">
                                <img src="${self.config.assetBaseUrl}portal/assets/images/subtract-circle-icon.png" alt="Remove Note" class="remove-booking-note" style="cursor: pointer; margin-top: 10px; width: 24px;" />
                            </div>
                        </div>`;
                self.elements.$bookingNotesContainer.append(newNoteField);
                self.state.bookingNoteIndex++;
                this.updateNoteAddIconVisibility();
            },

            removeNoteField: function($fieldToRemove) {
                if (BookingFormManager.elements.$bookingNotesContainer.find('.booking-note-field').length > 1) {
                    $fieldToRemove.remove();
                    this.updateNoteAddIconVisibility();
                } else {
                    alert("At least one booking note field is required.");
                }
            },

            updateNoteAddIconVisibility: function() {
                const self = BookingFormManager;
                const $noteFields = self.elements.$bookingNotesContainer.find('.booking-note-field');
                $noteFields.each(function(index) {
                    const $field = $(this);
                    let $addIcon = $field.find('.add-booking-note-trigger');
                    const $removeIcon = $field.find('.remove-booking-note');

                    if (index === 0) {
                        if (!$addIcon.length) {
                            $field.find('.col-12.col-sm-1').prepend(
                                `<img src="${self.config.assetBaseUrl}portal/assets/images/add-circle.png" alt="Add Note" class="add-booking-note-trigger" style="cursor: pointer; margin-top: 10px; width: 24px;" />`
                            );
                            $addIcon = $field.find('.add-booking-note-trigger');
                        }
                        $addIcon.show();
                        if ($noteFields.length === 1) $removeIcon.hide();
                        else $removeIcon.show();
                    } else {
                        $addIcon.hide();
                        $removeIcon.show();
                    }
                });
                if ($noteFields.length === 1) {
                    $noteFields.first().find('.remove-booking-note').hide();
                }
            }
        },

        payment: {
            addFields: function() {
                const self = BookingFormManager;
                const newPaymentFields = `
                        <div class="payment-fields row mt-3 position-relative">
                            <div class="w-100 d-flex justify-content-end mb-2">
                                <img src="${self.config.assetBaseUrl}portal/assets/images/subtract-circle-icon.png" class="cursor-pointer remove-payment" alt="Remove Payment" style="width: 24px; height: 24px;" />
                            </div>
                            <div class="col-12 col-sm-6 mt-4 mt-sm-0 text-start">
                                <label>Amount Date</label>
                                <input class="multisteps-form__input form-control mb-3" type="date" name="payment_date[${self.state.paymentIndex}]" placeholder="Amount Date" />
                            </div>
                            <div class="col-12 col-sm-6 mt-4 mt-sm-0 text-start">
                                <label>Amount Received</label>
                                <input class="multisteps-form__input form-control mb-3" type="text" name="payment_amount_received[${self.state.paymentIndex}]" placeholder="Amount Received" />
                            </div>
                            <div class="col-12 col-sm-6 mt-4 mt-sm-0 text-start">
                                <label>Bank Name</label>
                                <input class="multisteps-form__input form-control mb-3" type="text" name="payment_bank_name[${self.state.paymentIndex}]" placeholder="Bank Name" />
                            </div>
                            <div class="col-12 col-sm-6 mt-4 mt-sm-0 text-start">
                                <label>Account No</label>
                                <input class="multisteps-form__input form-control mb-3" type="text" name="payment_account_no[${self.state.paymentIndex}]" placeholder="Account No" />
                            </div>
                        </div>`;
                self.elements.$paymentContainer.append(newPaymentFields);
                self.state.paymentIndex++;
            },
            removeFields: function($fieldToRemove) {
                if (BookingFormManager.elements.$paymentContainer.find('.payment-fields').length > 1) {
                    $fieldToRemove.remove();
                    BookingFormManager.state.paymentIndex--;
                } else {
                    alert("At least one payment record is required.");
                }
            }
        },

        hotelManagement: {
            init: function() {
                const self = BookingFormManager;
                self.state.allHotelAssignments = [];

                const $hotelBlocksFromBlade = self.elements.$hotelBlocksContainer.find('.hotel-block');

                if ($hotelBlocksFromBlade.length === 0) {
                    return;
                }

                /*-- COMMENTED OUT: Draft data processing - Client requested removal
                const isDraftDataRenderedByBlade = $hotelBlocksFromBlade.first().data('hotel-block-index') !== undefined;

                if (isDraftDataRenderedByBlade) {
                --*/
                // Skip draft data processing - direct assignment
                if (false) {
                    $hotelBlocksFromBlade.each((hotelBlockIndex, hotelBlockElement) => {
                        const $currentHotelBlock = $(hotelBlockElement);
                        const newAssignment = this.hydrateHotelBlockFromDOM($currentHotelBlock,
                            hotelBlockIndex);
                        self.state.allHotelAssignments[hotelBlockIndex] = newAssignment;

                        const $hotelSelect = $currentHotelBlock.find('.booking-hotel-id-select');
                        let hotelSuccessfullySelected = false;

                        if ($hotelSelect.val() && $hotelSelect.val() !== '') {
                            this.handleHotelSelection($hotelSelect, true);
                            hotelSuccessfullySelected = true;
                        } else if (newAssignment._initialHotelId && newAssignment._initialHotelId !==
                            'manual') {
                            $hotelSelect.val(newAssignment._initialHotelId);
                            if ($hotelSelect.val() === newAssignment._initialHotelId) {
                                this.handleHotelSelection($hotelSelect, true);
                                hotelSuccessfullySelected = true;
                            } else {
                                this.populateAllPersonDropdownsForBlock($currentHotelBlock);
                            }
                        } else {
                            this.populateAllPersonDropdownsForBlock($currentHotelBlock);
                        }

                    });
                    /*-- COMMENTED OUT: Auto-initialize first hotel block - Client wants clean form
                    } else if ($hotelBlocksFromBlade.length > 0) {
                        this.initializeFirstHotelBlock();
                    }
                    --*/
                } else {
                    // Skip auto-initialization for clean form
                }

                /*-- COMMENTED OUT: Auto-update UI on init - Client wants clean form
                this.updateBlockRemoveIcons();
                this.updateSummaryDisplay();
                --*/
                // Update remove button visibility on init
                this.updateBlockRemoveIcons();
            },


            createNewAssignmentObject: function() {
                return {
                    hotelId: null,
                    hotelName: '',
                    availableCategories: [],
                    roomConfigurations: [{
                        persons: [],
                        category: null,
                        type: null,
                        element: null
                    }],
                    checkInDate: '',
                    checkOutDate: '',
                    notes: [{
                        text: ''
                    }],
                    extraCharges: '',
                    specialDiscount: '',
                    extraChargesComments: '',
                    specialDiscountComments: '',
                    element: null
                };
            },

            hydrateHotelBlockFromDOM: function($hotelBlock, hotelBlockIndex) {
                const self = BookingFormManager;
                const newAssignment = this.createNewAssignmentObject();
                newAssignment.element = $hotelBlock;

                newAssignment.hotelId = $hotelBlock.find('.booking-hotel-id-select').val();
                /*-- COMMENTED OUT: Draft hotel ID processing
                const draftHotelIdFromAttribute = $hotelBlock.data('draft-encrypted-hotel-id');
                newAssignment._initialHotelId = draftHotelIdFromAttribute || newAssignment.hotelId;
                --*/
                newAssignment._initialHotelId = newAssignment.hotelId;


                newAssignment.checkInDate = $hotelBlock.find('input[name^="hotel_check_in_date"]').val();
                newAssignment.checkOutDate = $hotelBlock.find('input[name^="hotel_check_out_date"]').val();
                newAssignment.extraCharges = $hotelBlock.find('input[name^="hotel_extra_charges["]').val();
                newAssignment.specialDiscount = $hotelBlock.find('input[name^="hotel_special_discount["]')
                    .val();
                newAssignment.extraChargesComments = $hotelBlock.find(
                    'input[name^="hotel_extra_charges_comments["]').val();
                newAssignment.specialDiscountComments = $hotelBlock.find(
                    'input[name^="hotel_special_discount_comments["]').val();

                newAssignment.notes = [];
                $hotelBlock.find('.hotel-notes-container textarea[name^="hotel_specific_notes[][]"]').each(
                    function() {
                        newAssignment.notes.push({
                            text: $(this).val()
                        });
                    });
                if (newAssignment.notes.length === 0) {
                    newAssignment.notes.push({
                        text: ''
                    });
                }

                newAssignment.roomConfigurations = [];
                $hotelBlock.find('.fields-container .field-group').each((roomIndex, roomElement) => {
                    const $roomField = $(roomElement);
                    /*-- COMMENTED OUT: Draft room data processing
                    const draftCategoryId = $roomField.data('draft-category-id');
                    const draftTypeId = $roomField.data('draft-type-id');
                    const draftPersonIdsString = $roomField.data('draft-person-ids');
                    const draftPersonIds = draftPersonIdsString ? String(draftPersonIdsString).split(',') : [];
                    --*/

                    const roomConfig = {
                        /*-- COMMENTED OUT: Draft person mapping
                        persons: draftPersonIds.map(id => {
                            const person = self.state.currentBookingPersons.find(p => p.id === id);
                            return person ? {
                                id: person.id,
                                name: person.person_name
                            } : {
                                id: id,
                                name: 'Unknown'
                            };
                        }),
                        --*/
                        persons: [], // Empty persons array - no draft data
                        category: null,
                        type: null,
                        element: $roomField,
                        /*-- COMMENTED OUT: Draft initial values
                        _initialCategoryId: draftCategoryId,
                        _initialTypeId: draftTypeId,
                        _initialPersonIds: draftPersonIds
                        --*/
                        _initialCategoryId: null,
                        _initialTypeId: null,
                        _initialPersonIds: []
                    };
                    newAssignment.roomConfigurations.push(roomConfig);
                    $roomField.find('.hotel-manual-name-input').val($hotelBlock.find(
                        '.hotel-manual-name-input').first().val() || '');
                });
                return newAssignment;
            },

            initializeFirstHotelBlock: function() {
                const self = BookingFormManager;
                const $firstHotelBlock = self.elements.$hotelBlocksContainer.find('.hotel-block').first();
                if ($firstHotelBlock.length && self.state.allHotelAssignments.length === 0) {
                    const newAssignment = this.createNewAssignmentObject();
                    newAssignment.element = $firstHotelBlock;
                    self.state.allHotelAssignments[0] = newAssignment;
                    this.resetAndPopulateRoomsForHotelBlock($firstHotelBlock, 0);
                    this.populateAllPersonDropdownsForBlock($firstHotelBlock);

                    const $initialSummarySection = $firstHotelBlock.find('.hotel-summary-section');
                    $initialSummarySection.hide().find('.hotel-summary-display').empty();
                }
            },

            resetAndPopulateRoomsForHotelBlock: function($hotelBlock, hotelBlockIndex, isHotelChange = false) {
                const self = BookingFormManager;
                const $roomsContainer = $hotelBlock.find('.fields-container');
                $roomsContainer.empty();

                const initialBlockHtml = `
                        <div class="field-group mb-3">
                            <div class="row">
                                <div class="col-12 col-sm-6 mt-3 mt-sm-0 text-start">
                                    <label>Hotel Name</label>
                                    <input type="text" name="hotel_manual_name[${hotelBlockIndex}][0]" placeholder="Hotel Name" class="form-control hotel-manual-name-input" readonly />
                                </div>
                                <div class="col-12 col-sm-5 mt-3 mt-sm-0 text-start">
                                    <label>Select Person(s)</label>
                                    <div class="dropdown custom-dropdown">
                                        <button class="btn mb-0 hotel-room-person-dropdown-btn" type="button" id="hotel_${hotelBlockIndex}_room_0_person_dropdown" data-bs-toggle="dropdown" aria-expanded="false" style="box-shadow: none">
                                            <span style="text-transform: capitalize">Select</span> <i class="bi bi-caret-down-fill"></i>
                                        </button>
                                        <div class="dropdown-menu custom-dropdown-menus" aria-labelledby="hotel_${hotelBlockIndex}_room_0_person_dropdown">
                                            <div class="custom-dropdown-search-container"><input type="text" class="form-control userSearchInput" placeholder="Search" aria-label="Search user" /></div>
                                            <ul class="list-unstyled mt-2 p-2 mb-0 userListContainer hotel-room-persons-ul"></ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-12 col-sm-6 mt-3 mt-sm-0 text-start">
                                    <label>Room Category</label>
                                    <div class="form-group mb-0 me-2 w-100">
                                        <select class="form-select hotel-room-category-select" name="hotel_room_category[${hotelBlockIndex}][0]"><option value="">Select Category</option></select>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-5 mt-3 mt-sm-0 text-start">
                                    <label>Select Room Type</label>
                                    <div class="form-group mb-0 me-2 w-100">
                                        <select class="form-select hotel-room-type-select" name="hotel_room_type[${hotelBlockIndex}][0]"><option value="">Select Room Type</option></select>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-1 mt-3 mt-sm-0 text-start d-flex align-items-end pb-2 hotel-room-icon-column">
                                    <img src="${self.config.assetBaseUrl}portal/assets/images/add-circle.png" alt="Add Room" class="add-hotel-room-selection" style="cursor: pointer; width: 24px;" />
                                </div>
                            </div>
                        </div>`;
                $roomsContainer.append(initialBlockHtml);

                if (self.state.allHotelAssignments[hotelBlockIndex]) {
                    self.state.allHotelAssignments[hotelBlockIndex].roomConfigurations = [{
                        persons: [],
                        category: null,
                        type: null,
                        element: $roomsContainer.find('.field-group').first()
                    }];
                    const hotelName = self.state.allHotelAssignments[hotelBlockIndex].hotelName || '';
                    $roomsContainer.find('.hotel-manual-name-input').first().val(hotelName);

                    const $summarySection = $hotelBlock.find('.hotel-summary-section');
                    if ($summarySection.length) {
                        $summarySection.hide();
                        $summarySection.find('.hotel-summary-display').empty();
                    }

                    if (!isHotelChange && self.state.allHotelAssignments[hotelBlockIndex].availableCategories
                        ?.length > 0) {
                        const $categorySelect = $roomsContainer.find('.hotel-room-category-select').first();
                        let catOptions = '<option value="">Select Category</option>';
                        self.state.allHotelAssignments[hotelBlockIndex].availableCategories.forEach(cat => {
                            catOptions += `<option value="${cat.id}">${cat.name}</option>`;
                        });
                        $categorySelect.html(catOptions).prop('disabled', !hotelName);
                    }
                }
                this.updateRoomAssignmentIcons($hotelBlock);
                this.populateAllPersonDropdownsForBlock($hotelBlock);
            },

            populateAllPersonDropdowns: function() {
                const self = BookingFormManager;
                if (!self.state.currentBookingPersons || self.state.currentBookingPersons.length === 0) {
                    self.elements.$hotelBlocksContainer.find('.userListContainer').html(
                        '<li class="text-muted p-2">No persons available.</li>');
                    self.elements.$hotelBlocksContainer.find('.hotel-room-person-dropdown-btn span').text(
                        'Select');
                    return;
                }
                self.elements.$hotelBlocksContainer.find('.hotel-block').each(function(hotelBlockIndex) {
                    this.populateAllPersonDropdownsForBlock($(this));
                }.bind(this));
            },

            populateAllPersonDropdownsForBlock: function($hotelBlock) {
                const self = BookingFormManager;
                const hotelBlockIndex = self.elements.$hotelBlocksContainer.find('.hotel-block').index(
                    $hotelBlock);
                const hotelAssignment = self.state.allHotelAssignments[hotelBlockIndex];

                if (!hotelAssignment) return;

                const personsAssignedInThisHotel = (hotelAssignment.roomConfigurations || [])
                    .flatMap(roomConfig => (roomConfig.persons || []).map(person => person.id));

                $hotelBlock.find('.fields-container .field-group').each((roomIndex, roomElement) => {
                    const $roomField = $(roomElement);
                    const $userListContainer = $roomField.find('.userListContainer');
                    const currentRoomConfig = (hotelAssignment.roomConfigurations || [])[roomIndex];

                    if (!currentRoomConfig) return;

                    const personIdsToSelect = currentRoomConfig._initialPersonIds && currentRoomConfig
                        ._initialPersonIds.length > 0 ?
                        currentRoomConfig._initialPersonIds :
                        (currentRoomConfig.persons || []).map(p => p.id);

                    let personOptionsHtml = '';
                    self.state.currentBookingPersons.forEach((person, personKey) => {
                        const isChecked = personIdsToSelect.includes(person.id);
                        const isDisabled = personsAssignedInThisHotel.includes(person.id) && !
                            isChecked;
                        const checkboxId =
                            `hotel_${hotelBlockIndex}_room_${roomIndex}_person_${personKey}`;
                        personOptionsHtml += `
                                <li class="d-flex gap-2 align-items-center ${isDisabled ? 'disabled-person-li' : ''}" style="${isDisabled ? 'opacity: 0.6; pointer-events: none;' : ''}">
                                    <div style="margin-top: 7px">
                                        <input type="checkbox" name="hotel_room_persons[${hotelBlockIndex}][${roomIndex}][]"
                                               value="${person.id}" id="${checkboxId}" data-person-name="${person.person_name}"
                                               ${isChecked ? 'checked' : ''} ${isDisabled ? 'disabled' : ''} />
                                    </div>
                                    <label for="${checkboxId}" style="cursor: pointer; margin-top: 10px; ${isDisabled ? 'text-decoration: line-through;' : ''}">${person.person_name}</label>
                                </li>`;
                    });
                    $userListContainer.html(personOptionsHtml ||
                        '<li class="text-muted p-2">No persons available.</li>');

                    const $personDropdownButtonSpan = $roomField.find(
                        '.hotel-room-person-dropdown-btn span').first();
                    const selectedNames = self.state.currentBookingPersons
                        .filter(p => personIdsToSelect.includes(p.id))
                        .map(p => p.person_name);
                    $personDropdownButtonSpan.text(selectedNames.length > 0 ? selectedNames.join(', ') :
                        'Select');

                    /*-- COMMENTED OUT: Draft cleanup
                    if (currentRoomConfig._initialPersonIds) delete currentRoomConfig._initialPersonIds;
                    --*/
                });
            },
            updateRoomAssignmentIcons: function($hotelBlock) {
                const self = BookingFormManager;
                const $fields = $hotelBlock.find('.fields-container .field-group');
                const numFields = $fields.length;
                $fields.each(function(index) {
                    const $field = $(this);
                    const $iconColumn = $field.find('.hotel-room-icon-column');
                    $iconColumn.empty();
                    if (index === numFields - 1) {
                        $iconColumn.append(
                            `<img src="${self.config.assetBaseUrl}portal/assets/images/add-circle.png" alt="Add Room" class="add-hotel-room-selection" style="cursor: pointer; width: 24px;" />`
                        );
                    }
                    if (index < numFields - 1 || (numFields > 1 && index === numFields - 1)) {
                        if (numFields > 1) {
                            $iconColumn.append(
                                `<img src="${self.config.assetBaseUrl}portal/assets/images/subtract-circle-icon.png" alt="Remove Room" class="remove-hotel-room-selection" style="cursor: pointer; width: 24px; margin-left: 5px;" />`
                            );
                        }
                    }
                });
            },

            updateBlockRemoveIcons: function() {
                const self = BookingFormManager;
                self.elements.$hotelBlocksContainer.find('.hotel-block').each(function(index) {
                    const $block = $(this);
                    const $addTrigger = $block.find('.add-hotel-block-trigger');
                    const $removeButton = $block.find('.remove-hotel-block');
                    const totalBlocks = self.elements.$hotelBlocksContainer.find('.hotel-block').length;

                    $addTrigger.toggle(index === totalBlocks - 1);
                    $removeButton.toggle(index < totalBlocks - 1 && totalBlocks > 1);
                    if (totalBlocks === 1) $removeButton.hide();
                });
            },

            updateSummaryDisplay: function() {
                const self = BookingFormManager;
                self.state.allHotelAssignments.forEach((hotelAssignment, hotelIndex) => {
                    if (!hotelAssignment || !hotelAssignment.roomConfigurations) return;

                    const $hotelBlock = $(hotelAssignment.element);
                    const $summarySection = $hotelBlock.find('.hotel-summary-section');
                    const $summaryDisplayContainer = $hotelBlock.find('.hotel-summary-display');
                    $summaryDisplayContainer.empty();

                    let hasContent = false;
                    let summaryHtml = '';

                    hotelAssignment.roomConfigurations.forEach((roomConfig, roomIndex) => {
                        if (roomConfig.persons && roomConfig.persons.length > 0 && roomConfig
                            .category) {
                            hasContent = true;
                            const personsText = roomConfig.persons.map(p => p.name).join(' & ');
                            const roomTypeText = (roomConfig.type && roomConfig.type.name) ?
                                roomConfig.type.name : 'No type selected';

                            summaryHtml += `
                                    <div class="hotel-room-summary-item mb-2" style="background-color: rgba(46, 84, 146, 0.10); padding: 15px; width: max-content; border-radius: 8px;">
                                        <div class="d-flex align-items-center gap-3 flex-wrap">
                                            <h6 class="mb-0">${personsText}:</h6>
                                            <p class="mb-0">${roomConfig.category.name} (${roomTypeText})</p>
                                            <img src="${self.config.assetBaseUrl}portal/assets/images/close.png" alt="Remove room assignment"
                                                 class="remove-hotel-room-summary" data-hotel-index="${hotelIndex}" data-room-index="${roomIndex}"
                                                 style="cursor:pointer; width:16px; height:16px;">
                                        </div>
                                    </div>`;
                        }
                    });
                    $summaryDisplayContainer.html(summaryHtml);
                    $summarySection.toggle(hasContent);
                });
            },

            handleHotelSelection: function($selectElement, isInitialLoad = false) {
                const self = BookingFormManager;
                const $currentHotelBlock = $selectElement.closest('.hotel-block');
                const hotelBlockIndex = self.elements.$hotelBlocksContainer.find('.hotel-block').index(
                    $currentHotelBlock);
                const selectedHotelEncryptedId = $selectElement.val();

                if (!isInitialLoad) {
                    this.resetAndPopulateRoomsForHotelBlock($currentHotelBlock, hotelBlockIndex, true);
                } else if (!self.state.allHotelAssignments[hotelBlockIndex]?.roomConfigurations?.length) {
                    this.resetAndPopulateRoomsForHotelBlock($currentHotelBlock, hotelBlockIndex, true);
                }
                if (!selectedHotelEncryptedId) {
                    if (self.state.allHotelAssignments[hotelBlockIndex]) {
                        self.state.allHotelAssignments[hotelBlockIndex].hotelId = null;
                        self.state.allHotelAssignments[hotelBlockIndex].hotelName = '';
                        self.state.allHotelAssignments[hotelBlockIndex].availableCategories = [];
                    }
                    this.populateAllPersonDropdowns();
                    this.updateSummaryDisplay();
                    return;
                }

                if (!self.state.allHotelAssignments[hotelBlockIndex]) {
                    self.state.allHotelAssignments[hotelBlockIndex] = this.createNewAssignmentObject();
                    self.state.allHotelAssignments[hotelBlockIndex].element = $currentHotelBlock;
                }
                self.state.allHotelAssignments[hotelBlockIndex].hotelId = selectedHotelEncryptedId;

                $.ajax({
                    url: self.config.getDataUrl,
                    type: 'GET',
                    dataType: 'json',
                    data: {
                        type: 'getHotelDetails',
                        hotelId: selectedHotelEncryptedId
                    },
                    beforeSend: function() {
                        $selectElement.prop('disabled', true);
                        $currentHotelBlock.find('.hotel-room-category-select').html(
                            '<option value="">Loading categories...</option>');
                        $currentHotelBlock.find('.hotel-room-type-select').html(
                            '<option value="">Loading bed types...</option>');
                        $currentHotelBlock.find('.add-hotel-room-selection').hide();


                    },
                    success: function(response) {
                        if (response.success) {
                            self.state.allHotelAssignments[hotelBlockIndex].hotelName = response
                                .hotel_name;
                            self.state.allHotelAssignments[hotelBlockIndex].availableCategories =
                                response.room_categories || [];
                            $currentHotelBlock.find('.hotel-manual-name-input').val(response
                                .hotel_name);

                            let categoryOptions = '<option value="">Select Category</option>';
                            if (response.room_categories && response.room_categories.length > 0) {
                                response.room_categories.forEach(category => categoryOptions +=
                                    `<option value="${category.id}">${category.name}</option>`);
                            } else {
                                categoryOptions +=
                                    '<option value="" disabled>No categories available</option>';
                            }
                            $currentHotelBlock.find('.hotel-room-category-select').html(
                                categoryOptions);
                            $currentHotelBlock.find('.hotel-room-type-select').html(
                                '<option value="">Select Room Type</option>').prop('disabled',
                                true);

                            const hotelAssignment = self.state.allHotelAssignments[hotelBlockIndex];
                            if (hotelAssignment && hotelAssignment.roomConfigurations) {
                                hotelAssignment.roomConfigurations.forEach((roomConfig,
                                    roomIdx) => {
                                    if (roomConfig && roomConfig._initialCategoryId &&
                                        roomConfig.element) {
                                        const $roomField = $(roomConfig.element);
                                        const $categorySelect = $roomField.find(
                                            '.hotel-room-category-select');
                                        $categorySelect.val(roomConfig._initialCategoryId);
                                        const selectedCategoryName = $categorySelect.find(
                                            'option:selected').text().trim();
                                        if (selectedCategoryName && selectedCategoryName !==
                                            "Select Category" && $categorySelect.val()) {
                                            hotelAssignment.roomConfigurations[roomIdx]
                                                .category = {
                                                    id: roomConfig._initialCategoryId,
                                                    name: selectedCategoryName
                                                };
                                        }
                                        /*-- COMMENTED OUT: Draft cleanup
                                        delete roomConfig._initialCategoryId;
                                        --*/
                                        // Category change handled by hotelManagement
                                    }
                                });
                            }
                            if (isInitialLoad) {
                                // Person dropdowns will be populated by hotelManagement
                            }

                        } else {
                            alert('Error: ' + (response.error || 'Could not load hotel details.'));
                            // Error handling will be managed by hotelManagement
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        alert('AJAX Error: Could not fetch hotel details. ' + errorThrown);
                        // Error handling will be managed by hotelManagement
                    },
                    complete: function() {
                        $selectElement.prop('disabled', false);
                        // Show add icon on the last room field of this block
                        $currentHotelBlock.find('.fields-container .field-group').last().find(
                            '.add-hotel-room-selection').show();

                        // Updates will be handled by hotelManagement
                    }
                });
            },

            addRoomSelection: function($triggerElement) {
                const self = BookingFormManager;
                const $currentHotelBlock = $triggerElement.closest('.hotel-block');
                const hotelBlockIndex = self.elements.$hotelBlocksContainer.find('.hotel-block').index(
                    $currentHotelBlock);
                const $roomsContainerForThisHotel = $currentHotelBlock.find('.fields-container');
                const $lastRoomField = $roomsContainerForThisHotel.find('.field-group').last();
                const newRoomIndex = $roomsContainerForThisHotel.find('.field-group').length;

                const $newRoomField = $lastRoomField.clone(true, true);
                $newRoomField.find('input[type="text"]:not([readonly])').val('');
                $newRoomField.find('select').val('');
                $newRoomField.find('input[type="checkbox"]').prop('checked', false);
                $newRoomField.find('.hotel-manual-name-input').val(self.state.allHotelAssignments[
                    hotelBlockIndex].hotelName);

                $newRoomField.find('.hotel-manual-name-input').attr('name',
                    `hotel_manual_name[${hotelBlockIndex}][${newRoomIndex}]`);
                $newRoomField.find('.hotel-room-category-select').attr('name',
                    `hotel_room_category[${hotelBlockIndex}][${newRoomIndex}]`);
                $newRoomField.find('.hotel-room-type-select').attr('name',
                    `hotel_room_type[${hotelBlockIndex}][${newRoomIndex}]`);

                $newRoomField.find('.userListContainer input[type="checkbox"]').each(function(chkIdx) {
                    const newId = `hotel_${hotelBlockIndex}_room_${newRoomIndex}_person_${chkIdx}`;
                    $(this).attr('name', `hotel_room_persons[${hotelBlockIndex}][${newRoomIndex}][]`)
                        .attr('id', newId);
                    $(this).closest('li').find('label').attr('for', newId);
                });

                const $personBtn = $newRoomField.find('.hotel-room-person-dropdown-btn').first();
                const newPersonBtnId = `hotel_${hotelBlockIndex}_room_${newRoomIndex}_person_dropdown`;
                $personBtn.attr('id', newPersonBtnId).next('.dropdown-menu').attr('aria-labelledby',
                    newPersonBtnId);
                $personBtn.find('span').first().text('Select');

                $roomsContainerForThisHotel.append($newRoomField);

                if (self.state.allHotelAssignments[hotelBlockIndex]) {
                    self.state.allHotelAssignments[hotelBlockIndex].roomConfigurations.push({
                        persons: [],
                        category: null,
                        type: null,
                        element: $newRoomField
                    });
                }
                this.updateRoomAssignmentIcons($currentHotelBlock);
                this.populateAllPersonDropdowns();
                this.updateSummaryDisplay();
            },

            removeRoomSelection: function($triggerElement) {
                const self = BookingFormManager;
                const $currentHotelBlock = $triggerElement.closest('.hotel-block');
                const hotelBlockIndex = self.elements.$hotelBlocksContainer.find('.hotel-block').index(
                    $currentHotelBlock);
                const $roomsContainerForThisHotel = $currentHotelBlock.find('.fields-container');
                const $roomFieldToRemove = $triggerElement.closest('.field-group');
                const roomIndexToRemove = $roomsContainerForThisHotel.find('.field-group').index(
                    $roomFieldToRemove);

                if (roomIndexToRemove !== -1 && self.state.allHotelAssignments[hotelBlockIndex] &&
                    $roomsContainerForThisHotel.find('.field-group').length > 1) {
                    $roomFieldToRemove.remove();
                    self.state.allHotelAssignments[hotelBlockIndex].roomConfigurations.splice(roomIndexToRemove,
                        1);

                    $roomsContainerForThisHotel.find('.field-group').each(function(newRoomIndex) {
                        self.state.allHotelAssignments[hotelBlockIndex].roomConfigurations[newRoomIndex]
                            .element = $(this);
                        $(this).find('.hotel-manual-name-input').attr('name',
                            `hotel_manual_name[${hotelBlockIndex}][${newRoomIndex}]`);
                        $(this).find('.hotel-room-category-select').attr('name',
                            `hotel_room_category[${hotelBlockIndex}][${newRoomIndex}]`);
                        $(this).find('.hotel-room-type-select').attr('name',
                            `hotel_room_type[${hotelBlockIndex}][${newRoomIndex}]`);
                        $(this).find('.userListContainer input[type="checkbox"]').attr('name',
                            `hotel_room_persons[${hotelBlockIndex}][${newRoomIndex}][]`);
                    });
                }
                this.updateRoomAssignmentIcons($currentHotelBlock);
                this.populateAllPersonDropdowns();
                this.updateSummaryDisplay();
            },

            handleRoomDetailsChange: function($changedElement) {
                const self = BookingFormManager;
                const $currentHotelBlock = $changedElement.closest('.hotel-block');
                const hotelBlockIndex = self.elements.$hotelBlocksContainer.find('.hotel-block').index(
                    $currentHotelBlock);
                const $roomField = $changedElement.closest('.field-group');
                const roomIndex = $currentHotelBlock.find('.fields-container .field-group').index($roomField);

                if (hotelBlockIndex === -1 || roomIndex === -1) return;
                this.ensureHotelAssignmentExists(hotelBlockIndex, roomIndex, $roomField);

                const selectedPersons = [];
                $roomField.find('input[type="checkbox"][name^="hotel_room_persons"]:checked').each(function() {
                    selectedPersons.push({
                        id: $(this).val(),
                        name: $(this).data('person-name') || $(this).closest('li').find('label')
                            .text().trim()
                    });
                });
                self.state.allHotelAssignments[hotelBlockIndex].roomConfigurations[roomIndex].persons =
                    selectedPersons;
                $roomField.find('.hotel-room-person-dropdown-btn span').first().text(selectedPersons.length >
                    0 ? selectedPersons.map(p => p.name).join(', ') : 'Select');

                this.populateAllPersonDropdowns();
                this.updateSummaryDisplay();
            },

            handleCategoryChange: function($selectElement) {
                const self = BookingFormManager;
                const $currentHotelBlock = $selectElement.closest('.hotel-block');
                const hotelBlockIndex = self.elements.$hotelBlocksContainer.find('.hotel-block').index(
                    $currentHotelBlock);
                const $roomField = $selectElement.closest('.field-group');
                const roomIndex = $currentHotelBlock.find('.fields-container .field-group').index($roomField);
                const selectedCategoryId = $selectElement.val();
                const selectedCategoryName = $selectElement.find('option:selected').text();
                const $roomTypeSelect = $roomField.find('.hotel-room-type-select');

                if (hotelBlockIndex === -1 || roomIndex === -1) return;
                this.ensureHotelAssignmentExists(hotelBlockIndex, roomIndex, $roomField);

                self.state.allHotelAssignments[hotelBlockIndex].roomConfigurations[roomIndex].category =
                    selectedCategoryId ? {
                        id: selectedCategoryId,
                        name: selectedCategoryName
                    } : null;
                self.state.allHotelAssignments[hotelBlockIndex].roomConfigurations[roomIndex].type = null;
                $roomTypeSelect.html('<option value="">Select Room Type</option>').prop('disabled', true);
                this.updateSummaryDisplay();

                if (!selectedCategoryId || !self.state.allHotelAssignments[hotelBlockIndex].hotelId) return;

                $.ajax({
                    url: self.config.getDataUrl,
                    type: 'GET',
                    dataType: 'json',
                    data: {
                        type: 'getRoomTypes',
                        hotelId: self.state.allHotelAssignments[hotelBlockIndex].hotelId,
                        category_ids: selectedCategoryId
                    },
                    beforeSend: () => $roomTypeSelect.html('<option value="">Loading types...</option>')
                        .prop('disabled', true),
                    success: function(typeResponse) {
                        let typeOptions = '<option value="">Select Room Type</option>';
                        const types = (typeResponse.success && typeResponse.room_types &&
                                typeResponse.room_types.length > 0) ? typeResponse.room_types :
                            (typeResponse.success && typeResponse.grouped_types && typeResponse
                                .grouped_types.length > 0 && typeResponse.grouped_types[0].types) ?
                            typeResponse.grouped_types[0].types : [];

                        if (types.length > 0) {
                            types.forEach(type => typeOptions +=
                                `<option value="${type.encrypted_id}">${type.name}</option>`);
                            $roomTypeSelect.prop('disabled', false);
                        } else {
                            typeOptions +=
                                '<option value="" disabled>No bed types available</option>';
                            $roomTypeSelect.prop('disabled', true);
                        }
                        $roomTypeSelect.html(typeOptions);
                    },
                    error: () => $roomTypeSelect.html('<option value="">Error loading types</option>')
                        .prop('disabled', true),
                    complete: function() {

                        const hotelAssignment = self.state.allHotelAssignments[hotelBlockIndex];
                        const currentRoomConfig = hotelAssignment?.roomConfigurations?.[roomIndex];

                        if (currentRoomConfig && currentRoomConfig._initialTypeId) {
                            const typeIdToSet = currentRoomConfig._initialTypeId;
                            /*-- COMMENTED OUT: Draft cleanup
                            delete currentRoomConfig._initialTypeId;
                            --*/
                            $roomTypeSelect.val(typeIdToSet).trigger('change');
                        }
                    }
                });
            },


            handleTypeChange: function($selectElement) {
                const self = BookingFormManager;
                const $currentHotelBlock = $selectElement.closest('.hotel-block');
                const $currentRoomField = $selectElement.closest('.field-group');
                const hotelBlockIndex = self.elements.$hotelBlocksContainer.find('.hotel-block').index(
                    $currentHotelBlock);
                const roomIndex = $currentHotelBlock.find('.fields-container .field-group').index(
                    $currentRoomField);
                const selectedTypeId = $selectElement.val();
                const selectedTypeName = $selectElement.find('option:selected').text();

                if (hotelBlockIndex === -1 || roomIndex === -1) return;
                this.ensureHotelAssignmentExists(hotelBlockIndex, roomIndex, $currentRoomField);

                if (self.state.allHotelAssignments[hotelBlockIndex] && self.state.allHotelAssignments[
                        hotelBlockIndex].roomConfigurations[roomIndex]) {
                    self.state.allHotelAssignments[hotelBlockIndex].roomConfigurations[roomIndex].type =
                        selectedTypeId ? {
                            id: selectedTypeId,
                            name: selectedTypeName
                        } : null;
                }
                this.updateSummaryDisplay();
            },

            addBlock: function() {
                const self = BookingFormManager;
                const $lastHotelBlock = self.elements.$hotelBlocksContainer.find('.hotel-block').last();
                const $newHotelBlock = $lastHotelBlock.clone(true, true);
                const newHotelBlockIndex = self.elements.$hotelBlocksContainer.find('.hotel-block').length;

                // 1. Replace old auto-populate class in the <span> wrapper
                const $span = $newHotelBlock.find('span[class^="bookingHotelAutoPopulate-"]');
                const oldClass = $span.attr('class');
                const newClass = `bookingHotelAutoPopulate-${newHotelBlockIndex}`;
                $span.removeClass(oldClass).addClass(newClass);

                // 2. Update all <option data-display-class-info="bookingHotelAutoPopulate-*">
                $newHotelBlock.find('option[data-display-class-info]').each(function() {
                    const oldVal = $(this).attr('data-display-class-info');
                    if (oldVal && oldVal.startsWith('bookingHotelAutoPopulate-')) {
                        $(this).attr('data-display-class-info', newClass);
                    }
                });

                // 3. Update dropdown `id` and `aria-labelledby` if needed
                $newHotelBlock.find('[id^="hotel_"][id$="_room_0_person_dropdown"]').each(function() {
                    const newId = `hotel_${newHotelBlockIndex}_room_0_person_dropdown`;
                    $(this).attr('id', newId);
                    $(this).attr('aria-labelledby', newId);
                });

                $newHotelBlock.find('.booking-hotel-id-select').val('');
                $newHotelBlock.find('.fields-container').empty();
                $newHotelBlock.find('input[type="date"], input[type="text"]:not([readonly]), textarea').val('');
                $newHotelBlock.find('.hotel-notes-container').html(
                    `<div class="row hotel-note-field d-flex align-items-center">
                            <div class="col-12 col-sm-11 mt-3 mt-sm-0 text-start">
                                <label>Notes</label>
                                <textarea class="multisteps-form__input form-control mb-3" name="hotel_specific_notes[${newHotelBlockIndex}][]" type="text" placeholder="Add Notes"></textarea>
                            </div>
                            <div class="col-12 col-sm-1 mt-3 mt-sm-0 text-start d-flex align-items-center">
                                <img src="${self.config.assetBaseUrl}portal/assets/images/add-circle-green-icon.png" alt="Add Note" class="add-hotel-note-field" style="cursor: pointer; width: 24px;" />
                            </div>
                        </div>`);
                $newHotelBlock.find('.hotel-summary-section').hide().find('.hotel-summary-display').empty();

                $newHotelBlock.find('.booking-hotel-id-select').attr('name',
                    `booking_hotel_id[${newHotelBlockIndex}]`);
                $newHotelBlock.find('input[name^="hotel_check_in_date"]').attr('name',
                    `hotel_check_in_date[${newHotelBlockIndex}]`);
                $newHotelBlock.find('input[name^="hotel_check_out_date"]').attr('name',
                    `hotel_check_out_date[${newHotelBlockIndex}]`);
                $newHotelBlock.find('input[name^="hotel_extra_charges["]').attr('name',
                    `hotel_extra_charges[${newHotelBlockIndex}]`);
                $newHotelBlock.find('input[name^="hotel_special_discount["]').attr('name',
                    `hotel_special_discount[${newHotelBlockIndex}]`);
                $newHotelBlock.find('input[name^="hotel_extra_charges_comments["]').attr('name',
                    `hotel_extra_charges_comments[${newHotelBlockIndex}]`);
                $newHotelBlock.find('input[name^="hotel_special_discount_comments["]').attr('name',
                    `hotel_special_discount_comments[${newHotelBlockIndex}]`);

                // Update hotel number badge and title
                $newHotelBlock.find('.hotel-number-badge').text(newHotelBlockIndex + 1);
                $newHotelBlock.find('.hotel-block-header h6').text(`Hotel ${newHotelBlockIndex + 1}`);
                $newHotelBlock.attr('data-hotel-block-index', newHotelBlockIndex);

                self.elements.$hotelBlocksContainer.append($newHotelBlock);
                const newAssignment = this.createNewAssignmentObject();
                newAssignment.element = $newHotelBlock;
                self.state.allHotelAssignments.push(newAssignment);
                this.resetAndPopulateRoomsForHotelBlock($newHotelBlock, newHotelBlockIndex);
                this.updateBlockRemoveIcons();
                this.populateAllPersonDropdowns();

                // Scroll to the newly added hotel block
                setTimeout(() => {
                    const element = $newHotelBlock[0];
                    if (element) {
                        element.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start',
                            inline: 'nearest'
                        });

                        // Alternative scroll method if scrollIntoView doesn't work
                        const offsetTop = $(element).offset().top - 100; // 100px offset from top
                        $('html, body').animate({
                            scrollTop: offsetTop
                        }, 500);
                    }
                }, 200);
            },

            removeBlock: function($blockToRemove) {
                const self = BookingFormManager;
                const hotelBlockIndexToRemove = self.elements.$hotelBlocksContainer.find('.hotel-block').index(
                    $blockToRemove);

                if (hotelBlockIndexToRemove !== -1 && self.elements.$hotelBlocksContainer.find('.hotel-block')
                    .length > 1) {
                    $blockToRemove.remove();
                    self.state.allHotelAssignments.splice(hotelBlockIndexToRemove, 1);

                    self.elements.$hotelBlocksContainer.find('.hotel-block').each(function(idx) {
                        const $block = $(this);
                        $block.find('.booking-hotel-id-select').attr('name',
                            `booking_hotel_id[${idx}]`);
                        $block.find('input[name^="hotel_check_in_date"]').attr('name',
                            `hotel_check_in_date[${idx}]`);
                        $block.find('input[name^="hotel_check_out_date"]').attr('name',
                            `hotel_check_out_date[${idx}]`);
                        $block.find('input[name^="hotel_extra_charges["]').attr('name',
                            `hotel_extra_charges[${idx}]`);
                        $block.find('input[name^="hotel_special_discount["]').attr('name',
                            `hotel_special_discount[${idx}]`);
                        $block.find('input[name^="hotel_extra_charges_comments["]').attr('name',
                            `hotel_extra_charges_comments[${idx}]`);
                        $block.find('input[name^="hotel_special_discount_comments["]').attr('name',
                            `hotel_special_discount_comments[${idx}]`);

                        $block.find('.fields-container .field-group').each(function(roomIdx) {
                            $(this).find('.hotel-manual-name-input').attr('name',
                                `hotel_manual_name[${idx}][${roomIdx}]`);
                            $(this).find('.hotel-room-category-select').attr('name',
                                `hotel_room_category[${idx}][${roomIdx}]`);
                            $(this).find('.hotel-room-type-select').attr('name',
                                `hotel_room_type[${idx}][${roomIdx}]`);
                            $(this).find('.userListContainer input[type="checkbox"]').attr(
                                'name', `hotel_room_persons[${idx}][${roomIdx}][]`);
                        });
                        $block.find('.hotel-notes-container .hotel-note-field textarea').attr('name',
                            `hotel_specific_notes[${idx}][]`);
                    });
                    this.updateBlockRemoveIcons();
                    this.populateAllPersonDropdowns();
                    this.updateSummaryDisplay();
                }
            },

            addNoteField: function($triggerElement) {
                const self = BookingFormManager;
                const $currentHotelBlock = $triggerElement.closest('.hotel-block');
                const hotelBlockIndex = self.elements.$hotelBlocksContainer.find('.hotel-block').index(
                    $currentHotelBlock);
                const $notesContainer = $triggerElement.closest('.hotel-notes-container');
                const newNoteFieldHtml = `
                        <div class="row hotel-note-field d-flex align-items-center mt-2">
                            <div class="col-12 col-sm-11 mt-3 mt-sm-0 text-start">
                                <textarea class="multisteps-form__input form-control mb-3" name="hotel_specific_notes[${hotelBlockIndex}][]" type="text" placeholder="Add Notes"></textarea>
                            </div>
                            <div class="col-12 col-sm-1 mt-3 mt-sm-0 text-start d-flex align-items-center">
                                <img src="${self.config.assetBaseUrl}portal/assets/images/subtract-circle-icon.png" alt="Remove Note" class="remove-hotel-note-field" style="cursor: pointer; width: 24px;" />
                            </div>
                        </div>`;
                $notesContainer.append(newNoteFieldHtml);
            },

            removeNoteField: function($fieldToRemove) {
                $fieldToRemove.remove();
            },

            removeSummaryItem: function(hotelIndex, roomIndex) {
                const self = BookingFormManager;
                if (self.state.allHotelAssignments[hotelIndex] && self.state.allHotelAssignments[hotelIndex]
                    .roomConfigurations[roomIndex]) {
                    const roomConfig = self.state.allHotelAssignments[hotelIndex].roomConfigurations[roomIndex];
                    const $roomElement = $(roomConfig.element);

                    roomConfig.persons = [];
                    roomConfig.category = null;
                    roomConfig.type = null;

                    if ($roomElement && $roomElement.length) {
                        $roomElement.find('input[type="checkbox"][name^="hotel_room_persons"]').prop('checked',
                            false);
                        $roomElement.find('.hotel-room-person-dropdown-btn span').first().text('Select');
                        $roomElement.find('.hotel-room-category-select').val('');
                        $roomElement.find('.hotel-room-type-select').html(
                            '<option value="">Select Room Type</option>').val('').prop('disabled', true);
                    }
                    this.populateAllPersonDropdowns();
                    this.updateSummaryDisplay();
                }
            },

            ensureHotelAssignmentExists: function(hotelBlockIndex, roomIndex, $roomFieldElement) {
                const self = BookingFormManager;
                if (!self.state.allHotelAssignments[hotelBlockIndex]) {
                    self.state.allHotelAssignments[hotelBlockIndex] = this.createNewAssignmentObject();
                    self.state.allHotelAssignments[hotelBlockIndex].element = $roomFieldElement.closest(
                        '.hotel-block');
                }
                if (!self.state.allHotelAssignments[hotelBlockIndex].roomConfigurations) {
                    self.state.allHotelAssignments[hotelBlockIndex].roomConfigurations = [];
                }
                if (!self.state.allHotelAssignments[hotelBlockIndex].roomConfigurations[roomIndex]) {
                    self.state.allHotelAssignments[hotelBlockIndex].roomConfigurations[roomIndex] = {
                        persons: [],
                        category: null,
                        type: null,
                        element: $roomFieldElement
                    };
                }
            }
        },

        serviceManagement: {
            state: {
                serviceAssignments: [],
            },
            elements: {},
            init: function() {
                const self = BookingFormManager;
                // Ensure $serviceBlocksContainer exists
                if (!self.elements || !self.elements.$serviceBlocksContainer || self.elements
                    .$serviceBlocksContainer.length === 0) {
                    console.warn(
                        'Service blocks container not found. Ensure .services-block-container exists in the DOM.'
                    );
                    return; // Exit early to avoid errors
                }

                // Populate participants for all service blocks if needed (handles create mode)
                self.elements.$serviceBlocksContainer.find('.trip-item').each(function(index) {
                    const $serviceBlock = $(this);
                    const $participantsWrapper = $serviceBlock.find(
                        '.service-participants-container .d-flex');
                    if ($participantsWrapper.children().length ===
                        0) { // Only populate if empty (create mode)
                        let participantsHtml = '';
                        const numPersons = self.state.currentBookingPersons ? self.state
                            .currentBookingPersons.length : 0;
                        // Update number of persons input to match
                        $serviceBlock.find(`input[name="service_number_of_person[${index}]"]`).val(
                            numPersons);
                        if (numPersons > 0) {
                            self.state.currentBookingPersons.forEach(function(person, personKey) {
                                const checkboxId = `serviceParticipant_${index}_${personKey}`;
                                // Match exact Blade structure: name="service_participant_ids[index][]", encrypted ID, checked by default
                                participantsHtml += `
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="service_participant_ids[${index}][]" id="${checkboxId}" value="${person.id}" checked />
                                    <label class="form-check-label" for="${checkboxId}">${person.person_name}</label>
                                </div>`;
                            });
                        } else {
                            participantsHtml =
                                '<p class="text-muted small">No participants defined in Step 2.</p>';
                        }
                        $participantsWrapper.html(participantsHtml);
                    }
                });
                /*-- COMMENTED OUT: Service auto-initialization - Client wants clean form
                const self = BookingFormManager;
                const thisServiceManager = BookingFormManager.serviceManagement;
                self.elements.$serviceBlocksContainer.find('.trip-item').each(function(index) {
                    const $serviceBlock = $(this);
                    const $serviceSelect = $serviceBlock.find('.booking-service-id-select');
                    if ($serviceSelect.val()) {
                        thisServiceManager.handleServiceSelection($serviceSelect);
                    }

                    const $serviceNotesContainer = $serviceBlock.find('.service-notes-container');
                    if ($serviceNotesContainer.length) {
                --*/
                // Skip service auto-initialization for clean form
                /*-- REST OF SERVICE INIT COMMENTED OUT
                        thisServiceManager.updateServiceNoteAddIconVisibility($serviceNotesContainer);
                    }

                    const $providerNotesContainer = $serviceBlock.find('.service-provider-notes-container');
                    if ($providerNotesContainer.length) {
                        thisServiceManager.updateServiceProviderNoteAddIconVisibility($providerNotesContainer);
                    }
                });
                thisServiceManager.updateServiceBlockActionIcons();
                --*/
            },


            addServiceNoteField: function($triggerElement) {
                const BFM = BookingFormManager;
                const $serviceBlock = $triggerElement.closest('.trip-item');
                const $notesContainer = $serviceBlock.find('.service-notes-container');
                if (!$notesContainer.length) {
                    console.error("Service notes container not found for trigger:", $triggerElement);
                    return;
                }

                const serviceBlockIndex = $serviceBlock.index();

                const newNoteFieldHtml = `
                        <div class="row service-note-field d-flex align-items-center mt-2">
                            <div class="col-12 col-sm-11 mt-4 mt-sm-0 text-start">
                                <textarea class="multisteps-form_ form-control mb-3" name="service_general_notes[${serviceBlockIndex}][]" type="text" placeholder="Add Notes"></textarea>
                            </div>
                            <div class="col-12 col-sm-1 mt-4 mt-sm-0 text-start service-note-icons">
                                {{-- Icons will be managed by updateServiceNoteAddIconVisibility --}}
                            </div>
                        </div>`;
                $notesContainer.append(newNoteFieldHtml);
                this.updateServiceNoteAddIconVisibility($notesContainer);
            },

            removeServiceNoteField: function($fieldToRemove) {
                const $notesContainer = $fieldToRemove.closest('.service-notes-container');
                if ($notesContainer.find('.service-note-field').length > 1 || $fieldToRemove.find(
                        '.remove-service-note-field').length > 0) {
                    $fieldToRemove.remove();
                    this.updateServiceNoteAddIconVisibility($notesContainer);
                }
            },

            updateServiceNoteAddIconVisibility: function($container) {
                const BFM = BookingFormManager;
                const $notesContainers = $container ? $container : BFM.elements.$serviceBlocksContainer.find(
                    '.trip-item .service-notes-container');

                $notesContainers.each(function() {
                    const $currentContainer = $(this);
                    const $noteFields = $currentContainer.find('.service-note-field');
                    const serviceBlockIndex = $currentContainer.closest('.trip-item').index();
                    $noteFields.each(function(index) {
                        const $field = $(this);
                        $field.find('textarea').attr('name',
                            `service_general_notes[${serviceBlockIndex}][]`);
                        const $iconColumn = $field.find('.service-note-icons');
                        $iconColumn.empty();
                        if (index === 0) {
                            $iconColumn.append(
                                `<img src="${BFM.config.assetBaseUrl}portal/assets/images/add-circle.png" alt="Add Note" class="add-service-note-trigger" style="cursor: pointer; margin-top: 10px; width: 24px;" />`
                            );
                            if ($noteFields.length > 1) {
                                $iconColumn.append(
                                    `<img src="${BFM.config.assetBaseUrl}portal/assets/images/subtract-circle-icon.png" alt="Remove Note" class="remove-service-note-field" style="cursor: pointer; margin-top: 10px; width: 24px; margin-left: 5px;" />`
                                );
                            }
                        } else {
                            $iconColumn.append(
                                `<img src="${BFM.config.assetBaseUrl}portal/assets/images/subtract-circle-icon.png" alt="Remove Note" class="remove-service-note-field" style="cursor: pointer; margin-top: 10px; width: 24px;" />`
                            );
                        }
                    });
                });
            },

            addServiceProviderNoteField: function($triggerElement) {
                const BFM = BookingFormManager;
                const $serviceBlock = $triggerElement.closest('.trip-item');
                const $notesContainer = $serviceBlock.find('.service-provider-notes-container');
                if (!$notesContainer.length) {
                    console.error("Service provider notes container not found for trigger:", $triggerElement);
                    return;
                }
                const serviceBlockIndex = $serviceBlock.index();

                const newNoteFieldHtml = `
                        <div class="row service-provider-note-field d-flex align-items-center mt-2">
                            <div class="col-12 col-sm-11 mt-4 mt-sm-0 text-start">
                                <textarea class="multisteps-form_ form-control mb-3" name="service_provider_notes_specific[${serviceBlockIndex}][]" type="text" placeholder="Add Service Provider Notes"></textarea>
                            </div>
                            <div class="col-12 col-sm-1 mt-4 mt-sm-0 text-start service-provider-note-icons">
                                {{-- Icons will be managed by updateServiceProviderNoteAddIconVisibility --}}
                            </div>
                        </div>`;
                $notesContainer.append(newNoteFieldHtml);
                this.updateServiceProviderNoteAddIconVisibility($notesContainer);
            },

            removeServiceProviderNoteField: function($fieldToRemove) {
                const $notesContainer = $fieldToRemove.closest('.service-provider-notes-container');
                if ($notesContainer.find('.service-provider-note-field').length > 1 || $fieldToRemove.find(
                        '.remove-service-provider-note-field').length > 0) {
                    $fieldToRemove.remove();
                    this.updateServiceProviderNoteAddIconVisibility($notesContainer);
                }
            },

            updateServiceProviderNoteAddIconVisibility: function($container) {
                const BFM = BookingFormManager;
                const $notesContainers = $container ? $container : BFM.elements.$serviceBlocksContainer.find(
                    '.trip-item .service-provider-notes-container');
                $notesContainers.each(function() {
                    const $currentContainer = $(this);
                    const $noteFields = $currentContainer.find('.service-provider-note-field');
                    const serviceBlockIndex = $currentContainer.closest('.trip-item').index();
                    $noteFields.each(function(index) {
                        const $field = $(this);
                        $field.find('textarea').attr('name',
                            `service_provider_notes_specific[${serviceBlockIndex}][]`
                        ); // Ensure name is correct
                        const $iconColumn = $field.find('.service-provider-note-icons');
                        $iconColumn.empty();
                        if (index === 0) {
                            $iconColumn.append(
                                `<img src="${BFM.config.assetBaseUrl}portal/assets/images/add-circle.png" alt="Add Provider Note" class="add-service-provider-note-trigger" style="cursor: pointer; margin-top: 10px; width: 24px;" />`
                            );
                            if ($noteFields.length > 1) {
                                $iconColumn.append(
                                    `<img src="${BFM.config.assetBaseUrl}portal/assets/images/subtract-circle-icon.png" alt="Remove Provider Note" class="remove-service-provider-note-field" style="cursor: pointer; margin-top: 10px; width: 24px; margin-left: 5px;" />`
                                );
                            }
                        } else {
                            $iconColumn.append(
                                `<img src="${BFM.config.assetBaseUrl}portal/assets/images/subtract-circle-icon.png" alt="Remove Provider Note" class="remove-service-provider-note-field" style="cursor: pointer; margin-top: 10px; width: 24px;" />`
                            );
                        }
                    });
                });
            },

            addServiceBlock: function() {
                const BFM = BookingFormManager;
                const $container = BFM.elements.$serviceBlocksContainer;
                let $templateBlock = $container.find('.trip-item:first');



                const $newServiceBlock = $templateBlock.clone(true, true); // Clone with data and events
                const newBlockIndex = $container.find('.trip-item').length;

                $newServiceBlock.find('input, select, textarea').each(function() {
                    const $input = $(this);
                    let name = $input.attr('name');
                    let id = $input.attr('id');

                    if (name) {
                        $input.attr('name', name.replace(/\[\d+\]/, `[${newBlockIndex}]`));
                    }
                    if (id) {
                        const newId = id.replace(/_\d+_/, `_${newBlockIndex}_`);
                        $input.attr('id', newId);
                        $newServiceBlock.find(`label[for="${id}"]`).attr('for', newId);
                    }

                    if ($input.is(':checkbox') || $input.is(':radio')) {

                        } else if ($input.is('select')) {
                            if ($input.hasClass('booking-service-id-select') || $input.hasClass(
                                    'booking-service-supplier-id-select')) {
                                $input.val('');
                                if ($input.hasClass('booking-service-supplier-id-select')) {
                                    // Keep the supplier options from the template (don't clear them)
                                    $input.prop('disabled', false);
                                }
                            } else {
                                $input.find('option:first').prop('selected', true);
                            }
                    } else {
                        $input.val('');
                    }
                    $input.removeClass('is-invalid').next('.invalid-feedback').remove();
                });

                // Add CSS classes for conditional validation
                $newServiceBlock.find('input[name*="service_extra_charges"]').addClass('extra-charges-input');
                $newServiceBlock.find('input[name*="service_special_discount"]').addClass('special-discount-input');
                $newServiceBlock.find('input[name*="service_extra_charges_comments"]').addClass('extra-charges-comments-input');
                $newServiceBlock.find('input[name*="service_special_discount_comments"]').addClass('special-discount-comments-input');

                const $participantsContainer = $newServiceBlock.find('.service-participants-container');
                $participantsContainer.empty();
                let participantsHtml = '';
                if (BFM.state.currentBookingPersons && BFM.state.currentBookingPersons.length > 0) {
                    BFM.state.currentBookingPersons.forEach((person, personKey) => {
                        const personValue = person.id;
                        const checkboxId = `serviceParticipant_${newBlockIndex}_${personKey}`;
                        participantsHtml += `
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="service_participant_ids[${newBlockIndex}][]" id="${checkboxId}" value="${personValue}" checked />
                                    <label class="form-check-label" for="${checkboxId}">${person.person_name}</label>
                                </div>`;
                    });
                } else {
                    participantsHtml = '<p class="text-muted small">No participants defined in Step 2.</p>';
                }
                $participantsContainer.html(participantsHtml);

                const numPersons = (BFM.state.currentBookingPersons && BFM.state.currentBookingPersons.length >
                    0) ? BFM.state.currentBookingPersons.length : 0;
                $newServiceBlock.find(`input[name="service_number_of_person[${newBlockIndex}]"]`).val(
                    numPersons);

                const $serviceNotesContainer = $newServiceBlock.find('.service-notes-container');
                $serviceNotesContainer.html(
                    `<div class="row service-note-field d-flex align-items-center"><div class="col-12 col-sm-11 mt-4 mt-sm-0 text-start"><label>Notes</label><textarea class="multisteps-form_ form-control mb-3" name="service_general_notes[${newBlockIndex}][]" type="text" placeholder="Add Notes"></textarea></div><div class="col-12 col-sm-1 mt-4 mt-sm-0 text-start service-note-icons"></div></div>`
                );
                this.updateServiceNoteAddIconVisibility($serviceNotesContainer);

                const $providerNotesContainer = $newServiceBlock.find('.service-provider-notes-container');
                $providerNotesContainer.html(
                    `<div class="row service-provider-note-field d-flex align-items-center"><div class="col-12 col-sm-11 mt-4 mt-sm-0 text-start"><label>Service Provider Notes</label><textarea class="multisteps-form_ form-control mb-3" name="service_provider_notes_specific[${newBlockIndex}][]" type="text" placeholder="Add Service Provider Notes"></textarea></div><div class="col-12 col-sm-1 mt-4 mt-sm-0 text-start service-provider-note-icons"></div></div>`
                );
                this.updateServiceProviderNoteAddIconVisibility($providerNotesContainer);

                $container.append($newServiceBlock);
                this.updateServiceBlockActionIcons();
            },

            removeServiceBlock: function($blockToRemove) {
                const BFM = BookingFormManager;
                const $container = BFM.elements.$serviceBlocksContainer;
                if ($container.find('.trip-item').length <= 1) {
                    return;
                }
                $blockToRemove.remove();
                $container.find('.trip-item').each(function(newIndex) {
                    const $currentBlock = $(this);
                    $currentBlock.find('input, select, textarea').each(function() {
                        const $input = $(this);
                        let name = $input.attr('name');
                        if (name) $input.attr('name', name.replace(/\[\d+\]/, `[${newIndex}]`));
                    });
                    BFM.serviceManagement.updateServiceNoteAddIconVisibility($currentBlock.find(
                        '.service-notes-container'));
                    BFM.serviceManagement.updateServiceProviderNoteAddIconVisibility($currentBlock.find(
                        '.service-provider-notes-container'));
                });
                this.updateServiceBlockActionIcons();
            },

            updateServiceBlockActionIcons: function() {
                const BFM = BookingFormManager;
                const $blocks = BFM.elements.$serviceBlocksContainer.find('.trip-item');
                const totalBlocks = $blocks.length;

                $blocks.each(function(index) {
                    $(this).find('.add-service-block-trigger').toggle(index === totalBlocks - 1);
                    $(this).find('.remove-service-block-trigger').toggle(totalBlocks > 1);
                });
                if (totalBlocks === 1) {
                    $blocks.first().find('.remove-service-block-trigger').hide();
                }
            },
        },

        bindEvents: function() {
            const self = this;

            this.elements.$tourOperatorCheckbox.change(function() {
                self.elements.$tourOperatorField.toggle($(this).is(':checked'));
            });

            // Location cascading dropdowns
            this.elements.$nationalityDropdown.on('change', function() {
                const selectedCountryText = $(this).find('option:selected').text().trim();
                const selectedCountryId = $(this).val();

                if (selectedCountryId) {
                    self.elements.$locationContainer.show();

                    if (selectedCountryText === 'Brazil') {
                        $('#state-field').show();
                        $('#state').prop('required', true);
                        self.utils.loadStatesByCountry(selectedCountryId);
                    } else {
                        $('#state-field').hide();
                        $('#state').prop('required', false);
                        self.utils.loadCitiesByCountry(selectedCountryId);
                    }
                } else {
                    self.elements.$locationContainer.hide();
                    $('#state-field').hide();
                    self.elements.$stateDropdown.html('<option value="">Select State</option>').prop(
                        'disabled', true);
                    self.elements.$cityDropdown.html('<option value="">Select a city</option>').prop(
                        'disabled', true);
                }
            });

            this.elements.$stateDropdown.on('change', function() {
                self.utils.loadCitiesByState($(this).val());
            });


            this.elements.$form.on('click', '.save-booking-info', function(e) {
                e.preventDefault();
                const step = $(this).data('step');
                self.steps.saveData(step);
            });

            $(window).on('popstate', function(event) {
                const step = (event.originalEvent.state?.step) || 1;
                self.steps.show(step);
            });

            this.elements.$form.on('click', '.custom-dropdown .dropdown-menu', function(e) {
                e.stopPropagation();
            });

            $('#add-payment, #add-payment-text').on('click', function() {
                self.payment.addFields();
            });

            this.elements.$paymentContainer.on('click', '.remove-payment', function() {
                self.payment.removeFields($(this).closest('.payment-fields'));
            });

            this.elements.$bookingNotesContainer.on('click', '.add-booking-note-trigger', function() {
                self.roomingList.addNoteField();
            });
            this.elements.$bookingNotesContainer.on('click', '.remove-booking-note', function() {
                self.roomingList.removeNoteField($(this).closest('.booking-note-field'));
            });

            // Add Room Assignment button uses onclick="addDropdownField()" - no jQuery handler needed
            this.elements.$dropdownContainer.on('click', '.remove-dropdown-field', function() {
                self.roomingList.removeRoomField($(this).closest('.dropdown-field'));
            });
            this.elements.$dropdownContainer.on('change',
                'input[type="checkbox"][name^="room_persons"], select[name^="hotel_room_categories"], select[name^="room_types"]',
                function() {
                    self.roomingList.handleSelectionChange($(this));
                });

            this.elements.$roomingSummaryContainer.on('click', '.remove-room-summary', function() {
                self.roomingList.removeSummaryItem($(this).data('room-index'));
            });

            this.elements.$form.on('click', '.js-btn-prev', function() {
                const $currentStepPanel = $(this).closest('.multisteps-form__panel');
                let currentStepNumber = 0;
                const panelClasses = $currentStepPanel.attr('class').split(' ');
                for (const cls of panelClasses) {
                    if (cls.startsWith('step-')) {
                        currentStepNumber = parseInt(cls.substring(5));
                        break;
                    }
                }
                if (currentStepNumber > 1) self.steps.show(currentStepNumber - 1);
            });

            this.elements.$hotelBlocksContainer.on('change', '.booking-hotel-id-select', function() {
                self.hotelManagement.handleHotelSelection($(this));
            });
            this.elements.$hotelBlocksContainer.on('click', '.add-hotel-room-selection', function() {
                self.hotelManagement.addRoomSelection($(this));
            });
            this.elements.$hotelBlocksContainer.on('click', '.remove-hotel-room-selection', function() {
                self.hotelManagement.removeRoomSelection($(this));
            });
            this.elements.$hotelBlocksContainer.on('change',
                'input[type="checkbox"][name^="hotel_room_persons"], select[name^="hotel_room_category"]',
                function() {
                    self.hotelManagement.handleRoomDetailsChange($(this));
                });
            this.elements.$hotelBlocksContainer.on('change', '.hotel-room-category-select', function() {
                self.hotelManagement.handleCategoryChange($(this));
            });
            this.elements.$hotelBlocksContainer.on('change', '.hotel-room-type-select', function() {
                self.hotelManagement.handleTypeChange($(this));
            });
            this.elements.$hotelBlocksContainer.on('click', '.add-hotel-block-trigger', function() {
                self.hotelManagement.addBlock();
            });
            this.elements.$hotelBlocksContainer.on('click', '.remove-hotel-block', function() {
                self.hotelManagement.removeBlock($(this).closest('.hotel-block'));
            });
            this.elements.$hotelBlocksContainer.on('click', '.add-hotel-note-field', function() {
                self.hotelManagement.addNoteField($(this));
            });
            this.elements.$hotelBlocksContainer.on('click', '.remove-hotel-note-field', function() {
                self.hotelManagement.removeNoteField($(this).closest('.hotel-note-field'));
            });
            this.elements.$hotelBlocksContainer.on('click', '.remove-hotel-room-summary', function() {
                self.hotelManagement.removeSummaryItem($(this).data('hotel-index'), $(this).data(
                    'room-index'));
            });

            // New supplier → services → price flow
            this.elements.$serviceBlocksContainer.on('change', '.booking-service-supplier-id-select',
                function() {
                    const $this = $(this);
                    const supplierId = $this.val();
                    const $serviceBlock = $this.closest('.trip-item');
                    const $serviceSelect = $serviceBlock.find('.booking-service-id-select');
                    const $priceInput = $serviceBlock.find('input[name*="service_price"]');
                    const $timeInput = $serviceBlock.find('input[name*="service_time"]');

                    console.log('Supplier changed:', supplierId);

                    // Clear service and price fields
                    $serviceSelect.html('<option value="">Select</option>');
                    // also clear the custom dropdown
                    const existingDropdown = $serviceSelect.next('.dropdown-select');
                    if (existingDropdown.length > 0) {
                        existingDropdown.remove();
                    }
                    console.log('Service select cleared', $serviceSelect);
                    $priceInput.val('');
                    $timeInput.val('');

                    if (supplierId) {
                        // Fetch services for this supplier
                        fetchServicesForSupplier(supplierId, $serviceSelect);
                    }
                });

            this.elements.$serviceBlocksContainer.on('change', '.booking-service-id-select', function() {
                const $this = $(this);
                const serviceId = $this.val();
                const $serviceBlock = $this.closest('.trip-item');
                const supplierId = $serviceBlock.find('.booking-service-supplier-id-select').val();
                const $priceInput = $serviceBlock.find('input[name*="service_price"]');
                const $timeInput = $serviceBlock.find('input[name*="service_time"]');

                console.log('Service changed:', serviceId, 'Supplier:', supplierId);

                // Clear price and time
                $priceInput.val('');
                $timeInput.val('');

                if (serviceId && supplierId) {
                    // Fetch price and time for this service from this supplier
                    fetchServicePriceAndTime(supplierId, serviceId, $priceInput, $timeInput);
                }
            });

            this.elements.$serviceBlocksContainer.on('click', '.add-service-block-trigger', function() {
                self.serviceManagement.addServiceBlock();
            });
            this.elements.$serviceBlocksContainer.on('click', '.remove-service-block-trigger', function() {
                self.serviceManagement.removeServiceBlock($(this).closest('.trip-item'));
            });

            this.elements.$serviceBlocksContainer.on('click', '.add-service-note-trigger', function() {
                self.serviceManagement.addServiceNoteField($(this));
            });
            this.elements.$serviceBlocksContainer.on('click', '.remove-service-note-field', function() {
                self.serviceManagement.removeServiceNoteField($(this).closest('.service-note-field'));
            });
            this.elements.$serviceBlocksContainer.on('click', '.add-service-provider-note-trigger', function() {
                self.serviceManagement.addServiceProviderNoteField($(this));
            });
            this.elements.$serviceBlocksContainer.on('click', '.remove-service-provider-note-field',
                function() {
                    self.serviceManagement.removeServiceProviderNoteField($(this).closest(
                        '.service-provider-note-field'));
                });
        }
    };

    // Helper functions for supplier → services → price flow
    function fetchServicesForSupplier(supplierId, serviceSelect) {
        console.log('Fetching services for supplier:', supplierId);
        $.ajax({
            url: `/admin/bookings/api/suppliers/${supplierId}/services`,
            method: 'GET',
            success: function(response) {
                console.log('Services response:', response);
                if (response.success) {
                    // Clear existing options except the first one
                    serviceSelect.find('option:not(:first)').remove();

                    // Add new service options
                    response.services.forEach(function(service) {
                        serviceSelect.append(
                            `<option data-service-name="${service.name}" data-internal-id="${service.internal_id}" data-display-text="${service.name} : ${service.internal_id}" value="${service.id}">${service.name}: ${service.internal_id}</option>`
                        );
                    });
                    console.log('Services loaded:', response.services.length);
                    create_custom_dropdowns();
                } else {
                    console.error('Error fetching services:', response.message);
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX error fetching services:', error, xhr.responseText);
            }
        });
    }

    function fetchServicePriceAndTime(supplierId, serviceId, priceInput, timeInput) {
        console.log('Fetching price/time for service:', serviceId, 'from supplier:', supplierId);
        $.ajax({
            url: `/admin/bookings/api/suppliers/${supplierId}/services/${serviceId}/price`,
            method: 'GET',
            success: function(response) {
                console.log('Price/time response:', response);
                if (response.success) {
                    // Populate price field
                    if (response.price) {
                        priceInput.val(response.price);
                        console.log('Price set to:', response.price);
                    }

                    // Populate time field with start_time
                    if (response.start_time) {
                        timeInput.val(response.start_time);
                        console.log('Time set to:', response.start_time);
                    }
                } else {
                    console.error('Error fetching service details:', response.message);
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX error fetching service details:', error, xhr.responseText);
            }
        });
    }

    $(document).ready(function() {
        BookingFormManager.init();
        // Expose global functions for onclick handlers
        window.addBookingNoteField = BookingFormManager.roomingList.addNoteField.bind(BookingFormManager
            .roomingList);
        window.addDropdownField = BookingFormManager.roomingList.addRoomField.bind(BookingFormManager
            .roomingList);

        // Toggle dropdown function for tour operator checkbox
        window.toggleDropdown = function(checkbox) {
            const tourOperatorField = document.getElementById('tour-operator-field');
            if (checkbox.checked) {
                tourOperatorField.style.display = 'block';
            } else {
                tourOperatorField.style.display = 'none';
            }
        };

        // window.addServiceNoteField = function(triggerElement) {
        //     BookingFormManager.serviceManagement.addServiceNoteField($(triggerElement));
        // };
        // window.addServiceProviderNoteField = function(triggerElement) {
        //     BookingFormManager.serviceManagement.addServiceProviderNoteField($(triggerElement));
        // };

        // Dynamic location logic for booking user info - handled by existing system

        $('#state').on('change', function() {
            const stateId = $(this).val();
            if (stateId) {
                loadCitiesByState(stateId);
            } else {
                $('#city_id').empty().append('<option value="">Select a city</option>').prop('disabled',
                    true);
            }
        });

        // Helper functions removed - using existing BookingFormManager system
    });

    $(document).ready(function() {
        create_custom_dropdowns();
    });

    // Create custom dropdowns for service fields
    function create_custom_dropdowns() {
        $('.service-select').each(function(i, select) {
            if (!$(this).next().hasClass('dropdown-select')) {
                $(this).after(
                    '<div class="dropdown-select wide form-select" tabindex="0"><span class="current"></span><div class="list"><ul></ul></div></div>'
                );
                var dropdown = $(this).next();
                var options = $(select).find('option');
                var selected = $(this).find('option:selected');
                dropdown.find('.current').html(selected.data('display-text') || selected.text());

                // Sort options alphabetically, excluding the placeholder
                var sortedOptions = options.slice(1).toArray().sort(function(a, b) {
                    return $(a).text().localeCompare($(b).text());
                });

                // Add placeholder option first
                if (options.eq(0).val() === '') {
                    dropdown.find('ul').append('<li class="option ' + (options.eq(0).is(':selected') ?
                        'selected' : '') + '" data-value="" data-display-text="">Select Service</li>');
                }

                // Add sorted options
                sortedOptions.forEach(function(o) {
                    var display = $(o).data('display-text') || $(o).text();
                    dropdown.find('ul').append('<li class="option ' + ($(o).is(':selected') ?
                            'selected' : '') + '" data-value="' + $(o).val() +
                        '" data-display-text="' + display + '">' + display + '</li>');
                });

                // Add search box
                dropdown.find('ul').before(
                    '<div class="dd-search"><input class="dd-searchbox" autocomplete="off" type="text" placeholder="Search services..."></div>'
                );
            }
        });
    }

    // Filter function for search
    function filter(dropdown, input) {
        var valThis = input.val().toLowerCase().trim();
        dropdown.find('ul > li').each(function() {
            var text = $(this).text().toLowerCase();
            $(this).toggle(text.indexOf(valThis) > -1);
        });
    }

    // Event listeners

    // Open/close dropdown
    $(document).on('click', '.dropdown-select', function(event) {
        if ($(event.target).hasClass('dd-searchbox')) {
            return;
        }
        $('.dropdown-select').not($(this)).removeClass('open');
        $(this).toggleClass('open');
        if ($(this).hasClass('open')) {
            $(this).find('.option').attr('tabindex', 0);
            $(this).find('.selected').focus();
            $(this).find('.dd-searchbox').focus();
        } else {
            $(this).find('.option').removeAttr('tabindex');
            $(this).focus();
        }
    });

    // Close when clicking outside
    $(document).on('click', function(event) {
        if ($(event.target).closest('.dropdown-select').length === 0) {
            $('.dropdown-select').removeClass('open');
            $('.dropdown-select .option').removeAttr('tabindex');
        }
    });

    // Search input
    $(document).on('input', '.dd-searchbox', function() {
        var dropdown = $(this).closest('.dropdown-select');
        filter(dropdown, $(this));
    });

    // Option click
    $(document).on('click', '.dropdown-select .option', function(event) {
        var dropdown = $(this).closest('.dropdown-select');
        dropdown.find('.list .selected').removeClass('selected');
        $(this).addClass('selected');
        var text = $(this).data('display-text') || $(this).text();
        dropdown.find('.current').text(text);
        dropdown.prev('.service-select').val($(this).data('value')).trigger('change');
        dropdown.removeClass('open');
    });

    // Keyboard events
    $(document).on('keydown', '.dropdown-select', function(event) {
        var dropdown = $(this);
        var focused_option = $(dropdown.find('.list .option:focus')[0] || dropdown.find(
            '.list .option.selected')[0]);

        if (event.keyCode == 13) { // Enter
            if (dropdown.hasClass('open')) {
                focused_option.trigger('click');
            } else {
                dropdown.trigger('click');
            }
            return false;
        } else if (event.keyCode == 40) { // Down
            if (!dropdown.hasClass('open')) {
                dropdown.trigger('click');
            } else {
                focused_option.nextAll(':visible').first().focus();
            }
            return false;
        } else if (event.keyCode == 38) { // Up
            if (!dropdown.hasClass('open')) {
                dropdown.trigger('click');
            } else {
                focused_option.prevAll(':visible').first().focus();
            }
            return false;
        } else if (event.keyCode == 27) { // Esc
            if (dropdown.hasClass('open')) {
                dropdown.trigger('click');
            }
            return false;
        }
    });

    // Step 5 data collection function
    window.collectStep5Data = function() {
        const hotels = [];
        const hotelBlocks = document.querySelectorAll('.hotel-block');
        
        hotelBlocks.forEach((hotelBlock, hotelIndex) => {
            const hotelId = hotelBlock.querySelector('.booking-hotel-id-select')?.value;
            const checkInDate = hotelBlock.querySelector('input[name*="hotel_check_in_date"]')?.value;
            const checkOutDate = hotelBlock.querySelector('input[name*="hotel_check_out_date"]')?.value;
            
            // Collect hotel-specific room configurations
            const roomConfigurations = [];
            const roomFields = hotelBlock.querySelectorAll('.room-configuration-section .dropdown-field');
            
            roomFields.forEach((roomField, roomIndex) => {
                const roomType = roomField.querySelector('select[name*="hotel_room_types"]')?.value;
                const roomCategory = roomField.querySelector('select[name*="hotel_room_categories"]')?.value;
                const roomPersons = Array.from(roomField.querySelectorAll('input[name*="hotel_room_persons"]:checked')).map(input => input.value);
                
                if (roomType && roomCategory && roomPersons.length > 0) {
                    roomConfigurations.push({
                        room_type: roomType,
                        room_category: roomCategory,
                        persons: roomPersons
                    });
                }
            });
            
            if (hotelId) {
                hotels.push({
                    hotel_id: hotelId,
                    check_in_date: checkInDate,
                    check_out_date: checkOutDate,
                    room_configurations: roomConfigurations
                });
            }
        });
        
        return { hotels };
    };
</script>
@endsection