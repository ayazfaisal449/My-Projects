<?php
namespace App\Http\Controllers\Admin;

use App\Exports\AdminReportExport;
use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ReportingController extends Controller
{
    public function invoices(Request $request)
    {
        $query = DB::table('invoices')
            ->select('id', 'invoice_no', 'created_at as invoice_date', 'due_date',
                'customer_name', 'amount', 'currency', 'status');

        if ($request->has('invoice_no') && $request->invoice_no != '') {
            $query->where('invoice_no', 'like', '%' . $request->invoice_no . '%');
        }

        if ($request->has('customer_name') && $request->customer_name != '') {
            $query->where('customer_name', 'like', '%' . $request->customer_name . '%');
        }

        if ($request->has('date') && $request->date != '') {
            $query->whereDate('created_at', $request->date);
        }
        $invoiceNumbers = Invoice::query()
            ->select('id', 'invoice_no')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($invoice) {
                return [
                    'id'   => $invoice->id,
                    'text' => $invoice->invoice_no,
                ];
            });
        $invoices = $query->orderBy('created_at', 'desc')->get();

        return view('admin.reporting.invoices', compact('invoices', 'invoiceNumbers'));
    }
    public function payments(Request $request)
    {
        $query = DB::table('payments')
            ->join('users', 'payments.user_id', '=', 'users.id')
            ->join('invoices', 'payments.invoice_id', '=', 'invoices.id')
            ->select(
                'payments.*',
                'users.first_name',
                'users.last_name',
                'invoices.invoice_no',
                'invoices.amount',
                'invoices.currency'
            )
            ->orderBy('payments.created_at', 'desc');

        if ($request->has('date') && $request->date != '') {
            $query->whereDate('payments.payment_date', $request->date);
        }

        $payments = $query->get();

        return view('admin.reporting.payments', compact('payments'));
    }
    public function clients()
    {
        $clients = User::role('client')->with('businessInformation')->orderBy('created_at', 'desc')->get();
        return view('admin.reporting.clients', compact('clients'));
    }
    public function export(Request $request)
    {
        $type = $request->input('type');

        try {
            switch ($type) {
                case 'invoice':
                    $query = Invoice::query()->with('broker');

                    if ($request->has('invoice_no')) {
                        $query->where('invoice_no', $request->invoice_no);
                    }

                    if ($request->has('date')) {
                        $query->whereDate('invoice_date', Carbon::parse($request->date));
                    }

                    $data     = $query->get();
                    $fileName = 'invoices-' . now()->format('Y-m-d') . '.xlsx';
                    break;

                case 'payment':
                    $query = DB::table('payments')
                        ->join('users', 'payments.user_id', '=', 'users.id')
                        ->join('invoices', 'payments.invoice_id', '=', 'invoices.id')->select(
                        'payments.*',
                        'users.first_name',
                        'users.last_name',
                        'invoices.invoice_no',
                        'invoices.amount',
                        'invoices.currency'
                    );

                    if ($request->has('date')) {
                        $query->whereDate('payments.payment_date', Carbon::parse($request->date));
                    }

                    $data     = $query->get();
                    $fileName = 'payments-' . now()->format('Y-m-d') . '.xlsx';
                    break;

                case 'client':
                default:
                    $data     = User::role('client')->with('businessInformation')->get();
                    $fileName = 'clients-' . now()->format('Y-m-d') . '.xlsx';
                    break;
            }

            return Excel::download(
                new AdminReportExport($data, $type),
                $fileName
            );

        } catch (\Exception $e) {
            return back()->with('error', "Failed to export {$type} data: " . $e->getMessage());
        }
    }

}
