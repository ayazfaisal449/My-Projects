<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\FAQResponse;
use App\Models\FrequentlyAskedQuestion;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
        $userId = auth()->id();

        $search = $request->input('search');
        $myFaqs = FrequentlyAskedQuestion::when($search, function ($query) use ($search) {
            return $query->where('question', 'like', '%' . $search . '%');
        })
            ->whereNotNull('answer')
            ->get();

        $countOtherFaqs = FrequentlyAskedQuestion::where('question_added_by', '!=', $userId)
            ->where('status', 'Response Pending')
            ->count();

        return view('admin.faqs.index', [
            'myFaqs'         => $myFaqs,
            'search'         => $search,
            'countOtherFaqs' => $countOtherFaqs,
        ]);
    }

    public function view()
    {
        $otherFaqs = FrequentlyAskedQuestion::where('question_added_by', '!=', Auth::id())->get();
        return view('admin.faqs.view', compact('otherFaqs'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'question' => 'required|string|max:255',
            'response' => 'required|string',
        ], [
            'question.required' => 'The question field is required.',
            'response.required' => 'The response field is required.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $faq = FrequentlyAskedQuestion::create([
            'question'          => $request->question,
            'question_added_by' => Auth::id(),
            'answer'            => $request->response,
            'answer_added_by'   => Auth::id(),
            'status'            => 'Active',
        ]);

        // Send notification to all admins except current user
        $notificationMessage = "A new FAQ has been added: " . $request->question;
        $this->notificationService->sendToAllExcept($notificationMessage, [Auth::id()]);

        // Send email to all admins
        $users = User::where('id', '!=', Auth::id())->get();
        // foreach ($users as $user) {
        //     $usertype = strtolower($user->type);
        //     $route    = "{$usertype}.faqs.index";
        //     Mail::to($user->email)->send(new NewFAQQuestion(
        //         $user,
        //         Auth::user(),
        //         $faq,
        //         route($route)
        //     ));
        // }

        return response()->json([
            'status'  => 'success',
            'message' => 'FAQ added successfully!',
        ]);
    }

    public function storeResponse(Request $request)
    {
        $faq_id = decrypt_id($request->faq_id);
        $request->merge(['faq_id' => $faq_id]);

        $validated = $request->validate([
            'faq_id'   => 'required|exists:frequently_asked_questions,id',
            'response' => 'required|string|min:10|max:2000',
        ], [
            'response.required' => 'The response field is required.',
            'response.min'      => 'The response must be at least 10 characters.',
            'response.max'      => 'The response may not be greater than 2000 characters.',
        ]);

        $faq = FrequentlyAskedQuestion::find($faq_id);
        $faq->update([
            'answer'          => $validated['response'],
            'status'          => 'Responded',
            'answer_added_by' => Auth::id(),
        ]);

        // Send notification to question author if different from responder
        if ($faq->question_added_by && $faq->question_added_by != Auth::id()) {
            $notificationMessage = "Your question '{$faq->question}' has been answered";
            $this->notificationService->sendToUsers($notificationMessage, [$faq->question_added_by]);

            // Send email to question author
            $questionAuthor = User::find($faq->question_added_by);
            $usertype       = strtolower($questionAuthor->type);
            $route          = "{$usertype}.faqs.index";
            if ($questionAuthor) {
                Mail::to($questionAuthor->email)->send(new FAQResponse(
                    $questionAuthor,
                    $faq,
                    route($route) // Assuming you have a public FAQ route
                ));
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Response submitted successfully!',
        ]);
    }
}
