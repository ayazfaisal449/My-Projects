<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportedQuestions extends Model
{
    use HasFactory;
    protected $fillable = [
        'question_id',
        'user_id',
    ];

    // one to many with questions
    public function questions()
    {
        return $this->belongsTo(QuestionBank::class,'question_id','id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id','id');
    }
}
