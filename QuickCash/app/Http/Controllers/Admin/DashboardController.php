<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {

        $data = [
            'invoicesCount'       => Invoice::count(),
            'unpaidPaymentsCount' => Invoice::whereNotIn('status', ['paid', 'rejected'])->count(),
            'clientsCount'        => User::role('client')->count()];

        return view('admin.dashboard.index', $data);
    }

}
