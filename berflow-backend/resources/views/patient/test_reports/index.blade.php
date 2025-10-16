@extends('layouts.portal.master')
@section('title')
    Test Reports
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
                Test Report
            </li>
        </ol>
        <h6>Test Report</h6>

    </nav>
@endsection
@section('content')
    <div class="container-fluid py-4">
        <div class="row" id="Divone">
            <div class="col-md-12">
                <div class="card">
                    <!-- Card header -->
                    <div class="card-header pb-0">
                        <h5 class="mb-0">Test Reports</h5>
                    </div>
                    <div class="card-body px-0 pb-0">
                        <div class="table-responsive">
                            <table class="table table-flush" id="products-list">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-dark opacity-9">ID</th>
                                        <th class="text-dark opacity-9">TEST TYPE</th>
                                        <th class="text-dark opacity-9">TEST NAME</th>
                                        <th class="text-dark opacity-9">DOCTOR</th>
                                        <th class="text-dark opacity-9">LAB NAME</th>
                                        <th class="text-dark opacity-9">LOCATION</th>
                                        <th class="text-dark opacity-9">Status</th>
                                        <th class="text-dark opacity-9">ACTION</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($user->patient->appointments as $i => $app)

                                        {{-- @if ($app->labReport)
                                            <tr>
                                                <td>
                                                    <h6 class=" my-auto">{{ $i+1 }}</h6>
                                                </td>
                                                <td>
                                                    <h6>{{ $app->labReport?->type }}</h6>
                                                </td>
                                                <td class="text-sm">
                                                    <h6>{{ $app->labReport?->test_name }}</h6>
                                                </td>
                                                <td class="text-sm">{{ $app->doctor?->user?->first_name .' '. $app->doctor?->user?->last_name }}</td>
                                                <td class="text-sm">
                                                    <h6>{{ $app->labReport?->lab?->name }}</h6>
                                                </td>
                                                <td class="text-sm">
                                                    {{ $app->labReport?->lab?->location }}
                                                </td>
                                                <td class="">
                                                    <a href="#">
                                                        <i class="fas fa-eye text-secondary text-lg"
                                                        onclick="switchDocument(this)"
                                                        data-test="{{ $app->labReport?->test_name }}"
                                                        data-type="{{ $app->labReport?->type }}"
                                                        data-medicine="{{ $app->labReport?->medicine }}"
                                                        data-notes="{{ $app->labReport?->notes }}"
                                                        data-attachment="{{ $app->labReport?->getReport() }}">
                                                        </i>
                                                    </a>

                                                </td>
                                            </tr>
                                        @endif --}}
                                        @foreach ($app->labTests as $labTest)

                                            <tr>
                                                    <td>
                                                        <h6 class=" my-auto">{{ $i+1 }}</h6>
                                                    </td>
                                                    <td>
                                                        <h6>{{ $labTest?->test_type_id }}</h6>
                                                    </td>
                                                    <td class="text-sm">
                                                        <h6>{{ $labTest?->test_name }}</h6>
                                                    </td>
                                                    <td class="text-sm">{{ $app->doctor?->user?->first_name .' '. $app->doctor?->user?->last_name }}</td>
                                                    <td class="text-sm">
                                                        <h6>{{ $labTest->appointmentLabTestReport?->lab?->name }}</h6>
                                                    </td>
                                                    <td class="text-sm">
                                                        {{ $labTest->appointmentLabTestReport?->lab?->location }}
                                                    </td>
                                                    <td class="text-sm">
                                                        @php
                                                            $statusClasses = [
                                                                // 'Pending'     => 'badge-info',
                                                                'Completed'   => 'badge-success',
                                                            ];

                                                            $badgeClass = $statusClasses[$labTest->appointmentLabTestReport?->status] ?? 'badge-secondary';
                                                        @endphp

                                                        @if ($labTest->appointmentLabTestReport?->status == 'Completed')
                                                            <span class="badge {{ $badgeClass }} badge-lg mb-3">
                                                                {{ $labTest->appointmentLabTestReport?->status }}
                                                            </span>
                                                        @else
                                                            <span class="badge badge-danger badge-lg mb-3">
                                                                Pending
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td class="">
                                                        <a href="#">
                                                            <i class="fas fa-eye text-secondary text-lg"
                                                            onclick="switchDocument(this)"
                                                            data-test="{{ $labTest?->test_name }}"
                                                            data-type="{{ $labTest?->test_type_id }}"
                                                            {{-- data-medicine="{{ $app->labReport?->medicine }}" --}}
                                                            data-notes="{{ $labTest?->notes }}"
                                                            data-attachment="{{ $labTest->appointmentLabTestReport?->getReport() }}">

                                                            </i>
                                                        </a>

                                                    </td>
                                                </tr>
                                            @endforeach
                                    @endforeach
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row" id="Divtwo" style="display: none;">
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
                            <p class="text-sm font-weight-normal" id="testName">-</p>
                        </div>
                        <div class="col-md-3">
                            <p class="text-sm font-weight-bold text-dark">Test Type :</p>
                        </div>
                        <div class="col-md-3">
                            <p class="text-sm font-weight-normal" id="testType">-</p>
                        </div>
                    </div>

                    <div class="row    my-2 ">
                        <div class="col-md-3">
                            <p class="text-sm font-weight-bold text-dark">Medicine Name :</p>
                        </div>
                        <div class="col-md-8">
                            <p class="text-sm font-weight-normal" id="medicineName">-</p>
                        </div>

                    </div>
                    <div class="row d-flex  justify-content-between">
                        <div class="col-md-12">
                            <p class="text-sm font-weight-bold text-dark">Notes :</p>
                        </div>
                        <div class="col-md-7">
                            <p class="text-sm font-weight-normal" id="testNotes">-</p>
                        </div>
                        <div class="col-md-12">
                            <p class="text-sm font-weight-bold text-dark">Attachments :</p>
                        </div>
                        <div class="row">
                            <div class="col-md-4">

                                <p class="text-sm font-weight-normal" id="attachmentDoc">- <i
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
        {{-- <script>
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
        </script> --}}

        <script>
            function switchDocument(el = null) {
                const divOne = document.getElementById('Divone');
                const divTwo = document.getElementById('Divtwo');

                if (el) {
                    // Get data attributes
                    const test = el.dataset.test || '-';
                    const type = el.dataset.type || '-';
                    const medicine = el.dataset.medicine || '-';
                    const notes = el.dataset.notes || '-';
                    const attachment = el.dataset.attachment || null;

                    // Set content
                    document.getElementById('testName').innerText = test;
                    document.getElementById('testType').innerText = type;
                    document.getElementById('medicineName').innerText = medicine;
                    document.getElementById('testNotes').innerText = notes;

                    document.getElementById('attachmentDoc').innerHTML = attachment
                        ? `<a href="${attachment}" target="_blank">${attachment.split('/').pop()} <i class="fa fa-download text-success ms-2" aria-hidden="true"></i></a>`
                        : 'No document';
                }

                // Toggle views
                divOne.style.display = el ? 'none' : 'block';
                divTwo.style.display = el ? 'block' : 'none';
            }
        </script>
    @endsection
