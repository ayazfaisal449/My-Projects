<?php

namespace App\Http\Controllers\Admin\RecruitmentOnboarding;

use App\Models\Message;
use App\Mail\CustomMail;
use App\Models\Conversation;
use Illuminate\Http\Request;
use App\Models\MessageDocument;
use App\Models\ApplicantTracking;
use App\Services\FileUploadService;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class InboxController extends Controller
{
    public function index() 
    {
        try {
            $user = Auth::user();
            $company = $user->company;
            $company_id = $user->company->id;
            $chates = [];

            $applicants = ApplicantTracking::selectRaw('MIN(id) as id, email,  MAX(name) as name, MAX(created_at) as latest_created')
            ->whereRelation('jobPost',function($query) use($company_id) {
                $query->where('company_id',$company_id);
            })->where('status','hired')->groupBy('email')->get();

            if (request()->has('conversation')) {
                $conversation_id = request()->get('conversation');
                $conversation = Conversation::find($conversation_id);
                $chates = $conversation->messages;
            }

            $conversations = $company->conversations()->with('participant')->get();
            return view('admin.hiring.communications.index',compact('applicants','conversations','chates'));
        } catch (\Exception $e) {
            return back();
        }
    }

    public function addChatUser(Request $request) 
    {
        $request->validate([
            'applicant' => 'required'
        ]);       
        
        $user = auth()->user();
        $company_id = $user->company->id;
        $initiator_id = $user->id;
        $participant_id = $request->input('applicant');

        $conversation = Conversation::where('company_id', $company_id)
        ->where(function ($query) use ($initiator_id, $participant_id) {
            $query->where('initiator_id', $initiator_id)
                    ->where('participant_id', $participant_id);
        })->first();

        if (!$conversation) {
            $conversation = Conversation::create([
                'company_id' => $company_id,
                'initiator_id' => $initiator_id,
                'participant_id' => $participant_id,
            ]);
            return to_route('recruitment-onboarding.inbox.lists',['participant'=>$participant_id,'conversation' => $conversation->id]);
        } 

         return to_route('recruitment-onboarding.inbox.lists',['participant'=>$participant_id,'conversation' => $conversation->id]);
    }

    public function sendMail(Request $request) {
        $request->validate([
            'subject' => 'required|string',
            'message' => 'required|string',
            'attachments' => 'nullable|array',
            'conversation_id' => 'required|integer'
        ]);

        try 
        {
            $message = Message::create([
                'conversation_id' => $request->input('conversation_id'),
                'message' => $request->input('message'),
            ]);

            $conversation = Conversation::find($request->input('conversation_id'));
            $conversation->update([
                'subject' => $request->input('subject'),
                'last_message_time' => now(),
            ]);

            $attachments = [];
            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $result = FileUploadService::upload($file, 'mail/attachments');
                    $filePath = $result->uploaded_path.'/'.$result->uploaded_name;
                    $message->files()->create(['message_id' => $message->id,'path' => $filePath, 'file_name' => pathinfo($result->getClientOriginalName(), PATHINFO_FILENAME)]);
                    $attachments[] = $filePath;
                }
            }

            Mail::to($conversation->participant->email)
            ->send(new CustomMail(
                $request->input('subject'), 
                $request->input('message'), 
                $conversation->participant,
                $attachments
            ));
            return back();
        } catch (\Exception $e) {
            return back()->withInput();
        }
    }


    public function download($id) 
    {
        try {
            $file = MessageDocument::find($id);
            return FileUploadService::download($file->path);
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong. Please try again later.');
        }
    }

}
