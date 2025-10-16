<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StaffDetail extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['user_id', 'contact', 'status'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function supplier()
    {
        return $this->belongsTo(User::class, 'added_by', 'id')->where('type', 'Supplier');
    }
}
