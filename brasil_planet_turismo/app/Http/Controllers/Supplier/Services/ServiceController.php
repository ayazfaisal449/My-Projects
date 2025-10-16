<?php

namespace App\Http\Controllers\Supplier\Services;

use App\Models\Service;
use Illuminate\Http\Request;
use App\Models\BookingService;
use App\Helpers\ResponseMessage;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class ServiceController extends Controller
{
    public function index()
    {
        $supplierId = Auth::user()->supplier->id;
        $booking_services = BookingService::where('supplier_id', $supplierId)->with('booking.bookingHotels')->get();

        $data = [
            'booking_services' => $booking_services,
            'upcoming_services' => $booking_services->where('status', 'UpComing'),
            'confirmed_services' => $booking_services->where('status', 'Confirmed'),
            'notConfirmed_services' => $booking_services->where('status', 'Not Confirmed'),
            'rejected_services' => $booking_services->where('status', 'Rejected'),
        ];

        return view('supplier.services.index', $data);
    }

    public function details($id)
    {
        $bookignServiceId = Crypt::decrypt($id);
        $booking_service = BookingService::where('id', $bookignServiceId)->with('booking.bookingHotels')->firstOrFail();

        return view('supplier.services.details', compact('booking_service'));
    }

    public function updateStatus(Request $request)
    {
        try {
            $bookingServiceId = Crypt::decrypt($request->bookingId);
            $booking_service = BookingService::findOrFail($bookingServiceId);
            $booking_service->update(['status' => $request->status]);
            $booking_service->save();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Booking status Updated successfully.');
            $response['redirect_url'] = route('supplier.service.details', ['id' => Crypt::encrypt($booking_service->id)]);
            return response()->json($response);
        } catch (Exception $e) {
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to update the Booking status. Please try again later.');
            Log::info('The system is unable to update the Booking status. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }
}
