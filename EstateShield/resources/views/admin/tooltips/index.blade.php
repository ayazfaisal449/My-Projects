@extends('admin.layouts.master')
@section('style')
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
    <style>
        .note-editor {
            width: 100% !important;
        }
    </style>
@endsection
@section('content')
    <div class="container-fluid py-2" style="overflow: hidden;">

        <div class="d-lg-flex">
            <div>
                <div class="col-lg-2 mb-0">
                    <h6 class="mb-0">Tooltips</h6>
                    <div class="d-flex">
                        <p class="font-weight-bolder text-xs">Tooltips</p>
                        <ul>
                            <li class="text-xs">List</li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="row mt-3 mb-3">
                    <div class="card">
                        <!-- </div> -->
                        <div class="row  ">
                            <div class="col-lg-12">

                                <div class="table-responsive">
                                    <table class="table align-items-center mb-0" id="products-list">
                                        <thead style="background-color: #F4F6F8;border-radius: 10px !important;">
                                            <tr>
                                                <th class="text-xs font-weight-bolder  " style="text-transform: none;">
                                                    <div>
                                                        <div class="d-flex px-3 mb-0  ">
                                                            <div class="form-check my-auto">
                                                                <input class="form-check-input customCheckhead"
                                                                    type="checkbox">
                                                            </div>
                                                            Type
                                                        </div>
                                                    </div>
                                                </th>
                                                <th class="text-xs font-weight-bolder" style="text-transform: none;">
                                                    Created_at
                                                </th>
                                                <th class="text-xs font-weight-bolder" style="text-transform: none;">
                                                    Description
                                                </th>
                                                <th class="text-xs font-weight-bolder" style="text-transform: none;">Action
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($data as $tooltip)
                                                <tr>
                                                    <td>
                                                        <div>
                                                            <div class="d-flex px-3 mb-0  ">
                                                                <div class="form-check my-auto">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        id="customCheck1">
                                                                </div>
                                                                <p
                                                                    class="mb-0 py-1 mx-2 font-weight-normal text-xs text-dark">
                                                                    {{ $tooltip->type_name }}</p>

                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="  text-xs">{{ $tooltip->created_at->format('d-m-Y') }}</td>
                                                    <td class="text-xs text-dark"> {!! trimText($tooltip->description, 70) !!}</td>

                                                    <td class="align-middle text-center">

                                                        <a href="javascript:;" onclick="editTooltip({{ $tooltip->id }})">
                                                            <i class=" ps-2 fa fa-pencil-square-o text-xl"></i> Edit
                                                        </a>
                                                    </td>
                                                </tr>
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

    <!-- ------------------------------------------------------------------ edit Modal 1--------------------------------------------------------------------- -->
    <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document" id="getmodalbody">

        </div>
    </div>
    <div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document" id="getmodalbody">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-weight-normal" id="exampleModalLabel">Edit ToolTip</h5>
                    <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('admin.tooltip.store') }}" method="POST">
                        @csrf
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">Tooltip Title<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline">
                                <input type="text" class="form-control" name="type_name" required>
                            </div>
                        </div>
                        <div class="modal-footer ">
                            <button type="submit" style="margin-bottom:0px ;    margin-top: 4px;" data-bs-dismiss="modal"
                                aria-label="Close" class="btn btn-sm py-2  btn_base_color text-white">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        function editTooltip(id) {
            var url = "{{ route('admin.tooltip.edit', ':id') }}";
            url = url.replace(':id', id);
            $.ajax({
                type: 'get',
                url: url,
                success: function(result) {
                    console.log(result);
                    $('#editModal').modal('show');
                    $("#getmodalbody").html(result);
                },
                error: function(error) {
                    //   console.log('asd');
                    // console.log(error);
                }
            });
        };
    </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
@endsection
