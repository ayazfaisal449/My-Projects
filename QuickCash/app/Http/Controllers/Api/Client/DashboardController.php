<?php
namespace App\Http\Controllers\Api\Client;

use App\Http\Controllers\Controller;
use App\Http\Resources\DashboardResource;
use App\Http\Resources\ErrorResource;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{

    public function index(Request $request)
    {
        try {
            $user = $request->user();

            if (! $user) {
                return new ErrorResource([
                    'message'    => 'Unauthorized',
                    'statusCode' => 401,
                ]);
            }

            $data = [
                'documentsCount' => $this->getCountSafely($user->documents()),
                'paymentsCount'  => $this->getCountSafely($user->payments()),
                'invoicesCount'  => $this->getCountSafely($user->invoices()),
                'brokersCount'   => $this->getCountSafely($user->brokers()),
            ];

            return new DashboardResource($data);

        } catch (Exception $e) {
            Log::error('Dashboard statistics error', [
                'user_id' => $request->user()?->id,
                'error'   => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);

            return new ErrorResource([
                'message'    => 'Failed to load dashboard statistics',
                'code'       => 'dashboard_load_error',
                'statusCode' => 500,
            ]);
        }
    }

    protected function getCountSafely($query)
    {
        try {
            return $query->count();
        } catch (Exception $e) {
            Log::warning('Failed to get count for dashboard statistic', [
                'error' => $e->getMessage(),
            ]);
            return 0;
        }
    }
}
