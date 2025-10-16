<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Broker;
use App\Notifications\BrokerConnectionNotification;
use Illuminate\Http\Request;

class ConnectionRequestController extends Controller
{
    public function index()
    {
        $brokers = Broker::with('user')->get();

        return view('admin.connections_requests.index', compact('brokers'));
    }
    public function accept(Request $request)
    {
        $validated = $request->validate([
            'broker_id' => 'required|exists:brokers,id',
        ]);

        $broker = Broker::find($validated['broker_id']);
        $broker->update(['status' => 'approved']);

        $broker->user->notify(
            new BrokerConnectionNotification(
                $broker,
                BrokerConnectionNotification::STATUS_APPROVED
            )
        );
        return response()->json(['success' => true]);
    }

    public function reject(Request $request)
    {
        $validated = $request->validate([
            'broker_id'     => 'required|exists:brokers,id',
            'reject_reason' => 'required|string',
        ]);

        $broker = Broker::find($validated['broker_id']);
        $broker->update([
            'status'        => 'rejected',
            'reject_reason' => $validated['reject_reason'],
        ]);

        $broker->user->notify(
            new BrokerConnectionNotification(
                $broker,
                BrokerConnectionNotification::STATUS_REJECTED,
                $validated['reject_reason']
            )
        );

        return response()->json(['success' => true]);
    }
}
