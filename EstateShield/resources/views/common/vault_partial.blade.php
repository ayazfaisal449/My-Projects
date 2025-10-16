@forelse ( $clientDocuments as $document )
@if ($document->document_type == 3 && $document->is_signed == 1)
        <div class="d-flex  mt-2 "
            style="border: 1px solid #efefef;border-radius: 5px;">
                <a  href="{{ route('dropbox.force.download', basename($document->file)) }}"
                 rel="tooltip"
                title="{{ $document->name }}">
                <div class="d-flex">
                    <span
                        class="material-symbols-outlined font-weight-bolder flex-grow-1"
                        style="font-size: 35px;color: #00669E;">
                        description
                    </span>
                    <h6 class="my-2 mx-3 ">
                        {{ $document->name ?? '' }}.{{ $document->file_type ?? '' }}
                    </h6>
                </div>
            </a>
            <p class="my-2 text-sm px-6">
                {{ $document->created_at->format('d-m-Y h:m A') }}
            </p>
            <p class="text-xs font-weight-normal mb-0">
            <div class="dropstart ms-auto pt-2">
                <a href="javascript:;" class="text-secondary"
                    id="dropdownMarketingCard"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <i
                        class="material-icons text-xl">more_vert</i>
                </a>
                <ul class="dropdown-menu dropdown-menu-lg-start px-2 py-3"
                    aria-labelledby="dropdownMarketingCard">
                    <li>
                        <div
                            class="d-flex align-items-center py-1">
                            <div class="ms-2">
                                <a  href="{{ route('dropbox.force.download', basename($document->file)) }}"

                                    rel="tooltip"
                                    title="{{ $document->name }}">
                                    <h6
                                        class="text-xs font-weight-normal my-auto">
                                        View
                                    </h6>
                                </a>
                            </div>
                        </div>
                    </li>
                    <li>
                        <div
                            class="d-flex align-items-center py-1">
                            <div class="ms-2">
                                <h6
                                    class="text-xs font-weight-normal my-auto">
                                    <form
                                        class="d-inline-block"
                                        action="{{ route('client-document.destroy', $document->id) }}"
                                        method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class=" dropdown-item  show-alert-delete-box px-0 text-bold"
                                            id="delete">
                                            Delete
                                        </button>
                                    </form>
                                </h6>
                            </div>
                        </div>
                    </li>

                </ul>
            </div>
            </p>
        </div>
    @endif
    @empty
    <h5 class="text-center mt-4">No Signed document added yet</h5>
    @endforelse
