<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Eob extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'hospital_id',
        'doctor_id',
        'patient_id',
        'patient_name',
        'eob_file_name',
        'eob_file_path',
        'eob_file_size',
        'eob_file_type',
        'eob_date',
        'description',
        'status',
        'added_by',
    ];

    protected $casts = [
        'eob_date'   => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $appends = [
        'file_url',
        'formatted_file_size',
        'formatted_eob_date',
        'is_image',
        'is_pdf',
        'is_document',
        'file_icon',
    ];

    // File type constants
    public const IMAGE_MIME_TYPES = [
        'image/jpeg',
        'image/png',
        'image/gif',
        'image/webp',
        'image/svg+xml',
    ];

    public const PDF_MIME_TYPES = [
        'application/pdf',
    ];

    public const DOCUMENT_MIME_TYPES = [
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.ms-excel',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'application/vnd.ms-powerpoint',
        'application/vnd.openxmlformats-officedocument.presentationml.presentation',
        'text/plain',
        'text/csv',
    ];

    /**
     * Get the hospital that owns the EOB.
     */
    public function hospital(): BelongsTo
    {
        return $this->belongsTo(Hospital::class, 'hospital_id');
    }

    /**
     * Get the patient that owns the EOB.
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }

    /**
     * Get the user who created the EOB.
     */
    public function addedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    /**
     * Get the full file URL for the EOB document.
     */
    public function getFileUrlAttribute(): string
    {
        return Storage::disk('public')->url($this->eob_file_path);
    }

    /**
     * Get formatted file size.
     */
    public function getFormattedFileSizeAttribute(): string
    {
        if (! $this->eob_file_size) {
            return '0 B';
        }

        $bytes = floatval($this->eob_file_size);
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        for ($i = 0; $bytes >= 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, 2) . ' ' . $units[$i];
    }

    /**
     * Get formatted EOB date.
     */
    public function getFormattedEobDateAttribute(): string
    {
        return $this->eob_date->format('m/d/Y');
    }

    /**
     * Check if the file is an image.
     */
    public function getIsImageAttribute(): bool
    {
        return in_array($this->eob_file_type, self::IMAGE_MIME_TYPES);
    }

    /**
     * Check if the file is a PDF.
     */
    public function getIsPdfAttribute(): bool
    {
        return in_array($this->eob_file_type, self::PDF_MIME_TYPES);
    }

    /**
     * Check if the file is a document.
     */
    public function getIsDocumentAttribute(): bool
    {
        return in_array($this->eob_file_type, self::DOCUMENT_MIME_TYPES);
    }

    /**
     * Get appropriate icon for the file type.
     */
    public function getFileIconAttribute(): string
    {
        if ($this->is_image) {
            return 'image';
        }

        if ($this->is_pdf) {
            return 'picture_as_pdf';
        }

        if ($this->is_document) {
            return 'description';
        }

        return 'insert_drive_file';
    }

    /**
     * Scope to filter by hospital.
     */
    public function scopeForHospital($query, $hospitalId)
    {
        return $query->where('hospital_id', $hospitalId);
    }

    /**
     * Scope to filter by patient.
     */
    public function scopeForPatient($query, $patientId)
    {
        return $query->where('patient_id', $patientId);
    }

    /**
     * Scope to filter by doctor.
     */
    public function scopeForDoctor($query, $doctorId)
    {
        return $query->where('doctor_id', $doctorId);
    }

    /**
     * Scope to filter active records.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope to order by latest EOB date.
     */
    public function scopeLatest($query)
    {
        return $query->orderBy('eob_date', 'desc')
            ->orderBy('created_at', 'desc');
    }

    /**
     * Delete the associated file when the EOB is deleted.
     */
    protected static function booted()
    {
        static::deleted(function ($eob) {
            if ($eob->eob_file_path && Storage::disk('public')->exists($eob->eob_file_path)) {
                Storage::disk('public')->delete($eob->eob_file_path);
            }
        });
    }
}
