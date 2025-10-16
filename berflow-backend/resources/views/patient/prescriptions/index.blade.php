@extends('layouts.portal.master')
@section('title')
    Prescriptions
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
        <div class="row">
            <div class="col-12">
                <div class="card">

                    <div class="card-header pb-0">
                        <div class="d-lg-flex">
                            <div>
                                <h5 class="mb-0">Prescriptions</h5>

                            </div>
                            <div class="ms-auto my-auto mt-lg-0 mt-4">
                                <div class="ms-auto my-auto">
                                    <a href="{{ route('patient.prescription.create') }}" class="btn btn-outline-info ">NEW
                                        PRESCRIPTIONS<sup class="mx-2"><i class="fa fa-circle text-danger text-xxl"
                                                aria-hidden="true"></i></sup></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body px-0 pb-0">
                        <div class="table-responsive">
                            <table class="table table-flush" id="products-list">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-dark opacity-9">ID</th>
                                        <th class="text-dark opacity-9">DATE</th>
                                        <th class="text-dark opacity-9">DOCTOR</th>
                                        <th class="text-dark opacity-9">PHARMACY</th>
                                        <th class="text-dark opacity-9">LOCATION</th>
                                        <th class="text-dark opacity-9">ACTION</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($user->patient->appointments as $index => $appointment)
                                        @if ($appointment->prescription)
                                            <tr>
                                                <td>
                                                    <h6 class=" my-auto">{{ $index+1 }}</h6>
                                                </td>
                                                <td>
                                                    <h6>{{ $appointment->date }}</h6>
                                                </td>
                                                <td class="text-sm">
                                                    {{ $appointment->doctor?->user?->first_name .' '. $appointment->doctor?->user?->last_name }}
                                                </td>
                                                <td class="text-sm">
                                                    <h6>{{ $appointment->prescription?->pharmacy?->user?->first_name .' '. $appointment->prescription?->pharmacy?->user?->last_name }}</h6>
                                                </td>
                                                <td class="text-sm">
                                                    {{ $appointment->prescription?->pharmacy?->your_location }}
                                                </td>
                                                <td class="">
                                                    <a href="{{ route('patient.prescription.view',$appointment->id) }}">
                                                        <i class="fas fa-eye text-secondary text-lg"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endif

                                    @endforeach

                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="" id="Divtwo" style="display: none;">
            <div class="card p-4">
                <h6 onclick="switchDocument()"><i class="fa fa-arrow-left" aria-hidden="true"></i> Test Details-<b
                        class="text-info">01</b></h6>
                <div class="p-3 border-radius-lg" style="border: 1px solid #E7E7E7;">
                    <h5 class="mt-3">Test Report</h5>
                    <hr class="horizontal  my-3 " style="border-bottom: 2px solid #22C7B8;" />
                    <div class="row mt-2">
                        <div class="row ">
                            <div class="col-md-3">
                                <p class="text-sm font-weight-bold text-dark">Test Name :</p>
                            </div>
                            <div class="col-md-3">
                                <p class="text-sm font-weight-normal">Lorem ipsum</p>
                            </div>
                            <div class="col-md-3">
                                <p class="text-sm font-weight-bold text-dark">Test Type :</p>
                            </div>
                            <div class="col-md-3">
                                <p class="text-sm font-weight-normal">Lorem ipsum</p>
                            </div>
                        </div>

                        <div class="row    my-2 ">
                            <div class="col-md-3">
                                <p class="text-sm font-weight-bold text-dark">Medicine Name :</p>
                            </div>
                            <div class="col-8">
                                <p class="text-sm font-weight-normal">Lorem ipsum is a dummy text and a dollar sit
                                    amet. Lore ipsum is just a dummy placeholder. Lorem Ipsum.</p>
                            </div>

                        </div>
                        <div class="row d-flex  justify-content-between">
                            <div class="col-12">
                                <p class="text-sm font-weight-bold text-dark">Notes :</p>
                            </div>
                            <div class="col-7">
                                <p class="text-sm font-weight-normal">Lorem ipsum is a dummy text and a dollar sit
                                    amet. Lore ipsum is just a dummy placeholder. Lorem Ipsum.Lorem ipsum is a dummy
                                    text and a dollar sit
                                    amet. Lore ipsum is just a dummy placeholder. Lorem Ipsum.</p>
                            </div>
                            <div class="col-12">
                                <p class="text-sm font-weight-bold text-dark">Attachments :</p>
                            </div>
                            <div class="row">
                                <div class="col-4">
                                    <p class="text-sm font-weight-normal">Document 01.pdf <i
                                            class="fa fa-download text-success ms-5" aria-hidden="true"></i></p>
                                </div>

                            </div>
                            <div class="row">
                                <div class="col-4">
                                    <p class="text-sm font-weight-normal">Document 02.pdf <i
                                            class="fa fa-download text-success ms-5" aria-hidden="true"></i></p>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    @endsection
    @section('script')
        <script>
            function switchDocument() {
                if (document.getElementById('Divone')) {

                    if (document.getElementById('Divone').style.display == 'none') {
                        document.getElementById('Divone').style.display = 'block';
                        document.getElementById('Divtwo').style.display = 'none';
                    } else {
                        document.getElementById('Divone').style.display = 'none';
                        document.getElementById('Divtwo').style.display = 'block';
                    }
                }
            }

            function switchEditDocument() {
                if (document.getElementById('divthree')) {

                    if (document.getElementById('divthree').style.display == 'none') {
                        document.getElementById('divthree').style.display = 'block';
                        document.getElementById('divfour').style.display = 'none';
                    } else {
                        document.getElementById('divthree').style.display = 'none';
                        document.getElementById('divfour').style.display = 'block';
                    }
                }
            }
        </script>
    @endsection
