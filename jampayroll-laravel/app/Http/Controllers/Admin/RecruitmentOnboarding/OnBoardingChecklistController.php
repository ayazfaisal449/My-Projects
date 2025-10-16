<?php

namespace App\Http\Controllers\Admin\RecruitmentOnboarding;

use App\Models\User;
use App\Helpers\InitS;
use App\Models\Checklist;
use Illuminate\Http\Request;
use App\Models\ChecklistDetail;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\RecruitmentOnboarding\OnBoardingChecklist\CreateRequest;
use App\Http\Requests\RecruitmentOnboarding\OnBoardingChecklist\ChecklistTemplateRequest;

class OnBoardingChecklistController extends Controller
{
    public function checklists(Request $request) 
    {
        $company_Id = InitS::getCompanyId();
        $checklists = $templates = $checklistDetails = $users = [];
        $checklist = null;

        if (request()->query('type') == null && request()->query('type') != 'assigned') 
        {
            $checklists = ChecklistDetail::with(['checklist', 'user'])
                ->whereHas('checklist', function ($query) use ($company_Id) {
                    $query->where('company_id', $company_Id);
                })->where(function ($query) {
                    $query->whereHas('checklist', function ($q) {
                        $q->where('status', 'individual');
                    })
                    ->orWhere(function ($q) {
                        $q->whereNotNull('assigned_to')
                            ->whereHas('checklist', function ($subQ) {
                                $subQ->where('status', 'group');
                            });
                    });
                })
                ->where('status','pending')
                ->orderBy('created_at', 'desc')
                ->get();

                $templates = Checklist::where('company_id', $company_Id)
                            ->where('status', 'group')
                            ->orderBy('id','desc')
                            ->get();
        } else {
            $user_id = InitS::getUserId();
            $rolesArray = Role::where('created_by', $user_id)->pluck('name')->toArray();
            $users = User::role($rolesArray)->where('company_id',$user_id)->latest()->get();

            $templateId = decrypt_id($request->query('template') != null ? $request->query('template') : null);
            $checklist = Checklist::findOrFail($templateId);
            $checklistDetails = $checklist->checklistDetails()->orderBy('id', 'asc')->get();
        }
        
        return view('admin.hiring.pages.onboarding', compact('checklists', 'templates','checklist' ,'checklistDetails', 'users'));
    }

    public function completedTasks() 
    {
        try {
            $company_Id = InitS::getCompanyId();
            $checklists = ChecklistDetail::with(['checklist', 'user'])
                ->whereHas('checklist', function ($query) use ($company_Id) {
                    $query->where('company_id', $company_Id);
                })
                ->where('status','completed')
                ->orderBy('created_at', 'desc')
                ->get();
            return view('admin.hiring.pages.completed_tasks',compact('checklists'));
        } catch (\Exception $e) {
            return back();
        }
    }

    public function createChecklist() 
    {
        try {
            $user_id = InitS::getUserId();
            $rolesArray = Role::where('created_by', $user_id)->pluck('name')->toArray();
            $users = User::role($rolesArray)->where('company_id',$user_id)->latest()->get();
            return view('admin.hiring.pages.create_task', compact('users'));
        } catch (\Exception $e) {
            return  redirect()->back()->with('error', 'Something went wrong, please try again later.');
        }
    }

    public function storeChecklist(CreateRequest $request) 
    {
        try {
            $company_Id = InitS::getCompanyId();
            DB::transaction(function () use($company_Id, $request) {
                $checklist = Checklist::create([
                    'company_id' => $company_Id,    
                    'created_by' => auth()->id(),
                ]);

                $checklist->checklistDetail()->create([
                    'assigned_to' => $request->input('assign_to'),
                    'due_date' => $request->input('due_date'),
                    'priority' => $request->input('priority') !== null ? $request->input('priority') : 'low',
                    'description' => $request->input('description'),
                ]);
            });
            return to_route('recruitment-onboarding.on-boarding-checklist.checklist.lists')->with('success', 'Checklist created successfully.');
        } catch (\Exception $e) {
            return  redirect()->back()->with('error', 'Something went wrong, please try again later.');
        }
    }

    public function editChecklist($id) 
    {
        try {
            $id = decrypt_id($id);
            $user_id = InitS::getUserId();

            $rolesArray = Role::where('created_by', $user_id)->pluck('name')->toArray();
            $users = User::role($rolesArray)->where('company_id',$user_id)->latest()->get();
            $task = ChecklistDetail::findOrFail($id);

            return view('admin.hiring.pages.edit_task', compact('task', 'users'));
        } catch (\Exception $e) {
            return  redirect()->back()->with('error', 'Something went wrong, please try again later.');
        }
    }

