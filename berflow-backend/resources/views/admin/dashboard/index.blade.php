@extends('layouts.portal.master')
@section('title')
    Dashboard
@endsection
@section('type')
    Super Admin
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
        <div class="row  ">
            <div class="col-md-12 col-lg-12">
                <div class="mb-3 position-relative custom-background">
                    <div class="col-md-8 p-2 m-4">
                        <div class="container-fluid mt-3">

                            <h3 class="text-white  opacity-9 font-weight-normal"> Welcome to Berflow, here
                                is some daily inspiration.</h3>
                            <p class="text-white   opacity-6">
                                {{ $dailyQuote ?? '“The best way to predict the future is to create it.” - Peter Drucker' }}
                            </p>

                        </div>

                    </div>
                </div>
            </div>

        </div>
        <div class="row ">

            <div class="col-12 col-sm-6 col-md-4 col-lg-2 mb-4">
                <div class="card h-100">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-8">
                                <div class="numbers">
                                    <p class="text-dark mb-0 text-capitalize font-weight-bold opacity-7">
                                        Total Owners </p>
                                    <h3 class="text-dark font-weight-bolder my-3">
                                        {{ $ownerCount ?? 0 }}
                                    </h3>
                                </div>
                            </div>
                            <div class="col-4 d-flex align-items-center justify-content-center">
                                <div
                                    class="icon icon-shape bg-info shadow text-center border-radius-md d-flex align-items-center justify-content-center">
                                    <img src="{{ asset('portal/assets/img/Total Patients.png') }}" class="img-fluid"
                                        alt="Company Icon">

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
                                        Total Hospitals
                                    </p>
                                    <h3 class="text-dark font-weight-bolder my-3">
                                        {{ $hospitalCount ?? 0 }} </h3>
                                </div>
                            </div>
                            <div class="col-4 d-flex align-items-center justify-content-center">
                                <div
                                    class="icon icon-shape bg-info shadow text-center border-radius-md d-flex align-items-center justify-content-center">
                                    <img src="{{ asset('portal/assets/img/hospital-white-com.png') }}" class="img-fluid"
                                        alt="Hospital White Icon">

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
                                        {{ $doctorCount ?? 0 }}
                                    </h3>
                                </div>
                            </div>
                            <div class="col-4 d-flex align-items-center justify-content-center">
                                <div
                                    class="icon icon-shape bg-info shadow text-center border-radius-md d-flex align-items-center justify-content-center">
                                    <img src="{{ asset('portal/assets/img/Doctors white.png') }}" class="img-fluid"
                                        alt="Doctors Icon">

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
                                        {{ $pharmacyCount ?? 0 }}
                                    </h3>
                                </div>
                            </div>
                            <div class="col-4 d-flex align-items-center justify-content-center">
                                <div
                                    class="icon icon-shape bg-info shadow text-center border-radius-md d-flex align-items-center justify-content-center">
                                    <img src="{{ asset('portal/assets/img/Total Pharmacies.png') }}" class="img-fluid"
                                        alt="Total Pharmacies">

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
                                        Total Laboraties
                                    </p>
                                    <h3 class="text-dark font-weight-bolder my-3">
                                        {{ $labCount ?? 0 }}
                                    </h3>
                                </div>
                            </div>
                            <div class="col-4 d-flex align-items-center justify-content-center">
                                <div
                                    class="icon icon-shape bg-info shadow text-center border-radius-md d-flex align-items-center justify-content-center">
                                    <img src="{{ asset('portal/assets/img/Labs white.png') }}" class="img-fluid"
                                        alt="Labs White">

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-8">
                <div class="card p-3 mt-3">
                    <div class="d-lg-flex">
                        <div>
                            <h5>Revenue Generated</h5>
                        </div>
                        <div class="ms-auto">
                            <select id="yearSelect" class="form-select" onchange="fetchRevenueData(this.value)">
                                @foreach (range(date('Y'), date('Y') - 5) as $year)
                                    <option value="{{ $year }}" {{ $year == date('Y') ? 'selected' : '' }}>
                                        {{ $year }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="card-body px-0 pt-5 pb-2" id="revenueContainer">
                        @foreach ($revenueData as $revenue)
                            <div class="d-lg-flex">
                                <div class="d-flex gap-3">
                                    <button type="button"
                                        class="btn btn-sm btn-icon-only btn-rounded p-3 mb-0 ms-2 btn-sm d-flex align-items-center justify-content-center ms-3
                    {{ $revenue['trend'] ? 'btn-outline-success' : 'btn-outline-danger' }}">
                                        <img src="{{ asset($revenue['trend'] ? 'portal/assets/img/up-trend-round-svgrepo-com.png' : 'portal/assets/img/up-trend-round-svgrepo-com-1.png') }}"
                                            alt="Trend Icon" />
                                    </button>
                                    <b class="text-dark opacity-8">{{ $revenue['month'] }}</b>
                                </div>
                                <div class="ms-auto">
                                    <b class="{{ $revenue['trend'] ? 'text-success' : 'text-danger' }}">
                                        {{ $revenue['trend'] ? '+' : '-' }}
                                        ${{ number_format(abs($revenue['amount']), 0) }}
                                    </b>
                                </div>
                            </div>
                            <hr class="horizontal my-4" style="border-bottom: 2px solid #D9D9D9;" />
                        @endforeach
                    </div>
                </div>

            </div>
            <div class="col-md-4">
                <div class="card p-3 mt-3">
                    <div class="card-header p-3 pb-0">
                        <h6>Subscription Plans</h6>
                    </div>
                    <div class="card-body p-3">
                        <div class="chart">
                            <canvas id="pie-chart" class="chart-canvas" height="190"></canvas>
                        </div>
                        @foreach ($packageData as $package)
                            <div class="d-flex justify-content-between">
                                <p><i class="fa fa-stop me-2" style="color: {{ $package['color'] }}"
                                        aria-hidden="true"></i>
                                    {{ $package['package'] }}
                                </p>
                                <p style="color: {{ $package['color'] }}">{{ $package['percentage'] }}%</p>
                            </div>
                            <hr class="horizontal my-3" style="border-bottom: 2px solid #D9D9D9;" />
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        // Pie chart with dynamic data
        var ctx4 = document.getElementById("pie-chart").getContext("2d");
        new Chart(ctx4, {
            type: "pie",
            data: {
                labels: @json(array_column($packageData, 'package')),
                datasets: [{
                    label: "Subscription Plans",
                    weight: 9,
                    cutout: 0,
                    tension: 0.9,
                    pointRadius: 2,
                    borderWidth: 2,
                    backgroundColor: @json(array_column($packageData, 'color')),
                    data: @json(array_column($packageData, 'percentage')),
                    fill: false
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false,
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `${context.label}: ${context.raw}%`;
                            }
                        }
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

        function fetchRevenueData(year) {
            fetch(`/admin/dashboard/revenue-data?year=${year}`)
                .then(response => response.json())
                .then(data => {
                    let html = '';
                    data.forEach(revenue => {
                        html += `
                    <div class="d-lg-flex">
                        <div class="d-flex gap-3">
                            <button type="button" class="btn btn-sm btn-icon-only btn-rounded p-3 mb-0 ms-2 btn-sm d-flex align-items-center justify-content-center ms-3
                                ${revenue.trend ? 'btn-outline-success' : 'btn-outline-danger'}">
                                <img src="${revenue.trend ?
                                    '{{ asset('portal/assets/img/up-trend-round-svgrepo-com.png') }}' :
                                    '{{ asset('portal/assets/img/up-trend-round-svgrepo-com-1.png') }}'}"
                                     alt="Trend Icon" />
                            </button>
                            <b class="text-dark opacity-8">${revenue.month}</b>
                        </div>
                        <div class="ms-auto">
                            <b class="${revenue.trend ? 'text-success' : 'text-danger'}">
                                ${revenue.trend ? '+' : '-'} $${Math.abs(revenue.amount).toLocaleString()}
                            </b>
                        </div>
                    </div>
                    <hr class="horizontal my-4" style="border-bottom: 2px solid #D9D9D9;" />`;
                    });
                    document.getElementById('revenueContainer').innerHTML = html;
                });
        }
    </script>
@endsection
