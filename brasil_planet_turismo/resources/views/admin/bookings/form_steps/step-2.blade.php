<div class="card multisteps-form__panel step-2 p-3 border-radius-xl bg-white" data-animation="FadeIn">
    <h6 style="text-align: left">Choose an option</h6>
    <div class="multisteps-form__content">
        <div id="trip-container">
            <div class="row mt-3 d-flex align-items-center trip-item">
                <div class="form-check mx-2" style="text-align: left">
                    <input type="checkbox" name="tour_operator" id="tour-operator" value="1" {{ optional(optional($trip)->booking)->tour_operator_id ? 'checked' : '' }} onclick="toggleDropdown(this)" />
                    <label class="form-check-label" for="tour-operator">
                        Tour Operator
                    </label>
                </div>
                <div id="tour-operator-field" class="col-12 mt-4 mt-sm-0 text-start mb-3" style="display: none">
                    <label>Tour Operator</label>
                    <div class="form-group mb-0 me-2 w-100">
                        <select class="form-select" name="tour_operator_id">
                            <option value="">Select</option>
                            @foreach ($suppliers as $supplier)
                                <option value="{{ Crypt::encrypt($supplier->user->id) }}"{{ optional(optional($trip)->booking)->tour_operator_id == $supplier->user->id ? 'selected' : '' }}>
                                    {{ $supplier->user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-12 col-sm-4 mt-4 mt-sm-0 text-start">
                    <label>Name</label>
                    <input class="multisteps-form__input form-control mb-3" type="text" name="contact_name" placeholder="Name" value="{{ optional(optional($trip)->booking)->contact_name }}" /> <!--required-->
                </div>
                <div class="col-12 col-sm-4 mt-4 mt-sm-0 text-start">
                    <label>Email</label>
                    <input class="multisteps-form__input form-control mb-3" type="email" name="contact_email" placeholder="Email" value="{{ optional(optional($trip)->booking)->contact_email }}" /> <!--required-->
                </div>
                <div class="col-12 col-sm-4 mt-4 mt-sm-0 text-start">
                    <label>Nationality</label>
                    <div class="form-group mb-3 me-2 w-100">
                        <select class="form-select" name="nationality_id" id="nationality_id">
                            <option value="">Select Nationality</option>
                            @foreach ($countries as $country)
                                <option value="{{ Crypt::encrypt($country->id) }}" {{ (isset($booking_data['nationality']) && $booking_data['nationality'] == $country->id) ? 'selected' : '' }}>
                                    {{ $country->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row" id="location-container" style="display: none;">
                    <div class="col-12 col-sm-4 mt-4 mt-sm-0 text-start" id="state-field" style="display: none;">
                        <label>State <span class="text-danger">*</span></label>
                        <div class="form-group mb-3 me-2 w-100">
                            <select id="state" class="form-select" name="state_id">
                                <option value="">Select State</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-12 col-sm-4 mt-4 mt-sm-0 text-start">
                        <label>City <span class="text-danger">*</span></label>
                        <div class="form-group mb-3 me-2 w-100">
                            <select id="city_id" name="city_id" class="form-select" disabled>
                                <option value="">Select a city</option>
                            </select>
                        </div>
                    </div>
                </div>
                {{-- <div class="col-12 col-sm-3 mt-4 mt-sm-0 text-start">
                    <label>Add New City</label>
                    <input class="multisteps-form__input form-control mb-3" type="text" name="new_city_name" placeholder="Add New City" />
                </div>
                <div class="col-12 col-sm-1 mt-4 mt-sm-0 text-start">
                    <button class="ms-auto mb-0 mt-3" style="background-color: #2e5492; color: white; border: none; border-radius: 8px; padding: 6px 12px; " type="button">
                        SAVE
                    </button>
                </div> --}}
                <div class="persons-in-trip-container">
                    @php
                        $persons = optional(optional($trip)->booking)->persons;
                        $count = $persons && $persons->isNotEmpty() ? $persons->count() : $trip->no_of_persons ?? 0;
                    @endphp
                    @for ($i = 0; $i < $count; $i++)
                        @if (optional($trip)->booking)
                            <div class="person-details-block">
                                <h6 class="mt-4 person-title" style="text-align: left">
                                    Person {{ $i + 1 }}
                                </h6>
                                <div class="row">
                                    <input type="hidden" name="person_id[{{ $i }}]" value="{{ Crypt::encrypt($persons[$i]->id) ?? '' }}">
                                    <div class="col-12 col-sm-4 mt-4 mt-sm-0 text-start">
                                        <label for="person_name_{{ $i }}">Name <span style="color: red">*</span></label>
                                        <input class="multisteps-form__input form-control mb-3" type="text" name="person_name[{{ $i }}]" id="person_name_{{ $i }}" placeholder="Name"
                                            value="{{ $persons[$i]->person_name ?? '' }}" required/> <!--required-->
                                    </div>
                                    <div class="col-12 col-sm-4 mt-4 mt-sm-0 text-start">
                                        <label for="person_dob_{{ $i }}">DOB</label>
                                        <input class="multisteps-form__input form-control mb-3" type="date" name="person_dob[{{ $i }}]" id="person_dob_{{ $i }}" placeholder="DOB"
                                            value="{{ $persons[$i]->person_dob ?? '' }}" /> <!--required-->
                                    </div>
                                    <div class="col-12 col-sm-4 mt-4 mt-sm-0 text-start">
                                        <label for="person_passport_no_{{ $i }}">Passport no</label>
                                        <input class="multisteps-form__input form-control mb-3" type="text" name="person_passport_no[{{ $i }}]" id="person_passport_no_{{ $i }}" placeholder="Passport no"
                                            value="{{ $persons[$i]->person_passport_no ?? '' }}" /> <!--required-->
                                    </div>
                                    <div class="col-12 col-sm-4 mt-4 mt-sm-0 text-start">
                                        <label for="person_phone_{{ $i }}">Phone Number</label>
                                        <input class="multisteps-form__input form-control mb-3" type="tel" name="person_phone[{{ $i }}]" id="person_phone_{{ $i }}" placeholder="Phone Number"
                                            value="{{ $persons[$i]->person_phone ?? '' }}" />
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="person-details-block">
                                <h6 class="mt-4 person-title" style="text-align: left">
                                    Person {{ $i + 1 }}
                                </h6>
                                <div class="row">
                                    <input type="hidden" name="person_id[{{ $i }}]">
                                    <div class="col-12 col-sm-4 mt-4 mt-sm-0 text-start">
                                        <label for="person_name_{{ $i }}">Name <span style="color: red">*</span></label>
                                        <input class="multisteps-form__input form-control mb-3" type="text" name="person_name[{{ $i }}]" id="person_name_{{ $i }}" placeholder="Name" /> <!--required-->
                                    </div>
                                    <div class="col-12 col-sm-4 mt-4 mt-sm-0 text-start">
                                        <label for="person_dob_{{ $i }}">DOB</label>
                                        <input class="multisteps-form__input form-control mb-3" type="date" name="person_dob[{{ $i }}]" id="person_dob_{{ $i }}" placeholder="DOB" /> <!--required-->
                                    </div>
                                    <div class="col-12 col-sm-4 mt-4 mt-sm-0 text-start">
                                        <label for="person_passport_no_{{ $i }}">Passport no</label>
                                        <input class="multisteps-form__input form-control mb-3" type="text" name="person_passport_no[{{ $i }}]" id="person_passport_no_{{ $i }}" placeholder="Passport no" /> <!--required-->
                                    </div>
                                    <div class="col-12 col-sm-4 mt-4 mt-sm-0 text-start">
                                        <label for="person_phone_{{ $i }}">Phone Number</label>
                                        <input class="multisteps-form__input form-control mb-3" type="tel" name="person_phone[{{ $i }}]" id="person_phone_{{ $i }}" placeholder="Phone Number" />
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endfor
                </div>
                <input type="hidden" name="booking_id" id="booking_id" value="{{ isset($trip) && isset($trip->booking) && $trip->booking->id ? Crypt::encrypt($trip->booking->id) : '' }}">
                <div class="button-row d-flex mt-4">
                    <button class="btn bg-gradient-light mb-0 js-btn-prev" type="button" onclick="showStep(1)">Prev</button>
                    <button class="btn ms-auto mb-0 save-booking-info" style="background-color: #6bbf50; color: white" type="button" data-step="2">Next</button>
                </div>
            </div>
        </div>
    </div>
</div>
