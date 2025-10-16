<?php

namespace App\Http\Controllers\advisor;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdvisorSettingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('advisor.setting.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $uId = decrypt($id);

        $data = User ::find($uId);
        return view('advisor.setting.edit-profile',compact('data'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => 'required|email|unique:users,email,' . auth()->user()->id?? '',
            'contact' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
        ]);

        try {

            DB::beginTransaction();
            $admin = User::where('id', Auth::user()->id)->first();
            $data = $request->all();
            $data['image'] = $admin->image;
            if ($request->hasFile('image')) {
                if ($admin->image && is_string($admin->image)) {
                    Storage::disk('public')->delete($admin->image);
                }
                $image = Storage::disk('public')->put('admin/assets/img/user/', $request->image);
                $image = basename($image);
                $data['image'] = '/admin/assets/img/user/' . $image;
            }
            $admin->update($data);
            DB::commit();

            return back()->with('message', 'Profile  updated Successfully!!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }
    }

    public function updatePassword(Request $request)
    {
       # Validation
       $request->validate([
        'old_password' => 'required ',
        'new_password' => 'required|confirmed|min:6',
    ]);


    #Match The Old Password
    if (!Hash::check($request->old_password, auth()->user()->password)) {
        return back()->with("error", "Old Password Doesn't match!");
    }


    #Update the new Password
    User::whereId(auth()->user()->id)->update([
        'password' => Hash::make($request->new_password)
    ]);

    return back()->with("message", "Password changed successfully!");
}


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
