@extends('layouts.portal.master')
@section('title')
    Lab Prescription
@endsection
@section('type')
    Doctor
@endsection
@section('style')
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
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
            <div><img src="{{ asset('portal/assets/img/Labs gray.png') }}" class="mx-1 " /></div>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">/
                Labs
            </li>
        </ol>
        <h6>Labs</h6>

    </nav>
@endsection
@section('content')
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

    <div class="container-fluid py-2">
        <div class="card p-3">
            <div class="row d-flex justify-content-center">
                <div class="card p-3 col-md-10  m-4" style="box-shadow: #0F4593;">

                    <div class="d-flex justify-content-between flex-wrap">
                        <img src="{{ asset('portal/assets/img/sidebar logo.png') }}" class=" img-fluid"
                            style="width: 13%;" />
                        <p>{{ \Carbon\Carbon::now()->format('d/m/Y') }}</p>
                    </div>
                    <p>ID : RB12345</p>
                    <h5 class="text-center " style="color: #0F4593;">TEST REPORT</h5>
                    <div class="row mt-2">
                        <div class="row ">
                            <div class="col-md-3">
                                <p class="text-sm font-weight-bold text-dark">Test Name :</p>
                            </div>
                            <div class="col-md-3">
                                <p class="text-sm font-weight-normal">{{ $appointmentLabTests->test_name ?? '' }}</p>
                            </div>
                            <div class="col-md-3">
                                <p class="text-sm font-weight-bold text-dark">Shared Report : </p>
                            </div>
                            <div class="col-md-3">
                                <p class="text-sm font-weight-normal">{{ $report->shared_date ?? '' }}</p>
                            </div>
                            <div class="col-md-3">
                                <p class="text-sm font-weight-bold text-dark">Test Type :</p>
                            </div>
                            <div class="col-md-3">
                                @php
                                $typeLabel = match($appointmentLabTests->test_type_id) {
                                    1 => 'Blood Test',
                                    2 => 'Urine Test',
                                    3 => 'X-Ray',
                                    4 => 'MRI',
                                    default => '',
                                };
                                @endphp

                                <p class="text-sm font-weight-normal">{{ $typeLabel }}</p>
                            </div>
                            @if ($report->status == 'Completed')
                                <div class="col-md-3">
                                <span class="badge badge-success badge-lg">COMPLETED</span>
                            </div>
                            @endif


                        </div>
                        <hr class="horizontal dark my-5" />

                        <div class="row">
                            <div class="col-md-3">
                                <p class="text-sm font-weight-bold text-dark">Instructions :</p>
                            </div>
                            <div class="col-md-12">
                                <p class="text-sm font-weight-normal">{{ $appointmentLabTests->instructions ?? ''}}</p>
                            </div>
                        </div>

                            @if (isset($report->status) && $report->status == 'Completed')
                                <hr class="horizontal dark my-5" />

                                <p class="text-sm font-weight-bold text-dark">Report : </p>
                                <div class="d-flex justify-content-start gap-3">
                                    <div>

                                        <form id="downloadForm" action="{{ route('doctor.labs.report.download', $report->attachments) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-info">DOWNLOAD REPORT</button>
                                        </form>


                                    </div>
                                    <div>
                                        {{-- <a href="#" class="btn btn-outline-info "> VIEW REPORT</a> --}}

                                        <a href="{{ asset('portal/assets/upload/reports-files/lab_reports/' . $report->attachments) }}"
                                            class="btn btn-info"
                                            target="_blank"
                                            >
                                            VIEW REPORT
                                        </a>
                                    </div>
                                </div>
                            @else
                                <hr class="horizontal dark my-5"/>

                                <p class="text-sm font-weight-bold text-dark">Upload Report : </p>
                                @if (auth()->user()->type == 'Lab')
                                <form method="post" action="{{ route('lab.attachment.save') }}" enctype="multipart/form-data">
                                    @csrf
                                @else
                                <form method="post" action="{{ route('doctor.labs.attachment.save') }}" enctype="multipart/form-data">
                                    @csrf
                                @endif
                                    <input type="hidden" name="appointment_id" value="{{ $appointmentLabTests->appointment_id }}" class="d-none">
                                    <input type="hidden" name="appointment_lab_test_id" value="{{ $appointmentLabTests->id }}" class="d-none">
                                    <input type="hidden" name="test_name" value="{{ $appointmentLabTests->test_name }}" class="d-none">
                                    <input type="hidden" name="type" value="{{ $appointmentLabTests->test_type_id }}" class="d-none">
                                    <div class="input-group input-group-outline mb-3">
                                        <label class="btn d-flex mb-0 btn-sm my-auto"
                                            style="background-color: #E1E7E7;color: blue;">
                                            <span class="material-icons">
                                                cloud_upload
                                            </span>
                                            <p class="mb-0" style="color: blue;">Upload file</p>
                                            <input type="file" name="attachment" class="d-none @error('attachment') is-invalid @enderror" onchange="this.form.submit()">



                                            @error('attachment')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror

                                        </label>
                                    </div>



                                    <label for="attachment">Attachment (Image or PDF)</label>

                                </div>
                                </form>
                            @endif

                    </div>

                </div>
            </div>
        </div>

    </div>
@endsection

@section('script')

    <script>
    document.getElementById('downloadForm').addEventListener('submit', function (e) {
        e.preventDefault();

        fetch(this.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
            }
        })
        .then(response => response.blob())
        .then(blob => {
            const fileURL = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = fileURL;
            a.download = '{{ $report->attachments }}';
            a.click();

            window.location.href = window.location.href;
        })
        .catch(error => {
            alert('Download failed.');
        });
    });
</script>

@endsection
