@extends('admin.layouts.master')
@section('style')
    <style>
        .card {
            box-shadow: 0 4px 25px 1px rgb(0 0 0 / 5%), 0 1px 2px 1px rgb(0 0 0 / 6%);
        }

        .main {
            max-width: 200px;
            width: 200px;
        }

        .has-search .form-control {
            padding-left: 2.375rem;
        }

        .has-search .form-control-feedback {
            position: absolute;
            z-index: 2;
            display: block;
            /* width: 2.375rem; */
            padding-left: 15px;
            height: 2.375rem;
            line-height: 2.375rem;
            text-align: center;
            pointer-events: none;
            color: #aaa;

        }

        .search:focus {
            display: block;
            border-bottom: 1px solid #aaa;
            border-radius: 2px;
        }
    </style>
@endsection
@section('content')
    <div class="container-fluid py-2">

        <div class="">
            <div class="row mt-2">
                <div class="col-sm-3">
                    <div class="card">
                        <div class="card-body p-3 position-relative">
                            <div class="row">
                                <div class="col-lg-7 text-start">
                                    <h4 class="font-weight-bolder mb-0" style="color: #005249;">
                                        {{ totalCases() }}
                                    </h4>
                                    <span class="font-weight-normal text-xs text-secondary">Total Cases</span>
                                </div>
                                <div class="col-lg-5 ml-4">
                                    <img src="{{ asset('/backend/assets/img/Letters.png') }}" style="width: 100%;">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-3 mt-sm-0 mt-4">
                    <div class="card">
                        <div class="card-body p-3 position-relative">
                            <div class="row">
                                <div class="col-lg-7  text-start">
                                    <h4 class="font-weight-bolder mb-0 " style="color: #005249;">
                                        {{ totalClients() }}
                                    </h4>
                                    <span class="font-weight-normal  text-xs mb-0 text-secondary">Total Clients</span>
                                </div>
                                <div class="col-sm-5">
                                    <img src="{{ asset('/backend/assets/img/Clients.png') }}" style="width: 100%;">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-3 mt-sm-0 mt-4">
                    <div class="card">
                        <div class="card-body p-3 position-relative">
                            <div class="row">
                                <div class="col-lg-7  text-start">
                                    <h4 class="font-weight-bolder mb-0" style="color: #005249;">
                                        {{ totalAdvisors() }}
                                    </h4>
                                    <span class="font-weight-normal  text-xs text-secondary">Total Advisors</span>
                                </div>
                                <div class="col-lg-5 ">
                                    <img src="{{ asset('/backend/assets/img/Total User.png') }}" style="width: 100%;">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-3 mt-sm-0 mt-4">
                    <div class="card">
                        <div class="card-body p-3 position-relative">
                            <div class="row">
                                <div class="col-lg-7 text-start">
                                    <h5 class="font-weight-bolder mb-0" style="color: #005249;">
                                        {{ totalCaseManagers() }}
                                    </h5>
                                    <span class="font-weight-normal text-xs text-secondary">Case Managers</span>
                                </div>
                                <div class="col-lg-5 ">
                                    <img src="{{ asset('/backend/assets/img/Case Manager.png') }}" style="width: 100%;">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <div class="row mt-3">
            <div class="col-lg-12 d-flex flex-wrap justify-content-between">

                <div class="col-xl-12">

                    <div class="card card-calendar">
                        {{-- <div class="d-flex  p-3">
                       <div class="rounded mx-1" style="border: 1px solid #7b7b7b;"><i class="fa fa-th p-1 " aria-hidden="true" style="font-size: 20px;"></i></div>
                        <a href="TaskAndEvent.html"><div class="rounded" style="border: 1px solid #dbd9d9;"> <i class="fa fa-list-ul p-1" aria-hidden="true" style="font-size: 20px;"></i></div> </a>
                    </div> --}}
                        <div class="card-body p-3">
                            <div class="calendar" data-bs-toggle="calendar" id="calendar"></div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        {{-- <div class="row mt-2">
      <div class="col-lg-12 col-sm-12 mt-sm-0 mt-4">
        <div class="card">
          <div class="card-header pb-0 p-3">
            <div class="d-flex justify-content-between">
              <h6 class="mb-0">Lorem ipsum</h6>
            </div>

          </div>
          <div class="card-body p-3">
            <div class="chart">
              <canvas id="chart-line" class="chart-canvas" height="300"></canvas>
            </div>
          </div>
        </div>
      </div>
    </div> --}}

    </div>
@endsection

