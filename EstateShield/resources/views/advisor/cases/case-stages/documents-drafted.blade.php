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
                                                @forelse (DraftedDocumentList($clientCase->client->id,$clientCase->id) as $document)
                                                    <tr>
                                                        <td>
                                                            <div>
                                                                <div class="d-flex px-3 mb-0">
                                                                    {{-- <div class="form-check my-auto">
                                                                        <input
                                                                            class="form-check-input templates-checkbox"
                                                                            type="checkbox"
                                                                            id="customCheck{{ $loop->index }}"
                                                                            name="gavel_drafted_document_ids[]"
                                                                            value="{{ $document->id }}">
                                                                    </div> --}}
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
                                                            <a class="btn btn-info btn-sm" href="{{ route('dropbox.force.download', basename($document?->gavelDocument->file)) }}">
                                                              <i class="fa fa-eye text-xl fs-5"></i>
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
