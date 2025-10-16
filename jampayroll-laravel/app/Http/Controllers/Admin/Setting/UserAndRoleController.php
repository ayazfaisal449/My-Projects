<?php

namespace App\Http\Controllers\Admin\Setting;

use App\Models\User;
use App\Helpers\InitS;
use App\Mail\UserInviteMail;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class UserAndRoleController extends Controller
{
    public function index() 
    {
        $company_id = InitS::getCompanyId();
        $user_id = InitS::getUserId();

        $roleQuery = Role::where('company_id', $company_id)->orderBy('name');
        $roles = $roleQuery->latest('id')->get();
        
        $rolesArray = $roleQuery->pluck('name')->toArray();
        $users = User::role($rolesArray)->where('company_id',$user_id)->latest()->get();

        return view('admin.settings.user_and_role', compact('roles', 'users'));
    }

    public function create() 
    {
        return view('admin.settings.create-role');
    }

    public function store(Request $request) 
    { 
        $company_id = InitS::getCompanyId();
        $request->validate([
            'name' => [
                'required',
                Rule::unique('roles')->where(function ($query) use($company_id) {
                    return $query->where('company_id', $company_id);
                }),
            ],
            'description' => 'required',
            'permissions' => 'required|array|min:1',
        ]);

        try {
            $role = Role::create([
                'company_id' => $company_id,
                'created_by' => auth()->id(),
                'name' => trim($request->name.'-'.auth()->id()),
                'description' => $request->description,
                'guard_name' => 'web',
            ]);
            $role->givePermissionTo($request->permissions);
            return to_route('settings.users.roles')->with('success', 'Role created successfully');
        } catch (\Exception $th) {
            return to_route('settings.users.roles')->with('error', 'Something went wrong');
        }
    }

    public function edit($id) 
    {
        try {
            $role = Role::find($id);
            $selectedPermissions = $role->permissions->pluck('name')->toArray();
            return view('admin.settings.edit-role', compact('role','selectedPermissions'));
        } catch (\Exception $e) {
            return to_route('settings.users.roles')->with('error', 'Something went wrong');
        }
    }

    public function update(Request $request, $id) 
    {
        $user_id = InitS::getUserId();
        $request->validate([
            'name' => [
                'required',
                Rule::unique('roles')->ignore($id)->where(function ($query) use($user_id) {
                    return $query->where('created_by', $user_id);
                }),
            ],
            'description' => 'required',
            'permissions' => 'required|array|min:1',
        ]);

        try {
            $role = Role::findOrFail($id);

            $role->update([
                'name' => trim(ucfirst($request->input('name')) . '-' . $user_id),
                'description' => $request->description,
            ]);
            $role->syncPermissions($request->permissions);

            return to_route('settings.users.roles')->with('success', 'Role updated successfully');
        } catch (\Exception $e) {
            return to_route('settings.users.roles')->with('error', 'Something went wrong');
        }
    }

    public function destroy($id) 
    {
        try {
            $user_id = InitS::getUserId();
            $role = Role::findOrFail($id);
            User::role($role)->where('company_id',$user_id)->delete();
            $role->delete();
            return to_route('settings.users.roles')->with('success', 'Role deleted successfully');
        } catch (\Exception $e) {
            return to_route('settings.users.roles')->with('error', 'Something went wrong');
        }
    }

    public function sendInvite(Request $request) 
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|exists:roles,name',
        ]);
        try {
            $user_id = InitS::getUserId();
            $password = uniqid();
            $user = User::create([
                'company_id' => $user_id,
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'password' => Hash::make($password),
                'verify' => '1',
            ]);
            $user->assignRole($request->input('role'));
            Mail::to($user->email)->send(new UserInviteMail($user, $password));
            return to_route('settings.users.roles')->with('success', 'Invitation sent successfully');
        } catch (\Exception $e) {
            return to_route('settings.users.roles')->with('error', 'Something went wrong');
        }
    }

    public function updateInvite(Request $request,$id) 
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$id,
            'role' => 'required|exists:roles,name',
        ]);
        try {
            $user = User::findOrFail($id);
            $user->update([
                'name' => $request->input('name'),
                'email' => $request->input('email'),
            ]);
            $user->syncRoles($request->input('role'));
            return to_route('settings.users.roles')->with('success', 'Invitation updated successfully');
        } catch (\Exception $e) {
            return to_route('settings.users.roles')->with('error', 'Something went wrong');
        }
    }

    public function deleteInvite($id) 
    {
        try {
            $user = User::findOrFail($id);
            $user->delete();
            return to_route('settings.users.roles')->with('success', 'Invitation deleted successfully');
        } catch (\Exception $e) {
            return to_route('settings.users.roles')->with('error', 'Something went wrong');
        }
    }

    public function updateStatus(Request $request) 
    {
        try {   
            $id = $request->input('id');
            $user = User::findOrFail($id);
            $user->update([
                'verify' => $user->verify == '1' ? '0' : '1',
            ]);
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false]);
        }
    }
}
