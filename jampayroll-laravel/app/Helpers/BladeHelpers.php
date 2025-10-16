<?php 

use App\Enums\RoleEnum;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Crypt;

function getFullName() 
{
    $user = auth()->user();
    if ($user && $user->hasRole(RoleEnum::EMPLOYEE->value)) {
        return $user->employee ? Str::limit(ucfirst($user->employee->first_name) . ' ' . ucfirst($user->employee->last_name),13,'...') : 'N/A';
    }
    return $user && $user->name != null ? Str::limit($user->name,13,'...') : 'N/A';
}

function getProfileImage() 
{
    $user = auth()->user();
    if ($user && $user->hasRole(RoleEnum::EMPLOYEE->value)) {
        return $user->documents()->where('type','emp_profile')->exists() ? asset($user->documents()->where('type','emp_profile')->value('path')) : asset('assets/img/default/default-images.jpg');
    }
    return $user->documents()->where('type','company_profile')->exists() ? asset($user->documents()->where('type','company_profile')->value('path')) : asset('assets/img/default/default-images.jpg');
}


function getRole() 
{
    $roleName = auth()->user()->roles->first()->name;
    $role = Role::findByName($roleName);
    return $role;
}

function isAdmin() 
{
    return auth()->user()->hasRole(RoleEnum::ADMIN->value);
}

function jobStatusClass($status,$prefix = '')
{
    return match ($status) {
        'in_progress' => $prefix . 'info',    
        'closed'      => $prefix . 'danger',
        'pending'     => $prefix . 'warning',
        default       => $prefix . 'success',
    };
}

function jobStatusIcon($status)
{
    return match ($status) {
        'in_progress' =>  'fa fa-dots',
        'closed'      =>  'fa fa-close',
        'pending'     =>  'fa fa-clock',
        default       =>  'fa fa-check-circle',
    };
}

function highlightApplication($status)
{
    return match ($status) {
        'applied' => 'bg-success-light',         
        'shortlisted' => 'bg-warning-light',      
        'first_interview' => 'bg-info-light',     
        'second_interview' => 'bg-primary-light', 
        'offering' => 'bg-purple-light',          
        'hired' => 'bg-success',                  
        'rejected' => 'bg-danger-light',          
    };
}

function encrypt_id($id)
{
    return Crypt::encryptString($id);
}

function decrypt_id($encryptedId)
{
    try {
        return Crypt::decryptString($encryptedId);
    } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
        return null;
    }
}

function evaluationTypes() {
    return [
        'self_evaluation' => 'Self Evaluation',
        'peer_evaluation' => 'Peer Evaluation',
        'manager_evaluation' => 'Manager Evaluation',
        // 'hr_evaluation' => 'HR Evaluation',
    ];
}


function answerTypes() {
    return [
        'input' => 'Input',
        'radio' => 'Radio (Single)',
        'checkbox' => 'Checkbox (Multiple)',
    ];
}