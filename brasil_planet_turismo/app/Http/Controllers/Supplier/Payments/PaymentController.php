<?php

namespace App\Http\Controllers\Supplier\Payments;

use Illuminate\Http\Request;
use App\Models\BookingPayment;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\Foundation\Application;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = BookingPayment::whereHas('booking.bookingServices', function ($query) {
            $query->where('supplier_id', Auth::user()->supplier->id);
        })
            ->with([
                'booking.bookingServices' => function ($query) {
                    $query->where('supplier_id', Auth::user()->supplier->id);
                },
                'booking.bookingHotels.hotel.rooms.roomPeriods',
                'booking.serviceNotes',
            ])
            ->get();
        // Log::info($payments->toArray());
        //         dd($payments[0]->toArray());
        // foreach ($payments as $payment) {
        //     dd($payment->booking->serviceNotes);
        //     foreach ($payment->booking->bookingServices as $services) {
        //         dd($services);
        //         foreach ($services->service->notes as  $notes) {

        //             dd($services->service->service_name);
        //         }
        //     }
        // }
        return view('supplier.payments.index', compact('payments'));
    }

    public function details($id)
    {
        $paymentId = Crypt::decrypt($id);

        $payment = BookingPayment::find($paymentId);
        $payment = BookingPayment::with(['booking.bookingServices', 'booking.bookingHotels.hotel.rooms.roomPeriods'])
            ->where('id', $paymentId)
            ->firstOrFail();

        $paid_amount = $upcoming_amount = 0;

        foreach ($payment->booking->payments->where('payment_status', 'Paid') as $pay) {
            $paid_amount += $pay->payment_amount_received;
        }
        foreach ($payment->booking->payments->where('payment_status', 'Pending') as $pay) {
            $upcoming_amount += $pay->payment_amount_received;
        }
        $data = [
            'total_amount' => $payment->booking->total_amount,
            'paid_amount' => $paid_amount,
            'paid_amount' => $paid_amount,
            'remaining_amount' => $payment->booking->total_amount - $paid_amount,
            'upcoming_amount' => $upcoming_amount,
            'payment' => $payment,
        ];

        return view('supplier.payments.details', $data);
    }

    public function confirmPayment(Request $request)
    {
        $paymentId = Crypt::decrypt($request->id);
        $payment = BookingPayment::findOrFail($paymentId);
        $payment->status = $request->status;
        $payment->save();

        return response()->json([
            'success' => true,
            'message' => 'Payment Status Changed Successfully to ' . $payment->status,
            'redirect_url' => route('supplier.payments.details', Crypt::encrypt($payment->id)),
        ]);
    }
}
