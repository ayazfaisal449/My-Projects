<?php
namespace App\Http\Controllers\Hospital\Billing;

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

    private const ALLOWED_MIME_TYPES = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'];
    private const MAX_FILE_SIZE      = 10240;

    public function __construct(FileStorageService $fileStorageService)
    {
        $this->fileStorageService = $fileStorageService;
    }

    /**
     * Display a listing of EOBs.
     */
    public function index(): View
    {
        $user     = $this->getAuthenticatedUser();
        $hospital = $user->hospital;

        $eobs = Eob::with(['patient.user', 'addedBy'])
            ->forHospital($hospital->id)
            ->active()
            ->latest()
            ->get()
            ->map(function ($eob) {
                return $this->appendEobAttributes($eob);
            });

        if ($hospital) {
            // Get all doctors of this hospital with their patients and user relation
            $doctors = $hospital->doctors()->with('doctor.patients')->get();

            // Collect patients directly created by doctors
            $doctorCreatedPatients = collect();
            foreach ($doctors as $doctor) {
                foreach ($doctor->doctor->patients as $patient) {
                    if ($patient) {
                        $doctorCreatedPatients->push($patient);
                    }
                }
            }
            // Patients from appointments

            $doctorIds = $hospital->doctors()
                ->with('doctor')
                ->get()
                ->pluck('doctor.id')
                ->filter()
                ->toArray();

            $appointmentPatientIds = Appointment::whereIn('doctor_id', $doctorIds)
                ->where('status', '!=', 'Pending')
                ->pluck('patient_id')
                ->unique();

            $appointmentPatients = Patient::whereIn('id', $appointmentPatientIds)
                ->with('user')
                ->get()
                ->pluck('user')
                ->filter();

            $hospitalCreatedPatients = $hospital?->patients()?->with('patient')?->get();
            // Merge and remove duplicates
            $patientsUser = $doctorCreatedPatients
                ->merge($appointmentPatients)->merge($hospitalCreatedPatients)
                ->unique('id')
                ->values();
        }

        return view('hospital.billing.eob.index', [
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
            $user     = $this->getAuthenticatedUser();
            $hospital = $user->hospital;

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
            $filePath = $this->fileStorageService->storeHospitalFile(
                $hospital->id,
                $file,
                'eobs'
            );

            $eob = Eob::create([
                'hospital_id'   => $hospital->id,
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
    public function show(string $encryptedId): JsonResponse
    {
        try {
            $eob = $this->getAuthorizedEob($encryptedId);
            return $this->successResponse(
                'EOB retrieved successfully',
                $this->appendEobAttributes($eob)
            );
        } catch (Exception $e) {
            return $this->errorResponse($e->getMessage(), $e->getCode() ?: 500);
        }
    }

    /**
     * Update the specified EOB.
     */
    public function update(Request $request, string $encryptedId): JsonResponse
    {
        try {
            $eob      = $this->getAuthorizedEob($encryptedId);
            $user     = $this->getAuthenticatedUser();
            $hospital = $user->hospital;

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

            $patient = Patient::with('user')->findOrFail($request->patient_id);

            $updateData = [
                'patient_id'   => $patient->id,
                'patient_name' => $patient->user->first_name . ' ' . $patient->user->last_name,
                'eob_date'     => $request->eob_date,
                'description'  => $request->description,
            ];

            if ($request->hasFile('eob_file')) {
                $this->fileStorageService->deleteFile($eob->eob_file_path);

                $file     = $request->file('eob_file');
                $filePath = $this->fileStorageService->storeHospitalFile(
                    $hospital->id,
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
    public function destroy(string $encryptedId): JsonResponse
    {
        try {
            $eob = $this->getAuthorizedEob($encryptedId);
            $eob->delete();

            return $this->successResponse('EOB deleted successfully');

        } catch (Exception $e) {
            return $this->errorResponse('Error deleting EOB: ' . $e->getMessage());
        }
    }

    /**
     * Download the EOB file.
     */
    public function download(string $encryptedId): StreamedResponse
    {
        $eob = $this->getAuthorizedEob($encryptedId);

        if (! $this->fileStorageService->fileExists($eob->eob_file_path)) {
            abort(404, 'File not found');
        }

        return $this->fileStorageService->viewFile(
            $eob->eob_file_path,
            $eob->eob_file_name
        );
    }

    /**
     * Get authorized EOB record with decryption
     */
    private function getAuthorizedEob(string $encryptedId): Eob
    {
        $id   = decrypt_id($encryptedId);
        $eob  = Eob::findOrFail($id);
        $user = $this->getAuthenticatedUser();

        if ($eob->hospital_id !== $user->hospital->id) {
            abort(403, 'Unauthorized access to this EOB record');
        }

        return $eob;
    }
    private function getAuthenticatedUser()
    {
        $user = auth()->user();

        if ($user->hospital) {
            return $user;
        }

        if (in_array($user->type, ['Hospital Nurse', 'Hospital User'])) {
            return $user->addedBy;
        }

        abort(403, 'Unauthorized access');
    }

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
