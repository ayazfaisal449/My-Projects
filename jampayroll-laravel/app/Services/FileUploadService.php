<?php

namespace App\Services;

use Exception;
use function md5;
use function microtime;

use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class FileUploadService
{
    public static function upload(UploadedFile $file, $path = 'documents')
    {
        try {
            $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME).' '.rand(0000000,9999999)).'.'.$file->getClientOriginalExtension();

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
        return response()->download($path);
    }

    public static function view($path) 
    {
        return response()->file($path);
    }
}