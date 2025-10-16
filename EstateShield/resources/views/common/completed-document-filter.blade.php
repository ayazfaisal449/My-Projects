  @forelse ($clientDocuments as $document)
     <div class="d-flex align-items-center justify-content-between mt-2" style="border: 1px solid #efefef; border-radius: 5px; padding: 10px;">
    {{-- Left: File icon and name --}}
    <a href="{{ route('dropbox.force.download', basename($document?->gavelDocument->file)) }}" rel="tooltip" title="{{ $document->name }}" class="d-flex align-items-center text-decoration-none">
        <span class="material-symbols-outlined font-weight-bolder" style="font-size: 35px; color: #00669E;">
            description
        </span>
        <h6 class="my-0 ms-3">{{ Str::limit($document['name'], 50) }}</h6>
    </a>

    {{-- Right: Created Date and Action Dropdown --}}
    <div class="d-flex align-items-center ms-auto">
        {{-- Created Date --}}
        <p class="mb-0 me-4 text-sm">
            {{ $document?->gavelDocument->created_at->format('d-m-Y h:i A') }}
        </p>

        {{-- Action Dropdown --}}
        <div class="dropstart">
            <a href="javascript:;" class="text-secondary" id="dropdownMarketingCard" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="material-icons text-xl">more_vert</i>
            </a>
            <ul class="dropdown-menu dropdown-menu-lg-start px-2 py-3" aria-labelledby="dropdownMarketingCard">
                <li>
                    <div class="d-flex align-items-center py-1">
                        <div class="ms-2">
                            <a href="{{ route('dropbox.force.download', basename($document?->gavelDocument->file)) }}" rel="tooltip" title="{{ $document->name }}">
                                <h6 class="text-xs font-weight-normal my-auto">View</h6>
                            </a>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="d-flex align-items-center py-1">
                        <div class="ms-2">
                            <form class="d-inline-block" action="{{ route('client-document.destroy', $document?->gavelDocument->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="dropdown-item px-0 text-bold show-alert-delete-box" id="delete">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</div>

      @empty
      <div class="  mt-2 " style="border: 1px solid #efefef;border-radius: 5px;">
        <h5 class="p-3 text-center">Document Not Found</h5>
      </div>

  @endforelse