@section('script')
    <script src="{{ asset('backend/assets/js/plugins/fullcalendar.min.js') }}"></script>
    <script>
        //     $(document).ready(function() {

        // $("#Calendar").removeClass("show");
        // $("#Calendar").removeClass("active");

        // });
        var calendar = new FullCalendar.Calendar(document.getElementById("calendar"), {
            contentHeight: 'auto',
            initialView: "dayGridMonth",
            headerToolbar: {
                start: 'title', // will normally be on the left. if RTL, will be on the right
                center: 'prev,next',
                end: 'today' // will normally be on the right. if RTL, will be on the left
            },
            selectable: true,
            editable: true,
            initialDate: '2023-02-01',
            events: [{
                    title: 'Call with Dave',
                    start: '2020-11-18',
                    end: '2020-11-18',
                    className: 'bg-gradient-danger'
                },

                {
                    title: 'Lunch meeting',
                    start: '2020-11-21',
                    end: '2020-11-22',
                    className: 'bg-gradient-warning'
                },

                {
                    title: 'All day conference',
                    start: '2020-11-29',
                    end: '2020-11-29',
                    className: 'bg-gradient-success'
                },

                {
                    title: 'Meeting with Mary',
                    start: '2020-12-01',
                    end: '2020-12-01',
                    className: 'bg-gradient-info'
                },

                {
                    title: 'Winter Hackaton',
                    start: '2020-12-03',
                    end: '2020-12-03',
                    className: 'bg-gradient-danger'
                },

                {
                    title: 'Digital event',
                    start: '2020-12-07',
                    end: '2020-12-09',
                    className: 'bg-gradient-warning'
                },

                {
                    title: 'Marketing event',
                    start: '2020-12-10',
                    end: '2020-12-10',
                    className: 'bg-gradient-primary'
                },

                {
                    title: 'Dinner with Family',
                    start: '2020-12-19',
                    end: '2020-12-19',
                    className: 'bg-gradient-danger'
                },

                {
                    title: 'Black Friday',
                    start: '2020-12-23',
                    end: '2020-12-23',
                    className: 'bg-gradient-info'
                },

                {
                    title: 'Cyber Week',
                    start: '2020-12-02',
                    end: '2020-12-02',
                    className: 'bg-gradient-warning'
                },

            ],
            views: {
                month: {
                    titleFormat: {
                        month: "long",
                        year: "numeric"
                    }
                },
                agendaWeek: {
                    titleFormat: {
                        month: "long",
                        year: "numeric",
                        day: "numeric"
                    }
                },
                agendaDay: {
                    titleFormat: {
                        month: "short",
                        year: "numeric",
                        day: "numeric"
                    }
                }
            },
        });

        calendar.render();
    </script>
    <script>
        // chart-line
        var ctx1 = document.getElementById("chart-line").getContext("2d");

        new Chart(ctx1, {
            type: "line",
            data: {
                labels: ["0", "50", "100", "150", "200", "250", "300"],
                datasets: [{
                        label: "Facebook Ads",
                        tension: 0,
                        pointRadius: 5,
                        pointBackgroundColor: "#122643",
                        pointBorderColor: "transparent",
                        borderColor: "#122643",
                        borderWidth: 4,
                        backgroundColor: "transparent",
                        fill: true,
                        // data: [150, 100, 200, 190, 400, 350, 500, 450, 700],
                        data: [0, 350, 100, 400, 200, 300, 350, 400],
                        maxBarThickness: 6
                    },
                    {
                        label: "Google Ads",
                        tension: 0,
                        borderWidth: 0,
                        pointRadius: 5,
                        pointBackgroundColor: "#00dd97",
                        pointBorderColor: "transparent",
                        borderColor: "#00dd97",
                        borderWidth: 4,
                        backgroundColor: "transparent",
                        fill: true,
                        data: [0, 300, 100, 250, 380, 280, 250, 300],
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
                            display: true,
                            drawOnChartArea: true,
                            drawTicks: false,
                            borderDash: [5, 5],
                            color: '#c1c4ce5c'
                        },
                        ticks: {
                            display: true,
                            padding: 10,
                            color: '#9ca2b7',
                            font: {
                                size: 14,
                                weight: 300,
                                family: "Roboto",
                                style: 'normal',
                                lineHeight: 2
                            },
                        }
                    },
                    x: {
                        grid: {
                            drawBorder: false,
                            display: true,
                            drawOnChartArea: true,
                            drawTicks: true,
                            borderDash: [5, 5],
                            color: '#c1c4ce5c'
                        },
                        ticks: {
                            display: true,
                            color: '#9ca2b7',
                            padding: 10,
                            font: {
                                size: 14,
                                weight: 300,
                                family: "Roboto",
                                style: 'normal',
                                lineHeight: 2
                            },
                        }
                    },
                },
            },
        });
    </script>
@endsection
