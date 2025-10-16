<div class="modal-content">
    <div class="modal-header">
        @if ($task->status != 'completed')
            <a href="{{ route('case.task.complete', $task->id) }}">
                <h5 class="h5 modal-title">
                    <button class="btn btn-sm btn-outline-info mb-0 text-dark ">Mark as complete</button>
                </h5>
            </a>
            @elseif ($task->status == 'completed'&& $task->assign_by==Auth::id())
            <a href="{{ route('case.task.complete', $task->id) }}">
                <h5 class="h5 modal-title">
                    <button class="btn btn-sm btn-outline-info mb-0 text-dark ">Mark as InComplete</button>
                </h5>
            </a>
        @endif
        <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="pt-4 modal-body">
        <input id="jkanban-task-id" class="d-none" />
        <div hidden>
            <div class="input-group input-group-static mb-4">
                <label>Task Assignee</label>
                <input class="form-control" placeholder="Task Title" id="jkanban-task-title" type="text">
            </div>
            <div class="input-group input-group-static mb-4">
                <label>Task Assignee</label>
                <input class="form-control" placeholder="User" id="jkanban-task-assignee" type="text">
            </div>
            <div class="input-group input-group-static">
                <textarea class="form-control" placeholder="Task Description" id="jkanban-task-description" rows="4"></textarea>
            </div>
        </div>
        <div class="row">
            <form action="{{ route('common.task.update') }}"  method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-3"><b>Heading</b></div>
                    <div class="col-md-9  d-flex pb-3">
                        <i class="fa fa-header" aria-hidden="true"
                            style="padding-right: 10px;font-size:28px;padding-top: 8px;"></i>
                        <div for="field" class="input-group input-group-outline  ">
                            <input type="text" name="title" class="form-control " value="{{ $task->title ?? '' }}" >
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <p>Assign By</p>
                    </div>
                    <div class="col-md-9 d-flex pb-3">
                        <i class="fa fa-calendar-check-o" aria-hidden="true"
                            style="padding-right: 10px;font-size:28px;padding-top: 8px;"></i>
                        <div for="field" class="input-group input-group-outline  ">
                            <input type="text" readonly value="{{$task->assignBy->full_name??''}}" class="form-control">
                            <input type="hidden" name="id" value="{{$task->id}}">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <p> Assign To</p>
                    </div>
                    <div class="col-md-9 d-flex pb-3">
                        <i class="fa fa-user" aria-hidden="true"
                            style="padding-right: 10px;font-size:28px;padding-top: 8px;"></i>
                        <div for="field" class="input-group input-group-outline  ">

                            @if ($task->assign_to == Auth::id())
                            <select class=" form-control" name="assign_to">
                                <option value="{{$task->assign_to }}" selected >{{Auth::user()->full_name??''}}</option>
                            </select>
                            @else
                            <select class=" form-control" name="assign_to">
                                <option value="{{$clientCase->attorney_id}}" {{$task->assign_to ==$clientCase->attorney_id?'selected':'' }} class="{{Auth::user()->hasRole('Attorney') =='Attorney'?'d-none':'' }} ">{{$clientCase->attorney->full_name}}  - (Attorney)</option>
                                <option value="{{$clientCase->advisor_id}}" {{$task->assign_to ==$clientCase->advisor_id?'selected':'' }}  class="{{Auth::user()->hasRole('Advisor') =='Advisor'?'d-none':'' }} ">{{$clientCase->advisor->full_name}} - (Advisor)</option>
                                <option value="{{$clientCase->client_id}}" {{$task->assign_to ==$clientCase->client_id?'selected':'' }} >{{$clientCase->client->first_name??''}}  - (Client)</option>
                            </select>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <p>Due Date</p>
                    </div>
                    <div class="col-md-9  d-flex pb-3">
                        <i class="fa fa-calendar-o" aria-hidden="true"
                            style="padding-right: 10px;font-size:28px;padding-top: 8px;"></i>
                        <div for="field" class="input-group input-group-outline  ">
                            <input type="date" name="due_date" value="{{ $task->due_date??'' }}"
                                class="form-control  date_picker">
                        </div>

                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <p>Title</p>
                    </div>
                    <div class="col-md-9">
                        <p><i class="fa fa-circle" aria-hidden="true" style="padding-right: 10px;color:#26B86E"></i><a
                                href="javascript:;">{{ $clientCase->case_name ?? '' }}
                            </a> </p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <p>Status</p>
                    </div>
                    <div class="col-md-9">
                        <p> {{ $task->task_stage == 1
                            ? 'Data Gathering'
                            : ($task->task_stage == 2
                                ? 'Financial Review'
                                : ($task->task_stage == 3
                                    ? 'Legal Review'
                                    : ($task->task_stage == 4
                                        ? 'Documents Drafted'
                                        : 'NA'))) }}
                        </p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <p>Description</p>
                    </div>
                    <div class="col-md-9">
                        <div for="field" class="input-group input-group-outline  " >
                            <textarea name="description" class="form-control" rows="3" placeholder="Description" {{ $task->assign_by != Auth::id() ? 'readonly' : '' }}>{{ $task->description??'' }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="button-row d-flex my-3">
                    @if ($task->status == 'completed')
                    <button class="btn bg-gradient-success btn-3d ms-auto mb-0  btn-sm" disabled>Task Completed</button>
                    @else
                    <button class="btn bg-gradient-success btn-3d ms-auto mb-0  btn-sm"
                        type="submit" title="Next" >Update Task</button>
                    @endif

                </div>
            </form>
            <div class="col-12 table-responsive getMessage" id="chat_body"
                style="max-height: 41vh;min-height: 41vh;">
                @foreach ($task->TaskComment as $comment)
                    <div class="col-md-12 mb-4" style="background: #eeeeee;border-radius: 10px; ">
                        <div class="row mt-2">
                            @if ($comment->user->deleted_at == null)
                                @if ($comment->user->image == null)
                                    <div
                                        class="col-2 mt-2 p-1 {{ Auth::id() == $comment->posted_by ? 'order-5' : '' }}">
                                        <span class="p-2 ms-3 rounded-circle bg-primary text-white">
                                            {{ ucfirst(isset($comment->user->full_name[0]) ? $comment->user->full_name[0] : 'NA') }}

                                        </span>
                                    </div>
                                @else
                                    <div
                                        class="col-2 p-1 {{ Auth::user()->id == $comment->posted_by ? 'order-5' : '' }}">
                                        <img width="40" height="40" class="rounded-circle ms-2"
                                            src="{{ $comment->user->image ?? '' }}" />
                                    </div>
                                @endif
                            @else
                                <div class="col-2 mt-2 p-1">
                                    <span class="p-2 rounded-circle bg-primary text-white">
                                        <i class="fas fa-user-slash"></i>
                                    </span>
                                </div>
                            @endif
                            <div class="col-10 {{ Auth::user()->id == $comment->posted_by ? 'order-2' : '' }}"
                                style="background: #eeeeee;border-radius: 10px; ">
                                <p class="mb-0 pb-0">
                                    <span style="font-size: 14px;">
                                        <b>
                                            @if ($comment->user && $comment->user->deleted_at == null)
                                                {{ $comment->user->full_name }}
                                            @else
                                                User Deleted
                                            @endif
                                        </b>
                                    </span>
                                    <span class="text-lowercase"
                                        style="float:right;font-size: 14px;"><b>{{ $comment->created_at->format('d-m-y h:m A') }}</b></span>
                                </p>
                                <p class="mb-0 pb-0 mt-0 pt-0"
                                    style="line-height: 20px;margin-top:5px;font-size: 12px;">
                                    {{ $comment->message ? $comment->message : '' }}
                                    @if ($comment->document_id != '' && $comment->document_id != null)
                                        @if ($comment->message)
                                            <br>
                                        @endif
                                        @if ($comment->document->deleted_at == null)
                                            <a href="{{ Storage::disk('public')->exists($comment->document->file) ? Storage::disk('public')->url($comment->document->file) : '#' }}"
                                                target="_blank" rel="tooltip"
                                                title="{{ $comment->document->name }}"
                                                class="btn btn-link bg-transparent text-dark p-1 mt-0 mb-0 0 ml-0 mr-0 w-auto">
                                                {!! getIcon($comment->document->type) !!}
                                            </a>
                                        @else
                                            File Deleted
                                        @endif
                                    @endif
                                <p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="box-footer">
                <form id="chat_form" class="mb-0" method="post" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" class="task_id" value="{{ $task->id }}" name="task_id">
                    <input type="hidden" class="case_id" value="{{ $clientCase->id }}" name="case_id">
                    <div class="bmd-form-group is-filled">
                        <div class="input-group"
                            style="border: 1px solid #bbb2b2; border-radius: 10px;padding:3px;background: #eeeeee;">
                            <input type="text" name="message" id="chat_message" placeholder="Write write here"
                                class="form-control" style="background-image:none;" autocomplete="none">
                            <div class="input-group-append" style="z-index: 99999">
                                <span class="input-group-text p-1 mx-4">
                                    <label for="chat_file" rel="tooltip" title=" attach file" class="m-0">
                                        <span class="cursor-pointer"><i class="fas fa-paperclip text-dark"
                                                style="font-size: 17px"></i>
                                            <input type="file" id="chat_file" name="file" style="display:none"
                                                autocomplete="none">
                                        </span>
                                    </label>
                                </span>
                                <span class="input-group-text p-1">
                                    <button class="text-dark btn-link btn bg-transparent p-0 m-0" id="chat_btn"
                                        type="submit"><i class="fa fa-send m-0"></i></button>
                                </span>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

