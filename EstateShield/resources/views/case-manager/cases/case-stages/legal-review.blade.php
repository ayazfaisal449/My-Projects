<div class="multisteps-form__content">
    <div class="col-lg-12 d-flex justify-content-between ">
        <div class="col-lg-12">
            <div class="my-2">
                <div class="card p-2">
                    <div class="accordion" id="accordionExample">
                        <div class="accordion-item">
                            <div class="row ">
                                <div class="d-flex  justify-content-between ">
                                    <div class="accordion-header flex-grow-1">
                                        <p class="text-dark font-weight-bold"> Stage 03<sub>(Tasks)</sub>
                                    </div>
                                    <div class="pe-2 ">
                                        <a href="https://calendly.com/app/scheduled_events/user/me" target="_blank"
                                            class="btn btn-sm mb-0 btn-info text-white">View Scheduled Meetings
                                        </a>
                                    </div>
                                    <div class="pe-2">
                                        <div class="ms-auto my-auto">
                                            <a href="{{ route('calendly.index', 2) }}"
                                                style="background: #01de98;text-transform:"
                                                class="btn bg-gradient-primary btn-sm mb-0">
                                                Create Meeting</a>
                                        </div>
                                    </div>
                                    <div>
                                        <button type="button" style="background: #76c37b;text-transform:"
                                            class="btn bg-gradient-primary btn-sm mb-0" onclick="AddTask(3)">
                                            Add New Task
                                        </button>

                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-7 px-1">
                                    <div class="table-responsive">
                                        <table class="table align-items-center mb-0">
                                                     <thead style="background-color: #F4F6F8;">
                                                <tr>
                                                    <th class="text-xs font-weight-bolder ps-2"
                                                        style="text-transform: none;">
                                                        <div class="d-flex px-3 mb-0">
                                                            Title
                                                        </div>
                                                    </th>
                                                    <th class="text-xs font-weight-bolder ps-2">Legal Action</th>
                                                    <th class="text-xs font-weight-bolder ps-2">Created_at</th>
                                                    <th class="text-center text-xs font-weight-bolder ps-2">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse (legalReviewDocumentList($clientCase->client->id,$clientCase->id) as $document)
                                                    @php
                                                        $url = $document->url ?? '';
                                                        if ($url && !Str::startsWith($url, ['http://', 'https://'])) {
                                                            $url = 'https://' . ltrim($url, '/');
                                                        }
                                                    @endphp

                                                    <tr>
                                                        <td>
                                                            <div>
                                                                <div class="d-flex px-3 mb-0">
                                                                    <a href="{{ route('gavel.document.download', ['id' => $document['id']]) }}"
                                                                        data-bs-placement="top"
                                                                        title="{{ $document['name'] }}"
                                                                        data-bs-toggle="tooltip">
                                                                        <p
                                                                            class="mb-0 py-1 mx-2 font-weight-normal text-xs">
                                                                            {{ Str::limit($document['name'], 20) }}
                                                                        </p>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <p class="text-xs font-weight-bold mb-0">Generated by Gavel
                                                            </p>
                                                        </td>
                                                        <td>
                                                            <p class="text-xs font-weight-bold mb-0">
                                                                {{ now()->format('M d, Y') }}</p>
                                                        </td>
                                                        <td class="align-middle text-center">
                                                            <a href="{{ route('gavel.document.download', ['id' => $document['id']]) }}"
                                                                class="btn btn-sm btn-primary mb-0">
                                                                Download
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="4" class="text-center">
                                                            <p class="text-xs font-weight-bold mb-0">No documents
                                                                available</p>
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                            {{-- <thead style="background-color: #F4F6F8;">
                                                <tr>
                                                    <th class="text-xs font-weight-bolder   ps-2"
                                                        style="text-transform: none;">
                                                        <div>
                                                            <div class="d-flex px-3 mb-0  ">
                                                                <div class="form-check my-auto">
                                                                    <input class="form-check-input customCheckhead"
                                                                        type="checkbox">
                                                                </div>
                                                                Title
                                                            </div>
                                                        </div>
                                                    </th>
                                                    <th class=" text-xs font-weight-bolder ps-2  "> Legal Action</th>
                                                    <th class=" text-xs font-weight-bolder ps-2  ">Created_at</th>

                                                    <th class="text-center  text-xs font-weight-bolder ps-2 ">Action
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($clientCase->templates as $temp)
                                                    @if ($temp->pivot->is_temp_generate == 1)
                                                        @if (
                                                            $temp->pivot->is_attroney_approved == 2 ||
                                                                $temp->pivot->is_attroney_approved == 0 ||
                                                                $temp->pivot->is_approval_send == 2)
                                                            <tr>
                                                                <td>
                                                                    <div>
                                                                        <div class="d-flex px-3 mb-0  ">
                                                                            <div class="form-check my-auto">
                                                                                <input class="form-check-input"
                                                                                    type="checkbox" id="customCheck1">
                                                                            </div>
                                                                            <a href="{{ route('casemanager.template.show', ['id' => encrypt($temp->id), 'case_id' => $clientCase->id]) }}"
                                                                                data-bs-placement="top"
                                                                                title="{{ $temp->title }}"
                                                                                data-bs-toggle="tooltip">
                                                                                <p
                                                                                    class="mb-0 py-1 mx-2 font-weight-normal text-xs">
                                                                                    {{ Str::limit($temp->title, 16) }}
                                                                                </p>
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                </td>
                                                                <td class="text-left  font-weight-normal text-xs">
                                                                    @if ($temp->pivot->is_attroney_approved == 0)
                                                                        <button class="btn btn-warning btn-sm">
                                                                            Pending</button>
                                                                    @elseif($temp->pivot->is_attroney_approved == 2)
                                                                        <button class="btn btn-danger btn-sm">
                                                                            rejected</button>
                                                                    @elseif($temp->pivot->is_attroney_approved == 1)
                                                                        <button class="btn btn-info btn-sm">
                                                                            Approved</button>
                                                                    @endif
                                                                </td>
                                                                <td class="text-left  font-weight-normal text-xs">
                                                                    {{ $temp->pivot->updated_at->format('M-d-Y') }}
                                                                </td>
                                                                <td class="align-middle text-center">
                                                                    <a
                                                                        href="{{ route('casemanager.template.show', ['id' => encrypt($temp->id), 'case_id' => $clientCase->id]) }}">
                                                                        <i class="fa fa-eye text-xl"></i> view
                                                                    </a>
                                                                </td>
                                                            </tr>
                                                        @endif
                                                    @endif
                                                @endforeach
                                            </tbody> --}}

                                        </table>
                                    </div>
                                </div>
                                <div class="col-lg-5 px-1 ">

                                    <div class="table-responsive">
                                        <table class="table align-items-center mb-0">
                                            <thead style="background-color: #F4F6F8;">
                                                <tr>
                                                    <th class="text-xs font-weight-bolder  "
                                                        style="text-transform: none;">

                                                        Task Title

                                                    </th>
                                                    <th class=" text-xs font-weight-bolder  ps-2">Due Date</th>
                                                    <th class=" text-xs font-weight-bolder   ps-2">Status</th>
                                                    <th class=" text-xs font-weight-bolder   ps-2">Assign By</th>
                                                    <th class=" text-xs font-weight-bolder   ps-2">Assign To</th>
                                                    <th class="text-center  text-xs font-weight-bolder ">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($tasks as $task)
                                                    @if ($task->task_stage == 3)
                                                        <tr>
                                                            <td>

                                                                <a href="javascript:void(0);"class="showTaskAjax"
                                                                    data-id="{{ $task->id }}">
                                                                    <p
                                                                        class="mb-0 py-1 mx-2 font-weight-normal text-xs">
                                                                        {{ $task->title }}</p>
                                                                </a>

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
                                                                        id="dropdownMarketingCard"
                                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                                        <i class="material-icons text-xl">more_vert</i>
                                                                    </a>
                                                                    <ul class="dropdown-menu dropdown-menu-lg-start px-2 py-3"
                                                                        aria-labelledby="dropdownMarketingCard">
                                                                        <li class="d-flex showTaskAjax" data-id="{{ $task->id }}">
                                                                            <div class="d-flex align-items-center py-1">
                                                                                <div class="ms-2">
                                                                                    <h6 class="text-xs font-weight-normal my-auto"
                                                                                        >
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
                                                                        @if ($task->status == 'completed' && $task->assign_by == Auth::id())
                                                                            <li>
                                                                                <div
                                                                                    class="d-flex align-items-center py-1">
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
                                                                        @if ($task->assign_by == Auth::id())
                                                                            <li>
                                                                                <div
                                                                                    class="d-flex align-items-center py-1">
                                                                                    <div class="ms-2">
                                                                                        <h6
                                                                                            class="text-xs font-weight-normal my-auto">
                                                                                            <form
                                                                                                class="d-inline-block"
                                                                                                action="{{ route('common.task.delete', $task->id) }}"
                                                                                                method="POST">
                                                                                                @csrf
                                                                                                @method('DELETE')
                                                                                                <button type="submit"
                                                                                                    class=" dropdown-item  show-alert-delete-box px-0 text-bold"
                                                                                                    id="delete">
                                                                                                    Delete
                                                                                                </button>
                                                                                            </form>
                                                                                        </h6>
                                                                                    </div>
                                                                                </div>
                                                                            </li>
                                                                        @endif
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
                    </div>
                </div>
            </div>
        </div>
        <!--  -->

    </div>

    {{-- <div class="button-row d-flex mt-4">
        <button class=" btn btn-outline-info ms-auto mb-0  btn-sm js-btn-next" type="button"
            title="Next">Next</button>
    </div> --}}
</div>
