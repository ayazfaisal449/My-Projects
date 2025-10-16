@extends('layouts.portal.master')
@section('title')
    Prescription
@endsection
@section('type')
    Patient
@endsection
@section('style')
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div><img src="{{ asset('portal/assets/img/Settings gray.png') }}" class="mx-1 " /></div>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">/
                Prescriptions
            </li>
        </ol>
        <h6>Prescriptions</h6>

    </nav>
@endsection
@section('content')
    <div class="container-fluid py-4">
        <div class="card p-4">
            <h6><a href="{{ route('patient.prescription.listing') }}"><i class="fa fa-arrow-left" aria-hidden="true"></i>
                    Prescription
                    ID .</a><b class="text-info">RB12345</b></h6>
            <div class="p-3 border-radius-lg" style="border: 1px solid #E7E7E7;">
                <h5 class="mt-3 text-info">Patient Details</h5>

                <div class="row mt-2">
                    <div class="row d-flex  justify-content-between">
                        <div class="col-md-3">
                            <p class="text-sm font-weight-bold text-dark">First Name</p>
                        </div>
                        <div class="col-md-3">
                            <p class="text-sm font-weight-normal">{{ $appointment->patient?->user?->first_name }}</p>
                        </div>
                        <div class="col-md-3">
                            <p class="text-sm font-weight-bold text-dark">Last Name</p>
                        </div>
                        <div class="col-md-3">
                            <p class="text-sm font-weight-normal">{{ $appointment->patient?->user?->last_name }}</p>
                        </div>
                    </div>

                    <div class="row d-flex   justify-content-between">
                        <div class="col-md-3">
                            <p class="text-sm font-weight-bold text-dark">Date of Birth</p>
                        </div>
                        <div class="col-md-3">
                            <p class="text-sm font-weight-normal">{{ $appointment->patient?->dob }}</p>
                        </div>
                        <div class="col-md-3">
                            <p class="text-sm font-weight-bold text-dark">Contact</p>
                        </div>
                        <div class="col-md-3">
                            <p class="text-sm font-weight-normal">{{ $appointment->patient?->contact }}</p>
                            <!-- <i class="fa fa-whatsapp text-lg text-success"
                                                                                                    aria-hidden="true"></i> -->
                        </div>
                    </div>

                </div>
                <hr class="horizontal  my-5 mx-5 " style="border-bottom: 2px solid #22C7B8;" />

                @foreach ($appointment->appointmentPrescriptions as $prescription)
                    <h5 class="mt-3 text-info">Treatment Details ~ <b class="text-dark">RB12345</b></h5>
                    <div class="row mt-2">
                        <div class="row ">
                            <div class="col-md-3">
                                <p class="text-sm font-weight-bold text-dark">Medicine Name</p>
                            </div>
                            <div class="col-md-3">
                                <p class="text-sm font-weight-normal">{{ $prescription?->medicine_name }}</p>
                            </div>
                            <div class="col-md-3">
                                <p class="text-sm font-weight-bold text-dark">Medicine Type</p>
                            </div>
                            <div class="col-md-3">
                                <p class="text-sm font-weight-normal">{{ $prescription?->type }}</p>
                            </div>
                        </div>
                        <div class="row ">
                            <div class="col-md-3">
                                <p class="text-sm font-weight-bold text-dark">Dosage</p>
                            </div>
                            <div class="col-md-3">
                                <p class="text-sm font-weight-normal">{{ $prescription?->dosage }}</p>
                            </div>
                            <div class="col-md-3">
                                <p class="text-sm font-weight-bold text-dark">Length of Treatment</p>
                            </div>
                            <div class="col-md-3">
                                <p class="text-sm font-weight-normal">{{ $prescription?->length_treatment }}</p>
                            </div>
                            <div class="col-md-3">
                                <p class="text-sm font-weight-bold text-dark">Warning</p>
                            </div>
                            <div class="col-md-3">
                                <p class="text-sm font-weight-normal">{{ $prescription?->warning }}</p>
                            </div>
                        </div>
                        <div class="row ">
                            <div class="col-12">
                                <p class="text-sm font-weight-bold text-dark">Notes</p>
                            </div>
                            <div class="col-9">
                                <p class="text-sm font-weight-normal">{{ $prescription?->description }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach





                <hr class="horizontal  my-5 mx-5 " style="border-bottom: 2px solid #22C7B8;" />
                <h5 class="mt-3 text-info">Pharmacist Detail</h5>
                <div class="row mt-2">
                    <div class="row ">
                        <div class="col-md-3">
                            <p class="text-sm font-weight-bold text-dark">Pharmacy Name: </p>
                        </div>
                        <div class="col-md-3">
                            <p class="text-sm font-weight-normal">{{ $appointment->pharmacyPrescription?->pharmacy?->user?->first_name .' '. $appointment->pharmacyPrescription?->pharmacy?->user?->last_name }}</p>
                        </div>
                        <div class="col-md-3">
                            <p class="text-sm font-weight-bold text-dark">Pharmacist :</p>
                        </div>
                        <div class="col-md-3">
                            <p class="text-sm font-weight-normal">{{ $appointment->pharmacyPrescription?->pharmacy?->user?->first_name .' '. $appointment->pharmacyPrescription?->pharmacy?->user?->last_name }}</p>
                        </div>
                    </div>
                    <div class="row ">
                        <div class="col-md-3">
                            <p class="text-sm font-weight-bold text-dark">Pharmacist Email: </p>
                        </div>
                        <div class="col-md-3">
                            <p class="text-sm font-weight-normal">{{ $appointment->pharmacyPrescription?->pharmacy?->user?->email }}</p>
                        </div>
                        <div class="col-md-3">
                            <p class="text-sm font-weight-bold text-dark">Contact #:</p>
                        </div>
                        <div class="col-md-3">
                            <p class="text-sm font-weight-normal">{{ $appointment->pharmacyPrescription?->pharmacy?->phone_number }}</p>
                        </div>

                    </div>
                    <div class="row ">
                        <div class="col-12">
                            <p class="text-sm font-weight-bold text-dark">Notes</p>
                        </div>
                        <div class="col-9">
                            <p class="text-sm font-weight-normal"> </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
@endsection
