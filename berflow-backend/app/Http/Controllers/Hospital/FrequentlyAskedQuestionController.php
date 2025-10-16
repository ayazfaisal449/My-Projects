<?php
namespace App\Http\Controllers\Hospital;

use App\Http\Controllers\Controller;
use App\Mail\FaqQuestionMail;
use App\Models\FrequentlyAskedQuestion;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class FrequentlyAskedQuestionController extends Controller
{
    protected $notificationService;
    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }
    public function index(Request $request)
    {
        if (auth()->user()->hospital) {

            $userId = auth()->id();

        } elseif (auth()->user()->type == 'Hospital Nurse' || auth()->user()->type == 'Hospital User') {

            $userId = auth()->user()->addedBy->id;
        }

        $search = $request->input('search');

        $myFaqs = FrequentlyAskedQuestion::when($search, function ($query) use ($search) {
            return $query->where('question', 'like', '%' . $search . '%');
        })
            ->whereNotNull('answer')
            ->get();
        return view('hospital.faqs.index', ['myFaqs' => $myFaqs, 'search' => $search]);

    }
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'question' => 'required|string|min:10|max:1000',
        ], [
            'question.required' => 'Question is required.',
            'question.min'      => 'Question must be at least 10 characters long.',
            'question.max'      => 'Question cannot exceed 1000 characters.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            $question = FrequentlyAskedQuestion::create([
                'question'          => $request->question,
                'question_added_by' => Auth::id(), // If user is logged in
                'status'            => 'Response Pending',
            ]);
            $this->sendNotificationToAdmins($question);
            $this->sendEmailToAdmins($question);

            return response()->json([
                'success' => true,
                'message' => 'Question submitted successfully!',
                'data'    => $question,
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to submit question. Please try again.',
            ], 500);
        }
    }
    private function sendNotificationToAdmins($question)
    {
        try {
            // Get the user who submitted the question
            $user     = Auth::user();
            $userName = $user->first_name . ' ' . $user->last_name;

            // Create notification message
            $notificationMessage = "New FAQ question submitted by {$userName}: " .
            substr($question->question, 0, 100) .
                (strlen($question->question) > 100 ? '...' : '');

            $adminUsers = $this->getAdminUsers();
            if ($adminUsers->count() > 0) {
                $adminUserIds = $adminUsers->pluck('id')->toArray();
                $this->notificationService->sendToUsers($notificationMessage, $adminUserIds);
            }

        } catch (\Exception $e) {

            Log::error('Failed to send FAQ notification to admins: ' . $e->getMessage());
        }
    }

    private function getAdminUsers()
    {
        return User::where('type', 'Admin')->get();
    }
    private function sendEmailToAdmins($question)
    {
        try {
            $adminUsers = $this->getAdminUsers();
            if ($adminUsers->isEmpty()) {
                Log::warning('No admin users found with email addresses for FAQ notification');
                return;
            }
            $user = Auth::user();
            foreach ($adminUsers as $admin) {
                Mail::to($admin->email)->send(new FaqQuestionMail($question, $user, $admin));
            }
            Log::info('FAQ notification emails sent to ' . $adminUsers->count() . ' admins');
        } catch (\Exception $e) {
            Log::error('Failed to send FAQ notification emails to admins: ' . $e->getMessage());
        }
    }
}
