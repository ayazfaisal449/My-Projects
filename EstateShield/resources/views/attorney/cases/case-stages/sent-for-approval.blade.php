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
                                    05<sub>(Tasks)</sub>
                            </small>
                            </p> --}}
                            <div class="row ">
                                <div class="d-flex justify-content-between ">
                                    <div>
                                        <div class="accordion-header">
                                            <p class="text-dark font-weight-bold"> Stage 05<sub>(Tasks)</sub>
                                        </div>
                                    </div>
                                    <div>
                                        <a href="javascript:;"
                                            class="btn bg-gradient-primary btn-sm mb-0 approved-all-templates">
                                            Advance all to next stage</a>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table align-items-center mb-0">

                                    <thead style="background-color: #F4F6F8;">
                                        <tr>
                                            <th class=" py-0">
                                                <div class="d-flex px-3 mb-0 ps-0">
                                                    <div class="form-check my-auto pe-2">
                                                        <input class="form-check-input " type="checkbox"
                                                            id="checkAllSentTemplates">
                                                    </div>
                                                    Title
                                                </div>
                                            </th>
                                            <th class="text-xs font-weight-bolder ps-2">Created_at</th>
                                            <th class="text-center text-xs font-weight-bolder ps-2">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse (SentApprovalDocumentList($clientCase->client->id,$clientCase->id) as $document)
                                            <tr class="training-item" data-id="{{ $document->id }}">
                                                <td>
                                                    <div>
                                                        <div class="d-flex px-3 mb-0">
                                                            <div class="form-check my-auto">
                                                                <input class="form-check-input templates-checkbox"
                                                                    type="checkbox" id="customCheck{{ $loop->index }}"
                                                                    name="gavel_document_ids[]"
                                                                    value="{{ $document->id }}">
                                                            </div>
                                                            <a href="{{ route('dropbox.force.download', basename($document?->gavelDocument->file)) }}"
                                                                data-bs-placement="top" title="{{ $document['name'] }}"
                                                                data-bs-toggle="tooltip">
                                                                <p class="mb-0 py-1 mx-2 font-weight-normal text-xs">
                                                                    {{ Str::limit($document['name'], 50) }}
                                                                </p>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <p class="text-xs font-weight-bold mb-0">

                                                        {{ $document->updated_at->format('M d, Y') }}
                                                    </p>
                                                </td>
                                                <td class="align-middle text-center">
                                                    <a href="javascript:;"
                                                        onclick="replaceTemplate(this, {{ $document?->gavelDocument->id }})"
                                                        class= "btn btn-sm btn-3d btn-info mb-0 text-xm">

                                                        Replace Document
                                                    </a>
                                                    <form class="d-inline-block"
                                                        action="{{ route('change.gavel.document.status') }}"
                                                        method="POST">
                                                        @csrf
                                                        <input type="hidden" name="stage_status" value="approved">
                                                        <input type="hidden" name="document_id"
                                                            value="{{ $document->id }}">
                                                        <input type="hidden" name="active_stage" value="7">
                                                        <button type="submit"
                                                            class="btn btn-sm btn-primary mb-0 show-alert-generic-box">
                                                            Advance To Next Stage
                                                        </button>
                                                    </form>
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
                                            <th class="text-xs font-weight-bolder   ps-2" style="text-transform: none;">
                                                <div>
                                                    <div class="d-flex px-3 mb-0  ">
                                                        <div class="form-check my-auto">
                                                            <input class="form-check-input customCheckhead" type="checkbox">
                                                        </div>
                                                        Title
                                                    </div>
                                                </div>
                                            </th>
                                            <th class=" text-xs font-weight-bolder ps-2  ">Attorny Action</th>
                                            <th class=" text-xs font-weight-bolder ps-2  ">Created_at</th>

                                            <th class="text-center  text-xs font-weight-bolder ps-2 ">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($clientCase->templates as $temp)
                                        @if ($temp->pivot->is_approval_send == 1 && $temp->pivot->attorney_bypass_approval == 0 && $temp->pivot->is_client_approved == 0)

                                        <tr>
                                            <td>
                                                <div>
                                                    <div class="d-flex px-3 mb-0  ">
                                                        <div class="form-check my-auto">
                                                            <input class="form-check-input" type="checkbox" id="customCheck1">
                                                        </div>
                                                        <a href="{{ route('attorney.template.show', ['id' => encrypt($temp->id), 'case_id' => $clientCase->id]) }}">
                                                            <p class="mb-0 py-1 mx-2 font-weight-normal text-xs">{{$temp->title}}</p>
                                                        </a>
                                                    </div>
                                                </div>
                                            </td>
                                            </td>
                                            <td class="text-left  font-weight-normal text-xs">

                                                @if ($temp->pivot->is_approval_send == 1)
                                                <button class="btn btn-info btn-sm">Approval Sent </button>
                                                @endif
                                            </td>
                                            <td class="text-left  font-weight-normal text-xs">
                                                {{$temp->pivot->updated_at->format('M-d-Y')}}
                                            </td>
                                            <td class="align-middle text-center">
                                                <a href="{{ route('attorney.template.show', ['id' => encrypt($temp->id), 'case_id' => $clientCase->id]) }}">
                                                    <i class="fa fa-eye text-xl"></i> view
                                                </a>
                                                <a href="{{ route('common.template.edit', ['id' => encrypt($temp->id), 'case_id' => $clientCase->id]) }}">
                                                  <i class=" ps-2 fa fa-pencil-square-o text-xl"></i> Edit
                                                 </a>
                                            </td>
                                        </tr>
                                        @endif
                                        @endforeach
                                    </tbody> --}}
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="replace-template-modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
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
                <form action="{{ route('replace.document.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="id" id ="replace_temp_id">
                    <input type="hidden" name="document_type" value="4">
                    <input type="hidden" name="active_stage" value="6">
                    <div class=" ">
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">Upload Document<small>(PDF and docx only)</small></h6>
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
    function replaceTemplate(val, tempId) {
        $('#replace_temp_id').val(tempId);
        $('#replace-template-modal').modal('show');
    };
</script>
<script>
    $(document).ready(function() {
        //Check and uncheck all checkboxes
        $('#checkAllSentTemplates').on('click', function() {
            const isChecked = $(this).is(':checked');
            $('.templates-checkbox').prop('checked', isChecked).trigger('change');
        });

        // Optional: keep header checkbox updated when users manually check/uncheck all rows
        $('.templates-checkbox').on('change', function() {
            const total = $('.templates-checkbox').length;
            const checked = $('.templates-checkbox:checked').length;

            // Update checkAllSentTemplates based on current state of individual checkboxes
            $('#checkAllSentTemplates').prop('checked', total === checked);
        });
        // end check and uncheck all checkboxes

        $('.approved-all-templates').on('click', function() {
            let $button = $(this);
            let selectedIds = [];
            $('.templates-checkbox:checked').each(function() {
                selectedIds.push($(this).val());
            });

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
                    active_stage: 7,
                    stage_status: 'approved'
                },
                success: function(response) {
                    if (response.success) {
                        toastr.info(response.message);
                        //  window.location.reload();
                        let currentUrl = window.location.href;
                        let newValue = '7'; // set this dynamically as needed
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
                    $button.prop('disabled', false).text('Advance all to next stage');
                    console.error(xhr.responseText);
                }
            });
        });
    });
</script>
