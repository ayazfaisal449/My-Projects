<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckStripeAccount
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user->stripeAccount || ! $user->stripeAccount->charges_enabled) {
            return redirect()->route('client.profile.view')
                ->with('warning', 'You must connect and verify your Stripe account before creating or managing invoices.')
                ->with('active_tab', 'payment');
        }

        return $next($request);
    }
}
