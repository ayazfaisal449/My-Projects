@extends('layouts.portal.master')
@section('title')
    Add Patient
@endsection
@section('type')
    Hospital
@endsection

@section('style')
    <style>
        .nav.nav-pills .active {
            background: #fff;
            border-radius: 0.75rem;
            position: relative;
        }

        .custom-background {
            background-image: url('../assets/img/Banner.png');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            width: 100%;
            height: 150px;
            border-radius: 16px;
        }

        .error {
            color: red;
            font-size: 0.8rem;
            margin-top: 0.25rem;
        }

        .is-invalid {
            border-color: #f44336 !important;
        }

        @media (max-width: 768px) {
            .custom-background {
                height: 150px;
            }
        }

        /* Restore original table styling */
        .table-responsive {
            overflow-x: auto;
        }

        .table {
            width: 100%;
            margin-bottom: 1rem;
            color: #212529;
        }

        .table th {
            vertical-align: bottom;
            border-bottom: 2px solid #dee2e6;
        }

        .table td,
        .table th {
            padding: 0.75rem;
            vertical-align: top;
            border-top: 1px solid #dee2e6;
        }
    </style>
@endsection
@section('content')
    <div class="container-fluid">
        <div class="col-12">
            <div class="multisteps-form">
                <div class="row">
                    <div class="col-12 col-lg-10 mx-auto mb-3">
                        <div class="multisteps-form__progress">
                            <button class="multisteps-form__progress-btn js-active" type="button" title="basicinfo">
                                <span>BASIC INFO</span>
                            </button>
                            <button class="multisteps-form__progress-btn" type="button" title="Insurance">INSURANCE</button>
                            <button class="multisteps-form__progress-btn" type="button" title="Vaccine">VACCINE</button>
                            <button class="multisteps-form__progress-btn" type="button"
                                title="Allergies">ALLERGIES</button>
                            <button class="multisteps-form__progress-btn" type="button" title="Past">PAST
                                SURGERIES</button>
                            <button class="multisteps-form__progress-btn" type="button" title="DoctorNotes">DOCTOR'S
                                NOTES</button>
                            <button class="multisteps-form__progress-btn" type="button" title="Appointment">APPOINTMENT
                                NOTES</button>
                            <button class="multisteps-form__progress-btn" type="button"
                                title="Treatment">TREATMENTS</button>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-lg-7 m-auto">
                        <form class="multisteps-form__form mb-8" id="patientForm" enctype="multipart/form-data" novalidate>
                            @csrf

                            <!-- Basic Information Panel -->
                            <div class="card multisteps-form__panel p-3 border-radius-xl bg-white js-active"
                                data-animation="FadeIn">
                                <h5 class="font-weight-bolder text-info">Basic Information</h5>
                                <p class="text-sm">Please fill in the patient's basic information</p>
                                <div class="multisteps-form__content">
                                    <div class="row mt-3">
                                        <div class="col-md-4">
                                            <input class="multisteps-form__input form-control mb-1" type="text"
                                                name="first_name" placeholder="First Name" required />
                                            <div class="error" id="first_name_error"></div>
                                        </div>
                                        <div class="col-md-4">
                                            <input class="multisteps-form__input form-control mb-1" type="text"
                                                name="middle_name" placeholder="Middle Name" />
                                        </div>
                                        <div class="col-md-4">
                                            <input class="multisteps-form__input form-control mb-1" type="text"
                                                name="last_name" placeholder="Last Name" required />
                                            <div class="error" id="last_name_error"></div>
                                        </div>
                                        <div class="col-md-6">
                                            <input class="multisteps-form__input form-control mb-1" type="text"
                                                name="nick_name" placeholder="Nick Name" />
                                        </div>
                                        <div class="col-md-6">
                                            <input class="multisteps-form__input form-control mb-1" type="email"
                                                name="email" placeholder="Email Address" />
                                            <div class="error" id="email_error"></div>
                                        </div>
                                        <div class="col-md-6">
                                            <input class="multisteps-form__input form-control mb-1" type="date"
                                                name="dob" placeholder="Date of Birth" required />
                                            <div class="error" id="dob_error"></div>
                                        </div>
                                        <div class="col-md-6">
                                            <input class="multisteps-form__input form-control mb-1" type="tel"
                                                name="phone" placeholder="Contact #" required />
                                            <div class="error" id="phone_error"></div>
                                        </div>
                                        <div class="col-md-6">
                                            <input class="multisteps-form__input form-control mb-1" type="text"
                                                name="emergency_contact" placeholder="Emergency Contact" required />
                                            <div class="error" id="emergency_contact_error"></div>
                                        </div>
                                        <div class="col-md-6 mb-1">
                                            <select class="form-control" name="gender" id="gender" required>
                                                <option value="">Select Gender</option>
                                                <option value="Male">Male</option>
                                                <option value="Female">Female</option>

                                            </select>
                                            <div class="error" id="gender_error"></div>
                                        </div>
                                        <div class="col-md-6 mb-1">
                                            <select class="form-control" name="marital_status" id="marital_status">
                                                <option value="">Select Marital Status</option>
                                                <option value="Yes">Yes</option>
                                                <option value="No">No</option>

                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <input class="multisteps-form__input form-control mb-1" type="text"
                                                name="city" placeholder="City" />
                                        </div>
                                    </div>
                                    <hr class="horizontal dark my-3" />
                                    <h5 class="font-weight-bolder text-info">Address Details</h5>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input class="multisteps-form__input form-control mb-1" type="text"
                                                name="street_address" placeholder="Street Address" />
                                        </div>
                                        <div class="col-md-6">
                                            <input class="multisteps-form__input form-control mb-1" type="text"
                                                name="city" placeholder="City" />
                                        </div>
                                        <div class="col-md-6">
                                            <input class="multisteps-form__input form-control mb-1" type="text"
                                                name="state" placeholder="State" />
                                        </div>
                                        <div class="col-md-6">
                                            <input class="multisteps-form__input form-control mb-1" type="text"
                                                name="zip_code" placeholder="Zip Code" />
                                        </div>
                                    </div>

                                    <div class="button-row d-flex mt-4">
                                        <button class="btn btn-info ms-auto mb-0 js-btn-next" type="button"
                                            title="Next">Next</button>
                                    </div>
                                </div>
                            </div>

                            <!-- Insurance Panel -->
                            <div class="card multisteps-form__panel p-3 border-radius-xl bg-white"
                                data-animation="FadeIn">
                                <div class="d-flex justify-content-between">
                                    <h5 class="font-weight-bolder">Insurance</h5>
                                    <p class="text-sm text-info js-btn-next" style="cursor: pointer;">Skip</p>
                                </div>
                                <p class="text-sm">Please provide insurance information</p>
                                <div class="multisteps-form__content">
                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <input class="multisteps-form__input form-control mb-1" type="text"
                                                name="provider" placeholder="Insurance Provider" />
                                        </div>
                                        <div class="col-12">
                                            <input class="multisteps-form__input form-control mb-1" type="text"
                                                name="number" placeholder="Policy Number" />
                                        </div>
                                        <div class="col-12">
                                            <input class="multisteps-form__input form-control mb-1" type="text"
                                                name="coverage_type" placeholder="Coverage Type" />
                                        </div>
                                    </div>

                                    <label class="form-label mb-0 text-xs font-weight-bold">Send Bill Directly to
                                        Insurance</label>
                                    <div class="d-flex gap-4">
                                        <div class="form-check">
                                            <input type="radio" id="send_bill_to_insurance_yes"
                                                name="send_bill_to_insurance" value="Yes" class="form-check-input">
                                            <label class="custom-control-label"
                                                for="send_bill_to_insurance_yes">Yes</label>
                                        </div>
                                        <div class="form-check">
                                            <input type="radio" id="send_bill_to_insurance_no"
                                                name="send_bill_to_insurance" value="No" class="form-check-input"
                                                checked>
                                            <label class="custom-control-label" for="send_bill_to_insurance_no">No</label>
                                        </div>
                                    </div>
                                    <label class="form-label mb-0 text-xs font-weight-bold">Attachments</label>
                                    <div class="input-group input-group-outline mb-3">
                                        <label class="btn" style="background-color: #E1E7E7;">
                                            <img src="{{ asset('portal/assets/img/upload.png') }}" /> Choose File
                                            <input type="file" name="attachments" class="form-control"
                                                style="display: none;">
                                        </label>
                                    </div>
                                    <div class="d-flex justify-content-end">
                                        <div class="mt-4">
                                            <button class="btn btn-outline-info mb-0 js-btn-prev" type="button"
                                                title="Prev">Back</button>
                                            <button class="btn ms-auto btn-info mb-0 js-btn-next" type="button"
                                                title="Next">Next</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Vaccine Panel -->
                            <div class="card multisteps-form__panel p-3 border-radius-xl bg-white"
                                data-animation="FadeIn">
                                <div class="d-flex justify-content-between">
                                    <h5 class="font-weight-bolder">Vaccine</h5>
                                    <p class="text-sm text-info js-btn-next" style="cursor: pointer;">Skip</p>
                                </div>
                                <p class="text-sm">Please provide vaccine information</p>
                                <div class="multisteps-form__content">
                                    <div id="vaccine-template" class="row mt-3 vaccine-item">
                                        <div class="col-md-12 mb-1">

                                            <input type="text" name="vaccines[0][type]" id="vaccine_type"
                                                class="multisteps-form__input form-control mb-1"
                                                placeholder="Vaccine Type" required />
                                        </div>
                                        <div class="col-12">
                                            <input class="multisteps-form__input form-control mb-1" type="date"
                                                name="vaccines[0][date]" placeholder="Vaccine Date" required />
                                        </div>
                                        <div class="col-md-12 mb-1">
                                            <select class="form-control" name="vaccines[0][doctor]">
                                                <option value="">Select Doctor</option>
                                                @foreach ($doctors as $doctor)
                                                    <option value="{{ $doctor->id }}">{{ $doctor->user?->first_name }}
                                                        {{ $doctor->user?->last_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-12 mb-1">
                                            <select class="form-control" name="vaccines[0][hospital]">
                                                <option value="">Select Hospital</option>
                                                @foreach ($hospitals as $hospital)
                                                    <option value="{{ $hospital->id }}">{{ $hospital->user?->first_name }}
                                                        {{ $hospital->user?->last_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div id="vaccine-container"></div>
                                    <p id="add-vaccine" class="text-sm text-info text-end font-weight-bold"
                                        style="cursor: pointer;">
                                        <i class="fa fa-plus-circle mx-2" aria-hidden="true"></i>Add More
                                    </p>
                                    <div class="d-flex justify-content-end">
                                        <div class="mt-4">
                                            <button class="btn btn-outline-info mb-0 js-btn-prev" type="button"
                                                title="Prev">Back</button>
                                            <button class="btn ms-auto btn-info mb-0 js-btn-next" type="button"
                                                title="Next">Next</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Allergies Panel -->
                            <div class="card multisteps-form__panel p-3 border-radius-xl bg-white"
                                data-animation="FadeIn">
                                <div class="d-flex justify-content-between">
                                    <h5 class="font-weight-bolder">Allergies & Intolerance</h5>
                                    <p class="text-sm text-info js-btn-next" style="cursor: pointer;">Skip</p>
                                </div>
                                <p class="text-sm">Please provide allergy information</p>
                                <div class="multisteps-form__content">
                                    <div id="allergy-template" class="row allergy-item">
                                        <div class="col-12">
                                            <input class="multisteps-form__input form-control mb-1" type="text"
                                                name="allergies[0][name]" placeholder="Allergy Name" required />
                                        </div>
                                        <div class="col-12">
                                            <input class="multisteps-form__input form-control mb-1" type="date"
                                                name="allergies[0][date]" placeholder="Entry Date" required />
                                        </div>
                                        <div class="col-md-6 mb-1">
                                            <select class="form-control" name="allergies[0][doctor]">
                                                <option value="">Select Doctor</option>
                                                @foreach ($doctors as $doctor)
                                                    <option value="{{ $doctor->id }}">{{ $doctor->user?->first_name }}
                                                        {{ $doctor->user?->last_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-1">
                                            <select class="form-control" name="allergies[0][hospital]">
                                                <option value="">Select Hospital</option>
                                                @foreach ($hospitals as $hospital)
                                                    <option value="{{ $hospital->id }}">
                                                        {{ $hospital->user?->first_name }}
                                                        {{ $hospital->user?->last_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-12">
                                            <div class="input-group input-group-outline">
                                                <textarea class="multisteps-form__textarea form-control mb-1" rows="3" name="allergies[0][details]"
                                                    placeholder="Add Details"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="input-group input-group-outline">
                                                <textarea class="multisteps-form__textarea form-control" rows="3" name="allergies[0][sensitivity]"
                                                    placeholder="Sensitivity"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <p id="add-allergy" class="text-sm text-info text-end font-weight-bold"
                                        style="cursor: pointer;">
                                        <i class="fa fa-plus-circle mx-2 mt-3" aria-hidden="true"></i>Add More
                                    </p>
                                    <div id="allergy-container"></div>
                                    <div class="d-flex justify-content-end">
                                        <div class="mt-4">
                                            <button class="btn btn-outline-info mb-0 js-btn-prev" type="button"
                                                title="Prev">Back</button>
                                            <button class="btn ms-auto btn-info mb-0 js-btn-next" type="button"
                                                title="Next">Next</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Past Surgeries Panel -->
                            <div class="card multisteps-form__panel p-3 border-radius-xl bg-white"
                                data-animation="FadeIn">
                                <div class="d-flex justify-content-between">
                                    <h5 class="font-weight-bolder">Past Surgeries</h5>
                                    <p class="text-sm text-info js-btn-next" style="cursor: pointer;">Skip</p>
                                </div>
                                <p class="text-sm">Please provide past surgery information</p>
                                <div class="multisteps-form__content">
                                    <div id="surgery-template" class="row surgery-item">
                                        <div class="col-12">
                                            <input class="multisteps-form__input form-control mb-1" type="text"
                                                name="surgeries[0][name]" placeholder="Surgery Name" required />
                                        </div>
                                        <div class="col-12">
                                            <input class="multisteps-form__input form-control mb-1" type="date"
                                                name="surgeries[0][date]" placeholder="Surgery Date" required />
                                        </div>
                                        <div class="col-md-6 mb-1">
                                            <select class="form-control" name="surgeries[0][doctor]">
                                                <option value="">Select Doctor</option>
                                                @foreach ($doctors as $doctor)
                                                    <option value="{{ $doctor->id }}">{{ $doctor->user?->first_name }}
                                                        {{ $doctor->user?->last_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-1">
                                            <select class="form-control" name="surgeries[0][hospital]">
                                                <option value="">Select Hospital</option>
                                                @foreach ($hospitals as $hospital)
                                                    <option value="{{ $hospital->id }}">
                                                        {{ $hospital->user?->first_name }}
                                                        {{ $hospital->user?->last_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-12">
                                            <div class="input-group input-group-outline">
                                                <textarea class="multisteps-form__textarea form-control mb-1" rows="3" name="surgeries[0][details]"
                                                    placeholder="Add Details"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label mb-0 text-xs font-weight-bold">Attachments</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <label class="btn" style="background-color: #E1E7E7;">
                                                    <img src="{{ asset('portal/assets/img/upload.png') }}" /> Choose File
                                                    <input type="file" name="surgeries[0][attachments][]"
                                                        class="form-control" style="display: none;" multiple>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <p id="add-surgery" class="text-sm text-info text-end font-weight-bold"
                                        style="cursor: pointer;">
                                        <i class="fa fa-plus-circle mx-2 mt-3" aria-hidden="true"></i>Add More
                                    </p>
                                    <div id="surgery-container"></div>
                                    <div class="d-flex justify-content-end">
                                        <div class="mt-4">
                                            <button class="btn btn-outline-info mb-0 js-btn-prev" type="button"
                                                title="Prev">Back</button>
                                            <button class="btn ms-auto btn-info mb-0 js-btn-next" type="button"
                                                title="Next">Next</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Doctor's Notes Panel -->
                            <div class="card multisteps-form__panel p-3 border-radius-xl bg-white"
                                data-animation="FadeIn">
                                <div class="d-flex justify-content-between">
                                    <h5 class="font-weight-bolder">General Doctor's Notes</h5>
                                    <p class="text-sm text-info js-btn-next" style="cursor: pointer;">Skip</p>
                                </div>
                                <p class="text-sm">Add general doctor's notes</p>
                                <div class="multisteps-form__content">
                                    <div id="note-template" class="row  note-item">
                                        <div class="col-12">
                                            <input class="multisteps-form__input form-control mb-1" type="date"
                                                name="doctor_notes[0][date]" placeholder="Note Date" required />
                                        </div>
                                        <div class="col-md-12 mb-1">
                                            <select class="form-control" name="doctor_notes[0][doctor]" required>
                                                <option value="">Select Doctor</option>
                                                @foreach ($doctors as $doctor)
                                                    <option value="{{ $doctor->id }}">{{ $doctor->user?->first_name }}
                                                        {{ $doctor->user?->last_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-12 mb-1">
                                            <select class="form-control" name="doctor_notes[0][hospital]">
                                                <option value="">Select Hospital</option>
                                                @foreach ($hospitals as $hospital)
                                                    <option value="{{ $hospital->id }}">
                                                        {{ $hospital->user?->first_name }}
                                                        {{ $hospital->user?->last_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-12">
                                            <div class="input-group input-group-outline">
                                                <textarea class="multisteps-form__textarea form-control mb-1" rows="3" name="doctor_notes[0][notes]"
                                                    placeholder="Note Content" required></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <p id="add-note" class="text-sm text-info text-end font-weight-bold"
                                        style="cursor: pointer;">
                                        <i class="fa fa-plus-circle mx-2 mt-3" aria-hidden="true"></i>Add More
                                    </p>
                                    <div id="note-container"></div>
                                    <div class="d-flex justify-content-end">
                                        <div class="mt-4">
                                            <button class="btn btn-outline-info mb-0 js-btn-prev" type="button"
                                                title="Prev">Back</button>
                                            <button class="btn ms-auto btn-info mb-0 js-btn-next" type="button"
                                                title="Next">Next</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Appointment Notes Panel -->
                            <div class="card multisteps-form__panel p-3 border-radius-xl bg-white"
                                data-animation="FadeIn">
                                <div class="d-flex justify-content-between">
                                    <h5 class="font-weight-bolder">Appointment Notes</h5>
                                    <p class="text-sm text-info js-btn-next" style="cursor: pointer;">Skip</p>
                                </div>
                                <p class="text-sm">Add appointment notes with symptoms</p>
                                <div class="multisteps-form__content">
                                    <div id="appointment-template" class="row appointment-item">
                                        <div class="col-12">
                                            <input class="multisteps-form__input form-control mb-1" type="date"
                                                name="appointment_notes[0][date]" placeholder="Appointment Date"
                                                required />
                                        </div>
                                        <div class="col-md-12 mb-1">
                                            <select class="form-control" name="appointment_notes[0][doctor]" required>
                                                <option value="">Select Doctor</option>
                                                @foreach ($doctors as $doctor)
                                                    <option value="{{ $doctor->id }}">{{ $doctor->user?->first_name }}
                                                        {{ $doctor->user?->last_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-12 mb-1">
                                            <select class="form-control" name="appointment_notes[0][hospital]">
                                                <option value="">Select Hospital</option>
                                                @foreach ($hospitals as $hospital)
                                                    <option value="{{ $hospital->id }}">
                                                        {{ $hospital->user?->first_name }}
                                                        {{ $hospital->user?->last_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-12">
                                            <input class="multisteps-form__input form-control mb-1" type="text"
                                                name="appointment_notes[0][symptom]" placeholder="Symptom" required />
                                        </div>
                                        <div class="col-12">
                                            <div class="input-group input-group-outline">
                                                <textarea class="multisteps-form__textarea form-control mb-1" rows="3" name="appointment_notes[0][notes]"
                                                    placeholder="Appointment Details" required></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <p id="add-appointment" class="text-sm text-info text-end font-weight-bold"
                                        style="cursor: pointer;">
                                        <i class="fa fa-plus-circle mx-2 mt-3" aria-hidden="true"></i>Add More
                                    </p>
                                    <div id="appointment-container"></div>
                                    <div class="d-flex justify-content-end">
                                        <div class="mt-4">
                                            <button class="btn btn-outline-info mb-0 js-btn-prev" type="button"
                                                title="Prev">Back</button>
                                            <button class="btn ms-auto btn-info mb-0 js-btn-next" type="button"
                                                title="Next">Next</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Treatment Panel -->
                            <div class="card multisteps-form__panel p-3 border-radius-xl bg-white"
                                data-animation="FadeIn">
                                <div class="d-flex justify-content-between">
                                    <h5 class="font-weight-bolder">Treatment</h5>

                                </div>
                                <p class="text-sm">Add treatment details</p>
                                <div class="multisteps-form__content">
                                    <div class="mt-4 border-radius-lg treatment-item" id="treatment-template"
                                        style="border: 1px solid #DBDBDD;">
                                        <div class="table-responsive">
                                            <table class="table table-flush" id="products-list">
                                                <thead class="" style="background-color: #EBEFFA;">
                                                    <tr>
                                                        <th class="text-dark w-20 opacity-9">Test Date</th>
                                                        <th class="text-dark opacity-9">INR</th>
                                                        <th class="text-dark opacity-9">Dose <br /> (mg/da)</th>
                                                        <th class="text-dark opacity-9">Suggested Dose <br /> (mg/da)</th>
                                                        <th class="text-dark opacity-9">Omits <br /> (Days)</th>
                                                        <th class="text-dark opacity-9">Review<br /> (Days)</th>
                                                        <th class="text-dark opacity-9">Suggested <br />Review (Days)</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>
                                                            <div class="input-group input-group-outline">
                                                                <input class="form-control bg-white" type="date"
                                                                    name="treatments[0][test_date]" required />
                                                            </div>
                                                        </td>
                                                        <td class="text-sm">
                                                            <div class="input-group input-group-outline">
                                                                <input class="form-control bg-white" type="number"
                                                                    step="0.01" name="treatments[0][inr]" required />
                                                            </div>
                                                        </td>
                                                        <td class="text-sm">
                                                            <div class="input-group input-group-outline">
                                                                <input class="form-control bg-white" type="number"
                                                                    step="0.01" name="treatments[0][dose]" required />
                                                            </div>
                                                        </td>
                                                        <td class="text-sm">
                                                            <div class="input-group input-group-outline">
                                                                <input class="form-control bg-white" type="number"
                                                                    step="0.01" name="treatments[0][suggested_dose]"
                                                                    required />
                                                            </div>
                                                        </td>
                                                        <td class="text-sm">
                                                            <div class="input-group input-group-outline">
                                                                <input class="form-control bg-white" type="number"
                                                                    name="treatments[0][omits]" required />
                                                            </div>
                                                        </td>
                                                        <td class="text-sm">
                                                            <div class="input-group input-group-outline">
                                                                <input class="form-control bg-white" type="number"
                                                                    name="treatments[0][review]" required />
                                                            </div>
                                                        </td>
                                                        <td class="text-sm">
                                                            <div class="input-group input-group-outline">
                                                                <input class="form-control bg-white" type="number"
                                                                    name="treatments[0][suggested_review]" required />
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col-6">
                                                <label class="form-label mb-0 text-xs font-weight-bold">Attachments</label>
                                                <div class="input-group input-group-outline mb-3">
                                                    <label class="btn" style="background-color: #E1E7E7;">
                                                        <img src="{{ asset('portal/assets/img/upload.png') }}" /> Choose
                                                        File
                                                        <input type="file" name="treatments[0][attachments[]"
                                                            class="form-control" style="display: none;" multiple>
                                                    </label>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div id="treatment-container" class="mt-3"></div>
                                    <div class="row">
                                        <div class="col-12">
                                            <p id="add-treatment" class="text-sm text-info text-end font-weight-bold"
                                                style="cursor: pointer;">
                                                <i class="fa fa-plus-circle mx-2 mt-3" aria-hidden="true"></i>Add More
                                            </p>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-end">
                                        <div class="mt-4">
                                            <button class="btn btn-outline-info mb-0 js-btn-prev" type="button"
                                                title="Prev">Back</button>
                                            <button class="btn ms-auto btn-info mb-0" type="submit"
                                                id="submitBtn">Submit</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
    <script>
        $(document).ready(function() {
            // Form validation constraints
            const constraints = {
                first_name: {
                    presence: {
                        message: "^First name is required"
                    },
                    length: {
                        minimum: 2,
                        message: "^First name must be at least 2 characters"
                    }
                },
                last_name: {
                    presence: {
                        message: "^Last name is required"
                    },
                    length: {
                        minimum: 2,
                        message: "^Last name must be at least 2 characters"
                    }
                },
                dob: {
                    presence: {
                        message: "^Date of birth is required"
                    },

                },
                phone: {
                    presence: {
                        message: "^Phone number is required"
                    },
                    format: {
                        pattern: /^[\d\s\-()+]+$/,
                        message: "^Please enter a valid phone number"
                    }
                },
                emergency_contact: {
                    presence: {
                        message: "^Emergency contact is required"
                    }
                },
                gender: {
                    presence: {
                        message: "^Gender is required"
                    }
                },
                email: {
                    email: {
                        message: "^Please enter a valid email address"
                    }
                }
            };

            // Initialize form validation
            function validateForm(formData) {
                return validate(formData, constraints, {
                    fullMessages: false
                });
            }

            // Display validation errors
            function displayValidationErrors(errors) {

                $('.is-invalid').removeClass('is-invalid');

                // Display new errors
                for (const field in errors) {
                    const errorMessage = errors[field][0];
                    $(`[name="${field}"]`).addClass('is-invalid');
                    $(`#${field}_error`).text(errorMessage);
                }
            }

            // Clone template functions
            function cloneTemplate(templateId, containerId, index) {
                const template = $(`#${templateId}`).clone();
                template.removeAttr('id').show();

                // Update all names with the new index
                template.find('[name]').each(function() {
                    const name = $(this).attr('name');
                    const newName = name.replace(/\[\d+\]/, `[${index}]`);
                    $(this).attr('name', newName);
                });

                // Add remove button
                const removeBtn = $(
                    `<button type="button" class="btn btn-sm btn-danger remove-item mt-2">Remove</button>`);
                removeBtn.click(function() {
                    template.remove();
                });

                template.append(removeBtn);
                $(`#${containerId}`).append(template);
            }

            // Initialize add more buttons
            $('#add-vaccine').click(function() {
                const index = $('.vaccine-item').length;
                console.log(index);
                cloneTemplate('vaccine-template', 'vaccine-container', index);
            });

            $('#add-allergy').click(function() {
                const index = $('.allergy-item').length;
                cloneTemplate('allergy-template', 'allergy-container', index);
            });

            $('#add-surgery').click(function() {
                const index = $('.surgery-item').length;
                cloneTemplate('surgery-template', 'surgery-container', index);
            });

            $('#add-note').click(function() {
                const index = $('.note-item').length;
                cloneTemplate('note-template', 'note-container', index);
            });

            $('#add-appointment').click(function() {
                const index = $('.appointment-item').length;
                cloneTemplate('appointment-template', 'appointment-container', index);
            });

            $('#add-treatment').click(function() {
                const index = $('.treatment-item').length;
                cloneTemplate('treatment-template', 'treatment-container', index);
            });


            $('#patientForm').submit(function(e) {
                e.preventDefault();
                clearErrors();
                const formData = $(this).serializeArray().reduce(function(obj, item) {
                    obj[item.name] = item.value;
                    return obj;
                }, {});
                console.log(formData);

                const errors = validateForm(formData);

                if (errors) {
                    displayValidationErrors(errors);
                    // Go back to first panel with errors
                    $('.multisteps-form__panel').removeClass('js-active');
                    $('.multisteps-form__panel:first').addClass('js-active');
                    return;
                }


                const form = document.getElementById('patientForm');
                const formDataObj = new FormData(form);

                // Show loading state
                $('#submitBtn').prop('disabled', true).html(
                    '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Submitting...'
                );

                $.ajax({
                    url: '{{ route('hospital.patients.store') }}',
                    type: 'POST',
                    data: formDataObj,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.success) {
                            showNotify(response.message, 'success');
                            window.location.href = '{{ route('hospital.patients.index') }}';
                        } else {
                            showNotify(response.message, 'error');

                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            const errors = xhr.responseJSON.errors;

                            // First clear all previous error messages
                            clearErrors();

                            // Loop through each error
                            for (const field in errors) {
                                let fieldName = field;
                                if (field.includes('.')) {

                                    fieldName = field.split('.')[0];
                                }

                                // Find the error container for this field
                                const errorElement = $(`#${fieldName}_error`);

                                if (errorElement.length) {

                                    errorElement.text(errors[field][0]).show();
                                } else {
                                    // For fields without dedicated error elements, create one
                                    const inputElement = $(`[name="${field}"]`);
                                    if (inputElement.length) {
                                        inputElement.after(
                                            `<div class="error text-danger">${errors[field][0]}</div>`
                                        );
                                    }
                                }
                            }
                        } else {
                            showNotify('An error occurred. Please try again.', 'error');
                        }
                    },
                    complete: function() {
                        $('#submitBtn').prop('disabled', false).html('Submit');
                    }
                });
            });
            // Initialize Choices.js for select elements
            function initChoices() {
                $('select').each(function() {
                    if (!$(this).hasClass('choices__input')) {
                        new Choices(this, {
                            searchEnabled: false,
                            shouldSort: false,
                            itemSelectText: ''
                        });
                    }
                });
            }

            // Initialize on page load
            initChoices();

            // Reinitialize choices when new selects are added
            $(document).on('DOMNodeInserted', 'select', function() {
                if (!$(this).hasClass('choices__input')) {
                    new Choices(this, {
                        searchEnabled: false,
                        shouldSort: false,
                        itemSelectText: ''
                    });
                }
            });
        });

        function clearErrors() {
            $('.error').text(''); // Clear error messages
            $('.is-invalid').removeClass('is-invalid'); // Remove invalid styling
        }
    </script>
@endsection
