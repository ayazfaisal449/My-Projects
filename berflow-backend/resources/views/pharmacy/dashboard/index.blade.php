@extends('layouts.portal.master')
@section('title')
    Dashboard
@endsection
@section('type')
    Pharmacy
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
            height: 150px;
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

        .bg-info {
            background-color: #140f4b !important;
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

        .custom-background {
            background-image: url('{{ asset('portal/assets/img/header-img.png') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            width: 100%;
            height: 150px;
            border-radius: 16px;
        }

        @media (max-width: 768px) {
            .custom-background {
                height: 250px;
            }
        }
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div>
                <img src="{{ asset('portal/assets/img/dashboard gray.png') }}" class="mx-1" />
            </div>
            <li class="breadcrumb-item text-dark mt-1 text-sl" aria-current="page">/
                Dashboard
            </li>
        </ol>
        <h6>Dashboard</h6>
    </nav>
@endsection
@section('content')
    <div class="container-fluid py-1">
        <div class="row">
            <div class="col-md-12 col-lg-12">
                <div class="mb-3 position-relative custom-background">
                    <div class="col-md-8 p-2 m-4">
                        <div class="container-fluid mt-3">
                            <h3 class="text-white opacity-9 font-weight-normal">
                                Welcome to Berflow, here is some daily inspiration.
                            </h3>
                            <p class="text-white opacity-6">
                                {{ $dailyQuote ?? '"Believe you can and you\'re halfway there." - Theodore Roosevelt' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Total Prescriptions -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-2 mb-4">
                <div class="card h-100">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-8">
                                <div class="numbers">
                                    <p class="text-dark text-sm mb-0 text-capitalize font-weight-bold opacity-7">
                                        Total Prescriptions
                                    </p>
                                    <h3 class="text-dark font-weight-bolder my-3">
                                        {{ $prescriptionCount }}
                                    </h3>
                                </div>
                            </div>
                            <div class="col-4 d-flex align-items-center justify-content-center">
                                <div
                                    class="icon icon-shape bg-info shadow text-center border-radius-md d-flex justify-content-center align-items-center">
                                    <img src="{{ asset('portal/assets/img/Total Patients.png') }}" class="img-fluid">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Affiliated Hospitals -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-2 mb-4">
                <div class="card h-100">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-8">
                                <div class="numbers">
                                    <p class="text-dark text-sm mb-0 text-capitalize font-weight-bold opacity-7">
                                        Total Affiliated Hospitals
                                    </p>
                                    <h3 class="text-dark font-weight-bolder my-3">
                                        {{ $approvedHospitalsCount }}
                                    </h3>
                                </div>
                            </div>
                            <div class="col-4 d-flex align-items-center justify-content-center">
                                <div
                                    class="icon icon-shape bg-info shadow text-center border-radius-md d-flex justify-content-center align-items-center">
                                    <img src="{{ asset('portal/assets/img/hospital-white-com.png') }}" class="img-fluid">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Sites -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-2 mb-4">
                <div class="card h-100">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-8">
                                <div class="numbers">
                                    <p class="text-dark text-sm mb-0 text-capitalize font-weight-bold opacity-7">
                                        Total Pending Requests
                                    </p>
                                    <h3 class="text-dark font-weight-bolder my-3">
                                        {{ $pendingHospitalsCount }}
                                    </h3>
                                </div>
                            </div>
                            <div class="col-4 d-flex align-items-center justify-content-center">
                                <div
                                    class="icon icon-shape bg-info shadow text-center border-radius-md d-flex justify-content-center align-items-center">
                                    <img src="{{ asset('portal/assets/img/Page-1.png') }}" class="img-fluid">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chart Section -->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="d-lg-flex">
                                <div>
                                    <h6>Prescription</h6>
                                    <p id="prescriptionTrendText">Data for year {{ $currentYear }}</p>
                                </div>
                                <div class="ms-auto">
                                    <select id="yearDropdown" onchange="updateChart(this)"
                                        style="padding: 5px 10px; font-size: 16px; border-radius: 5px; cursor: pointer;">
                                        @for ($y = date('Y'); $y >= 2020; $y--)
                                            <option value="{{ $y }}"
                                                {{ $y == $currentYear ? 'selected' : '' }}>
                                                {{ $y }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="chart">
                            <canvas id="prescription-chart" class="chart-canvas" height="300"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
@section('script')
    <script>
        // Initialize chart with PHP data
        var ctx = document.getElementById("prescription-chart").getContext("2d");
        var gradientStroke = ctx.createLinearGradient(0, 230, 0, 50);
        gradientStroke.addColorStop(0.8, 'rgba(219, 227, 249)');
        gradientStroke.addColorStop(0.4, 'rgba(219, 227, 249)');
        gradientStroke.addColorStop(0.5, 'rgba(219, 227, 249)');

        var prescriptionChart = new Chart(ctx, {
            type: "line",
            data: {
                labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
                datasets: [{
                    label: "Prescriptions",
                    tension: 0.4,
                    borderWidth: 0,
                    pointRadius: 0,
                    borderColor: "#1F36C7",
                    borderWidth: 3,
                    backgroundColor: gradientStroke,
                    fill: true,
                    data: @json($monthlyPrescriptionData),
                    maxBarThickness: 6
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false,
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index',
                },
                scales: {
                    y: {
                        grid: {
                            drawBorder: false,
                            display: true,
                            drawOnChartArea: true,
                            drawTicks: false,
                            borderDash: [5, 5]
                        },
                        ticks: {
                            display: true,
                            padding: 10,
                            color: '#b2b9bf',
                            font: {
                                size: 11,
                                family: "Inter",
                                style: 'normal',
                                lineHeight: 2
                            },
                        }
                    },
                    x: {
                        grid: {
                            drawBorder: false,
                            display: false,
                            drawOnChartArea: false,
                            drawTicks: false,
                            borderDash: [5, 5]
                        },
                        ticks: {
                            display: true,
                            color: '#b2b9bf',
                            padding: 10,
                            font: {
                                size: 11,
                                family: "Inter",
                                style: 'normal',
                                lineHeight: 2
                            },
                        }
                    },
                },
            }
        });

        // Function to update chart when year changes
        function updateChart(select) {
            var year = select.value;

            fetch('/pharmacy/dashboard/yearly-data/' + year)
                .then(response => response.json())
                .then(data => {
                    // Update chart data
                    prescriptionChart.data.datasets[0].data = data.data;
                    prescriptionChart.update();

                    // Update trend text (you can modify this based on your logic)
                    document.getElementById('prescriptionTrendText').textContent =
                        `Data for year ${data.year}`;
                })
                .catch(error => console.error('Error:', error));
        }
    </script>
@endsection
