<div class="multisteps-form__content">
    <div class="col-lg-12 d-flex justify-content-between ">
        <div class="col-lg-12">
            <div class="my-2">
                <div class="card p-2">
                    <div class="accordion" id="accordionExample">
                        <div class="accordion-item">
                            <small class="accordion-header" id="headingOne">
                                <p class="text-dark font-weight-bold" class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    Stage
                                    04<sub>(Tasks)</sub>
                            </small>
                            </p>
                            <div class="row">
                                <div class="col-lg-7 px-1">
                            <div class="table-responsive">
                                <table class="table align-items-center mb-0" >
                                    <thead style="background-color: #F4F6F8;">
                                                <tr>
                                                    <th class="text-xs font-weight-bolder ps-2"
                                                        style="text-transform: none;">
                                                        <div class="d-flex px-3 mb-0">
                                                            {{-- <div class="form-check my-auto">
                                                                <input class="form-check-input customCheckhead"
                                                                    type="checkbox">
                                                            </div> --}}
                                                            Title
                                                        </div>
                                                    </th>
                                                    {{-- <th class="text-xs font-weight-bolder ps-2">Legal Action</th> --}}
                                                    <th class="text-xs font-weight-bolder ps-2">Created_at</th>
                                                    <th class="text-center text-xs font-weight-bolder ps-2">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse (DraftedDocumentList($clientCase->client->id,$clientCase->id) as $document)
                                                    <tr>
                                                        <td>
                                                            <div>
                                                                <div class="d-flex px-3 mb-0">
                                                                    {{-- <div class="form-check my-auto">
                                                                        <input
                                                                            class="form-check-input templates-checkbox"
                                                                            type="checkbox"
                                                                            id="customCheck{{ $loop->index }}"
                                                                            name="gavel_drafted_document_ids[]"
                                                                            value="{{ $document->id }}">
                                                                    </div> --}}
                                                                    <a href="{{ route('dropbox.force.download', basename($document?->gavelDocument->file)) }}"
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
                                                            <p class="text-xs font-weight-bold mb-0">

                                                                {{ $document?->gavelDocument->created_at->format('M d, Y') }}
                                                            </p>
                                                        </td>
                                                        <td class="align-middle text-center">
                                                            <a class="btn btn-info btn-sm" href="{{ route('dropbox.force.download', basename($document?->gavelDocument->file)) }}">
                                                              <i class="fa fa-eye text-xl fs-5"></i>
                                                            </a>
                                                            {{-- <form class="d-inline-block"
                                                                action="{{ route('delete.gavel.document', $document->id) }}"
                                                                method="POST">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit"
                                                                    class="border-0 btn btn-3d btn-danger btn-sm mb-0 show-alert-delete-box"
                                                                    id="delete" data-bs-placement="top"
                                                                    title="Delete {{ $document['name'] }}"
                                                                    data-bs-toggle="tooltip"> <i
                                                                        class="material-icons position-relative text-lg"
                                                                        title="Delete User">delete</i>

                                                                </button>
                                                            </form> --}}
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
                                    </tbody>
                                </table>
                            </div>
                            </div>
                            <div class="col-lg-5 px-1">
                                <div class="table-responsive">
                                    <table class="table align-items-center mb-0" >
                                        <thead style="background-color: #F4F6F8;">
                                            <tr>
                                                <th class="text-xs font-weight-bolder  " style="text-transform: none;">Task Title </th>
                                                <th class=" text-xs font-weight-bolder ps-2">Status</th>
                                                <th class=" text-xs font-weight-bolder ps-2">Assign By</th>
                                                <th class=" text-xs font-weight-bolder ps-2">Assign To</th>
                                                <th class="text-center  text-xs font-weight-bolder ">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($tasks as $task)
                                                @if ($task->task_stage == 4)
                                                    <tr>
                                                        <td>

                                                                    <a href="javascript:void(0);"class="showTaskAjax"
                                                                    data-id="{{ $task->id }}">
                                                                        <p
                                                                            class="mb-0 py-1 mx-2 font-weight-normal text-xs">
                                                                            {{ $task->title }}</p>
                                                                    </a>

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
                                                                    @if ($task->status == 'completed' && $task->assign_by==Auth::id())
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
                                                                    @if ( $task->assign_by==Auth::id())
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
        <!--  -->
        {{-- <div class="col-lg-4 flex-wrap  ms-4">

            <div class="card p-2">
                <h6>Case Details</h6>
                <div
                    class="d-flex justify-content-between">
                    <small>Case ID :</small>
                    <small
                        class="text-dark font-weight-bold">{{$clientCase->case_number}}</small>
    </div>
    <div class="d-flex justify-content-between">
        <small>Case Name :</small>
        <small class="text-dark font-weight-bold">{{$clientCase->case_name??''}}</small>
    </div>
    <div class="d-flex justify-content-between">
        <small>Case Manager :</small>
        <small class="text-dark font-weight-bold">{{$clientCase->manager->full_name}}</small>
    </div>
    <div class="d-flex justify-content-between">
        <small>Financial Advisor :</small>
        <small class="text-dark font-weight-bold">{{$clientCase->advisor->full_name}}</small>
    </div>
    <div class="d-flex justify-content-between">
        <small>Attorney</small>
        <small class="text-dark font-weight-bold">{{$clientCase->attorney->full_name}}</small>
    </div>
    <hr class="horizontal dark" />
    <h6>My Estate Documents</h6>
    <div class="d-flex justify-content-between">
        <small>Document 1</small>
        <small>
            <span class="material-symbols-outlined">download</span>

        </small>
    </div>
</div>

</div> --}}
</div>
{{-- <button class="btn btn-outline-info  mb-3 mb-md-0 ms-auto" type="button" name="button" style="text-transform:none">Update My
    Info</button> --}}
{{-- <div class="button-row d-flex mt-4">
    <button class=" btn btn-outline-info ms-auto mb-0  btn-sm js-btn-next" type="button" title="Next">Next</button>
</div> --}}
</div>
