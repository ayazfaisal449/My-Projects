<?php
namespace App\Http\Controllers\Doctor\Billing;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Eob;
use App\Models\Patient;
use App\Services\FileStorageService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EobController extends Controller
{
    protected FileStorageService $fileStorageService;

    // Allowed file types and max size (10MB)
    private const ALLOWED_MIME_TYPES = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'];
    private const MAX_FILE_SIZE      = 10240; // 10MB in KB

    public function __construct(FileStorageService $fileStorageService)
    {
        $this->fileStorageService = $fileStorageService;
    }

    /**
     * Display a listing of EOBs.
     */
    public function index(): View
    {
        $user = $this->getAuthenticatedUser();

        if (! $user->doctor) {
            abort(403, 'Only doctors can access EOB records');
        }

        $eobs = Eob::with(['patient.user', 'addedBy'])
            ->forDoctor($user->doctor->id)
            ->active()
            ->latest()
            ->get()
            ->map(function ($eob) {
                return $this->appendEobAttributes($eob);
            });
        $doctor = $user->doctor;

        $createdPatients = $doctor->patients()->with('patient')->get();

        $appointmentPatientIds = Appointment::where('doctor_id', $doctor->id)
            ->where('status', '!=', 'Pending')
            ->pluck('patient_id')
            ->unique();

        $patients = Patient::whereIn('id', $appointmentPatientIds)->with('user')->get();

        $appointmentPatients = collect();

        foreach ($patients as $patient) {
            if ($patient->user) {
                $appointmentPatients->push($patient->user);
            }
        }

        $patientsUser = $createdPatients
            ->merge($appointmentPatients)
            ->unique('id')
            ->values();

        return view('doctor.billing.eob.index', [
            'eobs'     => $eobs,
            'patients' => $patientsUser,
        ]);
    }

    /**
     * Store a newly created EOB.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $user = $this->getAuthenticatedUser();

            if (! $user->doctor) {
                return $this->errorResponse('Only doctors can create EOB records', 403);
            }

            $validator = Validator::make($request->all(), [
                'patient_id'  => 'required|exists:patients,id',
                'eob_file'    => [
                    'required',
                    'file',
                    'mimes:' . implode(',', self::ALLOWED_MIME_TYPES),
                    'max:' . self::MAX_FILE_SIZE,
                ],
                'eob_date'    => 'required|date|before_or_equal:today',
                'description' => 'nullable|string|max:1000',
            ]);

            if ($validator->fails()) {
                return $this->validationErrorResponse($validator);
            }

            $patient = Patient::with('user')->findOrFail($request->patient_id);

            $file     = $request->file('eob_file');
            $filePath = $this->fileStorageService->storeDoctorFile(
                $user->doctor->id,
                $file,
                'eobs'
            );

            $eob = Eob::create([
                'doctor_id'     => $user->doctor->id,
                'patient_id'    => $patient->id,
                'patient_name'  => $patient->user->first_name . ' ' . $patient->user->last_name,
                'eob_file_name' => $file->getClientOriginalName(),
                'eob_file_path' => $filePath,
                'eob_file_size' => $file->getSize(),
                'eob_file_type' => $file->getMimeType(),
                'eob_date'      => $request->eob_date,
                'description'   => $request->description,
                'added_by'      => $user->id,
                'status'        => 'active',
            ]);

            return $this->successResponse(
                'EOB uploaded successfully',
                $eob->load(['patient.user', 'addedBy'])
            );

        } catch (Exception $e) {
            return $this->errorResponse('Error uploading EOB: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified EOB.
     */
    public function show(string $eobId): JsonResponse
    {
        try {
            $eob = $this->getAuthorizedEob($eobId);
            return $this->successResponse('EOB retrieved successfully', $this->appendEobAttributes($eob));

        } catch (Exception $e) {
            return $this->errorResponse($e->getMessage(), $e->getCode() ?: 500);
        }
    }

    /**
     * Update the specified EOB.
     */
    public function update(Request $request, string $eobId): JsonResponse
    {
        try {
            $eob  = $this->getAuthorizedEob($eobId);
            $user = $this->getAuthenticatedUser();

            $validator = Validator::make($request->all(), [
                'patient_id'  => 'required|exists:patients,id',
                'eob_file'    => [
                    'nullable',
                    'file',
                    'mimes:' . implode(',', self::ALLOWED_MIME_TYPES),
                    'max:' . self::MAX_FILE_SIZE,
                ],
                'eob_date'    => 'required|date|before_or_equal:today',
                'description' => 'nullable|string|max:1000',
            ]);

            if ($validator->fails()) {
                return $this->validationErrorResponse($validator);
            }

            $patient = Patient::with('user')
                ->findOrFail($request->patient_id);

            $updateData = [
                'patient_id'   => $patient->id,
                'patient_name' => $patient->user->first_name . ' ' . $patient->user->last_name,
                'eob_date'     => $request->eob_date,
                'description'  => $request->description,
            ];

            if ($request->hasFile('eob_file')) {
                // Delete old file
                $this->fileStorageService->deleteFile($eob->eob_file_path);

                // Store new file
                $file     = $request->file('eob_file');
                $filePath = $this->fileStorageService->storeDoctorFile(
                    $user->doctor->id,
                    $file,
                    'eobs'
                );

                $updateData = array_merge($updateData, [
                    'eob_file_name' => $file->getClientOriginalName(),
                    'eob_file_path' => $filePath,
                    'eob_file_size' => $file->getSize(),
                    'eob_file_type' => $file->getMimeType(),
                ]);
            }

            $eob->update($updateData);

            return $this->successResponse(
                'EOB updated successfully',
                $this->appendEobAttributes($eob->fresh())
            );

        } catch (Exception $e) {
            return $this->errorResponse('Error updating EOB: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified EOB.
     */
    public function destroy(string $eobId): JsonResponse
    {
        try {
            $eob = $this->getAuthorizedEob($eobId);

            // Soft delete the record
            $eob->delete();

            return $this->successResponse('EOB deleted successfully');

        } catch (Exception $e) {
            return $this->errorResponse('Error deleting EOB: ' . $e->getMessage());
        }
    }

    /**
     * Download the EOB file.
     */
    public function download(string $eobId): StreamedResponse
    {
        $eob = $this->getAuthorizedEob($eobId);

        if (! $this->fileStorageService->fileExists($eob->eob_file_path)) {
            abort(404, 'File not found');
        }

        return $this->fileStorageService->viewFile(
            $eob->eob_file_path,
            $eob->eob_file_name
        );
    }

    /**
     * Get EOBs for a specific patient.
     */
    public function getPatientEobs(Request $request): JsonResponse
    {
        try {
            $user = $this->getAuthenticatedUser();

            if (! $user->doctor) {
                return $this->errorResponse('Only doctors can access EOB records', 403);
            }

            $validator = Validator::make($request->all(), [
                'patient_id' => 'required|exists:patients,id',
            ]);

            if ($validator->fails()) {
                return $this->validationErrorResponse($validator);
            }

            // Verify patient belongs to doctor
            if (! $user->doctor->patients()->where('patient_id', $request->patient_id)->exists()) {
                return $this->errorResponse('Patient not associated with this doctor', 403);
            }

            $eobs = Eob::with(['patient.user'])
                ->forDoctor($user->doctor->id)
                ->forPatient($request->patient_id)
                ->active()
                ->latest()
                ->get()
                ->map(function ($eob) {
                    return $this->appendEobAttributes($eob);
                });

            return $this->successResponse('Patient EOBs retrieved successfully', $eobs);

        } catch (Exception $e) {
            return $this->errorResponse('Error retrieving patient EOBs: ' . $e->getMessage());
        }
    }

    /**
     * Get authenticated user with proper authorization checks.
     */
    private function getAuthenticatedUser()
    {
        $user = auth()->user();

        if ($user->doctor) {
            return $user;
        }

        if (in_array($user->type, ['Doctor Nurse', 'Doctor User'])) {
            return $user->addedBy;
        }

        abort(403, 'Unauthorized access');
    }

    /**
     * Get authorized EOB record with proper validation.
     */
    private function getAuthorizedEob(string $encryptedId): Eob
    {
        $id   = decrypt_id($encryptedId);
        $eob  = Eob::findOrFail($id);
        $user = $this->getAuthenticatedUser();

        if ($eob->doctor_id !== $user->doctor->id) {
            abort(403, 'Unauthorized access to this EOB record');
        }

        return $eob;
    }

    /**
     * Append formatted attributes to EOB model.
     */
    private function appendEobAttributes(Eob $eob): Eob
    {
        return $eob->append([
            'file_url',
            'formatted_file_size',
            'formatted_eob_date',
            'is_image',
            'is_pdf',
            'is_document',
        ]);
    }

    /**
     * Standard success JSON response.
     */
    private function successResponse(string $message, $data = null): JsonResponse
    {
        $response = [
            'success' => true,
            'message' => $message,
        ];

        if ($data) {
            $response['data'] = $data;
        }

        return response()->json($response);
    }

    /**
     * Standard error JSON response.
     */
    private function errorResponse(string $message, int $status = 500): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
        ], $status);
    }

    /**
     * Standard validation error JSON response.
     */
    private function validationErrorResponse($validator): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Validation failed',
            'errors'  => $validator->errors(),
        ], 422);
    }
}
