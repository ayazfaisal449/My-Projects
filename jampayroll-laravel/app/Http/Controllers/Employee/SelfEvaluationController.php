<?php

namespace App\Http\Controllers\Employee;

use Illuminate\Http\Request;
use App\Models\AssignEvaluation;
use App\Models\EvaluationResponse;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\AssignSelfEvaluation;

class SelfEvaluationController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $evaluations = $user->assignedSelfEvaluations()->orderBy('created_at', 'desc')->get();
        return view('employee.performance.index', compact('evaluations'));
    }

    public function show($assignedEvaluationId , $selfEvaluationId) 
    {
        $assignedEvaluationId = decrypt_id($assignedEvaluationId);
        $selfEvaluationId = decrypt_id($selfEvaluationId);
        $evaluation = AssignEvaluation::findOrFail($assignedEvaluationId);
        $evaluationResponse = $evaluation->selfEvaluationResponses()->where('assign_self_evaluation_id', $selfEvaluationId)->first();
        return view('employee.performance.response-view', compact('evaluation', 'evaluationResponse'));
    }

    public function processSelfEvaluation($evaluationId,$selfEvaluationId) 
    {
        $evaluationId = decrypt_id($evaluationId);
        $selfEvaluationId = decrypt_id($selfEvaluationId);
        $evaluation = AssignEvaluation::findOrFail($evaluationId);
        return view('employee.performance.perform_self_evaluation', compact('evaluation','selfEvaluationId'));
    }

    public function store(Request $request) {
        try {

            $cleanedResponse = [];
            $totalScore = 0;

            foreach ($request->except(['_token', 'assign_evaluation_id', 'assign_self_evaluation_id']) as $key => $value) {
                if (is_array($value)) {
                    $cleanedValues = [];
                    foreach ($value as $item) {
                        if (str_contains($item, '|')) {
                            [$val, $score] = explode('|', $item);
                            $cleanedValues[] = $val;
                            $totalScore += (int) $score;
                        } else {
                            $cleanedValues[] = $item;
                        }
                    }
                    $cleanedResponse[$key] = $cleanedValues;
                } else {
                    if (str_contains($value, '|')) {
                        [$val, $score] = explode('|', $value);
                        $cleanedResponse[$key] = $val;
                        $totalScore += (int) $score;
                    } else {
                        $cleanedResponse[$key] = $value;
                    }
                }
            }

            DB::transaction(function () use ($request, $cleanedResponse,$totalScore) {
                EvaluationResponse::create([
                    'assign_self_evaluation_id' => $request->input('assign_self_evaluation_id'),
                    'assign_evaluation_id' => $request->input('assign_evaluation_id'),
                    'user_id' => auth()->id(),
                    'response' => json_encode($cleanedResponse),
                    'score' => $totalScore,
                ]);

                // Updating status of the self evaluation
                AssignSelfEvaluation::where('id', $request->input('assign_self_evaluation_id'))
                ->update(['status' => 'completed']);
            });

            return to_route('employee.performance.self_evaluation')->with('success', 'Evaluation submitted successfully.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
