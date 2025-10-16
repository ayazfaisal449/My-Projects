@extends('layouts.portal.master')
@section('title')
    Add Doctor
@endsection
@section('type')
    Hospital
@endsection
@section('style')
    <style>
        .avatar-edit {
            position: relative;
            right: 0;
            bottom: 0;
            /* background-color: #fff; */
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            z-index: 1;
            align-items: center;
            justify-content: center;
            /* border: 2px solid #ddd; */
            cursor: pointer;
        }

        .avatar-profile {
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            border-radius: 50rem;
            height: 90px;
            width: 90px;
            transition: all .2s ease-in-out;
        }

        .avatar-edit input {
            display: none;
        }

        .avatar-edit label {
            display: inline-block;
            width: 150%;
            height: 175%;
            margin-left: 120px;
            margin-top: 12px;
            position: absolute;
            z-index: 1;
            cursor: pointer;
            background: url("{{ asset('portal/assets/img/camera\ copy.png') }}") center center no-repeat;
            background-size: 150%;
        }


        .form-control {
            padding: 8px;
            width: 200px;
        }

        .day-range-picker {
            display: none;
            position: absolute;
            background: white;
            border: 1px solid #ccc;
            padding: 10px;
            width: 220px;
            z-index: 999;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .day-range-picker select,
        .day-range-picker button {
            width: 100%;
            margin-top: 8px;
        }
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div><img src="{{ asset('portal/assets/img/doctors gray.png') }}" class="mx-1 " /></div>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">/
                Doctors
            </li>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">
                Add New Doctors
            </li>
        </ol>
        <h6>Doctors</h6>

    </nav>
@endsection
@section('content')
    <div class="container-fluid py-4">
        <div class="card p-4 ">
            <h5>Add New Doctor</h5>
            <form action="{{ route('hospital.doctors.store') }}" method="POST" enctype="multipart/form-data">
                <div class="p-3 col-md-10 border-radius-lg" style="border: 1px solid rgb(208, 208, 208);">
                    @csrf
                    <div class="d-flex gap-3">
                        <div class="avatar-upload my-auto">
                            <div class="avatar-preview">
                                <div id="imagePreview">
                                    <img src="{{ asset('portal/assets/images/user.png') }}" id="avatarImage"
                                        class="avatar-profile" alt="Avatar Preview" />
                                </div>
                            </div>
                            <div class="avatar-edit mt-n3" id="cameraIcon">
                                <input type="file" name="profile_picture" id="imageUpload" accept=".png, .jpg, .jpeg" />
                                <label for="imageUpload"></label>
                            </div>
                        </div>
                        <div class="text-align-center  my-4">
                            <h6 class="mb-0">{{ old('full_name' ?? '') }}</h6>
                            <p class="text-sm font-weight-bold">Doctor</p>
                        </div>

                    </div>

                </div>
                <div class="p-3 mt-4 col-md-10 border-radius-lg" id="Divone"
                    style="border: 1px solid rgb(208, 208, 208);">



                    <h5>Basic Info</h5>
                    <div class="row">
                        {{-- Full Name --}}
                        <div class="col-md-6">
                            <label class="form-label mb-0 text-xs font-weight-bold">Full Name</label>
                            <div class="input-group input-group-outline mb-3">
                                <input type="text" name="full_name" value="{{ old('full_name') }}"
                                    class="form-control @error('full_name') is-invalid @enderror" placeholder="John Doe">
                                @error('full_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Email --}}
                        <div class="col-md-6">
                            <label class="form-label mb-0 text-xs font-weight-bold">Email</label>
                            <div class="input-group input-group-outline mb-3">
                                <input type="text" name="email" value="{{ old('email') }}"
                                    class="form-control @error('email') is-invalid @enderror" placeholder="John@gmail.com">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Phone Number --}}
                        <div class="col-md-6">
                            <label class="form-label mb-0 text-xs font-weight-bold">Phone Number</label>
                            <div class="input-group input-group-outline mb-3">
                                <input type="text" name="phone_number" value="{{ old('phone_number') }}"
                                    class="form-control @error('phone_number') is-invalid @enderror"
                                    placeholder="(997)236-2925">
                                @error('phone_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Department --}}
                        <div class="col-md-6">
                            <label class="form-label mb-0 text-xs font-weight-bold">Department</label>
                            <div class="input-group input-group-outline mb-3">
                                <input type="text" name="department" value="{{ old('department') }}"
                                    class="form-control @error('department') is-invalid @enderror" placeholder="Heart">
                                @error('department')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Services --}}
                        <div class="col-md-6">
                            <label class="form-label mb-0 text-xs font-weight-bold">Services</label>
                            <div class="input-group input-group-outline mb-3">
                                <input type="text" name="services" value="{{ old('services') }}"
                                    class="form-control @error('services') is-invalid @enderror"
                                    placeholder="Enter Services">
                                @error('services')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Specialty and Area Expertise --}}
                        <div class="col-md-6">
                            <label class="form-label mb-0 text-xs font-weight-bold">Specialty and Area Expertise</label>
                            <div class="input-group input-group-outline mb-3">
                                <select name="specialty" class="form-control @error('specialty') is-invalid @enderror">
                                    <option value="" disabled {{ old('specialty') ? '' : 'selected' }}>Select
                                        Specialty</option>
                                    @foreach ($specialties as $specialty)
                                        <option value="{{ $specialty->id }}"
                                            {{ old('specialty') == $specialty->id ? 'selected' : '' }}>
                                            {{ $specialty->title }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('specialty')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <h5>Address Details</h5>
                    <div class="row ">
                        <div class="col-md-6">
                            <label class="form-label  mb-0 text-xs font-weight-bold">Street Address</label>
                            <div class="input-group input-group-outline mb-3">
                                <input type="text" value="{{ old('street_address') ?? '' }}" name="street_address"
                                    class="form-control @error('street_address') is-invalid @enderror "
                                    placeholder="112 hawkin street">
                                @error('street_address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label  mb-0 text-xs font-weight-bold">City</label>
                            <div class="input-group input-group-outline mb-3">
                                <input type="text" value="{{ old('city') ?? '' }}" name="city"
                                    class="form-control @error('city') is-invalid @enderror " placeholder="California">
                                @error('city')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label  mb-0 text-xs font-weight-bold">State</label>
                            <div class="input-group input-group-outline mb-3">
                                <input type="text" value="{{ old('state') ?? '' }} " name="state"
                                    class="form-control @error('state') is-invalid @enderror " placeholder="united state">
                                @error('state')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label  mb-0 text-xs font-weight-bold">Zip Code</label>
                            <div class="input-group input-group-outline mb-3">
                                <input type="text" value="{{ old('zip_code') ?? '' }}" name="zip_code"
                                    class="form-control @error('zip_code') is-invalid @enderror " placeholder="0000">
                                @error('zip_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                    </div>
                    <h5 class="d-flex mb-0 mt-2">Qualification
                        <p class="text-info" id="add-healthcare" style="cursor: pointer;"> <i
                                class="fa fa-plus-circle mx-2 mb-0" aria-hidden="true"></i> Add More</p>
                    </h5>
                    @php
                        $oldQualifications = old('qualifications', [[]]);
                    @endphp
                    <div id="healthcare-plan-template" class="row ">

                        @foreach ($oldQualifications as $index => $qualification)
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="form-label mb-0 text-xs font-weight-bold">Degree</label>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="text" value="{{ $qualification['degree'] ?? '' }}"
                                            name="qualifications[{{ $index }}][degree]"
                                            class="form-control @error("qualifications.$index.degree") is-invalid @enderror"
                                            placeholder="MBBS">

                                    </div>
                                    @error("qualifications.$index.degree")
                                        <div class="text-danger d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label mb-0 text-xs font-weight-bold">Session</label>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="text" value="{{ $qualification['session'] ?? '' }}"
                                            name="qualifications[{{ $index }}][session]"
                                            class="form-control @error("qualifications.$index.session") is-invalid @enderror"
                                            placeholder="2017-2022">
                                    </div>
                                    @error("qualifications.$index.session")
                                        <div class="text-danger d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label mb-0 text-xs font-weight-bold">Result</label>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="text" value="{{ $qualification['result'] ?? '' }}"
                                            name="qualifications[{{ $index }}][result]"
                                            class="form-control @error("qualifications.$index.result") is-invalid @enderror"
                                            placeholder="4 CGPA">
                                    </div>
                                    @error("qualifications.$index.result")
                                        <div class="text-danger d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label mb-0 text-xs font-weight-bold">Attachments</label>
                                    <div class="input-group input-group-outline mb-3">
                                        <label class="btn" style="background-color: #E1E7E7;">
                                            <img src="{{ asset('portal/assets/img/upload.png') }}" /> Choose File
                                            <input type="file" name="qualifications[{{ $index }}][attachment]"
                                                class="form-control @error("qualifications.$index.attachment") is-invalid @enderror"
                                                style="display: none;">
                                        </label>
                                    </div>
                                    @error("qualifications.$index.attachment")
                                        <div class="text-danger d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        @endforeach

                    </div>
                    <div id="healthcare-plan"></div>
                    <div class="mt-4 col-md-10 col-sm-12 col-lg-12">
                        <h5>Charges</h5>
                        <div class="row mt-2">
                            <div class="col-md-12 d-flex justify-content-between flex-wrap">
                                <div class="form-check d-flex flex-wrap">
                                    <input type="checkbox" name="audio_call_appointment_status" value="1"
                                        class="form-check-input @error('appointment_types') is-invalid @enderror"
                                        id="customCheckDisabled"
                                        {{ old('audio_call_appointment_status') ? 'checked' : '' }}>
                                    <label class="custom-control-label my-1 col-md-8 " for="customCheckDisabled">Audio
                                        Call
                                        Appointment</label>
                                    <div class="">
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="text" name="audio_call_appointment"
                                                value="{{ old('audio_call_appointment') ?? '' }}"
                                                class="form-control @error('audio_call_appointment') is-invalid @enderror"
                                                placeholder="$">

                                        </div>
                                        @error('audio_call_appointment')
                                            <div class="text-danger"><strong>{{ $message }}</strong></div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-2 ">
                            <div class="col-md-12 d-flex justify-content-between ">
                                <div class="form-check d-flexflex-wrap ">
                                    <input type="checkbox" name="video_call_appointment_status" value="1"
                                        class="form-check-input @error('appointment_types') is-invalid @enderror"
                                        id="customCheckDisabled"
                                        {{ old('video_call_appointment_status') ? 'checked' : '' }}>
                                    <label class="custom-control-label my-1 col-md-6" for="customCheckDisabled">Call
                                        Appointment</label>
                                    <div class="">
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="text" name="video_call_appointment"
                                                value="{{ old('video_call_appointment') ?? '' }}"
                                                class="form-control @error('video_call_appointment') is-invalid @enderror"
                                                placeholder="$">
                                        </div>
                                        @error('video_call_appointment')
                                            <div class="text-danger"><strong>{{ $message }}</strong></div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-12 d-flex justify-content-between">
                                <div class="form-check d-flex flex-wrap">
                                    <input type="checkbox" name="physical_appointment_status" value="1"
                                        class="form-check-input @error('appointment_types') is-invalid @enderror"
                                        id="customCheckDisabled"
                                        {{ old('physical_appointment_status') ? 'checked' : '' }}>
                                    <label class="custom-control-label my-1 col-md-6" for="customCheckDisabled">Physical
                                        Appointment</label>
                                    <div class="">
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="text" name="physical_appointment"
                                                value="{{ old('physical_appointment') ?? '' }}"
                                                class="form-control @error('physical_appointment') is-invalid @enderror"
                                                placeholder="$">
                                        </div>
                                        @error('physical_appointment')
                                            <div class="text-danger"><strong>{{ $message }}</strong></div>
                                        @enderror
                                    </div>

                                </div>
                            </div>
                            @error('appointment_types')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                    <div class="mt-4  col-md-10">
                        <h5>Availability</h5>
                        <div class="row mt-2">
                            <div class="col-md-4 d-flex justify-content-between">
                                <label class="custom-control-label my-2 col-md-6 " for="customCheckDisabled">Days</label>
                                <div class="form-check d-flex">
                                    <!-- Day Range Input -->
                                    <!-- Input Field -->
                                    <div class="position-relative w-100" style="max-width: 220px;">
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="text" id="dayInput" value="{{ old('days') ?? '' }}"
                                                name="days" class="form-control @error('days') is-invalid @enderror "
                                                placeholder="Mon - Fri" readonly>
                                        </div>

                                        <!-- Day Selector -->
                                        <div id="daySelector" class="shadow p-3 bg-white rounded border"
                                            style="display: none; position: absolute; z-index: 999; width: 160px;bottom: 100%; margin-bottom: 5px;">
                                            <div class="mb-2">
                                                <label for="dayFrom" class="form-label fw-bold">From</label>
                                                <select id="dayFrom" class="form-select">
                                                    <option disabled selected value="">Choose day</option>
                                                    <option>Mon</option>
                                                    <option>Tue</option>
                                                    <option>Wed</option>
                                                    <option>Thu</option>
                                                    <option>Fri</option>
                                                    <option>Sat</option>
                                                    <option>Sun</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label for="dayTo" class="form-label fw-bold">To</label>
                                                <select id="dayTo" class="form-select">
                                                    <option disabled selected value="">Choose day</option>
                                                </select>
                                            </div>
                                            <button type="button" id="applyDayRange"
                                                class="btn btn-warning w-100 fw-bold text-white">Apply</button>
                                        </div>
                                        @error('days')
                                            <div class="invalid-feedback d-block"><strong>{{ $message }}</strong></div>
                                        @enderror
                                    </div>


                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-4 d-flex justify-content-between">
                                    <label class="custom-control-label my-2 col-md-6 "
                                        for="customCheckDisabled">Time</label>
                                    <div class="form-check d-flex">

                                        <div class="">
                                            <div class="input-group input-group-outline mb-3">
                                                @php
                                                    $timeRange = old('times') ?? '';
                                                    if ($timeRange) {
                                                        [$start, $end] = array_map('trim', explode('-', $timeRange));
                                                        $displayTime =
                                                            \Carbon\Carbon::parse($start)->format('h:i A') .
                                                            ' - ' .
                                                            \Carbon\Carbon::parse($end)->format('h:i A');
                                                    } else {
                                                        $displayTime = '';
                                                    }

                                                @endphp
                                                <input type="text" id="time_range" value="{{ $displayTime }}"
                                                    class="form-control @error('times') is-invalid @enderror "
                                                    placeholder="11:00 AM - 7:00 PM" readonly>
                                                <input type="hidden" name="times" id="time_input"
                                                    value="{{ old('times') ?? '' }}">
                                            </div>
                                            @error('times')
                                                <div class="invalid-feedback d-block"><strong>{{ $message }}</strong>
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class=" d-flex justify-content-end mt-3">
                            <button type="submit" class="btn btn-info btn-sm mb-0"> ADD </button>
                        </div>

                    </div>
                </div>
            </form>

        </div>
    @endsection
    @section('script')
        <script>
            document.getElementById('imageUpload').addEventListener('change', function() {
                const file = this.files[0];
                if (!file) return;

                const reader = new FileReader();
                reader.onload = function() {
                    const avatarImage = document.getElementById('avatarImage'); // 👈 correct target
                    avatarImage.src = reader.result;
                };
                reader.readAsDataURL(file);
            });

            document.getElementById('add-healthcare').addEventListener('click', function() {
                const container = document.getElementById('healthcare-plan-template');
                const index = container.querySelectorAll('.row').length;

                const newRow = document.createElement('div');
                newRow.className = 'row';
                newRow.innerHTML = `
        <div class="col-md-6">
            <label class="form-label mb-0 text-xs font-weight-bold">Degree</label>
            <div class="input-group input-group-outline mb-3">
                <input type="text"
                       name="qualifications[${index}][degree]"
                       class="form-control"
                       placeholder="MBBS">
            </div>
        </div>
        <div class="col-md-6">
            <label class="form-label mb-0 text-xs font-weight-bold">Session</label>
            <div class="input-group input-group-outline mb-3">
                <input type="text"
                       name="qualifications[${index}][session]"
                       class="form-control"
                       placeholder="2017-2022">
            </div>
        </div>
        <div class="col-md-6">
            <label class="form-label mb-0 text-xs font-weight-bold">Result</label>
            <div class="input-group input-group-outline mb-3">
                <input type="text"
                       name="qualifications[${index}][result]"
                       class="form-control"
                       placeholder="4 CGPA">
            </div>
        </div>
        <div class="col-md-6">
            <label class="form-label mb-0 text-xs font-weight-bold">Attachments</label>
            <div class="input-group input-group-outline mb-3">
                <label class="btn" style="background-color: #E1E7E7;">
                    <img src="{{ asset('portal/assets/img/upload.png') }}" /> Choose File
                    <input type="file"
                           name="qualifications[${index}][attachment]"
                           class="form-control"
                           style="display: none;">
                </label>
            </div>
        </div>
    `;

                container.appendChild(newRow);
            });
        </script>
        <script>
            const days = ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"];

            // Show day selector when input is clicked
            $('#dayInput').on('click', function() {
                $('#daySelector').toggle();
            });

            // Update 'To' dropdown when 'From' changes
            $('#dayFrom').on('change', function() {
                let fromDay = $(this).val();
                let fromIndex = days.indexOf(fromDay);
                let options = '<option selected disabled>Choose Day</option>';

                for (let i = fromIndex + 1; i < days.length; i++) {
                    options += `<option value="${days[i]}">${days[i]}</option>`;
                }

                $('#dayTo').html(options);
            });

            // On Apply, set input value
            $('#applyDayRange').on('click', function() {
                const from = $('#dayFrom').val();
                const to = $('#dayTo').val();

                if (from && to) {
                    $('#dayInput').val(`${from} - ${to}`);
                    $('#daySelector').hide();
                } else {
                    alert('Please select both From and To days.');
                }
            });

            // Optional: Click outside to hide selector
            $(document).mouseup(function(e) {
                const container = $("#daySelector");
                if (!container.is(e.target) && container.has(e.target).length === 0 && !$('#dayInput').is(e.target)) {
                    container.hide();
                }
            });


            $('#time_range').daterangepicker({
                timePicker: true,
                timePicker24Hour: true,
                timePickerIncrement: 15,
                locale: {
                    format: 'HH:mm', // Time format in picker
                    cancelLabel: 'Clear'
                },
                autoUpdateInput: false,
                singleDatePicker: false,
                startDate: moment().set({
                    hour: 9,
                    minute: 0
                }), // Default start time
                endDate: moment().set({
                    hour: 17,
                    minute: 0
                }), // Default end time
                drops: 'down', // Prevent calendar from appearing above
                opens: 'center',
                showDropdowns: false,
                showWeekNumbers: false,
                showCustomRangeLabel: false,
                alwaysShowCalendars: false,
                // Hide date elements
                "parentEl": ".timepicker-container", // Container to help with styling
            }).on('show.daterangepicker', function(ev, picker) {
                // Hide date-related elements
                picker.container.find('.calendar-table').hide();
                picker.container.find('.drp-calendar').css({
                    'width': 'auto',
                    'max-width': 'none'
                });
                picker.container.find('.drp-buttons').css('border-top', 'none');
            });

            // Hidden field for 24-hour format
            const $timeInput24h = $('#time_input');
            // Visible field for 12-hour format
            const $timeInput12h = $('#time_range');

            $('#time_range').on('apply.daterangepicker', function(ev, picker) {
                // Store 24-hour format
                const time24h = picker.startDate.format('HH:mm') + ' - ' + picker.endDate.format('HH:mm');
                $timeInput24h.val(time24h);

                // Display 12-hour format
                const time12h = picker.startDate.format('h:mm A') + ' - ' + picker.endDate.format('h:mm A');
                $timeInput12h.val(time12h);
            });

            $('#time_range').on('cancel.daterangepicker', function(ev, picker) {
                $timeInput24h.val('');
                $timeInput12h.val('');
            });

            // Initialize with existing value
            if ($timeInput24h.val()) {
                const [start24h, end24h] = $timeInput24h.val().split(' - ');
                const start12h = moment(start24h, 'HH:mm').format('h:mm A');
                const end12h = moment(end24h, 'HH:mm').format('h:mm A');
                $timeInput12h.val(start12h + ' - ' + end12h);
            }
        </script>
    @endsection
