<?php

namespace App\Http\Controllers;

use Auth;
use Illuminate\Http\Request;

class HomeController extends Controller
{
	public function index()
	{
		if (auth::check()) {
			return auth::user()->role == 1 || auth::user()->role == 2
				? redirect()->route('admin.index')
				: redirect()->route('clientMain.index');
		}
		return redirect()->route('login');
	}
}
