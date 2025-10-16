<?php
namespace App\Jobs;

use App\Imports\EmployeesImport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException;

class ProcessEmployeeImport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $filePath;
    protected $userId;
    protected $companyId;
    protected $importId;

    public $timeout = 600; // 10 minutes timeout
    public $tries   = 3;

    /**
     * Create a new job instance.
     */
    public function __construct(string $filePath, int $userId, int $companyId, string $importId)
    {
        $this->filePath  = $filePath;
        $this->userId    = $userId;
        $this->companyId = $companyId;
        $this->importId  = $importId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Update status to processing
        $this->updateStatus('processing', 'Import started');

        try {
            Log::info("Starting employee import for user {$this->userId}, file: {$this->filePath}");

            // Check if file exists
            if (! Storage::exists($this->filePath)) {
                throw new \Exception("Import file not found: {$this->filePath}");
            }

            // Start database transaction for rollback capability
            DB::beginTransaction();

            try {
                // Process the import with optimized queries - pass both userId and companyId
                $import = new EmployeesImport($this->userId, $this->companyId);
                Excel::import($import, Storage::path($this->filePath));

                // If we get here, commit the transaction
                DB::commit();

                $this->updateStatus('completed', 'Import completed successfully');
                Log::info("Employee import completed successfully for user {$this->userId}");

            } catch (ValidationException $e) {
                // Rollback on validation errors
                DB::rollBack();

                $failures     = $e->failures();
                $errorMessage = $this->formatValidationErrors($failures);

                $this->updateStatus('failed', $errorMessage, ['validation_errors' => $failures]);
                Log::error("Employee import validation failed for user {$this->userId}: " . $errorMessage);

                // Clean up file on validation failure (don't retry validation errors)
                if (Storage::exists($this->filePath)) {
                    Storage::delete($this->filePath);
                }

                // Mark job as failed without retrying for validation errors
                $this->fail($e);
                return;

            } catch (\Exception $e) {
                // Rollback on any other errors
                DB::rollBack();
                throw $e; // This will allow retries for non-validation errors
            }

            // Clean up the temporary file on success
            if (Storage::exists($this->filePath)) {
                Storage::delete($this->filePath);
            }

        } catch (\Exception $e) {
            $this->updateStatus('failed', 'Import failed: ' . $e->getMessage());
            Log::error("Employee import failed for user {$this->userId}: " . $e->getMessage());

            // Only clean up file if this is the final attempt or a non-retryable error
            if ($this->attempts() >= $this->tries || Storage::exists($this->filePath)) {
                if (Storage::exists($this->filePath)) {
                    Storage::delete($this->filePath);
                }
            }

            throw $e; // Re-throw to mark job as failed
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error("Employee import job failed permanently for user {$this->userId}: " . $exception->getMessage());

        $this->updateStatus('failed', 'Import failed permanently: ' . $exception->getMessage());

        // Always clean up the temporary file when job fails permanently
        if (Storage::exists($this->filePath)) {
            Storage::delete($this->filePath);
        }
    }

    /**
     * Update import status
     */
    private function updateStatus(string $status, string $message, array $data = []): void
    {
        $statusData = [
            'status'     => $status,
            'message'    => $message,
            'updated_at' => now(),
        ];

        if (! empty($data)) {
            $statusData['data'] = $data;
        }

        Cache::put("import_status_{$this->importId}", $statusData, 3600); // Cache for 1 hour
    }

    /**
     * Format validation errors for display
     */
    private function formatValidationErrors(array $failures): string
    {
        $errors = [];
        foreach ($failures as $failure) {
            $errors[] = "Row {$failure->row()}: " . implode(', ', $failure->errors());
        }

        return implode('; ', array_slice($errors, 0, 10)) . (count($errors) > 10 ? '... and more' : '');
    }
}
