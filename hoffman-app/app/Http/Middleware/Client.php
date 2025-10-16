<?php

namespace App\Http\Middleware;

use Auth;
use Closure;
use Illuminate\Http\Request;

class Client
{
	/**
	 * Handle an incoming request.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @param  \Closure  $next
	 * @return mixed
	 */
	public function handle(Request $request, Closure $next)
	{
		if (Auth::user()->type == 1 && Auth::user()->payment_status == 0) {
			return redirect()->route('payment.index');
		} elseif (Auth::user()->role == 3 || Auth::user()->role == 4) {
			return $next($request);
		}
		abort(403);
	}
}
