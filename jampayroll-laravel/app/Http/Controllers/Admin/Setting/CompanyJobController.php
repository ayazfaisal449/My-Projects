<?php

namespace App\Http\Controllers\Admin\Setting;

use App\Helpers\InitS;
use App\Models\JobCarrer;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CompanyJobController extends Controller
{
    public function index() 
    {
        try {
            $company_id = InitS::getCompanyId();

            if (!$company_id) {
                return redirect()->back()->with('error', 'Company ID not found.');
            }
            $jobs = JobCarrer::where('company_id', $company_id)->orderBy('id','desc')->get();
            return view('admin.settings.jobs',compact('jobs'));
        }
        catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function store(Request $request) 
    {
        try {
            $request->validate([
                'title' => 'required|string'
            ]);

            $company_id = InitS::getCompanyId();
            JobCarrer::create([
                'company_id' => $company_id,
                'created_by' => auth()->id(),
                'job_title' => $request->input('title'),
            ]);

            return redirect()->back()->with('success', 'Job added successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function update(Request $request, $id) 
    {
        try {
            $request->validate([
                'title' => 'required|string'
            ]);

            $company_id = InitS::getCompanyId();
            $job = JobCarrer::find($id);
            $job->update([
                'job_title' => $request->input('title'),
            ]);

            return redirect()->back()->with('success', 'Job updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function delete($id) 
    {
        try {
            $job = JobCarrer::findOrFail($id);
            $job->delete();

            return redirect()->back()->with('success', 'Job deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }
}
