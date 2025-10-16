<div class="fields-container">
    @foreach ($tripBookingPersonRoom as $roomIndex => $roomConfig)
        <div class="field-group mb-3">
            <div class="row">
                <div class="col-12 col-sm-6 mt-3 mt-sm-0 text-start">
                    <label>Hotel Name</label>
                    <input type="text" name="hotel_manual_name[0][{{ $roomIndex }}]" placeholder="Hotel Name"
                        class="form-control hotel-manual-name-input" readonly value="{{ $hotelInfo->name ?? '' }}" />
                </div>
                <div class="col-12 col-sm-5 mt-3 mt-sm-0 text-start">
                    <label>Select Person(s)</label>
                    <div class="dropdown custom-dropdown">
                        <button class="btn mb-0 hotel-room-person-dropdown-btn" type="button" data-bs-toggle="dropdown"
                            aria-expanded="false" style="box-shadow: none">
                            @foreach ($tripBookingPersonRoom as $personIndex => $personConfig)
                                @php
                                    $id = $personConfig->person?->id ?? '';
                                    $name = $personConfig->person?->person_name ?? '';
                                @endphp
                                @if ($roomConfig->booking_person_id === $id)
                                    <span style="text-transform: capitalize">{{ $name }}</span>
                                @endif
                            @endforeach
                            <i class="bi bi-caret-down-fill"></i>
                        </button>
                        <div class="dropdown-menu custom-dropdown-menus">
                            <div class="custom-dropdown-search-container">
                                <input type="text" class="form-control userSearchInput" placeholder="Search"
                                    aria-label="Search user" />
                            </div>
                            <ul class="list-unstyled mt-2 p-2 mb-0 userListContainer hotel-room-persons-ul">
                                @foreach ($tripBookingPersonRoom as $personIndex => $personConfig)
                                    @php
                                        $id = $personConfig->person?->id ?? '';
                                        $name = $personConfig->person?->person_name ?? '';
                                    @endphp
                                    <li class="d-flex gap-2 align-items-center " style="">
                                        <div style="margin-top: 7px">
                                            <input type="checkbox"
                                                {{ $roomConfig->booking_person_id === $id ? 'checked' : '' }}
                                                name="hotel_room_persons[0][{{ $roomIndex }}][]"
                                                value="{{ \Illuminate\Support\Facades\Crypt::encrypt($id ?? '') }}"
                                                id="hotel_0_room_{{ $roomIndex }}_person_{{ $personIndex + 1 }}"
                                                data-person-name="{{ $name ?? '' }}">
                                        </div>
                                        <label for="hotel_0_room_{{ $roomIndex }}_person_{{ $personIndex + 1 }}"
                                            style="cursor: pointer; margin-top: 10px; ">{{ $name ?? '' }}</label>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-12 col-sm-6 mt-3 mt-sm-0 text-start">
                    <label>Room Category</label>
                    <div class="form-group mb-0 me-2 w-100">
                        <select class="form-select hotel-room-category-select"
                            name="hotel_room_category[0][{{ $roomIndex }}]">
                            <option value="">Select Category</option>
                            @php
                                $roomCateError = 'yes';
                                $roomCateInfo = '';
                                foreach ($hotelInfo->roomCategories ?? [] as $roomCategoryCheck) {
                                    $roomCateCheck =
                                        $roomCategoryCheck->id === $roomConfig->booking_room_category_id ? 'yes' : 'no';
                                }

                            @endphp

                            @foreach ($hotelInfo->roomCategories ?? [] as $roomCategoryIndex => $roomCategory)
                                @php
                                    $roomCateInfo = '';

                                    if ($roomCateCheck === 'yes') {
                                        $roomCateInfo =
                                            $roomCategory->id === $roomConfig->booking_room_category_id
                                                ? 'selected'
                                                : '';
                                        $roomCateError = $roomCateInfo === 'selected' ? 'no' : 'yes';
                                    } else {
                                        $roomCateInfo = $roomCategoryIndex === 0 ? 'selected' : '';
                                    }
                                @endphp
                                <option {{ $roomCateInfo }}
                                    value="{{ \Illuminate\Support\Facades\Crypt::encrypt($roomCategory->id ?? '') }}">
                                    {{ $roomCategory->name ?? '' }}</option>
                            @endforeach
                        </select>
                        <span class="invalid-feedback {{ $roomCateError === 'yes' ? 'd-done' : 'd-block' }}">Note:
                            Customer selected category option not found this hotel, System auto select this
                            category.</span>
                    </div>
                </div>
                <div class="col-12 col-sm-5 mt-3 mt-sm-0 text-start">
                    <label>Select Room Type</label>
                    <div class="form-group mb-0 me-2 w-100">
                        <select class="form-select hotel-room-type-select"
                            name="hotel_room_type[0][{{ $roomIndex }}]">
                            <option value="">Select Room Type</option>
                            @foreach ($hotelInfo->roomTypes ?? [] as $roomTypeKey => $roomType)
                                <option {{ $roomTypeKey === 0 ? 'selected' : '' }}
                                    value="{{ \Illuminate\Support\Facades\Crypt::encrypt($roomType->id ?? '') }}">
                                    {{ $roomType->name ?? '' }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
