@extends('layouts.portal.master')
@section('title')
    Setup Profile
@endsection
@section('type')
    Patient
@endsection
@section('style')
    <style>
        .nav.nav-pills .active {
            background: #fff;
            border-radius: 0.75rem;
            position: relative;
        }
    </style>
@endsection
@section('content')
    {{-- <div class="page-header bg-gradient-success position-relative m-3 border-radius-xl min-vh-35"
        style="background-image: url('{{ asset('portal/assets/img/Banner.png') }}');background-repeat: no-repeat;">
        <div class="container ms-5  postion-relative z-index-2">
            <h4 class="text-white mt-n5">Set Up Your Profile</h4>
        </div>
    </div> --}}
    <div class="container-fluid">
        <div class="col-12">
            <div class="multisteps-form">
                <div class="row">
                    <div class="col-12 col-lg-10 mx-auto mb-3">
                        <div class="multisteps-form__progress">
                            <button class="multisteps-form__progress-btn js-active" type="button" title="basicinfo">
                                <span>BASIC INFO</span>
                            </button>
                            <button class="multisteps-form__progress-btn" type="button"
                                title="Insurance">INSURANCE</button>
                            <button class="multisteps-form__progress-btn" type="button" title="Vaccine">VACCINE</button>
                            <button class="multisteps-form__progress-btn" type="button"
                                title="Allergies">ALLERGIES</button>
                            <button class="multisteps-form__progress-btn" type="button" title="Past">PAST
                                SURGERIES</button>
                            <button class="multisteps-form__progress-btn" type="button" title="DoctorNotes">DOCTOR'S
                                NOTES</button>
                            <button class="multisteps-form__progress-btn" type="button" title="Appointment">APPOINTMENT
                                NOTES</button>

                            <button class="multisteps-form__progress-btn" type="button" title="Trearment">
                                TREATMENTS</button>
                        </div>
                    </div>
                </div>
                <!--form panels-->
                <div class="row">
                    <div class="col-12 col-lg-7 m-auto">
                        <form class="multisteps-form__form mb-8" action="{{ route('patient.profile.store') }}"  method="POST" enctype="multipart/form-data">
                            @csrf
                            <!--single form panel-->
                            <div class="card multisteps-form__panel p-3 border-radius-xl bg-white js-active"
                                data-animation="FadeIn">
                                <h5 class="font-weight-bolder text-info">Basic Information</h5>
                                <p class="text-sm ">Add basic Information</p>
                                    <div class="multisteps-form__content">
                                        <div class="row mt-3">
                                            <div class="col-md-4">
                                                <input class="multisteps-form__input form-control mb-3" type="text" value="{{ $user->first_name }}" name="first_name"class="form-control" placeholder="First Name">
                                            </div>
                                            <div class="col-md-4">
                                                <input class="multisteps-form__input form-control mb-3" type="text" value="{{ $user->middle_name }}" name="last_name" class="form-control" placeholder="Middel Name">
                                            </div>
                                            <div class="col-md-4">
                                                <input class="multisteps-form__input form-control mb-3" type="text" value="{{ $user->last_name }}" name="last_name" class="form-control" placeholder="Last Name">
                                            </div>
                                            <div class="col-md-6">
                                                <input class="multisteps-form__input form-control mb-3" type="text" value="{{ $user->nick_name }}" name="nick_name" class="form-control" placeholder="Nick Name">
                                            </div>
                                            <div class="col-md-6">
                                                <input class="multisteps-form__input form-control mb-3" type="text" value="{{ old('email', $user->email) }}" name="email" class="form-control" placeholder="John@gmail.com">
                                            </div>
                                            <div class="col-md-6">

                                            <input
                                                type="date"
                                                name="dob"
                                                class="multisteps-form__input form-control mb-3"
                                                placeholder="DOB"
                                                value="{{ old('dob', $user->patient?->dob) }}"
                                                onfocus="(this.type='date')"
                                                onblur="if(!this.value)this.type='text'"
                                            >
                                            </div>
                                            <div class="col-md-6">
                                                <input class="multisteps-form__input form-control mb-3" type="number" name="contact" value="{{ $user->patient?->contact }}"
                                                    placeholder="Contact #" />
                                            </div>
                                            <div class="col-md-6">
                                                <input class="multisteps-form__input form-control mb-3" type="text" name="emergency_contact" value="{{ $user->patient?->emergency_contact }}"
                                                    placeholder="Emergency Contact" />
                                            </div>
                                            <div class="col-md-6 mb-3">

                                                <select class="form-control"
                                                    name="gender" id="choices-doctors-one">
                                                    <option value="" selected="">Gender</option>
                                                    <option value="Male"
                                                        {{ old('gender', $user->patient?->gender) == 'Male' ? 'selected' : '' }}>
                                                        Male</option>
                                                    <option value="Female"
                                                        {{ old('gender', $user->patient?->gender) == 'Female' ? 'selected' : '' }}>
                                                        Female</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <select class="form-control"
                                                    name="material_status" id="material_status">
                                                    <option value="" selected="">Marital Status</option>
                                                    <option value="Yes"
                                                        {{ old('material_status', $user->patient?->material_status) == 'Yes' ? 'selected' : '' }}>
                                                        Married</option>
                                                    <option value="No"
                                                        {{ old('material_status', $user->patient?->material_status) == 'No' ? 'selected' : '' }}>
                                                        Single</option>
                                                </select>
                                            </div>
                                        </div>
                                        <hr class="horizontal dark my-3" />
                                        <h5 class="font-weight-bolder text-info">Address Details</h5>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <input type="text" value="{{ $user->patient?->street_address }}" name="street_address" class="form-control" placeholder="Street Address">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <input type="text" value="{{ $user->patient?->city }}" name="city" class="form-control" placeholder="California">
                                            </div>
                                            <div class="col-md-6">
                                                <input type="text" value="{{ $user->patient?->state }}" name="state" class="form-control" placeholder="State">
                                            </div>
                                            <div class="col-md-6">
                                                <input type="text" value="{{ $user->patient?->zip_code }}" name="zip_code" class="form-control" placeholder="Zip Code">
                                            </div>
                                        </div>

                                        <div class="button-row d-flex mt-4">
                                            <button class="btn btn-info ms-auto mb-0 js-btn-next" type="button"
                                                title="Next">Next</button>
                                        </div>
                                    </div>
                            </div>
                            <!--single form panel-->
                            <div class="card multisteps-form__panel p-3 border-radius-xl bg-white"
                                data-animation="FadeIn">
                                <div class="d-flex justify-content-between">
                                    <h5 class="font-weight-bolder">Insurance</h5>
                                    <p class="text-sm text-info js-btn-next" style="cursor: pointer;">Skip</p>
                                </div>
                                <p class="text-sm  ">Add Inssurance Details</p>
                                <div class="multisteps-form__content">
                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <input class="multisteps-form__input form-control mb-3" type="text" name="number" value="{{ $user->patient?->insurance?->number }}"
                                                placeholder="Number" />
                                        </div>
                                    </div>

                                    <label class="form-label mb-0 text-xs font-weight-bold">Send Bill Directly to
                                        Insurance</label>
                                    <div class="d-flex gap-4">
                                        <div class="form-check">
                                            <input type="radio"
                                                id="send_bill_yes"
                                                name="send_bill_directly"
                                                value="Yes"
                                                class="form-check-input"
                                                {{ $user->patient?->insurance?->send_bill_directly == 'Yes' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="send_bill_yes">Yes</label>
                                        </div>

                                        <div class="form-check">
                                            <input type="radio"
                                                id="send_bill_no"
                                                name="send_bill_directly"
                                                value="No"
                                                class="form-check-input"
                                                {{ $user->patient?->insurance?->send_bill_directly == 'No' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="send_bill_no">No</label>
                                        </div>
                                    </div>
                                    <label class="form-label mb-1 text-xs font-weight-bold">Attachment</label>
                                        <div class="input-group input-group-outline mb-3">
                                            <label class="btn d-flex align-items-center gap-2 px-3 py-2" style="background-color: #E1E7E7; cursor: pointer;">
                                                <span>Choose File</span>
                                                <input type="file" name="attachments" class="" accept="*/*">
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
                            <!--single form panel-->
                            <div class="card multisteps-form__panel p-3 border-radius-xl bg-white"
                                data-animation="FadeIn">
                                <div class="d-flex justify-content-between">
                                    <h5 class="font-weight-bolder">Vaccine</h5>
                                    <p class="text-sm text-info js-btn-next" style="cursor: pointer;">Skip</p>
                                </div>
                                <p class="text-sm  ">Add Previous Vaccine History</p>
                                <div class="multisteps-form__content">
                                    <div id="add-vaccine-template" class="row mt-3">
                                        <div class="col-md-12 mb-3">
                                            <input class="multisteps-form__input form-control mb-3" type="text" name="vaccine_type[]" value="" placeholder="Enter Type" />
                                            {{-- <select class="form-control" name="vaccine_type[]" id="choices-vaccine">
                                                <option value="" selected>Select Type</option>
                                                @foreach($vaccineTypes as $type)
                                                    <option value="{{ $type->id }}">{{ $type->title }}</option>
                                                @endforeach
                                            </select> --}}
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <select class="form-control" name="vaccine_doctor[]" id="choices-doctors">
                                                <option value="" selected="">Select Doctor</option>
                                                @foreach($doctors as $doctor)
                                                    <option value="{{ $doctor->id }}">{{ $doctor->user?->first_name .' '. $doctor->user?->last_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <select class="form-control" name="vaccine_hospital[]" id="choices-hospital">
                                                <option value="" selected="">Select Hospital</option>
                                                @foreach($hospitals as $hospital)
                                                    <option value="{{ $hospital->id }}">{{ $hospital->user?->first_name .' '. $hospital->user?->last_name }}</option>
                                                @endforeach

                                            </select>
                                        </div>
                                    </div>
                                    <p class="text-sm text-end font-weight-bold">
                                        <i class="fa fa-plus-circle mx-2 text-info" aria-hidden="true"></i>
                                        <span id="add-Vaccine" class="text-info" style="cursor: pointer;">Add More</span>
                                    </p>

                                    <div id="Vaccine-plan"></div>
                                    <div class="d-flex justify-content-end">
                                        <div class="  mt-4">
                                            <button class="btn btn-outline-info mb-0 js-btn-prev" type="button"
                                                title="Prev">Back</button>
                                            <button class="btn ms-auto btn-info mb-0 js-btn-next" type="button"
                                                title="Next">Next</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--single form panel-->
                            <div class="card multisteps-form__panel p-3 border-radius-xl bg-white "
                                data-animation="FadeIn">
                                <div class="d-flex justify-content-between">
                                    <h5 class="font-weight-bolder">Allergies & Intolerance</h5>
                                    <p class="text-sm text-info js-btn-next" style="cursor: pointer;">Skip</p>
                                </div>
                                <p class="text-sm  ">Add Allergy Details</p>
                                <div class="multisteps-form__content ">
                                    <div id="add-Allergies-template" class="row ">
                                        <div class="col-12">
                                            <input class="multisteps-form__input form-control mb-3" name="alergy_name[]" type="text"
                                                placeholder="Allergy Name"/>
                                        </div>
                                        {{-- <div class="col-12">
                                            <input class="multisteps-form__input form-control mb-3" type="text"
                                                placeholder="Entry Data" />
                                        </div> --}}
                                        <div class="col-md-6 mb-3">
                                            <select class="form-control" name="allergy_doctors[]" id="choices-doctors-one">
                                                <option value="" selected="">Doctor</option>
                                                 @foreach($doctors as $doctor)
                                                <option value="{{ $doctor->id }}">{{ $doctor->user?->first_name .' '. $doctor->user?->last_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <select class="form-control" name="alergy_hospital[]"
                                                id="choices-hospital-two">
                                                <option value="" selected="">Hospital</option>
                                                @foreach($hospitals as $hospital)
                                                    <option value="{{ $hospital->id }}">{{ $hospital->user?->first_name .' '. $hospital->user?->last_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-12">
                                            <div class="input-group input-group-outline">
                                                <textarea class="multisteps-form__textarea form-control mb-3" name="alergy_detail[]" rows="3" placeholder="Add Details"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="input-group input-group-outline">
                                                <textarea class="multisteps-form__textarea form-control" name="alergy_sensitivity[]" rows="3" placeholder="Sensitivity"></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <p id="add-allergies" class="text-sm text-end font-weight-bold">
                                        <i class="fa fa-plus-circle mx-2 text-info" aria-hidden="true"></i>
                                        <span id="add-Vaccine" class="text-info" style="cursor: pointer;">Add More</span>
                                    </p>
                                    <div id="Allergies-plan"></div>
                                    <div class="d-flex justify-content-end">
                                        <div class="  mt-4">
                                            <button class="btn btn-outline-info mb-0 js-btn-prev" type="button"
                                                title="Prev">Back</button>
                                            <button class="btn ms-auto btn-info mb-0 js-btn-next" type="button"
                                                title="Next">Next</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card multisteps-form__panel p-3 border-radius-xl bg-white "
                                data-animation="FadeIn">
                                <div class="d-flex justify-content-between">
                                    <h5 class="font-weight-bolder">Past Surgeries</h5>
                                    <p class="text-sm text-info js-btn-next" style="cursor: pointer;">Skip</p>
                                </div>
                                <p class="text-sm  ">Add Past Surgery History</p>
                                <div class="multisteps-form__content ">
                                    <div id="add-past-surguries" class="row ">
                                        <div class="col-12">
                                            <input class="multisteps-form__input form-control mb-3" name="surgury_name[]" type="text"
                                                placeholder="Surgery Name" />
                                        </div>
                                        <div class="col-12">
                                            <input class="multisteps-form__input form-control mb-3" value="" name="surgury_date[]"
                                                type="date" placeholder="Entry Data" />
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <select class="form-control" name="surgury_doctors[]" id="choices-doctors-one">
                                                <option value="" selected="">Doctor</option>
                                                 @foreach($doctors as $doctor)
                                                <option value="{{ $doctor->id }}">{{ $doctor->user?->first_name .' '. $doctor->user?->last_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <select class="form-control" name="surgury_hospitals[]"
                                                id="choices-hospital-two">
                                                <option value="" selected="">Hospital</option>
                                                @foreach($hospitals as $hospital)
                                                    <option value="{{ $hospital->id }}">{{ $hospital->user?->first_name .' '. $hospital->user?->last_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-12">
                                            <div class="input-group input-group-outline">
                                                <textarea class="multisteps-form__textarea form-control mb-3" name="surgury_details[]" rows="3" placeholder="Add Details"></textarea>
                                            </div>
                                        </div>

                                        <div class="col-6" id="add-Accounts-template">
                                            <label class="form-label  mb-0 text-xs font-weight-bold">Attachments</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <label class="btn " style="background-color: #E1E7E7;">
                                                    {{-- <img src="../assets/img/upload.png" /> --}}
                                                     Choose File
                                                    {{-- <input type="file" class="form-control" name="surgury_attachment[]" style="display: none;"> --}}
                                                    <input type="file" class="form-control" name="surgury_attachments[]" style="">
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                            <p id="past-surguries" class="text-sm text-end font-weight-bold">
                                                <i class="fa fa-plus-circle mx-2 text-info" aria-hidden="true"></i>
                                            <span id="add-Vaccine" class="text-info" style="cursor: pointer;">Add More</span>
                                            </p>
                                        </div>

                                    <div id="past-surguries-plan"></div>
                                    <div class="d-flex justify-content-end">
                                        <div class="  mt-4">
                                            <button class="btn btn-outline-info mb-0 js-btn-prev" type="button"
                                                title="Prev">Back</button>
                                            <button class="btn ms-auto btn-info mb-0 js-btn-next" type="button"
                                                title="Next">Next</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card multisteps-form__panel p-3 border-radius-xl bg-white"
                                data-animation="FadeIn">
                                <div class="d-flex justify-content-between">
                                    <h5 class="font-weight-bolder">General Doctor's Notes</h5>
                                    <p class="text-sm text-info js-btn-next" style="cursor: pointer;">Skip</p>
                                </div>
                                <p class="text-sm">Add Your Doctor Notes</p>
                                <div class="multisteps-form__content">
                                    <div class="row" id="add-Documents-template">
                                        <div class="col-12">
                                            <input class="multisteps-form__input form-control mb-3" name="note_data[]" type="text"
                                                placeholder="Entry Data" />
                                        </div>

                                        <div class="col-md-12 mb-3">
                                            <select class="form-control" name="note_doctors[]" id="choices-doctors-one">
                                                <option value="" selected="">Doctor</option>
                                                 @foreach($doctors as $doctor)
                                                <option value="{{ $doctor->id }}">{{ $doctor->user?->first_name .' '. $doctor->user?->last_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-12 mb-3">
                                           <select class="form-control" name="note_hospitals[]"
                                                id="choices-hospital-two">
                                                <option value="" selected="">Hospital</option>
                                                @foreach($hospitals as $hospital)
                                                    <option value="{{ $hospital->id }}">{{ $hospital->user?->first_name .' '. $hospital->user?->last_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-12">
                                            <div class="input-group input-group-outline">
                                                <textarea class="multisteps-form__textarea form-control mb-3" name="note_details[]" rows="3" placeholder="Add Details"></textarea>
                                            </div>
                                        </div>



                                    </div>



                                    <div id="Documents-plan"></div>
                                    <div class="d-flex justify-content-end">
                                        <div class="  mt-4">
                                            <button class="btn btn-outline-info mb-0 js-btn-prev" type="button"
                                                title="Prev">Back</button>
                                            <button class="btn ms-auto btn-info mb-0 js-btn-next" type="button"
                                                title="Next">Next</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card multisteps-form__panel p-3 border-radius-xl bg-white"
                                data-animation="FadeIn">
                                <div class="d-flex justify-content-between">
                                    <h5 class="font-weight-bolder">Appointment Notes</h5>
                                    <p class="text-sm text-info js-btn-next" style="cursor: pointer;">Skip</p>
                                </div>
                                <p class="text-sm  ">Add the appointment notes with symptoms here!</p>
                                <div class="multisteps-form__content ">
                                    <div class="row" id="add-appointment-template">
                                        <div class="col-12">
                                            <input class="multisteps-form__input form-control mb-3" name="appointment_data[]" type="text"
                                                placeholder="Entry Data" />
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <select class="form-control" name="appointment_note_doctors[]" id="choices-doctors-one">
                                                <option value="" selected="">Doctor</option>
                                                 @foreach($doctors as $doctor)
                                                <option value="{{ $doctor->id }}">{{ $doctor->user?->first_name .' '. $doctor->user?->last_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <select class="form-control" name="appointment_note_hospitals[]"
                                                id="choices-hospital-two">
                                                <option value="" selected="">Hospital</option>
                                                @foreach($hospitals as $hospital)
                                                    <option value="{{ $hospital->id }}">{{ $hospital->user?->first_name .' '. $hospital->user?->last_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-12">
                                            <input class="multisteps-form__input form-control mb-3" name="appointment_notes_syptems[]" type="text"
                                                placeholder="Symptom" />
                                        </div>
                                        <div class="col-12">
                                            <div class="input-group input-group-outline">
                                                <textarea class="multisteps-form__textarea form-control mb-3" name="appointment_notes[]" rows="3" placeholder="Add Details"></textarea>
                                            </div>
                                        </div>

                                    </div>
                                    <p id="add-appointment" class="text-sm text-end font-weight-bold">
                                        <i class="fa fa-plus-circle mx-2 text-info" aria-hidden="true"></i>
                                        <span id="add-Vaccine" class="text-info" style="cursor: pointer;">Add More</span>
                                    </p>
                                    <div id="appointment-plan"></div>
                                    <div class="d-flex justify-content-end">
                                        <div class="  mt-4">
                                            <button class="btn btn-outline-info mb-0 js-btn-prev" type="button"
                                                title="Prev">Back</button>
                                            <button class="btn ms-auto btn-info mb-0 js-btn-next" type="button"
                                                title="Next">Next</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card multisteps-form__panel p-3 border-radius-xl bg-white"
                                data-animation="FadeIn">
                                <div class="d-flex justify-content-between">
                                    <h5 class="font-weight-bolder">Treatment</h5>
                                </div>
                                <p class="text-sm  ">Add treatment with symptoms here!</p>

                                <div class="multisteps-form__content ">
                                    <div class="mt-4 border-radius-lg" id="add-Treatment-template"
                                        style="border: 1px solid #DBDBDD;">
                                        <div class="table-responsive ">
                                            <table class="table table-flush" id="products-list">
                                                <thead class="" style="background-color: #EBEFFA;">
                                                    <tr>
                                                        <th class="text-dark w-20 opacity-9">Test Date</th>
                                                        <th class="text-dark opacity-9">INR Number</th>
                                                        <th class="text-dark opacity-9">Dose(mg/da)</th>
                                                        <th class="text-dark  opacity-9">Suggested <br /> Dose (mg/da)</th>
                                                        <th class="text-dark   opacity-9">Omits (Days)</th>
                                                        <th class="text-dark   opacity-9">Review (Days)</th>
                                                        <th class="text-dark   opacity-9">Suggested <br />Review (Days)
                                                        </th>

                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>
                                                            <div class="input-group input-group-outline ">
                                                                <input class="form-control bg-white" type="date" name="test_dates[]"
                                                                    placeholder="20-Oct-2023" />
                                                            </div>
                                                        </td>
                                                        <td class="text-sm">
                                                            <div class="input-group input-group-outline ">
                                                                <input class="form-control bg-white" type="number" name="inrs[]"
                                                                    placeholder="2.5" />
                                                            </div>
                                                        </td>
                                                        <td class="text-sm">
                                                            <div class="input-group input-group-outline ">
                                                                <input class="form-control bg-white" type="number" name="doses[]"
                                                                    placeholder="2.5" />
                                                            </div>
                                                        </td>
                                                        <td class="text-sm">
                                                            <div class="input-group input-group-outline ">
                                                                <input class="form-control bg-white" type="number" name="suggested_doses[]"
                                                                    placeholder="2.5" />
                                                            </div>
                                                        </td>
                                                        <td class="text-sm">
                                                            <div class="input-group input-group-outline ">
                                                                <input class="form-control bg-white" type="number" name="omits[]"
                                                                    placeholder="2.5" />
                                                            </div>
                                                        </td>
                                                        <td class="text-sm">
                                                            <div class="input-group input-group-outline ">
                                                                <input class="form-control bg-white" type="number" name="reviews[]"
                                                                    placeholder="2.5" />
                                                            </div>
                                                        </td>
                                                        <td class="text-sm">
                                                            <div class="input-group input-group-outline ">
                                                                <input class="form-control bg-white" type="number" name="suggested_reviews[]"
                                                                    placeholder="7"/>
                                                            </div>
                                                        </td>
                                                    </tr>

                                                </tbody>

                                            </table>
                                        </div>

                                        <div class="col-6">
                                            <label class="form-label  mb-0 text-xs font-weight-bold">Attachments</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <label class="btn " style="background-color: #E1E7E7;">
                                                    {{-- <img src="../assets/img/upload.png" /> --}}
                                                     Choose File
                                                    <input type="file" class="form-control" style="" name="treatment_attachments[]">
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="Treatment-plan" class=""></div>
                                    <div class="row mt-3">
                                        <div class="col-6"> </div>
                                        <div class="col-6">
                                            <p id="add-Treatment" class="text-sm text-end font-weight-bold">
                                                <i class="fa fa-plus-circle mx-2 text-info" aria-hidden="true"></i>
                                                <span id="add-Vaccine" class="text-info" style="cursor: pointer;">Add More</span>
                                            </p>
                                            <div id="appointment-plan">
                                            </div>

                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-end">
                                        <div class="  mt-4">
                                            <button class="btn btn-outline-info mb-0 js-btn-prev" type="button"
                                                title="Prev">Back</button>
                                            <a href="index.html">
                                                <button class="btn ms-auto btn-info mb-0 " type="submit"
                                                    title="Next">Submit</button>
                                            </a>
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
    <script>

        document.getElementById('add-Vaccine').addEventListener('click', function () {
        let template = document.getElementById('add-vaccine-template').cloneNode(true);

        template.insertAdjacentHTML('beforeend', `
            <button type="button" class="btn btn-sm btn-danger mt-2 remove-vaccine col-2 m-3">
                <i class="fa fa-trash"></i> Remove
            </button>
        `);

        template.removeAttribute('id');

        let selects = template.querySelectorAll('select');
        selects.forEach(select => select.selectedIndex = 0);

        let removeBtn = template.querySelector('.remove-vaccine');
        removeBtn.addEventListener('click', function () {
            template.remove();
        });

        document.getElementById('Vaccine-plan').appendChild(template);
        });
    </script>
    <script>
        document.getElementById('add-allergies').addEventListener('click', function () {

            let template = document.getElementById('add-Allergies-template').cloneNode(true);

            template.insertAdjacentHTML('beforeend', `
                <button type="button" class="btn btn-sm btn-danger mt-2 remove-allergies col-2 m-3">
                    <i class="fa fa-trash"></i> Remove
                </button>
            `);
            template.removeAttribute('id');

            let selects = template.querySelectorAll('select');
            selects.forEach(select => select.selectedIndex = 0);

            let removeBtn = template.querySelector('.remove-allergies');
            removeBtn.addEventListener('click', function () {
                template.remove();
            });
            document.getElementById('Allergies-plan').appendChild(template);
        });
    </script>

    <script>
        document.getElementById('past-surguries').addEventListener('click', function () {
            let template = document.getElementById('add-past-surguries').cloneNode(true);
            template.insertAdjacentHTML('beforeend', `<div class="row">
                <button type="button" class="btn btn-sm btn-danger mt-2 remove-surguries col-2 m-3">
                    <i class="fa fa-trash"></i> Remove
                </button></div>
            `);
            template.removeAttribute('id');

            let selects = template.querySelectorAll('select');
            selects.forEach(select => select.selectedIndex = 0);

            let removeBtn = template.querySelector('.remove-surguries');
            removeBtn.addEventListener('click', function () {
                template.remove();
            });

            document.getElementById('past-surguries-plan').appendChild(template);
        });
    </script>

    <script>
        document.getElementById("add-Treatment").addEventListener("click", function() {
            let template = document.getElementById("add-Treatment-template");
            let newDocument = template.cloneNode(true);

             newDocument.insertAdjacentHTML('beforeend', `
                <button type="button" class="btn btn-sm btn-danger mt-2 remove-treatment col-2 m-3">
                    <i class="fa fa-trash"></i> Remove
                </button>
            `);

            let inputs = newDocument.getElementsByTagName("input");
            for (let i = 0; i < inputs.length; i++) {
                inputs[i].value = "";
            }

            let removeBtn = newDocument.querySelector('.remove-treatment');
            removeBtn.addEventListener('click', function () {
                newDocument.remove();
            });

            document.getElementById("Treatment-plan").appendChild(newDocument);
        });


        document.getElementById("add-appointment").addEventListener("click", function() {
            let template = document.getElementById("add-appointment-template");
            let newDocument = template.cloneNode(true);

            newDocument.insertAdjacentHTML('beforeend', `
                <button type="button" class="btn btn-sm btn-danger mt-2 remove-appointment col-2 m-3">
                    <i class="fa fa-trash"></i> Remove
                </button>
            `);

            let inputs = newDocument.getElementsByTagName("input");
            for (let i = 0; i < inputs.length; i++) {
                inputs[i].value = "";
            }

            let removeBtn = newDocument.querySelector('.remove-appointment');
            removeBtn.addEventListener('click', function () {
                newDocument.remove();
            });

            document.getElementById("appointment-plan").appendChild(newDocument);
        });

        // document.getElementById("add-Documents").addEventListener("click", function() {
        //     let template = document.getElementById("add-Documents-template");
        //     let newDocument = template.cloneNode(true);

        //     newDocument.insertAdjacentHTML('beforeend', `
        //         <button type="button" class="btn btn-sm btn-danger mt-2 remove-documents col-2 m-3">
        //             <i class="fa fa-trash"></i> Remove
        //         </button>
        //     `);

        //     let inputs = newDocument.getElementsByTagName("input");
        //     for (let i = 0; i < inputs.length; i++) {
        //         inputs[i].value = "";
        //     }

        //     let removeBtn = newDocument.querySelector('.remove-documents');
        //     removeBtn.addEventListener('click', function () {
        //         newDocument.remove();
        //     });

        //     document.getElementById("Documents-plan").appendChild(newDocument);
        // });
        // document.getElementById("add-Accounts").addEventListener("click", function() {

        //     let template = document.getElementById("add-Accounts-template");
        //     let newAaccounts = template.cloneNode(true);

        //     newAaccounts.insertAdjacentHTML('beforeend', `
        //         <button type="button" class="btn btn-sm btn-danger mt-2 remove-accounts col-2 m-3">
        //             <i class="fa fa-trash"></i> Remove
        //         </button>
        //     `);

        //     let inputs = newAaccounts.getElementsByTagName("input");
        //     for (let i = 0; i < inputs.length; i++) {
        //         inputs[i].value = "";
        //     }

        //     let removeBtn = newAaccounts.querySelector('.remove-accounts');
        //     removeBtn.addEventListener('click', function () {
        //         newAaccounts.remove();
        //     });

        //     document.getElementById("Accounts-plan").appendChild(newAaccounts);
        // });
        // document.getElementById("add-Supervision").addEventListener("click", function() {
        //     let template = document.getElementById("add-Supervision-template");
        //     let newSupervision = template.cloneNode(true);


        //     let inputs = newSupervision.getElementsByTagName("input");
        //     for (let i = 0; i < inputs.length; i++) {
        //         inputs[i].value = ""; // Clear the input fields
        //     }
        //     document.getElementById("Supervision-plan").appendChild(newSupervision);
        // });
        // document.getElementById("add-Visitors").addEventListener("click", function() {

        //     let template = document.getElementById("add-Visitors-template");
        //     let newVisitors = template.cloneNode(true);
        //     let inputs = newVisitors.getElementsByTagName("input");
        //     for (let i = 0; i < inputs.length; i++) {
        //         inputs[i].value = ""; // Clear the input fields
        //     }
        //     document.getElementById("Visitors-plan").appendChild(newVisitors);
        // });

        // if (document.getElementById('choices-doctors-four')) {
        //     var element = document.getElementById('choices-doctors-four');
        //     const example = new Choices(element, {
        //         searchEnabled: false
        //     });
        // };
        // if (document.getElementById('choices-vaccine')) {
        //     var element = document.getElementById('choices-vaccine');
        //     const example = new Choices(element, {
        //         searchEnabled: false
        //     });
        // };
        // if (document.getElementById('choices-hospital-four')) {
        //     var element = document.getElementById('choices-hospital-four');
        //     const example = new Choices(element, {
        //         searchEnabled: false
        //     });
        // };

        // if (document.getElementById('choices-doctors-three')) {
        //     var element = document.getElementById('choices-doctors-three');
        //     const example = new Choices(element, {
        //         searchEnabled: false
        //     });
        // };
        // if (document.getElementById('choices-hospital-two')) {
        //     var element = document.getElementById('choices-hospital-two');
        //     const example = new Choices(element, {
        //         searchEnabled: false
        //     });
        // };
        // if (document.getElementById('choices-doctors')) {
        //     var element = document.getElementById('choices-doctors');
        //     const example = new Choices(element, {
        //         searchEnabled: false
        //     });
        // };
        // if (document.getElementById('choices-category')) {
        //     var element = document.getElementById('choices-category');
        //     const example = new Choices(element, {
        //         searchEnabled: false
        //     });
        // };

        // if (document.getElementById('choices-sizes')) {
        //     var element = document.getElementById('choices-sizes');
        //     const example = new Choices(element, {
        //         searchEnabled: false
        //     });
        // };
        // if (document.getElementById('choices-hospital')) {
        //     var element = document.getElementById('choices-hospital');
        //     const example = new Choices(element, {
        //         searchEnabled: false
        //     });
        // };
    </script>
@endsection
