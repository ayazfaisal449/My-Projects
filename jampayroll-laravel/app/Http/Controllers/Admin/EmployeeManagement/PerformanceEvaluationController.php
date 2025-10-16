<?php

namespace App\Http\Controllers\Admin\EmployeeManagement;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Scale;
use App\Helpers\InitS;
use App\Enums\RoleEnum;
use App\Models\Company;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\AssignEvaluation;
use App\Models\EvaluationSection;
use App\Models\EvaluationTemplate;
use Illuminate\Support\Facades\DB;
use App\Models\AssignForEvaluation;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class PerformanceEvaluationController extends Controller
{
    public function index(Request $request,$view='assigned')
    {
        $company = Company::find(InitS::getCompanyId());
        $companyEvaluations = AssignEvaluation::where('company_id', $company->id)->get();
        $scales = $company->scales;
        $template = [];
        $employees = [];
        $assignEvaluation = $evaluationTemplates = $employeeForEdit = $employeeToPerformEvaluation = $employeeToPerformEvaluationIds = $employeeTobeEvaluatedIds = [];
        $query = $company->evaluationTemplates();
        if($request->has('evaluation_type') && $request->get('evaluation_type') != null && $request->get('evaluation_type') != 'all') {
            $query->where('evaluation_type', $request->get('evaluation_type'));
        }
        $templates = $query->latest()->get();

        if ($request->has('id') && $request->get('id') != null) {
            $decryptId = decrypt_id($request->get('id'));
            if ($decryptId != null) {
                $template = $templates->find($decryptId);
            }
        }

        $employees = User::with('employeeDetails')->role(RoleEnum::EMPLOYEE->value)->where('company_id', auth()->id())->get();

        // Code for edit assigned evaluation
        if ($request->has('evaluation_id') && $request->get('evaluation_id') != null) 
        {
            $company_id = InitS::getCompanyId();
            $assignEvaluation = AssignEvaluation::firstWhere('id', $request->get('evaluation_id'));
            $evaluationTemplates = EvaluationTemplate::where('company_id', $company_id)->where('evaluation_type', $assignEvaluation->evaluation_type)->get();

            if ($assignEvaluation->evaluation_type == 'self_evaluation') 
            {
                $employeeForEdit = $employees;
                $employeeToPerformEvaluation = $assignEvaluation->selfEvaluationAssignments;
                $employeeToPerformEvaluationIds = $employeeToPerformEvaluation->pluck('id')->toArray();
            } else {
                $employeeTobeEvaluated = $assignEvaluation->forEvaluationAssignments;
                $employeeTobeEvaluatedIds = $employeeTobeEvaluated->pluck('id')->toArray();
                
                $abc = $assignEvaluation->performedBy; 
                $employeeToPerformEvaluation = $assignEvaluation->forEvaluationAssignments;
                $employeeToPerformEvaluationIds = $abc->pluck('user_id')->toArray();

                $employeeForEdit = User::with('employeeDetails')
                                ->role(RoleEnum::EMPLOYEE->value)
                                ->where('company_id', auth()->id())
                                ->whereNotIn('id', $employeeTobeEvaluatedIds)
                                ->get();
            }
        }
        
        // Code for View assigned evaluation
        $assignEvaluationView = [];
        if ($view == 'assigned_detail') {
            $evaluationId = decrypt_id($request->get('evaluation_view_id'));
            $assignEvaluationView = AssignEvaluation::find($evaluationId);
        }

        $evaluation = $evaluationResponse = [];
        if ($view == 'evaluation_response') 
        {
            $assignedEvaluationId = decrypt_id($request->get('id'));
            $forEvaluationId = decrypt_id($request->get('for_evaluation_id'));

            $evaluation = AssignEvaluation::findOrFail($assignedEvaluationId);
            $evaluationResponse = $evaluation->selfEvaluationResponses()->where('assign_for_evaluation_id', $forEvaluationId)->first();
        }

        if ($view == 'self_evaluation_response') 
        {
            $assignedEvaluationId = decrypt_id($request->get('id'));
            $selfEvaluationId = decrypt_id($request->get('self_evaluation_id'));

            $evaluation = AssignEvaluation::findOrFail($assignedEvaluationId);
            $evaluationResponse = $evaluation->selfEvaluationResponses()->where('assign_self_evaluation_id', $selfEvaluationId)->first();
        }

        return view('admin.employee.evaluation',
        compact(
            'company','view','scales','templates','template',
            'companyEvaluations','employees','assignEvaluation',
            'evaluationTemplates','employeeForEdit','employeeToPerformEvaluationIds',
            'employeeTobeEvaluatedIds','employeeToPerformEvaluation',
            'assignEvaluationView','evaluation','evaluationResponse'
        ));
    }

    public function storeScale(Request $request) 
    {
        $request->validate([
            'name' => 'required|string',
            'answer_type' => 'required|string',
            'options' => 'required|array',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $company_id = InitS::getCompanyId();
                $scale = Scale::create([
                    'company_id' => $company_id,
                    'created_by' => auth()->id(),
                    'name' => $request->name,
                    'field_type' => $request->answer_type,
                    'description' => $request->description,
                ]);
                $scale->scaleItems()->createMany($request->options);
            });
            return redirect()->back()->with('success', 'Scale created successfully.');
        } catch (\Exception $th) {
            return redirect()->back()->with('error', 'Failed to create scale.');
        }
    }

    public function storeEvaluation(Request $request) 
    {
        $request->validate([
            'total_score' => 'nullable|integer',
            'title' => 'required|string',
            'description' => 'required|string',
            'sections' => 'required|array',
            'comments' => 'nullable|string'
        ]);

        try {
            DB::transaction(function () use ($request) {
                $company_id = InitS::getCompanyId();
                $company = Company::find($company_id);
                $evaluation = $company->evaluationTemplates()->create([
                    'created_by' => auth()->id(),
                    'title' => $request->title,
                    'description' => $request->description,
                    'total_score' => $request->total_score,
                    'comments' => $request->comments,
                    'evaluation_type' => $request->evaluation_type,
                ]);

                foreach ($request->sections as $section) {
                    $sectionModel = $evaluation->evaluationSections()->create([
                        'name' => $section['name'],
                    ]);

                    foreach ($section['questions'] as $question) {
                        $sectionModel->evaluationQuestions()->create([
                            'scale_id' => $question['scale'],
                            'question_text' => $question['text'],
                            // 'slug' => Str::slug($question['text']).'-'.Str::random(10),
                            'slug' => Str::slug($question['text']),
                            'answer_type' => $question['type'],
                        ]);
                    }
                }
            });
            return to_route('emp.performance-evaluations.lists',['view'=>'templates'])->with('success', 'Evaluation created successfully.');
        } catch (\Exception $th) {
            return redirect()->back()->with('error', 'Failed to create evaluation.');
        }
    }

        
    public function updateTemplate(Request $request, $id) 
    {
        $request->validate([
            'total_score' => 'nullable|integer',
            'title' => 'required|string',
            'description' => 'required|string',
            'sections' => 'required|array',
            'comments' => 'nullable|string'
        ]);

        try {
            DB::transaction(function () use ($request, $id) {
                $company_id = InitS::getCompanyId();
                $company = Company::find($company_id);
                $evaluation = $company->evaluationTemplates()->find($id);
                $evaluation->update([
                    'title' => $request->title,
                    'description' => $request->description,
                    'total_score' => $request->total_score,
                    'comments' => $request->comments,
                    'evaluation_type' => $request->evaluation_type,
                ]);
                $evaluation->evaluationSections()->delete();
                foreach ($request->sections as $section) {
                    $sectionModel = $evaluation->evaluationSections()->create([
                        'name' => $section['name'],
                    ]);
                    foreach ($section['questions'] as $question) {
                        $sectionModel->evaluationQuestions()->create([
                            'scale_id' => $question['scale'],
                            'question_text' => $question['text'],
                            // 'slug' => Str::slug($question['text']).'-'.Str::random(10),
                            'slug' => Str::slug($question['text']),
                            'answer_type' => $question['type'],
                        ]);
                    }
                }
            });
            return to_route('emp.performance-evaluations.lists',['view'=>'templates'])->with('success', 'Evaluation updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to create evaluation.');
        }
    }

    public function getScaleList(Request $request) 
    {
        $request->validate([
            'field_type' => 'required|string',
        ]);

        try {
            $company_id = InitS::getCompanyId();
            $user_id = auth()->id();
            $scales = Scale::where('company_id', $company_id)
            ->where('field_type', $request->field_type)
            ->get();
            return response()->json(['scales' => $scales,'success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to get scale list.', 'success' => false], 500);
        }
    }

    public function deleteTemplate($id) {
        try {
            $evaluation = EvaluationTemplate::find($id);
            $evaluation->delete();
            return redirect()->back()->with('success', 'Evaluation deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete evaluation.');
        }
    }

    public function deleteAssignTemplate($id) 
    {
        try {
            $evaluation = AssignEvaluation::find($id);
            $evaluation->delete();
            return redirect()->back()->with('success', 'Assigned Evaluations deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete evaluation.');
        }
    }

    public function assignTemplate(Request $request) 
    {
        $user = User::find(4);
        $validator = Validator::make($request->all(), [
            'evaluation_type' => 'required|in:self_evaluation,peer_evaluation,manager_evaluation',
            'template' => 'required',
            'schedule' => 'required',
        ]);
        $validator->sometimes('assign_to', 'required|array|min:1', function ($input) {
            return in_array($input->evaluation_type, ['self_evaluation', 'peer_evaluation', 'manager_evaluation']);
        });
        $validator->sometimes('evaluation_for', 'required|array|min:1', function ($input) {
            return in_array($input->evaluation_type, ['peer_evaluation', 'manager_evaluation']);
        });
        $validator->sometimes('custom_schedule_val', 'required', function ($input) {
            return $input->schedule === 'custom';
        });
        $validator->sometimes('custom_schedule', 'required', function ($input) {
            return $input->schedule === 'custom';
        });
        $validator->validate();
        
        try {
            $company_id = InitS::getCompanyId();
            $evaluation = DB::transaction(function () use($request,$company_id) {
                if ($request->has('edit') && $request->query('edit') == 'yes') 
                {
                    $evaluation = AssignEvaluation::findOrFail($request->input('evaluation_id'));

                    $previousType = $evaluation->evaluation_type;
                    $newType = $request->input('evaluation_type');

                    // Updating Code
                    $evaluation->update([
                        'company_id' => $company_id,
                        'created_by' => auth()->id(),
                        'evaluation_template_id' => $request->input('template'),
                        'evaluation_type' => $newType,
                        'schedule' => $request->input('schedule'),
                        'repeat_every' => $request->input('custom_schedule_val', 0),
                        'time_unit' => $request->has('custom_schedule') ? $request->input('custom_schedule') : null,
                    ]);

                    // Remove old data if evaluation type has changed
                    if ($previousType !== $newType) 
                    {
                        if ($previousType === 'self_evaluation') {
                            $evaluation->selfEvaluationAssignments()->detach();
                        } elseif (in_array($previousType, ['peer_evaluation', 'manager_evaluation'])) {
                            $assignForList = AssignForEvaluation::where('assign_evaluation_id', $evaluation->id)->get();

                            foreach ($assignForList as $assignFor) {
                                // Delete associated assign_to_evaluations
                                \App\Models\AssignToEvaluation::where('assign_for_evaluation_id', $assignFor->id)->delete();
                                $assignFor->delete();
                            }
                        }
                    }

                    if ($request->input('evaluation_type') == 'self_evaluation') {
                        $evaluation->selfEvaluationAssignments()->sync($request->input('assign_to'));
                    }else {
                        $evaluationForUsers = $request->input('evaluation_for', []);
                        $evaluationToUsers = $request->input('assign_to', []);

                        // Sync the 'for' assignments in bulk.
                        $evaluation->forEvaluationAssignments()
                            ->sync($evaluationForUsers);

                        // For each 'for' assignment, sync the 'to' relationships.
                        foreach ($evaluationForUsers as $forUserId) {
                            $pivot = AssignForEvaluation::firstWhere([
                                'assign_evaluation_id' => $evaluation->id,
                                'user_id' => $forUserId
                            ]);

                            if ($pivot) {
                                // Make sure to sync only the assigned_to users
                                $pivot->assignToEvaluations()
                                    ->sync($evaluationToUsers);
                            }
                        }
                    }
                } else {
                    $evaluation = AssignEvaluation::create([
                        'company_id' => $company_id,
                        'created_by' => auth()->id(),
                        'evaluation_template_id' => $request->input('template'),
                        'evaluation_type' => $request->input('evaluation_type'),
                        'schedule' => $request->input('schedule'),
                        'repeat_every' => $request->has('custom_schedule_val') ? $request->input('custom_schedule_val') : 0,
                        'time_unit' => $request->has('custom_schedule') ? $request->input('custom_schedule') : null,
                    ]);

                    if ($request->input('evaluation_type') == 'self_evaluation') {
                        $evaluation->selfEvaluationAssignments()->attach($request->input('assign_to'));
                    } else {
                        $evaluationForUsers = $request->input('evaluation_for', []);
                        $evaluationToUsers = $request->input('assign_to', []);

                        foreach ($evaluationForUsers as $forUserId) {
                            $assignForEvaluation = AssignForEvaluation::create([
                                'assign_evaluation_id' => $evaluation->id,
                                'user_id' => $forUserId,
                            ]);

                            $assignForEvaluation->assignToEvaluations()->attach($evaluationToUsers);
                        }
                    }
                }
                return $evaluation;
            });
            return to_route('emp.performance-evaluations.lists',
            ['view'=>'assign','evaluation_id'=>$evaluation->id,'edit'=>'yes'])->with('success', 'Evaluation assigned successfully.');
            return back()->with('success', 'Evaluation assigned successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error','Failed to assign evaluation.');
        }
    }

    public function getTemplate($type) {
        $company_id = InitS::getCompanyId();
        try {
            $templates = EvaluationTemplate::where('company_id', $company_id)->where('evaluation_type', $type)->get();
            $employees = User::with('employeeDetails')->role(RoleEnum::EMPLOYEE->value)->where('company_id', auth()->id())->get();
            return response()->json(['templates' => $templates, 'employees' => $employees, 'success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to get evaluation.', 'success' => false], 500);
        }
    }

    public function getAssignedEmployeeList(Request $request) {
        $request->validate([
            'selected_employee' => 'required|array',
        ]);

        try {
            $selectedEmployees = $request->input('selected_employee');
            $employees = User::with('employeeDetails')->role(RoleEnum::EMPLOYEE->value)->where('company_id', auth()->id())->whereNotIn('id',$selectedEmployees)->get();
            return response()->json(['employees' => $employees, 'success' => true]);
        } catch (\Exception $th) {
            return response()->json(['error' => 'Failed to get employees.', 'success' => false], 500);
        }
    }

    public function updateDueDate(Request $request,$id) {
        $request->validate([
            'due_date' => 'required',
            'evaluation_id' => 'required',
        ]);
        $formatedDate = Carbon::parse($request->input('due_date'))->format('Y-m-d');

        try {
            $assignEvaluation = AssignEvaluation::firstWhere('id', $request->input('evaluation_id'));
            if ($request->input('dataType') == 'self_evaluation') {
                $assignEvaluation->selfEvaluationAssignments()->wherePivot('id',$id)->update(['due_date' => $formatedDate]);
            } else {
                $assignEvaluation->forEvaluationAssignments()->wherePivot('id',$id)->update(['due_date' => $formatedDate]);
            }

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to update due date.', 'success' => false], 500);
        }
    }

    public function calculateScore(Request $request) 
    {
        $request->validate([
            'scaleId' => 'required|integer',
        ]);
        try {
            $scale = Scale::find($request->input('scaleId'));
            $totalScore = $scale->scaleItems->sum('score');
            return response()->json(['total_score' => $totalScore, 'success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to calculate score.', 'success' => false], 500);
        }
    }
}
