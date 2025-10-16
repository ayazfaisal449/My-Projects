@extends('layouts.portal.master')
@section('title')
    Dashboard
@endsection
@section('type')
    Client
@endsection
@section('style')
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div><img src="{{ asset('portal/assets/images/grey-dashboard.png') }}" class="mx-1 " /></div>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">/
                Dashboard
            </li>
        </ol>
        <h6>Dashboard</h6>

    </nav>
@endsection
@section('content')
    <div class="container-fluid py-1">
        <div style="
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: space-between;
  background-image: url({{ asset('portal/assets/images/Rectangle.png') }});
  background-size: cover;
  background-repeat: no-repeat;
  border-radius: 20px;
  margin-bottom: 15px;
  padding: 0.6rem 2rem;
"
            class="responsive-container ">
            <!-- Text Content -->
            <div style="flex: 1; min-width: 260px;">
                <h6 style="font-size: 1.3rem; color: white; font-weight: 600;">
                    Welcome to QUICK CASH,
                </h6>
                <p style="color: white; max-width: 100%;">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore
                    et<br /><br />

                </p>
            </div>

            <!-- Image Content -->
            <div style="flex-shrink: 0; margin-top: 1rem;">
                <img src="{{ asset('portal/assets/images/Layer_x0020_1.png') }}" class="img-fluid layer-img"
                    style="max-height: 140px;margin-top: -43px;
          max-height: 172px;
          margin-bottom: -11px;" />
            </div>
        </div>

        <div class="row g-4  ">
            <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-3">
                <div class="card h-100 py-3 " style="box-shadow: 0px 20px 27px #0000000d">
                    <div class="card-body p-3 ">
                        <div class="row">
                            <div class="col-xl-2 col-md-2 me-md-4 mt-2">
                                <div
                                    class="icon icon-shape bg-warning shadow text-center align-items-center border-radius-md d-flex justify-content-center">
                                    <img src="{{ asset('portal/assets/images/document-icon.png') }}" class="text-center" />
                                </div>
                            </div>
                            <div class="col-8 col-sm-8 col-md-8 col-lg-8 col-xl-8 mt-2 ms-md-1 ">
                                <p class="text-sm text-capitalize font-weight-bold mb-0" style="font-size: 18px">
                                    Submitted Invoices
                                </p>
                                <div class="numbers">
                                    <h6 class="font-weight-bolder mb-0" style="font-size: 30px">
                                        {{ $invoicesCount ?? 0 }}

                                    </h6>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-3">
                <div class="card h-100 py-3" style="box-shadow: 0px 20px 27px #0000000d">
                    <div class="card-body p-3 ">
                        <div class="row">
                            <div class="col-xl-2 col-md-2 me-md-4 mt-2">
                                <div
                                    class="icon icon-shape bg-success shadow text-center align-items-center border-radius-md d-flex justify-content-center">
                                    <img src="{{ asset('portal/assets/images/payment-icon.png') }}" class="text-center" />
                                </div>
                            </div>
                            <div class="col-8 col-sm-8 col-md-8 col-lg-8 col-xl-8 mt-2 ms-md-1 ">
                                <p class="text-sm text-capitalize font-weight-bold mb-0" style="font-size: 18px">
                                    Payment Status
                                </p>
                                <div class="numbers">
                                    <h6 class="font-weight-bolder mb-0" style="font-size: 30px">
                                        {{ $paymentsCount ?? 0 }}

                                    </h6>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-3">
                <div class="card h-100  py-3 " style="box-shadow: 0px 20px 27px #0000000d">
                    <div class="card-body p-3 ">
                        <div class="row">
                            <div class="col-xl-2 col-md-2 me-md-4 mt-2">
                                <div
                                    class="icon icon-shape bg-primary shadow text-center align-items-center border-radius-md d-flex justify-content-center">
                                    <img src="{{ asset('portal/assets/images/key-square.png') }}" class="text-center" />
                                </div>
                            </div>
                            <div class="col-8 col-sm-8 col-md-8 col-lg-8 col-xl-8 mt-2 ms-md-1 ">
                                <p class="text-sm text-capitalize font-weight-bold mb-0" style="font-size: 18px">
                                    Quick Access Documents
                                </p>

                                <div class="numbers d-flex  ">
                                    <h6 class="font-weight-bolder mb-0" style="font-size: 30px">
                                        {{ $documentsCount ?? 0 }}
                                    </h6>
                                    <div class="ms-auto">
                                        <a href="{{ route('client.documents.index') }}">
                                            <img src="{{ asset('portal/assets/images/arrow-narrow.png') }}"
                                                class="w-100" />
                                        </a>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-3">
                <div class="card h-100  py-3 " style="box-shadow: 0px 20px 27px #0000000d">
                    <div class="card-body p-3 ">
                        <div class="row">
                            <div class="col-xl-2 col-md-2 me-md-4 mt-2">
                                <div
                                    class="icon icon-shape bg-info shadow text-center align-items-center border-radius-md d-flex justify-content-center">
                                    <img src="{{ asset('portal/assets/images/brokerage-icon.png') }}"
                                        class="text-center" />
                                </div>
                            </div>
                            <div class="col-8 col-sm-8 col-md-8 col-lg-8 col-xl-8 mt-2 ms-md-1 ">
                                <p class="text-sm text-capitalize font-weight-bold mb-0" style="font-size: 18px">
                                    Connect with Brokers
                                </p>

                                <div class="numbers d-flex  ">
                                    <h6 class="font-weight-bolder mb-0" style="font-size: 30px">
                                        {{ $brokersCount ?? 0 }}

                                    </h6>
                                    <div class="ms-auto">
                                        <a href="{{ route('client.brokers.index') }}">
                                            <img src="{{ asset('portal/assets/images/arrow-narrow.png') }}"
                                                class="w-100" />
                                        </a>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-12 col-md-12">
                <div class="card z-index-2">
                    <div class="card-header p-3 pb-0">
                        <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
                            <div>
                                <h5>Payments</h5>
                                @if ($paymentGrowth > 0)
                                    <p class="mb-3 text-success">
                                        <i class="fa-solid fa-arrow-up text-success me-1"></i>
                                        {{ abs($paymentGrowth) }}% more in {{ $currentYear }}
                                    </p>
                                @elseif($paymentGrowth < 0)
                                    <p class="mb-3 text-danger">
                                        <i class="fa-solid fa-arrow-down text-danger me-1"></i>
                                        {{ abs($paymentGrowth) }}% less in {{ $currentYear }}
                                    </p>
                                @else
                                    <p class="mb-3 text-muted">
                                        <i class="fa-solid fa-equals text-muted me-1"></i>
                                        No change in {{ $currentYear }}
                                    </p>
                                @endif
                            </div>

                        </div>
                    </div>
                    <div class="card-body p-3">
                        <div class="chart">
                            <canvas id="line-chart-gradient" class="chart-canvas" height="300"></canvas>
                        </div>
                    </div>
                </div>
            </div>

        </div>


    </div>
    <div class="modal fade" id="cancelOrderModal" tabindex="-1" aria-labelledby="addContentModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background-color: #339CB4; overflow: hidden; border: none">
                <div class="d-flex flex-column align-items-center py-5 px-3">
                    <img src="{{ asset('portal/assets/images/block.png') }}" alt="" />
                    <p class="mb-0 mt-3" style="color: white !important; font-size: 24px; text-align: center">
                        Are you sure you want to cancel this order?
                    </p>
                </div>
                <div style="background-color: white; width: 100%"
                    class="d-flex justify-content-center py-3 align-items-center gap-10">
                    <p class="mb-0 text-lg" style="color: #509C0C;cursor: pointer;" data-bs-dismiss="modal"
                        aria-label="Close">
                        Yes</p>
                    <p class="mb-0 text-lg" style="color:#D61010;cursor: pointer;" data-bs-dismiss="modal"
                        aria-label="Close">No
                    </p>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="sendLinkModal" tabindex="-1" aria-labelledby="addContentModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background-color: #339bb5; overflow: hidden; border: none;">
                <div class="d-flex flex-column align-items-center py-5">
                    <img src="{{ asset('portal/assets/images/bell-lg-icon.png') }}" alt="" />
                    <p class="mb-0 mt-3" style="color: white; font-size: 24px; text-align: center">
                        "Thankyou Message Link Sent Successfully"
                    </p>
                </div>
                <div style="background-color: white; width: 100%"
                    class="cursor-pointer py-3 d-flex justify-content-center align-items-center" data-bs-dismiss="modal"
                    aria-label="Close">
                    <p class="mb-0" style="color: #0000ee">Continue</p>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        var ctx2 = document.getElementById("line-chart-gradient").getContext("2d");
        var paymentChart;

        function initPaymentChart(data) {
            var gradientStroke1 = ctx2.createLinearGradient(0, 0, 0, 400);
            gradientStroke1.addColorStop(0, 'rgba(14, 95, 199, 0.2)');
            gradientStroke1.addColorStop(1, 'rgba(14, 95, 199, 0)');

            var gradientStroke2 = ctx2.createLinearGradient(0, 0, 0, 400);
            gradientStroke2.addColorStop(0, 'rgba(40, 167, 69, 0.2)');
            gradientStroke2.addColorStop(1, 'rgba(40, 167, 69, 0)');

            var gradientStroke3 = ctx2.createLinearGradient(0, 0, 0, 400);
            gradientStroke3.addColorStop(0, 'rgba(220, 53, 69, 0.2)');
            gradientStroke3.addColorStop(1, 'rgba(220, 53, 69, 0)');

            paymentChart = new Chart(ctx2, {
                type: "line",
                data: {
                    labels: data.labels,
                    datasets: [{
                            label: "Advance Payments",
                            tension: 0.4,
                            borderWidth: 3,
                            pointRadius: 0,
                            borderColor: "#0E5FC7",
                            backgroundColor: gradientStroke1,
                            fill: true,
                            data: data.advance,
                            maxBarThickness: 6
                        },
                        {
                            label: "Final Payments",
                            tension: 0.4,
                            borderWidth: 3,
                            pointRadius: 0,
                            borderColor: "#28a745",
                            backgroundColor: gradientStroke2,
                            fill: true,
                            data: data.final,
                            maxBarThickness: 6
                        },
                        {
                            label: "Total Paid",
                            tension: 0.4,
                            borderWidth: 3,
                            pointRadius: 0,
                            borderColor: "#dc3545",
                            backgroundColor: gradientStroke3,
                            fill: true,
                            data: data.total,
                            maxBarThickness: 6
                        }
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.dataset.label + ': $' + context.raw.toLocaleString();
                                },
                                footer: function(tooltipItems) {
                                    if (tooltipItems[0].datasetIndex === 2) {
                                        return '';
                                    }
                                    const advance = Number(tooltipItems[0].parsed.y || 0);
                                    const final = Number(tooltipItems[1]?.parsed.y || 0);
                                    const total = advance + final;


                                    return 'Total Paid: $' + (total).toLocaleString();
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
                                callback: function(value) {
                                    return '$' + value.toLocaleString();
                                }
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
                },
            });
        }

        // Load data via AJAX
        fetch("{{ route('client.dashboard.payment.chart.data') }}")
            .then(response => response.json())
            .then(data => {
                initPaymentChart(data);
            });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
            var popoverList = popoverTriggerList.map(function(popoverTriggerEl) {
                return new bootstrap.Popover(popoverTriggerEl);
            });
        });
        if (document.getElementById('datatable-basic')) {
            const dataTableSearch = new simpleDatatables.DataTable("#datatable-basic", {
                searchable: true,
                fixedHeight: true,
                // perPage: ture
            });
        }
    </script>
@endsection
