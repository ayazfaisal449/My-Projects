<div class="row mt-2 h-100">
    <div class="col-12">
        <div class="card">
            <!-- Card header -->
            <div class="card-header pb-0">
                <div class="row justify-content-center">
                    <div class="col-md-12">
                        <h5 class="mb-0">Assigned Evaluations</h5>
                    </div>
                    <div class="row bg-lightgreen border-radius-lg shadow mb-4 mt-3" style="opacity: 0.7 !important;">
                        <div class="col-2 my-2 text-bold text-dark">
                            Evaluation Type
                        </div>
                        <div class="col-7 my-2 text-bold text-dark">
                            @if ($assignEvaluationView->evaluation_type == 'self_evaluation')
                                {{ __('Self Evaluation') }}
                            @elseif($assignEvaluationView->evaluation_type == 'peer_evaluation')
                                {{ __('Peer Evaluation') }}
                            @elseif($assignEvaluationView->evaluation_type == 'manager_evaluation')
                                {{ __('Manager Evaluation') }}
                            @endif
                        </div>
                        <div class="col-3 text-end my-1">
                            <button class="btn btn-outline-success btn-sm bg-lightgreen">
                                <span class="text-dark mx-2">Score</span>
                                <span class="fst-italic">{{ $assignEvaluationView->evaluationTemplate->total_score ?? '' }}</span>
                            </button>
                        </div>
                        <div class="col-2 my-2 text-bold text-dark">
                            Title
                        </div>
                        <div class="col-10 my-2 text-bold text-dark">
                            {{ $assignEvaluationView->evaluationTemplate->title ?? '' }}
                        </div>
                        <div class="col-2 my-2 text-bold text-dark">
                            Comments
                        </div>
                        <div class="col-10 my-2 text-bold text-dark">
                            {{ $assignEvaluationView->evaluationTemplate->comments ?? '' }}
                        </div>
                        <div class="col-2 my-2 text-bold text-dark">
                            Description
                        </div>
                        <div class="col-10 my-2 text-bold text-dark">
                            {{ $assignEvaluationView->evaluationTemplate->description ?? '' }}
                        </div>
                    </div>
                    <div class="row border card shadow-none">
                         <div class="table-responsive">
                            @if ($assignEvaluationView->evaluation_type == 'self_evaluation')
                                <table class="table table-flush" id="datatable-search">
                                    <thead class="thead-light bg-lightgreen">
                                        <tr>
                                            <th width="25%">Assignees</th>
                                            <th width="25%">Score</th>
                                            <th width="25%">Due Date</th>
                                            <th width="25%">Status</th>
                                            <th width="25%">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody> 
                                        @foreach ($assignEvaluationView->selfEvaluationAssignments ?? [] as $assignment)
                                        @php
                                            $assignEvaluation = \App\Models\AssignEvaluation::where('id', $assignment->pivot->assign_evaluation_id)->first();
                                            $data=$assignEvaluation->selfEvaluationResponses ? $assignEvaluation->selfEvaluationResponses()->where('assign_self_evaluation_id', $assignment->pivot->id)->first() : null;
                                            $score = $data ? $data->score : 'N/A';
                                        @endphp
                                        <tr>
                                            <td class="text-sm font-weight-normal">{{ $assignment->employeeDetails->first_name ?? '' }}</td>
                                            <td class="text-sm font-weight-normal">
                                                {{ $score ?? 'N/A' }}
                                            </td>
                                            <td class="text-sm font-weight-normal">
                                                {{ isset($assignment->pivot->due_date) ? \Carbon\Carbon::parse($assignment->pivot->due_date)->format('d-m-Y') : '00:00:00' }}
                                            </td>
                                            <td class="text-sm font-weight-normal">
                                                @if ($assignment->pivot->status == 'completed')
                                                <span class="badge badge-success">Completed</span>
                                                @elseif($assignment->pivot->status == 'pending')
                                                <span class="badge badge-info">Pending</span>
                                                @endif
                                            </td>
                                            <td class="text-sm font-weight-normal">
                                                <a href="{{ route('emp.performance-evaluations.lists',['view'=>'self_evaluation_response','id' => encrypt_id($assignment->pivot->assign_evaluation_id),'self_evaluation_id'=>encrypt_id($assignment->pivot->id)]) }}">
                                                    <i class="fa fa-eye text-info"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @else
                                <table class="table table-flush" id="datatable-search">
                                    <thead class="thead-light bg-lightgreen">
                                        <tr>
                                            <th width="25%">Evaluatee</th>
                                            <th width="25%">Score</th>
                                            <th width="25%">Due Date</th>
                                            <th width="25%">Evaluator</th>
                                            <th width="25%">Status</th>
                                            <th width="25%">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody> 
                                        @foreach ($assignEvaluationView->forEvaluationAssignments ?? [] as $assignment)
                                        @php
                                            $assignTo = \App\Models\AssignToEvaluation::where('assign_for_evaluation_id', $assignment->pivot->id)->get();

                                            $assignEvaluation = \App\Models\AssignEvaluation::where('id', $assignment->pivot->assign_evaluation_id)->first();
                                            $data=$assignEvaluation->selfEvaluationResponses ? $assignEvaluation->selfEvaluationResponses()->where('assign_for_evaluation_id', $assignment->pivot->id)->first() : null;
                                            $score = $data ? $data->score : 'N/A';
                                            
                                        @endphp
                                        <tr>
                                            <td class="text-sm font-weight-normal">{{ $assignment->employeeDetails->first_name ?? '' }}</td>
                                            <td class="text-sm font-weight-normal">
                                                {{ $score ?? 'N/A' }}
                                            </td> 
                                            <td class="text-sm font-weight-normal">
                                                {{ isset($assignment->pivot->due_date) ? \Carbon\Carbon::parse($assignment->pivot->due_date)->format('d-m-Y') : '00-00-0000' }}
                                            </td>
                                            <td>
                                                @foreach ($assignTo as $at)
                                                {{ $at->user->employeeDetails->first_name ?? 'N/A' }},
                                                @endforeach
                                                {{-- {{ $assignment->pivot->assign_evaluation_id }}, --}}
                                            </td>
                                            <td class="text-sm font-weight-normal">
                                                @if ($assignment->pivot->status == 'completed')
                                                    <span class="badge badge-success">Completed</span>
                                                @elseif($assignment->pivot->status == 'pending')
                                                    <span class="badge badge-info">Pending</span>
                                                @endif
                                            </td>
                                            <td class="text-sm font-weight-normal">
                                                <a href="{{ route('emp.performance-evaluations.lists',['view'=>'evaluation_response','id' => encrypt_id($assignment->pivot->assign_evaluation_id),'for_evaluation_id'=>encrypt_id($assignment->pivot->id)]) }}">
                                                    <i class="fa fa-eye text-info"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @endif
                        </div>
                    </div>
                    <div class="row border card shadow-none p-3 mt-4">
                        @foreach ($assignEvaluationView->evaluationTemplate->evaluationSections ?? [] as $section)
                            <div class="row border card shadow-none mt-4 mb-2">
                                <div class="col-12 my-2 text-bold">
                                    {{ $section->name ?? '' }}
                                </div>
                                @foreach ($section->evaluationQuestions as $question)
                                <div class="col-12 my-2">
                                    {{ $question->question_text ?? '' }}
                                </div>
                                @if ($question->answer_type == 'input')
                                    <div class="col-md-6 my-2">
                                        <div class="input-group input-group-outline mb-3 focused is-focused">
                                            <label class="form-label">Title</label>
                                            <input type="text" class="form-control w-100" name="title" placeholder="Enter Text" required />
                                        </div>
                                    </div>
                                @elseif ($question->answer_type == 'radio')
                                    <div class="col-12 my-2 text-bold d-flex">
                                        <span class="mx-2"> Answer</span>
                                        <span>
                                            <div class="d-flex">
                                                @foreach ($question->scale->scaleItems ?? [] as $item)
                                                <div class="form-check ps-2 text-dark">
                                                    <input class="form-check-input" type="radio" name="radio_{{ $item->scale_id ?? '' }}" id="customRadio1" />
                                                    <label class="custom-control-label">{{ $item->option ?? '' }}</label>
                                                </div>
                                                @endforeach 
                                            </div>
                                        </span>
                                    </div>
                                @elseif ($question->answer_type == 'checkbox')
                                <div class="col-12 my-2 text-bold d-flex">
                                    <span class="mx-2"> Answer</span>
                                    <span>
                                        <div class="d-flex">
                                            @foreach ($question->scale->scaleItems ?? [] as $item)
                                            <div class="form-check ps-2 text-dark">
                                                <input class="form-check-input" type="checkbox" name="checkbox_{{ $item->scale_id ?? '' }}" id="customRadio1" />
                                                <label class="custom-control-label">{{ $item->option ?? '' }}</label>
                                            </div>
                                            @endforeach 
                                        </div>
                                    </span>
                                </div>
                                @endif
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
