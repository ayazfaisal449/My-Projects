<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('frontend-web.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function about()
    {
        return view('frontend-web.about');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function plan()
    {
        return view('frontend-web.plans');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function quiz()
    {
        return view('frontend-web.take-quiz');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function howWork()
    {
        return view('frontend-web.how-work');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function resources()
    {
        return view('frontend-web.resources');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function resourceDetail()
    {
        return view('frontend-web.resource-detail.resource');
    }
    function subscribe(Request $request)
    {

        try {

            $data = $request->all();
            if (!$request->user_id) {
                $data['temp_id'] = Str::uuid();
            }

            $check = Subscriber::where('email', $request->email)->first();
            if (empty($check)) {
                Subscriber::create($data);
                $message = 'successfully Subscribed!';
            }else{
                $message = 'Already Subscribed!';
            }
            return response()->json(['success' => $message]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.']);
        }
    }
    function subscribeDelete(Request $request, $id)
    {

        try {


            $check = Subscriber::findOrFail($id);
            $check->delete();
            return back()->with('info', 'Subscriber email successfully deleted');
        } catch (\Exception $e) {
            return response()->json(['error' => 'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.']);
        }
    }
}
