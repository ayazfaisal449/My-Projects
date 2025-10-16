<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaseNote extends Model
{
    use HasFactory;
    protected $fillable = [
        'case_id',
        'added_by',
        'note',
    ];

    function user()  {

        return $this->belongsTo(User::class, 'added_by');
    }
}
