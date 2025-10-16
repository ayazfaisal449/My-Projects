<?php
namespace App\Http\Middleware;

use App\Models\SubscriptionPlan;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckSubscription
{
    public function handle(Request $request, Closure $next, $role = null)
    {
        $user = Auth::user();

        // Skip if no user or role not specified
        if (! $user || ! $role) {
            return $next($request);
        }

        // Check if user has the required role
        if (! $user->hasRole($role)) {
            return $next($request);
        }

        // Handle different user types
        switch ($role) {
            case 'owner':
                return $this->handleOwner($request, $next, $user);
            case 'doctor':
                return $this->handleDoctor($request, $next, $user);
            case 'hospital':
                return $this->handleHospital($request, $next, $user);
            case 'pharmacy':
                return $this->handlePharmacy($request, $next, $user);
            default:
                return $next($request);
        }
    }

    protected function handleOwner($request, $next, $user)
    {
        // Owner must have active subscription
        if (! $user->hasActiveSubscription()) {
            session(['intended_url' => $request->url()]);
            return redirect()->route('owner.subscription.plans')
                ->with('warning', 'You need an active subscription to access this feature. Please choose a plan below.');
        }
        if ($request->is('owner/hospitals*') && $request->method() === 'POST') {
            $currentSubscription = $user->getCurrentSubscription();
            $hospitalAllowed     = $currentSubscription->hospital_count;
            $currentHospitals    = $user->addedUsers()->where('type', 'Hospital')->count();

            if ($currentHospitals >= $hospitalAllowed) {
                if ($request->ajax()) {

                    return response()->json([
                        'success' => false,
                        'message' => 'You have reached the maximum number of hospitals.',
                    ], 422);
                }
            }

        }

        $this->checkSubscriptionExpiry($user);
        return $next($request);
    }

    protected function handlePharmacy($request, $next, $user)
    {
        try {
            $subscriptionUser = $this->getSubscriptionUser($user);

            if (! $subscriptionUser->hasActiveSubscription()) {
                // If the pharmacy itself has no subscription (not added by anyone)
                if (! $user->added_by) {
                    session(['intended_url' => $request->url()]);
                    return redirect()->route('pharmacy.subscription.plans')
                        ->with('warning', 'You need an active subscription to access this feature. Please choose a plan below.');
                }

                // For all other cases (added by doctor/hospital but no valid subscription)
                auth()->logout();
                return redirect()->route('login')
                    ->with('error', 'Your account is not currently active. Please contact your administrator.');
            }

            // Check hospital request limits for pharmacies - BEFORE processing the request
            if ($request->is('pharmacy/affiliated-hospitals*') && $request->method() === 'POST') {
                $currentSubscription = $subscriptionUser->getCurrentSubscription();
                $plan                = SubscriptionPlan::find($currentSubscription->subscription_plan_id);

                if ($plan->max_hospital_requests !== null) {
                    // Count ALL requests (pending + approved) to properly enforce the limit
                    $currentRequests = $user->pharmacy->affiliatedHospitals()
                        ->whereIn('request_status', ['Approved', 'Pending'])
                        ->count();

                    // Check BEFORE allowing the new request to be created
                    if ($currentRequests >= $plan->max_hospital_requests) {
                        return back()->with('error', 'You have reached your maximum limit of ' . $plan->max_hospital_requests . ' hospital requests for your current plan. Please upgrade your subscription to request more hospitals.')
                            ->withInput();
                    }
                }
            }

            $this->checkSubscriptionExpiry($subscriptionUser);
            return $next($request);

        } catch (\Exception $e) {
            auth()->logout();
            return redirect()->route('login')
                ->with('error', 'There was an issue verifying your account status. Please contact support.');
        }
    }
    protected function getSubscriptionUser($user)
    {
        if (! $user->added_by) {
            return $user;
        }

        $addedBy = User::findOrFail($user->added_by);

        if ($addedBy->type === 'Doctor') {
            if (! $addedBy->added_by) {
                throw new \Exception("Doctor is not associated with a hospital");
            }

            $hospital = User::findOrFail($addedBy->added_by);
            if ($hospital->type !== 'Hospital') {
                throw new \Exception("Doctor is not associated with a valid hospital");
            }

            if (! $hospital->added_by) {
                throw new \Exception("Hospital has no owner");
            }

            return User::findOrFail($hospital->added_by);
        }

        if ($addedBy->type === 'Hospital') {
            if (! $addedBy->added_by) {
                throw new \Exception("Hospital has no owner");
            }
            return User::findOrFail($addedBy->added_by);
        }

        throw new \Exception("Pharmacy is added by an unexpected user type: {$addedBy->type}");
    }

    protected function handleDoctor($request, $next, $user)
    {
        if (in_array($user->type, ['Doctor Nurse', 'Doctor User'])) {
            $user = $user->addedBy;
        }

        if ($user->doctor && $user->addedBy) {
            $hospitalUser = $user->addedBy;
            $userOwner    = $hospitalUser->addedBy;

            if (! $userOwner || ! $userOwner->hasActiveSubscription()) {
                auth()->logout();
                return redirect()->route('login')
                    ->with('error', 'The hospital you belong to does not have an active subscription. Please contact your hospital administrator.');
            }

            $this->checkSubscriptionExpiry($userOwner);
        } elseif (! $user->hasActiveSubscription()) {
            session(['intended_url' => $request->url()]);
            return redirect()->route('doctor.subscription.plans')
                ->with('warning', 'You need an active subscription to access this feature. Please choose a plan below.');
        } else {
            // Check doctor's resource limits
            $limitExceeded = $this->checkDoctorLimits($request, $user);
            if ($limitExceeded) {
                return $limitExceeded;
            }
            $this->checkSubscriptionExpiry($user);
        }

        return $next($request);
    }

    protected function checkDoctorLimits($request, $user)
    {
        $currentSubscription = $user->getCurrentSubscription();
        if (! $currentSubscription) {
            return false;
        }

        $plan = SubscriptionPlan::find($currentSubscription->subscription_plan_id);

        // Check pharmacy limits
        if ($request->is('doctor/pharmacies*') && $request->method() === 'POST') {
            $currentPharmacies = $user->addedUsers()->where('type', 'Pharmacy')->count();
            if ($plan->max_pharmacies !== null && $currentPharmacies >= $plan->max_pharmacies) {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'You have reached your maximum limit of pharmacies for your current plan.',
                        'errors'  => [
                            'limit' => ['You have reached your maximum limit of pharmacies.'],
                        ],
                    ], 422); // Using 422 for validation errors
                }

                return back()->with('error', 'You have reached your maximum limit of pharmacies for your current plan.')
                    ->throwResponse();
            }
        }

        // Check lab limits
        if ($request->is('doctor/labs*') && $request->method() === 'POST') {
            $currentLabs = $user->addedUsers()->where('type', 'Lab')->count();
            if ($plan->max_labs !== null && $currentLabs >= $plan->max_labs) {
                return back()->with('error', 'You have reached your maximum limit of labs for your current plan.')
                    ->throwResponse();
            }
        }

        // Check user limits
        if ($request->is('doctor/profile/nurse/store') || $request->is('doctor/profile/role/store') && $request->method() === 'POST') {
            $otherUsers   = $user->addedUsers()->where('type', 'Doctor User')->count();
            $nurseUsers   = $user->addedUsers()->where('type', 'Doctor Nurse')->count();
            $currentUsers = $otherUsers + $nurseUsers;
            if ($plan->max_users !== null && $currentUsers >= $plan->max_users) {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'You have reached your maximum limit of users for your current plan.',
                        'errors'  => [
                            'limit' => ['You have reached your maximum limit of users.'],
                        ],
                    ], 422); // Using 422 for validation errors
                }
                return back()->with('error', 'You have reached your maximum limit of users for your current plan.')
                    ->throwResponse();
            }
        }

        return false;
    }

    protected function handleHospital($request, $next, $user)
    {
        if (in_array($user->type, ['Hospital Nurse', 'Hospital User'])) {
            $user = $user->addedBy;
        }

        $owner = $user->addedBy;

        if ($owner && $owner->hasActiveSubscription()) {
            // Check hospital's resource limits
            $limitExceeded = $this->checkHospitalLimits($request, $owner);
            if ($limitExceeded) {
                return $limitExceeded;
            }
            $this->checkSubscriptionExpiry($owner);
            return $next($request);
        }

        // If no owner or owner has no subscription, check hospital's own subscription
        if (! $user->hasActiveSubscription()) {
            auth()->logout();
            return redirect()->route('login')
                ->with('error', 'This hospital does not have an active subscription. Please contact the owner or administrator.');
        }

        // Check hospital's own limits
        $limitExceeded = $this->checkHospitalLimits($request, $user);
        if ($limitExceeded) {
            return $limitExceeded;
        }
        $this->checkSubscriptionExpiry($user);

        return $next($request);
    }

    protected function checkHospitalLimits($request, $user)
    {
        $currentSubscription = $user->getCurrentSubscription();
        if (! $currentSubscription) {
            return false;
        }

        $authUser = Auth::user();
        $plan     = SubscriptionPlan::find($currentSubscription->subscription_plan_id);

        // Check doctor limits
        if ($request->is('hospital/doctors*') && $request->method() === 'POST') {
            $currentDoctors = $authUser->addedUsers()->where('type', 'Doctor')->count();
            if ($plan->max_doctors !== null && $currentDoctors >= $plan->max_doctors) {
                return back()->with('error', 'You have reached your maximum limit of doctors for your current plan.')
                    ->throwResponse();
            }
        }

        // Check pharmacy limits
        if ($request->is('hospital/pharmacies*') && $request->method() === 'POST') {
            $currentPharmacies = $authUser->addedUsers()->where('type', 'Pharmacy')->count();

            if ($plan->max_pharmacies !== null && $currentPharmacies >= $plan->max_pharmacies) {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'You have reached your maximum limit of pharmacies for your current plan.',
                        'errors'  => [
                            'limit' => ['You have reached your maximum limit of pharmacies.'],
                        ],
                    ], 422); // Using 422 for validation errors
                }

                return back()
                    ->withInput()
                    ->withErrors(['limit' => 'You have reached your maximum limit of pharmacies for your current plan.']);
            }
        }

        // Check lab limits
        if ($request->is('hospital/labs*') && $request->method() === 'POST') {
            $currentLabs = $authUser->addedUsers()->where('type', 'Lab')->count();
            if ($plan->max_labs !== null && $currentLabs >= $plan->max_labs) {
                return back()->with('error', 'You have reached your maximum limit of labs for your current plan.')
                    ->throwResponse();
            }
        }

        // Check user limits

        if ($request->is('hospital/profile/nurse/store') || $request->is('hospital/profile/role/store') && $request->method() === 'POST') {
            $otherUsers   = $authUser->addedUsers()->where('type', 'Hospital User')->count();
            $nurseUsers   = $authUser->addedUsers()->where('type', 'Hospital Nurse')->count();
            $currentUsers = $otherUsers + $nurseUsers;
            if ($plan->max_users !== null && $currentUsers >= $plan->max_users) {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'You have reached your maximum limit of users for your current plan.',
                        'errors'  => [
                            'limit' => ['You have reached your maximum limit of users.'],
                        ],
                    ], 422); // Using 422 for validation errors
                }
                return back()->with('error', 'You have reached your maximum limit of users for your current plan.')
                    ->throwResponse();
            }
        }

        return false;
    }

    protected function checkSubscriptionExpiry($subscribable)
    {
        $subscription = $subscribable->getCurrentSubscription();
        if ($subscription && $subscription->ends_at) {
            $daysRemaining = $subscription->daysRemaining();
            if ($daysRemaining <= 7 && $daysRemaining > 0) {
                session()->flash('subscription_warning',
                    "Your subscription expires in {$daysRemaining} days. Please renew to avoid interruption.");
            }
        }
    }
}
