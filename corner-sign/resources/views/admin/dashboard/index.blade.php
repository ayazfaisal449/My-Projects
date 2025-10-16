@extends('admin.layout.master')
@section('title')
    Dashboard
@endsection
@section('type')
    Super Admin
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
            <li class="breadcrumb-item text-sm text-dark font-weight-bold" aria-current="page">Home</li>
        </ol>
    </nav>
@endsection
@section('style')
    <style>
        /* Add pointer cursor for buttons */
        .clickable {
            cursor: pointer;
        }

        /* Highlight active button (optional) */
        .active {
            background-color: #f0f0f0;
            font-weight: bold;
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
            /* No background */
            display: flex;
            justify-content: flex-start;
            align-items: center;
            height: 100%;
            padding: 20px;
            z-index: 1;
        }

        .banner-content h4 {
            font-size: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
        }

        .financial-insights-active {
            border: 1px solid #2E5069;
            border-radius: 5px !important;
            color: #2E5069;
            margin: 0.8px !important;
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

        @media (min-width: 576px) {
            .col-sm-2 {
                flex: 0 0 auto;
                width: 20%;
            }
        }
    </style>
@endsection
@section('content')
    <div class="container-fluid py-4">
        <div class="row mx-0">
            <div class="col-12">
                <div class="banner-container position-relative mb-0">
                    <img src="{{ asset('portal/assets/img/Group 54114.png') }}" alt="pattern-lines"
                        class="banner-background w-100">
                    <div class="banner-content position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center">
                        <h3 class="text-white font-weight-normal">
                            <span class="ps-2">Corner Sign</span>{{-- Welcome to --}}
                            {{-- <img class="px-3" src="{{ asset('portal/assets/img/Group 52935.png') }}" style="width: 48% !important;" alt="Sign"/> --}}
                        </h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mx-0">
            <div class="mt-2 col-sm-2">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-8">
                                <div class="numbers">
                                    <p class="text-dark text-sm mb-0 text-capitalize font-weight-bold opacity-7">
                                        Total Orders</p>
                                    <h4 class="text-dark font-weight-bold my-3">
                                        {{ $dashboardInfo['total_orders'] ?? 0 }}
                                    </h4>
                                    <small class="text-dark text-xs mb-0 text-capitalize font-weight-bold opacity-7">
                                        <span class="text-danger text-sl">0%<i class="fa fa-arrow-down"
                                                aria-hidden="true"></i></span> then last year
                                    </small>
                                </div>
                            </div>
                            <div class="col-4 ms-auto my-auto px-0">
                                <div class="icon icon-shape  bg-white shadow rounded-circle top-10 text-center   ">
                                    <img src="{{ asset('portal/assets/img/order.svg') }}"
                                        class="d-flex justify-content-center position-relative " alt="icon" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-2 col-sm-2">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-8">
                                <div class="numbers">
                                    <p class="text-dark text-sm mb-0 text-capitalize font-weight-bold opacity-7">
                                        Total Agents</p>
                                    <h4 class="text-dark font-weight-bold my-3">
                                        {{ $dashboardInfo['total_agents'] ?? 0 }}
                                    </h4>
                                    <small class="text-dark text-xs mb-0 text-capitalize font-weight-bold opacity-7">
                                        <span class="text-danger text-sl">0%<i class="fa fa-arrow-down"
                                                aria-hidden="true"></i></span> then last year
                                    </small>
                                </div>
                            </div>
                            <div class="col-4 ms-auto my-auto px-0">
                                <div class="icon icon-shape  bg-white shadow rounded-circle top-10 text-center   ">
                                    <img src="{{ asset('portal/assets/img/agent.svg') }}"
                                        class="d-flex justify-content-center position-relative " alt="icon" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-2 col-sm-2">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-8">
                                <div class="numbers">
                                    <p class="text-dark text-sm mb-0 text-capitalize font-weight-bold opacity-7">
                                        Total Drivers</p>
                                    <h4 class="text-dark font-weight-bold my-3">
                                        {{ $dashboardInfo['total_drivers'] ?? 0 }}
                                    </h4>
                                    <small class="text-dark text-xs mb-0 text-capitalize font-weight-bold opacity-7">
                                        <span class="text-danger text-sl">0%<i class="fa fa-arrow-down"
                                                aria-hidden="true"></i></span> then last year
                                    </small>
                                </div>
                            </div>
                            <div class="col-4 ms-auto my-auto px-0">
                                <div class="icon icon-shape  bg-white shadow rounded-circle top-10 text-center   ">
                                    <img src="{{ asset('portal/assets/img/driver.svg') }}"
                                        class="d-flex justify-content-center position-relative" alt="icon" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-2 col-sm-2">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-8">
                                <div class="numbers">
                                    <p class="text-dark text-sm mb-0 text-capitalize font-weight-bold opacity-7">
                                        Total Revenue</p>
                                    <h4 class="text-dark font-weight-bold my-3">
                                        ${{ $dashboardInfo['total_revenue'] ?? 0.0 }}
                                    </h4>
                                    <small class="text-dark text-xs mb-0 text-capitalize font-weight-bold opacity-7">
                                        <span class="text-danger text-sl">0%<i class="fa fa-arrow-down"
                                                aria-hidden="true"></i></span> then last year
                                    </small>
                                </div>
                            </div>
                            <div class="col-4 ms-auto my-auto px-0">
                                <div class="icon icon-shape  bg-white shadow rounded-circle top-10 text-center   ">
                                    <img src="{{ asset('portal/assets/img/revenue.svg') }}"
                                        class="d-flex justify-content-center position-relative" alt="icon" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-2 col-sm-2">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-8">
                                <div class="numbers">
                                    <p class="text-dark text-sm mb-0 text-capitalize font-weight-bold opacity-7">
                                        Net Profit</p>
                                    <h4 class="text-dark font-weight-bold my-3">
                                        ${{ $dashboardInfo['net_profit'] ?? 0.0 }}
                                    </h4>
                                    <small class="text-dark text-xs mb-0 text-capitalize font-weight-bold opacity-7">
                                        <span class="text-danger text-sl">0%<i class="fa fa-arrow-down"
                                                aria-hidden="true"></i></span> then last year
                                    </small>
                                </div>
                            </div>
                            <div class="col-4 ms-auto my-auto px-0">
                                <div class="icon icon-shape  bg-white shadow rounded-circle top-10 text-center   ">
                                    <img src="{{ asset('portal/assets/img/revenue.svg') }}"
                                        class="d-flex justify-content-center position-relative" alt="icon" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mt-3 mx-0">
            <div class="col-12">
                <div class="card ">
                    <div class="card-body p-3">
                        <div class="d-lg-flex">
                            <div>
                                <h5>Financial Insights</h5>
                                <div class="d-flex">
                                    <p class="text-sm"><i class="fa fa-circle text-primary text-xxs"
                                            style=" color: #B4C4CF !important;" aria-hidden="true"></i> Total Revenue
                                    </p>
                                    <p class="ms-5 text-sm"><i class="fa fa-circle text-primary text-xxs"
                                            style=" color: #2E5069 !important;" aria-hidden="true"></i> Net Profit
                                    </p>
                                </div>
                            </div>
                            <div class="ms-auto gap-2">
                                <div class="d-flex gap-1 rounded" style="border: 1px solid #b7b7b7;">
                                    <div>
                                        <div class="p-2 clickable financial-insights">
                                            Month
                                        </div>
                                    </div>
                                    <div>
                                        <div class="p-2 clickable financial-insights financial-insights-active">
                                            Year
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="chart">
                            <canvas id="chart-cons-week" class="chart-canvas" height="170"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{ asset('portal/assets/js/plugins/leaflet.js') }}"></script>
    <script src="{{ asset('portal/assets/js/plugins/nouislider.min.js') }}"></script>
    <script src="{{ asset('portal/assets/js/plugins/chartjs.min.js') }}"></script>
    {{-- <script>
        var ctx = document.getElementById("chart-cons-week").getContext("2d");
        //
        var gradientStroke1 = ctx.createLinearGradient(0, 230, 0, 50);

        gradientStroke1.addColorStop(1, 'rgba(243, 247, 248)');
        gradientStroke1.addColorStop(0.2, 'rgba(72,72,176,0.0)');
        gradientStroke1.addColorStop(0, 'rgba(203,12,159,0)'); //purple colors

        var gradientStroke2 = ctx.createLinearGradient(0, 230, 0, 50);

        gradientStroke2.addColorStop(1, 'rgba(20,23,39,0.2)');
        gradientStroke2.addColorStop(0.2, 'rgba(72,72,176,0.0)');
        gradientStroke2.addColorStop(0, 'rgba(20,23,39,0)'); //purple colors

        new Chart(ctx, {
            type: "bar",
            data: {
                labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Sep", "Oct", "Nov", "Dec"],

                datasets: [{
                        label: "Net Profit",
                        tension: 0.4,
                        borderWidth: 0,
                        borderRadius: 4,
                        borderSkipped: false,
                        backgroundColor: "#3A416F",
                        data: [150, 230, 380, 220, 420, 200, 70, 150, 230, 380, 220, 420],
                        maxBarThickness: 6
                    },
                    {
                        label: "Total Revenue",
                        tension: 0.4,
                        borderWidth: 0,
                        borderRadius: 4,
                        borderSkipped: false,
                        backgroundColor: "#B4C4CF",
                        data: [150, 230, 380, 220, 420, 200, 70, 150, 230, 380, 220, 420],
                        maxBarThickness: 6
                    }
                ],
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
                        },
                    },
                    x: {
                        grid: {
                            drawBorder: false,
                            display: false,
                            drawOnChartArea: false,
                            drawTicks: false
                        },
                        ticks: {
                            beginAtZero: true,
                            font: {
                                size: 12,
                                family: "Inter",
                                style: 'normal',
                            },
                            color: "#9ca2b7"
                        },
                    },
                    y: {
                        grid: {
                            drawBorder: false,
                            display: false,
                            drawOnChartArea: true,
                            drawTicks: false,
                            borderDash: [5, 5]
                        },
                        ticks: {
                            display: true,
                            padding: 10,
                            color: '#9ca2b7'
                        }
                    },
                    x: {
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
                            color: '#9ca2b7'
                        }
                    },
                },
            },
        });

        $(document).on('click', '.financial-insights', function(e) {
            $('.financial-insights').removeClass('financial-insights-active');
            $(this).addClass('financial-insights-active');
        });

        // Get the buttons and sections
        const monthButton = document.getElementById("month-button");
        const yearButton = document.getElementById("year-button");
        const graphSection = document.getElementById("graph-section");
        const yearSection = document.getElementById("year-section");

        // Add click event listeners
        monthButton.addEventListener("click", () => {
            // Show graph section and hide year section
            graphSection.style.display = "block";
            yearSection.style.display = "none";

            // Highlight the active button
            monthButton.classList.add("active");
            yearButton.classList.remove("active");
        });

        yearButton.addEventListener("click", () => {
            // Show year section and hide graph section
            yearSection.style.display = "block";
            graphSection.style.display = "none";

            // Highlight the active button
            yearButton.classList.add("active");
            monthButton.classList.remove("active");
        });
    </script> --}}
    <script>
        var ctx = document.getElementById("chart-cons-week").getContext("2d");

        // Get the actual monthly data from PHP controller
        var monthlyLabels = @json($dashboardInfo['monthly_labels'] ?? []);
        var monthlyRevenue = @json($dashboardInfo['monthly_revenue'] ?? []);
        var monthlyProfit = @json($dashboardInfo['monthly_profit'] ?? []);

        // Create gradient for the chart (maintaining your original style)
        var gradientStroke1 = ctx.createLinearGradient(0, 230, 0, 50);
        gradientStroke1.addColorStop(1, 'rgba(243, 247, 248)');
        gradientStroke1.addColorStop(0.2, 'rgba(72,72,176,0.0)');
        gradientStroke1.addColorStop(0, 'rgba(203,12,159,0)');

        var gradientStroke2 = ctx.createLinearGradient(0, 230, 0, 50);
        gradientStroke2.addColorStop(1, 'rgba(20,23,39,0.2)');
        gradientStroke2.addColorStop(0.2, 'rgba(72,72,176,0.0)');
        gradientStroke2.addColorStop(0, 'rgba(20,23,39,0)');

        new Chart(ctx, {
            type: "bar",
            data: {
                labels: monthlyLabels.length > 0 ? monthlyLabels : ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul",
                    "Sep", "Oct", "Nov", "Dec"
                ],
                datasets: [{
                        label: "Net Profit",
                        tension: 0.4,
                        borderWidth: 0,
                        borderRadius: 4,
                        borderSkipped: false,
                        backgroundColor: "#3A416F",
                        data: monthlyProfit.length > 0 ? monthlyProfit : [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                        maxBarThickness: 6
                    },
                    {
                        label: "Total Revenue",
                        tension: 0.4,
                        borderWidth: 0,
                        borderRadius: 4,
                        borderSkipped: false,
                        backgroundColor: "#B4C4CF",
                        data: monthlyRevenue.length > 0 ? monthlyRevenue : [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                        maxBarThickness: 6
                    }
                ],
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
                        },
                    },
                    x: {
                        grid: {
                            drawBorder: false,
                            display: false,
                            drawOnChartArea: false,
                            drawTicks: false
                        },
                        ticks: {
                            beginAtZero: true,
                            font: {
                                size: 12,
                                family: "Inter",
                                style: 'normal',
                            },
                            color: "#9ca2b7"
                        },
                    },
                    y: {
                        grid: {
                            drawBorder: false,
                            display: false,
                            drawOnChartArea: true,
                            drawTicks: false,
                            borderDash: [5, 5]
                        },
                        ticks: {
                            display: true,
                            padding: 10,
                            color: '#9ca2b7'
                        }
                    },
                    x: {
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
                            color: '#9ca2b7'
                        }
                    },
                },
            },
        });

        $(document).on('click', '.financial-insights', function(e) {
            $('.financial-insights').removeClass('financial-insights-active');
            $(this).addClass('financial-insights-active');
        });

        // Get the buttons and sections
        const monthButton = document.getElementById("month-button");
        const yearButton = document.getElementById("year-button");
        const graphSection = document.getElementById("graph-section");
        const yearSection = document.getElementById("year-section");

        // Add click event listeners
        monthButton.addEventListener("click", () => {
            // Show graph section and hide year section
            graphSection.style.display = "block";
            yearSection.style.display = "none";

            // Highlight the active button
            monthButton.classList.add("active");
            yearButton.classList.remove("active");
        });

        yearButton.addEventListener("click", () => {
            // Show year section and hide graph section
            yearSection.style.display = "block";
            graphSection.style.display = "none";

            // Highlight the active button
            yearButton.classList.add("active");
            monthButton.classList.remove("active");
        });
    </script>
@endsection
