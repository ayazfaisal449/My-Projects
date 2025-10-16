<div class="multisteps-form__content">
    <div class="col-lg-12 d-flex justify-content-between ">
        <div class="col-lg-12">
            <div class="my-2">
                <div class="card p-2">
                    <div class="accordion" id="accordionExample">
                        <div class="accordion-item">
                            <small class="accordion-header" id="headingOne">
                                <p class="text-dark font-weight-bold" class="accordion-button" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true"
                                    aria-controls="collapseOne">
                                    Stage
                                    05<sub>(Tasks)</sub>
                            </small>
                            </p>

                            <div class="table-responsive">
                                <table class="table align-items-center mb-0">
                                    <thead style="background-color: #F4F6F8;">
                                        <tr>
                                            <th class="text-xs font-weight-bolder ps-2" style="text-transform: none;">
                                                <div class="d-flex px-3 mb-0">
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
                                                                {{-- <input class="form-check-input templates-checkbox"
                                                                    type="checkbox" id="customCheck{{ $loop->index }}"
                                                                    name="gavel_document_ids[]"
                                                                    value="{{ $document->id }}">
                                                            </div> --}}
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
                                                    <a class="btn btn-info btn-sm mb-0" href="{{ route('dropbox.force.download', basename($document?->gavelDocument->file)) }}">
                                                    <i class="fa fa-eye text-xl fs-5"></i>
                                                    </a>
                                                    @role('Client')
                                                        <a type="submit"
                                                            class="border-0 btn btn-3d btn-primary btn-sm mb-0"
                                                            id="delete" data-bs-placement="top"
                                                            title="Approved {{ $document['name'] }}"
                                                            data-bs-toggle="tooltip"
                                                            onclick="ApprovedDocument('approved' , {{ $document->id }})">Approved

                                                        </a>
                                                        <a type="submit"
                                                            class="border-0 btn btn-3d btn-danger btn-sm mb-0 "
                                                            id="delete" data-bs-placement="top"
                                                            title="Reject {{ $document['name'] }}" data-bs-toggle="tooltip"
                                                            onclick="ApprovedDocument('reject' , {{ $document->id }})">
                                                            Reject
                                                            <a>
                                                            @else
                                                                <a class="btn btn-info btn-sm"
                                                                    href="{{ route('dropbox.force.download', basename($document?->gavelDocument->file)) }}">
                                                                    <i class="fa fa-eye text-xl fs-5"></i>
                                                                </a>
                                                            @endrole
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
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--  -->
    </div>
</div>

<div class="modal fade" id="ClientAcceptRejectModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal- modal-dialog-centered" role="document">
        <div class="modal-content p-2 bg-light">
            <div class="modal-header">
                <h6>Document <span class="StatusText"></span></h6>
                <button type="button" class="btn-close text-dark bg-info float-end text-sm" data-bs-dismiss="modal"
                    aria-label="Close">

                </button>
            </div>
            <div class="row px-5">
                <div class="d-flex justify-content-center">
                    <span class="material-symbols-outlined text-warning" style="font-size:60px;">
                        sentiment_satisfied
                    </span>
                </div>
                <h3 class=" text-center">Are you sure?</h3>
                <p class=" text-center mb-0">You want to <span class="StatusText"></span> this document
                </p>
            </div>
            <form action="{{route('client.template.action')  }}" method="POST">
                @csrf
                <input type="hidden" name="id" id="document_id">
                <input type="hidden" name="status" id="document_status">
                <div class="modal-body" id="rejectReason">
                    <div class="col-md-12">
                        <label class="font-weight-bold">Reason</label>
                        <div class="input-group input-group-outline mb-1">
                            <textarea name="reason" id="reasonInput" class="form-control" cols="30" rows="3"
                                placeholder="Enter reason in detail...."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <a href="javascript:;" class="btn btn-outline-info  btn-sm py-2 px-4 text-info mb-2 "
                        data-bs-dismiss="modal" aria-label="Close">Cancel</a>
                    <button type="submit" id="submitBtn"
                        class="btn btn-info btn-sm py-2 px-2 text-white mb-2 StatusText">
                        submit request
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    function ApprovedDocument(status, id) {
        $('#document_id').val(id);
        $('#document_status').val(status);

        if (status === 'approved') {
            $('#rejectReason').addClass('d-none');
            $('#reasonInput').removeAttr('required'); // remove required when approved
        } else {
            $('#rejectReason').removeClass('d-none');
            $('#reasonInput').attr('required', true); // set required when rejected
        }

        $('#ClientAcceptRejectModal .StatusText').text(status);
        $('#ClientAcceptRejectModal').modal('show');
    }
</script>
