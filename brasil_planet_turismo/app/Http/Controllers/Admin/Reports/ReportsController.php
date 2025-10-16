<?php

namespace App\Http\Controllers\Admin\Reports;

use App\Models\Trip;
use App\Models\Hotel;
use App\Models\Booking;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ReportsController extends Controller
{
    public function customerReports()
    {
        $bookings = Booking::whereHas('trip', function ($q) {
            $q->where('status', '!=', 'Draft');
        })->get();

        $services = collect();
        $hotels = collect();

        foreach ($bookings as $booking) {
            $services = $services->merge($booking->bookingServices);
            $hotels = $hotels->merge($booking->bookingHotels);
        }

        $data = [
            'bookings' => $bookings,
            'booking_services' => $services,
            'booking_hotels' => $hotels,
        ];

        return view('admin/reports/customer', $data);
    }

    public function supplierReports()
    {
        $bookings = Booking::whereHas('trip', function ($q) {
            $q->where('status', '!=', 'Draft');
        })->get();

        $services = collect();
        $hotels = collect();

        foreach ($bookings as $booking) {
            $services = $services->merge($booking->bookingServices);
            $hotels = $hotels->merge($booking->bookingHotels);
        }

        $data = [
            'bookings' => $bookings,
            'booking_services' => $services,
            'booking_hotels' => $hotels,
        ];

        return view('admin/reports/supplier', $data);
    }

    public function hotelReports()
    {
        $bookings = Booking::whereHas('trip', function ($q) {
            $q->where('status', '!=', 'Draft');
        })->get();

        $services = collect();
        $hotels = collect();

        foreach ($bookings as $booking) {
            $services = $services->merge($booking->bookingServices);
            $hotels = $hotels->merge($booking->bookingHotels);
        }

        $data = [
            'bookings' => $bookings,
            'booking_services' => $services,
            'booking_hotels' => $hotels,
        ];

        return view('admin/reports/hotel', $data);
    }
}
