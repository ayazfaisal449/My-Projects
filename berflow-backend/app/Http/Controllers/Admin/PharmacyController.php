<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class PharmacyController extends Controller
{
    public function index()
    {
        $users = User::with('activeSubscription.plan')->where('type', 'Pharmacy')->get();
        return view('admin.pharmacies.index', compact('users'));
    }
    public function view($id)
    {
        $user = User::where('id', decrypt_id($id))->with('pharmacy.affiliatedHospitals.hospital.user', 'activeSubscription.plan', 'subscriptions')->first();

        return view('admin.pharmacies.view', compact('user'));
    }

}
