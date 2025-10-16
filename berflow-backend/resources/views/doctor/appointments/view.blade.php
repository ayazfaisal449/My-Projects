@extends('layouts.portal.master')
@section('title')
    Appointments
@endsection
@section('type')
    Hospital
@endsection
@section('style')
    <style>
        .fc-event {
            border-radius: 30px !important;
            /* Rounded corners */
            padding: 5px 10px;
            /* Add some padding */
            font-size: 14px;
            /* Adjust font size */
            color: white;
            /* Text color */
            border: none;
            /* Remove borders */
        }

        .material-symbols-outlined {
            font-variation-settings:
                'FILL' 1,
                'wght' 700,
                'GRAD' 0,
                'opsz' 24
        }


        /* Remove default card styles */
        .banner-container {
            position: relative;
            border-radius: 21px;
            overflow: hidden;
            height: 200px;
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
            height: 150%;
            margin-left: 120px;
            margin-top: -9px;
            position: absolute;
            z-index: 1;
            cursor: pointer;
            background: url(../assets/img/camera\ copy.png) center center no-repeat;
            background-size: 150%;
        }
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div>
                <img src="{{ asset('portal/assets/img/Appointments gray.png') }}" class="mx-1" />
            </div>
            <li class="breadcrumb-item text-dark mt-1 text-sl" aria-current="page">/
                Appointments
            </li>
        </ol>
        <h6>Appointments</h6>
    </nav>
