<?php

namespace App\Models;

use App\Models\User;
use App\Models\Service;
use App\Models\PaymentMethod;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Supplier extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['status', 'supplier_type', 'payment_method_id', 'name', 'email', 'contact_no', 'description', 'address', 'country_id', 'city_id', 'state_id', 'zip_code', 'allow_access', 'supplier_pay_in_advance', 'added_by', 'user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function paymentMethod()
    {
        return $this->hasOne(PaymentMethod::class, 'id');
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'supplier_service');
    }

    public function serviceInfo()
    {
        return $this->hasMany(SupplierService::class, 'supplier_id', 'id');
    }

    public function staffMembers()
    {
        return $this->hasMany(User::class, 'added_by', 'user_id')->where('type', 'Staff');
    }
}
