<?php

namespace App\Http\Controllers\Admin\Statistics;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Country;
use App\Models\Itinerary;
use App\Models\Reservation;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Carbon\Carbon;

class StatisticsController extends Controller
{
    public function index()
    {
        $data = [
            'destinations' => Itinerary::all(),
            'suppliers' => Supplier::with('user')->get(),
            'nations' => Country::all(),
        ];

        return view('admin.statistics.index', $data);
    }

    public function filterStatistics(Request $request)
    {
        $nationId = $request->filled('nation') ? Crypt::decrypt($request->input('nation')) : null;
        $mainFromDate = $request->input('mainFromDate');
        $mainToDate = $request->input('mainToDate');
        $mainDestinationId = $request->filled('main_destination') ? Crypt::decrypt($request->input('main_destination')) : null;
        $reservationOption = $request->input('reservation');

        $compareSupplierId = null;
        $compareFromDate = null;
        $compareToDate = null;
        $compareDestinationId = null;

        if ($reservationOption === 'compare') {
            $compareSupplierId = $request->filled('compare_supplier_id') ? Crypt::decrypt($request->input('compare_supplier_id')) : null;
            $compareFromDate = $request->input('compareFromDate');
            $compareToDate = $request->input('compareToDate');
            $compareDestinationId = $request->filled('compare_destination') ? Crypt::decrypt($request->input('compare_destination')) : null;
        }

        $destinationMultiIds = [];
        if ($request->filled('destination_multi')) {
            foreach ($request->input('destination_multi') as $encryptedId) {
                $destinationMultiIds[] = Crypt::decrypt($encryptedId);
            }
        }
        $query = Booking::query()->with(['trip', 'country']);

        if ($nationId) {
            $query->where('nationality', $nationId);
        }

        if ($mainFromDate && $mainToDate) {
            $query->whereHas('trip', function ($q) use ($mainFromDate, $mainToDate) {
                $q->where('trip_start_date', '<=', $mainToDate)->where('trip_end_date', '>=', $mainFromDate);
            });
        } elseif ($mainFromDate) {
            $query->whereHas('trip', function ($q) use ($mainFromDate) {
                $q->where('trip_start_date', '>=', $mainFromDate);
            });
        }
        if ($mainDestinationId) {
            $query->whereHas('trip', function ($q) use ($mainDestinationId) {
                $q->whereJsonContains('itinerary_id', $mainDestinationId);
            });
        }

        if (!empty($destinationMultiIds)) {
            $query->whereHas('trip', function ($q) use ($destinationMultiIds) {
                $q->where(function ($q2) use ($destinationMultiIds) {
                    foreach ($destinationMultiIds as $id) {
                        $q2->orWhereJsonContains('itinerary_id', $id);
                    }
                });
            });
        }

        $bookings = $query->get();

        $groupedBookings = $bookings->groupBy('nationality');

        $statisticsTableData = [];
        $countryIdToNameMap = Country::pluck('name', 'id');

        foreach ($groupedBookings as $nationalityId => $bookingsByNationality) {
            $countryName = $nationalityId ? $countryIdToNameMap->get($nationalityId) ?? "Unknown Nation ({$nationalityId})" : 'No Nationality Specified';
            $statisticsTableData[] = [
                'country_name' => $countryName,
                'bookings' => $bookingsByNationality,
            ];
        }

        $statisticsCards = [];
        $chartsData = [];

        $minStartDate = null;
        $maxEndDate = null;
        if ($bookings->isNotEmpty()) {
            $loadedTrips = $bookings
                ->map(function ($booking) {
                    return $booking->trip;
                })
                ->filter();

            if ($loadedTrips->isNotEmpty()) {
                $minStartDate = $loadedTrips->min('trip_start_date');
                $maxEndDate = $loadedTrips->max('trip_end_date');
            }
        }
        $statisticsCards['overall_trip_date_range'] = [
            'start_date' => $minStartDate ? Carbon::parse($minStartDate)->format('d M Y') : 'N/A',
            'end_date' => $maxEndDate ? Carbon::parse($maxEndDate)->format('d M Y') : 'N/A',
        ];

        $destinationCounts = [];
        $itineraryIdToNameMap = Itinerary::pluck('name', 'id');

        $explicitlyFilteredItineraryIds = [];
        if ($mainDestinationId) {
            $explicitlyFilteredItineraryIds[] = (int) $mainDestinationId;
        }
        if (!empty($destinationMultiIds)) {
            $explicitlyFilteredItineraryIds = array_merge($explicitlyFilteredItineraryIds, array_map('intval', $destinationMultiIds));
        }
        $explicitlyFilteredItineraryIds = array_unique($explicitlyFilteredItineraryIds);

        foreach ($bookings as $booking) {
            if ($booking->trip) {
                $tripItineraryIds = $booking->trip->getItineraryIds();
                foreach ($tripItineraryIds as $tripItineraryId) {
                    if (!empty($explicitlyFilteredItineraryIds)) {
                        if (in_array($tripItineraryId, $explicitlyFilteredItineraryIds)) {
                            $destinationCounts[$tripItineraryId] = ($destinationCounts[$tripItineraryId] ?? 0) + 1;
                        }
                    } else {
                        $destinationCounts[$tripItineraryId] = ($destinationCounts[$tripItineraryId] ?? 0) + 1;
                    }
                }
            }
        }

        $finalDestinationCounts = $destinationCounts;
        if (!empty($explicitlyFilteredItineraryIds)) {
            foreach ($explicitlyFilteredItineraryIds as $filteredId) {
                if (!isset($finalDestinationCounts[$filteredId])) {
                    $finalDestinationCounts[$filteredId] = 0;
                }
            }
        }

        $pieChartLabels = $pieChartDataValues = [];
        foreach ($finalDestinationCounts as $id => $count) {
            $pieChartLabels[] = $itineraryIdToNameMap->get($id) ?? "Unknown Itinerary ({$id})";
            $pieChartDataValues[] = $count;
        }
        $chartsData['destinations_pie_chart'] = [
            'labels' => $pieChartLabels,
            'data' => $pieChartDataValues,
        ];

        // $nationalityGroupedCounts = $bookings->groupBy('nationality')->map->count();
        // $countryIdToNameMap = Country::pluck('name', 'id');
        // $nationalityChartLabels = [];
        // $nationalityChartDataValues = [];
        // foreach ($nationalityGroupedCounts as $nationId => $count) {
        //     if ($nationId) {
        //         $nationalityChartLabels[] = $countryIdToNameMap->get($nationId) ?? "Unknown Nation ({$nationId})";
        //         $nationalityChartDataValues[] = $count;
        //     }
        // }

        $privateTripsCount = 0;
        $tourOperatorTripsCount = 0;

        foreach ($bookings as $booking) {
            if (is_null($booking->tour_operator_id)) {
                $privateTripsCount++;
            } else {
                $tourOperatorTripsCount++;
            }
        }

        $chartsData['trip_type_chart'] = [
            'labels' => ['Private Trips', 'Tour Operator'],
            'data' => [$privateTripsCount, $tourOperatorTripsCount],
        ];

        return response()->json([
            'success' => true,
            'statisticsCards' => $statisticsCards,
            'chartsData' => $chartsData,
            'bookings_count' => $bookings->count(),
            'statistics_table' => view('admin.statistics.statistics_table', compact('statisticsTableData'))->render(), // Pass the grouped data
        ]);
    }
}
