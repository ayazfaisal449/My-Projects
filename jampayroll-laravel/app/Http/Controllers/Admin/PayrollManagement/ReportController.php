<?php

namespace App\Http\Controllers\Admin\PayrollManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        return view('admin.payrolls.reports.index');
    }
}
