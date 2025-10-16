<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GavelDocument extends Model
{
    use HasFactory;
    protected $fillable = ['session_id', 'client_id', 'case_id', 'deleted_by', 'name','slug', 'url', 'format','current_stage_status','client_action'];


 public function gavelDocument() {

         return $this->belongsTo(DocumentManager::class, 'id', 'gavel_document_id');
    }
}
