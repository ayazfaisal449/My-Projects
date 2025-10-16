<?php

namespace App\Http\Controllers\Employee;

use Illuminate\Http\Request;
use App\Models\AssignEvaluation;
use App\Http\Controllers\Controller;

class PeerEvaluationController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $evaluationsAboutMe = $user->assignedForEvaluations()->where('evaluation_type','peer_evaluation')->get();
        
        return view('employee.performance.peer', compact('evaluationsAboutMe'));
    }

    public function show($assignedEvaluationId , $forEvaluationId) 
    {
        $assignedEvaluationId = decrypt_id($assignedEvaluationId);
        $forEvaluationId = decrypt_id($forEvaluationId);

        $evaluation = AssignEvaluation::findOrFail($assignedEvaluationId);
        $evaluationResponse = $evaluation->selfEvaluationResponses()->where('assign_for_evaluation_id', $forEvaluationId)->first();
        return view('employee.performance.response-view', compact('evaluation', 'evaluationResponse'));
    }
}
