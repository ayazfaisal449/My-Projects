
<div class="modal-content">
    <div class="modal-header">
        <h5 class="modal-title font-weight-normal" id="exampleModalLabel">Edit ToolTip</h5>
        <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">
        <form action="{{route('admin.tooltip.update')}}" method="POST" >
            @csrf
           <input type="hidden" class="form-control"  name="id"  value="{{ $tooltip->id }}">
           <div class="row mb-2">
            <h6 class="my-0 text-xs">Tooltip Title<sup class="text-danger ">*</sup></h6>
            <div class="input-group input-group-outline">
                <input type="text" class="form-control"  name="type_name" required  value="{{ $tooltip->type_name??'' }}" readonly>
            </div>
        </div>
        <div class="row mb-2">
            <h6 class="my-0 text-xs">Description<sup class="text-danger ">*</sup></h6>
            <div class="input-group input-group-outline">
                <textarea name="description" id="summernote" class="form-control" cols="30" rows="5">{!! $tooltip->description??'' !!}</textarea>

            </div>
        </div>

        <div class="modal-footer ">
        <button type="submit" style="margin-bottom:0px ;    margin-top: 4px;"  data-bs-dismiss="modal" aria-label="Close"
                class="btn btn-sm py-2  btn_base_color text-white" >Update</button>
        </div>
   </form>
</div>
<script>
    $('#summernote').summernote({
        placeholder: 'Please write description here..',
        tabsize: 2,

        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'underline', 'clear']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link', 'picture', 'video']],
            ['view', ['fullscreen', 'codeview', 'help']]
        ]
    });
</script>
