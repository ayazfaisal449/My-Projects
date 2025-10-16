<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Templates extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'added_by',
        'details',
        'status',
    ];
    public function clientCases()
    {
        return $this->belongsToMany(ClientCase::class, 'case_template_selected', 'template_id', 'case_id')
        ->withPivot('is_attroney_approved','is_approval_send','is_client_approved','mark_complete'); // Specify more pivot columns here
    }
}
