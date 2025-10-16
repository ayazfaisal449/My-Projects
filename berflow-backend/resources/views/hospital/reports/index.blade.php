@extends('layouts.portal.master')
@section('title')
    Reports
@endsection
@section('type')
    Doctor
@endsection
@section('style')
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div><img src="{{ asset('portal/assets/img/Reports gray.png') }}" class="mx-1 " /></div>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">/
                Report
            </li>
        </ol>
        <h6>Report</h6>

    </nav>
@endsection
@section('content')
    <div class="container-fluid py-4">
        <div class="card mb-5  p-5">
            <h5>Reports</h5>
            <div class=" mt-3 p-3 border-radius-lg" style="border: 1px solid #DBDBDD;">
                <!-- <div class="row gap-2">
                                                            <div class="col-md-3">
                                                                <label class="form-label">Report Type</label>
                                                                <select class="form-control py-2" name="choices-program" id="choices-program">
                                                                    <option value="none" selected>Select Report Type</option>
                                                                    <option value="not-started">Patients</option>
                                                                    <option value="completed">Precriptions</option>
                                                                    <option value="in-progress">Appointments</option>
                                                                    <option value="Test Reports">Test Reports</option>
                                                                    <option value="Billing">Billing</option>
                                                                  </select>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <label class="form-label">Start Date</label>
                                                                <input class="form-control datetimepicker" type="text"
                                                                    placeholder="Please select start date" data-input>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <label class="form-label">End Date</label>
                                                                <input class="form-control datetimepicker" type="text" placeholder="Please select end date"
                                                                    data-input>
                                                            </div>

                                                            <div class="row" id="additionalInputs" style="display: none;">
                                                                <div class="d-flex gap-3">
                                                                <div class="col-3">
                                                                    <label class="form-label">Doctors</label>
                                                                    <select class="form-control" name="choices-sizes" id="choices-sizes">
                                                                        <option value="Choice 1" selected="">Select Doctors</option>
                                                                        <option value="Choice 2">Dr. Louisa Roberts</option>
                                                                        <option value="Choice 3">Dr. Kathy Collins</option>
                                                                        <option value="Choice 4">Dr. Johnny Watkins</option>
                                                                        <option value="Choice 5">Dr. Jessica Miller</option>
                                                                    </select>
                                                                </div>
                                                                <div class="col-3">
                                                                    <label class="form-label">Appointment Type</label>
                                                                    <select class="form-control" name="choices-appointment" id="choices-appointment">
                                                                        <option value="Choice 1" selected="">Select Appointment Type</option>
                                                                        <option value="Choice 2">Audio Call Appointment</option>
                                                                        <option value="Choice 3">Video Call Appointment</option>
                                                                        <option value="Choice 4">Physical Appointment</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            </div>

                                                        </div> -->
                <form method="POST" action="{{ route('hospital.reports.index') }}">
                    @csrf
                    <div class="row mt-3">
                        <div class="col-md-4">
                            <label class="form-label">Report Type</label>
                            <div class="form-group mb-0  w-100 w-md-auto" style="min-width: 90px;">
                                <select class="form-select" name="type" required
                                    onchange="this.classList.remove('placeholder')" id="report-dropdown">
                                    <option value="" disabled selected>Select Report Type</option>
                                    <option value="patients">Patients</option>
                                    <option value="prescription">Prescriptions</option>
                                    <option value="appointments">Appointments</option>
                                    <option value="test-reports">Test Reports</option>
                                    <option value="billing">Billing</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Start Date</label>
                            <input class="form-control datetimepicker" name="start_date" type="date"
                                placeholder="Please select start date" data-input>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">End Date</label>
                            <input class="form-control datetimepicker" name="end_date" type="date"
                                placeholder="Please select end date" data-input>
                        </div>
                    </div>

                    <!-- Appointments Inputs -->
                    <div class="row mt-3" id="appointmentsInputs" style="display: none;">
                        <div class="d-flex gap-3">
                            <div class="col-md-4">
                                <label class="form-label">Doctors</label>
                                <select class="form-control" name="doctor_id" id="doctor_id">
                                    @foreach ($user->hospital?->doctors as $user)
                                        <option value="{{ $user->doctor->id }}">
                                            {{ $user->first_name . ' ' . $user->last_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Appointment Type</label>
                                <select class="form-control" name="appointment-type" id="appointment-type">
                                    <option value="" selected="">Select Appointment Type</option>
                                    <option value="Audio Call">Audio Call Appointment</option>
                                    <option value="Video Call">Video Call Appointment</option>
                                    <option value="Physical">Physical Appointment</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Test Reports Inputs -->
                    <div class="row mt-3" id="testReportsInputs" style="display: none;">
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label">Test Type</label>
                                <select class="form-control" id="test-type" name="test_type">
                                    <option value="" {{ old('test_type') ? '' : 'selected' }}>Select Test Type
                                    </option>
                                    <option value="1" {{ old('test_type') == '1' ? 'selected' : '' }}>Blood Test
                                    </option>
                                    <option value="2" {{ old('test_type') == '2' ? 'selected' : '' }}>Urine Test
                                    </option>
                                    <option value="3" {{ old('test_type') == '3' ? 'selected' : '' }}>X-Ray</option>
                                    <option value="4" {{ old('test_type') == '4' ? 'selected' : '' }}>MRI</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Test Name</label>
                                <input type="text" class="form-control" name="" id="test-name"
                                    placeholder="Enter Test Name" />
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end my-4">
                        <button type="submit" class="btn btn-info "> GENERATE</button>

                    </div>
                </form>
            </div>
        @endsection
        @section('script')
            <script>
                document.getElementById('report-dropdown').addEventListener('change', function() {
                    const selectedValue = this.value;

                    // Get all input sections
                    const appointmentsInputs = document.getElementById('appointmentsInputs');
                    const testReportsInputs = document.getElementById('testReportsInputs');

                    // Hide all sections by default
                    appointmentsInputs.style.display = 'none';
                    testReportsInputs.style.display = 'none';

                    // Show the corresponding inputs based on the selected value
                    if (selectedValue === 'appointments') {
                        appointmentsInputs.style.display = 'block'; // Show Appointments inputs
                    } else if (selectedValue === 'test-reports') {
                        testReportsInputs.style.display = 'block'; // Show Test Reports inputs
                    }
                });

                document.getElementById('choices-program').addEventListener('change', function() {
                    const selectedValue = this.value;
                    const additionalInputs = document.getElementById('additionalInputs');

                    // Show the inputs only if "Completed" is selected
                    if (selectedValue === 'completed' || selectedValue === 'in-progress' || selectedValue ===
                        'not-started') {
                        additionalInputs.style.display = 'block'; // Show additional inputs
                    } else {
                        additionalInputs.style.display = 'none'; // Hide the inputs for other selections
                    }
                });
            </script>
        @endsection
