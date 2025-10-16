<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ranks;
use Illuminate\Http\Request;

class RanksController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $ranks = Ranks::all();
        return view('admin.rank', compact('ranks'));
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
        $ranks = Ranks::create(
            $request->validate([
                'rank_name' => 'required|unique:ranks,rank_name',
                'rank_des' => 'required'
            ])
        );

        return redirect()->route('ranks.index')->with('success', 'Rank Added Successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Ranks  $ranks
     * @return \Illuminate\Http\Response
     */
    public function show(Ranks $ranks)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Ranks  $ranks
     * @return \Illuminate\Http\Response
     */
    public function edit(Ranks $ranks)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Ranks  $ranks
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Ranks $rank)
    {

        $rank->update(
            $request->validate([
                'rank_name' => 'required|unique:ranks,rank_name,' . $rank->id . ',id',
                'rank_des' => 'required'

            ])
        );

        return redirect()->route('ranks.index')->with('success', 'Rank Edited Successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Ranks  $ranks
     * @return \Illuminate\Http\Response
     */
    public function destroy(Ranks $rank)
    {

        $rank->delete();
        return redirect()->route('ranks.index')->with('fail', 'Deleted Successfully');
    }
}
