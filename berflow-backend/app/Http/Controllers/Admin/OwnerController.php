<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class OwnerController extends Controller
{
    public function index()
    {
        $users = User::where('type', 'Owner')->withCount('addedHospitals as hospital_count')->with('activeSubscription.plan')->get();
        return view('admin.owners.index', compact('users'));
    }
    public function view($id)
    {
        $user = User::withCount('addedHospitals as hospital_count')->with('subscriptions', 'activeSubscription.plan')->where('id', decrypt_id($id))->first();

        return view('admin.owners.view', compact('user'));
    }
    public function hospitalsView($id)
    {
        $user = User::with('addedHospitals.user')->where('id', decrypt_id($id))->first();
        // dd($user);

        return view('admin.owners.hospitals', compact('user'));
    }

}
