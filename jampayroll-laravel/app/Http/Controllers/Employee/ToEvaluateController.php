<?php

namespace App\Http\Controllers\Employee;

use Illuminate\Http\Request;
use App\Models\AssignEvaluation;
use App\Models\EvaluationResponse;
use Illuminate\Support\Facades\DB;
use App\Models\AssignForEvaluation;
use App\Http\Controllers\Controller;
use App\Models\AssignSelfEvaluation;

class ToEvaluateController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $evaluationsToPerform = $user->assignedToEvaluations()->with(['assignEvaluation'])->orderBy('id','desc')->get();
        
        return view('employee.performance.to_evaluate', compact('evaluationsToPerform'));
    }

    public function show($assignedEvaluationId , $forEvaluationId) 
    {
        $assignedEvaluationId = decrypt_id($assignedEvaluationId);
        $forEvaluationId = decrypt_id($forEvaluationId);

        $evaluation = AssignEvaluation::findOrFail($assignedEvaluationId);
        $evaluationResponse = $evaluation->selfEvaluationResponses()->where('assign_for_evaluation_id', $forEvaluationId)->first();
        return view('employee.performance.response-view', compact('evaluation', 'evaluationResponse'));
    }

    public function processEvaluation($id,$for_evaluation_id) 
    {
        $evaluationId = decrypt_id($id);
        $forEvaluationId = decrypt_id($for_evaluation_id);

        $evaluation = AssignEvaluation::findOrFail($evaluationId);
        return view('employee.performance.create_peer', compact('evaluation', 'forEvaluationId'));
    }

    public function store(Request $request)
    {
        try {
            $cleanedResponse = [];
            $totalScore = 0;

            foreach ($request->except(['_token', 'assign_evaluation_id', 'assign_for_evaluation_id']) as $key => $value) {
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
                    'assign_for_evaluation_id' => $request->input('assign_for_evaluation_id'),
                    'assign_evaluation_id' => $request->input('assign_evaluation_id'),
                    'user_id' => auth()->id(),
                    'response' => json_encode($cleanedResponse),
                    'score' => $totalScore,
                ]);

                AssignForEvaluation::where('id', $request->input('assign_for_evaluation_id'))
                    ->update(['status' => 'completed']);
            });

            return to_route('employee.performance.requested_evaluations')->with('success', 'Evaluation submitted successfully. Total Score: ' . $totalScore);
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong while submitting the evaluation. Please try again later.');
        }
    }

}
