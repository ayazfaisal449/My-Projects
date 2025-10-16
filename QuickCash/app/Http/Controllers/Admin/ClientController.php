<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\ClientStatusChanged;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        // Eager load businessInformation and filter by role in one query
        $clients = User::with('businessInformation')
            ->role('client')
            ->get();

        // Count statuses using collection methods (more efficient)
        $statusCounts = $clients->countBy('status');

        // Get filtered clients in a single pass
        $filteredClients = [
            'pending'  => $clients->where('status', 'pending'),
            'active'   => $clients->where('status', 'active'),
            'inactive' => $clients->where('status', 'inactive'),
        ];

        return view('admin.clients.index', [
            'clients'         => $clients,
            'activeCount'     => $statusCounts->get('active', 0),
            'inactiveCount'   => $statusCounts->get('inactive', 0),
            'pendingCount'    => $statusCounts->get('pending', 0),
            'pendingClients'  => $filteredClients['pending'],
            'activeClients'   => $filteredClients['active'],   // Added for potential use
            'inactiveClients' => $filteredClients['inactive'], // Added for potential use
        ]);
    }
    public function view($id)
    {
        $client = User::with('businessInformation')->find($id);
        return view('admin.clients.view', compact('client'));
    }
    public function changeStatus(Request $request)
    {
        $request->validate([
            'client_id' => 'required|integer|exists:users,id',
            'status'    => 'required|in:active,inactive,pending',
        ]);

        try {
            $client = User::role('client')->findOrFail($request->client_id);

            $oldStatus = $client->status;

            $client->update([
                'status'     => $request->status,
                'updated_at' => now(),
            ]);

            // Send notification only if status actually changed
            if ($oldStatus !== $request->status) {
                $client->notify(new ClientStatusChanged($request->status, $oldStatus));
            }

            return response()->json([
                'success'           => true,
                'message'           => 'Status updated successfully',
                'new_status'        => $request->status,
                'new_status_label'  => ucfirst($request->status),
                'notification_sent' => $oldStatus !== $request->status,
            ]);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Client not found',
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update status',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function destroy(User $client): RedirectResponse
    {

        if (! $client->hasRole('client')) {
            abort(403, 'Unauthorized action.');
        }

        $client->deleteWithRelations();

        return redirect()
            ->route('admin.clients.index')
            ->with('success', 'Client deleted successfully.');
    }

}
