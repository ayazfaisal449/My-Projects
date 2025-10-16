@extends('layouts.portal.master')
@section('title')
    Dashboard
@endsection
@section('type')
    Owner
@endsection
@section('style')
    <style>
        .fc-event {
            border-radius: 30px !important;
            padding: 5px 10px;
            font-size: 14px;
            color: white;
            border: none;
        }

        .material-symbols-outlined {
            font-variation-settings:
                'FILL' 1,
                'wght' 700,
                'GRAD' 0,
                'opsz' 24
        }

        .banner-container {
            position: relative;
            border-radius: 21px;
            overflow: hidden;
            height: 150px;
        }

        .bg-info {
            background-color: #140f4b !important;
        }

        .banner-background {
            object-fit: cover;
            height: 100%;
        }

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

        @media (max-width: 768px) {
            .banner-container {
                height: 150px;
            }

            .banner-content h4 {
                font-size: 18px;
            }
        }

        .custom-background {
            background-image: url("{{ asset('portal/assets/img/header-img.png') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            width: 100%;
            height: 150px;
            border-radius: 16px;
        }

        @media (max-width: 768px) {
            .custom-background {
                height: 400px;
            }
        }

        .loading-overlay {
            display: none;
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.8);
            z-index: 999;
        }

        .loading-spinner {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div><img src="{{ asset('portal/assets/img/dashboard gray.png') }}" class="mx-1 " /></div>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">/
                Dashboard
            </li>
        </ol>
        <h6>Dashboard</h6>
    </nav>
@endsection
@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-md-12 col-lg-12">
                <div class="mb-3 position-relative custom-background">
                    <div class="col-md-8 p-2 m-4">
                        <div class="container-fluid mt-3">
                            <h3 class="text-white opacity-9 font-weight-normal">Welcome to Berflow, here
                                is some daily inspiration.</h3>
                            <p class="text-white opacity-6">
                                {{ $dailyQuote ?? '"The best way to predict the future is to create it." - Peter Drucker' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row">
            <div class="col-12 col-sm-6 col-md-4 col-lg-2 mb-4">
                <div class="card h-100">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-8">
                                <div class="numbers">
                                    <p class="text-dark text-sm mb-0 text-capitalize font-weight-bold opacity-7">
                                        Total Appointments
                                    </p>
                                    <h3 class="text-dark font-weight-bolder my-3">
                                        {{ $totalAppointments ?? 0 }}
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
            <div class="col-12 col-sm-6 col-md-4 col-lg-2 mb-4">
                <div class="card h-100">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-8">
                                <div class="numbers">
                                    <p class="text-dark text-sm mb-0 text-capitalize font-weight-bold opacity-7">
                                        Total Patients
                                    </p>
                                    <h3 class="text-dark font-weight-bolder my-3">
                                        {{ $totalPatients ?? 0 }}
                                    </h3>
                                </div>
                            </div>
                            <div class="col-4 d-flex align-items-center justify-content-center">
                                <div
                                    class="icon icon-shape bg-info shadow text-center border-radius-md d-flex justify-content-center align-items-center">
                                    <img src="{{ asset('portal/assets/img/Patients white.png') }}" class="img-fluid">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-4 col-lg-2 mb-4">
                <div class="card h-100">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-8">
                                <div class="numbers">
                                    <p class="text-dark text-sm mb-0 text-capitalize font-weight-bold opacity-7">
                                        Total Doctors
                                    </p>
                                    <h3 class="text-dark font-weight-bolder my-3">
                                        {{ $totalDoctors ?? 0 }}
                                    </h3>
                                </div>
                            </div>
                            <div class="col-4 d-flex align-items-center justify-content-center">
                                <div
                                    class="icon icon-shape bg-info shadow text-center border-radius-md d-flex justify-content-center align-items-center">
                                    <img src="{{ asset('portal/assets/img/Doctors white.png') }}" class="img-fluid">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-4 col-lg-2 mb-4">
                <div class="card h-100">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-8">
                                <div class="numbers">
                                    <p class="text-dark text-sm mb-0 text-capitalize font-weight-bold opacity-7">
                                        Total Pharmacies
                                    </p>
                                    <h3 class="text-dark font-weight-bolder my-3">
                                        {{ $totalPharmacies ?? 0 }}
                                    </h3>
                                </div>
                            </div>
                            <div class="col-4 d-flex align-items-center justify-content-center">
                                <div
                                    class="icon icon-shape bg-info shadow text-center border-radius-md d-flex justify-content-center align-items-center">
                                    <img src="{{ asset('portal/assets/img/Total Pharmacies.png') }}" class="img-fluid">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-4 col-lg-2 mb-4">
                <div class="card h-100">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-8">
                                <div class="numbers">
                                    <p class="text-dark text-sm mb-0 text-capitalize font-weight-bold opacity-7">
                                        Total Laboratories
                                    </p>
                                    <h3 class="text-dark font-weight-bolder my-3">
                                        {{ $totalLabs ?? 0 }}
                                    </h3>
                                </div>
                            </div>
                            <div class="col-4 d-flex align-items-center justify-content-center">
                                <div
                                    class="icon icon-shape bg-info shadow text-center border-radius-md d-flex justify-content-center align-items-center">
                                    <img src="{{ asset('portal/assets/img/Labs white.png') }}" class="img-fluid">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Appointments and Chart Section -->
        <div class="row">
            <div class="col-md-8">
                <div class="card p-3 mt-3 position-relative">
                    <div class="loading-overlay" id="appointmentsLoading">
                        <div class="loading-spinner">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <div>
                            <h5>Today's Appointments</h5>
                        </div>
                        <div class="ms-auto d-flex gap-2">
                            <select id="hospitalDropdown" class="form-select form-select-sm"
                                style="padding: 5px 10px; font-size: 14px; border-radius: 5px; cursor: pointer;">
                                <option value="all" selected>All Hospitals</option>
                                @foreach ($hospitals as $hospital)
                                    <option value="{{ $hospital->id }}">
                                        {{ $hospital->user?->first_name . ' ' . $hospital->user?->last_name }}</option>
                                @endforeach
                            </select>
                            <input type="date" id="dateFilter" class="form-control form-control-sm"
                                value="{{ now()->format('Y-m-d') }}" style="width: auto;">
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-flush" id="appointments-table">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-dark opacity-9">PATIENT NAME</th>
                                    <th class="text-dark opacity-9">APPOINTMENT TYPE</th>
                                    <th class="text-dark opacity-9">DATE</th>
                                    <th class="text-dark opacity-9">TIME</th>
                                    <th class="text-dark opacity-9">STATUS</th>
                                </tr>
                            </thead>
                            <tbody id="appointments-tbody">
                                @foreach ($todayAppointments as $appointment)
                                    <tr>
                                        <td>
                                            <div class="d-flex py-1">
                                                <div>
                                                    <img src="{{ $appointment->patient?->user?->getUserPic() ?? asset('portal/assets/img/team-3.jpg') }}"
                                                        class="avatar border-radius-lg me-3 avatar-sm"
                                                        alt="Patient Avatar">
                                                </div>
                                                <div class="d-flex flex-column justify-content-center">
                                                    <h6 class="text-dark text-secondary mb-0">
                                                        {{ $appointment->patient?->user?->first_name . ' ' . $appointment->patient?->user?->last_name ?? 'N/A' }}
                                                    </h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-sm">{{ $appointment->type ?? 'Physical' }}</td>
                                        <td class="text-sm">
                                            <h6>{{ $appointment->date ? \Carbon\Carbon::parse($appointment->date)->format('d/m/Y') : 'N/A' }}
                                            </h6>
                                        </td>
                                        <td class="text-sm">
                                            {{ $appointment->time ? \Carbon\Carbon::parse($appointment->time)->format('h:i A') : 'N/A' }}
                                        </td>
                                        <td class="text-sm">
                                            @php
                                                $status = $appointment->status ?? 'Pending';
                                                $badgeClass =
                                                    $status === 'Completed'
                                                        ? 'badge-success'
                                                        : ($status === 'Cancelled'
                                                            ? 'badge-danger'
                                                            : 'badge-info');
                                            @endphp
                                            <span
                                                class="badge {{ $badgeClass }} badge-lg">{{ strtoupper($status) }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div id="no-appointments" class="text-center py-4" style="display: none;">
                            <p class="text-muted">No appointments found for the selected criteria.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-3 mt-3">
                    <div class="card-header p-3 pb-0">
                        <h6>Overall Appointment Types</h6>
                        <small class="text-muted">Distribution across all appointments</small>
                    </div>
                    <div class="card-body p-3">
                        <div class="chart">
                            <canvas id="pie-chart" class="chart-canvas" height="280"></canvas>
                        </div>
                        <div class="d-flex justify-content-between" id="physical-stat">
                            <p><i class="fa fa-stop text-success me-2" aria-hidden="true"></i> Physical Appointment</p>
                            <p class="text-success">{{ $appointmentPercentages['Physical'] ?? 0 }}%</p>
                        </div>
                        <hr class="horizontal dark my-2" />
                        <div class="d-flex justify-content-between" id="audio-stat">
                            <p><i class="fa fa-stop text-dark me-2" aria-hidden="true"></i> Audio Call Appointment</p>
                            <p class="text-dark">{{ $appointmentPercentages['Audio Call'] ?? 0 }}%</p>
                        </div>
                        <hr class="horizontal dark my-2" />
                        <div class="d-flex justify-content-between" id="video-stat">
                            <p><i class="fa fa-stop text-info me-2" aria-hidden="true"></i> Video Call Appointment</p>
                            <p class="text-info">{{ $appointmentPercentages['Video Call'] ?? 0 }}%</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        let pieChart;

        // Initialize pie chart with static data (won't change with filtering)
        function initPieChart(data = [{{ $appointmentStats['Physical'] ?? 0 }},
            {{ $appointmentStats['Audio Call'] ?? 0 }}, {{ $appointmentStats['Video Call'] ?? 0 }}
        ]) {
            var ctx4 = document.getElementById("pie-chart").getContext("2d");

            if (pieChart) {
                pieChart.destroy();
            }

            pieChart = new Chart(ctx4, {
                type: "pie",
                data: {
                    labels: ['Physical', 'Audio Call', 'Video Call'],
                    datasets: [{
                        label: "Appointments",
                        weight: 9,
                        cutout: 0,
                        tension: 0.9,
                        pointRadius: 2,
                        borderWidth: 2,
                        backgroundColor: ['#22C7B8', '#071230', '#1F36C7'],
                        data: data,
                        fill: false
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
                                display: false,
                                drawOnChartArea: false,
                                drawTicks: false,
                            },
                            ticks: {
                                display: false
                            }
                        },
                        x: {
                            grid: {
                                drawBorder: false,
                                display: false,
                                drawOnChartArea: false,
                                drawTicks: false,
                            },
                            ticks: {
                                display: false,
                            }
                        },
                    },
                },
            });
        }

        // Function to format date for display
        function formatDateForDisplay(dateString) {
            const today = new Date();
            const selectedDate = new Date(dateString);

            // Reset time to compare dates only
            today.setHours(0, 0, 0, 0);
            selectedDate.setHours(0, 0, 0, 0);

            if (selectedDate.getTime() === today.getTime()) {
                return "Today's Appointments";
            } else {
                const options = {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                };
                return `Appointments for ${selectedDate.toLocaleDateString('en-US', options)}`;
            }
        }

        // Function to update the appointments title
        function updateAppointmentsTitle(date) {
            const titleElement = document.querySelector('.card h5');
            if (titleElement) {
                titleElement.textContent = formatDateForDisplay(date);
            }
        }

        // Initialize chart on page load
        $(document).ready(function() {
            initPieChart();

            // Filter appointments when hospital or date changes
            $('#hospitalDropdown, #dateFilter').on('change', function() {
                filterAppointments();
            });
        });

        function filterAppointments() {
            const hospitalId = $('#hospitalDropdown').val();
            const date = $('#dateFilter').val();

            // Update the title based on selected date
            updateAppointmentsTitle(date);

            // Show loading
            $('#appointmentsLoading').show();

            $.ajax({
                url: '{{ route('owner.dashboard.filter-appointments') }}',
                type: 'GET',
                data: {
                    hospital_id: hospitalId,
                    date: date
                },
                success: function(response) {
                    if (response.success) {
                        // Update appointments table only
                        updateAppointmentsTable(response.appointments);

                        // Don't update pie chart - it stays static showing overall stats
                        // The pie chart will always show overall appointment type distribution
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error filtering appointments:', error);
                    alert('Error loading appointments. Please try again.');
                },
                complete: function() {
                    // Hide loading
                    $('#appointmentsLoading').hide();
                }
            });
        }

        function updateAppointmentsTable(appointments) {
            const tbody = $('#appointments-tbody');
            const noAppointments = $('#no-appointments');

            if (appointments.length === 0) {
                tbody.empty();
                noAppointments.show();
                return;
            }

            noAppointments.hide();

            let html = '';
            appointments.forEach(function(appointment) {
                const badgeClass = appointment.status === 'Completed' ? 'badge-success' :
                    (appointment.status === 'Cancelled' ? 'badge-danger' : 'badge-info');

                html += `
            <tr>
                <td>
                    <div class="d-flex py-1">
                        <div>
                            <img src="${appointment.patient_avatar}"
                                class="avatar border-radius-lg me-3 avatar-sm" alt="Patient Avatar">
                        </div>
                        <div class="d-flex flex-column justify-content-center">
                            <h6 class="text-dark text-secondary mb-0">${appointment.patient_name}</h6>
                        </div>
                    </div>
                </td>
                <td class="text-sm">${appointment.appointment_type}</td>
                <td class="text-sm">
                    <h6>${appointment.appointment_date}</h6>
                </td>
                <td class="text-sm">${appointment.appointment_time}</td>
                <td class="text-sm">
                    <span class="badge ${badgeClass} badge-lg">${appointment.status.toUpperCase()}</span>
                </td>
            </tr>
        `;
            });

            tbody.html(html);
        }

        // Removed updateStatistics function since pie chart is now static
    </script>
@endsection
