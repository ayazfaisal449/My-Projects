<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Test;
use App\Models\TestResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AllResultController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // $filter = TestResult::whereRaw(
        // 	'created_at >= (CURDATE()-INTERVAL 1 MONTH)'
        // )->get();
        $filter = TestResult::whereRaw('created_at >= (CURDATE() - INTERVAL 1 MONTH)')
        ->selectRaw('COUNT(*) as total, SUM(no_of_right) as total_right, SUM(no_of_wrongs) as total_wrong, ROUND(SUM(accuracy) / COUNT(*), 2) as accuracy_percentage')
        ->first();


        //$results = TestResult::with('test_details.question', 'users')->withTrashed()->get();
        $results = TestResult::withTrashed()->latest()->take(30)->get();
        return view('admin.testresults', compact('results','filter'));
    }

    public function testModelShow(Request $request)
    {
        $result = TestResult::find($request->id);
        return view('admin.__testresults', compact('result'))->render();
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
        //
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
        //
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
