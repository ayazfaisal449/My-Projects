<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\File;

class LabReport extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];

    public function lab()
    {
        return $this->belongsTo(Lab::class, 'lab_id');
    }

    public function getReport(): string
    {
        $labReport = $this?->attachments ?? null;
        $path     = public_path("portal/assets/upload/reports-files/lab_reports/{$labReport}");

        if (! empty($labReport) && File::exists($path)) {
            return asset("portal/assets/upload/reports-files/lab_reports/{$labReport}");
        }

        return '';
    }
}
