<?php

namespace App\Http\Controllers\Admin\RandomPayments;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\RandomPayment;
use App\Helpers\ResponseMessage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

class RandomPaymentsController extends Controller
{
    public function index()
    {
        $random_payments = RandomPayment::all();

        return view('admin.randon-payemnts.index', compact('random_payments'));
    }

    public function store(Request $request)
    {
        $request->validate(
            [
                'client_name' => 'required',
                'amount' => 'required',
            ],
            [
                'client_name' => 'Client name is required.',
                'amount' => 'Amount is required.',
            ],
        );

        try {
            DB::beginTransaction();

            $service = RandomPayment::create([
                'client_name' => $request->client_name,
                'amount' => $request->amount,
                'date' => now()->toDateString(),
                'added_by' => auth()->id(),
            ]);

            DB::commit();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Random Payment added successfully.');
            $response['redirect_url'] = route('admin.random.payments.index');
            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Random Payment creation failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);

            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to add the Random Payment information. Please try again later.');
            return response()->json($response);
        }
    }
}
