<?php
namespace App\Http\Controllers\Api\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Client\BrokerRequest;
use App\Http\Resources\BrokerResource;
use App\Models\Broker;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class BrokerController extends Controller
{
    use AuthorizesRequests;
    // GET: List all brokers
    public function getBrokers(Request $request)
    {
        $brokers = Broker::where('user_id', auth()->id())
            ->when($request->has('name'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->name . '%');
            })
            ->get();

        return BrokerResource::collection($brokers);
    }

    // POST: Create new broker
    public function createBroker(BrokerRequest $request)
    {
        $broker = Broker::create([
            'user_id' => auth()->id(),
            'code'    => $request->code,
            'name'    => $request->name,
            'status'  => 'pending',
        ]);

        return new BrokerResource($broker);
    }

    // POST: Get single broker details
    public function getBrokerDetails(Request $request)
    {
        $request->validate(['broker_id' => 'required|exists:brokers,id']);

        $broker = Broker::findOrFail($request->broker_id);
        // $this->authorize('view', $broker);

        return new BrokerResource($broker);
    }

    // POST: Update broker (replaces PUT)
    public function updateBroker(BrokerRequest $request)
    {
        $broker = Broker::findOrFail($request->broker_id);

        // $this->authorize('update', $broker);

        $broker->update([
            'code' => $request->code,
            'name' => $request->name,
        ]);

        return new BrokerResource($broker);
    }

    // POST: Delete broker (replaces DELETE)
    public function deleteBroker(Request $request)
    {
        $request->validate(['broker_id' => 'required|exists:brokers,id']);

        $broker = Broker::findOrFail($request->broker_id);
        // $this->authorize('delete', $broker);
        $broker->delete();

        return response()->json(['message' => 'Broker deleted successfully']);
    }
}
