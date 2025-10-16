@if (Auth::user()->hasRole('Attorney'))
    @extends('attorney.layouts.master')
{{-- @elseif (Auth::user()->hasRole('Admin'))
    @extends('admin.layouts.master')
@elseif (Auth::user()->hasRole('Case Manager'))
    @extends('case-manager.layouts.master')
@elseif (Auth::user()->hasRole('Client'))
    @extends('client.layouts.master')
@elseif (Auth::user()->hasRole('Advisor'))
@extends('advisor.layouts.master') --}}
@endif
@section('style')
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
@endsection
@section('content')

    <div class="container-fluid py-2" style="overflow: hidden;">

        <div class="d-lg-flex">
            <div>
                <div class="col-lg-2 mb-0">
                    <h6 class="mb-0">Templates</h6>
                    <div class="d-flex">
                        {{-- <p class="font-weight-bolder text-xs">Edit</p> --}}
                        <ul>
                            <li class="text-xs">Template</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        {{-- <div class="row my-3">
         <div class="ms-auto my-auto mt-lg-0 mt-4">
                                <div class="ms-auto my-auto">
                                    <a href="" style="background: #01de98;text-transform:"
                                        class="btn bg-gradient-primary btn-sm mb-0" >
                                        Return back</a>
                                </div>
                            </div>
        </div> --}}
        <div class="row">
          <form action="{{route('common.template.update', $temps->id)}}" method="POST" enctype="multipart/form-data">
                        @csrf
                           <div class="row mb-3">
                            <div class="col-lg-12 col-sm-12 d-flex flex-wrap justify-content-between">
                                <div class="col-12">
                                    <h6 class="my-0 text-sm">Template <sup class="text-danger ">*</sup></h6>
                                    <textarea name="details" class="form-control " id="summernote" rows="6" required>
                                     {!!$temps->details!!}
                                  </textarea>
                                </div>
                            </div>
                        </div>
                         <div class="modal-footer ">
                            <button type="submit" style="margin-bottom:0px ;margin-top: 4px;"  class="btn btn-sm py-2 btn-primary ">Update </button>
                        </div>
                    </form>
        </div>
    </div>
@endsection
@section('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
    <script>
        $('#summernote').summernote({
            placeholder: 'Please write project description here..',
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
@endsection
