@php
$booking_trip_services_data = $booking_trip_services_data ?? [];
$totalBookingPersons = $booking_persons->count();
@endphp
<div class="card multisteps-form__panel step-6 p-3 border-radius-xl bg-white" data-animation="FadeIn">
    <h6 style="text-align: left">Insert Service</h6>
    <div class="multisteps-form__content">
        <div id="service-trip-container">
            @forelse ($booking_trip_services_data as $serviceBlockIndex => $serviceItemData)
            @php
            $serviceItemData = (array) $serviceItemData;
            $currentParticipantIds = collect($serviceItemData['participant_ids'] ?? [])
            ->map(fn($id) => is_array($id) ? $id['id'] ?? $id : $id)
            ->all();
            $generalNotes = $serviceItemData['general_notes'] ?? [['text' => '']];
            if (is_string($generalNotes)) {
            $generalNotes = [['text' => $generalNotes]];
            }
            if (empty($generalNotes)) {
            $generalNotes = [['text' => '']];
            }

            $providerNotes = $serviceItemData['provider_notes'] ?? [['text' => '']];
            if (is_string($providerNotes)) {
            $providerNotes = [['text' => $providerNotes]];
            }
            if (empty($providerNotes)) {
            $providerNotes = [['text' => '']];
            }
            @endphp
            <div class="trip-item mb-4">
                <div class="service-fields-container">
                    <div class="row field-group align-items-center">
                        <div class="col-12 col-sm-4 mt-4 mb-2 mt-sm-0 text-start">
                            <label>Service Start Date <span style="color: #f94343">*</span></label>
                            <input type="date" name="service_start_date[{{ $serviceBlockIndex }}]"
                                placeholder="Service Start Date" class="form-control service-start-date-input"
                                value="{{ $serviceItemData['service_start_date'] ?? '' }}" required />
                        </div>
                        <div class="col-12 col-sm-4 mt-4 mb-2 mt-sm-0 text-start">
                            <label>Number of Person</label>
                            <input type="number" name="service_number_of_person[{{ $serviceBlockIndex }}]"
                                placeholder="Number of Person" class="form-control service-number-of-person-input"
                                value="{{ $serviceItemData['service_number_of_person'] ?? $totalBookingPersons }}" 
                                min="1" max="999" />
                            <div class="service-max-capacity-info" style="display: none; color: #6c757d; font-size: 0.875rem; margin-top: 0.25rem;">
                                <i class="fas fa-info-circle"></i> Max capacity: <span class="max-capacity-value">0</span> guests
                            </div>
                            <div class="service-capacity-error" style="display: none; color: #dc3545; font-size: 0.875rem; margin-top: 0.25rem;">
                                <i class="fas fa-exclamation-triangle"></i> <span class="capacity-error-message"></span>
                            </div>
                            <!--required-->
                        </div>
                        <div class="col-12 col-sm-4 mt-4 mb-2 mt-sm-0 text-start">
                            <label>Destination</label>
                            <input type="text" name="service_destination[{{ $serviceBlockIndex }}]"
                                placeholder="Destination" class="form-control"
                                value="{{ $serviceItemData['service_destination'] ?? '' }}" />
                        </div>
                        <div class="col-12 col-sm-12 mt-4 mt-sm-0 text-start service-participants-container">
                            <label style="text-align: left">Select Participants (for this service)</label>
                            <div class="d-flex gap-3 align-items-center flex-wrap">
                                @foreach ($booking_persons as $personKey => $person)
                                <div class="form-check form-check-inline">
                                    <input type="checkbox"
                                        data-current-participant-ids="{{ implode(',', $currentParticipantIds) }}"
                                        name="service_participant_ids[{{ $serviceBlockIndex }}][]"
                                        id="serviceParticipant_{{ $serviceBlockIndex }}_{{ $personKey }}"
                                        value="{{ Crypt::encrypt($person['id']) }}"
                                        {{ in_array($person['id'], $currentParticipantIds) ? 'checked' : ($isDraft && empty($currentParticipantIds) ? 'checked' : '') }} />
                                    <label class="form-check-label"
                                        for="serviceParticipant_{{ $serviceBlockIndex }}_{{ $personKey }}">
                                        {{ $person['person_name'] }}
                                    </label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-12 col-sm-3 mt-4 mt-sm-0 text-start">
                            <label>Select Supplier</label>
                            <div class="form-group mb-3 me-2 w-100">
                                <select class="form-select booking-service-supplier-id-select"
                                    name="service_supplier_id[{{ $serviceBlockIndex }}]"> <!--required-->
                                    <option value="">Select</option>

                                    @foreach ($suppliers as $supplier)
                                    <option value="{{ Crypt::encrypt($supplier->id) }}"
                                        {{ isset($serviceItemData['service_supplier_id']) && $serviceItemData['service_supplier_id'] == $supplier->id ? 'selected' : '' }}>
                                        {{ $supplier->user->name }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-sm-3 mt-4 mt-sm-0 text-start">
                            <label>Services</label>
                            <div class="form-group mb-3 me-2 w-100 service-search-container">
                                <select class="form-select booking-service-id-select service-select"
                                    name="service_id[{{ $serviceBlockIndex }}]"> <!--required-->
                                    <option value="">Select</option>
                                    @foreach ($services as $service)
                                    <option data-service-name="{{ $service->service_name }}" data-internal-id="{{ $service->internal_id }}" data-display-text="{{ $service->service_name }} : {{ $service->internal_id }}" value="{{ Crypt::encrypt($service->id) }}"
                                        {{ isset($serviceItemData['service_id']) && $serviceItemData['service_id'] == $service->id ? 'selected' : '' }}>
                                        {{ $service->service_name }} @if ($service->internal_id)
                                        (ID: {{ $service->internal_id }})
                                        @endif
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-sm-3 mt-4 mt-sm-0 text-start">
                            <label>Service Time <span style="color: #f94343">*</span></label>
                            <input type="time" name="service_time[{{ $serviceBlockIndex }}]"
                                placeholder="Service Time" class="form-control service-time-input"
                                value="{{ $serviceItemData['service_time'] ?? '' }}" required />
                        </div>
                        <div class="col-12 col-sm-3 mt-4 mt-sm-0 text-start">
                            <label>Price</label>
                            <input type="text" name="service_price[{{ $serviceBlockIndex }}]"
                                placeholder="Price" class="form-control"
                                value="{{ $serviceItemData['service_price'] ?? '' }}" readonly /> <!--required-->
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-6 mt-4 mt-sm-0 text-start">
                        <label>Extra Charges</label>
                        <input type="text" name="service_extra_charges[{{ $serviceBlockIndex }}]"
                            placeholder="Extra Charges" class="form-control mb-3 extra-charges-input"
                            value="{{ $serviceItemData['service_extra_charges'] ?? '' }}" />
                    </div>
                    <div class="col-12 col-sm-6 mt-4 mt-sm-0 text-start">
                        <label>Special Discount</label>
                        <input type="text" name="service_special_discount[{{ $serviceBlockIndex }}]"
                            placeholder="Special Discount" class="form-control mb-3 special-discount-input"
                            value="{{ $serviceItemData['service_special_discount'] ?? '' }}" />
                    </div>
                    <div class="col-12 col-sm-6 mt-4 mt-sm-0 text-start">
                        <label>Extra Charges Comments</label>
                        <input type="text" name="service_extra_charges_comments[{{ $serviceBlockIndex }}]"
                            placeholder="Extra Charges Comments" class="form-control mb-3 extra-charges-comments-input"
                            value="{{ $serviceItemData['service_extra_charges_comments'] ?? '' }}" />
                    </div>
                    <div class="col-12 col-sm-6 mt-4 mt-sm-0 text-start">
                        <label>Special Discount Comments</label>
                        <input type="text" name="service_special_discount_comments[{{ $serviceBlockIndex }}]"
                            placeholder="Special Discount Comments" class="form-control mb-3 special-discount-comments-input"
                            value="{{ $serviceItemData['service_special_discount_comments'] ?? '' }}" />
                    </div>
                </div>
                <div class="service-notes-container">
                    @foreach ($generalNotes as $noteIndex => $noteItem)
                    <div
                        class="row service-note-field d-flex align-items-center {{ $noteIndex > 0 ? 'mt-2' : '' }}">
                        <div class="col-12 col-sm-11 mt-4 mt-sm-0 text-start">
                            @if ($noteIndex === 0)
                            <label>Notes</label>
                            @endif
                            <textarea class="multisteps-form_ form-control mb-3" name="service_general_notes[{{ $serviceBlockIndex }}][]"
                                type="text" placeholder="Add Notes">{{ $noteItem['text'] ?? $noteItem }}</textarea>
                        </div>
                        <div class="col-12 col-sm-1 mt-4 mt-sm-0 text-start service-note-icons">
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="service-provider-notes-container">
                    @foreach ($providerNotes as $noteIndex => $noteItem)
                    <div
                        class="row service-provider-note-field d-flex align-items-center {{ $noteIndex > 0 ? 'mt-2' : '' }}">
                        <div class="col-12 col-sm-11 mt-4 mt-sm-0 text-start">
                            @if ($noteIndex === 0)
                            <label>Service Provider Notes</label>
                            @endif
                            <textarea class="multisteps-form_ form-control mb-3" name="service_provider_notes_specific[{{ $serviceBlockIndex }}][]"
                                type="text" placeholder="Add Service Provider Notes">{{ $noteItem['text'] ?? $noteItem }}</textarea>
                        </div>
                        <div class="col-12 col-sm-1 mt-4 mt-sm-0 text-start service-provider-note-icons">
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="d-flex justify-content-end mt-2">
                    <img src="{{ asset('portal/assets/images/add-circle-green-icon.png') }}" alt="Add Service"
                        class="add-service-block-trigger"
                        style="cursor: pointer; width: 24px; margin-right: 10px;" title="Add Another Service" />
                    <img src="{{ asset('portal/assets/images/subtract-circle-icon.png') }}" alt="Remove Service"
                        class="remove-service-block-trigger" style="cursor: pointer; width: 24px;"
                        title="Remove This Service" />
                </div>
            </div>
            @empty
            @php $serviceBlockIndex = 0; @endphp
            <div class="trip-item mb-4">
                <div class="service-fields-container">
                    <div class="row field-group align-items-center">
                        <div class="col-12 col-sm-4 mt-4 mb-2 mt-sm-0 text-start">
                            <label>Service Start Date <span style="color: #f94343">*</span></label>
                            <input type="date" name="service_start_date[{{ $serviceBlockIndex }}]"
                                placeholder="Service Start Date" class="form-control service-start-date-input" required />
                        </div>
                        <div class="col-12 col-sm-4 mt-4 mb-2 mt-sm-0 text-start">
                            <label>Number of Person</label>
                            <input type="number" name="service_number_of_person[{{ $serviceBlockIndex }}]"
                                placeholder="Number of Person" class="form-control service-number-of-person-input"
                                value="{{ $totalBookingPersons }}" min="1" max="999" />
                            <div class="service-max-capacity-info" style="display: none; color: #6c757d; font-size: 0.875rem; margin-top: 0.25rem;">
                                <i class="fas fa-info-circle"></i> Max capacity: <span class="max-capacity-value">0</span> guests
                            </div>
                            <div class="service-capacity-error" style="display: none; color: #dc3545; font-size: 0.875rem; margin-top: 0.25rem;">
                                <i class="fas fa-exclamation-triangle"></i> <span class="capacity-error-message"></span>
                            </div>
                            <!--required-->
                        </div>
                        <div class="col-12 col-sm-4 mt-4 mb-2 mt-sm-0 text-start">
                            <label>Destination</label>
                            <input type="text" name="service_destination[{{ $serviceBlockIndex }}]"
                                placeholder="Destination" class="form-control" />
                        </div>
                        <div class="col-12 col-sm-12 mt-4 mt-sm-0 text-start service-participants-container">
                            <label style="text-align: left">Select Participants (for this service)</label>
                            <div class="d-flex gap-3 align-items-center flex-wrap">
                                @foreach ($booking_persons as $personKey => $person)
                                <div class="form-check form-check-inline">
                                    <input type="checkbox"
                                        name="service_participant_ids[{{ $serviceBlockIndex }}][]"
                                        id="serviceParticipant_{{ $serviceBlockIndex }}_{{ $personKey }}"
                                        checked value="{{ Crypt::encrypt($person['id']) }}" />
                                    <label class="form-check-label"
                                        for="serviceParticipant_{{ $serviceBlockIndex }}_{{ $personKey }}">
                                        {{ $person['person_name'] }}
                                    </label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-12 col-sm-3 mt-4 mt-sm-0 text-start">
                            <label>Select Supplier</label>
                            <div class="form-group mb-3 me-2 w-100">
                                <select class="form-select booking-service-supplier-id-select"
                                    name="service_supplier_id[{{ $serviceBlockIndex }}]"> <!--required-->
                                    <option value="">Select</option>
                                    @foreach ($suppliers as $supplier)
                                    <option value="{{ Crypt::encrypt($supplier->id) }}">
                                        {{ $supplier->user->name }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-sm-3 mt-4 mt-sm-0 text-start">
                            <label>Services</label>
                            <div class="form-group mb-3 me-2 w-100 service-search-container">
                                <select class="form-select booking-service-id-select service-select"
                                    name="service_id[{{ $serviceBlockIndex }}]"> <!--required-->
                                    <option value="">Select</option>
                                    @foreach ($services as $service)
                                    <option data-service-name="{{ $service->service_name }}" data-internal-id="{{ $service->internal_id }}" data-display-text="{{ $service->service_name }} : {{ $service->internal_id }}" value="{{ Crypt::encrypt($service->id) }}">
                                        {{ $service->service_name }} @if ($service->internal_id)
                                        (ID: {{ $service->internal_id }})
                                        @endif
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-sm-3 mt-4 mt-sm-0 text-start">
                            <label>Service Time <span style="color: #f94343">*</span></label>
                            <input type="time" name="service_time[{{ $serviceBlockIndex }}]"
                                placeholder="Service Time" class="form-control service-time-input" required />
                        </div>
                        <div class="col-12 col-sm-3 mt-4 mt-sm-0 text-start">
                            <label>Price</label>
                            <input type="text" name="service_price[{{ $serviceBlockIndex }}]"
                                placeholder="Price" class="form-control" readonly /> <!--required-->
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-6 mt-4 mt-sm-0 text-start">
                        <label>Extra Charges</label>
                        <input type="text" name="service_extra_charges[{{ $serviceBlockIndex }}]"
                            placeholder="Extra Charges" class="form-control mb-3 extra-charges-input" />
                    </div>
                    <div class="col-12 col-sm-6 mt-4 mt-sm-0 text-start">
                        <label>Special Discount</label>
                        <input type="text" name="service_special_discount[{{ $serviceBlockIndex }}]"
                            placeholder="Special Discount" class="form-control mb-3 special-discount-input" />
                    </div>
                    <div class="col-12 col-sm-6 mt-4 mt-sm-0 text-start">
                        <label>Extra Charges Comments</label>
                        <input type="text" name="service_extra_charges_comments[{{ $serviceBlockIndex }}]"
                            placeholder="Extra Charges Comments" class="form-control mb-3 extra-charges-comments-input" />
                    </div>
                    <div class="col-12 col-sm-6 mt-4 mt-sm-0 text-start">
                        <label>Special Discount Comments</label>
                        <input type="text" name="service_special_discount_comments[{{ $serviceBlockIndex }}]"
                            placeholder="Special Discount Comments" class="form-control mb-3 special-discount-comments-input" />
                    </div>
                </div>
                <div class="service-notes-container">
                    <div class="row service-note-field d-flex align-items-center">
                        <div class="col-12 col-sm-11 mt-4 mt-sm-0 text-start">
                            <label>Notes</label>
                            <textarea class="multisteps-form_ form-control mb-3" name="service_general_notes[{{ $serviceBlockIndex }}][]"
                                type="text" placeholder="Add Notes"></textarea>
                        </div>
                        <div class="col-12 col-sm-1 mt-4 mt-sm-0 text-start service-note-icons">
                        </div>
                    </div>
                </div>

                <div class="service-provider-notes-container">
                    <div class="row service-provider-note-field d-flex align-items-center">
                        <div class="col-12 col-sm-11 mt-4 mt-sm-0 text-start">
                            <label>Service Provider Notes</label>
                            <textarea class="multisteps-form_ form-control mb-3"
                                name="service_provider_notes_specific[{{ $serviceBlockIndex }}][]" type="text"
                                placeholder="Add Service Provider Notes"></textarea>
                        </div>
                        <div class="col-12 col-sm-1 mt-4 mt-sm-0 text-start service-provider-note-icons">
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-end mt-2">
                    <img src="{{ asset('portal/assets/images/add-circle-green-icon.png') }}" alt="Add Service"
                        class="add-service-block-trigger"
                        style="cursor: pointer; width: 24px; margin-right: 10px;" title="Add Another Service" />
                    <img src="{{ asset('portal/assets/images/subtract-circle-icon.png') }}" alt="Remove Service"
                        class="remove-service-block-trigger" style="cursor: pointer; width: 24px;"
                        title="Remove This Service" />
                </div>
            </div>
            @endforelse
        </div>

        <div class="button-row d-flex justify-content-between flex-wrap mt-4">
            <button class="btn bg-gradient-light mb-0 js-btn-prev" type="button" title="Prev">
                Prev
            </button>
            <div>
                <button class="btn ms-auto mb-0 save-booking-info" style=" background-color: #6bbf50; color: white;"
                    type="button" data-step="6">
                    Next
                </button>
            </div>
        </div>
    </div>
</div>
<style>
    /* Service Search Dropdown Styling */
    select.service-select {
        display: none !important;
    }

    .service-search-container {
        position: relative;
    }

    .dropdown-select {
        background-color: #fff;
        border-radius: 0.375rem;
        border: 1px solid #d2d6da;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        cursor: pointer;
        font-size: 14px;
        font-weight: normal;
        height: 38px;
        line-height: 20px;
        padding-left: 12px;
        padding-right: 30px;
        position: relative;
        text-align: left !important;
        transition: all 0.2s ease-in-out;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
        white-space: nowrap;
        width: 100%;
    }

    .dropdown-select:focus {
        border-color: #2e5492;
        box-shadow: 0 0 0 0.2rem rgba(46, 84, 146, 0.25);
    }

    .dropdown-select:hover {
        background-color: #f8f9fa;
    }

    .dropdown-select:active,
    .dropdown-select.open {
        background-color: #fff !important;
        border-color: #2e5492;
        box-shadow: 0 0 0 0.2rem rgba(46, 84, 146, 0.25);
    }



    .dropdown-select.open:after {
        transform: rotate(-180deg);
    }

    .dropdown-select.open .list {
        transform: scale(1);
        opacity: 1;
        pointer-events: auto;
    }

    .dropdown-select .list {
        background-color: #fff;
        border-radius: 0.375rem;
        border: 1px solid #d2d6da;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        margin-top: 4px;
        padding: 3px 0;
        opacity: 0;
        overflow: hidden;
        pointer-events: none;
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        z-index: 1000;
        max-height: 200px;
        overflow-y: auto;
        transition: all 0.15s cubic-bezier(0.25, 0, 0.25, 1.75), opacity 0.1s linear;
        transform: scale(0.75);
        transform-origin: 50% 0;
    }

    .dropdown-select .dd-search {
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0.5rem;
    }

    .dropdown-select .dd-searchbox {
        width: 90%;
        padding: 0.5rem;
        border: 1px solid #d2d6da;
        border-radius: 0.375rem;
        outline: none;
        font-size: 14px;
        background-color: #f8f9fa;
    }

    .dropdown-select .dd-searchbox:focus {
        border-color: #2e5492;
        box-shadow: 0 0 0 0.2rem rgba(46, 84, 146, 0.25);
    }

    .dropdown-select .list ul {
        padding: 0;
        margin: 0;
    }

    .dropdown-select .option {
        cursor: pointer;
        font-weight: 400;
        line-height: 36px;
        padding: 0 12px;
        text-align: left;
        transition: all 0.2s;
        list-style: none;
    }

    .dropdown-select .option:hover,
    .dropdown-select .option:focus {
        background-color: #f8f9fa !important;
    }

    .dropdown-select .option.selected {
        font-weight: 600;
        color: #2e5492;
    }
</style>

<script>
$(document).ready(function() {
    // Function to update comment field requirements
    function updateCommentRequirements() {
        $('.trip-item').each(function() {
            const $tripItem = $(this);
            const $extraChargesInput = $tripItem.find('.extra-charges-input');
            const $specialDiscountInput = $tripItem.find('.special-discount-input');
            const $extraChargesCommentsInput = $tripItem.find('.extra-charges-comments-input');
            const $specialDiscountCommentsInput = $tripItem.find('.special-discount-comments-input');
            
            // Check if extra charges has value
            const hasExtraCharges = $extraChargesInput.val() && parseFloat($extraChargesInput.val()) > 0;
            // Check if special discount has value
            const hasSpecialDiscount = $specialDiscountInput.val() && parseFloat($specialDiscountInput.val()) > 0;
            
            // Update required attribute for extra charges comments
            if (hasExtraCharges) {
                $extraChargesCommentsInput.attr('required', 'required');
                $extraChargesCommentsInput.closest('.col-12').find('label').html('Extra Charges Comments <span class="text-danger">*</span>');
            } else {
                $extraChargesCommentsInput.removeAttr('required');
                $extraChargesCommentsInput.closest('.col-12').find('label').html('Extra Charges Comments');
            }
            
            // Update required attribute for special discount comments
            if (hasSpecialDiscount) {
                $specialDiscountCommentsInput.attr('required', 'required');
                $specialDiscountCommentsInput.closest('.col-12').find('label').html('Special Discount Comments <span class="text-danger">*</span>');
            } else {
                $specialDiscountCommentsInput.removeAttr('required');
                $specialDiscountCommentsInput.closest('.col-12').find('label').html('Special Discount Comments');
            }
        });
    }
    
    // Service validation functions
    function getBookingDateRange() {
        const tripStartDate = $('#trip_start_date').val();
        const tripEndDate = $('#trip_end_date').val();
        return { start: tripStartDate, end: tripEndDate };
    }
    
    function validateServiceDateRange(serviceDateInput) {
        const serviceDate = serviceDateInput.value;
        if (!serviceDate) return true; // Let required validation handle empty values
        
        const bookingRange = getBookingDateRange();
        if (!bookingRange.start || !bookingRange.end) {
            console.warn('Booking date range not found');
            return true; // Can't validate without booking dates
        }
        
        const serviceDateObj = new Date(serviceDate);
        const startDateObj = new Date(bookingRange.start);
        const endDateObj = new Date(bookingRange.end);
        
        if (serviceDateObj < startDateObj || serviceDateObj > endDateObj) {
            showServiceDateError(serviceDateInput, `Service date must be between ${bookingRange.start} and ${bookingRange.end}`);
            return false;
        } else {
            clearServiceDateError(serviceDateInput);
            return true;
        }
    }
    
    function showServiceDateError(input, message) {
        clearServiceDateError(input);
        const errorDiv = document.createElement('div');
        errorDiv.className = 'service-date-error text-danger small mt-1';
        errorDiv.textContent = message;
        input.parentNode.appendChild(errorDiv);
        input.classList.add('is-invalid');
    }
    
    function clearServiceDateError(input) {
        const existingError = input.parentNode.querySelector('.service-date-error');
        if (existingError) {
            existingError.remove();
        }
        input.classList.remove('is-invalid');
    }
    
    function validateServiceTime(serviceTimeInput) {
        if (!serviceTimeInput.value) {
            showServiceTimeError(serviceTimeInput, 'Service Time is required');
            return false;
        } else {
            clearServiceTimeError(serviceTimeInput);
            return true;
        }
    }
    
    function showServiceTimeError(input, message) {
        clearServiceTimeError(input);
        const errorDiv = document.createElement('div');
        errorDiv.className = 'service-time-error text-danger small mt-1';
        errorDiv.textContent = message;
        input.parentNode.appendChild(errorDiv);
        input.classList.add('is-invalid');
    }
    
    function clearServiceTimeError(input) {
        const existingError = input.parentNode.querySelector('.service-time-error');
        if (existingError) {
            existingError.remove();
        }
        input.classList.remove('is-invalid');
    }
    
    // Event listeners for service validation
    $(document).on('blur', '.service-start-date-input', function() {
        validateServiceDateRange(this);
    });
    
    $(document).on('blur', '.service-time-input', function() {
        validateServiceTime(this);
    });
    
    // Initial check
    updateCommentRequirements();
    
    // Listen for changes on extra charges and special discount inputs
    $(document).on('input', '.extra-charges-input, .special-discount-input', function() {
        updateCommentRequirements();
    });

    // Service capacity validation
    let serviceMaxCapacities = {};

    // Function to fetch service max capacity
    function fetchServiceMaxCapacity(serviceId, serviceBlock) {
        if (!serviceId) {
            hideServiceCapacityInfo(serviceBlock);
            return;
        }

        // Check if we already have this service's capacity cached
        if (serviceMaxCapacities[serviceId]) {
            showServiceCapacityInfo(serviceBlock, serviceMaxCapacities[serviceId]);
            validateServiceCapacity(serviceBlock);
            return;
        }

        // Fetch service details from backend
        $.ajax({
            url: `/admin/bookings/api/services/${serviceId}/capacity`,
            method: 'GET',
            success: function(response) {
                if (response.success && response.max_capacity) {
                    serviceMaxCapacities[serviceId] = response.max_capacity;
                    showServiceCapacityInfo(serviceBlock, response.max_capacity);
                    validateServiceCapacity(serviceBlock);
                } else {
                    hideServiceCapacityInfo(serviceBlock);
                }
            },
            error: function() {
                hideServiceCapacityInfo(serviceBlock);
            }
        });
    }

    // Function to show service capacity info
    function showServiceCapacityInfo(serviceBlock, maxCapacity) {
        const capacityInfo = serviceBlock.find('.service-max-capacity-info');
        const capacityValue = capacityInfo.find('.max-capacity-value');
        capacityValue.text(maxCapacity);
        capacityInfo.show();
    }

    // Function to hide service capacity info
    function hideServiceCapacityInfo(serviceBlock) {
        serviceBlock.find('.service-max-capacity-info').hide();
        serviceBlock.find('.service-capacity-error').hide();
    }

    // Function to validate service capacity
    function validateServiceCapacity(serviceBlock) {
        const numberOfPersons = parseInt(serviceBlock.find('.service-number-of-person-input').val()) || 0;
        const maxCapacity = parseInt(serviceBlock.find('.max-capacity-value').text()) || 0;
        const errorDiv = serviceBlock.find('.service-capacity-error');
        const errorMessage = errorDiv.find('.capacity-error-message');
        const numberInput = serviceBlock.find('.service-number-of-person-input');

        if (maxCapacity > 0 && numberOfPersons > maxCapacity) {
            errorMessage.text(`Number of persons (${numberOfPersons}) exceeds service capacity (${maxCapacity})`);
            errorDiv.show();
            numberInput.addClass('is-invalid');
            return false;
        } else {
            errorDiv.hide();
            numberInput.removeClass('is-invalid');
            return true;
        }
    }

    // Event listeners for service capacity validation
    $(document).on('change', '.booking-service-id-select', function() {
        const serviceBlock = $(this).closest('.trip-item');
        const serviceId = $(this).val();
        fetchServiceMaxCapacity(serviceId, serviceBlock);
    });

    $(document).on('input', '.service-number-of-person-input', function() {
        const serviceBlock = $(this).closest('.trip-item');
        validateServiceCapacity(serviceBlock);
    });

    // Initialize capacity validation for existing services
    $('.booking-service-id-select').each(function() {
        const serviceBlock = $(this).closest('.trip-item');
        const serviceId = $(this).val();
        if (serviceId) {
            fetchServiceMaxCapacity(serviceId, serviceBlock);
        }
    });
});
</script>