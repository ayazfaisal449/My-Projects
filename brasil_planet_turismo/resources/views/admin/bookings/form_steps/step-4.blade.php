<div class="card multisteps-form__panel step-4 p-3 border-radius-xl bg-white" data-animation="FadeIn">
    <h6 style="text-align: left">Rooming List</h6>
    <div class="multisteps-form__content">
        <div id="trip-container">
            <div class="row mt-3 d-flex align-items-center trip-item">
                <div id="booking-notes-container">
                    @php
                        $existingNotes = optional(optional($trip)->booking)->tripNotes ?? collect();
                    @endphp
                    @forelse ($existingNotes as $noteIndex => $note)
                        <div class="row booking-note-field d-flex align-items-center {{ $noteIndex > 0 ? 'mt-2' : '' }}">
                            <input type="hidden" name="rooming_booking_note_ids[{{ $noteIndex }}]"
                                value="{{ Crypt::encrypt($note->id) }}">
                            <div class="col-12 col-sm-11 mt-4 mt-sm-0 text-start mb-2">
                                @if ($noteIndex == 0)
                                    <label>Booking Notes</label>
                                @endif
                                <textarea class="multisteps-form__input form-control" name="rooming_booking_notes[{{ $noteIndex }}]" type="text"
                                    placeholder="Add Booking Notes">{{ $note->booking_notes }}</textarea> <!--required-->
                            </div>
                            <div class="col-12 col-sm-1 mt-4 mt-sm-0 text-start">
                                @if ($loop->first)
                                    <img src="{{ asset('portal/assets/images/add-circle.png') }}" alt="Add Note"
                                        class="add-circle add-booking-note-trigger"
                                        style="cursor: pointer; margin-top: 10px; width: 24px;" />
                                @else
                                    <img src="{{ asset('portal/assets/images/subtract-circle-icon.png') }}"
                                        alt="Remove Note" class="remove-booking-note"
                                        style="cursor: pointer; margin-top: 10px; width: 24px;" />
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="row booking-note-field d-flex align-items-center">
                            <input type="hidden" name="rooming_booking_note_ids[0]" value="">
                            {{-- Empty value for new note --}}
                            <div class="col-12 col-sm-11 mt-4 mt-sm-0 text-start">
                                <label>Booking Notes</label>
                                <textarea class="multisteps-form__input form-control mb-3" name="rooming_booking_notes[0]" type="text"
                                    placeholder="Add Booking Notes"></textarea> <!--required-->
                            </div>
                            <div class="col-12 col-sm-1 mt-4 mt-sm-0 text-start">
                                <img src="{{ asset('portal/assets/images/add-circle.png') }}" alt="Add Note"
                                    class="add-circle add-booking-note-trigger"
                                    style="cursor: pointer; margin-top: 10px; width: 24px;" />
                            </div>
                        </div>
                    @endforelse
                </div>
                <h6 style="text-align: left">Select your Room</h6>
                <div id="dropdown-container">
                    @php
                        $assignments = $initialRoomAssignments ?? [];
                    @endphp

                    @forelse ($assignments as $assignmentIndex => $assignment)
                        @php
                            $assignedPersonIds = collect($assignment['persons'])->pluck('id')->all();
                            $assignedRawRoomCategoryIdFromAssignment =
                                $assignment['assigned_raw_room_category_id'] ?? null;
                            $assignedRawRoomTypeIdFromAssignment = $assignment['assigned_raw_room_type_id'] ?? null;

                        @endphp
                        <div class="row dropdown-field align-items-center {{ $assignmentIndex > 0 ? 'mt-3' : '' }}">
                            <div class="col-12 col-sm-6 mt-4 mt-sm-0 text-start" style="margin-top: -15px !important">
                                <label>Select Person</label>
                                <div class="dropdown custom-dropdown">
                                    <button class="btn mb-0" type="button" id="userDropdown_{{ $assignmentIndex }}"
                                        data-bs-toggle="dropdown" aria-expanded="false" style="box-shadow: none">
                                        <span style="text-transform: capitalize">
                                            {{ !empty($assignment['persons_summary_info']) ? implode(', ', array_column($assignment['persons_summary_info'], 'name')) : 'Select' }}
                                        </span>

                                        <i class="bi bi-caret-down-fill"></i>
                                    </button>
                                    <div class="dropdown-menu custom-dropdown-menus"
                                        aria-labelledby="userDropdown_{{ $assignmentIndex }}">
                                        <div class="custom-dropdown-search-container">
                                            <input type="text" class="form-control userSearchInput"
                                                placeholder="Search" aria-label="Search user" />
                                        </div>
                                        <ul class="list-unstyled mt-2 p-2 mb-0 userListContainer">
                                            @foreach ($assignment['all_persons_with_selection_status'] as $personKey => $person)
                                                <li class="d-flex gap-2 align-items-center">
                                                    <div style="margin-top: 7px">
                                                        <input type="checkbox"
                                                            name="room_persons[{{ $assignmentIndex }}][]"
                                                            value="{{ $person['encrypted_id'] }}"
                                                            id="person_{{ $assignmentIndex }}_{{ $personKey }}"
                                                            {{ $person['is_selected'] ? 'checked' : '' }}
                                                            data-person-name="{{ $person['person_name'] }}" />
                                                    </div>
                                                    <label for="person_{{ $assignmentIndex }}_{{ $personKey }}"
                                                        style="cursor: pointer; margin-top: 10px;">{{ $person['person_name'] }}</label>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-sm-2 mt-4 mt-sm-0 text-start">
                                <label>Select Room Type</label>
                                <div class="form-group mb-3 me-2 w-100">
                                    <select class="form-select" name="room_types[{{ $assignmentIndex }}]">
                                        <option value="">Select</option>
                                        @foreach ($all_room_types_for_view as $type)
                                            @php
                                                $isTypeSelected =
                                                    isset($assignedRawRoomTypeIdFromAssignment) &&
                                                    $assignedRawRoomTypeIdFromAssignment == $type['id'];
                                            @endphp
                                            <option value="{{ $type['encrypted_id'] }}"
                                                {{ $isTypeSelected ? 'selected' : '' }}>
                                                {{ $type['name'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 col-sm-1 mt-4 mt-sm-0 text-start icon-container-remove"
                                style="padding-left: 0;">
                            </div>
                            <div class="col-12 col-sm-1 mt-4 mt-sm-0 text-start icon-container-remove"
                                style="padding-left: 0;">
                                <img src="{{ asset('portal/assets/images/subtract-circle-icon.png') }}"
                                    alt="Remove Field" class="remove-dropdown-field"
                                    style="cursor: pointer; margin-top: 10px; width: 24px;" />
                            </div>
                        </div>
                    @empty
                        <div class="row dropdown-field align-items-center">
                            <div class="col-12 col-sm-6 mt-4 mt-sm-0 text-start" style="margin-top: -15px !important">
                                <label>Select Person</label>
                                <div class="dropdown custom-dropdown">
                                    <button class="btn mb-0" type="button" id="userDropdown_0"
                                        data-bs-toggle="dropdown" aria-expanded="false" style="box-shadow: none">
                                        <span style="text-transform: capitalize">Select</span>
                                        <i class="bi bi-caret-down-fill"></i>
                                    </button>
                                    <div class="dropdown-menu custom-dropdown-menus" aria-labelledby="userDropdown_0">
                                        <div class="custom-dropdown-search-container">
                                            <input type="text" id="userSearch" class="form-control userSearchInput"
                                                placeholder="Search" aria-label="Search user" />
                                        </div>
                                        <ul id="userList" class="list-unstyled mt-2 p-2 mb-0 userListContainer">
                                            @foreach ($booking_persons as $key => $person)
                                                <li class="d-flex gap-2 align-items-center">
                                                    <div style="margin-top: 7px">
                                                        <input type="checkbox" name="room_persons[0][]"
                                                            value="{{ $person['encrypted_id'] }}"
                                                            id="person_0_{{ $key }}"
                                                            data-person-name="{{ $person['person_name'] }}" />
                                                    </div>
                                                    <label for="person_0_{{ $key }}"
                                                        style="cursor: pointer; margin-top: 10px;">{{ $person['person_name'] }}</label>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-sm-2 mt-4 mt-sm-0 text-start">
                                <label>Select Room Type</label>
                                <div class="form-group mb-3 me-2 w-100">
                                    <select class="form-select" name="room_types[0]">
                                        <option value="">Select</option>
                                        @foreach ($all_room_types_for_view as $type)
                                            <option value="{{ $type['encrypted_id'] }}">{{ $type['name'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 col-sm-1 mt-4 mt-sm-0 text-start icon-container-remove"
                                style="padding-left: 0;">
                                <!-- Plus button removed - using separate button below -->
                            </div>
                            <div class="col-12 col-sm-1 mt-4 mt-sm-0 text-start icon-container-remove"
                                style="padding-left: 0;">
                                <img src="{{ asset('portal/assets/images/subtract-circle-icon.png') }}"
                                    alt="Remove Field" class="remove-dropdown-field"
                                    style="cursor: pointer; margin-top: 10px; width: 24px;" />
                            </div>
                        </div>
                    @endforelse
                </div>

                <!-- Separate Add Room Assignment Button -->
                <div class="row mt-3">
                    <div class="col-12 text-center">
                        <button type="button" class="btn" onclick="addDropdownField()"
                            style="background-color: #6bbf50; border-color: #6bbf50; color: white;">
                            <i class="fas fa-plus"></i> Add Room Assignment
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div id="rooming-summary-container" class="mt-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-list"></i> Rooming List Summary</h6>
                </div>
                <div class="card-body">
                    <div id="rooming-summary-content">
                        <p class="text-muted">No room assignments yet. Add persons and room types above.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="button-row d-flex mt-4 justify-content-between">
            <button class="btn bg-gradient-light mb-0 js-btn-prev" type="button" title="Prev"
                onclick="showStep(3)">Prev</button>
            <button class="btn ms-auto mb-0 save-booking-info" style="background-color: #6bbf50; color: white"
                type="button" title="Next" data-step="4">
                Next
            </button>
        </div>
    </div>
</div>
