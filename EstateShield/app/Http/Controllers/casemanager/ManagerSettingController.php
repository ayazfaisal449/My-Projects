<?php

namespace App\Http\Controllers\casemanager;

use App\Http\Controllers\Controller;
use App\Models\User;
use Auth;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ManagerSettingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('case-manager.setting.index');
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
         $mId = decrypt($id);
         $data = User::find($mId);
        return view('case-manager.setting.edit-profile', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {

        $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => 'required|email|unique:users,email,' . auth()->user()->id?? '',
            'contact' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
        ]);

        try {

            DB::beginTransaction();
            $admin = User::find(Auth::id());
            $data = $request->all();
            $admin->update($data);
            DB::commit();
            return redirect()->route('msetting.index')->with('message', 'Profile  updated Successfully!!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('msetting.index')->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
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
    public function updateImage(Request $request)
    {

        try {
            $admin = User::find($request->id);
            $data = $request->all();
            $data['image'] = $admin->image;
            if ($request->hasFile('image')) {
                if ($admin->image && is_string($admin->image)) {
                    Storage::disk('public')->delete($admin->image);
                }
                $image = Storage::disk('public')->put('backend/assets/img/profile/', $request->image);
                $image = basename($image);
                $data['image'] = '/backend/assets/img/profile/' . $image;
            }
            $admin->update($data);
            return back()->with('message', 'Profile Image Updated Successfully!!');
        } catch (\Exception $e) {

            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }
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
