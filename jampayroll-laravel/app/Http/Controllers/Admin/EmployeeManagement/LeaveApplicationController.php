<?php

namespace App\Http\Controllers\Admin\EmployeeManagement;

use Carbon\Carbon;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;
use App\Models\EmployeeLeaveBalance;
use Illuminate\Support\Facades\Auth;

class LeaveApplicationController extends Controller
{
    public function index()
    {
        $leaveRequests = Auth::user()->leaveRequests()->with(['employee.employeeDetails'])->latest('id')->get();
        return view('admin.employee.leave_application', compact('leaveRequests'));
    }

    public function updateStatus(Request $request, $id) 
    {
        try {
            $id = decrypt_id($id);
            $request->validate(['status' => 'required|in:approved,cancelled']);
            
            $leaveRequest = Auth::user()->leaveRequests()->findOrFail($id);

            if ($leaveRequest->status === $request->status) {
                return response()->json([
                    'success' => true,
                    'type' => 'same_req',
                    'message' => 'Leave request already ' . $request->status
                ]);
            }

            // Calculate leave duration (including both start and end dates)
            $start = Carbon::parse($leaveRequest->start_date);
            $end = Carbon::parse($leaveRequest->end_date);
            $days = $start->diffInDays($end) + 1;

            $employee = $leaveRequest->employee->employeeDetails;
            $leaveTypeId = $leaveRequest->leave_type_id;
            $year = $start->year;

            // Fetch or create the leave balance for the employee
            $balance = EmployeeLeaveBalance::firstOrCreate([
                'employee_id' => $employee->id,
                'leave_type_id' => $leaveTypeId,
                'year' => $year,
            ]);

            if ($request->status === 'approved') {
        
                // Subtract from pending_approval if originally pending
                if ($leaveRequest->status === 'pending') {
                    $balance->pending_approval = max(0, $balance->pending_approval - $days);
                }

                // Add to reserved if leave starts in the future
                if ($start->isFuture()) {
                    $balance->reserved += $days;
                } else {
                    $balance->used += $days;
                }

            } elseif ($request->status === 'cancelled') {
                if ($leaveRequest->status === 'approved') {
                    
                    // Subtract from reserved if it was future leave
                    if ($start->isFuture()) {
                        $balance->reserved = max(0, $balance->reserved - $days);
                    } else {
                        $balance->used = max(0, $balance->used - $days);
                    }

                } elseif ($leaveRequest->status === 'pending') {
                    // Subtract from pending_approval
                    $balance->pending_approval = max(0, $balance->pending_approval - $days);
                }
            }

            $balance->save();

            $leaveRequest->update([
                'status' => $request->status,
                'cancellation_reason' => $request->cancellation_reason
            ]);

            return response()->json([
                'success' => true,
                'type' => 'different',
                'message' => 'Status updated successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function downloadLeaveRequestPdf(Request $request) {
        try {
            $currentPage = $request->input('page', 1);
            $perPage = 10;

            $leaveRequests = LeaveRequest::with(['employee.employeeDetails', 'leaveType'])
                ->latest('id')
                ->paginate($perPage, ['*'], 'page', $currentPage);

            $pdf = Pdf::loadView('admin.employee.pdf-export.requests-pdf', ['requests' => $leaveRequests]);
            return $pdf->download('leave-requests.pdf'); 
            // return $pdf->stream('leave-requests.pdf');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong, please try again later.');
        }
    }
}
