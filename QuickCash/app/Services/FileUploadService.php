<?php
namespace App\Services;

use Exception;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileUploadService
{
    public static function upload(UploadedFile $file, $path = 'documents')
    {
        try {
            $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME) . ' ' . rand(0000000, 9999999)) . '.' . $file->getClientOriginalExtension();

            Storage::disk('public')->putFileAs($path, $file, $name);
            $file->uploaded_name = $name;
            $file->uploaded_path = 'storage/' . $path;

            return $file;
        } catch (Exception $exception) {
            return null;
        }
    }

    public static function delete($path = 'documents/')
    {
        try {
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
            return true;
        } catch (Exception $exception) {
            return null;
        }
    }

    public static function download($path)
    {
        try {
            // Remove 'storage/' prefix if it exists
            $storagePath = str_replace('storage/', '', $path);

            // Verify file exists
            if (! Storage::disk('public')->exists($storagePath)) {
                abort(404, 'File not found');
            }

            // Get the original name from the path if needed
            $originalName = basename($path);

            // Return the download response
            return Storage::disk('public')->download($storagePath, $originalName);
        } catch (Exception $exception) {
            abort(404, 'File could not be downloaded');
        }
    }

    public static function view($path)
    {
        try {
            // Remove 'storage/' prefix if it exists
            $storagePath = str_replace('storage/', '', $path);

            // Get full filesystem path
            $fullPath = Storage::disk('public')->path($storagePath);

            // Verify file exists
            if (! Storage::disk('public')->exists($storagePath)) {
                abort(404, 'File not found');
            }

            return response()->file($fullPath);
        } catch (Exception $exception) {
            abort(404, 'File could not be displayed');
        }
    }

}
