@extends('layouts.portal.master')
@section('title')
    Start Appointment
@endsection
@section('type')
    Hospital
@endsection
@section('style')
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <style>
        .active-circle {
            position: absolute;
            margin-left: 45px;
        }


        /* Remove default card styles */
        .banner-container {
            position: relative;
            border-radius: 21px;
            overflow: hidden;
            height: 170px;
            /* Default height */
        }

        /* Background image */
        .banner-background {
            object-fit: cover;
            height: 100%;
        }

        /* Text and content styling */
        .banner-content {
            background: transparent;

            height: 100%;
            padding: 30px;
            z-index: 1;
        }

        .banner-content h4 {
            font-size: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .banner-container {
                height: 150px;
                /* Adjust height for smaller screens */
            }

            .banner-content h4 {
                font-size: 18px;
                /* Adjust font size for smaller screens */
            }
        }
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div><img src="{{ asset('portal/assets/img/Appointments gray.png') }}" class="mx-1 " /></div>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">/
                Appointments
            </li>
        </ol>
        <h6>Appointments</h6>
    </nav>
@endsection
@section('content')
    <div class="container-fluid py-4">

        <div class="row  ">
            <div class="col-12 me-3 pe-4">
                <div class="banner-container position-relative mb-4">
                    <img src="{{ asset('portal/assets/img/header-img.png') }}" alt="pattern-lines"
                        class="banner-background w-100">
                    <div class="banner-content px-5  mt-2 position-absolute top-0 start-0 w-100 h-100 ">
                        <div class="row">
                            <div class="d-flex gap-3 text-align-center">
                               <div class="col-md-1">
                                    <img src="{{ asset($user->getUserPic()) }}"
                                        class="w-100 img-fluid border-radius-lg" alt="Header Image" />
                                </div>
                                <div class="my-auto">
                                    <h6 class="mb-0 text-light">{{ $user->first_name .' '. $user->last_name}} </h6>
                                    <p class="text-sm font-weight-normal text-white">{{ $appointment->type }} Appointment</p>
                                    <p class="text-sm font-weight-normal text-white">Patient Name: {{ $appointment->patient?->user?->first_name .' '. $appointment->patient?->user?->last_name}} </p>
                                    <div class="text-sm font-weight-normal d-flex text-light gap-2">
                                        <span class="fa fa-calendar text-success text-lg"
                                            aria-hidden="true"></span>{{ $appointment->date }}
                                        <span class="material-symbols-outlined text-success">
                                            alarm
                                        </span>{{ $appointment->time }}

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <div class="row">
            <div class="col-12">
                <div class="multisteps-form">
                    <div class="row">
                        <div class="col-12 col-lg-8 mx-auto mt-4 mb-sm-5 mb-3">
                            <div class="multisteps-form__progress">
                                <button class="multisteps-form__progress-btn js-active" type="button" title="Vitals">
                                    <span>VITALS</span>
                                </button>
                                <button class="multisteps-form__progress-btn" type="button"
                                    title="Symptoms">SYMPTOMS</button>
                                <button class="multisteps-form__progress-btn" type="button" title="Reason">REASONS</button>
                                <button class="multisteps-form__progress-btn" type="button"
                                    title="Diagnosis">DIAGNOSIS</button>
                                <button class="multisteps-form__progress-btn" type="button" title="Notes">NOTES</button>
                                <button class="multisteps-form__progress-btn" type="button"
                                    title="Prescription">PRESCRIPTIONS</button>
                                <button class="multisteps-form__progress-btn" type="button" title="LabTest">LAB
                                    TESTS</button>
                            </div>
                        </div>
                    </div>

                    <!--form panels-->
                    <div class="row">

                        <div class="col-12 col-lg-8 m-auto">
                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            @if (session('error'))
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    {{ session('error') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif
                            <form class="multisteps-form__form mb-8" action="{{ route('hospital.appointments.store') }}"
                                method="POST">
                                @csrf
                                <input type="hidden" name="appointment_id" value="{{ encrypt_id($id) }}">

                                <!-- Vitals Panel -->
                                <div class="card multisteps-form__panel p-3 border-radius-xl bg-white js-active"
                                    data-animation="FadeIn">
                                    <div class="d-flex justify-content-between">
                                        <h5 class="font-weight-bolder">Vitals</h5>
                                        <i class="fa fa-plus-circle mx-2" aria-hidden="true" id="add-healthcare"
                                            style="cursor: pointer;"></i>
                                    </div>
                                    <div class="multisteps-form__content">
                                        <div id="healthcare-plan-template" class="row mt-3" style="display: none;">
                                            <div class="col-12 col-sm-6">
                                                <label>Name</label>
                                                <input class="multisteps-form__input form-control" type="text"
                                                    name="vitals[0][name]" placeholder="Enter Name" />
                                                @error('vitals.0.name')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-12 col-sm-6 mt-3 mt-sm-0">
                                                <label>Value</label>
                                                <input class="multisteps-form__input form-control" type="text"
                                                    name="vitals[0][value]" placeholder="Enter Value" />
                                                @error('vitals.0.value')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-12 mt-2">
                                                <button type="button"
                                                    class="btn btn-sm btn-danger remove-vital">Remove</button>
                                            </div>
                                        </div>
                                        <div id="healthcare-plan">
                                            @php
                                                $oldVitals = old('vitals', [[]]);
                                            @endphp

                                            @if ($oldVitals)
                                                @foreach ($oldVitals as $index => $vital)
                                                    <div class="row mt-3 vital-row">
                                                        <div class="col-12 col-sm-6">
                                                            <label>Name</label>
                                                            <input class="multisteps-form__input form-control"
                                                                type="text" name="vitals[{{ $index }}][name]"
                                                                value="{{ $vital['name'] ?? '' }}"
                                                                placeholder="Enter Name" />
                                                            @error("vitals.$index.name")
                                                                <small class="text-danger">{{ $message }}</small>
                                                            @enderror
                                                        </div>
                                                        <div class="col-12 col-sm-6 mt-3 mt-sm-0">
                                                            <label>Value</label>
                                                            <input class="multisteps-form__input form-control"
                                                                type="text" name="vitals[{{ $index }}][value]"
                                                                value="{{ $vital['value'] ?? '' }}"
                                                                placeholder="Enter Value" />
                                                            @error("vitals.$index.value")
                                                                <small class="text-danger">{{ $message }}</small>
                                                            @enderror
                                                        </div>
                                                        <div class="col-12 mt-2">
                                                            <button type="button"
                                                                class="btn btn-sm btn-danger remove-vital">Remove</button>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @endif
                                        </div>
                                        <div class="button-row d-flex mt-4">
                                            <button class="btn text-white ms-auto mb-0 js-btn-next" type="button"
                                                title="Next" style="background-color: #22C7B8;">Next</button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Symptoms Panel -->
                                <div class="card multisteps-form__panel p-3 border-radius-xl bg-white"
                                    data-animation="FadeIn">
                                    <div class="d-flex justify-content-between">
                                        <h5 class="font-weight-bolder">Symptoms</h5>
                                        <i class="fa fa-plus-circle mx-2" aria-hidden="true" id="add-symptoms"
                                            style="cursor: pointer;"></i>
                                    </div>
                                    <div class="multisteps-form__content">
                                        <div id="symptoms-template" class="row mt-3" style="display: none;">
                                            <div class="col-12">
                                                <label>Symptom</label>
                                                <input class="multisteps-form__input form-control" type="text"
                                                    name="symptoms[0]" placeholder="Enter Symptom" />
                                                @error('symptoms.0')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-12 mt-2">
                                                <button type="button"
                                                    class="btn btn-sm btn-danger remove-symptom">Remove</button>
                                            </div>
                                        </div>
                                        <div id="symptoms">
                                            @php
                                                $oldSymptoms = old('symptoms', ['']);
                                            @endphp
                                            @if ($oldSymptoms)
                                                @foreach ($oldSymptoms as $index => $symptom)
                                                    <div class="row mt-3 symptom-row">
                                                        <div class="col-12">
                                                            <label>Symptom</label>
                                                            <input class="multisteps-form__input form-control"
                                                                type="text" name="symptoms[{{ $index }}]"
                                                                value="{{ $symptom }}"
                                                                placeholder="Enter Symptom" />
                                                            @error("symptoms.$index")
                                                                <small class="text-danger">{{ $message }}</small>
                                                            @enderror
                                                        </div>
                                                        <div class="col-12 mt-2">
                                                            <button type="button"
                                                                class="btn btn-sm btn-danger remove-symptom">Remove</button>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @endif
                                        </div>
                                        <div class="button-row d-flex mt-4">
                                            <button class="btn bg-gradient-secondary mb-0 js-btn-prev" type="button"
                                                title="Prev">Prev</button>
                                            <button class="btn text-white ms-auto mb-0 js-btn-next" type="button"
                                                title="Next" style="background-color: #22C7B8;">Next</button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Reasons Panel -->
                                <div class="card multisteps-form__panel p-3 border-radius-xl bg-white"
                                    data-animation="FadeIn">
                                    <h5 class="font-weight-bolder">Reasons</h5>
                                    <div class="multisteps-form__content">
                                        <div class="row mt-3">
                                            <div class="col-12">
                                                <label>Reasons</label>
                                                <div class="input-group input-group-outline">
                                                    <textarea class="multisteps-form__textarea form-control" rows="3" name="reasons"
                                                        placeholder="Enter Reason.....">{{ old('reasons', isset($reasons) ? $reasons->reasons : '') }}</textarea>
                                                </div>
                                                @error('reasons')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="button-row d-flex mt-4">
                                            <button class="btn bg-gradient-secondary mb-0 js-btn-prev" type="button"
                                                title="Prev">Prev</button>
                                            <button class="btn text-white ms-auto mb-0 js-btn-next" type="button"
                                                title="Next" style="background-color: #22C7B8;">Next</button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Diagnosis Panel -->
                                <div class="card multisteps-form__panel p-3 border-radius-xl bg-white"
                                    data-animation="FadeIn">
                                    <div class="d-flex justify-content-between">
                                        <h5 class="font-weight-bolder">Diagnosis</h5>
                                        <button type="button" class="btn btn-sm btn-info">
                                            <img src="{{ asset('portal/assets/img/Ai.png') }}" />GENERATE BY AI
                                        </button>
                                    </div>
                                    <div class="multisteps-form__content">
                                        <div class="row">
                                            <div class="col-12">
                                                <label>Diagnosis</label>
                                                <div class="input-group input-group-outline">
                                                    <textarea class="multisteps-form__textarea form-control" rows="3" name="diagnosis"
                                                        placeholder="Enter Diagnosis.....">{{ old('diagnosis', isset($diagnosis) ? $diagnosis->diagnosis : '') }}</textarea>
                                                </div>
                                                @error('diagnosis')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="button-row d-flex mt-4">
                                            <button class="btn bg-gradient-secondary mb-0 js-btn-prev" type="button"
                                                title="Prev">Prev</button>
                                            <button class="btn text-white ms-auto mb-0 js-btn-next" type="button"
                                                title="Next" style="background-color: #22C7B8;">Next</button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Notes Panel -->
                                <div class="card multisteps-form__panel p-3 border-radius-xl bg-white"
                                    data-animation="FadeIn">
                                    <div class="d-flex justify-content-between">
                                        <h5 class="font-weight-bolder">Notes</h5>
                                        <button type="button" class="btn btn-sm btn-info">
                                            <img src="{{ asset('portal/assets/img/Ai.png') }}" />GENERATE BY AI
                                        </button>
                                    </div>
                                    <div class="multisteps-form__content">
                                        <div class="row">
                                            <div class="col-12">
                                                <label>Notes</label>
                                                <div class="input-group input-group-outline">
                                                    <textarea class="multisteps-form__textarea form-control" rows="3" name="notes"
                                                        placeholder="Enter Notes.....">{{ old('notes', isset($notes) ? $notes->notes : '') }}</textarea>
                                                </div>
                                                @error('notes')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="button-row d-flex mt-4">
                                            <button class="btn bg-gradient-secondary mb-0 js-btn-prev" type="button"
                                                title="Prev">Prev</button>
                                            <button class="btn text-white ms-auto mb-0 js-btn-next" type="button"
                                                title="Next" style="background-color: #22C7B8;">Next</button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Prescriptions Panel -->
                                <div class="card multisteps-form__panel p-3 border-radius-xl bg-white"
                                    data-animation="FadeIn">
                                    <div class="d-flex justify-content-between">
                                        <h5 class="font-weight-bolder">Prescriptions</h5>
                                        <div class="d-flex">
                                            <button type="button" class="btn btn-sm btn-info">
                                                <img src="{{ asset('portal/assets/img/Ai.png') }}" />GENERATE BY AI
                                            </button>
                                            <i class="fa fa-plus-circle text-lg mx-2" aria-hidden="true"
                                                id="add-prescriptions" style="cursor: pointer;"></i>
                                        </div>
                                    </div>
                                    <div class="multisteps-form__content">
                                        <div id="prescriptions-template" class="row mt-3" style="display: none;">
                                            <!-- Prescription template content -->
                                        </div>
                                        <div id="prescriptions-plan">
                                            @php
                                                $oldPrescriptions = old('prescriptions', [[]]);
                                            @endphp
                                            @if ($oldPrescriptions)
                                                @foreach ($oldPrescriptions as $index => $prescription)
                                                    <div class="row mt-3 prescription-row">
                                                        <div class="col-12 col-sm-6">
                                                            <label>Medicine Name</label>
                                                            <input class="multisteps-form__input form-control"
                                                                type="text"
                                                                name="prescriptions[{{ $index }}][medicine_name]"
                                                                value="{{ $prescription['medicine_name'] ?? '' }}"
                                                                placeholder="Enter Medicine Name" />
                                                            @error("prescriptions.$index.medicine_name")
                                                                <small class="text-danger">{{ $message }}</small>
                                                            @enderror
                                                        </div>
                                                        <div class="col-12 col-sm-6">
                                                            <label>Medicine Type</label>
                                                            <input class="multisteps-form__input form-control"
                                                                type="text"
                                                                name="prescriptions[{{ $index }}][medicine_type]"
                                                                value="{{ $prescription['medicine_type'] ?? '' }}"
                                                                placeholder="Enter Medicine Type" />
                                                        </div>
                                                        <div class="col-12 col-sm-6 mt-3">
                                                            <label>Dosage</label>
                                                            <input class="multisteps-form__input form-control"
                                                                type="text"
                                                                name="prescriptions[{{ $index }}][dosage]"
                                                                value="{{ $prescription['dosage'] ?? '' }}"
                                                                placeholder="Enter Dosage" />
                                                        </div>
                                                        <div class="col-12 col-sm-6 mt-3">
                                                            <label>Length of Treatment</label>
                                                            <input class="multisteps-form__input form-control"
                                                                type="text"
                                                                name="prescriptions[{{ $index }}][length_treatment]"
                                                                value="{{ $prescription['length_treatment'] ?? '' }}"
                                                                placeholder="Enter Length of Treatment" />
                                                        </div>
                                                        <div class="col-12 mt-3">
                                                            <label>Warning</label>
                                                            <input class="multisteps-form__input form-control"
                                                                type="text"
                                                                name="prescriptions[{{ $index }}][warning]"
                                                                value="{{ $prescription['warning'] ?? '' }}"
                                                                placeholder="Enter Warning" />
                                                        </div>
                                                        <div class="col-12 mt-3">
                                                            <label>Description</label>
                                                            <div class="input-group input-group-outline">
                                                                <textarea class="multisteps-form__textarea form-control" rows="3"
                                                                    name="prescriptions[{{ $index }}][description]" placeholder="Enter Description">{{ $prescription['description'] ?? '' }}</textarea>
                                                            </div>
                                                        </div>
                                                        <div class="col-12 mt-2">
                                                            <button type="button"
                                                                class="btn btn-sm btn-danger remove-prescription">Remove</button>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @endif
                                        </div>
                                        <div class="button-row d-flex mt-4">
                                            <button class="btn bg-gradient-secondary mb-0 js-btn-prev" type="button"
                                                title="Prev">Prev</button>
                                            <button class="btn text-white ms-auto mb-0 js-btn-next" type="button"
                                                title="Next" style="background-color: #22C7B8;">Next</button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Lab Tests Panel -->
                                <div class="card multisteps-form__panel p-3 border-radius-xl bg-white"
                                    data-animation="FadeIn">
                                    <div class="d-flex justify-content-between">
                                        <h5 class="font-weight-bolder">Lab Test</h5>
                                        <div class="d-flex">
                                            <button type="button" class="btn btn-sm btn-info">
                                                <img src="{{ asset('portal/assets/img/Ai.png') }}" />GENERATE BY AI
                                            </button>
                                            <i class="fa fa-plus-circle text-lg mx-2" aria-hidden="true" id="add-lab"
                                                style="cursor: pointer;"></i>
                                        </div>
                                    </div>
                                    <div class="multisteps-form__content">
                                        <div id="lab-plan-template" class="row mt-3" style="display: none;">
                                            <!-- Lab test template -->
                                        </div>
                                        <div id="lab-plan">
                                            @php
                                                $oldLabTests = old('lab_tests', [[]]);
                                            @endphp
                                            @if ($oldLabTests)
                                                @foreach ($oldLabTests as $index => $labTest)
                                                    <div class="row mt-3 lab-test-row">
                                                        <div class="col-12 col-sm-6">
                                                            <label>Test Name</label>
                                                            <input class="multisteps-form__input form-control"
                                                                type="text"
                                                                name="lab_tests[{{ $index }}][test_name]"
                                                                value="{{ $labTest['test_name'] ?? '' }}"
                                                                placeholder="Enter Test Name" />
                                                            @error("lab_tests.$index.test_name")
                                                                <small class="text-danger">{{ $message }}</small>
                                                            @enderror
                                                        </div>
                                                        <div class="col-12 col-sm-6">
                                                            <label>Test Type</label>
                                                            {{-- <input class="multisteps-form__input form-control"
                                                                type="text"
                                                                name="lab_tests[{{ $index }}][test_type]"
                                                                value="{{ $labTest['test_type'] ?? '' }}"
                                                                placeholder="Enter Test Type" /> --}}
                                                            <select class="multisteps-form__input form-control"
                                                                name="lab_tests[{{ $index }}][test_type]">
                                                                <option value="">Select Test Type</option>
                                                                <option value="1"
                                                                    {{ ($labTest['test_type'] ?? '') == '1' ? 'selected' : '' }}>
                                                                    Blood Test</option>
                                                                <option value="2"
                                                                    {{ ($labTest['test_type'] ?? '') == '2' ? 'selected' : '' }}>
                                                                    Urine Test</option>
                                                                <option value="3"
                                                                    {{ ($labTest['test_type'] ?? '') == '3' ? 'selected' : '' }}>
                                                                    X-Ray</option>
                                                                <option value="4"
                                                                    {{ ($labTest['test_type'] ?? '') == '4' ? 'selected' : '' }}>
                                                                    MRI</option>
                                                            </select>

                                                        </div>
                                                        <div class="col-12 col-sm-6 mt-3">
                                                            <label>Instructions</label>
                                                            <input class="multisteps-form__input form-control"
                                                                type="text"
                                                                name="lab_tests[{{ $index }}][instructions]"
                                                                value="{{ $labTest['instructions'] ?? '' }}"
                                                                placeholder="Enter Instructions" />
                                                        </div>
                                                        <div class="col-12 col-sm-6 mt-3">
                                                            <label>Select Lab</label>
                                                            <select class="form-control"
                                                                name="lab_tests[{{ $index }}][lab_id]">
                                                                <option value="">Select a lab</option>
                                                                @if (!empty($labs))
                                                                    @foreach ($labs as $lab)
                                                                        <option value="{{ $lab->id }}"
                                                                            {{ ($labTest['lab_id'] ?? '') == $lab->id ? 'selected' : '' }}>
                                                                            {{ $lab->name }}</option>
                                                                    @endforeach
                                                                @endif

                                                            </select>
                                                        </div>
                                                        <div class="col-12 mt-3">
                                                            <label>Notes</label>
                                                            <div class="input-group input-group-outline">
                                                                <textarea class="multisteps-form__textarea form-control" rows="3" name="lab_tests[{{ $index }}][notes]"
                                                                    placeholder="Enter Notes">{{ $labTest['notes'] ?? '' }}</textarea>
                                                            </div>
                                                        </div>
                                                        <div class="col-12 mt-2">
                                                            <button type="button"
                                                                class="btn btn-sm btn-danger remove-lab-test">Remove</button>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @endif
                                        </div>
                                        <div class="button-row d-flex justify-content-between mt-4">
                                            <div>
                                                <button class="btn bg-gradient-secondary mb-0 js-btn-prev" type="button"
                                                    title="Prev">Prev</button>
                                            </div>
                                            <div>
                                                <button class="btn text-white ms-auto mb-0" type="submit" title="Submit"
                                                    style="background-color: #22C7B8;">SAVE APPOINTMENT</button>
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
    </div>
@endsection
@section('script')
    {{-- <script>
        document.getElementById("add-healthcare").addEventListener("click", function() {
            let template = document.getElementById("healthcare-plan-template");
            let newPlan = template.cloneNode(true);
            let inputs = newPlan.getElementsByTagName("input");
            for (let i = 0; i < inputs.length; i++) {
                inputs[i].value = "";
            }
            document.getElementById("healthcare-plan").appendChild(newPlan);
        });
        document.getElementById("add-symtoms").addEventListener("click", function() {
            let template = document.getElementById("symtoms-template");
            let newPlan = template.cloneNode(true);
            let inputs = newPlan.getElementsByTagName("input");
            for (let i = 0; i < inputs.length; i++) {
                inputs[i].value = "";
            }
            document.getElementById("symtoms").appendChild(newPlan);
        });
        document.getElementById("add-prescriptions").addEventListener("click", function() {
            let template = document.getElementById("prescriptions-plan-template");
            let newPlan = template.cloneNode(true);
            let inputs = newPlan.getElementsByTagName("input");
            for (let i = 0; i < inputs.length; i++) {
                inputs[i].value = "";
            }
            document.getElementById("prescriptions-plan").appendChild(newPlan);
        });
        document.getElementById("add-lab").addEventListener("click", function() {
            let template = document.getElementById("lab-plan-template");
            let newPlan = template.cloneNode(true);
            let inputs = newPlan.getElementsByTagName("input");
            for (let i = 0; i < inputs.length; i++) {
                inputs[i].value = "";
            }
            document.getElementById("lab-plan").appendChild(newPlan);
        });
    </script> --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let vitalIndex = {{ $oldVitals ? count($oldVitals) : 0 }};
            let symptomIndex =
                {{ $oldSymptoms ? count($oldSymptoms) : 0 }};
            let prescriptionIndex = {{ $oldPrescriptions ? count($oldPrescriptions) : 0 }};
            let labTestIndex = {{ $oldLabTests ? count($oldLabTests) : 0 }};

            // Add Vital
            $('#add-healthcare').click(function() {
                const template = `
            <div class="row mt-3 vital-row">
                <div class="col-12 col-sm-6">
                    <label>Name</label>
                    <input class="multisteps-form__input form-control" type="text"
                           name="vitals[${vitalIndex}][name]" placeholder="Enter Name" />
                </div>
                <div class="col-12 col-sm-6 mt-3 mt-sm-0">
                    <label>Value</label>
                    <input class="multisteps-form__input form-control" type="text"
                           name="vitals[${vitalIndex}][value]" placeholder="Enter Value" />
                </div>
                <div class="col-12 mt-2">
                    <button type="button" class="btn btn-sm btn-danger remove-vital">Remove</button>
                </div>
            </div>
        `;
                $('#healthcare-plan').append(template);
                vitalIndex++;
            });

            // Remove Vital
            $(document).on('click', '.remove-vital', function() {
                $(this).closest('.vital-row').remove();
            });

            // Add Symptom
            $('#add-symptoms').click(function() {
                const template = `
            <div class="row mt-3 symptom-row">
                <div class="col-12">
                    <label>Symptom</label>
                    <input class="multisteps-form__input form-control" type="text"
                           name="symptoms[${symptomIndex}]" placeholder="Enter Symptom" />
                </div>
                <div class="col-12 mt-2">
                    <button type="button" class="btn btn-sm btn-danger remove-symptom">Remove</button>
                </div>
            </div>
        `;
                $('#symptoms').append(template);
                symptomIndex++;
            });

            // Remove Symptom
            $(document).on('click', '.remove-symptom', function() {
                $(this).closest('.symptom-row').remove();
            });

            // Add Prescription
            $('#add-prescriptions').click(function() {
                const template = `
            <div class="row mt-3 prescription-row">
                <div class="col-12 col-sm-6">
                    <label>Medicine Name</label>
                    <input class="multisteps-form__input form-control" type="text"
                           name="prescriptions[${prescriptionIndex}][medicine_name]" placeholder="Enter Medicine Name" />
                </div>
                <div class="col-12 col-sm-6">
                    <label>Medicine Type</label>
                    <input class="multisteps-form__input form-control" type="text"
                           name="prescriptions[${prescriptionIndex}][medicine_type]" placeholder="Enter Medicine Type" />
                </div>
                <div class="col-12 col-sm-6 mt-3">
                    <label>Dosage</label>
                    <input class="multisteps-form__input form-control" type="text"
                           name="prescriptions[${prescriptionIndex}][dosage]" placeholder="Enter Dosage" />
                </div>
                <div class="col-12 col-sm-6 mt-3">
                    <label>Length of Treatment</label>
                    <input class="multisteps-form__input form-control" type="text"
                           name="prescriptions[${prescriptionIndex}][length_treatment]" placeholder="Enter Length of Treatment" />
                </div>
                <div class="col-12 mt-3">
                    <label>Warning</label>
                    <input class="multisteps-form__input form-control" type="text"
                           name="prescriptions[${prescriptionIndex}][warning]" placeholder="Enter Warning" />
                </div>
                <div class="col-12 mt-3">
                    <label>Description</label>
                    <div class="input-group input-group-outline">
                        <textarea class="multisteps-form__textarea form-control" rows="3"
                                  name="prescriptions[${prescriptionIndex}][description]" placeholder="Enter Description"></textarea>
                    </div>
                </div>
                <div class="col-12 mt-2">
                    <button type="button" class="btn btn-sm btn-danger remove-prescription">Remove</button>
                </div>
            </div>
        `;
                $('#prescriptions-plan').append(template);
                prescriptionIndex++;
            });

            // Remove Prescription
            $(document).on('click', '.remove-prescription', function() {
                $(this).closest('.prescription-row').remove();
            });

            // Add Lab Test
            $('#add-lab').click(function() {
                const template = `
            <div class="row mt-3 lab-test-row">
                <div class="col-12 col-sm-6">
                    <label>Test Name</label>
                    <input class="multisteps-form__input form-control" type="text"
                           name="lab_tests[${labTestIndex}][test_name]" placeholder="Enter Test Name" />
                </div>
                <div class="col-12 col-sm-6">
                    <label>Test Type</label>

                    <select class="multisteps-form__input form-control" name="lab_tests[${labTestIndex}][test_type]">
                        <option value="">Select Test Type</option>
                        <option value="1">Blood Test</option>
                        <option value="2">Urine Test</option>
                        <option value="3">X-Ray</option>
                        <option value="4">MRI</option>
                    </select>

                </div>
                <div class="col-12 col-sm-6 mt-3">
                    <label>Instructions</label>
                    <input class="multisteps-form__input form-control" type="text"
                           name="lab_tests[${labTestIndex}][instructions]" placeholder="Enter Instructions" />
                </div>
                <div class="col-12 col-sm-6 mt-3">
                    <label>Select Lab</label>
                    <select class="form-control" name="lab_tests[${labTestIndex}][lab_id]">
                        <option value="">Select a lab</option>
                        <option value="1">Lab 1</option>
                        <option value="2">Lab 2</option>
                        <option value="3">Lab 3</option>
                    </select>
                </div>
                <div class="col-12 mt-3">
                    <label>Notes</label>
                    <div class="input-group input-group-outline">
                        <textarea class="multisteps-form__textarea form-control" rows="3"
                                  name="lab_tests[${labTestIndex}][notes]" placeholder="Enter Notes"></textarea>
                    </div>
                </div>
                <div class="col-12 mt-2">
                    <button type="button" class="btn btn-sm btn-danger remove-lab-test">Remove</button>
                </div>
            </div>
        `;
                $('#lab-plan').append(template);
                labTestIndex++;
            });

            // Remove Lab Test
            $(document).on('click', '.remove-lab-test', function() {
                $(this).closest('.lab-test-row').remove();
            });
        });
    </script>
@endsection
