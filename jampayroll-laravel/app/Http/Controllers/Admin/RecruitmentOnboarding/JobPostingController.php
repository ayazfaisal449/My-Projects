<?php

namespace App\Http\Controllers\Admin\RecruitmentOnboarding;

use App\Helpers\InitS;
use App\Models\JobPost;
use App\Models\Location;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\RecruitmentOnboarding\CreateJobRequest;

class JobPostingController extends Controller
{
    public function index() 
    {
        $company_id = InitS::getCompanyId();

        $jobs = JobPost::where('company_id',$company_id)->orderBy('id','desc'); 

        if(request()->has('status') && request()->query('status') != 'all') {
            $jobs->where('status', request()->query('status'));
        }

        $jobs = $jobs->get();
        $statues = ['in_progress'=>'In Progress','pending'=>'Pending','closed'=>'Closed','approved'=>'Approved'];
        
        return view('admin.hiring.dashboard', compact('jobs','statues'));
    }

    public function create() 
    {
        $company_id = InitS::getCompanyId();
        $locations = Location::where('company_id',$company_id)->get();
        return view('admin.hiring.pages.create_job',compact('locations'));
    }

    public function store(CreateJobRequest $request) 
    { 
        try {
            $validated = $request->validated();
            $company_id = InitS::getCompanyId();

            $validated['company_id'] = $company_id;
            $validated['created_by'] = auth()->id();
            $jobPost = JobPost::create($validated);

            return to_route('recruitment-onboarding.job-posting.lists')->with('success', 'Job post created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Something went wrong, please try again.');
        }
    }

    public function show($id) 
    {
        try {
            $id = decrypt_id($id);
            $job = JobPost::findOrFail($id);
            return view('admin.hiring.pages.job_view', compact('job'));
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Something went wrong, please try again.');
        }
    }

    public function edit($id) 
    {
        try {
            $id = decrypt_id($id);
            $job = JobPost::findOrFail($id);
            $company_id = InitS::getCompanyId();
            $locations = Location::where('company_id',$company_id)->get();
            return view('admin.hiring.pages.edit_job', compact('job','locations'));
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Something went wrong, please try again.');
        }
    }

    public function update(CreateJobRequest $request, $id) 
    {
        try {
            $validated = $request->validated();
            $id = decrypt_id($id);
            $job = JobPost::findOrFail($id);
            $job->update($validated);
            return to_route('recruitment-onboarding.job-posting.lists')
                ->with('success', 'Job post updated successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()->withInput()->with('error', 'Something went wrong, please try again.');
        }
    }

    public function updateStatus(Request $request) 
    {
        try {
            $id = decrypt_id($request->id);
            $job = JobPost::findOrFail($id);
            $job->update(['status' => $request->status]);
            return response()->json(['success' => true, 'message' => 'Status updated successfully.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Something went wrong, please try again.']);
        }
    }
}