    public function updateChecklist(CreateRequest $request, $id) 
    {
        try {
            $id = decrypt_id($id);
            $checklist = ChecklistDetail::findOrFail($id);
            $checklist->update([
                'assigned_to' => $request->input('assign_to'),
                'due_date' => $request->input('due_date'),
                'priority' => $request->input('priority'),
                'description' => $request->input('description'),
            ]);
            return to_route('recruitment-onboarding.on-boarding-checklist.checklist.lists')->with('success', 'Checklist created successfully.');
        } catch (\Exception $e) {
            return  redirect()->back()->with('error', 'Something went wrong, please try again later.');
        }
    }

    public function updateStatus(Request $request, $id) 
    {
        $request->validate(['status' => 'required|in:completed,pending']);
        try {
            $checklist = ChecklistDetail::findOrFail($id);
            $checklist->update([
                'status' => $request->input('status'),
            ]);
            return response()->json(['status'=>true]);
        } catch (\Exception $e) {
            return response()->json(['status'=>false, 'message' => $e->getMessage()]);
        }
    }

    public function checklistTemplates()
    {
        $company_Id = InitS::getCompanyId();
        $checklists = Checklist::where('company_id', $company_Id)
        ->where('status', 'group')->orderBy('created_at', 'desc')->get();
        return view('admin.hiring.pages.checklist_templates', compact('checklists'));
    }

    public function createTemplate()
    {
        return view('admin.hiring.pages.create_checklist_template');
    }

    public function storeChecklistTemplate(ChecklistTemplateRequest $request) 
    {
        try {
            $company_Id = InitS::getCompanyId();
            DB::transaction(function () use($company_Id, $request) {
                $checklist = Checklist::create([
                    'company_id' => $company_Id,    
                    'created_by' => auth()->id(),
                    'title' => $request->input('title'),
                    'status' => 'group',
                ]);

                // append description to each task as key
                $request->merge(['task' => array_map(function ($task) {
                    return ['description' => $task];
                }, $request->input('task'))]);
                $checklist->checklistDetails()->createMany($request->input('task'));
            });
            return to_route('recruitment-onboarding.on-boarding-checklist.checklist_template.lists')
            ->with('success', 'Checklist created successfully.');
        } catch (\Exception $e) {
            return  redirect()->back()->with('error', 'Something went wrong, please try again later.');
        }
    }

    public function viewTemplate($id) 
    {
        try {
            $id = decrypt_id($id);
            $checklist = Checklist::findOrFail($id);
            $checklistDetails = $checklist->checklistDetails()->orderBy('id', 'asc')->get();
            return view('admin.hiring.pages.view_checklist_template', compact('checklistDetails', 'checklist'));
        } catch (\Exception $e) {
            return  redirect()->back()->with('error', 'Something went wrong, please try again later.');
        }
    }

    public function editTemplate($id) 
    {
        try {
            $id = decrypt_id($id);
            $checklist = Checklist::findOrFail($id);
            $checklistDetails = $checklist->checklistDetails()->orderBy('id', 'asc')->get();
            return view('admin.hiring.pages.edit_checklist_template', compact('checklistDetails', 'checklist'));
        } catch (\Exception $e) {
            return  redirect()->back()->with('error', 'Something went wrong, please try again later.');
        }
    }

    public function updateTemplate(ChecklistTemplateRequest $request, $id) 
    {
        try {
            $id = decrypt_id($id);
            $checklist = Checklist::findOrFail($id);
            $checklist->update([
                'title' => $request->input('title'),
            ]);
            $checklist->checklistDetails()->delete();
            // append description to each task as key
            $request->merge(['task' => array_map(function ($task) {
                return ['description' => $task];
            }, $request->input('task'))]);
            $checklist->checklistDetails()->createMany($request->input('task'));
            return to_route('recruitment-onboarding.on-boarding-checklist.checklist_template.lists')
            ->with('success', 'Checklist updated successfully.');
        } catch (\Exception $e) {
            return  redirect()->back()->with('error', 'Something went wrong, please try again later.');
        }
    }

    public function deleteTemplate($id) 
    {
        try {
            $id = decrypt_id($id);
            $checklist = Checklist::findOrFail($id);
            $checklist->delete();
            return to_route('recruitment-onboarding.on-boarding-checklist.checklist_template.lists')
            ->with('success', 'Checklist deleted successfully.');
        } catch (\Exception $e) {
            return  redirect()->back()->with('error', 'Something went wrong, please try again later.');
        }
    }

