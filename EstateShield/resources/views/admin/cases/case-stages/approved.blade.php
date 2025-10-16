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
                                    06<sub>(Tasks)</sub>
                            </small>
                            </p>
                            <div class="row">
                                <div class="table-responsive">
                                    <table class="table align-items-center mb-0">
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
                                                @forelse (ApprovedDocumentList($clientCase->client->id,$clientCase->id) as $document)
                                                    <tr>
                                                        <td>
                                                            <div>
                                                                <div class="d-flex px-3 mb-0">
                                                                    <div class="form-check my-auto">
                                                                        {{-- <input class="form-check-input" type="checkbox"
                                                                            id="customCheck{{ $loop->index }}">
                                                                    </div> --}}
                                                                    <a href="{{ route('dropbox.force.download', basename($document?->gavelDocument->file)) }}"
                                                                        data-bs-placement="top"
                                                                        title="{{ $document['name'] }}"
                                                                        data-bs-toggle="tooltip">
                                                                        <p
                                                                            class="mb-0 py-1 mx-2 font-weight-normal text-xs">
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
                                                          @hasanyrole('Admin|Case Manager')
                                                             <a href="javascript:;"
                                                                onclick="signedDocument(this, {{ $document?->gavelDocument->id }})"
                                                                class= "btn btn-sm btn-3d btn-info mb-0 py-2 text-xm">

                                                                Upload Signed Document
                                                            </a>
                                                            @endhasanyrole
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
        </div>
        <!--  -->
        <!--  -->
    </div>
</div>
<div class="modal fade" id="signed-document-modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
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
                    <input type="hidden" name="id" id ="signed_temp_id">
                    <input type="hidden" name="document_type" value="3">
                    <input type="hidden" name="client_id" value="{{ $clientCase->client->id ?? '' }}">
                    <input type="hidden" name="case_id" value="{{ $clientCase->id }}">
                    <input type="hidden" name="added_by" value="{{ Auth::id() }}">
                    <input type="hidden" name="is_signed" value="1">
                    <input type="hidden" name="active_stage" value="9">
                    <input type="hidden" name="status" value="completed">
                    <div class=" ">
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">Upload Signed Document<small>(pdf only)</small></h6>
                            <div class="input-group input-group-outline">
                                <input type="file" class="form-control" accept=".pdf" name="file" required
                                    autocomplete="off">
                            </div>
                        </div>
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
<script>
    function signedDocument(event, tempId) {
        $('#signed_temp_id').val(tempId);
        $('#signed-document-modal').modal('show');
    };
</script>

