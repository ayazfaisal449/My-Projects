<?php

namespace App\Models;

use App\Models\Communication;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class CommunicationAttachment extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'meta' => 'array'
    ];

    // Belongs to one communication message
    public function communication()
    {
        return $this->belongsTo(Communication::class);
    }

    // Get public URL of the attachment
    public function getFileUrlAttribute()
    {
        return Storage::url($this->storage_path);
    }

    // // Get readable file size
    // public function getFileSizeAttribute()
    // {
    //     return formatBytes($this->size);
    // }
}