    public function bulkStatus(Request $request, $id, $statusType) 
    {
        $request->validate([
            'due_date' => 'sometimes|required|date',
            'assign_to' => 'sometimes|required|numeric',
            'priority' => 'sometimes|required|in:low,moderate,high',
        ]);
        try {
            $id = decrypt_id($id);
            $checklist = Checklist::findOrFail($id);
            if ($statusType == 'date') {
                $checklist->checklistDetails()->update([
                    'due_date' => $request->input('due_date'),
                ]);
                return back()->with('success', 'Due date updated successfully.');
            } 

            if ($statusType == 'assign_user') {
                $checklist->checklistDetails()->update([
                    'assigned_to' => $request->input('assign_to'),
                ]);
                return back()->with('success', 'User assigned successfully.');
            }

            if ($statusType == 'priority') {
                $checklist->checklistDetails()->update([
                    'priority' => $request->input('priority'),
                ]);
                return back()->with('success', 'Priority updated successfully.');
            }
            return back()->with('error', 'Invalid request.');
        } catch (\Exception $e) {
            return  redirect()->back()->with('error', 'Something went wrong, please try again later.');
        }
    }

    public function loadHtml(Request $request) 
    {
        $request->validate([
            'id' => 'required|numeric',
            'type' => 'required|in:load_date,load_user,load_priority',
        ]);
        try 
        {
            $title = '';
            $html = '';
            $id = $request->input('id');
            $type = $request->input('type');
            $checklistDetails = ChecklistDetail::findOrFail($id);
            $url = route('recruitment-onboarding.on-boarding-checklist.checklist_template.single-checklist-temp-status',['id'=>encrypt_id($checklistDetails->id)]);

            if($type == 'load_date') {
                $title = '<i class="fa-solid fa-calendar-days text-info"></i> Due Date';
                $html = '<label class="form-label">Due Date</label>
                <div class="input-group input-group-outline focused is-focused">
                    <input type="date" min="' . \Carbon\Carbon::today()->toDateString() . '" name="due_date" class="form-control w-100" value="' . $checklistDetails->due_date . '" />
                </div>';
                return response()->json(['status'=>true, 'html' => $html, 'title' => $title,'url'=> $url ]);
            }

            if($type == 'load_user') {
                $user_id = InitS::getUserId();
                $rolesArray = Role::where('created_by', $user_id)->pluck('name')->toArray();
                $users = User::role($rolesArray)->where('company_id', $user_id)->latest()->get();

                $title = '<i class="fa-solid fa-clipboard-user text-warning"></i> Assign To';

                $html = '<label class="form-label">Select the employee you want to assign the task?</label>
                        <div class="input-group input-group-outline focused is-focused">
                            <select name="assign_to" class="form-select px-3 border rounded w-100">
                                <option value="">Select</option>';

                foreach ($users as $user) {
                    $selected = ($user->id == $checklistDetails->assigned_to) ? 'selected' : '';
                    $html .= '<option value="' . $user->id . '" ' . $selected . '>' . htmlspecialchars($user->name) . '</option>';
                }

                $html .= '</select></div>';

                return response()->json(['status'=>true, 'html' => $html, 'title' => $title,'url'=> $url ]);
            }

            if($type == 'load_priority') {
                $title = '<i class="fa-solid fa-arrow-up-wide-short text-success"></i>Set Priority';
                $priorities = ['low' => 'Low', 'moderate' => 'Moderate', 'high' => 'High'];
                $selectedPriority = $checklistDetails->priority ?? '';

                $html = '<label class="form-label">Select the priority of the tasks</label>
                        <div class="input-group input-group-outline focused is-focused">
                            <select name="priority" class="form-select px-2 border rounded w-100">';

                foreach ($priorities as $key => $value) {
                    $selected = ($key === $selectedPriority) ? 'selected' : '';
                    $html .= '<option value="' . $key . '" ' . $selected . '>' . htmlspecialchars($value) . '</option>';
                }

                $html .= '</select></div>';
                return response()->json(['status'=>true, 'html' => $html, 'title' => $title,'url'=> $url ]);
            }
            return response()->json(['status'=>false, 'message' => 'Invalid request.']);
        } catch (\Exception $e) {
            return response()->json(['status'=>false, 'message' => $e->getMessage()]);
        }
    }

    public function updateSingleChecklistTempStatus(Request $request, $id) 
    {
        $request->validate([
            'due_date' => 'sometimes|nullable|date',
            'assign_to' => 'sometimes|nullable|numeric',
            'priority' => 'sometimes|nullable|in:low,moderate,high',
        ]);

        try {
            $id = decrypt_id($id);
            $checklistDetails = ChecklistDetail::findOrFail($id);
            if ($request->has('due_date')) {
                $checklistDetails->update(['due_date' => $request->input('due_date')]);
            }
            if ($request->has('assign_to')) {
                $checklistDetails->update(['assigned_to' => $request->input('assign_to')]);
            }
            if ($request->has('priority')) {
                $checklistDetails->update(['priority' => $request->input('priority')]);
            }
            return redirect()->back()->with('success', 'Checklist status updated successfully.');
        } catch (\Exception $e) {
            return  redirect()->back()->with('error', 'Something went wrong, please try again later.');
        }
    }
}
