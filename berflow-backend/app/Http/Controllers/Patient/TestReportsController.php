<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;

class TestReportsController extends Controller
{
    public function index()
    {
        $user = auth()->user()->load('patient.appointments.doctor', 'patient.appointments.labReport.lab', 'patient.appointments.labTests.lab');

        $patient = $user->patient;

        return view('patient.test_reports.index', [
            'patient'  => $patient,
            'user'   => $user,
        ]);
    }


}
