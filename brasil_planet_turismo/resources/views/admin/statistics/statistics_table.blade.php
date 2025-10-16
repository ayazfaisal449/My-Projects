@if ($statisticsTableData)
    @foreach ($statisticsTableData as $group)
        <div class="card">
            <div class="card-body">
                <div id="custom-card-handler" class="custom-card-handler"
                    style="background-image: url({{ asset('portal/assets/images/service-details.png') }}); background-size: cover; background-repeat: no-repeat; background-position: center; text-align: center; padding: 1rem; cursor: pointer; ">
                    <h6 style="margin: 0; color: white">
                        {{ $group['country_name'] }}
                        <i class="fas fa-solid fa-chevron-down"></i>
                    </h6>
                </div>

                <div class="toggle-content">
                    <div class="mt-3 d-flex justify-content-between align-items-center gap-2 flex-wrap">
                        <p class="mb-0">
                            Dates:
                            <span id="stats-card-start-date">
                                {{ isset($summaryData['overall_trip_date_range']['start_date']) ? $summaryData['overall_trip_date_range']['start_date'] : 'N/A' }}
                            </span>
                            -
                            <span id="stats-card-end-date">
                                {{ isset($summaryData['overall_trip_date_range']['end_date']) ? $summaryData['overall_trip_date_range']['end_date'] : 'N/A' }}
                            </span>
                        </p>
                        <h6 class="mb-0">Total Bookings: <span id="stats-card-total-bookings">{{ $group['bookings']->count() }}</span></h6>
                    </div>
                    <div class="mt-3 d-flex justify-content-between align-items-center gap-2 flex-wrap">
                        <h6 class="mb-0" id="stats-card-additional-info">-</h6>
                        <div class="custom-status custom-red-status" id="stats-card-status-indicator">
                            -
                        </div>
                    </div>
                    <div class="table-responsive">
                        @if ($group['bookings']->isNotEmpty())
                            <table class="table table-flush" id="datatable-basic">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Contact Name</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Trip Name</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Trip Start Date</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Trip End Date</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Total Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($group['bookings'] as $booking)
                                        <tr>
                                            <td class="text-sm font-weight-normal">{{ $booking->contact_name }}</td>
                                            <td class="text-sm font-weight-normal">{{ $booking->trip->trip_name ?? 'N/A' }}</td>
                                            <td class="text-sm font-weight-normal">{{ $booking->trip && $booking->trip->trip_start_date ? Carbon\Carbon::parse($booking->trip->trip_start_date)->format('d/m/Y') : 'N/A' }}</td>
                                            <td class="text-sm font-weight-normal">{{ $booking->trip && $booking->trip->trip_end_date ? Carbon\Carbon::parse($booking->trip->trip_end_date)->format('d/m/Y') : 'N/A' }}</td>
                                            <td class="text-sm font-weight-normal">{{ number_format($booking->total_amount ?? 0, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <p>No bookings found for this nationality.</p>
                        @endif

                    </div>
                </div>
            </div>
        </div>
        <hr>
    @endforeach
@else
    <p>No statistics data available.</p>
@endif
