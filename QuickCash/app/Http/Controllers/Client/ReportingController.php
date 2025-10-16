<?php
namespace App\Http\Controllers\Client;

use App\Exports\InvoicesExport;
use App\Exports\PaymentsExport;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class ReportingController extends Controller
{
    public function index()
    {

        return view('client.reporting.index');
    }
    public function getInvoices(Request $request)
    {
        try {
            // Log the incoming request for debugging
            \Log::info('Invoice DataTable Request:', [
                'all_params' => $request->all(),
                'method'     => $request->method(),
                'url'        => $request->fullUrl(),
            ]);

            $user = Auth::user();

            // Start with base query
            $query = $user->invoices()
                ->leftJoin('brokers', 'invoices.broker_id', '=', 'brokers.id')
                ->select([
                    'invoices.id',
                    'invoices.invoice_no',
                    'invoices.created_at',
                    'invoices.due_date',
                    'invoices.customer_name',
                    'invoices.amount',
                    'invoices.currency',
                    'invoices.status',
                    'brokers.code as broker_code',
                ]);

            // Get total count
            $totalRecords = $user->invoices()->count();

            // Handle search
            $search = $request->get('search', '');
            if (! empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('invoices.invoice_no', 'LIKE', "%{$search}%")
                        ->orWhere('invoices.customer_name', 'LIKE', "%{$search}%")
                        ->orWhere('invoices.status', 'LIKE', "%{$search}%")
                        ->orWhere('brokers.code', 'LIKE', "%{$search}%");
                });
            }

            // Get filtered count
            $filteredRecords = $query->count();

            // Handle ordering
            $order = $request->get('order', []);
            if (! empty($order) && is_array($order)) {
                // Simple ordering by first column
                $query->orderBy('invoices.created_at', 'desc');
            } else {
                $query->orderBy('invoices.created_at', 'desc');
            }

            // Handle pagination
            $start  = (int) $request->get('start', 0);
            $length = (int) $request->get('length', 10);
            $query->skip($start)->take($length);

            // Get results
            $invoices = $query->get();

            // Format response
            $response = [
                'success'         => true,
                'draw'            => (int) $request->get('draw', 1),
                'recordsTotal'    => $totalRecords,
                'recordsFiltered' => $filteredRecords,
                'data'            => $invoices->map(function ($invoice) {
                    return [
                        'id'            => $invoice->id,
                        'broker_code'   => $invoice->broker_code ?? 'N/A',
                        'invoice_no'    => $invoice->invoice_no,
                        'invoice_date'  => $invoice->created_at
                        ? $invoice->created_at->format('m/d/Y')
                        : 'N/A',
                        'due_date'      => $invoice->due_date
                        ? \Carbon\Carbon::parse($invoice->due_date)->format('m/d/Y')
                        : 'N/A',
                        'customer_name' => $invoice->customer_name,
                        'amount'        => (float) $invoice->amount,
                        'currency'      => $invoice->currency,
                        'status'        => $invoice->status,
                    ];
                })->toArray(),
            ];

            \Log::info('Invoice DataTable Response:', $response);
            return response()->json($response);

        } catch (\Exception $e) {
            \Log::error('Invoice DataTable Error:', [
                'message' => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'error'   => 'Failed to load invoices',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function getPayments(Request $request)
    {
        try {
            // Debug logging
            \Log::info('Payments DataTable Request:', $request->all());

            $user = Auth::user();

            $query = $user->payments()
                ->with(['invoice', 'invoice.broker'])
                ->select([
                    'payments.id',
                    'payments.advance_received',
                    'payments.factoring_fee',
                    'payments.final_amount',
                    'payments.payment_date',
                    'payments.customer_payment_date',
                    'payments.status',
                    'invoices.invoice_no',
                    'invoices.amount as invoice_amount',
                ])
                ->leftJoin('invoices', 'payments.invoice_id', '=', 'invoices.id');

            // Get total records count BEFORE applying filters
            $totalRecords = $user->payments()->count();

            // Handle search functionality
            if ($request->has('search')) {
                $search = $request->input('search.value');
                if (! empty($search)) {
                    $query->where(function ($q) use ($search) {
                        $q->where('invoices.invoice_no', 'like', "%$search%")
                            ->orWhere('payments.status', 'like', "%$search%");
                    });
                }
            }

            // Get filtered records count AFTER applying search
            $filteredRecords = $query->count();

            // Apply ordering
            if ($request->has('order')) {
                $orderColumn    = $request->input('order.0.column');
                $orderDirection = $request->input('order.0.dir');

                // Define column mapping for proper ordering
                $columns = [
                    0 => 'payments.id',
                    1 => 'invoices.invoice_no',
                    2 => 'payments.advance_received',
                    3 => 'payments.factoring_fee',
                    4 => 'payments.final_amount', // remaining_balance calculated, use final_amount for ordering
                    5 => 'payments.final_amount',
                    6 => 'payments.status',
                    7 => 'payments.payment_date',
                    8 => 'payments.customer_payment_date',
                ];

                if (isset($columns[$orderColumn])) {
                    $query->orderBy($columns[$orderColumn], $orderDirection);
                }
            } else {
                // Default ordering
                $query->orderBy('payments.payment_date', 'desc');
            }

            // Apply pagination
            if ($request->has('start') && $request->has('length')) {
                $query->offset($request->input('start'))
                    ->limit($request->input('length'));
            }

            $payments = $query->get();

            $response = [
                'success'         => true,
                'draw'            => (int) $request->input('draw', 1),
                'recordsTotal'    => $totalRecords,
                'recordsFiltered' => $filteredRecords, // Use actual filtered count
                'data'            => $payments->map(function ($payment) {
                    $fee_amount = ($payment->invoice_amount * $payment->factoring_fee / 100);
                    $remaining  = $payment->invoice_amount - $payment->advance_received - $fee_amount - $payment->final_amount;
                    return [
                        'id'                    => $payment->id,
                        'invoice_no'            => $payment->invoice_no ?? 'N/A', // Use joined data
                        'advance_received'      => (float) $payment->advance_received,
                        'factoring_fee'         => (float) $payment->factoring_fee,
                        'remaining_balance'     => (float) ($remaining ?? 0),
                        'final_amount'          => (float) $payment->final_amount,
                        'status'                => $payment->status,
                        'payment_date'          => $payment->payment_date
                        ? \Carbon\Carbon::parse($payment->payment_date)->format('m/d/Y')
                        : 'N/A',
                        'customer_payment_date' => $payment->customer_payment_date
                        ? \Carbon\Carbon::parse($payment->customer_payment_date)->format('m/d/Y')
                        : 'N/A',
                    ];
                })->toArray(),
            ];

            \Log::info('Payments DataTable Response:', $response);
            return response()->json($response);

        } catch (\Exception $e) {
            \Log::error('Payments DataTable Error:', [
                'message' => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'error'   => 'Failed to load payments',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
    public function exportInvoices()
    {
        try {
            $user     = Auth::user();
            $invoices = $user->invoices()->get();
            $invoices->load('broker');
            return Excel::download(
                new InvoicesExport($invoices), // Pass the collection of invoices
                'invoices-' . now()->format('Y-m-d') . '.xlsx'
            );
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to export invoices: ' . $e->getMessage());
        }
    }

    public function exportPayments()
    {
        try {
            $user     = Auth::user();
            $payments = $user->payments()->get();

            return Excel::download(
                new PaymentsExport($payments), // Pass the collection of payments
                'payments-' . now()->format('Y-m-d') . '.xlsx'
            );
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to export payments: ' . $e->getMessage());
        }
    }
}
