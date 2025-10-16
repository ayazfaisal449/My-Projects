<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckUserStatus
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if ($user) {
            if ($user->status === 'inactive') {
                return response()->json(['message' => 'Your account is rejected. You cannot access this resource.'], 403);
            }
            if ($user->status === 'pending') {
                if (! $this->isProfileRoute($request)) {
                    return response()->json(['message' => 'Your account is pending approval. You can only access the profile page.'], 403);
                }
            }
        }

        return $next($request);
    }

    protected function isProfileRoute(Request $request)
    {
        $profileRoutes = [
            'api.client.profile',
            'api.client.profile.update',
            'api.client.profile.change-password',
            'api.client.profile.update-image',
        ];

        return in_array($request->route()->getName(), $profileRoutes);
    }
}
