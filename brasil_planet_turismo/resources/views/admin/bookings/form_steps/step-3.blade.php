<div class="card multisteps-form__panel step-3 p-3 border-radius-xl bg-white" data-animation="FadeIn">
    <h6 style="text-align: left">Booking Information</h6>
    <div class="multisteps-form__content">
        <div id="trip-container">
            <div class="row mt-3 d-flex align-items-center trip-item">
                <div class="col-12 col-sm-6 mt-4 mt-sm-0 text-start">
                    <label>Trip Start Date <span style="color: #f94343">*</span></label>
                    <input class="multisteps-form__input form-control mb-3" type="date" name="trip_start_date"
                        id="trip_start_date" placeholder="Trip Start Date" value="{{ $trip->trip_start_date ?? '' }}"
                        required />
                </div>
                <div class="col-12 col-sm-6 mt-4 mt-sm-0 text-start">
                    <label>Trip End Date <span style="color: #f94343">*</span></label>
                    <input class="multisteps-form__input form-control mb-3" type="date" name="trip_end_date"
                        id="trip_end_date" placeholder="Trip End Date" value="{{ $trip->trip_end_date ?? '' }}"
                        required />
                </div>
                <div class="col-12 col-sm-6 mt-4 mt-sm-0 text-start">
                    <label>First Contact Date</label>
                    <input class="multisteps-form__input form-control mb-3" type="date" name="first_contact_date"
                        placeholder="First Contact Date" value="{{ $trip->first_contact_date ?? '' }}" />
                    <!--required-->
                </div>
                <div class="col-12 col-sm-6 mt-4 mt-sm-0 text-start">
                    <label>Trip Confirmation Date</label>
                    <input class="multisteps-form__input form-control mb-3" type="date" name="trip_confirmation_date"
                        placeholder="Trip Confirmation Date" value="{{ $trip->trip_confirmation_date ?? '' }}" />
                    <!--required-->
                </div>
                <div class="col-12 col-sm-6 mt-4 mt-sm-0 text-start" style="margin-top: -15px !important;">
                    <label>List of Itinerary</label>
                    <div class="dropdown custom-dropdown">
                        <button class="btn mb-0" type="button" id="itineraryDropdown" data-bs-toggle="dropdown"
                            aria-expanded="false" style="box-shadow: none">
                            <span style="text-transform: capitalize">Select</span>
                            <i class="bi bi-caret-down-fill"></i>
                        </button>
                        <div class="dropdown-menu custom-dropdown-menus" aria-labelledby="itineraryDropdown"
                            style="width: 100%; max-height: 300px; overflow-y: auto;">
                            <div class="custom-dropdown-search-container p-2">
                                <input type="text" id="userSearch" class="form-control"
                                    placeholder="Search itinerary" aria-label="Search itinerary" />
                            </div>
                            @php
                                $selectedItineraries = isset($trip->itinerary_id)
                                    ? json_decode($trip->itinerary_id, true)
                                    : [];
                            @endphp
                            <ul id="itineraryList" class="list-unstyled">
                                @foreach ($itineraries as $itinerary)
                                    <li class="d-flex gap-2 align-items-center">
                                        <input type="checkbox" name="itinerary_id[]" id="itinerary_{{ $loop->index }}"
                                            value="{{ Crypt::encrypt($itinerary->id) }}"
                                            {{ in_array($itinerary->id, $selectedItineraries) ? 'checked' : '' }}>
                                        <label for="itinerary_{{ $loop->index }}">{{ $itinerary->name }}</label>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 mt-4 mt-sm-0 text-start">
                    <label>How do you know about us?</label>
                    <div class="form-group mb-3 me-2 w-100">
                        <select class="form-select" name="how_did_you_hear"> <!--required-->
                            <option value="">Select</option>
                            @foreach ($know_about_us as $item)
                                <option value="{{ Crypt::encrypt($item->id) }}"
                                    {{ isset($trip) && $trip->how_know_about_us_id == $item->id ? 'selected' : '' }}>
                                    {{ $item->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-12 col-sm-12 mt-4 mt-sm-0 text-start">
                    <label>Staff Member</label>
                    <div class="form-group mb-3 me-2 w-100">
                        <select class="form-select" name="staff_member_id"> <!--required-->
                            <option value="">Select</option>
                            @foreach ($staff as $member)
                                <option value="{{ Crypt::encrypt($member->user->id) }}"
                                    {{ isset($trip) && $trip->staff_member_id == $member->user->id ? 'selected' : '' }}>
                                    {{ $member->user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-12 mt-4 mt-sm-0 text-start">
                    <label>Notes</label>
                    <textarea class="multisteps-form__input form-control mb-3" name="notes" type="text" placeholder="Add Notes"> {{ $trip->notes ?? '' }}</textarea> <!--required-->
                </div>

                <div class="col-12 col-sm-12 mt-4 mt-sm-0 text-start">
                    <div>
                        <p class="mb-0">Do you want to add this in stats page?</p>
                        <div class="d-flex gap-5 align-items-center flex-wrap">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" data-group="stats" name="stats"
                                    id="stats_yes" value="Yes" {{-- {{ isset($trip) && $trip->stats == 'Yes' ? 'checked' : '' }} --}} checked /> <!--required-->
                                <label class="form-check-label" for="stats_yes"> Yes </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" data-group="stats" name="stats"
                                    id="stats_no" value="No" {{-- {{ isset($trip) && $trip->stats == 'No' ? 'checked' : '' }} --}} /> <!--required-->
                                <label class="form-check-label" for="stats_no"> No </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-12 mt-4 mt-sm-0 text-start">
                    <label>Customers Notes</label>
                    <textarea class="multisteps-form__input form-control mb-3" name="customer_notes" type="text"
                        placeholder="Add Customers Notes">{{ $trip->customer_notes ?? '' }}</textarea> <!--required-->
                </div>

                <div id="payment-container">
                    <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
                        <h6 class="mt-4" style="text-align: left">Payment Details</h6>
                        <h6>
                            <img src="{{ asset('portal/assets/images/add-circle-icon.png') }}" alt=""
                                style="cursor: pointer" id="add-payment" />
                            <span style="color: #0000ee; text-decoration: underline; cursor: pointer;"
                                id="add-payment-text">
                                Add Another Payment
                            </span>
                        </h6>
                    </div>

                    @if (isset($trip) && $trip->booking && $trip->booking->payments->isNotEmpty())
                        @foreach ($trip->booking->payments as $index => $payment)
                            <div class="payment-fields row p-3 position-relative">
                                <div class="w-100 d-flex justify-content-end mb-2">
                                    <img src="{{ asset('portal/assets/images/subtract-circle-icon.png') }}"
                                        class="cursor-pointer remove-payment" alt="Remove Payment"
                                        style="width: 24px; height: 24px;" />
                                </div>
                                <input type="hidden" name="payment_id[{{ $index }}]"
                                    value="{{ Crypt::encrypt($payment->id) ?? '' }}">
                                <div class="col-12 col-sm-6 text-start">
                                    <label>Amount Date</label>
                                    <input class="form-control" type="date"
                                        name="payment_date[{{ $index }}]"
                                        value="{{ $payment->payment_date }}"> <!--required-->
                                </div>
                                <div class="col-12 col-sm-6 text-start">
                                    <label>Amount Received</label>
                                    <input class="form-control" type="text"
                                        name="payment_amount_received[{{ $index }}]"
                                        value="{{ $payment->payment_amount_received }}"> <!--required-->
                                </div>
                                <div class="col-12 col-sm-6 text-start">
                                    <label>Bank Name</label>
                                    <input class="form-control" type="text"
                                        name="payment_bank_name[{{ $index }}]"
                                        value="{{ $payment->payment_bank_name }}"> <!--required-->
                                </div>
                                <div class="col-12 col-sm-6 text-start">
                                    <label>Account No</label>
                                    <input class="form-control" type="text"
                                        name="payment_account_no[{{ $index }}]"
                                        value="{{ $payment->payment_account_no }}"> <!--required-->
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="payment-fields row p-3 position-relative">
                            <div class="w-100 d-flex justify-content-end mb-2">
                                <img src="{{ asset('portal/assets/images/subtract-circle-icon.png') }}"
                                    class="cursor-pointer remove-payment" alt="Remove Payment"
                                    style="width: 24px; height: 24px;" />
                            </div>
                            <div class="col-12 col-sm-6 text-start">
                                <label>Amount Date</label>
                                <input class="form-control" type="date" name="payment_date[0]"> <!--required-->
                            </div>
                            <div class="col-12 col-sm-6 text-start">
                                <label>Amount Received</label>
                                <input class="form-control" type="text" name="payment_amount_received[0]"
                                    placeholder="Amount Received"> <!--required-->
                            </div>
                            <div class="col-12 col-sm-6 text-start">
                                <label>Bank Name</label>
                                <input class="form-control" type="text" name="payment_bank_name[0]"
                                    placeholder="Bank Name"> <!--required-->
                            </div>
                            <div class="col-12 col-sm-6 text-start">
                                <label>Account No</label>
                                <input class="form-control" type="text" name="payment_account_no[0]"
                                    placeholder="Account No"> <!--required-->
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="button-row d-flex mt-4">
            <button class="btn bg-gradient-light mb-0 js-btn-prev" type="button" title="Prev"
                onclick="showStep(2)">
                Prev
            </button>
            <button class="btn ms-auto mb-0 save-booking-info" style="background-color: #6bbf50; color: white"
                type="button" title="Next" data-step="3">
                Next
            </button>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Get the date input elements
        const startDateInput = document.getElementById('trip_start_date');
        const endDateInput = document.getElementById('trip_end_date');

        // Function to validate dates
        function validateDates() {
            const startDate = startDateInput.value;
            const endDate = endDateInput.value;

            if (startDate && endDate) {
                const start = new Date(startDate);
                const end = new Date(endDate);

                // Check if end date is earlier than or equal to start date
                if (end <= start) {
                    // Show error message with better styling
                    const errorMessage = 'Trip end date must be after the trip start date!';

                    // Create a more user-friendly error display
                    let errorDiv = document.getElementById('date-error-message');
                    if (!errorDiv) {
                        errorDiv = document.createElement('div');
                        errorDiv.id = 'date-error-message';
                        errorDiv.style.color = '#f94343';
                        errorDiv.style.fontSize = '14px';
                        errorDiv.style.marginTop = '5px';
                        errorDiv.style.fontWeight = '500';
                        endDateInput.parentNode.appendChild(errorDiv);
                    }
                    errorDiv.textContent = errorMessage;

                    // Clear the end date
                    endDateInput.value = '';

                    // Focus on end date input
                    endDateInput.focus();

                    return false;
                } else {
                    // Clear error message if dates are valid
                    const errorDiv = document.getElementById('date-error-message');
                    if (errorDiv) {
                        errorDiv.remove();
                    }

                    // Show success message briefly
                    showSuccessMessage('Dates are valid!');
                }
            }
            return true;
        }

        // Function to show success message
        function showSuccessMessage(message) {
            let successDiv = document.getElementById('date-success-message');
            if (!successDiv) {
                successDiv = document.createElement('div');
                successDiv.id = 'date-success-message';
                successDiv.style.color = '#6bbf50';
                successDiv.style.fontSize = '14px';
                successDiv.style.marginTop = '5px';
                successDiv.style.fontWeight = '500';
                endDateInput.parentNode.appendChild(successDiv);
            }
            successDiv.textContent = message;

            // Remove success message after 2 seconds
            setTimeout(() => {
                if (successDiv && successDiv.parentNode) {
                    successDiv.remove();
                }
            }, 2000);
        }

        // Function to clear error and success messages
        function clearErrorMessages() {
            const errorDiv = document.getElementById('date-error-message');
            const successDiv = document.getElementById('date-success-message');
            if (errorDiv) {
                errorDiv.remove();
            }
            if (successDiv) {
                successDiv.remove();
            }
        }

        // Add event listeners
        startDateInput.addEventListener('blur', function() {
            clearErrorMessages(); // Clear any existing error messages
            if (this.value && endDateInput.value) {
                validateDates();
            }
        });

        endDateInput.addEventListener('blur', function() {
            clearErrorMessages(); // Clear any existing error messages
            if (startDateInput.value && this.value) {
                validateDates();
            }
        });

        // Clear error messages when user starts typing
        startDateInput.addEventListener('input', clearErrorMessages);
        endDateInput.addEventListener('input', clearErrorMessages);

        // Function to disable dates in end date picker
        function disableEndDates() {
            if (startDateInput.value) {
                const startDate = new Date(startDateInput.value);
                const today = new Date();

                // Set minimum date to start date
                endDateInput.min = startDateInput.value;

                // If end date is already set and is earlier than or equal to start date, clear it
                if (endDateInput.value) {
                    const endDate = new Date(endDateInput.value);
                    if (endDate <= startDate) {
                        endDateInput.value = '';
                        clearErrorMessages();
                    }
                }

                // Add visual indication that dates before start date are disabled
                endDateInput.addEventListener('focus', function() {
                    this.title = 'Please select a date after ' + startDateInput.value;
                });
            }
        }

        // Set minimum date for end date when start date changes
        startDateInput.addEventListener('change', function() {
            if (this.value) {
                disableEndDates();
            } else {
                // Reset end date constraints if start date is cleared
                endDateInput.min = '';
                endDateInput.title = '';
            }
        });

        // Prevent past dates for start date
        startDateInput.addEventListener('blur', function() {
            // Validate only when user leaves the field
            if (!this.value) return;

            const selectedDate = new Date(this.value);
            const today = new Date();
            today.setHours(0, 0, 0, 0);

            if (isNaN(selectedDate.getTime())) {
                alert('Please enter a valid date!');
                this.value = '';
                this.focus();
                return;
            }

            if (selectedDate < today) {
                alert('Trip start date cannot be in the past!');
                this.value = '';
                this.focus();
                return;
            }
        });

        // Set minimum date to today for start date
        const today = new Date().toISOString().split('T')[0];
        startDateInput.min = today;

        // Initialize date constraints if start date is already set
        if (startDateInput.value) {
            disableEndDates();
        }

        // Initialize itinerary display functionality
        initializeItineraryDisplay();
    });

    // Initialize itinerary display functionality
    function initializeItineraryDisplay() {
        const $itineraryDropdown = $('#itineraryDropdown');
        const $itineraryList = $('#itineraryList');
        const $searchInput = $('#userSearch');

        // Update dropdown button text based on selected checkboxes
        function updateItineraryDisplay() {
            const selectedCheckboxes = $itineraryList.find('input[type="checkbox"]:checked');
            const selectedNames = selectedCheckboxes.map(function() {
                return $(this).next('label').text();
            }).get();

            if (selectedNames.length === 0) {
                $itineraryDropdown.find('span').text('Select');
            } else if (selectedNames.length === 1) {
                $itineraryDropdown.find('span').text(selectedNames[0]);
            } else {
                // Show all selected names, truncated if too long
                const displayText = selectedNames.join(', ');
                if (displayText.length > 50) {
                    $itineraryDropdown.find('span').text(displayText.substring(0, 47) + '...');
                    $itineraryDropdown.attr('title', displayText); // Tooltip with full text
                } else {
                    $itineraryDropdown.find('span').text(displayText);
                    $itineraryDropdown.removeAttr('title');
                }
            }
        }

        // Search functionality for itinerary list
        $searchInput.on('input', function() {
            const searchTerm = $(this).val().toLowerCase();
            $itineraryList.find('li').each(function() {
                const $li = $(this);
                const text = $li.find('label').text().toLowerCase();
                if (text.includes(searchTerm)) {
                    $li.show();
                } else {
                    $li.hide();
                }
            });
        });

        // Update display when checkboxes change
        $itineraryList.on('change', 'input[type="checkbox"]', function() {
            updateItineraryDisplay();
        });

        // Initialize display on page load
        updateItineraryDisplay();
    }
</script>
