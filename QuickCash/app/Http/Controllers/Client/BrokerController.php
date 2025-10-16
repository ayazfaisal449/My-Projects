<?php
namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Broker;
use App\Models\User;
use App\Notifications\BrokerAdded;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class BrokerController extends Controller
{
    public function index()
    {
        $brokers = Broker::where('user_id', auth()->id())->get();
        return view('client.brokers.index', compact('brokers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:255|unique:brokers,code',
            'name' => 'required|string|max:255',
        ]);

        $broker = Broker::create([
            'user_id' => auth()->id(),
            'code'    => $request->code,
            'name'    => $request->name,
            'status'  => 'pending',
        ]);
        $admins = User::role('admin')->get();
        Notification::send($admins, new BrokerAdded($broker));
        return response()->json([
            'success' => true,
            'message' => 'Broker request sent successfully!',
            'broker'  => $broker,
        ]);
    }

    public function edit(Broker $broker)
    {
        if ($broker->user_id !== auth()->id()) {
            abort(403);
        }

        return response()->json($broker);
    }

    public function update(Request $request, Broker $broker)
    {
        if ($broker->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'code' => 'required|string|max:255|unique:brokers,code,' . $broker->id,
            'name' => 'required|string|max:255',
        ]);

        $broker->update([
            'code' => $request->code,
            'name' => $request->name,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Broker updated successfully!',
            'broker'  => $broker,
        ]);
    }

    public function destroy(Broker $broker)
    {
        if ($broker->user_id !== auth()->id()) {
            abort(403);
        }

        $broker->delete();

        return response()->json([
            'success' => true,
            'message' => 'Broker deleted successfully!',
        ]);
    }
}
