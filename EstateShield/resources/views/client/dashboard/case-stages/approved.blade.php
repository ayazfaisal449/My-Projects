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
                            <div class="row">
                                <div class="col-lg-12 px-1">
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
                                                                Title
                                                            </div>
                                                        </div>
                                                    </th>
                                                    {{-- <th class=" text-xs font-weight-bolder ps-2  ">Attorny Action</th> --}}
                                                    <th class=" text-xs font-weight-bolder ps-2  ">Created_at</th>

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
                                                                        <a
                                                                            href="{{ route('client.template.show', ['id' => encrypt($temp->id), 'case_id' => $clientCase->id]) }}">
                                                                            <p
                                                                                class="mb-0 py-1 mx-2 font-weight-normal text-xs">
                                                                                {{ Str::limit($temp->title, 100) }}</p>
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            </td>
                                                            {{-- <td class="text-left  font-weight-normal text-xs">
                                                 @if ($temp->pivot->is_client_approved == 1)
                                                <p class="btn btn-info btn-sm">Approved </p>
                                                @endif
                                            </td> --}}
                                                            <td class="text-left  font-weight-normal text-xs">
                                                                {{ $temp->pivot->updated_at->format('M-d-Y') }}
                                                            </td>
                                                            <td class="align-middle text-center">
                                                                <a
                                                                    href="{{ route('client.template.show', ['id' => encrypt($temp->id), 'case_id' => $clientCase->id]) }}">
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

    {{-- <div class="button-row d-flex mt-4">
    <button class=" btn btn-outline-info ms-auto mb-0  btn-sm js-btn-next" type="button" title="Next">Next</button>
</div> --}}
</div>
