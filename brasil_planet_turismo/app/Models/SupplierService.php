<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SupplierService extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'supplier_service';
    protected $fillable = ['supplier_id','service_id','service','start_time','end_time','price'];

    public function SupplierInfo()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function ServiceInfo()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }
}
