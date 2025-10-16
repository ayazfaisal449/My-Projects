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
                                    08<sub>(Tasks)</sub>
                            </small>
                            </p>

                            <div class="row">
                                <div class="col-lg-12 px-1">
                                    <div class="table-responsive">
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
                                                                Signed PDF
                                                            </div>
                                                        </div>
                                                    </th>
                                                    <th class=" text-xs font-weight-bolder ps-2  ">Uploaded_at</th>

                                                    <th class="text-center  text-xs font-weight-bolder ps-2 ">Action
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($clientDocuments as $document)
                                                    @if ($document->is_signed == 1)
                                                        <tr>
                                                            <td>
                                                                <a  href="{{ route('dropbox.force.download', basename($document?->gavelDocument->file)) }}"
                                                                    rel="tooltip"
                                                                    title="{{ $document->name }}">
                                                                    <div class="d-flex flex-row">
                                                                        <div class="material-symbols-outlined "
                                                                            style="font-size: 35px;color: #00669E;">
                                                                            description
                                                                        </div>
                                                                        <div>
                                                                            <h6 class="my-2 mx-3 ">
                                                                                {{ Str::limit($document->name, 80) }}.{{ $document->file_type ?? '' }}
                                                                            </h6>
                                                                        </div>
                                                                    </div>
                                                                </a>
                                                            </td>
                                                            <td class="text-left  font-weight-normal text-xs">
                                                                {{ $document->updated_at->format('M-d-Y') }}
                                                            </td>
                                                            <td class="align-middle text-center">
                                                               <a  href="{{ route('dropbox.force.download', basename($document?->gavelDocument->file)) }}"
                                                                     rel="tooltip"
                                                                    title="{{ $document->name }}">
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


