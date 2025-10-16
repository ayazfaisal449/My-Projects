<?php

namespace App\Http\Controllers\admin;

use App\Models\User;
use App\Models\CaseType;
use App\Models\Templates;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Plan;
use App\Models\WebsiteSetting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $templates = Templates::get();
        $caseTypes = CaseType::get();
        $coupons = Coupon::get();
        return view('admin.setting.index', compact('templates', 'caseTypes','coupons'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function caseTypeStore(Request $request)
    {
        try {

            $data = $request->all();
            $data['added_by'] = Auth::id();
            CaseType::create($data);
            return redirect()->route('setting.index')->with('info', 'Case Type Store Successfully!!');
        } catch (\Exception $e) {
            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }
    }
    public function CouponSubmit(Request $request){
        try{
            $store_coupon=new Coupon();
            $store_coupon->coupon_code=$request->code ?? '';
            $store_coupon->amount=$request->amount ?? '';

            $store_coupon->type=$request->type ?? '';


            if($request->package == '1'){
                $store_coupon->package=basicPlan()->name ?? '';
                if($request->type == 'percentage'){
                    $store_coupon->flat_amount=basicPlan()->amount * ($request->amount / 100);
                }else{
                    $store_coupon->flat_amount=$request->amount;
                }
            }elseif($request->package == '2'){
                $store_coupon->package=premiumPlan()->name ?? '';
                if($request->type == 'percentage'){
                    $store_coupon->flat_amount=premiumPlan()->amount * ($request->amount / 100);
                }else{
                    $store_coupon->flat_amount=$request->amount;
                }
            }elseif($request->package == '8'){
                $store_coupon->package='Everguard';

            }elseif($request->package == '7'){
                $store_coupon->package=TrustMaxPlan()->name;
            }
            $store_coupon->package_id=$request->package_id ?? '';
            $store_coupon->save();
            return back()->with('info', 'Coupon Store Successfully!!');
        }catch(\Exception $e){
            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }
    }
    public function CouponUpdate(Request $request){
        try{
            $store_coupon=Coupon::where('id',$request->coupon_id)->first();
            $store_coupon->coupon_code=$request->code ?? '';
            $store_coupon->amount=$request->amount ?? '';
            $store_coupon->type=$request->type ?? '';
            $store_coupon->package_id=$request->package ?? '';
            if($request->package == '1'){
                $store_coupon->package=basicPlan()->name ?? '';
                if($request->type == 'percentage'){
                    $store_coupon->flat_amount=basicPlan()->amount * ($request->amount / 100);
                }else{
                    $store_coupon->flat_amount=$request->amount;
                }
            }elseif($request->package == '2'){
                $store_coupon->package=premiumPlan()->name ?? '';
                if($request->type == 'percentage'){
                    $store_coupon->flat_amount=premiumPlan()->amount * ($request->amount / 100);
                }else{
                    $store_coupon->flat_amount=$request->amount;
                }
            }elseif($request->package == '8'){
                $store_coupon->package='Everguard';

            }elseif($request->package == '7'){
                $store_coupon->package=TrustMaxPlan()->name;
            }

            $store_coupon->save();
            return back()->with('info', 'Coupon Updated Successfully!!');
        }catch(\Exception $e){
            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }
    }
    public function CouponStatusUpdate($id,$status){
        try{
            $update_coupon_status=Coupon::where('id',$id)->first();
            $update_coupon_status->status=$status;
            $update_coupon_status->save();
            return back()->with('info', 'Coupon Status Updated Successfully!!');
        }catch(\Exception $e){
            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }
    }
    public function CouponDelete($id){
        try{
            $delete=Coupon::where('id',$id)->delete();
            return back()->with('warning', 'Coupon Deleted Successfully!!');
        }catch(\Exception $e){
            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }
    }
    public function caseTypeEdit(Request $request)
    {
        try {

            $data = CaseType::find($request->id);
            $data->title = $request->title;
           $data->update();
            return redirect()->route('setting.index')->with('info', 'Case Type Updated Successfully!!');
        } catch (\Exception $e) {
            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }
    }

    public function planUpdate(Request $request)
    {
        try {
            $data = $request->all();
            $plan = Plan::findOrFail($request->id);
           $plan->update($data);
            return redirect()->route('setting.index')->with('info', 'Package Plan Updated Successfully!!');
        } catch (\Exception $e) {
            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }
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
        return view('admin.setting.edit-profile');
    }
    function templateEdit($id)
    {
        $id = decrypt($id);

        if ($id == 1) {

            return view('admin.setting.templates-samples.revocable');

        }elseif ($id == 2) {

            return view('admin.setting.templates-samples.lastwill');
        }
        elseif ($id == 3) {

            return view('admin.setting.templates-samples.trust');
        }
        elseif ($id == 4) {

            return view('admin.setting.templates-samples.nontrust');
        }
        elseif ($id == 5) {

            return view('admin.setting.templates-samples.assignment');
        }
        elseif ($id == 6) {

            return view('admin.setting.templates-samples.durablepower');
        }
        elseif ($id == 7) {

            return view('admin.setting.templates-samples.advancedire');
        }
        elseif ($id == 8) {

            return view('admin.setting.templates-samples.instuction');
        }
        elseif ($id == 9) {

            return view('admin.setting.templates-samples.conflict-of-intrest');
        }
        elseif ($id == 10) {

            return view('admin.setting.templates-samples.receipt-acknowledgement');
        }
        elseif ($id == 12) {

            return view('admin.setting.templates-samples.certification_of_trust');
        }

        // $template = Templates::find($id);
        // return view('admin.setting.temp-view', compact('template'));

    }
    function templateUpdate(Request $request)
    {
        try {

            $temp = Templates::find($request->id);
            $data = $request->all();
            $temp->update($data);
            return redirect()->route('setting.index')->with('info', 'Template Update Successfully!!');
        } catch (\Exception $e) {
            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }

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
    function websiteSetting(Request $request)  {
        try{
            $data= $request->all();
            $data['updated_by']= Auth::id();
            $website=WebsiteSetting::first();
            if(!$website){
                WebsiteSetting::create($data);
            }
            else{
                $website->update($data);
            }

            return back()->with('message', 'Website setting updated Successfully!!');
        }
        catch (\Exception $e) {

            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');
        }
    }
}
