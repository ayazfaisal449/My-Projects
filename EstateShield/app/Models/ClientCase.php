<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientCase extends Model
{
    use HasFactory;
    protected $fillable = [
        'case_number',
        'case_name',
        'close_date',
        'case_type_id',
        'manager_id',
        'advisor_id',
        'attorney_id',
        'added_by',
        'client_id',
        'case_stage',
        'status'
    ];

    public function notifications()
    {
        return $this->morphMany(Notification::class, 'notificationable');
    }

    public function templates()
    {
        return $this->belongsToMany(Templates::class, 'case_template_selected', 'case_id', 'template_id')
        ->withPivot('id','is_temp_generate','is_attroney_approved','is_approval_send','attorney_bypass_approval','is_client_approved','is_pdfgenerate','mark_complete','created_at','updated_at'); // Specify more pivot columns here
    }
    public function gavelDocuments()
    {
        return $this->hasMany(GavelDocument::class,'case_id','id'); // Specify more pivot columns here
    }
    function manager()  {

        return $this->belongsTo(User::class, 'manager_id', 'id');
    }
    function advisor()  {
        return $this->belongsTo(User::class, 'advisor_id', 'id');

    }
    function attorney()  {
        return $this->belongsTo(User::class, 'attorney_id', 'id');

    }
    function client()  {
        return $this->belongsTo(User::class, 'client_id', 'id');

    }
    function caseType()  {
        return $this->belongsTo(Plan::class, 'case_type_id', 'id');

    }
    function user()  {
        return $this->belongsTo(User::class, 'added_by', 'id');

    }

    public function tasks() {
        return $this->hasMany(Task::class, 'case_id', 'id');
    }

}
