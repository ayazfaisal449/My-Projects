<?php
namespace App\Helpers;
use Carbon\Carbon;
use Illuminate\Support\Str;

class FileUpload
{
    public static function random_string($limit)
    {
        $token = '';
        $codeAlphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $codeAlphabet .= 'abcdefghijklmnopqrstuvwxyz';
        $codeAlphabet .= '0123456789';
        $max = strlen($codeAlphabet); // edited
        for ($i = 0; $i < $limit; $i++) {
            $token .= $codeAlphabet[random_int(0, $max - 1)];
        }

        return $token;
    }

    public static function FileUpload($image, $folder, $oldImageName = null)
    {
        $name = date('YmdHis') . '-' . Str::uuid() . '.' . $image->getClientOriginalExtension();
        $file_upload_path = public_path('portal/assets/images/' . $folder);

        // Ensure directory exists
        if (!file_exists($file_upload_path)) {
            mkdir($file_upload_path, 0755, true);
        }

        if ($image->move($file_upload_path, $name)) {
            // Delete old image if provided
            if ($oldImageName != null) {
                $filename = $file_upload_path . '/' . $oldImageName;
                if (file_exists($filename)) {
                    unlink($filename);
                }
            }
        }
        return $name;
    }

    public static function FileDelete($image, $folder, $oldImageName = null)
    {
        $file_upload_path = public_path('portal/assets/images/' . $folder);
        $filename = $file_upload_path . '/' . $image;

        if (file_exists($filename)) {
            $image ? unlink($filename) : '';
        }
        return $filename;
    }
}
