<?php

namespace App\Http\Controllers\Admin\RecruitmentOnboarding;

use App\Helpers\InitS;
use App\Models\JobPost;
use Illuminate\Http\Request;
use App\Models\ApplicantTracking;
use App\Services\FileUploadService;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\RecruitmentOnboarding\CreateApplicantRequest;
use App\Http\Requests\RecruitmentOnboarding\UpdateApplicantRequest;

class ApplicantTrackingController extends Controller
{
    public function index() 
    {
        $company_id = InitS::getCompanyId();
        $query = JobPost::where('company_id',$company_id)->orderBy('created_at', 'desc');
        $jobs = $query->get();
        $latestJob = request()->has('job') ? decrypt_id(request()->query('job')) : $query->latest()->value('id');

        $statusFilter = request()->query('status');
        $applicantTrackings = Auth::user()->applicantTrackings()->where('job_post_id', $latestJob);

        // Initialize all variables to empty collections
        $applies            =   collect();
        $shortlisted        =   collect();
        $firstInterviews    =   collect();
        $secondInterviews   =   collect();
        $offering           =   collect();
        $hired              =   collect();
        $rejected           =   collect();

        if ($statusFilter !== null && $statusFilter !== 'all') 
        {
            $filteredApplicants = (clone $applicantTrackings)->status($statusFilter)->get();
            $applies = $shortlisted = $firstInterviews = $secondInterviews = collect();
            switch ($statusFilter) {
                case 'applied':
                    $applies = $filteredApplicants;
                    break;
                case 'shortlisted':
                    $shortlisted = $filteredApplicants;
                    break;
                case 'first_interview':
                    $firstInterviews = $filteredApplicants;
                    break;
                case 'second_interview':
                    $secondInterviews = $filteredApplicants;
                    break;
                case 'offering':
                    $offering = $filteredApplicants;
                    break;
                case 'hired':
                    $hired = $filteredApplicants;
                    break;
                case 'rejected':
                    $rejected = $filteredApplicants;
                    break;
            }
        } else {
            $applies = (clone $applicantTrackings)->status('applied')->get();
            $shortlisted = (clone $applicantTrackings)->status('shortlisted')->get();
            $firstInterviews = (clone $applicantTrackings)->status('first_interview')->get();
            $secondInterviews = (clone $applicantTrackings)->status('second_interview')->get();
            $offering = (clone $applicantTrackings)->status('offering')->get();
            $hired = (clone $applicantTrackings)->status('hired')->get();
            $rejected = (clone $applicantTrackings)->status('rejected')->get();
        }
        return view('admin.hiring.pages.applications', compact('jobs', 'latestJob', 'applies', 'shortlisted', 'firstInterviews', 'secondInterviews','offering','hired','rejected'));
    }

    public function store(CreateApplicantRequest $request, $jobId) 
    {
        // try {
            $jobId = decrypt_id($jobId);
            $job = Auth::user()->jobs()->findOrFail($jobId);
            $validated = $request->safe()->only(['name', 'email','experience', 'job_title','schedule_interview']);
            $validated['user_id'] = Auth::id();
            $validated['job_post_id'] = $jobId;
    
            if ($request->hasFile('resume')) {
                $result = FileUploadService::upload($request->file('resume'), 'admin/applicant_tracking');
                $filePath = $result->uploaded_path.'/'.$result->uploaded_name;
                $validated['resume'] = $filePath;
                $validated['resume_name'] = $result->getClientOriginalName();
            }
            if ($request->hasFile('photo')) {
                $result = FileUploadService::upload($request->file('photo'), 'admin/applicant_tracking');
                $filePath = $result->uploaded_path.'/'.$result->uploaded_name;
                $validated['photo'] = $filePath;
            }

            if ($request->input('current_status') != null) {
                $validated['status'] = $request->input('current_status');
            }
    
            $job->applicants()->create($validated);
            return to_route('recruitment-onboarding.applicant-tracking.lists',['job'=>encrypt_id($jobId)])->with('success', 'Applicant added successfully.');
        // } catch (\Exception $e) {
        //     return to_route('recruitment-onboarding.applicant-tracking.lists',['job'=>encrypt_id($jobId)])->with('error', 'Something went wrong. Please try again later.');
        // }
    }

    public function update(UpdateApplicantRequest $request, $applicantId) 
    {
        try {
            $applicantId = decrypt_id($applicantId);
            $applicant = ApplicantTracking::findOrFail($applicantId);
            $validated = $request->safe()->only(['name', 'email', 'experience', 'job_title', 'schedule_interview']);

            if ($request->hasFile('resume')) {
                // Deleting old file
                $exploadeFile = explode('/', $applicant->resume);
                FileUploadService::delete($exploadeFile[1].'/'.$exploadeFile[2].'/'.$exploadeFile[3]);
                // uploading new file 
                $result = FileUploadService::upload($request->file('resume'), 'admin/applicant_tracking');
                $filePath = $result->uploaded_path.'/'.$result->uploaded_name;
                $validated['resume'] = $filePath;
                $validated['resume_name'] = $result->getClientOriginalName();
            }
            if ($request->hasFile('photo')) {
                // Deleting old file
                $exploadeFile = explode('/', $applicant->photo);
                FileUploadService::delete($exploadeFile[1].'/'.$exploadeFile[2].'/'.$exploadeFile[3]);
                // uploading new file
                $result = FileUploadService::upload($request->file('photo'), 'admin/applicant_tracking');
                $filePath = $result->uploaded_path.'/'.$result->uploaded_name;
                $validated['photo'] = $filePath;
            }

            $applicant->update($validated);
            return back()->with('success', 'Applicant added successfully.');
        } catch (\Exception $th) {
            return back()->with('error', 'Something went wrong. Please try again later.');
        }
    }

    public function download($path) 
    {
        try {
            return FileUploadService::download($path);
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong. Please try again later.');
        }
    }

    public function updateStatus(Request $request) 
    {
        $request->validate([
            'applicant_id' => 'required|integer',
            'stage' => 'required|string',
            'type' => 'required|string',
        ]);

        try {
            $stageInput = $request->input('stage');

            if ($request->input('type') === 'drag') {
                $stageMap = [
                    'Candidate List' => 'applied',
                    'Shortlisted' => 'shortlisted',
                    '1st Interview' => 'first_interview',
                    '2nd Interview' => 'second_interview',
                    'Offering' => 'offering',
                    'Hired' => 'hired', 
                    'Rejected'=> 'rejected'
                ];
                $stage = $stageMap[$stageInput];
            } 
            
            if ($request->input('type') === 'select') {
                $stage = $stageInput;
            }
            $applicant = Auth::user()->applicantTrackings()->findOrFail($request->input('applicant_id'));
            $oldStatus = $applicant->status;
            $applicant->update(['status' => $stage]);
            return response()->json(['success' => true, 'status'=>$stage,'old_status' => $oldStatus, 'new_class' => highlightApplication($stage), 'old_class' => highlightApplication($oldStatus)]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Something went wrong. Please try again later.']);
        }
    }
}
