<?php

namespace App\Http\Controllers\Admin\Payments;

use App\Models\Booking;
use Illuminate\Http\Request;
use App\Models\RandomPayment;
use App\Models\BookingPayment;
use App\Helpers\ResponseMessage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Crypt;

class PaymentsController extends Controller
{
    public function index()
    {
        $payments = BookingPayment::with(['booking.bookingServices', 'booking.bookingHotels.hotel.rooms.roomPeriods'])->get();

        // $payments[2]->booking->bookingServices get extra charges of the booked services
        // $payments[2]->booking->bookingHotels get extra charges of the booked hotels
        // $payments[2]->booking->bookingHotels[0]->hotel get hotel details and room charges with relation
        // $payments[2]->booking->bookingHotels[0]->hotel->rooms get room details with relation

        // how to get the price according to the period of the room
        // $payments[2]->booking->bookingHotels[0]->hotel->rooms[0]->roomPeriods     // this has from and to dates
        // $booking = Booking::find(2);
        // dd($booking->total_amount);

        return view('admin.payments.index', compact('payments'));
    }

    public function detail($id)
    {
        $paymentId = Crypt::decrypt($id);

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
        return response()->json([
            'success' => true,
            'html' => view('admin.payments.detail', $data)->render(),
        ]);

        // return view('admin.payments.detail', compact('payment'));
    }

    public function confirmPayment(Request $request)
    {
        $paymentId = Crypt::decrypt($request->id);
        $payment = BookingPayment::findOrFail($paymentId);
        $payment->payment_status = 'Paid';
        $payment->save();

        return response()->json(['success' => true, 'status' => $payment->status]);
    }

    public function addNewPayment(Request $request)
    {
        try {
            DB::beginTransaction();
            $bookingId = Crypt::decrypt($request->booking_id);
            $payment = new BookingPayment();
            $payment->booking_id = $bookingId;
            $payment->payment_date = now()->toDateString();
            $payment->payment_amount_received = $request->amount;
            $payment->payment_status = 'Paid';
            $payment->payment_method = 'Direct';
            $payment->added_by = auth()->user()->id;
            $payment->save();
            DB::commit();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Payment Added Successfully.');
            return response()->json($response);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('New Direct Payment Error: ' . $e->getMessage() . ' at ' . $e->getFile() . ':' . $e->getLine());
            return response()->json(['success' => false, 'message' => 'An unexpected error occurred: ' . $e->getMessage()], 500);
        }
    }

    public function upcomingPayments()
    {
        $payments = BookingPayment::with(['booking.bookingServices', 'booking.bookingHotels.hotel.rooms.roomPeriods'])
            ->where('payment_status', 'Pending')
            ->get();
        return view('admin.dashboard.upcoming_payments', compact('payments'));
    }

    public function addSchedulePayment(Request $request)
    {
        $request->validate(
            [
                'booking_id' => 'required',
                'payment_amount_received' => 'required|numeric',
                'schedule_date' => 'required|date|after_or_equal:today',
                'payment_bank_name' => 'required|string',
                'payment_account_no' => 'required',
            ],
            [
                'booking_id.required' => 'Please select a trip.',
                'payment_amount_received.required' => 'Amount is required.',
                'payment_amount_received.numeric' => 'Amount must be a valid number.',
                'schedule_date.required' => 'Schedule date is required.',
                'schedule_date.date' => 'Please provide a valid date.',
                'schedule_date.after_or_equal' => 'Schedule date cannot be in the past.',
                'payment_bank_name.required' => 'Bank name is required.',
                'payment_bank_name.string' => 'Bank name must be text.',
                'payment_account_no.required' => 'Account number is required.',
            ],
        );

        try {
            DB::beginTransaction();

            $payment = BookingPayment::create([
                'booking_id' => Crypt::decrypt($request->booking_id),
                'payment_amount_received' => $request->payment_amount_received,
                'payment_bank_name' => $request->payment_bank_name,
                'payment_account_no' => $request->payment_account_no,
                'schedule_date' => $request->schedule_date,
                'payment_date' => $request->schedule_date,
                'is_scheduled' => 'Yes',
                'added_by' => auth()->id(),
            ]);

            DB::commit();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Scheduled Payment added successfully.');
            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Scheduled Payment creation failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);

            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to add the Scheduled Payment information. Please try again later.');
            return response()->json($response);
        }
    }
}
