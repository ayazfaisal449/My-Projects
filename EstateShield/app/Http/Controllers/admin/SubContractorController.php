<?php

namespace App\Http\Controllers\admin;

use App\Models\ClientCase;
use App\Models\User;
use App\Models\userInvite;
use DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Crypt;


class SubContractorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = User::whereHas('roles', function ($query) {
            $query->where('name', 'Advisor')
            ->orwhere('name', 'Attorney');
        })->latest()->get();
        $invite = userInvite::where('role_type', 'Advisor')->orwhere('role_type','Attorney')->latest()->get();
        // dd($invite);
        return view('admin.sub-contractors.index', compact('data','invite'));
    }

    public function AjaxFilter($status)
    {
       if ($status ==0 || $status == 1) {   // 1 or 0 is check the active and inactive users
            $data = User::whereHas('roles', function ($query) {
                $query->where('name', 'Advisor')
                ->orwhere('name', 'Attorney');
            })->where('status', $status)->latest()->get();

        }elseif($status =='Advisor'){

                $data = User::whereHas('roles', function ($query) {
                    $query->where('name', 'Advisor');
                })->latest()->get();

        }elseif($status =='Attorney'){

            $data = User::whereHas('roles', function ($query) {
                $query->where('name', 'Attorney');
            })->latest()->get();

         } else {

           $data = User::whereHas('roles', function ($query) {
            $query->where('name', 'Advisor')
            ->orwhere('name', 'Attorney');
        })->latest()->get();
        }




      return view('admin.sub-contractors.filter-advisors',compact('data'))->render();

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function statusUpdate($id)
    {

        $user = User::find($id);

        if ($user) {

            $user->status = $user->status === 0 ? 1 : 0;
            $user->save();

            return back()->with('info', 'Advisor status updated Successfully');

        }else{

            return back()->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');

        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'fullname' => 'required|string|min:2|max:255',
            'email' => 'required|email|max:255',
        ]);

            $data = $request->all();
            $check = User::where('email', $request->email)->value('email');
            if ($check) {

                return redirect()->back()->with('warning', 'Email Of the given user is already exist');
            }
            $data['role_type'] = $request->role;
            $data['added_by'] = Auth::user()->id;
            $saved = userInvite::create($data);

            if ($saved) {

                // $usermail = $request->input('email')?? '';
                $usermail = $request->input('email')?? '';
                $client['user_name'] = $request->fullname;
                $client['message'] = 'We hope this email finds you well. Please click on the below link to setup your account';
                $client['url'] = route('user.account.register', Crypt::encrypt($saved->id));
                $this->sendEmailNotification($client, $usermail);

                return redirect()->route('advisors.index')->with('info', 'Advisor added Successfully and Email has been sent');

            }else{

                return redirect()->route('advisors.index')->with('error', 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.');

            }
    }

    public function resendInvite($id)
    {

            $invite = userInvite::find($id);


            if ($invite) {

                // $usermail = $request->input('email')?? '';
                $usermail = $invite->email;
                $client['user_name'] = $invite->fullname??'';
                $client['message'] = 'We hope this email finds you well. Please click on the below link to setup your account';
                $client['url'] = route('user.account.register', Crypt::encrypt($id));
                $this->sendEmailNotification($client, $usermail);


                return back()->with('info', 'Invitation resend Successfully!');
            }else{

                return back()->with('error', 'Not Found!!');

            }
        }

        public function deleteInvite($id)
        {

                $invite = userInvite::find($id);


                if ($invite) {
                   $invite->delete();
                    return back()->with('info', 'Invitation Deleted Successfully!');
                }else{

                    return back()->with('error', 'Not Found!!');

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
        $id = decrypt($id);
         $advisor = User::find($id);

         $cases = ClientCase::where('advisor_id', $id)->orwhere('attorney_id',$id)->get();

        return view('admin.sub-contractors.detail', compact('advisor','cases'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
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
        $validator = Validator::make($request->all(), [
            'full_name' => 'required',
            'email' => 'required|email|unique:users,email,' .$request->id?? '',
        ]);

        if ($validator->fails()) {
            return back()->with('error', 'Validation Error '.$validator->messages());
        }

        try {

            DB::beginTransaction();
            $admin = User::find($request->id);
            $data = $request->all();
            $admin->update($data);
            DB::commit();

     return back()->with('info', 'Advisor Update Successfully!!');
  } catch (\Exception $e) {
            DB::rollBack();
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
    public function sendEmailNotification($project, $receiverEmail)
    {

        Mail::send('email.send_invite', compact('project'), function ($message) use ($receiverEmail)
        {
            $message->to($receiverEmail)
                ->subject("Setup Password of Your Account!");
        });
    }
}
