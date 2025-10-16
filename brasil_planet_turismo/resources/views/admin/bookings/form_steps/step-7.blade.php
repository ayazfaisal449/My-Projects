<div class="card multisteps-form__panel step-7 p-3 border-radius-xl bg-white" data-animation="FadeIn">
    <h6 style="text-align: left">Preview</h6>
    <div class="multisteps-form__content">
        <div id="preview-container">

            <!-- STEP 1: Basic Information -->
            <div class="preview-section mb-4">
                <div class="section-header bg-primary text-white p-3 rounded-top">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Step 1: Basic Information</h5>
                </div>
                <div class="section-content bg-light p-4 rounded-bottom">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="info-item">
                                <label class="info-label">Trip Name</label>
                                <span class="info-value">{{ $trip?->trip_name ?? 'Not specified' }}</span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="info-item">
                                <label class="info-label">Number of Persons</label>
                                <span class="info-value">{{ $trip?->no_of_persons ?? 'Not specified' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- STEP 2: User Information -->
            <div class="preview-section mb-4">
                <div class="section-header bg-success text-white p-3 rounded-top">
                    <h5 class="mb-0"><i class="fas fa-user me-2"></i>Step 2: User Information</h5>
                </div>
                <div class="section-content bg-light p-4 rounded-bottom">
                    <div class="row">
                        <!-- Tour Operator Section -->
                        <div class="col-md-6 mb-3">
                            <div class="info-item">
                                <label class="info-label">Tour Operator</label>
                                <span
                                    class="info-value">{{ optional($trip?->booking)?->tour_operator_id ? 'Yes' : 'No' }}</span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="info-item">
                                <label class="info-label">Operator Name</label>
                                <span
                                    class="info-value">{{ optional($trip?->booking)->tourOperator?->name ?? 'Not specified' }}</span>
                            </div>
                        </div>

                        <!-- Contact Information -->
                        <div class="col-md-6 mb-3">
                            <div class="info-item">
                                <label class="info-label">Contact Name</label>
                                <span
                                    class="info-value">{{ optional($trip?->booking)->contact_name ?? 'Not specified' }}</span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="info-item">
                                <label class="info-label">Contact Email</label>
                                <span
                                    class="info-value">{{ optional($trip?->booking)->contact_email ?? 'Not specified' }}</span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="info-item">
                                <label class="info-label">Contact Phone</label>
                                <span
                                    class="info-value">{{ optional($trip?->booking)->contact_phone ?? 'Not specified' }}</span>
                            </div>
                        </div>

                        <!-- Location Information Table -->
                        <div class="col-12">
                            <table class="table table-bordered table-sm">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-center">Nationality</th>
                                        <th class="text-center">State</th>
                                        <th class="text-center">City</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-center">{{ optional($trip?->booking)->country?->name ?? 'Not specified' }}</td>
                                        <td class="text-center">{{ optional($trip?->booking)->state?->name ?? 'Not specified' }}</td>
                                        <td class="text-center">{{ optional($trip?->booking)->city?->name ?? 'Not specified' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- STEP 3: Persons Information -->
            @if ($trip && optional($trip?->booking)->persons && $trip?->booking?->persons?->count() > 0)
                <div class="preview-section mb-4">
                    <div class="section-header bg-info text-white p-3 rounded-top">
                        <h5 class="mb-0"><i class="fas fa-users me-2"></i>Step 3: Persons Information</h5>
                    </div>
                    <div class="section-content bg-light p-4 rounded-bottom">
                        @foreach ($trip?->booking?->persons ?? [] as $index => $person)
                            <div class="person-card mb-3 p-3 border rounded">
                                <h6 class="text-primary mb-3">Person {{ $index + 1 }}</h6>
                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <div class="info-item">
                                            <label class="info-label">Name</label>
                                            <span
                                                class="info-value">{{ $person->person_name ?? 'Not specified' }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="info-item">
                                            <label class="info-label">Date of Birth</label>
                                            <span
                                                class="info-value">{{ $person->person_dob ?? 'Not specified' }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="info-item">
                                            <label class="info-label">Passport Number</label>
                                            <span
                                                class="info-value">{{ $person->person_passport_no ?? 'Not specified' }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="info-item">
                                            <label class="info-label">Phone</label>
                                            <span
                                                class="info-value">{{ $person->person_phone ?? 'Not specified' }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- STEP 4: Rooming List -->
            @if (isset($initialRoomAssignments) && count($initialRoomAssignments) > 0)
                <div class="preview-section mb-4">
                    <div class="section-header bg-secondary text-white p-3 rounded-top">
                        <h5 class="mb-0"><i class="fas fa-bed me-2"></i>Step 4: Rooming List</h5>
                    </div>
                    <div class="section-content bg-light p-4 rounded-bottom">
                        @foreach ($initialRoomAssignments as $index => $assignment)
                            <div class="room-card mb-3 p-3 border rounded">
                                <h6 class="text-secondary mb-3">Room {{ $index + 1 }}</h6>
                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <div class="info-item">
                                            <label class="info-label">Persons</label>
                                            <span class="info-value">
                                                @if (isset($assignment['persons_summary_info']))
                                                    {{ implode(', ', array_column($assignment['persons_summary_info'], 'name')) }}
                                                @else
                                                    Not specified
                                                @endif
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="info-item">
                                            <label class="info-label">Room Category</label>
                                            <span
                                                class="info-value">{{ $assignment['roomCategory']['name'] ?? 'Not specified' }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="info-item">
                                            <label class="info-label">Room Type</label>
                                            <span
                                                class="info-value">{{ $assignment['roomType']['name'] ?? 'Not specified' }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- STEP 5: Hotels -->
            @if (isset($booking_hotels_data) && count($booking_hotels_data) > 0)
                <div class="preview-section mb-4">
                    <div class="section-header bg-dark text-white p-3 rounded-top">
                        <h5 class="mb-0"><i class="fas fa-hotel me-2"></i>Step 5: Hotels</h5>
                    </div>
                    <div class="section-content bg-light p-4 rounded-bottom">
                        @foreach ($booking_hotels_data as $index => $hotel)
                            <div class="hotel-card mb-4 p-3 border rounded">
                                <h6 class="text-dark mb-3">Hotel {{ $index + 1 }}:
                                    {{ $hotel['hotel_name_for_display'] ?? 'Unknown Hotel' }}</h6>
                                <div class="row">
                                    <!-- Hotel Basic Information -->
                                    <div class="col-md-6 mb-2">
                                        <div class="info-item">
                                            <label class="info-label">Hotel Name</label>
                                            <span
                                                class="info-value">{{ $hotel['hotel_name_for_display'] ?? 'Not specified' }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="info-item">
                                            <label class="info-label">Check-in Date</label>
                                            <span
                                                class="info-value">{{ $hotel['check_in_date'] ?? 'Not specified' }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="info-item">
                                            <label class="info-label">Check-out Date</label>
                                            <span
                                                class="info-value">{{ $hotel['check_out_date'] ?? 'Not specified' }}</span>
                                        </div>
                                    </div>

                                    <!-- Financial Information -->
                                    <div class="col-md-6 mb-2">
                                        <div class="info-item">
                                            <label class="info-label">Extra Charges</label>
                                            <span
                                                class="info-value">{{ $hotel['extra_charges'] ?? 'Not specified' }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="info-item">
                                            <label class="info-label">Special Discount</label>
                                            <span
                                                class="info-value">{{ $hotel['special_discount'] ?? 'Not specified' }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="info-item">
                                            <label class="info-label">Extra Charges Comments</label>
                                            <span
                                                class="info-value">{{ $hotel['extra_charges_comments'] ?? 'Not specified' }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="info-item">
                                            <label class="info-label">Special Discount Comments</label>
                                            <span
                                                class="info-value">{{ $hotel['special_discount_comments'] ?? 'Not specified' }}</span>
                                        </div>
                                    </div>

                                    <!-- Hotel Notes -->
                                    @if (isset($hotel['hotel_notes']) && count($hotel['hotel_notes']) > 0)
                                        <div class="col-md-12 mb-3">
                                            <div class="info-item">
                                                <label class="info-label">Hotel Notes</label>
                                                <div class="info-value">
                                                    @foreach ($hotel['hotel_notes'] as $noteIndex => $note)
                                                        <div class="note-item mb-1 p-2 bg-white rounded border">
                                                            <strong>Note {{ $noteIndex + 1 }}:</strong>
                                                            {{ $note['text'] ?? 'No text' }}
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Room Configurations -->
                                    @if (isset($hotel['room_configurations']) && count($hotel['room_configurations']) > 0)
                                        <div class="col-md-12 mb-3">
                                            <h6 class="text-muted">Room Configurations:</h6>
                                            @foreach ($hotel['room_configurations'] as $roomIndex => $roomConfig)
                                                <div class="room-config mb-2 p-2 bg-white rounded border">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <strong>Persons:</strong>
                                                            @if (isset($roomConfig['persons_summary_info']))
                                                                {{ implode(', ', array_column($roomConfig['persons_summary_info'], 'name')) }}
                                                            @else
                                                                Not specified
                                                            @endif
                                                        </div>
                                                        <div class="col-md-6">
                                                            <strong>Room Type:</strong>
                                                            @if (isset($roomConfig['type_id']))
                                                                {{ $trip?->roomTypeInfo(Crypt::decrypt($roomConfig['type_id']))?->name ?? 'Unknown' }}
                                                            @else
                                                                Not specified
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- STEP 6: Services -->
            @if (isset($booking_trip_services_data) && count($booking_trip_services_data) > 0)
                <div class="preview-section mb-4">
                    <div class="section-header bg-purple text-white p-3 rounded-top">
                        <h5 class="mb-0"><i class="fas fa-concierge-bell me-2"></i>Step 6: Services</h5>
                    </div>
                    <div class="section-content bg-light p-4 rounded-bottom">
                        @foreach ($booking_trip_services_data as $index => $service)
                            <div class="service-card mb-4 p-3 border rounded">
                                <h6 class="text-purple mb-3">Service {{ $index + 1 }}</h6>
                                <div class="row">
                                    <!-- Service Basic Information -->
                                    <div class="col-md-6 mb-2">
                                        <div class="info-item">
                                            <label class="info-label">Service Start Date</label>
                                            <span
                                                class="info-value">{{ $service['service_start_date'] ?? 'Not specified' }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="info-item">
                                            <label class="info-label">Number of Persons</label>
                                            <span
                                                class="info-value">{{ $service['service_number_of_person'] ?? 'Not specified' }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="info-item">
                                            <label class="info-label">Destination</label>
                                            <span
                                                class="info-value">{{ $service['service_destination'] ?? 'Not specified' }}</span>
                                        </div>
                                    </div>

                                    <!-- Service Details -->
                                    <div class="col-md-6 mb-2">
                                        <div class="info-item">
                                            <label class="info-label">Service</label>
                                            <span
                                                class="info-value">{{ $service['service']?->service_name ?? 'Not specified' }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="info-item">
                                            <label class="info-label">Supplier</label>
                                            <span
                                                class="info-value">{{ $service['supplier']?->user?->name ?? 'Not specified' }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="info-item">
                                            <label class="info-label">Service Time</label>
                                            <span
                                                class="info-value">{{ $service['service_time'] ?? 'Not specified' }}</span>
                                        </div>
                                    </div>

                                    <!-- Financial Information -->
                                    <div class="col-md-6 mb-2">
                                        <div class="info-item">
                                            <label class="info-label">Price</label>
                                            <span
                                                class="info-value">{{ $service['service_price'] ?? 'Not specified' }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="info-item">
                                            <label class="info-label">Extra Charges</label>
                                            <span
                                                class="info-value">{{ $service['service_extra_charges'] ?? 'Not specified' }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="info-item">
                                            <label class="info-label">Special Discount</label>
                                            <span
                                                class="info-value">{{ $service['service_special_discount'] ?? 'Not specified' }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="info-item">
                                            <label class="info-label">Extra Charges Comments</label>
                                            <span
                                                class="info-value">{{ $service['service_extra_charges_comments'] ?? 'Not specified' }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="info-item">
                                            <label class="info-label">Special Discount Comments</label>
                                            <span
                                                class="info-value">{{ $service['service_special_discount_comments'] ?? 'Not specified' }}</span>
                                        </div>
                                    </div>

                                    <!-- Participants -->
                                    <div class="col-md-12 mb-2">
                                        <div class="info-item">
                                            <label class="info-label">Participants</label>
                                            <span class="info-value">
                                                @if (isset($service['participant_ids']) && count($service['participant_ids']) > 0)
                                                    @foreach ($service['participant_ids'] as $participantId)
                                                        {{ $trip?->personInfo($participantId)?->person_name ?? 'Unknown' }}
                                                        @if (!$loop->last)
                                                            ,
                                                        @endif
                                                    @endforeach
                                                @else
                                                    Not specified
                                                @endif
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Service Notes -->
                                    @if (isset($service['general_notes']) && count($service['general_notes']) > 0)
                                        <div class="col-md-12 mb-3">
                                            <div class="info-item">
                                                <label class="info-label">General Notes</label>
                                                <div class="info-value">
                                                    @foreach ($service['general_notes'] as $noteIndex => $note)
                                                        <div class="note-item mb-1 p-2 bg-white rounded border">
                                                            <strong>Note {{ $noteIndex + 1 }}:</strong>
                                                            {{ $note['text'] ?? 'No text' }}
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Provider Notes -->
                                    @if (isset($service['provider_notes']) && count($service['provider_notes']) > 0)
                                        <div class="col-md-12 mb-3">
                                            <div class="info-item">
                                                <label class="info-label">Provider Notes</label>
                                                <div class="info-value">
                                                    @foreach ($service['provider_notes'] as $noteIndex => $note)
                                                        <div class="note-item mb-1 p-2 bg-white rounded border">
                                                            <strong>Note {{ $noteIndex + 1 }}:</strong>
                                                            {{ $note['text'] ?? 'No text' }}
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Additional Trip Information -->
            <div class="preview-section mb-4">
                <div class="section-header bg-warning text-dark p-3 rounded-top">
                    <h5 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Additional Trip Information</h5>
                </div>
                <div class="section-content bg-light p-4 rounded-bottom">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="info-item">
                                <label class="info-label">Trip Start Date</label>
                                <span class="info-value">{{ $trip?->trip_start_date ?? 'Not specified' }}</span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="info-item">
                                <label class="info-label">Trip End Date</label>
                                <span class="info-value">{{ $trip?->trip_end_date ?? 'Not specified' }}</span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="info-item">
                                <label class="info-label">First Contact Date</label>
                                <span class="info-value">{{ $trip?->first_contact_date ?? 'Not specified' }}</span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="info-item">
                                <label class="info-label">Trip Confirmation Date</label>
                                <span class="info-value">{{ $trip?->trip_confirmation_date ?? 'Not specified' }}</span>
                            </div>
                        </div>
                        @if ($trip?->itinerary_id)
                            <div class="col-md-12 mb-3">
                                <div class="info-item">
                                    <label class="info-label">Itinerary</label>
                                    <div class="info-value">
                                        @php
                                            $selectedItineraries = json_decode($trip?->itinerary_id ?? '', true) ?? [];
                                        @endphp
                                        @foreach ($selectedItineraries as $key => $itinerary)
                                            <span class="badge bg-secondary me-2 mb-1">Option {{ $key + 1 }}:
                                                {{ $trip?->itineraryInfo($itinerary)?->name ?? 'Unknown' }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif
                        <div class="col-md-6 mb-3">
                            <div class="info-item">
                                <label class="info-label">How do you know about us?</label>
                                <span
                                    class="info-value">{{ $trip?->howKnowAboutUsInfo?->name ?? 'Not specified' }}</span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="info-item">
                                <label class="info-label">Staff Member</label>
                                <span class="info-value">{{ $trip?->staffMember?->name ?? 'Not specified' }}</span>
                            </div>
                        </div>
                        @if ($trip?->notes)
                            <div class="col-md-12 mb-3">
                                <div class="info-item">
                                    <label class="info-label">Notes</label>
                                    <span class="info-value">{{ $trip?->notes }}</span>
                                </div>
                            </div>
                        @endif
                        @if ($trip?->customer_notes)
                            <div class="col-md-12 mb-3">
                                <div class="info-item">
                                    <label class="info-label">Customer Notes</label>
                                    <span class="info-value">{{ $trip?->customer_notes }}</span>
                                </div>
                            </div>
                        @endif
                        <div class="col-md-6 mb-3">
                            <div class="info-item">
                                <label class="info-label">Include in Stats</label>
                                <span class="info-value">{{ $trip?->stats ?? 'Not specified' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Details -->
            @if ($trip && optional($trip?->booking)->payments && $trip?->booking?->payments?->count() > 0)
                <div class="preview-section mb-4">
                    <div class="section-header bg-danger text-white p-3 rounded-top">
                        <h5 class="mb-0"><i class="fas fa-credit-card me-2"></i>Payment Details</h5>
                    </div>
                    <div class="section-content bg-light p-4 rounded-bottom">
                        @foreach ($trip?->booking?->payments ?? [] as $index => $payment)
                            <div class="payment-card mb-3 p-3 border rounded">
                                <h6 class="text-danger mb-3">Payment {{ $index + 1 }}</h6>
                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <div class="info-item">
                                            <label class="info-label">Payment Date</label>
                                            <span
                                                class="info-value">{{ $payment->payment_date ?? 'Not specified' }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="info-item">
                                            <label class="info-label">Amount Received</label>
                                            <span
                                                class="info-value">{{ $payment->payment_amount_received ?? 'Not specified' }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="info-item">
                                            <label class="info-label">Bank Name</label>
                                            <span
                                                class="info-value">{{ $payment->payment_bank_name ?? 'Not specified' }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="info-item">
                                            <label class="info-label">Account Number</label>
                                            <span
                                                class="info-value">{{ $payment->payment_account_no ?? 'Not specified' }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </div>
    
    <!-- Step 7 Navigation Buttons -->
    <div class="button-row d-flex mt-4 justify-content-between">
        <button class="btn bg-gradient-light mb-0 js-btn-prev" type="button" title="Prev"
            onclick="BookingFormManager.steps.show(6)">
            Prev
        </button>
        <button class="btn ms-auto mb-0 save-booking-info" style="background-color: #6bbf50; color: white;"
            type="button" title="Submit" data-step="7">
            Submit
        </button>
    </div>
</div>

<style>
    .preview-section {
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
        overflow: hidden;
    }

    .section-header {
        font-weight: 600;
    }

    .section-content {
        border-top: none;
    }

    .info-item {
        display: flex;
        flex-direction: column;
        gap: 4px;
        min-height: 60px;
        justify-content: flex-start;
    }

    .info-label {
        font-weight: 600;
        color: #6c757d;
        font-size: 0.875rem;
        margin: 0;
    }

    .info-value {
        color: #212529;
        font-size: 0.95rem;
        word-break: break-word;
    }

    .person-card,
    .payment-card,
    .room-card,
    .hotel-card,
    .service-card {
        background: #f8f9fa;
        border-left: 4px solid #007bff;
    }

    .room-config {
        background: #ffffff;
        border-left: 3px solid #28a745;
    }

    .note-item {
        background: #ffffff;
        border-left: 3px solid #17a2b8;
    }

    .bg-purple {
        background-color: #6f42c1 !important;
    }

    .text-purple {
        color: #6f42c1 !important;
    }

    /* Table styling for location information */
    .table {
        margin-bottom: 0;
    }
    
    .table th {
        background-color: #f8f9fa;
        border-color: #dee2e6;
        font-weight: 600;
        font-size: 0.875rem;
        padding: 0.75rem;
    }
    
    .table td {
        border-color: #dee2e6;
        padding: 0.75rem;
        vertical-align: middle;
    }
    
    .table-sm th,
    .table-sm td {
        padding: 0.5rem;
    }

    @media (max-width: 768px) {
        .info-item {
            margin-bottom: 1rem;
            min-height: auto;
        }

        .section-content {
            padding: 1rem;
        }
    }
</style>
