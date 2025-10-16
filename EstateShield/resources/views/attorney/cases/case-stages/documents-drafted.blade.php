<div class="multisteps-form__content">
    <div class="col-lg-12 d-flex justify-content-between ">
        <div class="col-lg-12">
            <div class="my-2">
                <div class="card p-2">
                    <div class="accordion" id="accordionExample">
                        <div class="accordion-item">
                            {{-- <small class="accordion-header" id="headingOne">
                                <p class="text-dark font-weight-bold" class="accordion-button" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true"
                                    aria-controls="collapseOne">
                                    Stage
                                    04<sub>(Tasks)</sub>

                            </p>
                               </small> --}}
                            <div class="row ">
                                <div class="d-flex justify-content-between ">
                                    <div>
                                        <div class="accordion-header">
                                            <p class="text-dark font-weight-bold"> Stage 04<sub>(Tasks)</sub>
                                        </div>
                                    </div>
                                    <div>
                                        @if (legalReviewDocumentList($clientCase->client->id, $clientCase->id)->count() > 0)
                                            <button type="button" style="background: #01de98;text-transform:"
                                                class="btn bg-gradient-primary btn-sm mb-0" onclick="draftDocument()">
                                                Upload Drafted Docs</button>
                                        @else
                                            <span>No document available in legal review</span>
                                        @endif
                                        <a href="javascript:;"
                                            class="btn bg-gradient-primary btn-sm mb-0 sent-all-templates-approval">
                                            Advance all to next stage</a>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-7 px-1">
                                    <div class="table-responsive">
                                        <table class="table align-items-center mb-0">
                                            <thead style="background-color: #F4F6F8;">
                                                <tr>
                                                    <th class=" py-0">
                                                        <div class="d-flex px-3 mb-0 ps-0">
                                                            <div class="form-check my-auto pe-2">
                                                                        <input
                                                                            class="form-check-input "
                                                                            type="checkbox"
                                                                            id="checkAllTemplates">
                                                                    </div>
                                                            Title
                                                        </div>
                                                    </th>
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
                                                                    <div class="form-check my-auto">
                                                                        <input
                                                                            class="form-check-input templates-checkbox"
                                                                            type="checkbox"
                                                                            id="customCheck{{ $loop->index }}"
                                                                            name="gavel_drafted_document_ids[]"
                                                                            value="{{ $document->id }}">
                                                                    </div>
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
                                                            @if ($step4TotalPendingTasks > 0)
                                                                <button type="button"
                                                                    data-bs-placement="top"title="You cannot proceed until this task is completed. Please finish it and try again."
                                                                    data-bs-toggle="tooltip"
                                                                    class="btn btn-sm btn-warning mb-0 show-alert-generic-box">
                                                                    Task Pending
                                                                </button>
                                                            @else
                                                                <form class="d-inline-block"
                                                                    action="{{ route('change.gavel.document.status') }}"
                                                                    method="POST">
                                                                    @csrf
                                                                    <input type="hidden" name="stage_status"
                                                                        value="sent_for_approval">
                                                                    <input type="hidden" name="active_stage"
                                                                        value="6">
                                                                    <input type="hidden" name="document_id"
                                                                        value="{{ $document->id }}">
                                                                    <button type="submit"
                                                                        class="btn btn-sm btn-info mb-0 show-alert-generic-box">
                                                                        Send For Approval
                                                                    </button>
                                                                </form>
                                                            @endif

                                                            <form class="d-inline-block"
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
                                                            </form>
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
                                                    <th class=" text-xs font-weight-bolder ps-2  ">Attorny Legal Action
                                                    </th>
                                                    <th class=" text-xs font-weight-bolder ps-2  ">Client Approval
                                                        Action</th>
                                                    <th class=" text-xs font-weight-bolder ps-2  ">Created_at</th>

                                                    <th class="text-center  text-xs font-weight-bolder ps-2 ">Action
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($clientCase->templates as $temp)
                                                    @if ($temp->pivot->is_attroney_approved == 1)
                                                        @if ($temp->pivot->is_approval_send == 0 || $temp->pivot->is_client_approved == 2)
                                                            <tr>
                                                                <td>
                                                                    <div>
                                                                        <div class="d-flex px-3 mb-0  ">
                                                                            <div class="form-check my-auto">
                                                                                <input class="form-check-input"
                                                                                    type="checkbox" id="customCheck1">
                                                                            </div>
                                                                            <a href="{{ route('attorney.template.show', ['id' => encrypt($temp->id), 'case_id' => $clientCase->id]) }}"
                                                                                data-bs-placement="top"
                                                                                title="{{ $temp->title }}"
                                                                                data-bs-toggle="tooltip">
                                                                                <p
                                                                                    class="mb-0 py-1 mx-2 font-weight-normal text-xs">
                                                                                    {{ Str::limit($temp->title, 15) }}
                                                                                </p>
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                </td>
                                                                <td class="text-left  font-weight-normal text-xs">
                                                                    @if ($temp->pivot->is_attroney_approved == 1)
                                                                        <button class="btn btn-info btn-sm">
                                                                            Approved</button>
                                                                    @endif
                                                                </td>
                                                                <td class="text-left  font-weight-normal text-xs">
                                                                    @if ($temp->pivot->is_client_approved == 1)
                                                                        <button class="btn btn-info btn-sm">
                                                                            Approved</button>
                                                                    @elseif ($temp->pivot->is_client_approved == 0)
                                                                        <button class="btn btn-primary btn-sm">
                                                                            pending</button>
                                                                    @elseif ($temp->pivot->is_client_approved == 2)
                                                                        <button class="btn btn-danger btn-sm">
                                                                            Rejected</button>
                                                                    @endif
                                                                </td>
                                                                <td class="text-left  font-weight-normal text-xs">
                                                                    {{ $temp->pivot->updated_at->format('M-d-Y') }}
                                                                </td>
                                                                <td class="align-middle text-center">
                                                                    @if ($temp->pivot->is_client_approved == 2)
                                                                        <a href="{{ route('attorney.template.regenerate', ['id' => encrypt($temp->id), 'case_id' => $clientCase->id]) }}"
                                                                            style="background: #01de98;text-transform:"
                                                                            class="btn bg-gradient-primary btn-sm mb-0">
                                                                            Re-Generate Template</a>
                                                                    @endif
                                                                    <a
                                                                        href="{{ route('attorney.template.show', ['id' => encrypt($temp->id), 'case_id' => $clientCase->id]) }}">
                                                                        <i class="fa fa-eye text-xl"></i> view
                                                                    </a>
                                                                    <a
                                                                        href="{{ route('common.template.edit', ['id' => encrypt($temp->id), 'case_id' => $clientCase->id]) }}">
                                                                        <i
                                                                            class=" ps-2 fa fa-pencil-square-o text-xl"></i>
                                                                        Edit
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
                                <div class="col-lg-5 px-1">
                                    <div class="table-responsive">
                                        <table class="table align-items-center mb-0">
                                            <thead style="background-color: #F4F6F8;">
                                                <tr>
                                                    <th class="text-xs font-weight-bolder  "
                                                        style="text-transform: none;">Task Title </th>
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
                                                                        id="dropdownMarketingCard"
                                                                        data-bs-toggle="dropdown"
                                                                        aria-expanded="false">
                                                                        <i class="material-icons text-xl">more_vert</i>
                                                                    </a>
                                                                    <ul class="dropdown-menu dropdown-menu-lg-start px-2 py-3"
                                                                        aria-labelledby="dropdownMarketingCard">
                                                                        <li class="d-flex showTaskAjax"
                                                                             data-id="{{ $task->id }}">
                                                                            <div
                                                                                class="d-flex align-items-center py-1">
                                                                                <div class="ms-2">
                                                                                    <h6 class="text-xs font-weight-normal my-auto"
                                                                                      >
                                                                                        Edit/View
                                                                                    </h6>
                                                                                </div>
                                                                            </div>
                                                                        </li>
                                                                        <li>
                                                                            <div
                                                                                class="d-flex align-items-center py-1">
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
    </div>
