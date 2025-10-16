<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GavelDocumentTracking extends Model
{
    use HasFactory;
     protected $fillable = ['gavel_document_id','action_user_id','stage_status','client_action','comment'];
}
