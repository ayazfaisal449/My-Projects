<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DocumentManager extends Model
{
    use HasFactory,SoftDeletes;
    protected $fillable = [
        'name',
        'file_type',
        'file',
        'document_type',
        'is_signed',
        'added_by',
        'client_id',
        'case_id',
        'selected_temp_id',
        'gavel_document_id',
    ];

}
