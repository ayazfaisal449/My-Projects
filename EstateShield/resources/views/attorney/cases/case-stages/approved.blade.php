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
                                <div class="col-lg-12 px-1">
                                    <div class="table-responsive">
                                        <table class="table align-items-center mb-0" id="products-list">
                                            <thead style="background-color: #F4F6F8;">
                                                <tr>
                                                    <th class="text-xs font-weight-bolder ps-2"
                                                        style="text-transform: none;">
                                                        <div class="d-flex px-3 mb-0">
                                                            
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
                                                            <a href="javascript:;"
                                                                onclick="signedDocument(this, {{ $document?->gavelDocument->id }})"
                                                                class= "btn btn-sm btn-3d btn-info mb-0 text-xm">

                                                                Upload Signed Document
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
                                                    <th class=" text-xs font-weight-bolder ps-2  ">Created_at</th>
                                                    <th class=" text-xs font-weight-bolder ps-2  ">is PDF Generated</th>
                                                    <th class="text-center  text-xs font-weight-bolder ps-2 ">Action
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($clientCase->templates as $temp)
                                                    @if (($temp->pivot->is_client_approved == 1 || $temp->pivot->attorney_bypass_approval == 1) && $temp->pivot->is_pdfgenerate != 1)
                                                        <tr>
                                                            <td>
                                                                <div>
                                                                    <div class="d-flex px-3 mb-0  ">
                                                                        <div class="form-check my-auto">
                                                                            <input class="form-check-input"
                                                                                type="checkbox" id="customCheck1">
                                                                        </div>
                                                                        <a href="javascript:;">
                                                                            <p
                                                                                class="mb-0 py-1 mx-2 font-weight-normal text-xs">
                                                                                {{ Str::limit($temp->title, 80) }}</p>
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td class="text-left  font-weight-normal text-xs">
                                                                {{ $temp->pivot->updated_at->format('M-d-Y') }}
                                                            </td>
                                                            <td class="text-left  font-weight-normal text-xs">

                                                                @if ($temp->pivot->is_pdfgenerate == 1)
                                                                    <strong>Generated </strong>
                                                                @else
                                                                    <strong>Pending </strong>
                                                                @endif
                                                            </td>
                                                            <td class="align-middle text-center">
                                                                @if ($temp->pivot->is_pdfgenerate == 0)
                                                                    <a id="generatePdfButton"
                                                                        href="{{ route('attorney.pdf.generate', ['id' => encrypt($temp->id), 'case_id' => $clientCase->id, 'povit_id' => $temp->pivot->id]) }}">
                                                                        <i class="fa fa-file-pdf-o text-xl"></i>
                                                                        Generate
                                                                    </a>
                                                                    <a href="{{ route('attorney.template.show', ['id' => encrypt($temp->id), 'case_id' => $clientCase->id]) }}"
                                                                        target="_blank">
                                                                        <i class="fa fa-eye text-xl"></i> view
                                                                    </a>
                                                                @else
                                                                    <a href="javascript:;"
                                                                        class="btn btn-3d btn-primary btn-sm">
                                                                        pdf Generated
                                                                    </a>
                                                                @endif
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
<script>
    function signedDocument(event, tempId) {
        $('#signed_temp_id').val(tempId);
        $('#signed-document-modal').modal('show');
    };
</script>
