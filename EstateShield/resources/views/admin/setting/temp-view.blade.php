@extends('admin.layouts.master')
@section('style')
<link rel="stylesheet" href="https://www.tiny.cloud/css/codepen.min.css">
@endsection
@section('content')

<div class="container-fluid py-2" style="overflow: hidden;">
    <div class="">
        <div class="d-flex justify-content-between">
            <div class="col-lg-8">
                <h6 class="mb-0">Setting   </h6>
          <div class="d-flex" ><p class="font-weight-bolder text-xs">Setting</p>
          <ul><li class="text-xs">Template Details</li></ul></div>
            </div>
            </div>
  </div>
    <div class="row">
      <div class="col-lg-12">
        <div class="card">
          <div class="row  ">
            <div class="dcs">
                <div class="container">
                    <form action="{{route('admin.template.update')}}" method="POST">
                        @csrf
                        <input type="hidden" name="id" value="{{$template->id}}">
                        <div class="form">

                                <h6 class=" text-sm mt-3 "> Template Details</sup></h6>
                            <div class="form-group col-sm">

                                <textarea id="premiumskinsandicons-bootstrap"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer ">
                            <button type="submit" style="margin-bottom:20px ;    margin-top: 20px;"
                                data-bs-dismiss="modal" aria-label="Close"
                                class="btn btn-sm py-2  btn_base_color text-white">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  @endsection
@section('script')
<script src="https://cdn.tiny.cloud/1/qagffr3pkuv17a8on1afax661irst1hbr4e6tbv888sz91jc/tinymce/5/tinymce.min.js"></script>
<script>
    tinymce.init({
  selector: 'textarea#premiumskinsandicons-bootstrap',
  content_css: '//www.tiny.cloud/css/codepen.min.css',
  skin: 'bootstrap',
  plugins: 'image lists link anchor charmap',
  toolbar: 'formatselect | bold italic bullist numlist | link image charmap',
  menubar: false,
  setup: (editor) => {
    editor.on('init', () => {
      editor.getContainer().style.transition="border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out"
    });
    editor.on('focus', () => {
      editor.getContainer().style.boxShadow="0 0 0 .2rem rgba(0, 123, 255, .25)",
      editor.getContainer().style.borderColor="#80bdff"
    });
    editor.on('blur', () => {
      editor.getContainer().style.boxShadow="",
      editor.getContainer().style.borderColor=""
    });
  }
});
</script>
@endsection
