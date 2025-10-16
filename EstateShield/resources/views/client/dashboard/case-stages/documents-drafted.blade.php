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

                            <div class="table-responsive">
                                <table class="table align-items-center mb-0" >
                                    <thead style="background-color: #F4F6F8;">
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
                                        @if ($temp->pivot->is_attroney_approved==1 && $temp->pivot->is_approval_send == 0)

                                        <tr>
                                            <td>
                                                <div>
                                                    <div class="d-flex px-3 mb-0  ">
                                                        <div class="form-check my-auto">
                                                            <input class="form-check-input" type="checkbox" id="customCheck1">
                                                        </div>
                                                        <a href="{{ route('client.template.show', ['id' => encrypt($temp->id), 'case_id' => $clientCase->id]) }}"
                                                            data-bs-placement="top" title="{{$temp->title}}" data-bs-toggle="tooltip">
                                                            <p class="mb-0 py-1 mx-2 font-weight-normal text-xs">{{$temp->title}}</p>
                                                        </a>
                                                    </div>
                                                </div>
                                            </td>
                                            </td>
                                            <td class="text-left  font-weight-normal text-xs">
                                                @if ($temp->pivot->is_attroney_approved==1)
                                                <button class="btn btn-info btn-sm"> Approved</button>
                                                @endif
                                            </td>
                                            <td class="text-left  font-weight-normal text-xs">
                                                {{$temp->pivot->updated_at->format('M-d-Y')}}
                                            </td>
                                            <td class="align-middle text-center">
                                                <a href="{{ route('client.template.show', ['id' => encrypt($temp->id), 'case_id' => $clientCase->id]) }}">
                                                    <i class="fa fa-eye text-xl"></i> view
                                                </a>
                                                {{-- <a href="{{ route('common.template.edit', ['id' => encrypt($temp->id), 'case_id' => $clientCase->id]) }}">
                                                  <i class=" ps-2 fa fa-pencil-square-o text-xl"></i> Edit
                                                 </a> --}}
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
{{-- <div class="button-row d-flex mt-4">
    <button class=" btn btn-outline-info ms-auto mb-0  btn-sm js-btn-next" type="button" title="Next">Next</button>
</div> --}}
</div>
