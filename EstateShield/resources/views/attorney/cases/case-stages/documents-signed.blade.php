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
                                    07<sub>(Tasks)</sub>
                            </small>
                            </p>

                            <div class="table-responsive">
                                <table class="table align-items-center mb-0" >
                                    <thead style="background-color: #F4F6F8;">
                                        <tr>
                                            <th class="text-xs font-weight-bolder   ps-2" style="text-transform: none;">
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
                                            <th class=" text-xs font-weight-bolder ps-2  ">Replace</th>

                                            <th class="text-center  text-xs font-weight-bolder ps-2 ">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($clientDocuments as $document)
                                            @if ($document->is_signed != 1)
                                                <tr>
                                                    <td>
                                                        <a href="{{getDropboxTemporaryLink($document->file)}}"
                                                             rel="tooltip"
                                                            title="{{ $document->name }}">
                                                            <div class="d-flex flex-row">
                                                                <div class="material-symbols-outlined "
                                                                    style="font-size: 35px;color: #00669E;">
                                                                    description
                                                                </div>
                                                                <div>
                                                                    <h6 class="my-2 mx-3 ">
                                                                  {{Str::limit($document->name, 60) }}
                                                                    </h6>
                                                                </div>
                                                            </div>
                                                        </a>
                                                    </td>
                                                    <td class="text-left  font-weight-normal text-xs">
                                                        {{ $document->updated_at->format('M-d-Y') }}
                                                    </td>
                                                    <td class="text-left  font-weight-normal text-xs">
                                                        <a href="javascript:;" onclick="edittemp(this)"
                                                        data-edit="{{ $document->id }}"
                                                        class= "btn btn-sm btn-3d btn-info mb-0 text-xm">

                                                        Replace Document
                                                    </a>
                                                    </td>
                                                    <td class="align-middle text-center">
                                                        <a href="{{getDropboxTemporaryLink($document->file)}}"
                                                         rel="tooltip"
                                                            title="{{ $document->name }}">
                                                            <i class="fa fa-eye text-xl"></i> view
                                                        </a>
                                                        <a href="{{route('attorney.pdf.reject',$document->id)}}" rel="tooltip"
                                                            title="{{ $document->name }}" class="text-danger ps-2">
                                                            <i class="fa fa-trash-o text-danger" aria-hidden="true"></i> reject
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
</div>
<!-- ------------------------------------------------------------------Edit 1--------------------------------------------------------------------- -->


