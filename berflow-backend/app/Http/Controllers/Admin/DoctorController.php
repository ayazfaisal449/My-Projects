<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class DoctorController extends Controller
{
    public function index()
    {
        $users = User::with('activeSubscription.plan', 'doctor.doctorClinics')->where('type', 'Doctor')
            ->whereNull('added_by')
            ->get();
        return view('admin.doctors.index', compact('users'));
    }
    public function view($id)
    {
        $user = User::where('id', decrypt_id($id))->with('doctor', 'doctor.specialty', 'activeSubscription.plan', 'subscriptions')->first();
        return view('admin.doctors.view', compact('user'));
    }

}
