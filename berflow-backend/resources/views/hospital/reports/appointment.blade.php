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
            <div class="d-flex justify-content-end">
                <button type="button" class="btn text-white" style="background-color: #22C7B8;" onclick="downloadPDF()">Download PDF</button>
            </div>
            <div class=" mt-3 p-3 border-radius-lg" style="border: 1px solid #DBDBDD;">

            @php
                $selectedType = old('type', $oldInput['type'] ?? '');
                $startDate = old('start_date', $oldInput['start_date'] ?? '');
                $endDate = old('end_date', $oldInput['end_date'] ?? '');
                $appointmentType = old('appointment-type', $oldInput['appointment-type'] ?? '');
                $testReportType = old('test_type', $oldInput['test_type'] ?? '');
                $testName = old('test_name', $oldInput['test_name'] ?? '');
                $doctorSelected = old('doctor_id', $oldInput['doctor_id'] ?? '');
            @endphp


            <form method="POST" action="{{ route('hospital.reports.index') }}">
                @csrf
                <div class="row mt-3">
                    <div class="col-md-4">
                        <label class="form-label">Report Type</label>
                        <select class="form-select" name="type" required id="report-dropdown">
                            <option value="" disabled {{ $selectedType == '' ? 'selected' : '' }}>Select Report Type</option>
                            <option value="patients" {{ $selectedType == 'patients' ? 'selected' : '' }}>Patients</option>
                            <option value="prescription" {{ $selectedType == 'prescription' ? 'selected' : '' }}>Prescriptions</option>
                            <option value="appointments" {{ $selectedType == 'appointments' ? 'selected' : '' }}>Appointments</option>
                            <option value="test-reports" {{ $selectedType == 'test-reports' ? 'selected' : '' }}>Test Reports</option>
                            <option value="billing" {{ $selectedType == 'billing' ? 'selected' : '' }}>Billing</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Start Date</label>
                        <input class="form-control datetimepicker" name="start_date" type="date" value="{{ $startDate }}" placeholder="Please select start date">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">End Date</label>
                        <input class="form-control datetimepicker" name="end_date" type="date" value="{{ $endDate }}" placeholder="Please select end date">
                    </div>
                </div>

                <!-- Appointments Inputs -->
               <div class="row mt-3" id="appointmentsInputs" style="{{ $selectedType == 'appointments' ? '' : 'display:none;' }}">
                    <div class="d-flex gap-3">
                        <div class="col-md-4">
                            <label class="form-label">Doctors</label>
                            <select class="form-control" name="doctor_id" id="doctor_id">
                                @foreach ($user->hospital?->doctors as $user)
                                    <option value="{{ $user->doctor->id }}"{{ $doctorSelected == 'doctor_id' ? 'selected' : '' }}> {{ $user->first_name .' '. $user->last_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Appointment Type</label>
                            <select class="form-control" name="appointment_type" id="appointment-type">
                                <option value="" {{ $appointmentType == '' ? 'selected' : '' }}>Select Appointment Type</option>
                                <option value="Audio Call" {{ $appointmentType == 'Audio Call' ? 'selected' : '' }}>Audio Call Appointment</option>
                                <option value="Video Call" {{ $appointmentType == 'Video Call' ? 'selected' : '' }}>Video Call Appointment</option>
                                <option value="Physical" {{ $appointmentType == 'Physical' ? 'selected' : '' }}>Physical Appointment</option>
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
                                <option value="" {{ old('test_type') ? '' : 'selected' }}>Select Test Type</option>
                                <option value="1" {{ $testReportType == '1' ? 'selected' : '' }}>Blood Test</option>
                                <option value="2" {{ $testReportType == '2' ? 'selected' : '' }}>Urine Test</option>
                                <option value="3" {{ $testReportType == '3' ? 'selected' : '' }}>X-Ray</option>
                                <option value="4" {{ $testReportType == '4' ? 'selected' : '' }}>MRI</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Test Name</label>
                            <input type="text" class="form-control" name="test_name" id="test-name" placeholder="Enter Test Name"
                                value="{{ $testName }}" />
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end my-4">
                    <button type="submit" class="btn btn-info">GENERATE</button>
                </div>
            </form>

            </div>


            <div class="card-body px-0 pb-0 my-0 py-0">
                        <div class="table-responsive">
                            <table class="table table-flush" id="products-list">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-dark opacity-9">ID</th>
                                        <th class="text-dark opacity-9">PATIENT NAME</th>
                                        <th class="text-dark opacity-9">CONTACT</th>
                                        <th class="text-dark opacity-9">EMAIL</th>
                                        <th class="text-dark opacity-9">GENDER</th>
                                        <th class="text-dark opacity-9">Total Appointments</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($appointmentsByPatient?->count() > 0)
                                        @foreach ($appointmentsByPatient as $patient)
                                            <tr>
                                                <td>
                                                    <h6 class=" my-auto">{{ $loop->iteration }}</h6>
                                                </td>
                                                <td>
                                                    <div class="d-flex  py-1">
                                                        <div>
                                                            <img src="{{ $patient['patient']->user?->profile_picture ? $patient->user?->getUserPic() : asset('portal/assets/images/user.png') }}"
                                                                class="avatar border-radius-lg me-3 avatar-sm"
                                                                alt="image">
                                                        </div>
                                                        <div class="d-flex flex-column justify-content-center">
                                                            <h6 class=" mb-0">{{ $patient['patient']->user?->first_name .' '. $patient['patient']->user?->last_name }}</h6>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-sm">{{ $patient['patient']->user?->contact }}</td>
                                                <td class="text-sm">{{ $patient['patient']->user?->email }}</td>
                                                <td class="text-sm">
                                                    <h6>{{ $patient['patient']->gender }}</h6>
                                                </td>
                                                <td class="text-sm text-center">
                                                    <h6>{{ $patient['appointment_count'] }}</h6>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="6" class="text-center">
                                                <h6 class="text-secondary">No patients found.</h6>
                                            </td>
                                        </tr>
                                    @endif


                                </tbody>

                            </table>
                        </div>
                    </div>
        </div>
        <div id="pdf-print-area" style="visibility: hidden;">
            <table class="table table-flush" id="products-list">
                <thead class="thead-light">
                    <tr>
                        <th>ID</th>
                        <th>PATIENT NAME</th>
                        <th>CONTACT</th>
                        <th>EMAIL</th>
                        <th>GENDER</th>
                        <th>Total Appointments</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($appointmentsByPatient?->count() > 0)
                        @foreach ($appointmentsByPatient as $patient)
                            <tr>
                                <td>
                                    {{ $loop->iteration }}
                                </td>
                                <td>
                                    <div class="d-flex  py-1">
                                        <div>
                                            <img src="{{ $patient['patient']->user?->profile_picture ? $patient->user?->getUserPic() : asset('portal/assets/images/user.png') }}"
                                                class="avatar border-radius-lg me-3 avatar-sm"
                                                alt="image">
                                        </div>
                                        <div class="d-flex flex-column justify-content-center">
                                            {{ $patient['patient']->user?->first_name .' '. $patient['patient']->user?->last_name }}
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $patient['patient']->user?->contact }}</td>
                                <td>{{ $patient['patient']->user?->email }}</td>
                                <td>
                                    <h6>{{ $patient['patient']->gender }}</h6>
                                </td>
                                <td class="text-center">
                                    <h6>{{ $patient['appointment_count'] }}</h6>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="6" class="text-center">
                                <h6 class="text-secondary">No patients found.</h6>
                            </td>
                        </tr>
                    @endif


                </tbody>

            </table>
        </div>
    @endsection
    @section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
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
        <script>
            function downloadPDF() {
                const element = document.getElementById('pdf-print-area');
                element.style.visibility = 'visible';

                const opt = {
                    margin:       0.2,
                    filename:     'appointment_report.pdf',
                    image:        { type: 'jpeg', quality: 0.98 },
                    html2canvas:  { scale: 3 }, // clearer text
                    jsPDF:        { unit: 'in', format: 'a4', orientation: 'landscape' }
                };

                html2pdf().set(opt).from(element).save().then(() => {
                    element.style.visibility = 'hidden';
                });
            }
        </script>
    @endsection
