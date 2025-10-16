<?php

namespace App\Http\Controllers\client;

use App\Http\Controllers\Controller;
use App\Models\EstateGuardSubscription;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use Auth;
use DB;

class ClientSettingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('client.setting.index');
    }

    public function CancelEverGuardSub($id){
        $get_everguard_subscription=EstateGuardSubscription::where('user_id',$id)->where('status','active')->first();
        if(!empty($get_everguard_subscription)){

            $provider = new PayPalClient;
            $provider->setApiCredentials(config('paypal'));
            $paypalToken = $provider->getAccessToken();
            $provider->setAccessToken($paypalToken);
            $subscriptionId = $get_everguard_subscription->paypal_sub_id ?? '';
            $reason = 'No reason provided';
            $response = $provider->cancelSubscription($subscriptionId, $reason);

            $update_subscription=EstateGuardSubscription::where('id',$get_everguard_subscription->id)->first();
            $update_subscription->status='cancelled';
            $update_subscription->save();

            return back()->with('info', 'Subscription cancelled');
        }else{
            return back()->with('info', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }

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
         $cId = decrypt($id);
         $data =  User::find($cId);
        return view('client.setting.edit-profile', compact('data'));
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
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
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

            return redirect()->route('csetting.index')->with('message', 'Profile  updated Successfully!!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('csetting.index')->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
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
