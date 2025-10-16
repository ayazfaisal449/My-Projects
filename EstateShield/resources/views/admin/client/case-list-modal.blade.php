
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title font-weight-normal" id="exampleModalLabel"> Case List</h5>
            <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <div class="p-3">
                <ol>
         @forelse ($cases as $case)
                @role('Admin')
                <li><a href="{{ route('admin.ckanban.case', [$case->id,1]) }}" class="text-primary"> {{$case->case_name??'' }}</a></li>
                    @else
                    <li><a href="{{ route('casemanager.ckanban.case', [$case->id,1]) }}" class="text-primary"> {{$case->case_name??'' }}</a></li>
                    @endrole
         @empty
             <h2>No Case Added yet</h2>
         @endforelse
        </ol>
    </div>
    </div>
</div>