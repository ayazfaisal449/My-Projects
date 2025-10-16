<div class="multisteps-form__content">
    <div class="col-lg-12 d-flex justify-content-between ">
        <div class="col-lg-12">
            <div class="my-2">
                <div class="card p-2">
                    <div class="row ">
                        <div class="d-flex  justify-content-between ">
                            <div class="accordion-header flex-grow-1">
                                <p class="text-dark font-weight-bold"> Stage 02<sub>(Tasks)</sub>
                            </div>
                            <div class="pe-2 ">
                                <a href="https://calendly.com/app/scheduled_events/user/me" target="_blank"
                                    class="btn btn-sm mb-0 btn-info text-white">View Scheduled Meetings
                                </a>
                            </div>
                            <div class="pe-2">
                                <div class="ms-auto my-auto">
                                    <a href="{{ route('calendly.index',(1)) }}"
                                        style="background: #01de98;text-transform:"
                                        class="btn bg-gradient-primary btn-sm mb-0">
                                        Create Meeting</a>
                                </div>
                            </div>
                             <div>
                                <button type="button" style="background: #76c37b;text-transform:"
                                    class="btn bg-gradient-primary btn-sm mb-0" onclick="AddTask(2)">
                                    Add New Task
                                </button>

                                </div>
                        </div>
                        <div class="col-lg-12">

                            <div class="table-responsive">
                                <table class="table align-items-center mb-0" >
                                    <thead style="background-color: #F4F6F8;">
                                        <tr>
                                            <th class="text-xs font-weight-bolder  " style="text-transform: none;">
                                                <div>
                                                    <div class="d-flex px-3 mb-0  ">
                                                        Task Title
                                                    </div>
                                                </div>
                                            </th>
                                            <th class=" text-xs font-weight-bolder  ">Due Date</th>
                                            <th class=" text-xs font-weight-bolder  ">Status</th>
                                            <th class=" text-xs font-weight-bolder  ">Assign By</th>
                                            <th class=" text-xs font-weight-bolder  ">Assign To</th>
                                            <th class="text-center  text-xs font-weight-bolder ">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($tasks as $task)
                                            @if ($task->task_stage == 2)
                                                <tr>
                                                    <td>
                                                        <div>
                                                            <div class="d-flex px-3 mb-0  ">
                                                                <a href="javascript:void(0);"class="showTaskAjax"
                                                                data-id="{{ $task->id }}">
                                                                    <p
                                                                        class="mb-0 py-1 mx-2 font-weight-normal text-xs">
                                                                        {{ $task->title }}</p>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-left  font-weight-normal text-xs">
                                                        {{ $task->due_date }}
                                                    </td>
                                                    <td class="text-left font-weight-normal text-xs">
                                                        {{ $task->status ?? '' }}
                                                    </td>
                                                    <td class="text-left font-weight-normal text-xs">
                                                        {{ $task->assignBy->full_name ?? '' }}
                                                    </td>
                                                    <td class="text-left font-weight-normal text-xs">
                                                        {{ $task->assignTo->full_name ?? '' }}
                                                    </td>
                                                    <td class="align-middle text-center">
                                                        <p class="text-xs font-weight-normal mb-0">
                                                        <div class="dropstart">
                                                            <a href="javascript:;" class="text-secondary"
                                                                id="dropdownMarketingCard" data-bs-toggle="dropdown"
                                                                aria-expanded="false">
                                                                <i class="material-icons text-xl">more_vert</i>
                                                            </a>
                                                            <ul class="dropdown-menu dropdown-menu-lg-start px-2 py-3"
                                                            aria-labelledby="dropdownMarketingCard">
                                                            <li class="d-flex showTaskAjax" data-id="{{ $task->id }}">
                                                                <div class="d-flex align-items-center py-1">
                                                                    <div class="ms-2">
                                                                        <h6 class="text-xs font-weight-normal my-auto">
                                                                            Edit/View
                                                                        </h6>
                                                                    </div>
                                                                </div>
                                                            </li>
                                                            <li>
                                                                <div class="d-flex align-items-center py-1">
                                                                    <div class="ms-2">
                                                                        @if ($task->status != 'completed')
                                                                            <a
                                                                                href="{{ route('case.task.complete', $task->id) }}">
                                                                                <h6
                                                                                    class="text-xs font-weight-normal my-auto">
                                                                                    Mark as Complete
                                                                                </h6>
                                                                            </a>
                                                                        @else
                                                                            <a href="javascript:;">
                                                                                <h6 class="text-xs font-weight-normal my-auto "
                                                                                    onclick="completeAlert(this)">
                                                                                    Completed
                                                                                </h6>
                                                                            </a>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </li>
                                                            @if ($task->status == 'completed')
                                                            <li>
                                                                <div class="d-flex align-items-center py-1">
                                                                    <div class="ms-2">
                                                                            <a
                                                                                href="{{ route('case.task.complete', $task->id) }}">
                                                                                <h6
                                                                                    class="text-xs font-weight-normal my-auto">
                                                                                    Mark as InComplete
                                                                                </h6>
                                                                            </a>

                                                                    </div>
                                                                </div>
                                                            </li>
                                                            @endif
                                                            {{-- @if ( $task->assign_by==Auth::id()) --}}
                                                            <li>
                                                                <div class="d-flex align-items-center py-1">
                                                                    <div class="ms-2">

                                                                                <h6 class="text-xs font-weight-normal my-auto">
                                                                                    <form   class="d-inline-block" action="{{ route('common.task.delete',$task->id) }}" method="POST">
                                                                                        @csrf
                                                                                        @method('DELETE')
                                                                                        <button type="submit" class=" dropdown-item  show-alert-delete-box px-0 text-bold" id="delete" >
                                                                                    Delete
                                                                                </button>
                                                                                </form>
                                                                                </h6>

                                                                    </div>
                                                                </div>
                                                            </li>
                                                            {{-- @endif --}}
                                                        </ul>
                                                        </div>
                                                        </p>
                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
                <div id="css-show" class="html " style="display:none">
                    <div class="card  my-2 p-2">
                        <div class="accordion" id="accordionExample">
                            <div class="accordion-item">
                                <small class="accordion-header" id="headingThree">
                                    <p class="text-dark font-weight-bold" class="accordion-button" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="true"
                                        aria-controls="collapseThree">
                                        Stage 03<sub>(Tasks)</sub>
                                </small>
                                </p>

                                <div id="collapseThree" class="accordion-collapse collapse show"
                                    aria-labelledby="headingThree" data-bs-parent="#accordionExample">

                                    <div class="accordion-body">
                                        <div class="d-flex px-3 mb-1  ">
                                            <div class="form-check my-auto">
                                                <input class="form-check-input" type="checkbox" id="customCheck1"
                                                    checked>
                                            </div>
                                            <p class="mb-0 py-1 mx-2 font-weight-normal text-xs text-dark"> Provide
                                                Driver License</p>
                                        </div>
                                        <div class="d-flex px-3 mb-1  ">
                                            <div class="form-check my-auto">
                                                <input class="form-check-input" type="checkbox" id="customCheck1">
                                            </div>
                                            <p class="mb-0 py-1 mx-2 font-weight-normal text-xs text-dark"> Provide
                                                Driver License</p>
                                        </div>
                                        <div class="d-flex px-3 mb-1  ">
                                            <div class="form-check my-auto">
                                                <input class="form-check-input" type="checkbox" id="customCheck1">
                                            </div>
                                            <p class="mb-0 py-1 mx-2 font-weight-normal text-xs text-dark"> Provide
                                                Driver License</p>
                                        </div>

                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <!--  -->
        <!--  -->

    </div>
    {{-- <button
        class="btn btn-outline-info  mb-3 mb-md-0 ms-auto"
        type="button" name="button"
        style="text-transform:none">Update My
        Info</button> --}}
    {{-- <div class="button-row d-flex mt-4">
        <button class=" btn btn-outline-info ms-auto mb-0  btn-sm js-btn-next" type="button"
            title="Next">Next</button>
    </div> --}}
</div>
