<?php
namespace App\Http\Controllers\Doctor;

use App\Helpers\FileUpload;
use App\Helpers\ResponseMessage;
use App\Http\Controllers\Controller;
use App\Mail\LabCredentialsMail;
use App\Models\AppointmentLabTest;
use App\Models\Lab;
use App\Models\LabReport;
use App\Models\User;
use Exception;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

class LabsController extends Controller
{
    public function index()
    {
        if (auth()->user()->doctor) {
            if (! empty(auth()->user()->added_by)) {
                $userId = auth()->user()->added_by;
            } else {
                $userId = auth()->user()->id;
            }

        } elseif (auth()->user()->type == 'Doctor Nurse' || auth()->user()->type == 'Doctor User') {

            $userId = auth()->user()->added_by;

        }

        $labs = Lab::where('added_by', $userId)->get();

        return view('doctor.labs.index', compact('labs'));
    }
    public function labUserView()
    {
        $user = auth()->user();

        $lab = Lab::where('email', $user->email)->first();

        $appointmentLabTests = AppointmentLabTest::where('lab_id', $lab->id)->with('appointment.patient.user', 'report', 'lab')->get();

        return view('doctor.labs.prescription.index', compact('appointmentLabTests', 'lab'));
    }

    public function store(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if ($user) {
            return back()->with('error', 'A user already exists with this email.' . $request->email);
        }

        try {

            $validated = $request->validate([
                'name'      => 'required|string|max:255',
                'in_charge' => 'required|string|max:255',
                'location'  => 'required|string|max:255',
                'contact'   => 'required',
                'email'     => 'required|string|email|max:255',
            ]);

            DB::beginTransaction();

            $name      = explode(' ', $validated['name']);
            $firstName = $name[0];
            $lastName  = isset($name[1]) ? $name[1] : '';
            $password  = generateSecurePassword();

            $user = User::where('email', $request->email)->first();

            if ($user) {
                return back()->with('error', 'A user already exists with this email.');
            }

            $user = User::create([
                'first_name' => $firstName,
                'last_name'  => $lastName,
                'email'      => strtolower($validated['email']),
                'type'       => 'Lab',
                'added_by'   => auth()->user()->id,
                'password'   => Hash::make($password),
            ]);

            $user->assignRole('lab');

            event(new Registered($user));

            $validated['added_by'] = auth()->user()->id;

            Lab::create($validated);

            DB::commit();

            try {
                Mail::to($user->email)->send(new LabCredentialsMail([
                    'name'     => $user->first_name . ' ' . $user->last_name,
                    'email'    => $user->email,
                    'password' => $password,
                    'loginUrl' => route('login'),
                ]));
            } catch (\Exception $e) {
                // Log email error but don't fail the whole operation
                Log::error('Failed to send Lab credentials email: ' . $e->getMessage());
            }

            return redirect()->route('doctor.labs.index')->with('success', 'Lab Created Successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
    public function updateStatus(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $lab         = Lab::find(decrypt_id($id));
            $lab->status = $request->status;
            $lab->save();
            DB::commit();

            return response()->json(['success' => true]);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to change the status of lab. Please try again later.');
            Log::info('The system is unable to change the status od lab. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }

    public function prescriptionlisting($id)
    {
        $appointmentLabTests = AppointmentLabTest::where('lab_id', decrypt_id($id))->with('appointment.patient.user', 'appointmentLabTestReport')->get();

        $lab = Lab::findOrFail(decrypt_id($id));

        return view('doctor.labs.prescription.index', compact('appointmentLabTests', 'lab'));
    }

    public function reportView($id)
    {
        $appointmentLabTests = AppointmentLabTest::find(decrypt_id($id));

        $report = LabReport::where('appointment_lab_test_id', $appointmentLabTests->id)->first() ?? new LabReport();

        return view('doctor.labs.prescription.view', compact('report', 'appointmentLabTests'));
    }
    public function saveAttachment(Request $request)
    {
        $user   = auth()->user();
        $report = new LabReport();
        $request->validate([
            'attachment' => 'required|file|mimes:jpg,jpeg,png,gif,svg,pdf|max:5120', // max 5MB
        ]);

        try {
            DB::beginTransaction();

            if ($image = $request->file('attachment')) {
                $file = FileUpload::FileUpload($image, 'reports-files/lab_reports');
            }

            if ($user->type == 'Lab') {
                $lab            = Lab::where('email', $user->email)->first();
                $report->lab_id = $lab->id;
            }

            $report->appointment_id          = $request->appointment_id;
            $report->appointment_lab_test_id = $request->appointment_lab_test_id;
            $report->attachments             = $file;
            $report->report_date             = \Carbon\Carbon::now()->format('Y-m-d');
            $report->shared_date             = \Carbon\Carbon::now()->format('Y-m-d');
            $report->status                  = 'Completed';
            $report->test_name               = $request->test_name;
            $report->save();
            DB::commit();

            if (auth()->user()->hasRole('lab')) {
                $appointmentLabTests = AppointmentLabTest::where('id', $report->appointment_lab_test_id)->with('appointment.patient.user', 'report')->first();

                return view('doctor.labs.prescription.view', compact('report', 'appointmentLabTests'));

            } else {

                return redirect()->route('doctor.labs.report.view', encrypt_id($report->appointment_lab_test_id));
            }

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back('error', $e->getMessage());
        }
    }

    public function delete($id)
    {

        try {
            DB::beginTransaction();
            $labTest = AppointmentLabTest::find(decrypt_id($id));
            $labTest->delete();
            DB::commit();

            return back()->with('success', 'Succesfully Deleted');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }

    }
    public function download($filename)
    {
        try {
            $filePath = public_path('portal/assets/upload/reports-files/lab_reports/' . basename($filename));

            if (! file_exists($filePath)) {
                abort(404, 'Report file not found.');
            }

            Session::flash('success', 'Report downloaded successfully.');

            return response()->download($filePath);

        } catch (\Exception $e) {
            Log::error('Report download failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong while downloading the report.');
        }
    }

}
