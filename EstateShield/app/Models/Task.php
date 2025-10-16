<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;
    protected $fillable = [
        'case_id',
        'title',
        'assign_by',
        'assign_to',
        'due_date',
        'description',
        'status',
        'task_stage'
    ];


    public function notifications()
    {
        return $this->morphMany(Notification::class, 'notificationable');
    }
    public function taskComment() {
        return $this->hasMany(TaskComment::class);
    }
    function assignTo()  {

        return $this->belongsTo(User::class, 'assign_to');
    }
    function assignBy()  {

        return $this->belongsTo(User::class, 'assign_by');
    }
    function caseName()  {

        return $this->belongsTo(ClientCase::class, 'case_id');
    }
}
