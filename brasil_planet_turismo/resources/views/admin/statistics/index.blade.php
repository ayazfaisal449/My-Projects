@extends('layout.portal.master')
@section('title')
    Statistics
@endsection
@section('type')
    Admin
@endsection
@section('page')
    Statistics
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/statistics-grey-icon.png') }}" alt="Statistics Icon" class="mx-1" />
            </li>
            <li class="breadcrumb-item text-dark mt-1"><a class="opacity-5 text-dark" href="{{ route('admin.statistics.index') }}">Statistics</a></li>
        </ol>
        <h6 class="mt-0">Statistics</h6>
    </nav>
@endsection
@section('style')
@endsection

@section('content')
    <div class="container-fluid py-4">
        <div class="row mt-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
                            <h5 class="mb-0">Statistics</h5>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="p-3" style="border: 1px solid #dbdbdd; border-radius: 16px" id="statisticsFilterControls">
                            <form id="statisticsFilterForm">
                                @csrf
                                <div class="row">
                                    <div class="col-12 col-md-3">
                                        <label>Nation Statistics</label>
                                        <select class="form-select" name="nation" id="nation">
                                            <option value="">Select Nation</option>
                                            @foreach ($nations as $nation)
                                                <option value="{{ Crypt::encrypt($nation->id) }}">{{ $nation->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <label>From Date</label>
                                        <input type="date" class="form-control" name="mainFromDate" id="mainFromDate" placeholder="From Date" />
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <label>To Date</label>
                                        <input type="date" class="form-control" name="mainToDate" id="mainToDate" placeholder="To Date" />
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <label>Destination</label>
                                        <select class="form-select" name="main_destination" id="destinations">
                                            <option value="">Select Destination</option>
                                            @foreach ($destinations as $destination)
                                                <option value="{{ Crypt::encrypt($destination->id) }}">{{ $destination->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 mt-4">
                                        <div class="d-flex gap-3 align-items-center flex-wrap">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="reservation" id="compare" value="compare" />
                                                <label class="form-check-label" for="compare">
                                                    Compare
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="reservation" id="dont_compare" value="dontCompare" checked />
                                                <label class="form-check-label" for="dont_compare">
                                                    Don't Compare
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="reservation" id="previous_date_compare" value="comparePrevious" />
                                                <label class="form-check-label" for="previous_date_compare">
                                                    Compare with same periods of previous years
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row compare-fields d-none">
                                    <div class="col-12 col-md-3">
                                        <label>Suppliers</label>
                                        <select class="form-select" name="compare_supplier_id" id="compare_supplier_id">
                                            <option value="">Select Suppliers</option>
                                            @foreach ($suppliers as $supplier)
                                                <option value="{{ Crypt::encrypt($supplier->user->id) }}">{{ $supplier->user->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <label>From Date</label>
                                        <input type="date" class="form-control" name="compareFromDate" id="compareFromDate" placeholder="From Date" />
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <label>To Date</label>
                                        <input type="date" class="form-control" name="compareToDate" id="compareToDate" placeholder="To Date" />
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <label>Destination</label>
                                        <select class="form-select" name="compare_destination" id="compare-destinations">
                                            <option value="">Select Destination</option>
                                            @foreach ($destinations as $destination)
                                                <option value="{{ Crypt::encrypt($destination->id) }}">{{ $destination->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12 col-sm-12 mt-3 text-start">
                                        <h6 class="mb-2 text-start">
                                            Select Multiple Destinations
                                        </h6>
                                        <div class="d-flex gap-5 align-items-center flex-wrap">
                                            @foreach ($destinations as $destination)
                                                <div class="form-check ps-0">
                                                    <input type="checkbox" name="destination_multi[]" id="destination-{{ $loop->iteration }}" value="{{ Crypt::encrypt($destination->id) }}" />
                                                    <label class="form-check-label" for="destination-{{ $loop->iteration }}">{{ $destination->name }}</label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <div class="d-flex justify-content-end mt-3">
                                <button type="button" class="btn" style="background-color: #2e5492; color: white" id="filter-btn">
                                    FILTER STATISTICS
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="statisticsDataContainer" class="row mt-3" style="display: none;">
            <div class="col-12 mt-3 custom-filter-statistics" id="statistics-table-container"></div>

            <div class="col-12 mt-3">
                <div class="row mb-4">
                    <div class="col-12 col-md-6 mb-4 mb-md-0" id="destinationsPieChartContainer">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex gap-3 align-items-center justify-content-center"
                                    style="background-image: url({{ asset('portal/assets/images/service-details.png') }}); background-size: cover; background-repeat: no-repeat; background-position: center; text-align: center; padding: 1rem; ">
                                    <h6 style="margin: 0; color: white">
                                        TOTAL BOOKINGS
                                    </h6>
                                    <h6 style="margin: 0; color: white" id="totalBooking-count">

                                    </h6>
                                </div>
                                <div id="overallTripDateRangeContent" class="mt-3 mb-3 text-center">
                                    <p>Loading date range...</p>
                                </div>
                                <div class="chart my-4">
                                    <canvas id="destinations_pie_chart" class="chart-canvas" height="300"></canvas>
                                </div>
                                <div id="destinations_pie_chart_legend" class="mt-2"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 mb-4 mb-md-0" id="tripTypeChartContainer">
                        <div class="card">
                            <div class="card-body">
                                <div class="chart my-4">
                                    <canvas id="trip_type_chart" class="chart-canvas" height="300"></canvas>
                                </div>
                                <div id="trip_type_chart_legend" class="mt-2"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        window.myCharts = window.myCharts || {};

        $(document).ready(function() {
            $('input[name="reservation"]').on('change', function() {
                if ($('#compare').is(':checked')) {
                    $('.compare-fields').removeClass('d-none');
                } else {
                    $('.compare-fields').addClass('d-none');
                }
            });

            if ($('#compare').is(':checked')) {
                $('.compare-fields').removeClass('d-none');
            }

            $("#filter-btn").on("click", function() {
                const $form = $('#statisticsFilterForm');
                const formData = $form.serialize();

                $('#overallTripDateRangeContent').html('<p class="text-center">Loading date range...</p>'); // Updated loading message
                $('#destinationsPieChartContainer .chart').html('<p class="text-center py-5">Loading chart...</p>');
                $('#tripTypeChartContainer .chart').html('<p class="text-center py-5">Loading chart...</p>');
                $('.custom-filter-statistics:not(#overallTripDateRangeCardContainer)').hide();

                const url = '{{ route('admin.statistics.filter') }}';

                $.ajax({
                    url: url,
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    data: formData,
                    success: function(data) {
                        if (!data) {
                            console.error('Error: No data received from server');
                            $(".custom-filter-statistics").html(
                                '<div class="text-center py-4 text-danger">Error: No data received</div>'
                            );
                            $('#overallTripDateRangeContent').html('<p class="text-center text-danger">Error loading date range: No data received</p>');
                            $('#destinationsPieChartContainer .chart').html('<p class="text-center text-danger">Error: No data received</p>');
                            $('#tripTypeChartContainer .chart').html('<p class="text-center text-danger">Error: No data received</p>');
                            return;
                        }
                        handleResponseData(data);
                        $('#statisticsDataContainer').show();
                        $('#totalBooking-count').html(data.bookings_count);
                        $('#statistics-table-container').html(data.statistics_table);
                        $('.custom-filter-statistics:not(#overallTripDateRangeCardContainer)').show();
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        console.error('Error:', textStatus, errorThrown);
                        let errorMessage = errorThrown;
                        if (jqXHR.responseJSON && jqXHR.responseJSON.message) {
                            errorMessage = jqXHR.responseJSON.message;
                        } else if (jqXHR.responseText) {
                            try {
                                const parsedError = JSON.parse(jqXHR.responseText);
                                if (parsedError && parsedError.message) errorMessage = parsedError.message;
                            } catch (e) {}
                        }
                        $(".custom-filter-statistics").html(
                            `<div class="text-center py-4 text-danger">Error: ${errorMessage}</div>`
                        );
                        $('#overallTripDateRangeContent').html(`<p class="text-center text-danger">Error loading date range: ${errorMessage}</p>`);
                        $('#destinationsPieChartContainer .chart').html(`<p class="text-center text-danger">Error: ${errorMessage}</p>`);
                        $('#tripTypeChartContainer .chart').html(`<p class="text-center text-danger">Error: ${errorMessage}</p>`);
                    }
                });
            });
        });

        function handleResponseData(data) {
            $('#statisticsDataContainer').find('.custom-filter-statistics.dynamic-card').remove();

            if (data.chartsData) {
                renderCharts(data.chartsData);
            }
            if (data.statisticsCards && data.statisticsCards.overall_trip_date_range) {
                renderOverallTripDateRangeCard(data.statisticsCards.overall_trip_date_range);
            }
        }

        function renderCharts(chartsData) {
            Object.keys(window.myCharts).forEach(chartId => {
                if (window.myCharts[chartId] && typeof window.myCharts[chartId].destroy === 'function') {
                    window.myCharts[chartId].destroy();
                }
                delete window.myCharts[chartId];
            });

            if (chartsData.destinations_pie_chart) {
                const chartId = 'destinations_pie_chart';
                const chartData = chartsData[chartId];
                const $chartHostContainer = $('#destinationsPieChartContainer .chart');

                $chartHostContainer.empty();
                const newCanvas = $('<canvas>').attr('id', chartId).addClass('chart-canvas').attr('height', 300);
                $chartHostContainer.append(newCanvas);

                const ctx = newCanvas.get(0).getContext("2d");
                window.myCharts[chartId] = new Chart(ctx, {
                    type: 'pie',
                    data: {
                        labels: chartData.labels || ['No data'],
                        datasets: [{
                            label: chartData.label || "Statistics",
                            tension: 0.9,
                            pointRadius: 2,
                            borderWidth: 2,
                            backgroundColor: chartData.data && chartData.data.length > 0 ? ['#EEC447', '#6BBF50', '#000000', '#358FEC', '#FF5733', '#33FF57'] : ['#E0E0E0'],
                            data: chartData.data && chartData.data.length > 0 ? chartData.data : [1],
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: chartData.data && chartData.data.length > 0,
                                position: 'bottom',
                                labels: {
                                    usePointStyle: true,
                                }
                            }
                        },
                        interaction: {
                            intersect: false,
                            mode: 'index',
                        },
                    },
                });
            } else {
                $('#destinationsPieChartContainer .chart').html('<p class="text-center py-5 text-muted">No data available for destinations chart.</p>');
            }

            if (chartsData.trip_type_chart) {
                const chartId = 'trip_type_chart';
                const chartData = chartsData[chartId];
                const $chartHostContainer = $('#tripTypeChartContainer .chart');

                $chartHostContainer.empty();
                const newCanvas = $('<canvas>').attr('id', chartId).addClass('chart-canvas').attr('height', 300);
                $chartHostContainer.append(newCanvas);

                const ctx = newCanvas.get(0).getContext("2d");
                window.myCharts[chartId] = new Chart(ctx, {
                    type: 'pie',
                    data: {
                        labels: chartData.labels || ['No data'],
                        datasets: [{
                            label: chartData.label || "Trip Types",
                            tension: 0.9,
                            pointRadius: 2,
                            borderWidth: 2,
                            backgroundColor: chartData.data && chartData.data.length > 0 ? [
                                '#000000', '#358FEC'
                            ] : ['#E0E0E0'],
                            data: chartData.data && chartData.data.length > 0 ? chartData.data : [1],
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: chartData.data && chartData.data.length > 0,
                                position: 'bottom',
                                labels: {
                                    usePointStyle: true,
                                }
                            }
                        },
                        interaction: {
                            intersect: false,
                            mode: 'index',
                        },
                    },
                });
            } else {
                $('#tripTypeChartContainer .chart').html('<p class="text-center py-5 text-muted">No data available for trip type chart.</p>');
            }
        }

        function renderOverallTripDateRangeCard(cardData) {
            const $container = $('#overallTripDateRangeContent');
            if (!cardData || !cardData.start_date || !cardData.end_date) {
                $container.html('<p class="text-center text-muted">No date range data available.</p>');
                return;
            }

            const contentHtml = `
                <div class="timeline-block mb-3">
                    <h6 class="text-dark text-sm font-weight-bold mb-0"> ${cardData.start_date} - ${cardData.end_date}</h6>
                </div>`;
            $container.html(contentHtml);
        }
    </script>
@endsection
