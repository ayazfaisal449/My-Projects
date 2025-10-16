<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\QuestionBank;
use App\Models\QuestionSection;
use App\Models\Section;
use Illuminate\Http\Request;
use Symfony\Component\Console\Question\Question;
use DataTables;

class QuestionDetailController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $department = Department::all();

        $question_sections = QuestionBank::where('department_id', $request->id)
            ->wherehas('sections')
            ->get();

        return view('admin.questionDetail', compact('question_sections', 'department'));
    }
    public function getData(Request $request)
    {
        $query = QuestionBank::where('department_id', $request->id)
            ->with('department', 'sections');

        return DataTables::of($query)
            ->toJson();
    }
    public function questiondetailView(Request $request)
    {
        $item = QuestionBank::find($request->id);

        return view('admin.__questionDetails', compact('item'))->render();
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
        $department = Department::all();

        $question_sections = QuestionBank::where('department_id', $id)
            ->wherehas('sections')
            ->paginate(10);

        return view('admin.questionDetail', compact('question_sections', 'department'));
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
        $item = QuestionBank::find($id)->delete();
        return back()->with('error','Question deleted successfully');
    }
}
