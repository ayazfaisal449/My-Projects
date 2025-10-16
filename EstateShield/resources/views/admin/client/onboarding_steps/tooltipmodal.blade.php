<div class="modal-content">
    <div class="modal-header">
        <h5 class="modal-title font-weight-normal" id="exampleModalLabel">{{ $tooltip->type_name }}</h5>
        <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">

     <p>{!! $tooltip->description??'' !!}</p>
    </div>
</div>