@endsection
@section('content')
    <div class="container-fluid py-2">
        <div class="row card py-5 px-2 mx-2">
            <div class="col-lg-12 col-md-10 col-md-12 m-auto mt-2">
                <!-- Image container -->
                <div class="banner-container position-relative mb-4">
                    <img src="{{ asset('portal/assets/img/header-img.png') }}" alt="pattern-lines"
                        class="banner-background w-100">
                </div>
                <div class="card mt-n8 mx-auto" style="max-width: 90%;">
                    <div class="card-header p-0 position-relative mx-3"></div>
                    <div class="card-body">
                        <div class="row">
                            <!-- <div class=" gap-3 text-align-center"> -->
                            <div class="col-md-1">
                                <img src="{{ asset($appointment->patient->user->profile_picture ? 'portal/assets/upload/profile-images/' . $appointment->patient->user->profile_picture : 'portal/assets/images/user.png') }}"
                                    class="w-100 img-fluid border-radius-lg" alt="Header Image" />
                            </div>
                            <div class="col-md-4">
                                <div class="my-auto">
                                    <h6 class="mb-0">{{ $appointment?->patient?->user?->first_name }}
                                        {{ $appointment?->patient?->user?->last_name }} <b class="text-danger"></b></h6>
                                    <p class="text-sm font-weight-normal mb-0">{{ $appointment?->type }}</p>
                                    <p class="text-sm font-weight-normal">
                                        {{ \Carbon\Carbon::parse($appointment->date)->format('d/m/Y') }} <small
                                            class="mx-2">{{ \Carbon\Carbon::parse($appointment->time)->format('h:i A') }}</small>
                                    </p>
                                </div>
                            </div>

                            <!-- </div> -->
                        </div>
                        <h5 class="mt-3">Patient's Summary</h5>
                        <hr class="horizontal  my-3 " style="border-bottom: 2px solid #22C7B8;" />
                        @if ($appointment?->prescriptions->isNotEmpty())
                            <h5 class="mt-3">Treatment Details :</h5>
                            <hr class="horizontal my-3" style="border-bottom: 2px solid #22C7B8;" />
                            @foreach ($appointment->prescriptions as $prescription)
                                <div class="row d-flex justify-content-between">
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-bold text-dark">Medicine Name</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-normal">{{ $prescription->medicine_name }}</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-bold text-dark">Medicine Type:</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-normal">{{ $prescription->medicine_type }}</p>
                                    </div>
                                </div>
                                <div class="row d-flex justify-content-between">
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-bold text-dark">Dosage</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-normal">{{ $prescription->dosage }}</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-bold text-dark">Length of Treatment:</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-normal">{{ $prescription->length_treatment }}</p>
                                    </div>
                                </div>
                                <div class="row d-flex justify-content-between">
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-bold text-dark">Warning</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-normal">{{ $prescription->warning }}</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-bold text-dark">Description:</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-normal">{{ $prescription->description }}</p>
                                    </div>
                                </div>
                                <hr class="horizontal my-3" style="border-bottom: 1px solid #ccc;" />
                            @endforeach
                        @endif

                        @if ($appointment->vitals->isNotEmpty())
                            <h5 class="mt-3">Vital Details :</h5>
                            <hr class="horizontal my-3" style="border-bottom: 2px solid #22C7B8;" />

                            <div class="row d-flex justify-content-between mb-2">
                                @foreach ($appointment->vitals as $vital)
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-bold text-dark">{{ $vital->name }}:</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-normal">{{ $vital->value }}</p>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        @if ($appointment->symptoms->isNotEmpty())
                            <h5 class="mt-3">Symptoms:</h5>
                            <hr class="horizontal my-3" style="border-bottom: 2px solid #22C7B8;" />

                            <div class="row">
                                @foreach ($appointment->symptoms as $symptom)
                                    <div class="col-md-2">
                                        <div class="input-group input-group-outline mb-3">
                                            <input type="text" class="form-control" value="{{ $symptom->symptom }}"
                                                readonly>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        @if (!empty($appointment->reasons?->reasons))
                            <h5 class="mt-3">Reasons :</h5>
                            <hr class="horizontal my-3" style="border-bottom: 2px solid #22C7B8;" />

                            <div class="row mt-2">
                                <div class="col-md-12">
                                    <p class="text-sm font-weight-normal">
                                        {{ $appointment->reasons->reasons }}
                                    </p>
                                </div>
                            </div>
                        @endif

                        @if (!empty($appointment->diagnosis?->diagnosis))
                            <h5 class="mt-3">Diagnoses :</h5>
                            <hr class="horizontal my-3" style="border-bottom: 2px solid #22C7B8;" />

                            <div class="row">
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Title:</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">Diagnosis</p> {{-- You can change or make this dynamic if needed --}}
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Instructions:</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">Please follow prescribed treatment</p>
                                    {{-- Optional static content --}}
                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Diagnoses:</p>
                                </div>
                                <div class="col-md-12">
                                    <p class="text-sm font-weight-normal">
                                        {{ $appointment->diagnosis->diagnosis }}
                                    </p>
                                </div>
                            </div>
                        @endif

                        @if (!empty($appointment->notes?->notes))
                            <h5 class="mt-3">Doctor's Notes :</h5>
                            <hr class="horizontal my-3" style="border-bottom: 2px solid #22C7B8;" />

                            <div class="row mt-2">
                                <div class="col-md-12">
                                    <p class="text-sm font-weight-normal">
                                        {{ $appointment->notes->notes }}
                                    </p>
                                </div>
                            </div>
                        @endif

                    </div>
                </div>
                @if (!empty($appointment->pharmacyPrescription?->pharmacy))
                    <div class="card mt-5 mx-auto" style="max-width: 90%;">
                        <div class="card-header p-0 position-relative mx-3"></div>
                        <div class="card-body">
                            <h5 class="mt-3">Patient's Summary</h5>
                            <hr class="horizontal  my-3 " style="border-bottom: 2px solid #22C7B8;" />

                            <h5 class="mt-3">Pharmacist Details :</h5>
                            <div class="row d-flex justify-content-between">
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Pharmacy Name:</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">
                                        {{ $appointment->pharmacyPrescription->pharmacy->user->first_name . ' ' . $appointment->pharmacyPrescription->pharmacy->user->last_name ?? 'N/A' }}
                                    </p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Pharmacist:</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">
                                        {{ $appointment->pharmacyPrescription->pharmacy->user->first_name . ' ' . $appointment->pharmacyPrescription->pharmacy->user->last_name ?? 'N/A' }}
                                    </p>
                                </div>
                            </div>

                            <div class="row d-flex justify-content-between mt-2">
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Pharmacist Email:</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">
                                        {{ $appointment->pharmacyPrescription->pharmacy->user->email ?? 'N/A' }}
                                    </p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-bold text-dark">Contact #:</p>
                                </div>
                                <div class="col-md-3">
                                    <p class="text-sm font-weight-normal">
                                        {{ $appointment->pharmacyPrescription->pharmacy->phone_number ?? 'N/A' }}
                                    </p>
                                </div>
                            </div>

                        </div>
                    </div>
                @endif

                <div class="card mt-5 mx-auto" style="max-width: 90%;">
                    <div class="card-header p-0 position-relative mx-3"></div>
                    <div class="card-body">

                        @if ($appointment->labTests->isNotEmpty())
                            <h5 class="mt-3">Laboratory</h5>
                            <hr class="horizontal  my-3 " style="border-bottom: 2px solid #22C7B8;" />


                            @foreach ($appointment->labTests as $test)
                                <div class="row d-flex justify-content-between">
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-bold text-dark">Test Name :</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-normal">{{ $test->test_name }}</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-bold text-dark">Test Type :</p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="text-sm font-weight-normal">
                                            {{-- Assuming you have a relationship or helper to get the name from test_type_id --}}
                                            {{ $test->test_type_id ?? 'N/A' }}
                                        </p>
                                    </div>

                                    <div class="col-md-3 mt-2">
                                        <p class="text-sm font-weight-bold text-dark">Instructions :</p>
                                    </div>
                                    <div class="col-md-9 mt-2">
                                        <p class="text-sm font-weight-normal">{{ $test->instructions }}</p>
                                    </div>
                                </div>

                                <div class="row d-flex justify-content-between mt-2">
                                    <div class="col-md-12">
                                        <p class="text-sm font-weight-bold text-dark">Notes :</p>
                                    </div>
                                    <div class="col-md-7">
                                        <p class="text-sm font-weight-normal">{{ $test->notes }}</p>
                                    </div>
                                </div>

                                <hr class="horizontal my-3" style="border-bottom: 1px solid #ccc;" />
                            @endforeach
                        @endif


                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
@endsection
