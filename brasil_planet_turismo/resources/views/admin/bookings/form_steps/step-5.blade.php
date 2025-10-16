<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

<div class="card multisteps-form__panel step-5 p-3 border-radius-xl bg-white" data-animation="FadeIn">
    <h6 style="text-align: left">Hotel Room Assignment</h6>
    <div class="multisteps-form__content">

        @if (empty($all_hotels_for_dropdown) || count($all_hotels_for_dropdown) == 0)
            {{-- No hotels available --}}
            <div class="alert alert-info">
                <h4>No Hotels Available</h4>
                <p>There are no hotels available for this trip. You can proceed to the next step.</p>
                <p><strong>Note:</strong> You can still continue with your booking without hotel assignments.</p>
            </div>
        @else
            {{-- Hotels available - show hotel management interface --}}


            <div class="hotel-management-container">
                <div class="hotel-blocks-container" id="hotel-blocks-container">
                    {{-- Load existing hotel assignments if any --}}
                    @if (!empty($booking_hotels_data) && count($booking_hotels_data) > 0)
                        @foreach ($booking_hotels_data as $index => $hotelData)
                            <div class="hotel-block" id="hotel-block-{{ $index }}">
                                <div class="hotel-block-header">
                                    <h4 class="hotel-block-title">Hotel {{ $index + 1 }}</h4>
                                    <div class="hotel-actions">
                                        <button type="button"
                                            class="duplicate-hotel-btn btn btn-outline-primary btn-sm me-2"
                                            onclick="duplicateHotel({{ $index }})"
                                            title="Duplicate this hotel booking">
                                            <i class="fas fa-copy"></i> Duplicate
                                        </button>
                                        <button type="button" class="remove-hotel-btn">
                                            <i class="fas fa-trash"></i> Remove
                                        </button>
                                    </div>
                                </div>

                                <div class="hotel-selection">
                                    <label>Selected Hotel:</label>
                                    <div class="form-control-plaintext bg-light p-2 rounded border">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <strong>{{ $hotelData['hotel_name_for_display'] ?? 'Unknown Hotel' }}</strong>
                                                <small class="text-muted d-block">Hotel selection cannot be
                                                    changed</small>
                                            </div>
                                            <div class="text-muted">
                                                <i class="fas fa-lock"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <input type="hidden" name="hotel_id[]" value="{{ $hotelData['hotel_id'] }}">
                                </div>

                                <!-- Hotel Details Section -->
                                <div class="hotel-details-section">
                                    <h6><i class="fas fa-info-circle"></i> Hotel Details</h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="hotel-checkin-date-{{ $index }}">Check-in
                                                    Date:</label>
                                                <input type="date" class="form-control"
                                                    id="hotel-checkin-date-{{ $index }}"
                                                    name="hotel_check_in_date[]"
                                                    value="{{ $hotelData['check_in_date'] ?? '' }}" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="hotel-checkout-date-{{ $index }}">Check-out
                                                    Date:</label>
                                                <input type="date" class="form-control"
                                                    id="hotel-checkout-date-{{ $index }}"
                                                    name="hotel_check_out_date[]"
                                                    value="{{ $hotelData['check_out_date'] ?? '' }}" required>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Hotel Additional Information Accordion -->
                                    <div class="hotel-additional-info-accordion">
                                        <style>
                                            .hotel-additional-info-accordion .accordion-button {
                                                font-size: 14px !important;
                                                font-weight: 500 !important;
                                                padding: 12px 16px !important;
                                            }

                                            .hotel-additional-info-accordion .accordion-body {
                                                font-size: 14px !important;
                                                padding: 16px !important;
                                            }

                                            .hotel-additional-info-accordion .form-group label {
                                                font-size: 13px !important;
                                                font-weight: 500 !important;
                                                margin-bottom: 6px !important;
                                            }

                                            .hotel-additional-info-accordion .form-control {
                                                font-size: 14px !important;
                                            }
                                        </style>
                                        <div class="accordion" id="hotelAccordion{{ $index }}">

                                            <!-- Extra Charges Accordion Item -->
                                            <div class="accordion-item">
                                                <h2 class="accordion-header"
                                                    id="extraChargesHeader{{ $index }}">
                                                    <button class="accordion-button collapsed" type="button"
                                                        data-bs-toggle="collapse"
                                                        data-bs-target="#extraChargesCollapse{{ $index }}"
                                                        aria-expanded="false"
                                                        aria-controls="extraChargesCollapse{{ $index }}">
                                                        <i class="fas fa-plus-circle me-2"></i> Extra Charges
                                                    </button>
                                                </h2>
                                                <div id="extraChargesCollapse{{ $index }}"
                                                    class="accordion-collapse collapse"
                                                    aria-labelledby="extraChargesHeader{{ $index }}"
                                                    data-bs-parent="#hotelAccordion{{ $index }}">
                                                    <div class="accordion-body">
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label
                                                                        for="hotel-extra-charges-{{ $index }}">Extra
                                                                        Charges Amount:</label>
                                                                    <input type="number" class="form-control"
                                                                        id="hotel-extra-charges-{{ $index }}"
                                                                        name="hotel_extra_charges[]"
                                                                        value="{{ $hotelData['extra_charges'] ?? '0' }}"
                                                                        min="0" step="0.01">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label
                                                                        for="hotel-extra-charges-comments-{{ $index }}">Extra
                                                                        Charges Comments:</label>
                                                                    <textarea class="form-control" id="hotel-extra-charges-comments-{{ $index }}"
                                                                        name="hotel_extra_charges_comments[]" rows="3" placeholder="Comments for extra charges">{{ $hotelData['extra_charges_comments'] ?? '' }}</textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Special Discount Accordion Item -->
                                            <div class="accordion-item">
                                                <h2 class="accordion-header"
                                                    id="specialDiscountHeader{{ $index }}">
                                                    <button class="accordion-button collapsed" type="button"
                                                        data-bs-toggle="collapse"
                                                        data-bs-target="#specialDiscountCollapse{{ $index }}"
                                                        aria-expanded="false"
                                                        aria-controls="specialDiscountCollapse{{ $index }}">
                                                        <i class="fas fa-percentage me-2"></i> Special Discount
                                                    </button>
                                                </h2>
                                                <div id="specialDiscountCollapse{{ $index }}"
                                                    class="accordion-collapse collapse"
                                                    aria-labelledby="specialDiscountHeader{{ $index }}"
                                                    data-bs-parent="#hotelAccordion{{ $index }}">
                                                    <div class="accordion-body">
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label
                                                                        for="hotel-special-discount-{{ $index }}">Special
                                                                        Discount Amount:</label>
                                                                    <input type="number" class="form-control"
                                                                        id="hotel-special-discount-{{ $index }}"
                                                                        name="hotel_special_discount[]"
                                                                        value="{{ $hotelData['special_discount'] ?? '0' }}"
                                                                        min="0" step="0.01">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label
                                                                        for="hotel-special-discount-comments-{{ $index }}">Special
                                                                        Discount Comments:</label>
                                                                    <textarea class="form-control" id="hotel-special-discount-comments-{{ $index }}"
                                                                        name="hotel_special_discount_comments[]" rows="3" placeholder="Comments for special discount">{{ $hotelData['special_discount_comments'] ?? '' }}</textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Hotel Notes Accordion Item -->
                                            <div class="accordion-item">
                                                <h2 class="accordion-header"
                                                    id="hotelNotesHeader{{ $index }}">
                                                    <button class="accordion-button collapsed" type="button"
                                                        data-bs-toggle="collapse"
                                                        data-bs-target="#hotelNotesCollapse{{ $index }}"
                                                        aria-expanded="false"
                                                        aria-controls="hotelNotesCollapse{{ $index }}">
                                                        <i class="fas fa-sticky-note me-2"></i> Hotel Notes
                                                    </button>
                                                </h2>
                                                <div id="hotelNotesCollapse{{ $index }}"
                                                    class="accordion-collapse collapse"
                                                    aria-labelledby="hotelNotesHeader{{ $index }}"
                                                    data-bs-parent="#hotelAccordion{{ $index }}">
                                                    <div class="accordion-body">
                                                        <div class="form-group hotel-notes-section">
                                                            <div class="hotel-notes-container"
                                                                id="hotel-notes-container-{{ $index }}">
                                                                @if (!empty($hotelData['notes']) && is_array($hotelData['notes']))
                                                                    @foreach ($hotelData['notes'] as $noteIndex => $note)
                                                                        <div class="hotel-note-item">
                                                                            <div class="input-group">
                                                                                <textarea class="form-control" name="hotel_specific_notes[{{ $index }}][]" rows="3"
                                                                                    placeholder="Enter hotel-specific note...">{{ $note }}</textarea>
                                                                                <button type="button"
                                                                                    class="remove-note-btn {{ count($hotelData['notes']) <= 1 ? 'disabled' : '' }}"
                                                                                    onclick="removeHotelNote({{ $index }}, this)"
                                                                                    {{ count($hotelData['notes']) <= 1 ? 'disabled' : '' }}
                                                                                    title="{{ count($hotelData['notes']) <= 1 ? 'At least one note is required' : 'Remove this note' }}">
                                                                                    <i class="fas fa-trash"></i>
                                                                                </button>
                                                                            </div>
                                                                        </div>
                                                                    @endforeach
                                                                @else
                                                                    <div class="hotel-note-item">
                                                                        <div class="input-group">
                                                                            <textarea class="form-control" name="hotel_specific_notes[{{ $index }}][]" rows="3"
                                                                                placeholder="Enter hotel-specific note..."></textarea>
                                                                            <button type="button"
                                                                                class="remove-note-btn disabled"
                                                                                onclick="removeHotelNote({{ $index }}, this)"
                                                                                disabled
                                                                                title="At least one note is required">
                                                                                <i class="fas fa-trash"></i>
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                            <button type="button" class="add-note-btn"
                                                                onclick="addHotelNote({{ $index }})">
                                                                <i class="fas fa-plus"></i> Add Note
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <div class="room-fields-container" id="room-fields-{{ $index }}">
                                    <!-- Override Toggle -->
                                    <div class="row mt-3 mb-3">
                                        <div class="col-12">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" style="left:30px;"
                                                    id="override-toggle-{{ $index }}"
                                                    name="override_rooming_list[{{ $index }}]" value="1"
                                                    {{ $hotelData['override_rooming_list'] ? 'checked' : '' }}>
                                                <label class="form-check-label"
                                                    for="override-toggle-{{ $index }}">
                                                    <strong>Override rooming list for this hotel</strong>
                                                    <small class="text-muted d-block">Enable to customize room
                                                        assignments specifically for this hotel</small>
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Room Configuration -->
                                    <div class="room-configuration-section">
                                        <h6><i class="fas fa-bed"></i> Room Configuration</h6>
                                        <div id="room-configuration-{{ $index }}">
                                            @if (!empty($hotelData['room_configurations']) && is_array($hotelData['room_configurations']))
                                                @foreach ($hotelData['room_configurations'] as $roomIndex => $roomConfig)
                                                    <div class="dropdown-field mb-3">
                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <label>Room Type:</label>
                                                                <select
                                                                    name="hotel_room_types[{{ $index }}][{{ $roomIndex }}]"
                                                                    class="form-control">
                                                                    <option value="">Select Room Type</option>
                                                                    @foreach ($all_room_types_for_view as $roomType)
                                                                        @php
                                                                            // decrypted room type id for comparison
                                                                            $decryptedRoomTypeId = Crypt::decrypt(
                                                                                $roomType['encrypted_id'],
                                                                            );
                                                                            $decryptedSelectedTypeId = Crypt::decrypt(
                                                                                $roomConfig['type_id'],
                                                                            );
                                                                            $isSelected =
                                                                                $decryptedRoomTypeId ==
                                                                                $decryptedSelectedTypeId;
                                                                        @endphp
                                                                        <option
                                                                            value="{{ $roomType['encrypted_id'] }}"
                                                                            {{ $isSelected ? 'selected' : '' }}>
                                                                            {{ $roomType['name'] }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label>Room Category:</label>
                                                                <select
                                                                    name="hotel_room_categories[{{ $index }}][{{ $roomIndex }}]"
                                                                    class="form-control hotel-room-category">
                                                                    <option value="">Select Category</option>
                                                                    @foreach ($roomConfig['hotel_categories'] as $category)
                                                                        @php
                                                                            // decrypted category id for comparison
                                                                            $decryptedCategoryId = Crypt::decrypt(
                                                                                $category['encrypted_id'],
                                                                            );
                                                                            $decryptedSelectedCategoryId = Crypt::decrypt(
                                                                                $roomConfig['category_id'],
                                                                            );
                                                                            $isSelected =
                                                                                $decryptedCategoryId ==
                                                                                $decryptedSelectedCategoryId;
                                                                        @endphp
                                                                        <option
                                                                            value="{{ $category['encrypted_id'] }}"
                                                                            {{ $isSelected ? 'selected' : '' }}>
                                                                            {{ $category['name'] }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label>Persons:</label>
                                                                <div class="dropdown custom-dropdown">
                                                                    <button class="btn mb-0" type="button"
                                                                        id="userDropdown_{{ $roomIndex }}"
                                                                        data-bs-toggle="dropdown"
                                                                        aria-expanded="false"
                                                                        style="box-shadow: none">
                                                                        <span style="text-transform: capitalize">
                                                                            {{ !empty($roomConfig['persons_summary_info']) ? implode(', ', array_column($roomConfig['persons_summary_info'], 'name')) : 'Select' }}
                                                                        </span>
                                                                        <i class="bi bi-caret-down-fill"></i>
                                                                    </button>

                                                                    <div class="dropdown-menu custom-dropdown-menus"
                                                                        aria-labelledby="userDropdown_{{ $roomIndex }}">
                                                                        <div class="custom-dropdown-search-container">
                                                                            <input type="text"
                                                                                class="form-control userSearchInput"
                                                                                placeholder="Search"
                                                                                aria-label="Search user" />
                                                                        </div>
                                                                        <ul
                                                                            class="list-unstyled mt-2 p-2 mb-0 userListContainer">
                                                                            @foreach ($booking_persons as $personKey => $person)
                                                                                <li
                                                                                    class="d-flex gap-2 align-items-center">
                                                                                    <div style="margin-top: 7px">
                                                                                        <input type="checkbox"
                                                                                            name="hotel_room_persons[{{ $index }}][{{ $roomIndex }}][]"
                                                                                            value="{{ $person['encrypted_id'] }}"
                                                                                            id="person_{{ $roomIndex }}_{{ $personKey }}"
                                                                                            {{ in_array($person['id'], $roomConfig['persons_ids']) ? 'checked' : '' }}
                                                                                            data-person-name="{{ $person['person_name'] }}" />
                                                                                    </div>
                                                                                    <label
                                                                                        for="person_{{ $roomIndex }}_{{ $personKey }}"
                                                                                        style="cursor: pointer; margin-top: 10px;">
                                                                                        {{ $person['person_name'] }}
                                                                                    </label>
                                                                                </li>
                                                                            @endforeach
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- Room Pricing and Charges -->
                                                        <div class="row mt-3">
                                                            <div class="col-md-3">
                                                                <div class="form-group">
                                                                    <label>Base Price:</label>
                                                                    <div class="input-group">

                                                                        <input type="number"
                                                                            class="form-control room-base-price"
                                                                            name="hotel_room_base_price[{{ $index }}][{{ $roomIndex }}]"
                                                                            value="{{ $roomConfig['base_price'] ?? '0' }}"
                                                                            readonly>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <div class="form-group">
                                                                    <label>Extra Charges:</label>
                                                                    <div class="input-group">

                                                                        <input type="number"
                                                                            class="form-control room-extra-charges"
                                                                            name="hotel_room_extra_charges[{{ $index }}][{{ $roomIndex }}]"
                                                                            value="{{ $roomConfig['extra_charges'] ?? '0' }}"
                                                                            min="0" step="0.01">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <div class="form-group">
                                                                    <label>Special Discount:</label>
                                                                    <div class="input-group">

                                                                        <input type="number"
                                                                            class="form-control room-special-discount"
                                                                            name="hotel_room_special_discount[{{ $index }}][{{ $roomIndex }}]"
                                                                            value="{{ $roomConfig['special_discount'] ?? '0' }}"
                                                                            min="0" step="0.01">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <div class="form-group">
                                                                    <label>Total Price:</label>
                                                                    <div class="input-group">

                                                                        <input type="number"
                                                                            class="form-control room-total-price"
                                                                            name="hotel_room_total_price[{{ $index }}][{{ $roomIndex }}]"
                                                                            value="{{ $roomConfig['total_price'] ?? '0' }}"
                                                                            readonly>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @else
                                                <p class="text-muted">No room configurations saved</p>
                                            @endif
                                        </div>

                                        <!-- Override Mode: Show custom room structure when override is enabled -->
                                        @if ($hotelData['override_rooming_list'])
                                            <script>
                                                // Initialize override mode for this hotel block
                                                document.addEventListener('DOMContentLoaded', function() {
                                                    const hotelBlock = document.getElementById('hotel-block-{{ $index }}');
                                                    if (hotelBlock) {
                                                        // Set the override checkbox as checked
                                                        const overrideCheckbox = hotelBlock.querySelector('#override-toggle-{{ $index }}');
                                                        if (overrideCheckbox) {
                                                            overrideCheckbox.checked = true;
                                                        }

                                                        // Replace the room configuration section with custom room structure
                                                        const roomConfigContainer = hotelBlock.querySelector('.room-configuration-section');
                                                        if (roomConfigContainer) {
                                                            roomConfigContainer.innerHTML = `
                        <h6><i class="fas fa-bed"></i> Custom Room Assignment</h6>
                        <div class="alert alert-info">
                            <p><strong>Override Mode:</strong> You can now customize room assignments specifically for this hotel.</p>
                            <p>Use the fields below to assign different persons and room types for this hotel only.</p>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <button type="button" class="btn btn-primary btn-sm" onclick="hotelManagement.addCustomRoom('hotel-block-{{ $index }}')">
                                    <i class="fas fa-plus"></i> Add Custom Room
                                </button>
                            </div>
                        </div>
                        <div id="custom-rooms-hotel-block-{{ $index }}">
                            @if (!empty($hotelData['custom_room_configurations']))
                                @foreach ($hotelData['custom_room_configurations'] as $customRoomIndex => $customRoomConfig)
                                    <div class="row dropdown-field align-items-center mt-3 custom-room-field" data-room-index="{{ $customRoomIndex }}">
                                        <div class="col-md-3">
                                            <label>Room Type:</label>
                                            <select name="custom_room_types[hotel-block-{{ $index }}][]" class="form-control">
                                                <option value="">Select Room Type</option>
                                                @foreach ($all_room_types_for_view as $roomType)
                                                    @php
                                                        $decryptedRoomTypeId = Crypt::decrypt($roomType['encrypted_id']);
                                                        $decryptedSelectedTypeId = Crypt::decrypt($customRoomConfig['type_id']);
                                                        $isSelected = $decryptedRoomTypeId == $decryptedSelectedTypeId;
                                                    @endphp
                                                    <option value="{{ $roomType['encrypted_id'] }}" {{ $isSelected ? 'selected' : '' }}>
                                                        {{ $roomType['name'] }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Room Category:</label>
                                            <select name="custom_room_categories[hotel-block-{{ $index }}][]" class="form-control custom-room-category">
                                                <option value="">Select Category</option>
                                                @foreach ($customRoomConfig['hotel_categories'] as $category)
                                                    @php
                                                        $decryptedCategoryId = Crypt::decrypt($category['encrypted_id']);
                                                        $decryptedSelectedCategoryId = Crypt::decrypt($customRoomConfig['category_id']);
                                                        $isSelected = $decryptedCategoryId == $decryptedSelectedCategoryId;
                                                    @endphp
                                                    <option value="{{ $category['encrypted_id'] }}" {{ $isSelected ? 'selected' : '' }}>
                                                        {{ $category['name'] }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Persons:</label>
                                            <div class="dropdown custom-dropdown">
                                                <button class="btn mb-0" type="button" id="customUserDropdown_{{ $index }}_{{ $customRoomIndex }}" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <span class="selected-text">Select persons...</span>
                                                    <i class="fas fa-chevron-down"></i>
                                                </button>
                                                <div class="dropdown-menu custom-dropdown-menus" aria-labelledby="customUserDropdown_{{ $index }}_{{ $customRoomIndex }}">
                                                    <div class="custom-dropdown-search-container">
                                                        <input type="text" class="form-control userSearchInput" placeholder="Search" aria-label="Search user" />
                                                    </div>
                                                    <ul class="list-unstyled mt-2 p-2 mb-0 userListContainer">
                                                        @foreach ($booking_persons as $personKey => $person)
                                                            <li class="d-flex gap-2 align-items-center">
                                                                <div style="margin-top: 7px">
                                                                    <input type="checkbox"
                                                                           name="custom_room_persons[hotel-block-{{ $index }}][{{ $customRoomIndex }}][]"
                                                                           value="{{ $person['encrypted_id'] }}"
                                                                           id="custom_person_{{ $index }}_{{ $customRoomIndex }}_{{ $personKey }}"
                                                                           {{ in_array($person['id'], $customRoomConfig['persons_ids']) ? 'checked' : '' }}
                                                                           data-person-name="{{ $person['person_name'] }}" />
                                                                </div>
                                                                <label for="custom_person_{{ $index }}_{{ $customRoomIndex }}_{{ $personKey }}"
                                                                       style="cursor: pointer; margin-top: 10px;">
                                                                    {{ $person['person_name'] }}
                                                                </label>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3 d-flex align-items-end">
                                            <button type="button" class="btn btn-danger btn-sm remove-custom-room mb-0 mt-4" onclick="hotelManagement.removeCustomRoom(this)">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    `;
                                                        }
                                                    }
                                                });
                                            </script>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        {{-- Default hotel block will be added by JavaScript --}}
                    @endif
                </div>

                <div class="hotel-actions">
                    <button type="button" class="btn btn-success" id="add-hotel-btn">
                        <i class="fas fa-plus"></i> Add Hotel
                        @if (!empty($booking_hotels_data) && count($booking_hotels_data) > 0)
                            <small class="d-block text-muted">Add new hotels to this booking</small>
                        @endif
                    </button>
                </div>
            </div>
        @endif
    </div>

    <!-- Step 5 Navigation Buttons -->
    <div class="button-row d-flex mt-4 justify-content-between">
        <button class="btn bg-gradient-light mb-0 js-btn-prev" type="button" title="Prev"
            onclick="BookingFormManager.steps.show(4)">
            Prev
        </button>
        <button class="btn ms-auto mb-0 save-booking-info" style="background-color: #6bbf50; color: white"
            type="button" title="Next" data-step="5">
            Next
        </button>
    </div>
</div>

<style>
    .hotel-management-container {
        max-height: 70vh;
        overflow-y: auto;
        overflow-x: hidden;
    }

    .hotel-block {
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 20px;
        background-color: #fafafa;
    }

    .hotel-block-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .hotel-block-title {
        margin: 0;
        color: #333;
        font-size: 1.2em;
        font-weight: 600;
    }

    .hotel-selection {
        margin-bottom: 20px;
    }

    .hotel-selection label {
        font-weight: 600;
        margin-bottom: 8px;
        display: block;
    }

    .hotel-selection select {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 14px;
    }

    /* Select2 styling for hotel dropdowns */
    .select2-container--bootstrap-5 .select2-selection--single {
        height: 42px;
        border: 1px solid #ddd;
        border-radius: 4px;
    }

    .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
        line-height: 40px;
        padding-left: 10px;
    }

    .select2-container--bootstrap-5 .select2-selection--single .select2-selection__arrow {
        height: 40px;
    }

    .select2-container--bootstrap-5 .select2-dropdown {
        border: 1px solid #ddd;
        border-radius: 4px;
    }

    .select2-container--bootstrap-5 .select2-results__option--highlighted[aria-selected] {
        background-color: #007bff;
    }

    .hotel-details-section {
        margin-top: 20px;
        padding: 15px;
        background-color: #f8f9fa;
        border-radius: 6px;
        border: 1px solid #e9ecef;
    }

    .hotel-details-section h6 {
        margin-bottom: 15px;
        color: #495057;
        font-weight: 600;
    }

    .hotel-details-section .form-group {
        margin-bottom: 15px;
    }

    .hotel-details-section label {
        font-weight: 600;
        margin-bottom: 5px;
        display: block;
        color: #495057;
    }

    .hotel-details-section input[type="date"] {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 14px;
    }

    .room-configuration-section {
        margin-top: 20px;
        padding: 15px;
        background-color: #f8f9fa;
        border-radius: 6px;
        border: 1px solid #e9ecef;
    }

    .room-configuration-section h6 {
        margin-bottom: 15px;
        color: #495057;
        font-weight: 600;
    }

    .hotel-room-category {
        width: 100%;
        padding: 8px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 14px;
    }

    .hotel-room-category:disabled {
        background-color: #f8f9fa;
        color: #6c757d;
    }

    /* Ensure consistent form field alignment */
    .dropdown-field .form-control,
    .dropdown-field .custom-dropdown .btn {
        height: 38px;
        border: 1px solid #d2d6da;
        border-radius: 4px;
    }

    .dropdown-field label {
        font-weight: 600;
        margin-bottom: 5px;
        display: block;
        color: #495057;
    }

    /* Ensure consistent column spacing */
    .dropdown-field .col-md-4 {
        margin-bottom: 15px;
    }

    /* Custom room field alignment */
    .custom-room-field .form-control,
    .custom-room-field .custom-dropdown .btn {
        height: 38px;
        border: 1px solid #d2d6da;
        border-radius: 4px;
    }

    .remove-hotel-btn {
        background-color: #dc3545;
        color: white;
        border: none;
        padding: 8px 12px;
        border-radius: 4px;
        cursor: pointer;
        font-size: 12px;
    }

    .remove-hotel-btn:disabled {
        background-color: #6c757d;
        cursor: not-allowed;
    }

    .remove-hotel-btn:hover:not(:disabled) {
        background-color: #c82333;
    }

    .hotel-actions {
        text-align: center;
        margin-top: 20px;
    }

    #add-hotel-btn {
        background-color: #28a745;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 4px;
        cursor: pointer;
        font-size: 14px;
    }

    #add-hotel-btn:hover {
        background-color: #218838;
    }

    /* Override checkbox styling */
    .form-check {
        margin: 15px 0;
        padding: 10px;
        background-color: #f8f9fa;
        border-radius: 5px;
        border: 1px solid #e9ecef;
    }

    .form-check-input {
        margin-right: 10px;
    }

    .form-check-label {
        font-size: 14px;
        line-height: 1.4;
    }

    .form-check-label small {
        font-size: 12px;
        color: #6c757d;
        margin-top: 5px;
        display: block;
    }

    /* Custom room fields use existing Step 4 styling */
    .remove-custom-room {
        background-color: #dc3545;
        color: white;
        border: 1px solid #dc3545;
        padding: 5px 8px;
        border-radius: 4px;
        font-size: 12px;
    }

    .remove-custom-room:hover {
        background-color: #c82333;
        border-color: #bd2130;
    }

    .text-muted {
        color: #6c757d;
        font-style: italic;
    }

    /* Hotel notes styling */
    .hotel-notes-container {
        background-color: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 10px;
    }

    .hotel-note-item {
        position: relative;
        margin-bottom: 10px;
        background-color: white;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 0;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        transition: all 0.2s ease;
    }

    .hotel-note-item:hover {
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        border-color: #007bff;
    }

    .hotel-note-item:last-child {
        margin-bottom: 0;
    }

    .hotel-note-item .input-group {
        display: flex;
        align-items: stretch;
        border-radius: 6px;
        overflow: hidden;
    }

    .hotel-note-item .form-control {
        border: none;
        border-radius: 0;
        padding: 12px 15px;
        font-size: 14px;
        line-height: 1.4;
        resize: vertical;
        min-height: 80px;
        background-color: transparent;
    }

    .hotel-note-item .form-control:focus {
        box-shadow: none;
        border: none;
        background-color: #fff;
    }

    .remove-note-btn {
        background-color: #dc3545;
        border: none;
        color: white;
        padding: 12px 15px;
        border-radius: 0;
        font-size: 14px;
        transition: all 0.2s ease;
        min-width: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .remove-note-btn:hover {
        background-color: #c82333;
        color: white;
        transform: scale(1.05);
    }

    .remove-note-btn:focus {
        box-shadow: none;
        background-color: #c82333;
        color: white;
    }

    .remove-note-btn:disabled {
        background-color: #6c757d;
        color: #fff;
        cursor: not-allowed;
        opacity: 0.6;
    }

    .remove-note-btn:disabled:hover {
        background-color: #6c757d;
        transform: none;
        color: #fff;
    }

    .add-note-btn {
        background: linear-gradient(135deg, #28a745, #20c997);
        border: none;
        color: white;
        padding: 10px 20px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(40, 167, 69, 0.3);
    }

    .add-note-btn:hover {
        background: linear-gradient(135deg, #218838, #1ea085);
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(40, 167, 69, 0.4);
    }

    .add-note-btn:focus {
        box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.25);
        background: linear-gradient(135deg, #218838, #1ea085);
        color: white;
    }

    .add-note-btn i {
        margin-right: 5px;
    }

    /* Notes section header */
    .hotel-notes-section label {
        font-weight: 600;
        color: #495057;
        margin-bottom: 10px;
        display: block;
        font-size: 15px;
    }

    /* Empty state styling */
    .hotel-notes-container:empty::before {
        content: "No notes added yet. Click 'Add Note' to add your first note.";
        display: block;
        text-align: center;
        color: #6c757d;
        font-style: italic;
        padding: 20px;
        background-color: #f8f9fa;
        border: 2px dashed #dee2e6;
        border-radius: 6px;
    }

    /* Read-only hotel styling */
    .form-control-plaintext {
        background-color: #f8f9fa !important;
        border: 1px solid #dee2e6 !important;
        color: #495057 !important;
        cursor: not-allowed;
    }

    .hotel-selection .form-control-plaintext {
        min-height: 45px;
        display: flex;
        align-items: center;
    }

    .hotel-selection .form-control-plaintext .fas.fa-lock {
        color: #6c757d;
        font-size: 14px;
    }

    /* Disabled dropdown styling for edit mode */
    .hotel-select:disabled {
        background-color: #f8f9fa !important;
        border-color: #dee2e6 !important;
        color: #6c757d !important;
        cursor: not-allowed;
    }

    .hotel-selection .text-muted {
        font-size: 12px;
        margin-top: 5px;
    }

    .person-assignment-error {
        margin-bottom: 15px;
        padding: 10px;
        border-left: 4px solid #dc3545;
    }

    .person-assignment-error ul {
        margin: 5px 0 0 20px;
        padding: 0;
    }

    .person-assignment-error li {
        margin: 2px 0;
    }

    .step5-error-display {
        background-color: #f8d7da;
        border: 1px solid #f5c6cb;
        border-radius: 4px;
        color: #721c24;
        padding: 12px 15px;
        margin: 15px 0;
        font-size: 14px;
        line-height: 1.4;
    }

    .step5-error-display h6 {
        margin: 0 0 8px 0;
        font-weight: 600;
        color: #721c24;
    }

    .step5-error-display ul {
        margin: 0;
        padding-left: 20px;
    }

    .step5-error-display li {
        margin: 4px 0;
    }

    .field-error {
        color: #dc3545;
        font-size: 12px;
        margin-top: 5px;
        display: block;
    }

    .is-invalid {
        border-color: #dc3545 !important;
        box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25) !important;
    }

    /* Remove Perfect Scrollbar */
    .ps__rail-x,
    .ps__rail-y {
        display: none !important;
    }

    /* Simple scrollbars */
    .dropdown-menu {
        max-height: 200px;
        overflow-y: auto;
        scrollbar-width: thin;
    }

    .dropdown-menu.custom-dropdown-menus {
        max-height: 300px;
    }

    /* .userListContainer {
        max-height: 150px;
        overflow-y: auto;
    } */

    /* Cleaner hotel blocks */
    .hotel-block {
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 20px;
        background: #fff;
    }

    /* Cleaner dropdown design */
    /* .custom-dropdown .dropdown-menu {
        max-height: 180px;
        overflow-y: auto;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    } */

    /* .userListContainer {
        padding: 8px;
        max-height: 150px;
        overflow-y: auto;
    } */

    /* Simplified room configuration */
    .room-configuration-section {
        background: #f8f9fa;
        border-radius: 6px;
        padding: 15px;
        margin-top: 15px;
    }

    .dropdown-field {
        background: white;
        border-radius: 4px;
        padding: 10px;
        margin-bottom: 10px;
    }
</style>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        window.hotelManagement = {
            hotelBlockCounter: 0,

            init: function() {
                this.bindEvents();

                // Initialize dynamic validation
                if (typeof setupDynamicValidation === 'function') {
                    setupDynamicValidation();
                }

                // Setup date change listeners
                this.setupDateChangeListeners();

                // Setup person assignment validation
                this.setupPersonAssignmentValidation();

                // Check if Step 5 is accessed directly via URL parameter
                const urlParams = new URLSearchParams(window.location.search);
                const isDirectAccess = urlParams.get('step') === '5';

                // Update hotel block counter based on existing blocks
                const existingHotelBlocks = document.querySelectorAll('.hotel-block');
                this.hotelBlockCounter = existingHotelBlocks.length;

                if (existingHotelBlocks.length > 0) {
                    // Existing hotel blocks found - room configurations are already rendered in template

                    if (isDirectAccess) {

                        // Don't copy Step 4 rooming list to saved hotels when accessing directly
                    } else {
                        // Only copy Step 4 rooming list when navigating through steps
                        this.loadStep4RoomingList();
                    }
                } else {
                    // No existing blocks, add default hotel block
                    console.log('🏨 INIT: No existing blocks found, calling addHotelBlock()');
                    this.addHotelBlock();
                    // Always load Step 4 rooming list for new hotels
                    this.loadStep4RoomingList();
                }

                // Ensure room categories are loaded for all hotel blocks
                setTimeout(() => {
                    this.ensureAllRoomCategoriesLoaded();
                }, 500);

                // Preserve existing custom room assignments
                setTimeout(() => {
                    const hotelBlocks = document.querySelectorAll('.hotel-block');
                    hotelBlocks.forEach((hotelBlock, index) => {
                        const roomConfigSection = hotelBlock.querySelector(
                            '.room-configuration-section');
                        const hasCustomContent = roomConfigSection && (
                            roomConfigSection.querySelector(
                                `#custom-rooms-${hotelBlock.id}`) ||
                            roomConfigSection.innerHTML.includes(
                                'Custom Room Assignment') ||
                            roomConfigSection.querySelector('.alert.alert-info')
                        );
                        const overrideCheckbox = hotelBlock.querySelector(
                            `#override-toggle-${index}`);
                        if (hasCustomContent && overrideCheckbox) {
                            overrideCheckbox.checked = true;
                            console.log(
                                `Step 5 - Preserving custom content for hotel ${index}`
                            );
                        }
                    });
                }, 500);


                // Initialize remove button states for all hotel notes
                setTimeout(() => {
                    const hotelBlocks = document.querySelectorAll('.hotel-block');
                    hotelBlocks.forEach((hotelBlock, index) => {
                        const hotelIndex = hotelBlock.id.replace('hotel-block-', '');
                        updateRemoveButtonStates(hotelIndex);
                    });
                }, 500);
            },

            loadStep4RoomingList: function() {
                console.log('📋 loadStep4RoomingList called - starting Step 4 rooming list copy');
                setTimeout(() => {
                    console.log(
                        '📋 loadStep4RoomingList timeout reached - calling copyStep4ToAllHotels()'
                    );
                    this.copyStep4ToAllHotels();
                }, 300);



            },

            copyStep4ToAllHotels: function() {
                console.log('📋 copyStep4ToAllHotels called - looking for Step 4 container');
                const step4Container = document.querySelector('.step-4');
                if (!step4Container) {
                    console.log('📋 copyStep4ToAllHotels - No Step 4 container found, returning');
                    return;
                }
                console.log('📋 copyStep4ToAllHotels - Step 4 container found, proceeding with copy');

                const step4Fields = step4Container.querySelectorAll('.dropdown-field');
                console.log('📋 copyStep4ToAllHotels - Found Step 4 fields:', step4Fields.length);
                if (step4Fields.length === 0) {
                    console.log('📋 copyStep4ToAllHotels - No Step 4 fields found, returning');
                    return;
                }

                const hasAssignments = Array.from(step4Fields).some(field => {
                    const roomType = field.querySelector('select[name*="room_types"]');
                    const persons = field.querySelectorAll(
                        'input[name*="room_persons"]:checked');
                    return roomType && roomType.value && persons.length > 0;
                });

                if (!hasAssignments) {
                    console.log(
                        '📋 copyStep4ToAllHotels - No assignments found in Step 4 fields, returning'
                    );
                    return;
                }
                console.log(
                    '📋 copyStep4ToAllHotels - Assignments found, proceeding with copy to hotels');

                const hotelBlocks = document.querySelectorAll('.hotel-block');
                console.log('📋 copyStep4ToAllHotels - Found hotel blocks:', hotelBlocks.length);
                hotelBlocks.forEach((hotelBlock, index) => {
                    console.log(
                        `📋 copyStep4ToAllHotels - Processing hotel block ${index + 1}`);
                    const overrideCheckbox = hotelBlock.querySelector(
                        `#override-toggle-${index}`);
                    const isOverrideEnabled = overrideCheckbox ? overrideCheckbox.checked :
                        false;
                    const roomConfigSection = hotelBlock.querySelector(
                        '.room-configuration-section');
                    const hasCustomContent = roomConfigSection && (
                        roomConfigSection.querySelector(`#custom-rooms-${hotelBlock.id}`) ||
                        roomConfigSection.innerHTML.includes('Custom Room Assignment') ||
                        roomConfigSection.querySelector('.alert.alert-info')
                    );

                    if (!isOverrideEnabled && !hasCustomContent) {
                        this.copyStep4FieldsToHotel(step4Fields, hotelBlock, index);
                    } else {}
                });
            },


            loadRoomCategoriesForReadOnly: function(hotelBlock, hotelId) {
                // Load room categories for read-only hotels
                hotelBlock.querySelectorAll('.hotel-room-category').forEach(select => {
                    select.innerHTML = '<option value="">Loading categories...</option>';
                    select.disabled = true;
                });

                fetch(`{{ route('admin.bookings.hotel.room.info') }}?hotel_id=${hotelId}`, {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Content-Type': 'application/json',
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        console.log('Hotel room info response for read-only:', data);
                        if (data.success && data.data) {
                            const categories = [...new Map(data.data.map(item => [
                                item.room_category_id,
                                {
                                    id: item.room_category_id,
                                    name: item.room_category_name,
                                    encrypted_id: item.room_encrypted_category_id
                                }
                            ])).values()];

                            hotelBlock.querySelectorAll('.hotel-room-category').forEach(select => {
                                select.innerHTML =
                                    '<option value="">Choose room category...</option>';
                                categories.forEach(category => {
                                    const option = document.createElement('option');
                                    option.value = category.encrypted_id;
                                    option.textContent = category.name;
                                    select.appendChild(option);
                                });
                                select.disabled = false;
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error loading room categories for read-only hotel:', error);
                        hotelBlock.querySelectorAll('.hotel-room-category').forEach(select => {
                            select.innerHTML =
                                '<option value="">Error loading categories</option>';
                            select.disabled = true;
                        });
                    });
            },


            getRoomTypeOptions: function(selectedTypeId) {
                if (!window.savedRoomTypes) return '';

                return window.savedRoomTypes.map(roomType =>
                    `<option value="${roomType.encrypted_id}" ${roomType.encrypted_id === selectedTypeId ? 'selected' : ''}>${roomType.name}</option>`
                ).join('');
            },

            getPersonCheckboxes: function(selectedPersonIds) {
                if (!window.savedPersons) return '';

                return window.savedPersons.map(person =>
                    `<label class="form-check-label">
                        <input type="checkbox" name="hotel_room_persons[${hotelIndex}][${roomIndex}][]" value="${person.encrypted_id}"
                               ${selectedPersonIds.includes(person.encrypted_id) ? 'checked' : ''}>
                        ${person.person_name}
                    </label>`
                ).join('');
            },

            copyStep4FieldsToHotel: function(step4Fields, hotelBlock, hotelIndex) {
                console.log(`📋 copyStep4FieldsToHotel called for hotel ${hotelIndex}`);
                console.log(`📋 Step 4 fields to copy:`, step4Fields.length);
                console.log(`📋 Target hotel block:`, hotelBlock.id);

                const roomFieldsContainer = hotelBlock.querySelector('.room-fields-container');
                if (!roomFieldsContainer) {
                    console.log(`📋 No room fields container found for hotel ${hotelIndex}, returning`);
                    return;
                }
                console.log(`📋 Room fields container found for hotel ${hotelIndex}`);

                const roomConfigSection = roomFieldsContainer.querySelector(
                    '.room-configuration-section');
                console.log(`📋 Room config section found:`, !!roomConfigSection);

                if (roomConfigSection) {
                    const hasCustomContent = roomConfigSection.querySelector(
                            `#custom-rooms-${hotelBlock.id}`) ||
                        roomConfigSection.innerHTML.includes('Custom Room Assignment') ||
                        roomConfigSection.querySelector('.alert.alert-info');
                    console.log(`📋 Has custom content:`, !!hasCustomContent);
                    if (hasCustomContent) {
                        console.log(`📋 Skipping copy for hotel ${hotelIndex} - has custom content`);
                        return;
                    }
                }

                const overrideToggle = roomFieldsContainer.querySelector('.row.mt-3.mb-3');
                console.log(`📋 Override toggle found:`, !!overrideToggle);

                const newRoomConfigSection = document.createElement('div');
                newRoomConfigSection.className = 'room-configuration-section';
                newRoomConfigSection.innerHTML =
                    '<h6><i class="fas fa-bed"></i> Room Configuration</h6>';
                console.log(`📋 Created new room config section for hotel ${hotelIndex}`);

                console.log(
                    `📋 Starting to copy ${step4Fields.length} Step 4 fields to hotel ${hotelIndex}`
                );
                step4Fields.forEach((field, roomIndex) => {
                    console.log(
                        `📋 Copying field ${roomIndex + 1}/${step4Fields.length} for hotel ${hotelIndex}`
                    );
                    const clonedField = field.cloneNode(true);
                    const addButtons = clonedField.querySelectorAll(
                        '.add-circle, .add-person-btn, .btn-add-person, [class*="add-person"], [class*="add-circle"],.icon-container-add,.icon-container-remove'
                    );
                    console.log(
                        `📋 Removed ${addButtons.length} add buttons from field ${roomIndex + 1}`
                    );
                    addButtons.forEach(button => button.remove());

                    const roomTitle = clonedField.querySelector(
                        'h6, .room-title, [class*="room"]');
                    if (roomTitle) {
                        roomTitle.textContent = `Room ${roomIndex + 1}`;
                        console.log(`📋 Updated room title to: Room ${roomIndex + 1}`);
                    }

                    // Update field names to be hotel-specific
                    console.log(
                        `📋 Updating field names for hotel ${hotelIndex}, room ${roomIndex}`
                    );
                    this.updateFieldNamesForHotel(clonedField, hotelIndex, roomIndex);

                    console.log(`📋 Preserving selected values for field ${roomIndex + 1}`);
                    this.preserveSelectedValues(field, clonedField);

                    const roomCategoryDiv = document.createElement('div');
                    roomCategoryDiv.className = 'col-12 col-sm-3 mt-4 mt-sm-0 text-start';
                    roomCategoryDiv.innerHTML = `
                    <label>Hotel Room Category</label>
                    <div class="form-group mb-3 me-2 w-100">
                    <select class="form-select hotel-room-category" name="hotel_room_categories[${hotelIndex}][${roomIndex}]" disabled>
                        <option value="">Select hotel first...</option>
                    </select>
                    </div>
                `;
                    console.log(
                        `📋 Created room category div for hotel ${hotelIndex}, room ${roomIndex}`
                    );

                    // Create pricing fields div
                    const pricingDiv = document.createElement('div');
                    pricingDiv.className = 'col-12 mt-3';
                    pricingDiv.innerHTML = `
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Base Price:</label>
                                    <div class="input-group">

                                        <input type="number" class="form-control room-base-price"
                                               name="hotel_room_base_price[${hotelIndex}][${roomIndex}]"
                                               value="0" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Extra Charges:</label>
                                    <div class="input-group">

                                        <input type="number" class="form-control room-extra-charges"
                                               name="hotel_room_extra_charges[${hotelIndex}][${roomIndex}]"
                                               value="0" min="0" step="0.01">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Special Discount:</label>
                                    <div class="input-group">

                                        <input type="number" class="form-control room-special-discount"
                                               name="hotel_room_special_discount[${hotelIndex}][${roomIndex}]"
                                               value="0" min="0" step="0.01">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Total Price:</label>
                                    <div class="input-group">

                                        <input type="number" class="form-control room-total-price"
                                               name="hotel_room_total_price[${hotelIndex}][${roomIndex}]"
                                               value="0" readonly>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    console.log(
                        `📋 Created pricing fields div for hotel ${hotelIndex}, room ${roomIndex}`
                    );

                    const lastCol = clonedField.querySelector('.col-12:last-child');
                    if (lastCol) {
                        // First insert room category
                        lastCol.parentNode.insertBefore(roomCategoryDiv, lastCol.nextSibling);
                        console.log(
                            `📋 Inserted room category div into field ${roomIndex + 1}`);

                        // Then insert pricing fields AFTER the room category
                        lastCol.parentNode.insertBefore(pricingDiv, roomCategoryDiv
                            .nextSibling);
                        console.log(
                            `📋 Inserted pricing div after room category for field ${roomIndex + 1}`
                        );
                    } else {
                        console.log(`📋 No last column found for field ${roomIndex + 1}`);
                    }

                    newRoomConfigSection.appendChild(clonedField);
                    console.log(`📋 Added field ${roomIndex + 1} to room config section`);
                });

                console.log(`📋 Clearing room fields container for hotel ${hotelIndex}`);
                roomFieldsContainer.innerHTML = '';

                if (overrideToggle) {
                    roomFieldsContainer.appendChild(overrideToggle);
                    console.log(`📋 Added override toggle to hotel ${hotelIndex}`);
                }

                roomFieldsContainer.appendChild(newRoomConfigSection);
                console.log(`📋 Added room config section to hotel ${hotelIndex}`);

                // Load room categories for the hotel
                console.log(`📋 Scheduling room categories load for hotel ${hotelIndex} in 100ms`);
                setTimeout(() => {
                    console.log(`📋 Loading room categories for hotel ${hotelIndex}`);
                    this.loadRoomCategories(hotelBlock);
                }, 100);

                console.log(`📋 copyStep4FieldsToHotel completed for hotel ${hotelIndex}`);

            },

            updateFieldNamesForHotel: function(clonedField, hotelIndex, roomIndex) {
                // Update room type field name to be hotel-specific
                const roomTypeSelect = clonedField.querySelector('select[name*="room_types"]');
                if (roomTypeSelect) {
                    roomTypeSelect.name = `hotel_room_types[${hotelIndex}][${roomIndex}]`;
                }

                // Update room persons field names to be hotel-specific
                const roomPersonInputs = clonedField.querySelectorAll('input[name*="room_persons"]');
                roomPersonInputs.forEach(input => {
                    input.name = `hotel_room_persons[${hotelIndex}][${roomIndex}][]`;
                });

                // Update any other room-related field names
                const roomCategorySelect = clonedField.querySelector('select[name*="room_categories"]');
                if (roomCategorySelect) {
                    roomCategorySelect.name = `hotel_room_categories[${hotelIndex}][${roomIndex}]`;
                }
            },

            preserveSelectedValues: function(originalField, clonedField) {
                const originalRoomType = originalField.querySelector('select[name*="room_types"]');
                const clonedRoomType = clonedField.querySelector('select[name*="room_types"]');
                if (originalRoomType && clonedRoomType && originalRoomType.value) {
                    clonedRoomType.value = originalRoomType.value;
                    clonedRoomType.dispatchEvent(new Event('change'));
                }

                const originalPersons = originalField.querySelectorAll('input[name*="room_persons"]');
                const clonedPersons = clonedField.querySelectorAll('input[name*="room_persons"]');
                originalPersons.forEach(originalPerson => {
                    if (originalPerson.checked) {
                        const matchingCloned = Array.from(clonedPersons).find(cb => cb.value ===
                            originalPerson.value);
                        if (matchingCloned) {
                            matchingCloned.checked = true;
                            matchingCloned.dispatchEvent(new Event('change'));
                        }
                    }
                });

                const clonedButton = clonedField.querySelector('.custom-dropdown button span');
                if (clonedButton) {
                    const selectedPersons = Array.from(clonedField.querySelectorAll(
                        'input[name*="room_persons"]:checked')).map(cb => cb.dataset.personName);
                    clonedButton.textContent = selectedPersons.length > 0 ?
                        `${selectedPersons.join(', ')}` :
                        'Select';
                }
            },

            bindEvents: function() {
                const addHotelBtn = document.getElementById('add-hotel-btn');
                if (addHotelBtn && !addHotelBtn.dataset.listenerAttached) {
                    addHotelBtn.addEventListener('click', () => {
                        console.log(
                            '🏨 BUTTON: Add Hotel button clicked, calling addHotelBlock()');
                        this.addHotelBlock();
                    });
                    addHotelBtn.dataset.listenerAttached = 'true';
                }

                // Add event listener for hotel selection changes
                document.addEventListener('change', (e) => {
                    if (e.target.classList.contains('hotel-select')) {
                        const hotelBlock = e.target.closest('.hotel-block');
                        if (hotelBlock) {
                            this.loadRoomCategories(hotelBlock);
                        }
                    }
                });

                // Add Select2 change event listener for hotel dropdowns
                $(document).on('change', '.select2-hotel', (e) => {
                    const hotelBlock = $(e.target).closest('.hotel-block')[0];
                    if (hotelBlock) {
                        this.loadRoomCategories(hotelBlock);
                    }
                });

                document.getElementById('hotel-blocks-container').addEventListener('click', (e) => {
                    if (e.target.classList.contains('remove-hotel-btn')) {
                        this.removeHotelBlock(e.target);
                    }
                });

                document.getElementById('hotel-blocks-container').addEventListener('change', (e) => {
                    if (e.target.classList.contains('hotel-select')) {
                        this.handleHotelSelection(e.target);
                    } else if (e.target.id && e.target.id.startsWith('override-toggle-')) {
                        this.handleOverrideToggle(e.target);
                    }
                });
            },

            handleHotelSelection: function(selectElement) {
                const hotelId = selectElement.value;
                const hotelBlock = selectElement.closest('.hotel-block');

                if (hotelId) {
                    this.loadRoomCategories(hotelBlock);
                    const customRoomsContainer = hotelBlock.querySelector(
                        `#custom-rooms-${hotelBlock.id}`);
                    if (customRoomsContainer) {
                        const customRoomCategorySelects = customRoomsContainer.querySelectorAll(
                            '.hotel-room-category');
                        customRoomCategorySelects.forEach((select, index) => {
                            select.innerHTML =
                                '<option value="">Loading categories...</option>';
                            select.disabled = true;
                            this.loadRoomCategoriesForCustomRoom(hotelBlock.id, index, hotelId);
                        });
                    }
                } else {
                    this.disableRoomCategories(hotelBlock);
                    const customRoomsContainer = hotelBlock.querySelector(
                        `#custom-rooms-${hotelBlock.id}`);
                    if (customRoomsContainer) {
                        const customRoomCategorySelects = customRoomsContainer.querySelectorAll(
                            '.hotel-room-category');
                        customRoomCategorySelects.forEach(select => {
                            select.innerHTML =
                                '<option value="">Select hotel first...</option>';
                            select.disabled = true;
                        });
                    }
                }
            },

            handleOverrideToggle: function(checkbox) {
                const hotelBlock = checkbox.closest('.hotel-block');
                const isOverrideEnabled = checkbox.checked;

                if (isOverrideEnabled) {
                    this.showCustomRoomAssignment(hotelBlock);
                } else {
                    // Hide custom room assignment
                    this.hideCustomRoomAssignment(hotelBlock);

                    // Restore Step 4 rooming list after a short delay
                    setTimeout(() => {
                        const step4Container = document.querySelector('.step-4');
                        if (step4Container) {
                            const step4Fields = step4Container.querySelectorAll(
                                '.dropdown-field');
                            if (step4Fields.length > 0) {
                                // Get hotel index for proper room category loading
                                const hotelIndex = Array.from(document.querySelectorAll(
                                    '.hotel-block')).indexOf(hotelBlock);
                                this.copyStep4FieldsToHotel(step4Fields, hotelBlock,
                                    hotelIndex);
                            }
                        }
                    }, 300);
                }
            },

            showCustomRoomAssignment: function(hotelBlock) {
                const roomConfigContainer = hotelBlock.querySelector('.room-configuration-section');
                if (roomConfigContainer) {
                    roomConfigContainer.innerHTML = `
                    <h6><i class="fas fa-bed"></i> Custom Room Assignment</h6>
                    <div class="alert alert-info">
                        <p><strong>Override Mode:</strong> You can now customize room assignments specifically for this hotel.</p>
                        <p>Use the fields below to assign different persons and room types for this hotel only.</p>
                            </div>
                    <div class="row">
                        <div class="col-12">
                            <button type="button" class="btn btn-primary btn-sm" onclick="hotelManagement.addCustomRoom('${hotelBlock.id}')">
                                <i class="fas fa-plus"></i> Add Custom Room
                            </button>
                        </div>
                    </div>
                    <div id="custom-rooms-${hotelBlock.id}">
                        <!-- Custom rooms will be added here -->
                        </div>
            `;

                    // RESTORE: Check if there's a copy to restore from
                    const copyData = hotelBlock.dataset.customRoomCopy;
                    if (copyData) {
                        try {
                            const customRoomData = JSON.parse(copyData);
                            console.log('🔄 Restoring from copy:', customRoomData);

                            // Restore each custom room from the copy
                            customRoomData.forEach((roomData, index) => {
                                this.addCustomRoom(hotelBlock.id, roomData);
                            });
                        } catch (e) {
                            console.error('Error parsing copied custom room data:', e);
                        }
                    } else {
                        console.log('📋 No copy found, starting with empty custom rooms');
                    }

                    const hotelSelect = hotelBlock.querySelector('.hotel-select');
                    if (hotelSelect && hotelSelect.value) {
                        this.loadRoomCategories(hotelBlock);
                    }
                }
            },

            hideCustomRoomAssignment: function(hotelBlock) {
                // COPY: Store current custom room data before clearing
                const customRoomFields = hotelBlock.querySelectorAll('.custom-room-field');
                const customRoomData = [];

                customRoomFields.forEach((field, index) => {
                    const roomType = field.querySelector('select[name*="custom_room_types"]');
                    const roomCategory = field.querySelector(
                        'select[name*="custom_room_categories"]');
                    const roomPersons = field.querySelectorAll(
                        'input[name*="custom_room_persons"]:checked');

                    customRoomData.push({
                        roomType: roomType ? roomType.value : '',
                        roomCategory: roomCategory ? roomCategory.value : '',
                        persons: Array.from(roomPersons).map(input => input.value)
                    });
                });

                // Store the copy in the hotel block for later restoration
                if (customRoomData.length > 0) {
                    hotelBlock.dataset.customRoomCopy = JSON.stringify(customRoomData);
                    console.log('📋 Copied custom room data:', customRoomData);
                } else {
                    // If no custom rooms exist, keep any existing copy
                    console.log('📋 No custom rooms to copy, keeping existing copy if any');
                }

                // Clear the room configuration section
                const roomConfigContainer = hotelBlock.querySelector('.room-configuration-section');
                if (roomConfigContainer) {
                    roomConfigContainer.innerHTML =
                        '<h6><i class="fas fa-bed"></i> Room Configuration</h6><p class="text-muted"><i class="fas fa-spinner fa-spin"></i> Restoring rooming list...</p>';
                }

                // Remove any custom room fields
                customRoomFields.forEach(field => field.remove());

                // Remove custom rooms container if it exists
                const customRoomsContainer = hotelBlock.querySelector('#custom-rooms-' + hotelBlock.id);
                if (customRoomsContainer) {
                    customRoomsContainer.remove();
                }

                // Remove any custom room assignment alerts
                const alerts = hotelBlock.querySelectorAll('.alert.alert-info');
                alerts.forEach(alert => alert.remove());
            },

            enableRoomCategories: function(hotelBlock) {
                const dropdowns = hotelBlock.querySelectorAll('.hotel-room-category');
                dropdowns.forEach(dropdown => {
                    dropdown.disabled = false;
                    dropdown.innerHTML = '<option value="">Choose room category...</option>';
                });
            },

            disableRoomCategories: function(hotelBlock) {
                const dropdowns = hotelBlock.querySelectorAll('.hotel-room-category');
                dropdowns.forEach(dropdown => {
                    dropdown.disabled = true;
                    dropdown.innerHTML = '<option value="">Select hotel first...</option>';
                });
            },

            ensureAllRoomCategoriesLoaded: function() {
                const hotelBlocks = document.querySelectorAll('.hotel-block');

                hotelBlocks.forEach((hotelBlock, index) => {

                    // Check if this hotel has saved room category dropdowns (not custom rooms)
                    const savedRoomCategorySelects = hotelBlock.querySelectorAll(
                        '.hotel-room-category:not(.custom-room-category)');

                    if (savedRoomCategorySelects.length > 0) {
                        // Check if categories are already loaded
                        const firstSelect = savedRoomCategorySelects[0];
                        const hasCategories = firstSelect.options.length > 1 && !firstSelect
                            .disabled;


                        // For saved hotels, don't make AJAX calls - categories are already rendered
                        const isSavedHotel = !hotelBlock.querySelector('.hotel-select') &&
                            hotelBlock.querySelector('input[name="hotel_id[]"]');

                        if (isSavedHotel) {
                            // For saved hotels, just verify selections are properly set
                            this.verifySavedHotelSelections(hotelBlock);
                        } else if (!hasCategories) {
                            this.loadRoomCategories(hotelBlock);
                        } else {}
                    } else {}
                });
            },

            verifySavedHotelSelections: function(hotelBlock) {

                // For saved hotels, the categories and selections are already rendered in the template
                // Just verify that the selections are properly set
                const categorySelects = hotelBlock.querySelectorAll('.hotel-room-category');
                let properlySet = 0;

                categorySelects.forEach((select, index) => {
                    if (select.value && select.value !== '') {
                        properlySet++;
                    } else {}
                });

            },

            updateOverridePersonFields: function() {

                // Get current booking persons from the global state
                const currentPersons = window.BookingFormManager?.state?.currentBookingPersons || [];

                if (currentPersons.length === 0) {
                    return;
                }

                // Update all custom room person dropdowns
                const customRoomPersonDropdowns = document.querySelectorAll('ul.dropdown-menu');
                customRoomPersonDropdowns.forEach(dropdown => {
                    // Check if this is a custom room person dropdown
                    const checkboxes = dropdown.querySelectorAll(
                        'input[name*="custom_room_persons"]');
                    if (checkboxes.length > 0) {
                        // Clear existing options
                        dropdown.innerHTML = '';

                        // Add new person options
                        currentPersons.forEach((person, index) => {
                            const li = document.createElement('li');
                            li.innerHTML = `
                                <input type="checkbox" name="${checkboxes[0].name}" value="${person.id}">
                                <label style="cursor: pointer; margin-top: 10px;">${person.person_name}</label>
                            `;
                            dropdown.appendChild(li);
                        });
                    }
                });

            },

            getPreviousHotelCheckoutDate: function() {
                // Get all existing hotel blocks
                const hotelBlocks = document.querySelectorAll('.hotel-block');
                if (hotelBlocks.length === 0) return null;

                // Get the last hotel block's check-out date
                const lastHotelBlock = hotelBlocks[hotelBlocks.length - 1];
                const checkoutInput = lastHotelBlock.querySelector(
                    'input[name="hotel_check_out_date[]"]');

                if (checkoutInput && checkoutInput.value) {
                    return checkoutInput.value;
                }

                return null;
            },

            getNextDay: function(dateString) {
                const date = new Date(dateString);
                date.setDate(date.getDate());
                return date.toISOString().split('T')[0];
            },

            setupDateChangeListeners: function() {
                // Listen for check-out date changes to update next hotel's check-in date
                document.addEventListener('change', function(e) {
                    if (e.target.matches('input[name="hotel_check_out_date[]"]')) {
                        const changedHotelBlock = e.target.closest('.hotel-block');
                        const allHotelBlocks = document.querySelectorAll('.hotel-block');
                        const changedIndex = Array.from(allHotelBlocks).indexOf(
                            changedHotelBlock);

                        // Update check-in date for the next hotel block
                        const nextHotelBlock = allHotelBlocks[changedIndex + 1];
                        if (nextHotelBlock && e.target.value) {
                            const nextCheckinInput = nextHotelBlock.querySelector(
                                'input[name="hotel_check_in_date[]"]');
                            if (nextCheckinInput) {
                                const suggestedDate = hotelManagement.getNextDay(e.target
                                    .value);
                                nextCheckinInput.value = suggestedDate;
                            }
                        }
                    }
                });
            },

            // Hotel date validation functions
            validateHotelDates: function() {
                // Add validation for all hotel date inputs
                document.addEventListener('blur', function(e) {
                    if (e.target.matches('input[name="hotel_check_in_date[]"]')) {
                        hotelManagement.validateCheckInDate(e.target);
                    }
                    if (e.target.matches('input[name="hotel_check_out_date[]"]')) {
                        hotelManagement.validateCheckOutDate(e.target);
                    }
                }, true);
            },

            // Get booking date range from step 3
            getBookingDateRange: function() {
                const tripStartDate = $('#trip_start_date').val();
                const tripEndDate = $('#trip_end_date').val();
                return {
                    start: tripStartDate,
                    end: tripEndDate
                };
            },

            // Validate hotel dates against booking date range
            validateHotelDateRange: function(dateInput) {
                const dateValue = dateInput.value;
                if (!dateValue) return true; // Let required validation handle empty values

                const bookingRange = this.getBookingDateRange();
                if (!bookingRange.start || !bookingRange.end) {
                    return true; // Can't validate without booking dates
                }

                const dateObj = new Date(dateValue);
                const startDateObj = new Date(bookingRange.start);
                const endDateObj = new Date(bookingRange.end);

                if (dateObj < startDateObj || dateObj > endDateObj) {
                    this.showHotelDateRangeError(dateInput,
                        `Date must be between ${bookingRange.start} and ${bookingRange.end}`);
                    return false;
                } else {
                    this.clearHotelDateRangeError(dateInput);
                    return true;
                }
            },

            showHotelDateRangeError: function(input, message) {
                this.clearHotelDateRangeError(input);
                const errorDiv = document.createElement('div');
                errorDiv.className = 'hotel-date-range-error text-danger small mt-1';
                errorDiv.textContent = message;
                input.parentNode.appendChild(errorDiv);
                input.classList.add('is-invalid');
            },

            clearHotelDateRangeError: function(input) {
                const existingError = input.parentNode.querySelector('.hotel-date-range-error');
                if (existingError) {
                    existingError.remove();
                }
                input.classList.remove('is-invalid');
            },

            validateCheckInDate: function(checkInInput) {
                const checkInDate = new Date(checkInInput.value);
                const today = new Date();
                today.setHours(0, 0, 0, 0);

                // Clear previous errors
                this.clearDateError(checkInInput);
                this.clearHotelDateRangeError(checkInInput);

                if (!checkInInput.value) return true;

                // Check if date is in the past
                if (checkInDate < today) {
                    this.showDateError(checkInInput, 'Check-in date cannot be in the past');
                    return false;
                }

                // Validate against booking date range
                if (!this.validateHotelDateRange(checkInInput)) {
                    return false;
                }

                // Check if check-out date exists and is valid
                const hotelBlock = checkInInput.closest('.hotel-block');
                const checkOutInput = hotelBlock.querySelector('input[name="hotel_check_out_date[]"]');

                if (checkOutInput && checkOutInput.value) {
                    const checkOutDate = new Date(checkOutInput.value);
                    if (checkOutDate <= checkInDate) {
                        this.showDateError(checkOutInput, 'Check-out date must be after check-in date');
                        return false;
                    }
                }

                return true;
            },

            validateCheckOutDate: function(checkOutInput) {
                const checkOutDate = new Date(checkOutInput.value);
                const today = new Date();
                today.setHours(0, 0, 0, 0);

                // Clear previous errors
                this.clearDateError(checkOutInput);
                this.clearHotelDateRangeError(checkOutInput);

                if (!checkOutInput.value) return true;

                // Check if date is in the past
                if (checkOutDate < today) {
                    this.showDateError(checkOutInput, 'Check-out date cannot be in the past');
                    return false;
                }

                // Validate against booking date range
                if (!this.validateHotelDateRange(checkOutInput)) {
                    return false;
                }

                // Check if check-in date exists and is valid
                const hotelBlock = checkOutInput.closest('.hotel-block');
                const checkInInput = hotelBlock.querySelector('input[name="hotel_check_in_date[]"]');

                if (checkInInput && checkInInput.value) {
                    const checkInDate = new Date(checkInInput.value);
                    if (checkOutDate <= checkInDate) {
                        this.showDateError(checkOutInput, 'Check-out date must be after check-in date');
                        return false;
                    }
                }

                return true;
            },

            showDateError: function(input, message) {
                // Remove existing error
                this.clearDateError(input);

                // Add error styling
                input.classList.add('is-invalid');

                // Create error div
                const errorDiv = document.createElement('div');
                errorDiv.className = 'hotel-date-error text-danger small mt-1';
                errorDiv.textContent = message;
                errorDiv.style.color = '#dc3545';
                errorDiv.style.fontSize = '12px';
                errorDiv.style.marginTop = '5px';

                // Insert after the input
                input.parentNode.insertBefore(errorDiv, input.nextSibling);
            },

            clearDateError: function(input) {
                // Remove error styling
                input.classList.remove('is-invalid');

                // Remove error message
                const existingError = input.parentNode.querySelector('.hotel-date-error');
                if (existingError) {
                    existingError.remove();
                }
            },

            addDateValidationToHotelBlock: function(hotelBlock) {
                // Add blur event listeners to date inputs in this hotel block
                const checkInInput = hotelBlock.querySelector('input[name="hotel_check_in_date[]"]');
                const checkOutInput = hotelBlock.querySelector('input[name="hotel_check_out_date[]"]');

                // Set minimum date to today for both inputs
                const today = new Date().toISOString().split('T')[0];
                if (checkInInput) {
                    checkInInput.min = today;
                    checkInInput.addEventListener('blur', () => {
                        this.validateCheckInDate(checkInInput);
                    });
                }

                if (checkOutInput) {
                    checkOutInput.min = today;
                    checkOutInput.addEventListener('blur', () => {
                        this.validateCheckOutDate(checkOutInput);
                    });
                }
            },

            // Validate all hotel dates before form submission
            validateAllHotelDates: function() {
                const allHotelBlocks = document.querySelectorAll('.hotel-block');
                let allValid = true;

                allHotelBlocks.forEach(hotelBlock => {
                    const checkInInput = hotelBlock.querySelector(
                        'input[name="hotel_check_in_date[]"]');
                    const checkOutInput = hotelBlock.querySelector(
                        'input[name="hotel_check_out_date[]"]');

                    if (checkInInput && checkInInput.value) {
                        if (!this.validateCheckInDate(checkInInput)) {
                            allValid = false;
                        }
                    }

                    if (checkOutInput && checkOutInput.value) {
                        if (!this.validateCheckOutDate(checkOutInput)) {
                            allValid = false;
                        }
                    }
                });

                return allValid;
            },

            validatePersonRoomAssignment: function(hotelBlock) {
                console.log('🏨 Validating person-room assignments for hotel block');

                // Get all person checkboxes in this hotel block
                const personCheckboxes = hotelBlock.querySelectorAll(
                    'input[name*="room_persons"]:checked, input[name*="custom_room_persons"]:checked'
                );
                const assignedPersons = new Set();
                const duplicatePersons = new Set();

                // Check for duplicates within this hotel
                personCheckboxes.forEach(checkbox => {
                    const personId = checkbox.value;
                    if (assignedPersons.has(personId)) {
                        duplicatePersons.add(personId);
                        console.log(
                            `🏨 Person ${personId} is assigned to multiple rooms in the same hotel`
                        );
                    } else {
                        assignedPersons.add(personId);
                    }
                });

                // Show error for duplicate assignments
                if (duplicatePersons.size > 0) {
                    this.showPersonAssignmentError(hotelBlock, Array.from(duplicatePersons));
                    return false;
                } else {
                    this.clearPersonAssignmentError(hotelBlock);
                    return true;
                }
            },

            validateAllPersonAssignments: function() {
                console.log('🏨 Validating all person assignments across all hotels');

                const allHotelBlocks = document.querySelectorAll('.hotel-block');
                let hasErrors = false;

                allHotelBlocks.forEach((hotelBlock, index) => {
                    const isValid = this.validatePersonRoomAssignment(hotelBlock);
                    if (!isValid) {
                        hasErrors = true;
                        console.log(`🏨 Hotel block ${index + 1} has person assignment errors`);
                    }
                });

                return !hasErrors;
            },

            showPersonAssignmentError: function(hotelBlock, duplicatePersonIds) {
                // Remove existing error messages
                this.clearPersonAssignmentError(hotelBlock);

                // Create error message
                const errorDiv = document.createElement('div');
                errorDiv.className = 'alert alert-danger person-assignment-error';
                errorDiv.innerHTML = `
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>Person Assignment Error:</strong>
                    The following person(s) are assigned to multiple rooms in this hotel.
                    Each person can only be assigned to one room per hotel.
                    <ul>
                        ${duplicatePersonIds.map(id => `<li>Person ID: ${id}</li>`).join('')}
                    </ul>
                `;

                // Insert error message at the top of the hotel block
                const hotelDetailsSection = hotelBlock.querySelector('.hotel-details-section');
                if (hotelDetailsSection) {
                    hotelDetailsSection.insertBefore(errorDiv, hotelDetailsSection.firstChild);
                }

                console.log('🏨 Person assignment error displayed');
            },

            clearPersonAssignmentError: function(hotelBlock) {
                const existingError = hotelBlock.querySelector('.person-assignment-error');
                if (existingError) {
                    existingError.remove();
                    console.log('🏨 Person assignment error cleared');
                }
            },

            setupPersonAssignmentValidation: function() {
                // Listen for person checkbox changes
                document.addEventListener('change', function(e) {
                    if (e.target.matches(
                            'input[name*="room_persons"], input[name*="custom_room_persons"]'
                        )) {
                        const hotelBlock = e.target.closest('.hotel-block');
                        if (hotelBlock) {
                            // Validate person assignments for this hotel
                            hotelManagement.validatePersonRoomAssignment(hotelBlock);
                        }
                    }
                });
            },

            loadRoomCategories: function(hotelBlock) {
                const hotelSelect = hotelBlock.querySelector('.hotel-select');
                const hiddenInput = hotelBlock.querySelector('input[name="hotel_id[]"]');
                const hotelId = hotelSelect ? hotelSelect.value : (hiddenInput ? hiddenInput.value :
                    null);

                console.log('🏨 loadRoomCategories called for hotel block:', hotelBlock);
                console.log('🏨 hotelSelect found:', !!hotelSelect);
                console.log('🏨 hiddenInput found:', !!hiddenInput);
                console.log('🏨 hotelId:', hotelId);

                if (!hotelId) {
                    console.log('🏨 No hotel selected, disabling room categories');
                    this.disableRoomCategories(hotelBlock);
                    return;
                }

                console.log('Loading room categories for hotel:', hotelId);
                hotelBlock.querySelectorAll('.hotel-room-category').forEach(select => {
                    select.innerHTML = '<option value="">Loading categories...</option>';
                    select.disabled = true;
                });

                fetch(`{{ route('admin.bookings.hotel.room.info') }}?hotel_id=${hotelId}`, {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Content-Type': 'application/json',
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        console.log('Hotel room info response:', data);
                        if (data.success && data.data) {
                            const categories = [...new Map(data.data.map(item => [
                                item.room_category_id,
                                {
                                    id: item.room_category_id,
                                    name: item.room_category_name,
                                    encrypted_id: item.room_encrypted_category_id
                                }
                            ])).values()];

                            hotelBlock.querySelectorAll('.hotel-room-category').forEach(select => {
                                select.innerHTML =
                                    '<option value="">Select room category...</option>';
                                select.disabled = false;
                                categories.forEach(category => {
                                    const option = document.createElement('option');
                                    option.value = category.encrypted_id;
                                    option.textContent = category.name;
                                    select.appendChild(option);
                                });
                            });
                        } else {
                            console.error('Failed to load room categories:', data.message);
                            this.disableRoomCategories(hotelBlock);
                        }
                    })
                    .catch(error => {
                        console.error('Error loading room categories:', error);
                        this.disableRoomCategories(hotelBlock);
                    });
            },

            loadRoomCategoriesForCustomRoom: function(hotelBlockId, roomIndex, hotelId, savedCategory =
                null) {
                console.log('🏨 Loading room categories for custom room:', hotelBlockId, roomIndex,
                    hotelId);

                if (!hotelId) {
                    console.error('🏨 No hotel ID provided for custom room category loading');
                    return;
                }

                const hotelBlock = document.getElementById(hotelBlockId);
                if (!hotelBlock) {
                    console.error('🏨 Hotel block not found:', hotelBlockId);
                    return;
                }

                const customRoomsContainer = hotelBlock.querySelector(`#custom-rooms-${hotelBlockId}`);
                if (!customRoomsContainer) {
                    console.error('🏨 Custom rooms container not found');
                    return;
                }

                const roomCategorySelect = customRoomsContainer.querySelector(
                    `select[name="custom_room_categories[${hotelBlockId}][${roomIndex}]"]`
                );

                if (!roomCategorySelect) {
                    console.error('🏨 Room category select not found for:',
                        `custom_room_categories[${hotelBlockId}][${roomIndex}]`);
                    return;
                }

                roomCategorySelect.innerHTML = '<option value="">Loading categories...</option>';
                roomCategorySelect.disabled = true;

                fetch(`{{ route('admin.bookings.hotel.room.info') }}?hotel_id=${hotelId}`, {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Content-Type': 'application/json',
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        console.log('🏨 Hotel room info response for custom room:', data);
                        if (data.success && data.data) {
                            const categories = [...new Map(data.data.map(item => [
                                item.room_category_id,
                                {
                                    id: item.room_category_id,
                                    name: item.room_category_name,
                                    encrypted_id: item.room_encrypted_category_id
                                }
                            ])).values()];

                            roomCategorySelect.innerHTML =
                                '<option value="">Select room category...</option>';
                            roomCategorySelect.disabled = false;
                            categories.forEach(category => {
                                const option = document.createElement('option');
                                option.value = category.encrypted_id;
                                option.textContent = category.name;
                                roomCategorySelect.appendChild(option);
                            });

                            // Set saved category if provided
                            if (savedCategory && roomCategorySelect.options.length > 1) {
                                roomCategorySelect.value = savedCategory;
                                console.log('🏨 Restored room category:', savedCategory);
                            }
                        } else {
                            console.error('🏨 Failed to load room categories for custom room:', data
                                .message);
                            roomCategorySelect.innerHTML =
                                '<option value="">Error loading categories</option>';
                            roomCategorySelect.disabled = true;
                        }
                    })
                    .catch(error => {
                        console.error('🏨 Error loading room categories for custom room:', error);
                        roomCategorySelect.innerHTML =
                            '<option value="">Error loading categories</option>';
                        roomCategorySelect.disabled = true;
                    });
            },

            addHotelBlock: function() {
                console.log('🏨 addHotelBlock called - Counter:', this.hotelBlockCounter);
                const container = document.getElementById('hotel-blocks-container');
                const hotelBlockId = `hotel-block-${this.hotelBlockCounter}`;

                // Get the previous hotel's check-out date and calculate suggested check-in date
                const previousCheckoutDate = this.getPreviousHotelCheckoutDate();
                const suggestedCheckinDate = previousCheckoutDate ? this.getNextDay(
                    previousCheckoutDate) : '';

                // Always create editable dropdown for new hotels
                let hotelSelectionHtml = `
                <div class="hotel-selection">
                    <label for="hotel-select-${this.hotelBlockCounter}">Select Hotel:</label>
                    <select class="hotel-select select2-hotel" id="hotel-select-${this.hotelBlockCounter}" name="hotel_id[]" required>
                        <option value="">Choose a hotel...</option>
                        @foreach ($all_hotels_for_dropdown as $hotel)
                            <option value="{{ $hotel['id'] }}">{{ $hotel['name'] }}</option>
                        @endforeach
                    </select>
                </div>`;

                const hotelBlockHtml = `
                <div class="hotel-block" id="${hotelBlockId}">
                    <div class="hotel-block-header">
                        <h4 class="hotel-block-title">Hotel ${this.hotelBlockCounter + 1}</h4>
                        <div class="hotel-actions">
                            <button type="button" class="duplicate-hotel-btn btn btn-outline-primary btn-sm me-2"
                                    onclick="duplicateHotel(${this.hotelBlockCounter})" title="Duplicate this hotel booking">
                                <i class="fas fa-copy"></i> Duplicate
                            </button>
                            <button type="button" class="remove-hotel-btn" ${this.hotelBlockCounter === 0 ? 'disabled' : ''}>
                                <i class="fas fa-trash"></i> Remove
                            </button>
                        </div>
                </div>
                    ${hotelSelectionHtml}
                    <div class="hotel-details-section">
                        <h6><i class="fas fa-info-circle"></i> Hotel Details</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="hotel-checkin-date-${this.hotelBlockCounter}">Check-in Date:</label>
                                    <input type="date" class="form-control" id="hotel-checkin-date-${this.hotelBlockCounter}" name="hotel_check_in_date[]" value="${suggestedCheckinDate}" required>
            </div>
                </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="hotel-checkout-date-${this.hotelBlockCounter}">Check-out Date:</label>
                                    <input type="date" class="form-control" id="hotel-checkout-date-${this.hotelBlockCounter}" name="hotel_check_out_date[]" required>
            </div>
                </div>
                </div>
                        <!-- Hotel Additional Information Accordion -->
                        <div class="hotel-additional-info-accordion">
                            <style>
                                .hotel-additional-info-accordion .accordion-button {
                                    font-size: 14px !important;
                                    font-weight: 500 !important;
                                    padding: 12px 16px !important;
                                }
                                .hotel-additional-info-accordion .accordion-body {
                                    font-size: 14px !important;
                                    padding: 16px !important;
                                }
                                .hotel-additional-info-accordion .form-group label {
                                    font-size: 13px !important;
                                    font-weight: 500 !important;
                                    margin-bottom: 6px !important;
                                }
                                .hotel-additional-info-accordion .form-control {
                                    font-size: 14px !important;
                                }
                            </style>
                            <div class="accordion" id="hotelAccordion${this.hotelBlockCounter}">

                                <!-- Extra Charges Accordion Item -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="extraChargesHeader${this.hotelBlockCounter}">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#extraChargesCollapse${this.hotelBlockCounter}"
                                                aria-expanded="false" aria-controls="extraChargesCollapse${this.hotelBlockCounter}">
                                            <i class="fas fa-plus-circle me-2"></i> Extra Charges
                                        </button>
                                    </h2>
                                    <div id="extraChargesCollapse${this.hotelBlockCounter}" class="accordion-collapse collapse"
                                         aria-labelledby="extraChargesHeader${this.hotelBlockCounter}" data-bs-parent="#hotelAccordion${this.hotelBlockCounter}">
                                        <div class="accordion-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="hotel-extra-charges-${this.hotelBlockCounter}">Extra Charges Amount:</label>
                                                        <input type="number" class="form-control" id="hotel-extra-charges-${this.hotelBlockCounter}"
                                                               name="hotel_extra_charges[]" value="0" min="0" step="0.01">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="hotel-extra-charges-comments-${this.hotelBlockCounter}">Extra Charges Comments:</label>
                                                        <textarea class="form-control" id="hotel-extra-charges-comments-${this.hotelBlockCounter}"
                                                                  name="hotel_extra_charges_comments[]" rows="3"
                                                                  placeholder="Comments for extra charges"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Special Discount Accordion Item -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="specialDiscountHeader${this.hotelBlockCounter}">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#specialDiscountCollapse${this.hotelBlockCounter}"
                                                aria-expanded="false" aria-controls="specialDiscountCollapse${this.hotelBlockCounter}">
                                            <i class="fas fa-percentage me-2"></i> Special Discount
                                        </button>
                                    </h2>
                                    <div id="specialDiscountCollapse${this.hotelBlockCounter}" class="accordion-collapse collapse"
                                         aria-labelledby="specialDiscountHeader${this.hotelBlockCounter}" data-bs-parent="#hotelAccordion${this.hotelBlockCounter}">
                                        <div class="accordion-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="hotel-special-discount-${this.hotelBlockCounter}">Special Discount Amount:</label>
                                                        <input type="number" class="form-control" id="hotel-special-discount-${this.hotelBlockCounter}"
                                                               name="hotel_special_discount[]" value="0" min="0" step="0.01">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="hotel-special-discount-comments-${this.hotelBlockCounter}">Special Discount Comments:</label>
                                                        <textarea class="form-control" id="hotel-special-discount-comments-${this.hotelBlockCounter}"
                                                                  name="hotel_special_discount_comments[]" rows="3"
                                                                  placeholder="Comments for special discount"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Hotel Notes Accordion Item -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="hotelNotesHeader${this.hotelBlockCounter}">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#hotelNotesCollapse${this.hotelBlockCounter}"
                                                aria-expanded="false" aria-controls="hotelNotesCollapse${this.hotelBlockCounter}">
                                            <i class="fas fa-sticky-note me-2"></i> Hotel Notes
                                        </button>
                                    </h2>
                                    <div id="hotelNotesCollapse${this.hotelBlockCounter}" class="accordion-collapse collapse"
                                         aria-labelledby="hotelNotesHeader${this.hotelBlockCounter}" data-bs-parent="#hotelAccordion${this.hotelBlockCounter}">
                                        <div class="accordion-body">
                                            <div class="form-group hotel-notes-section">
                                                <div class="hotel-notes-container" id="hotel-notes-container-${this.hotelBlockCounter}">
                                                    <div class="hotel-note-item">
                                                        <div class="input-group">
                                                            <textarea class="form-control" name="hotel_specific_notes[${this.hotelBlockCounter}][]"
                                                                      rows="3" placeholder="Enter hotel-specific note..."></textarea>
                                                            <button type="button" class="remove-note-btn disabled"
                                                                    onclick="removeHotelNote(${this.hotelBlockCounter}, this)" disabled
                                                                    title="At least one note is required">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <button type="button" class="add-note-btn" onclick="addHotelNote(${this.hotelBlockCounter})">
                                                    <i class="fas fa-plus"></i> Add Note
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="room-fields-container" id="room-fields-${this.hotelBlockCounter}">
                        <div class="row mt-3 mb-3">
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" style="left:30px;" id="override-toggle-${this.hotelBlockCounter}" name="override_rooming_list[${this.hotelBlockCounter}]" value="1">
                                    <label class="form-check-label" for="override-toggle-${this.hotelBlockCounter}">
                                        <strong>Override rooming list for this hotel</strong>
                                        <small class="text-muted d-block">Enable to customize room assignments specifically for this hotel</small>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="room-configuration-section">
                            <h6><i class="fas fa-bed"></i> Room Configuration</h6>
                            <div id="room-configuration-${this.hotelBlockCounter}">
                                <p class="text-muted">Loading rooming list...</p>
                            </div>
                        </div>
                    </div>
                </div>
        `;

                container.insertAdjacentHTML('beforeend', hotelBlockHtml);
                const newHotelBlock = document.getElementById(hotelBlockId);

                // Add date validation to the new hotel block
                this.addDateValidationToHotelBlock(newHotelBlock);

                const step4Container = document.querySelector('.step-4');
                if (step4Container) {
                    const step4Fields = step4Container.querySelectorAll('.dropdown-field');
                    if (step4Fields.length > 0) {
                        const overrideCheckbox = newHotelBlock.querySelector(
                            `#override-toggle-${this.hotelBlockCounter}`);
                        const isOverrideEnabled = overrideCheckbox ? overrideCheckbox.checked : false;
                        if (!isOverrideEnabled) {
                            this.copyStep4FieldsToHotel(step4Fields, newHotelBlock, this
                                .hotelBlockCounter);
                        }
                    }
                }
                console.log('🏨 addHotelBlock completed - New counter will be:', this
                    .hotelBlockCounter + 1);
                this.hotelBlockCounter++;
                this.updateRemoveButtons();
                
                // Initialize Select2 for the new hotel dropdown
                setTimeout(() => {
                    const newHotelSelect = document.getElementById(`hotel-select-${this.hotelBlockCounter - 1}`);
                    if (newHotelSelect) {
                        $(newHotelSelect).select2({
                            theme: 'bootstrap-5',
                            placeholder: 'Choose a hotel...',
                            allowClear: true,
                            width: '100%'
                        });
                        console.log('🏨 Select2 initialized for new hotel dropdown');
                    }
                }, 100);
            },

            removeHotelBlock: function(button) {
                const hotelBlock = button.closest('.hotel-block');
                hotelBlock.remove();
                this.updateHotelTitles();
                this.updateRemoveButtons();
            },

            updateRemoveButtons: function() {
                const removeButtons = document.querySelectorAll('.remove-hotel-btn');
                removeButtons.forEach((btn, index) => {
                    btn.disabled = false;
                });
            },

            updateHotelTitles: function() {
                const hotelBlocks = document.querySelectorAll('.hotel-block');
                hotelBlocks.forEach((block, index) => {
                    const titleElement = block.querySelector('.hotel-block-title');
                    if (titleElement) {
                        titleElement.textContent = `Hotel ${index + 1}`;
                    }
                });
                // Update the counter to match the current number of hotels
                this.hotelBlockCounter = hotelBlocks.length;
            },

            addCustomRoom: function(hotelBlockId, roomData = null) {
                const hotelBlock = document.getElementById(hotelBlockId);
                if (!hotelBlock) {
                    console.error('Hotel block not found:', hotelBlockId);
                    return;
                }

                const customRoomsContainer = hotelBlock.querySelector(`#custom-rooms-${hotelBlockId}`);
                if (!customRoomsContainer) {
                    console.error('Custom rooms container not found');
                    return;
                }

                const existingRooms = customRoomsContainer.querySelectorAll('.custom-room-field');
                const roomNumber = existingRooms.length + 1;
                const uniqueRoomId = `${hotelBlockId}_${roomNumber - 1}`;

                // Use existing saved persons data
                console.log('🏨 Using saved persons data:', window.savedPersons);

                const customRoomHtml = `
    <div class="row dropdown-field align-items-center mt-3 custom-room-field" data-room-index="${roomNumber - 1}">
        <div class="col-md-3">
            <label>Room Type:</label>
            <select name="custom_room_types[${hotelBlockId}][]" class="form-control">
                <option value="">Select Room Type</option>
                @foreach ($all_room_types_for_view as $roomType)
                    <option value="{{ $roomType['encrypted_id'] }}">{{ $roomType['name'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label>Room Category:</label>
            <select name="custom_room_categories[${hotelBlockId}][${roomNumber - 1}]" class="form-control custom-room-category" data-room-id="${uniqueRoomId}">
                <option value="">Select Category</option>
            </select>
        </div>
        <div class="col-md-3">
            <label>Persons:</label>
            <div class="dropdown custom-dropdown">
                <button class="btn mb-0" type="button" id="customUserDropdown_${uniqueRoomId}" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="selected-text">Select persons...</span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="dropdown-menu custom-dropdown-menus" aria-labelledby="customUserDropdown_${uniqueRoomId}">
                    <div class="custom-dropdown-search-container">
                        <input type="text" class="form-control userSearchInput" placeholder="Search" aria-label="Search user" />
                    </div>
                    <ul class="list-unstyled mt-2 p-2 mb-0 userListContainer">
                        @foreach ($booking_persons as $personKey => $person)
                            <li class="d-flex gap-2 align-items-center">
                                <div style="margin-top: 7px">
                                    <input type="checkbox"
                                           name="custom_room_persons[${hotelBlockId}][${roomNumber - 1}][]"
                                           value="{{ $person['encrypted_id'] }}"
                                           id="custom_person_${uniqueRoomId}_{{ $personKey }}"
                                           data-person-name="{{ $person['person_name'] }}" />
                                </div>
                                <label for="custom_person_${uniqueRoomId}_{{ $personKey }}"
                                       style="cursor: pointer; margin-top: 10px;">
                                    {{ $person['person_name'] }}
                                </label>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button type="button" class="btn btn-danger btn-sm remove-custom-room mb-0 mt-4" onclick="hotelManagement.removeCustomRoom(this)">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    </div>

    <!-- Custom Room Pricing and Charges -->
    <div class="row mt-3">
        <div class="col-md-3">
            <div class="form-group">
                <label>Base Price:</label>
                <div class="input-group">

                    <input type="number" class="form-control room-base-price"
                           name="custom_room_base_price[${hotelBlockId}][${roomNumber - 1}]"
                           value="0" readonly>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label>Extra Charges:</label>
                <div class="input-group">

                    <input type="number" class="form-control room-extra-charges"
                           name="custom_room_extra_charges[${hotelBlockId}][${roomNumber - 1}]"
                           value="0" min="0" step="0.01">
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label>Special Discount:</label>
                <div class="input-group">

                    <input type="number" class="form-control room-special-discount"
                           name="custom_room_special_discount[${hotelBlockId}][${roomNumber - 1}]"
                           value="0" min="0" step="0.01">
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label>Total Price:</label>
                <div class="input-group">

                    <input type="number" class="form-control room-total-price"
                           name="custom_room_total_price[${hotelBlockId}][${roomNumber - 1}]"
                           value="0" readonly>
                </div>
            </div>
        </div>
    </div>
`;

                customRoomsContainer.insertAdjacentHTML('beforeend', customRoomHtml);
                this.initializeCustomRoomDropdown(hotelBlockId, roomNumber - 1);

                // Restore room data if provided
                if (roomData) {
                    console.log('Restoring custom room data:', roomData);

                    // Restore room type
                    const roomTypeSelect = customRoomsContainer.querySelector(
                        `select[name="custom_room_types[${hotelBlockId}][]"]:last-of-type`
                    );
                    if (roomTypeSelect && roomData.roomType) {
                        roomTypeSelect.value = roomData.roomType;
                    }

                    // Restore persons
                    if (roomData.persons && roomData.persons.length > 0) {
                        roomData.persons.forEach(personId => {
                            const personCheckbox = customRoomsContainer.querySelector(
                                `input[name="custom_room_persons[${hotelBlockId}][${roomNumber - 1}][]"][value="${personId}"]`
                            );
                            if (personCheckbox) {
                                personCheckbox.checked = true;
                            }
                        });

                        // Update dropdown button text
                        const dropdownButton = customRoomsContainer.querySelector(
                            `#customUserDropdown_${uniqueRoomId}`
                        );
                        if (dropdownButton) {
                            // Get checked checkboxes and extract person names
                            const checkedBoxes = customRoomsContainer.querySelectorAll(
                                `input[name="custom_room_persons[${hotelBlockId}][${roomNumber - 1}][]"]:checked`
                            );
                            if (checkedBoxes.length > 0) {
                                const selectedNames = Array.from(checkedBoxes).map(cb => {
                                    const label = cb.closest('li').querySelector('label');
                                    return label ? label.textContent.trim() : '';
                                }).filter(name => name);
                                dropdownButton.querySelector('span').textContent = selectedNames.join(
                                    ', ');
                            } else {
                                dropdownButton.querySelector('span').textContent = 'Select persons...';
                            }
                        }
                    }

                    // Get hotel ID for loading categories
                    const hotelSelect = hotelBlock.querySelector('.hotel-select');
                    const hiddenInput = hotelBlock.querySelector('input[name="hotel_id[]"]');
                    const hotelId = hotelSelect ? hotelSelect.value : (hiddenInput ? hiddenInput.value :
                        null);

                    // Restore room category after loading categories
                    if (hotelId && roomData.roomCategory) {
                        this.loadRoomCategoriesForCustomRoom(hotelBlockId, roomNumber - 1, hotelId,
                            roomData.roomCategory);
                    }
                }

                // Load room categories for the new room
                const hotelSelect = hotelBlock.querySelector('.hotel-select');
                const hiddenInput = hotelBlock.querySelector('input[name="hotel_id[]"]');
                const hotelId = hotelSelect ? hotelSelect.value : (hiddenInput ? hiddenInput.value :
                    null);

                if (hotelId) {
                    this.loadRoomCategoriesForCustomRoom(hotelBlockId, roomNumber - 1, hotelId);
                }

                // Populate person fields for the new custom room
                this.populateCustomRoomPersons(hotelBlockId, roomNumber - 1);
            },

            populateCustomRoomPersons: function(hotelBlockId, roomIndex) {
                console.log('🏨 Populating person fields for custom room:', hotelBlockId, roomIndex);

                // Get booking persons data from window.savedPersons
                const bookingPersons = window.savedPersons || [];

                if (bookingPersons.length === 0) {
                    console.warn('🏨 No booking persons data available');
                    return;
                }

                // Find the dropdown for this specific room
                const uniqueRoomId = `${hotelBlockId}_${roomIndex}`;
                const dropdown = document.querySelector(
                    `ul[aria-labelledby="customUserDropdown_${uniqueRoomId}"]`);

                if (!dropdown) {
                    console.error('🏨 Dropdown not found for room:', uniqueRoomId);
                    return;
                }

                // Clear existing options
                dropdown.innerHTML = '';

                // Add person options
                bookingPersons.forEach((person) => {
                    const li = document.createElement('li');
                    li.innerHTML = `
                        <input type="checkbox" name="custom_room_persons[${hotelBlockId}][${roomIndex}][]" value="${person.encrypted_id}">
                        <label style="cursor: pointer; margin-top: 10px;">${person.person_name}</label>
                    `;
                    dropdown.appendChild(li);
                });

                console.log(
                    `🏨 Populated ${bookingPersons.length} person options for room ${uniqueRoomId}`);
            },

            removeCustomRoom: function(button) {
                const customRoom = button.closest('.custom-room-field');
                if (customRoom) {
                    customRoom.remove();
                    console.log('Removed custom room');
                }
            },

            initializeCustomRoomDropdown: function(hotelBlockId, roomIndex) {
                const dropdownId = `customUserDropdown_${hotelBlockId}_${roomIndex}`;
                const dropdown = document.getElementById(dropdownId);
                if (!dropdown) return;

                const searchInput = dropdown.parentElement.querySelector('.userSearchInput');
                const userList = dropdown.parentElement.querySelector('.userListContainer');

                if (searchInput && userList) {
                    searchInput.addEventListener('input', function() {
                        const searchTerm = this.value.toLowerCase();
                        const listItems = userList.querySelectorAll('li');
                        listItems.forEach(item => {
                            const label = item.querySelector('label');
                            const personName = label ? label.textContent.toLowerCase() :
                                '';
                            const isVisible = personName.includes(searchTerm);
                            item.style.display = isVisible ? 'flex' : 'none';
                        });
                    });
                }

                const checkboxes = dropdown.parentElement.querySelectorAll('input[type="checkbox"]');
                checkboxes.forEach(checkbox => {
                    checkbox.addEventListener('change', function() {
                        this.closest('li').style.backgroundColor = this.checked ?
                            '#e3f2fd' : '';
                        this.closest('li').style.borderRadius = '4px';
                    });
                });

                const dropdownButton = dropdown;
                const buttonSpan = dropdownButton.querySelector('span');
                if (dropdownButton && buttonSpan) {
                    dropdownButton.addEventListener('click', function() {
                        const checkedBoxes = dropdown.parentElement.querySelectorAll(
                            'input[type="checkbox"]:checked');
                        if (checkedBoxes.length > 0) {
                            const selectedNames = Array.from(checkedBoxes).map(cb => {
                                const label = cb.closest('li').querySelector('label');
                                return label ? label.textContent : '';
                            }).filter(name => name);
                            buttonSpan.textContent = selectedNames.join(', ');
                        } else {
                            buttonSpan.textContent = 'Select';
                        }
                    });
                }
            },



        };

        window.addHotelNote = function(hotelIndex) {
            const container = document.getElementById(`hotel-notes-container-${hotelIndex}`);
            if (!container) return;

            const noteItem = document.createElement('div');
            noteItem.className = 'hotel-note-item';
            noteItem.innerHTML = `
            <div class="input-group">
                <textarea class="form-control" name="hotel_specific_notes[${hotelIndex}][]" rows="3" placeholder="Enter hotel-specific note..."></textarea>
                <button type="button" class="remove-note-btn" onclick="removeHotelNote(${hotelIndex}, this)" title="Remove this note">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        `;
            container.appendChild(noteItem);
            updateRemoveButtonStates(hotelIndex);
            const newTextarea = noteItem.querySelector('textarea');
            if (newTextarea) {
                newTextarea.focus();
            }
        };

        window.updateRemoveButtonStates = function(hotelIndex) {
            const container = document.getElementById(`hotel-notes-container-${hotelIndex}`);
            if (!container) return;

            const noteItems = container.querySelectorAll('.hotel-note-item');
            const removeButtons = container.querySelectorAll('.remove-note-btn');
            removeButtons.forEach((button, index) => {
                if (noteItems.length <= 1) {
                    button.disabled = true;
                    button.title = 'At least one note is required';
                } else {
                    button.disabled = false;
                    button.title = 'Remove this note';
                }
            });
        };

        window.removeHotelNote = function(hotelIndex, button) {
            const container = document.getElementById(`hotel-notes-container-${hotelIndex}`);
            const noteItems = container.querySelectorAll('.hotel-note-item');
            if (noteItems.length <= 1) {
                // Show error message below the notes container
                const errorMessage = 'At least one note is required for each hotel.';
                showFieldError(container, errorMessage);
                return;
            }

            // Clear any existing error when removing note
            clearFieldError(container);

            const noteItem = button.closest('.hotel-note-item');
            if (noteItem) {
                noteItem.remove();
                updateRemoveButtonStates(hotelIndex);
            }
        };

        // Dynamic room type guest count validation
        window.validateRoomTypeOccupancy = function(roomTypeId, selectedPersons) {
            // Get room type data from available sources
            const roomTypes = window.savedRoomTypes || [];
            const roomType = roomTypes.find(rt => rt.encrypted_id === roomTypeId);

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
        };

        // Validate hotel-room relationship (category and type belong to hotel)
        window.validateHotelRoomRelationship = function(roomConfig, roomTypeId, roomCategorySelect) {
            // Get the hotel block this room belongs to
            const hotelBlock = roomConfig.closest('.hotel-block');
            if (!hotelBlock) {
                return Promise.resolve({
                    isValid: true
                });
            }

            // Check if override mode is enabled for this hotel
            const hotelIndex = Array.from(document.querySelectorAll('.hotel-block')).indexOf(hotelBlock);
            const overrideToggle = hotelBlock.querySelector(`#override-toggle-${hotelIndex}`);
            const isOverrideEnabled = overrideToggle ? overrideToggle.checked : false;

            // Skip validation if override mode is enabled
            if (isOverrideEnabled) {
                return Promise.resolve({
                    isValid: true
                });
            }

            // Get hotel ID
            const hotelSelect = hotelBlock.querySelector('.hotel-select');
            const hiddenInput = hotelBlock.querySelector('input[name="hotel_id[]"]');
            const hotelId = hotelSelect ? hotelSelect.value : (hiddenInput ? hiddenInput.value : null);

            if (!hotelId) {
                return Promise.resolve({
                    isValid: true
                }); // Can't validate without hotel
            }

            // Get room category ID
            const roomCategoryId = roomCategorySelect ? roomCategorySelect.value : null;
            if (!roomCategoryId) {
                return Promise.resolve({
                    isValid: true
                }); // Can't validate without category
            }

            // Check if this room type and category combination belongs to this hotel
            return checkHotelRoomAvailability(hotelId, roomTypeId, roomCategoryId);
        };

        // Check if room type and category are available for the specific hotel
        window.checkHotelRoomAvailability = function(hotelId, roomTypeId, roomCategoryId) {
            // Send encrypted values to backend for verification
            const formData = new FormData();
            formData.append('hotel_id', hotelId);
            formData.append('room_type_id', roomTypeId);
            formData.append('room_category_id', roomCategoryId);
            formData.append('_token', '{{ csrf_token() }}');

            return fetch(`{{ route('admin.bookings.hotel.room.verify') }}`, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    console.log('Backend verification response:', data);

                    if (data.success) {
                        if (data.room_exists) {
                            return {
                                isValid: true
                            };
                        } else {
                            return {
                                isValid: false,
                                message: `This room type and category combination doesn't belong to the selected hotel. Please use the override option to proceed with custom room assignments.`
                            };
                        }
                    } else {
                        return {
                            isValid: false,
                            message: data.message ||
                                `Unable to verify room availability for this hotel. Please try again.`
                        };
                    }
                })
                .catch(error => {
                    console.error('Error checking hotel room availability:', error);
                    return {
                        isValid: false,
                        message: `Error verifying room availability. Please try again.`
                    };
                });
        };

        // Real-time validation for room type and person selection changes
        window.setupDynamicValidation = function() {
            // Add event listeners for room type changes
            document.addEventListener('change', function(e) {
                if (e.target.matches('select[name*="room_types"]')) {
                    const roomConfig = e.target.closest('.dropdown-field');
                    if (roomConfig) {
                        validateRoomConfiguration(roomConfig);
                    }
                }
            });

            // Add event listeners for person selection changes
            document.addEventListener('change', function(e) {
                if (e.target.matches('input[name*="room_persons"]')) {
                    const roomConfig = e.target.closest('.dropdown-field');
                    if (roomConfig) {
                        validateRoomConfiguration(roomConfig);
                    }
                }
            });

            // Add event listeners for room category changes
            document.addEventListener('change', function(e) {
                if (e.target.matches('.hotel-room-category')) {
                    const roomConfig = e.target.closest('.dropdown-field');
                    if (roomConfig) {
                        validateRoomConfiguration(roomConfig);
                    }
                }
            });

            // Add event listeners for custom room type changes
            document.addEventListener('change', function(e) {
                if (e.target.matches('select[name*="custom_room_types"]')) {
                    const roomConfig = e.target.closest('.custom-room-field');
                    if (roomConfig) {
                        validateRoomConfiguration(roomConfig);
                    }
                }
            });

            // Add event listeners for custom room person selection changes
            document.addEventListener('change', function(e) {
                if (e.target.matches('input[name*="custom_room_persons"]')) {
                    const roomConfig = e.target.closest('.custom-room-field');
                    if (roomConfig) {
                        validateRoomConfiguration(roomConfig);
                    }
                }
            });
        };

        // Validate individual room configuration
        window.validateRoomConfiguration = function(roomConfig) {
            // Handle both regular rooms and custom rooms
            const roomTypeSelect = roomConfig.querySelector('select[name*="room_types"]') ||
                roomConfig.querySelector('select[name*="custom_room_types"]');
            const roomCategorySelect = roomConfig.querySelector('.hotel-room-category') ||
                roomConfig.querySelector('.custom-room-category');
            const personCheckboxes = roomConfig.querySelectorAll('input[name*="room_persons"]:checked') ||
                roomConfig.querySelectorAll('input[name*="custom_room_persons"]:checked');

            if (roomTypeSelect && roomTypeSelect.value && personCheckboxes.length > 0) {
                const selectedPersons = Array.from(personCheckboxes);
                const roomTypeId = roomTypeSelect.value;

                // First validate occupancy
                const occupancyValidation = validateRoomTypeOccupancy(roomTypeId, selectedPersons);

                if (!occupancyValidation.isValid) {
                    showRoomValidationError(roomConfig, occupancyValidation.message);
                    return;
                }

                // Validate person assignment within hotel
                const hotelBlock = roomConfig.closest('.hotel-block');
                if (hotelBlock && typeof window.hotelManagement !== 'undefined') {
                    const personAssignmentValidation = window.hotelManagement.validatePersonRoomAssignment(
                        hotelBlock);
                    if (!personAssignmentValidation) {
                        // Person assignment error is already displayed
                        return;
                    }
                }

                // Then validate hotel-room relationship (only for non-override mode)
                validateHotelRoomRelationship(roomConfig, roomTypeId, roomCategorySelect)
                    .then(hotelRelationshipValidation => {
                        if (!hotelRelationshipValidation.isValid) {
                            showRoomValidationError(roomConfig, hotelRelationshipValidation.message);
                        } else {
                            // If all validations pass, clear any errors
                            clearRoomValidationError(roomConfig);
                        }
                    })
                    .catch(error => {
                        console.error('Error validating hotel-room relationship:', error);
                        showRoomValidationError(roomConfig,
                            'Error validating room availability. Please try again.');
                    });
            } else {
                clearRoomValidationError(roomConfig);
            }
        };

        // Show validation error for room configuration
        window.showRoomValidationError = function(roomConfig, message) {
            clearRoomValidationError(roomConfig);

            const errorDiv = document.createElement('div');
            errorDiv.className = 'alert alert-danger mt-2 room-validation-error';
            errorDiv.textContent = message;

            roomConfig.appendChild(errorDiv);

            // Add visual indicator to room type select
            const roomTypeSelect = roomConfig.querySelector('select[name*="room_types"]');
            if (roomTypeSelect) {
                roomTypeSelect.classList.add('is-invalid');
            }
        };

        // Clear validation error for room configuration
        window.clearRoomValidationError = function(roomConfig) {
            const existingError = roomConfig.querySelector('.room-validation-error');
            if (existingError) {
                existingError.remove();
            }

            const roomTypeSelect = roomConfig.querySelector('select[name*="room_types"]');
            if (roomTypeSelect) {
                roomTypeSelect.classList.remove('is-invalid');
            }
        };

        // Error display functions
        window.showStep5Errors = function(errors) {
            // Remove existing error display
            const existingError = document.querySelector('.step5-error-display');
            if (existingError) {
                existingError.remove();
            }

            // Create error display
            const errorDiv = document.createElement('div');
            errorDiv.className = 'step5-error-display';
            errorDiv.innerHTML = `
                <h6><i class="fas fa-exclamation-triangle"></i> Please fix the following issues:</h6>
                <ul>
                    ${errors.map(error => `<li>${error}</li>`).join('')}
                </ul>
            `;

            // Insert at the top of Step 5 content
            const step5Content = document.querySelector('.step-5 .multisteps-form__content');
            if (step5Content) {
                step5Content.insertBefore(errorDiv, step5Content.firstChild);
            }

            // Scroll to error display
            errorDiv.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        };

        window.clearStep5Errors = function() {
            const existingError = document.querySelector('.step5-error-display');
            if (existingError) {
                existingError.remove();
            }
        };

        window.showFieldError = function(field, message) {
            // Remove existing error for this field
            const existingError = field.parentNode.querySelector('.field-error');
            if (existingError) {
                existingError.remove();
            }

            // Add error class to field
            field.classList.add('is-invalid');

            // Create error message
            const errorDiv = document.createElement('span');
            errorDiv.className = 'field-error';
            errorDiv.textContent = message;

            // Insert after the field
            field.parentNode.insertBefore(errorDiv, field.nextSibling);
        };

        window.clearFieldError = function(field) {
            // Remove error class
            field.classList.remove('is-invalid');

            // Remove error message
            const existingError = field.parentNode.querySelector('.field-error');
            if (existingError) {
                existingError.remove();
            }
        };

        // Step 5 validation functions
        window.validateStep5 = function() {
            const hotelBlocks = document.querySelectorAll('.hotel-block');
            let isValid = true;
            const errors = [];

            // Hotels are optional - users can proceed without hotels
            // Only validate if hotels are present

            hotelBlocks.forEach((hotelBlock, hotelIndex) => {
                const hotelSelect = hotelBlock.querySelector('.hotel-select');
                const hiddenInput = hotelBlock.querySelector('input[name="hotel_id[]"]');
                const isReadOnly = !hotelSelect && hiddenInput;

                if (isReadOnly) {
                    const hotelId = hiddenInput ? hiddenInput.value : null;
                    if (!hotelId) {
                        errors.push(`Hotel ${hotelIndex + 1}: Please select a hotel.`);
                        isValid = false;
                        return;
                    }
                } else if (!hotelSelect || !hotelSelect.value) {
                    errors.push(`Hotel ${hotelIndex + 1}: Please select a hotel.`);
                    isValid = false;
                    return;
                }

                // Validate room configurations
                const roomConfigurations = hotelBlock.querySelectorAll(
                    '.room-configuration-section .dropdown-field');
                roomConfigurations.forEach((roomConfig, roomIndex) => {
                    const roomTypeSelect = roomConfig.querySelector(
                        'select[name*="room_types"]');
                    const roomCategorySelect = roomConfig.querySelector(
                        '.hotel-room-category');
                    const personCheckboxes = roomConfig.querySelectorAll(
                        'input[name*="room_persons"]:checked');

                    if (roomTypeSelect && roomTypeSelect.value && personCheckboxes.length >
                        0) {
                        // Validate max occupancy for regular rooms using dynamic validation
                        const selectedPersons = Array.from(personCheckboxes);
                        const roomTypeId = roomTypeSelect.value;

                        const occupancyValidation = validateRoomTypeOccupancy(roomTypeId,
                            selectedPersons);
                        if (!occupancyValidation.isValid) {
                            errors.push(
                                `Hotel ${hotelIndex + 1}, Room ${roomIndex + 1}: ${occupancyValidation.message}`
                            );
                            isValid = false;
                        }
                    }
                });

                // Validate custom rooms only if override is enabled
                const overrideToggle = hotelBlock.querySelector(
                    `#override-toggle-${hotelIndex}`);
                const isOverrideEnabled = overrideToggle ? overrideToggle.checked : false;

                if (isOverrideEnabled) {
                    const customRooms = hotelBlock.querySelectorAll('.custom-room-field');
                    customRooms.forEach((customRoom, roomIndex) => {
                        const roomTypeSelect = customRoom.querySelector(
                            'select[name*="custom_room_types"]');
                        const roomCategorySelect = customRoom.querySelector(
                            '.custom-room-category');
                        const personCheckboxes = customRoom.querySelectorAll(
                            'input[name*="custom_room_persons"]:checked');

                        if (roomTypeSelect && roomTypeSelect.value && personCheckboxes
                            .length > 0) {
                            const selectedPersons = Array.from(personCheckboxes);
                            const roomTypeId = roomTypeSelect.value;

                            // Use dynamic validation for custom rooms too
                            const occupancyValidation = validateRoomTypeOccupancy(
                                roomTypeId, selectedPersons);
                            if (!occupancyValidation.isValid) {
                                errors.push(
                                    `Hotel ${hotelIndex + 1}, Custom Room ${roomIndex + 1}: ${occupancyValidation.message}`
                                );
                                isValid = false;
                            }

                            if (!roomCategorySelect || !roomCategorySelect.value) {
                                errors.push(
                                    `Hotel ${hotelIndex + 1}, Custom Room ${roomIndex + 1}: Please select a room category.`
                                );
                                isValid = false;
                            }
                        }
                    });
                }
            });

            // Validate person assignments across all hotels
            if (typeof window.hotelManagement !== 'undefined') {
                const personAssignmentValid = window.hotelManagement.validateAllPersonAssignments();
                if (!personAssignmentValid) {
                    isValid = false;
                    errors.push('Please fix person assignment errors before proceeding.');
                }
            }

            if (!isValid) {
                showStep5Errors(errors);
            } else {
                clearStep5Errors();
            }

            return {
                isValid,
                errors
            };
        };

        // Clear errors when users interact with fields
        document.addEventListener('change', function(e) {
            if (e.target.matches(
                    'select[name="hotel_id[]"], select[name*="room_types"], select[name*="custom_room_types"], .hotel-room-category, .custom-room-category'
                )) {
                clearFieldError(e.target);
            }
        });

        document.addEventListener('input', function(e) {
            if (e.target.matches('textarea[name*="hotel_notes"]')) {
                clearFieldError(e.target);
            }
        });

        // Clear step errors when any field changes
        document.addEventListener('change', function(e) {
            if (e.target.closest('.step-5')) {
                clearStep5Errors();
            }
        });

        // Step 5 uses standard form submission - no custom JSON collection needed

        // Initialize hotel date validation
        hotelManagement.validateHotelDates();

        // Set minimum dates for existing hotel blocks
        document.querySelectorAll('.hotel-block input[type="date"]').forEach(input => {
            const today = new Date().toISOString().split('T')[0];
            input.min = today;
        });

        // Add form submission validation
        document.addEventListener('submit', function(e) {
            if (e.target.closest('.step-5')) {
                if (!hotelManagement.validateAllHotelDates()) {
                    e.preventDefault();
                    alert('Please fix all date validation errors before proceeding.');
                    return false;
                }
            }
        });
    });

    // Pass saved data to JavaScript for edit mode
    window.savedHotelData = @json($booking_hotels_data ?? []);
    window.savedRoomTypes = @json($all_room_types_for_view ?? []);
    window.savedPersons = @json($booking_persons ?? []);

    // Room Pricing Functions - Only for specific room configuration
    function initializeRoomPricing() {

        // Add event listeners for room type and category changes
        document.addEventListener('change', function(e) {

            if (e.target.matches(
                    'select[name*="hotel_room_types"], select[name*="hotel_room_categories"], select[name*="custom_room_types"], select[name*="custom_room_categories"]'
                )) {
                updateRoomPricing(e.target);
            }
        });

        // Add event listeners for extra charges and discount changes
        document.addEventListener('input', function(e) {
            if (e.target.matches('.room-extra-charges, .room-special-discount')) {
                calculateRoomTotal(e.target);
            }
        });

    }

    function updateRoomPricing(selectElement) {

        const roomField = selectElement.closest('.dropdown-field');
        if (!roomField) {
            return;
        }

        // Check for both regular and custom room types
        const roomTypeSelect = roomField.querySelector('select[name*="hotel_room_types"]') ||
            roomField.querySelector('select[name*="custom_room_types"]');
        const roomCategorySelect = roomField.querySelector('select[name*="hotel_room_categories"]') ||
            roomField.querySelector('select[name*="custom_room_categories"]');

        console.log('🔍 Found elements in THIS room:', {
            roomTypeSelect: !!roomTypeSelect,
            roomCategorySelect: !!roomCategorySelect
        });

        if (!roomTypeSelect || !roomCategorySelect) {
            console.log('❌ Missing required elements in this room');
            return;
        }

        const roomTypeId = roomTypeSelect.value;
        const roomCategoryId = roomCategorySelect.value;
        const hotelId = getHotelIdFromRoomField(roomField);

        console.log('📊 Pricing data for THIS room only:', {
            roomTypeId,
            roomCategoryId,
            hotelId
        });

        // Only call API if BOTH room type AND category are selected for THIS specific room
        if (roomTypeId && roomCategoryId && hotelId) {
            console.log('🚀 Both room type and category selected for THIS room, calling fetchRoomPrice...');
            fetchRoomPrice(hotelId, roomTypeId, roomCategoryId, roomField);
        } else {
            console.log('❌ Missing required values for THIS room (need both room type AND category)');
            console.log('📊 Current values for THIS room:', {
                roomTypeId: roomTypeId || 'empty',
                roomCategoryId: roomCategoryId || 'empty',
                hotelId: hotelId || 'empty'
            });
        }
    }

    function getHotelIdFromRoomField(roomField) {
        const hotelBlock = roomField.closest('.hotel-block');
        if (!hotelBlock) return null;

        // Check for both select element and hidden input (like other functions do)
        const hotelSelect = hotelBlock.querySelector('select[name="hotel_id[]"]');
        const hiddenInput = hotelBlock.querySelector('input[name="hotel_id[]"]');

        const hotelId = hotelSelect ? hotelSelect.value : (hiddenInput ? hiddenInput.value : null);
        console.log('🏨 Hotel ID for THIS room:', hotelId);

        return hotelId;
    }

    function fetchRoomPrice(hotelId, roomTypeId, roomCategoryId, roomField) {
        const checkInDate = getCheckInDate();
        const checkOutDate = getCheckOutDate();

        console.log('🌐 Fetching room price for THIS specific room:', {
            hotelId,
            roomTypeId,
            roomCategoryId,
            checkInDate,
            checkOutDate
        });

        fetch('{{ route('admin.bookings.api.room.price') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    hotel_id: hotelId,
                    room_type_id: roomTypeId,
                    room_category_id: roomCategoryId,
                    check_in_date: checkInDate,
                    check_out_date: checkOutDate
                })
            })
            .then(response => {
                console.log('📡 API Response status for THIS room:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('📊 API Response data for THIS room:', data);
                if (data.success) {
                    // Update pricing fields for THIS specific room only
                    updateRoomPricingFields(roomField, data);
                } else {
                    console.log('❌ API returned error for THIS room:', data.message);
                }
            })
            .catch(error => {
                console.error('❌ Error fetching room price for THIS room:', error);
            });
    }

    function updateRoomPricingFields(roomField, data) {
        // Find pricing fields within THIS specific room field
        const basePriceInput = roomField.querySelector('.room-base-price');
        const extraChargesInput = roomField.querySelector('.room-extra-charges');
        const specialDiscountInput = roomField.querySelector('.room-special-discount');
        const totalPriceInput = roomField.querySelector('.room-total-price');

        if (basePriceInput) {
            basePriceInput.value = data.price || '0';
            console.log('💰 Updated base price for THIS room:', data.price);
        }

        if (extraChargesInput && specialDiscountInput && totalPriceInput) {
            // Calculate total for THIS room
            const basePrice = parseFloat(data.price) || 0;
            const extraCharges = parseFloat(extraChargesInput.value) || 0;
            const specialDiscount = parseFloat(specialDiscountInput.value) || 0;
            const total = basePrice + extraCharges - specialDiscount;
            totalPriceInput.value = Math.max(0, total).toFixed(2);
            console.log('💰 Updated total price for THIS room:', total.toFixed(2));
        }
    }

    function getCheckInDate() {
        const tripStartDate = document.querySelector('#trip_start_date');
        return tripStartDate ? tripStartDate.value : '';
    }

    function getCheckOutDate() {
        const tripEndDate = document.querySelector('#trip_end_date');
        return tripEndDate ? tripEndDate.value : '';
    }

    function calculateRoomTotal(inputElement) {
        const roomField = inputElement.closest('.dropdown-field');
        if (!roomField) return;

        const basePriceInput = roomField.querySelector('.room-base-price');
        const extraChargesInput = roomField.querySelector('.room-extra-charges');
        const specialDiscountInput = roomField.querySelector('.room-special-discount');
        const totalPriceInput = roomField.querySelector('.room-total-price');

        if (!basePriceInput || !extraChargesInput || !specialDiscountInput || !totalPriceInput) return;

        const basePrice = parseFloat(basePriceInput.value) || 0;
        const extraCharges = parseFloat(extraChargesInput.value) || 0;
        const specialDiscount = parseFloat(specialDiscountInput.value) || 0;

        const total = basePrice + extraCharges - specialDiscount;
        totalPriceInput.value = Math.max(0, total).toFixed(2);

        console.log('💰 Calculated total for THIS room:', total.toFixed(2));
    }

    // Initialize room pricing when page loads
    document.addEventListener('DOMContentLoaded', function() {
        initializeRoomPricing();
    });

    // Duplicate Hotel Function - Clean Structure
    function duplicateHotel(sourceIndex) {
        const sourceHotelBlock = document.getElementById(`hotel-block-${sourceIndex}`);
        if (!sourceHotelBlock) {
            console.error('Source hotel block not found');
            return;
        }

        // Get source hotel data
        const sourceHotelId = sourceHotelBlock.querySelector('input[name="hotel_id[]"], select[name="hotel_id[]"]')
            ?.value;
        const sourceHotelName = sourceHotelBlock.querySelector('.hotel-selection strong')?.textContent ||
            'Unknown Hotel';
        const sourceCheckIn = sourceHotelBlock.querySelector('input[name="hotel_check_in_date[]"]')?.value || '';
        const sourceCheckOut = sourceHotelBlock.querySelector('input[name="hotel_check_out_date[]"]')?.value || '';

        // Get hotel-level charges and notes
        const sourceExtraCharges = sourceHotelBlock.querySelector('input[name="hotel_extra_charges[]"]')?.value || '0';
        const sourceSpecialDiscount = sourceHotelBlock.querySelector('input[name="hotel_special_discount[]"]')?.value ||
            '0';
        const sourceHotelNotes = sourceHotelBlock.querySelector('textarea[name="hotel_specific_notes"]')?.value || '';

        // Get the total number of existing hotels to determine the next index
        const existingHotels = document.querySelectorAll('.hotel-block');
        const newIndex = existingHotels.length; // This will be the next sequential number

        // Update the counter to the new index
        window.hotelManagement.hotelBlockCounter = newIndex;

        // Create hotel selection HTML (read-only for duplicated hotels)
        let hotelSelectionHtml = `
        <div class="hotel-selection">
            <label>Selected Hotel:</label>
            <div class="form-control-plaintext bg-light p-2 rounded border">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <strong>${sourceHotelName}</strong>
                        <small class="text-muted d-block">(Duplicated from Hotel ${sourceIndex + 1})</small>
                    </div>
                    <div class="text-muted">
                        <i class="fas fa-copy"></i>
                    </div>
                </div>
            </div>
            <input type="hidden" name="hotel_id[]" value="${sourceHotelId}">
        </div>`;

        // Create new hotel block HTML using exact structure from addHotelBlock
        const newHotelBlockId = `hotel-block-${newIndex}`;
        const hotelBlockHtml = `
        <div class="hotel-block" id="${newHotelBlockId}">
            <div class="hotel-block-header">
                <h4 class="hotel-block-title">Hotel ${newIndex + 1}</h4>
                <div class="hotel-actions">
                    <button type="button" class="duplicate-hotel-btn btn btn-outline-primary btn-sm me-2"
                            onclick="duplicateHotel(${newIndex})" title="Duplicate this hotel booking">
                        <i class="fas fa-copy"></i> Duplicate
                    </button>
                    <button type="button" class="remove-hotel-btn" ${newIndex === 0 ? 'disabled' : ''}>
                        <i class="fas fa-trash"></i> Remove
                    </button>
                </div>
            </div>
            ${hotelSelectionHtml}
            <div class="hotel-details-section">
                <h6><i class="fas fa-info-circle"></i> Hotel Details</h6>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="hotel-checkin-date-${newIndex}">Check-in Date:</label>
                            <input type="date" class="form-control" id="hotel-checkin-date-${newIndex}" name="hotel_check_in_date[]" value="${sourceCheckIn}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="hotel-checkout-date-${newIndex}">Check-out Date:</label>
                            <input type="date" class="form-control" id="hotel-checkout-date-${newIndex}" name="hotel_check_out_date[]" value="${sourceCheckOut}" required>
                        </div>
                    </div>
                </div>
                <!-- Hotel Additional Information Accordion -->
                <div class="hotel-additional-info-accordion">
                    <style>
                        .hotel-additional-info-accordion .accordion-button {
                            font-size: 14px !important;
                            font-weight: 500 !important;
                            padding: 12px 16px !important;
                        }
                        .hotel-additional-info-accordion .accordion-body {
                            font-size: 14px !important;
                            padding: 16px !important;
                        }
                        .hotel-additional-info-accordion .form-group label {
                            font-size: 13px !important;
                            font-weight: 500 !important;
                            margin-bottom: 6px !important;
                        }
                        .hotel-additional-info-accordion .form-control {
                            font-size: 14px !important;
                        }
                    </style>
                    <div class="accordion" id="hotelAccordion${newIndex}">

                        <!-- Extra Charges Accordion Item -->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="extraChargesHeader${newIndex}">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#extraChargesCollapse${newIndex}"
                                        aria-expanded="false" aria-controls="extraChargesCollapse${newIndex}">
                                    <i class="fas fa-plus-circle me-2"></i> Extra Charges
                                </button>
                            </h2>
                            <div id="extraChargesCollapse${newIndex}" class="accordion-collapse collapse"
                                 aria-labelledby="extraChargesHeader${newIndex}" data-bs-parent="#hotelAccordion${newIndex}">
                                <div class="accordion-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="hotel-extra-charges-${newIndex}">Extra Charges Amount:</label>
                                                <input type="number" class="form-control" id="hotel-extra-charges-${newIndex}"
                                                       name="hotel_extra_charges[]" value="${sourceExtraCharges}" min="0" step="0.01">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="hotel-extra-charges-comments-${newIndex}">Extra Charges Comments:</label>
                                                <textarea class="form-control" id="hotel-extra-charges-comments-${newIndex}"
                                                          name="hotel_extra_charges_comments[]" rows="3"
                                                          placeholder="Comments for extra charges"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Special Discount Accordion Item -->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="specialDiscountHeader${newIndex}">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#specialDiscountCollapse${newIndex}"
                                        aria-expanded="false" aria-controls="specialDiscountCollapse${newIndex}">
                                    <i class="fas fa-percentage me-2"></i> Special Discount
                                </button>
                            </h2>
                            <div id="specialDiscountCollapse${newIndex}" class="accordion-collapse collapse"
                                 aria-labelledby="specialDiscountHeader${newIndex}" data-bs-parent="#hotelAccordion${newIndex}">
                                <div class="accordion-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="hotel-special-discount-${newIndex}">Special Discount Amount:</label>
                                                <input type="number" class="form-control" id="hotel-special-discount-${newIndex}"
                                                       name="hotel_special_discount[]" value="${sourceSpecialDiscount}" min="0" step="0.01">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="hotel-special-discount-comments-${newIndex}">Special Discount Comments:</label>
                                                <textarea class="form-control" id="hotel-special-discount-comments-${newIndex}"
                                                          name="hotel_special_discount_comments[]" rows="3"
                                                          placeholder="Comments for special discount"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Hotel Notes Accordion Item -->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="hotelNotesHeader${newIndex}">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#hotelNotesCollapse${newIndex}"
                                        aria-expanded="false" aria-controls="hotelNotesCollapse${newIndex}">
                                    <i class="fas fa-sticky-note me-2"></i> Hotel Notes
                                </button>
                            </h2>
                            <div id="hotelNotesCollapse${newIndex}" class="accordion-collapse collapse"
                                 aria-labelledby="hotelNotesHeader${newIndex}" data-bs-parent="#hotelAccordion${newIndex}">
                                <div class="accordion-body">
                                    <div class="form-group hotel-notes-section">
                                        <div class="hotel-notes-container" id="hotel-notes-container-${newIndex}">
                                            <div class="hotel-note-item">
                                                <div class="input-group">
                                                    <textarea class="form-control" name="hotel_specific_notes[${newIndex}][]"
                                                              rows="3" placeholder="Enter hotel-specific note...">${sourceHotelNotes}</textarea>
                                                    <button type="button" class="remove-note-btn disabled"
                                                            onclick="removeHotelNote(${newIndex}, this)" disabled
                                                            title="At least one note is required">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="button" class="add-note-btn" onclick="addHotelNote(${newIndex})">
                                            <i class="fas fa-plus"></i> Add Note
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="room-fields-container" id="room-fields-${newIndex}">
                <div class="row mt-3 mb-3">
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" style="left:30px;" id="override-toggle-${newIndex}" name="override_rooming_list[${newIndex}]" value="1">
                            <label class="form-check-label" for="override-toggle-${newIndex}">
                                <strong>Override rooming list for this hotel</strong>
                                <small class="text-muted d-block">Enable to customize room assignments specifically for this hotel</small>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="room-configuration-section">
                    <h6><i class="fas fa-bed"></i> Room Configuration</h6>
                    <div id="room-configuration-${newIndex}">
                        <p class="text-muted">Loading rooming list...</p>
                    </div>
                </div>
            </div>
        </div>`;

        // Add new hotel block to container
        const container = document.getElementById('hotel-blocks-container');
        container.insertAdjacentHTML('beforeend', hotelBlockHtml);

        // Get the newly created hotel block
        const newHotelBlock = document.getElementById(newHotelBlockId);
        
        // Initialize Select2 for the duplicated hotel dropdown (if it has a select element)
        setTimeout(() => {
            const duplicatedHotelSelect = newHotelBlock.querySelector('.select2-hotel');
            if (duplicatedHotelSelect) {
                $(duplicatedHotelSelect).select2({
                    theme: 'bootstrap-5',
                    placeholder: 'Choose a hotel...',
                    allowClear: true,
                    width: '100%'
                });
                console.log('🏨 Select2 initialized for duplicated hotel dropdown');
            }
        }, 100);

        // Copy room configurations from source
        copyRoomConfigurations(sourceHotelBlock, newHotelBlock, sourceIndex, newIndex, sourceHotelId);

        // Setup override toggle for new hotel
        setupOverrideToggle(newHotelBlock, newIndex);

        // Update remove button states
        updateAllRemoveButtons();

        // Check for date overlaps and show warning if any
        checkDateOverlaps(newHotelBlock);

        // Scroll to new hotel block
        newHotelBlock.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });

        // Show success message
        showSuccessMessage(`Hotel duplicated successfully! Please update the dates if needed.`);
    }

    // Copy room configurations from source to new hotel
    function copyRoomConfigurations(sourceBlock, targetBlock, sourceIndex, targetIndex, hotelId) {
        const sourceRoomFields = sourceBlock.querySelectorAll('.room-configuration-section .dropdown-field');
        const targetContainer = targetBlock.querySelector('.room-fields-container');

        if (!targetContainer) {
            console.error('Target container not found');
            return;
        }

        sourceRoomFields.forEach((sourceField, roomIndex) => {
            // Clone the room field
            const clonedField = sourceField.cloneNode(true);

            // Update field names for new hotel index
            clonedField.querySelectorAll('select[name*="hotel_room_types"]').forEach(select => {
                select.name = `hotel_room_types[${targetIndex}][${roomIndex}]`;
            });

            clonedField.querySelectorAll('input[name*="hotel_room_persons"]').forEach(input => {
                input.name = `hotel_room_persons[${targetIndex}][${roomIndex}][]`;
                input.id = `hotel_room_persons_${targetIndex}_${roomIndex}_${input.value}`;
            });

            clonedField.querySelectorAll('label[for*="hotel_room_persons"]').forEach(label => {
                const forValue = label.getAttribute('for');
                const personValue = forValue.split('_').pop();
                label.setAttribute('for',
                    `hotel_room_persons_${targetIndex}_${roomIndex}_${personValue}`);
            });

            clonedField.querySelectorAll('select[name*="hotel_room_categories"]').forEach(select => {
                select.name = `hotel_room_categories[${targetIndex}][${roomIndex}]`;
            });

            // Update pricing field names
            clonedField.querySelectorAll('input[name*="hotel_room_base_price"]').forEach(input => {
                input.name = `hotel_room_base_price[${targetIndex}][${roomIndex}]`;
            });

            clonedField.querySelectorAll('input[name*="hotel_room_extra_charges"]').forEach(input => {
                input.name = `hotel_room_extra_charges[${targetIndex}][${roomIndex}]`;
            });

            clonedField.querySelectorAll('input[name*="hotel_room_special_discount"]').forEach(input => {
                input.name = `hotel_room_special_discount[${targetIndex}][${roomIndex}]`;
            });

            clonedField.querySelectorAll('input[name*="hotel_room_total_price"]').forEach(input => {
                input.name = `hotel_room_total_price[${targetIndex}][${roomIndex}]`;
            });

            targetContainer.appendChild(clonedField);
        });

        // Load room categories for the new hotel
        if (hotelId && window.hotelManagement) {
            window.hotelManagement.loadRoomCategories(targetBlock, hotelId);
        }
    }

    // Setup override toggle for duplicated hotel
    function setupOverrideToggle(hotelBlock, hotelIndex) {
        const overrideToggle = hotelBlock.querySelector(`#override-toggle-${hotelIndex}`);
        const roomConfigSection = hotelBlock.querySelector('.room-configuration-section');
        const customRoomSection = hotelBlock.querySelector(`#custom-room-section-${hotelIndex}`);

        if (overrideToggle && roomConfigSection && customRoomSection) {
            overrideToggle.addEventListener('change', function() {
                if (this.checked) {
                    roomConfigSection.style.display = 'none';
                    customRoomSection.style.display = 'block';
                } else {
                    roomConfigSection.style.display = 'block';
                    customRoomSection.style.display = 'none';
                }
            });
        }
    }

    // Check for date overlaps with other hotels
    function checkDateOverlaps(newHotelBlock) {
        const newCheckIn = newHotelBlock.querySelector('input[name="hotel_check_in_date[]"]')?.value;
        const newCheckOut = newHotelBlock.querySelector('input[name="hotel_check_out_date[]"]')?.value;

        if (!newCheckIn || !newCheckOut) return;

        const newCheckInDate = new Date(newCheckIn);
        const newCheckOutDate = new Date(newCheckOut);

        const allHotelBlocks = document.querySelectorAll('.hotel-block');
        const overlappingHotels = [];

        allHotelBlocks.forEach((block) => {
            if (block === newHotelBlock) return; // Skip the new hotel itself

            const checkIn = block.querySelector('input[name="hotel_check_in_date[]"]')?.value;
            const checkOut = block.querySelector('input[name="hotel_check_out_date[]"]')?.value;

            if (checkIn && checkOut) {
                const checkInDate = new Date(checkIn);
                const checkOutDate = new Date(checkOut);

                // Check if dates overlap
                if ((newCheckInDate >= checkInDate && newCheckInDate < checkOutDate) ||
                    (newCheckOutDate > checkInDate && newCheckOutDate <= checkOutDate) ||
                    (newCheckInDate <= checkInDate && newCheckOutDate >= checkOutDate)) {

                    const hotelName = block.querySelector('.hotel-selection strong')?.textContent ||
                        'Unknown Hotel';
                    overlappingHotels.push({
                        name: hotelName,
                        checkIn: checkIn,
                        checkOut: checkOut
                    });
                }
            }
        });

        // Show warning if overlaps found
        if (overlappingHotels.length > 0) {
            const hotelList = overlappingHotels.map(h =>
                `${h.name} (${h.checkIn} to ${h.checkOut})`
            ).join(', ');

            showWarningMessage(
                `⚠️ Warning: The selected dates overlap with: ${hotelList}. Please verify this is intentional.`
            );
        }
    }

    // Update all remove button states
    function updateAllRemoveButtons() {
        const hotelBlocks = document.querySelectorAll('.hotel-block');
        hotelBlocks.forEach((block, index) => {
            const removeBtn = block.querySelector('.remove-hotel-btn');
            if (removeBtn) {
                removeBtn.disabled = hotelBlocks.length === 1;
            }
        });
    }

    // Show success message
    function showSuccessMessage(message) {
        const alertHtml = `
            <div class="alert alert-success alert-dismissible fade show" role="alert" style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
                <i class="fas fa-check-circle"></i> ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>`;
        document.body.insertAdjacentHTML('beforeend', alertHtml);

        // Auto-dismiss after 5 seconds
        setTimeout(() => {
            const alert = document.querySelector('.alert-success');
            if (alert) alert.remove();
        }, 5000);
    }

    // Show warning message
    function showWarningMessage(message) {
        const alertHtml = `
            <div class="alert alert-warning alert-dismissible fade show" role="alert" style="position: fixed; top: 80px; right: 20px; z-index: 9999; min-width: 300px;">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>`;
        document.body.insertAdjacentHTML('beforeend', alertHtml);

        // Auto-dismiss after 10 seconds
        setTimeout(() => {
            const alert = document.querySelector('.alert-warning');
            if (alert) alert.remove();
        }, 10000);
    }

    // Initialize Select2 for hotel dropdowns
    function initializeSelect2() {
        // Initialize Select2 for existing hotel dropdowns that aren't already initialized
        $('.select2-hotel').each(function() {
            if (!$(this).hasClass('select2-hidden-accessible')) {
                $(this).select2({
                    theme: 'bootstrap-5',
                    placeholder: 'Choose a hotel...',
                    allowClear: true,
                    width: '100%'
                });
            }
        });

        // Re-initialize Select2 when new hotel blocks are added
        $(document).on('select2:open', '.select2-hotel', function() {
            // Ensure proper styling
            $('.select2-container--bootstrap-5 .select2-search--dropdown').css('padding', '4px');
        });
    }

    // Initialize Select2 when DOM is ready
    document.addEventListener('DOMContentLoaded', function() {
        initializeSelect2();
    });

    // Note: Select2 initialization for new hotel blocks is handled directly in addHotelBlock() function
</script>

<!-- Select2 JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
