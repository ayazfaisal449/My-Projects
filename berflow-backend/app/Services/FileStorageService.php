<?php
namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FileStorageService
{
    /**
     * Store a file for a doctor in the specified directory
     */
    public function storeDoctorFile(int $doctorId, $file, string $directory): string
    {
        $fileName = $this->generateUniqueFileName($file);
        $filePath = "{$directory}/{$doctorId}/{$fileName}";

        Storage::disk('public')->put($filePath, file_get_contents($file));

        return $filePath;
    }

    public function storeHospitalFile(int $hospitalId, $file, string $directory): string
    {
        $fileName = $this->generateUniqueFileName($file);
        $filePath = "{$directory}/{$hospitalId}/{$fileName}";

        Storage::disk('public')->put($filePath, file_get_contents($file));

        return $filePath;
    }

    /**
     * Download a file
     */
    public function downloadFile(string $filePath, string $displayName): StreamedResponse
    {
        return Storage::disk('public')->download($filePath, $displayName);
    }

    /**
     * Check if a file exists
     */
    public function fileExists(string $filePath): bool
    {
        return Storage::disk('public')->exists($filePath);
    }

    /**
     * Delete a file
     */
    public function deleteFile(string $filePath): bool
    {
        if ($this->fileExists($filePath)) {
            return Storage::disk('public')->delete($filePath);
        }
        return false;
    }

    /**
     * Generate a unique file name
     */
    private function generateUniqueFileName($file): string
    {
        return Str::uuid() . '_' . time() . '.' . $file->getClientOriginalExtension();
    }
    public function viewFile(string $filePath, string $displayName, array $headers = []): StreamedResponse
    {
        return Storage::disk('public')->response($filePath, $displayName, [
            'Content-Disposition' => 'inline; filename="' . $displayName . '"',
        ] + $headers);
    }
}
