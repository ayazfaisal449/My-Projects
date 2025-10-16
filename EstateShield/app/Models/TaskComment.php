<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaskComment extends Model
{
    use HasFactory;
    protected $fillable = [
        'task_id',
        'case_id',
        'posted_by',
        'document_id',
        'comment_stage',
        'message',
        'status',
    ];

    function user()  {

        return $this->belongsTo(User::class, 'posted_by');
    }

    public function document() {
        return $this->belongsTo(Documents::class);
    }
}
