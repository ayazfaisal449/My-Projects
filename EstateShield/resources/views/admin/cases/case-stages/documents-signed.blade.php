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
                                    07<sub>(Tasks)</sub>
                            </small>
                            </p>

                            <div class="row">
                                <div class="col-lg-6 px-1">
                                    <div class="table-responsive">
                                        <table class="table align-items-center mb-0">
                                            <thead style="background-color: #F4F6F8;">
                                                <tr>
                                                    <th class="text-xs font-weight-bolder   ps-2"
                                                        style="text-transform: none;">
                                                        <div>
                                                            <div class="d-flex px-3 mb-0  ">
                                                                <div class="form-check my-auto">
                                                                    <input class="form-check-input customCheckhead"
                                                                        type="checkbox">
                                                                </div>
                                                                Signed PDF
                                                            </div>
                                                        </div>
                                                    </th>
                                                    {{-- <th class=" text-xs font-weight-bolder ps-2  ">Uploaded_at</th> --}}

                                                    <th class="text-center  text-xs font-weight-bolder ps-2 ">Action
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($clientDocuments as $document)
                                                @if ($document->is_signed != 1 && $document->file_type =='pdf')
                                                        <tr>
                                                            <td>
                                                                <a  href="{{ route('dropbox.force.download', basename($document->file)) }}"
                                                                    data-bs-placement="top" title="{{$document->name}}" data-bs-toggle="tooltip">
                                                                    <div class="d-flex flex-row">
                                                                        <div class="material-symbols-outlined "
                                                                            style="font-size: 35px;color: #00669E;">
                                                                            description
                                                                        </div>
                                                                        <div>
                                                                            <h6 class="my-2 mx-3 ">
                                                                                {{ Str::limit($document->name, 12) }}.{{ $document->file_type ?? '' }}
                                                                            </h6>
                                                                        </div>
                                                                    </div>
                                                                </a>
                                                            </td>
                                                            {{-- <td class="text-left  font-weight-normal text-xs">
                                                                {{ $document->updated_at->format('M-d-Y') }}
                                                            </td> --}}
                                                            <td class="align-middle text-center">
                                                                <a href="https://apps.docusign.com/send/home" target ="_blank"
                                                                class="btn btn-primary ms-auto mb-0 me-1">Click to sign document</a>
                                                                <a  href="{{ route('dropbox.force.download', basename($document->file)) }}"
                                                                     data-bs-placement="top" title="{{$document->name}}" data-bs-toggle="tooltip">
                                                                    <i class="fa fa-eye text-xl"></i> view
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    @endif
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-lg-6 px-1">
                                    <div class="table-responsive card">
                                        <table class="table align-items-center mb-0" >
                                            <thead style="background-color: #F4F6F8;">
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
                                                    <th class="text-center  text-xs font-weight-bolder ps-2 ">Action
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($clientCase->templates as $temp)
                                                    @if ($temp->pivot->is_pdfgenerate == 1 && $temp->pivot->mark_complete == 0)
                                                        <tr>
                                                            <td>
                                                                <div>
                                                                    <div class="d-flex px-3 mb-0  ">
                                                                        <div class="form-check my-auto">
                                                                            <input class="form-check-input"
                                                                                type="checkbox" id="customCheck1">
                                                                        </div>
                                                                        <a href="javascript:;" data-bs-placement="top" title="{{$temp->title}}" data-bs-toggle="tooltip">
                                                                            <p
                                                                                class="mb-0 py-1 mx-2 font-weight-normal text-xs">
                                                                                {{ Str::limit($temp->title, 20) }}</p>
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td class="align-middle text-center">
                                                                @if ($temp->pivot->mark_complete == 0)
                                                                    <a href="javascript:;" onclick="edittemp(this)"
                                                                        data-edit="{{ $temp->pivot->id }}"
                                                                        class= "btn btn-sm btn-3d btn-info mb-2 me-1">

                                                                        Upload Signed Document
                                                                    </a>
                                                                @else
                                                                    <a href="javascript:;"
                                                                        class="text-bold">
                                                                        Document Uploaded
                                                                    </a>
                                                                @endif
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
    <div class="button-row d-flex mt-4">
        {{-- <button class=" btn btn-outline-info ms-auto mb-0  btn-sm js-btn-next" type="button" title="Next">Next</button> --}}
    </div>
</div>

<!-- ------------------------------------------------------------------Edit 1--------------------------------------------------------------------- -->
<div class="modal fade" id="edit-modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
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
                    <input type="hidden" name="selected_temp_id" id ="edit_id">
                    <input type="hidden" name="document_type" value="3">
                    <input type="hidden" name="client_id" value="{{$clientCase->client->id??''}}">
                    <input type="hidden" name="case_id" value="{{ $clientCase->id }}">
                    <input type="hidden" name="added_by" value="{{ Auth::id() }}">
                    <input type="hidden" name="is_signed" value="1">
                    <div class=" ">
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">Upload Signed Document<small>(PDF Only)</small></h6>
                            <div class="input-group input-group-outline">
                                <input type="file" class="form-control" accept=".pdf" name="file" required
                                    autocomplete="off">
                            </div>
                        </div>
                        <!-- <img src="./assets/img/kal-visuals-square.jpg" class="avatar"> -->

                    </div>
                     <div class="modal-footer ">
                        <button type="submit" style="margin-bottom:0px ;    margin-top: 4px;"
                            data-bs-dismiss="modal" aria-label="Close"
                            class="btn btn-sm py-2 btn-primary ">Update </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script>
    function edittemp(val) {
        data = $(val).attr('data-edit');
        data = JSON.parse(data);

        $('#edit_id').val(data);
        $('#edit-modal').modal('show');
    };
</script>
