<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @method static find($id)
 */
class Itinerary extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name', 'added_by'];
}