</div>
<div class="modal fade" id="draft-document-modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-normal" id="exampleModalLabel"> Upload Document</h5>
                <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('client-document.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="document_type" value="4">
                    <input type="hidden" name="client_id" value="{{ $clientCase->client->id ?? '' }}">
                    <input type="hidden" name="case_id" value="{{ $clientCase->id }}">
                    <input type="hidden" name="added_by" value="{{ Auth::id() }}">
                    <input type="hidden" name="status" value="document_drafted">
                    <div for="field" class="input-group input-group-outline  ">
                        <select class=" form-control" name="gavel_document_id" required>
                            @foreach (legalReviewDocumentList($clientCase->client->id, $clientCase->id) as $legalReviewDocument)
                                <option value="{{ $legalReviewDocument->id }}" class="">
                                    {{ $legalReviewDocument->name ?? '' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class=" ">
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">Upload Drafted Document<small>(pdf and docx only)</small></h6>
                            <div class="input-group input-group-outline">
                                <input type="file" class="form-control" accept=".pdf, .docx" name="file"
                                    required autocomplete="off">
                            </div>
                        </div>
                        <!-- <img src="./assets/img/kal-visuals-square.jpg" class="avatar"> -->

                    </div>
                    <div class="modal-footer ">
                        <button type="submit" style="margin-bottom:0px ;    margin-top: 4px;"
                            data-bs-dismiss="modal" aria-label="Close" class="btn btn-sm py-2 btn-primary ">Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function draftDocument() {
        $('#draft-document-modal').modal('show');
    };
</script>
<script>
    $(document).ready(function() {

        //Check and uncheck all checkboxes
        $('#checkAllTemplates').on('click', function() {
            const isChecked = $(this).is(':checked');
            $('.templates-checkbox').prop('checked', isChecked).trigger('change');
        });

        // Optional: keep header checkbox updated when users manually check/uncheck all rows
        $('.templates-checkbox').on('change', function() {
            const total = $('.templates-checkbox').length;
            const checked = $('.templates-checkbox:checked').length;

            // Update checkAllTemplates based on current state of individual checkboxes
            $('#checkAllTemplates').prop('checked', total === checked);
        });
        // end check and uncheck all checkboxes


        var documentDraftedTasks = {{ $tasks->where('status', 'pending')->where('task_stage', 4)->count() }};

        $('.sent-all-templates-approval').on('click', function() {

            let $button = $(this);
            let selectedIds = [];
            $('.templates-checkbox:checked').each(function() {
                selectedIds.push($(this).val());
            });

            if (documentDraftedTasks > 0) {
                toastr.warning(
                    'You cannot proceed until this task is completed. Please finish it and try again.'
                    );
                return;
            }
            if (selectedIds.length === 0) {
                toastr.warning('Please select at least one template for  advancing to next stage.');
                return;
            }


            // Optional confirmation
            if (!confirm("Are you sure you want to advance to next stage the selected templates?")) {
                return;
            }
            $button.prop('disabled', true).text('Processing...');

            $.ajax({
                url: '{{ route('change.bulk.gavel.document.status') }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    gavel_document_ids: selectedIds,
                    active_stage: 6,
                    stage_status: 'sent_for_approval'
                },
                success: function(response) {
                    if (response.success) {
                        toastr.info(response.message);
                        //  window.location.reload();
                        let currentUrl = window.location.href;
                        let newValue = '6'; // set this dynamically as needed
                        let newUrl = currentUrl.replace(/\/([^\/]*)$/, '/' + newValue);

                        window.location.href = newUrl; // this will redirect (and reload)

                    } else {
                        toastr.error(response.message ||
                            'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.'
                        );
                        $button.prop('disabled', false).text('Advance all to next stage');
                    }
                },
                error: function(xhr) {
                    toastr.error(
                        'Aw Snap! Something went wrong while completing your command. Please contact Customer Success at 340-514-9506 for assistance.'
                    );
                    console.error(xhr.responseText);
                    $button.prop('disabled', false).text('Advance all to next stage');
                }
            });
        });
    });
</script>
