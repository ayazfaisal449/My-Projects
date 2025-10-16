@extends('admin.layouts.master', ['title' => 'Questions'])

@section('style')
    <style>
        .ms .btn {
            font-size: 0.8571em;
            border: 1px solid #ddd;
            background-color: transparent;
            color: #9b9a99;
        }

        .ms .btn:focus {
            font-size: 0.8571em;
            border: 1px solid #ddd;
            background-color: transparent;
            color: #9b9a99;
        }

        .ms .btn:active {
            font-size: 0.8571em;
            border: 1px solid #ddd;
            background-color: transparent;
            color: #9b9a99;
        }

        .dataTables_wrapper .dataTables_paginate {
            display: none;
        }
        .dataTables_info {
            display: none;
        }
        #datatable_length {
            display: none;
        }
    </style>
@endsection

@section('content')
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-6">
                                <h4 class="card-title">Question Bank Details</h4>
                            </div>
                            <div class="col-md-6 text-right">
                                <button data-toggle="modal" data-target="#importModal" class="btn btn-danger btn-round"><i
                                        class="fa fa-download mr-2"></i> Import</button>
                                {{--                            <a href="")" class="btn btn-info btn-round"><i class="fa fa-plus mr-2"></i> Add New Question</a> --}}
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="toolbar">
                            <!--        Here you can write extra buttons/actions for the toolbar              -->
                            <div id="alert">
                            @if(session('success'))
                            <div class='alert alert-success alert-dismissible fade show' role='alert'>{{session('success')}}<button type='button'
                            class='close' data-dismiss='alert' aria-label='close'><span aria-hidden='true'>&times;</span></button></div>
                            @elseif(session('error'))
                            <div class='alert alert-danger alert-dismissible fade show' role='alert'>{{session('error')}}<button type='button'
                            class='close' data-dismiss='alert' aria-label='close'><span aria-hidden='true'>&times;</span></button></div>
                            @endif
                            </div>
                        </div>

                        <table id="datatable" class="table table-striped table-bordered" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th>Question Id</th>
                                    <th>Question</th>
                                    <th>Department</th>
                                    <th>Section</th>
                                    <th>Created By</th>
                                    <th>Created on</th>
                                    <th>Status</th>
                                    <th class="disabled-sorting text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($question_sections as $item)
                                    <tr>
                                        <td>{{ $item->id }}</td>
                                        <td>{{ $item->question }}</td>
                                        <td>{{ $item->department->dep_name }}</td>
                                        <td>
                                            @foreach ($item->sections as $section)
                                                {{ $section->section_name }}@if (!$loop->last)
                                                    ,
                                                @endif
                                            @endforeach
                                        </td>
                                        <td>{{ auth()->user()->name }}</td>
                                        <td>{{ $item->created_at->format('d/m/Y') }}</td>
                                        <td>
                                            <input data-id="{{ $item->id }}" class="bootstrap-switch status"
                                                {{ $item->status ? 'checked' : '' }} type="checkbox" data-toggle="switch"
                                                data-off-color="primary" data-on-color="primary">
                                        </td>
                                        <td class="text-right">
                                            {{-- <form action="{{ route('questionbank.destroy', $item->id) }}" method="post"
                                                class="form">

                                                <a href="javascript:;" class="btn btn-warning btn-link btn-icon btn-sm float-start"
                                                    onclick="questionDetailView({{ $item->id }})"><i
                                                        class="fa fa-edit"></i></a>


                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-link btn-icon btn-sm "><i
                                                        class="fa fa-times"></i></button>

                                            </form> --}}
                                            <a href="javascript:;" class="btn btn-warning btn-link btn-icon btn-sm float-start"
                                                    onclick="questionDetailView({{ $item->id }})"><i
                                                        class="fa fa-edit"></i></a>
                                            <a href="{{url('admin/delete_question/'.$item->id)}}" class="btn btn-danger btn-link btn-icon btn-sm float-end"><i
                                                class="fa fa-times"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="pagination">
                            {{ $question_sections->links('pagination') }}
                        </div>
                    </div><!-- end content-->
                </div><!--  end card  -->
            </div> <!-- end col-md-12 -->
        </div> <!-- end row -->
    </div>

    {{-- Edit question model --}}
    {{-- @forelse ($question_sections as $item) --}}
    <div class="modal fade" id="questionDetailModal" tabindex="-1" role="dialog"
        aria-labelledby="questionDetailModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document" id="question_detail_view">

        </div>
    </div>
    {{-- @empty
    @endforelse --}}

    {{-- Edit question modal end --}}

    {{--    import question modal --}}
    <div class="modal fade" id="importModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form method="POST" action="{{ route('questionsimport.store') }}" enctype='multipart/form-data'>
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Import Questions</h5>
                    </div>
                    <div class="modal-body">
                        <div class="row">

                            <div class="col-12">
                                <label>File</label>
                                <div class="form-group">
                                    <input required name="file" type="file"
                                        class="form-control @error('file') is-invalid @enderror "
                                        style='opacity: 1;position: inherit'>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label">Select Department</label>
                                    <div class="form-group mydiv" id="mydiv">
                                        <select id="department" name="department_id" class="form-select form-control">
                                            <option value=" ">Select Department</option>
                                            @foreach ($department as $item)
                                                <option value="{{ $item->id }}">{{ $item->dep_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group mt-3 attach">
                                    <label class="form-label">Select Section</label>
                                    <select required name="section_id[]" class="selectpicker w-100 mg ms"
                                        title="Select Section" multiple>
                                        <option value=" ">Select Department First</option>


                                    </select>
                                </div>


                            </div>

                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-round" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-round">Submit</button>
                    </div>
                </div>

            </form>
        </div>
    </div>
    {{--    End import question modal --}}
@endsection

@section('scripts')
    <script>
        $(function() {
            $('.bootstrap-switch').on('switchChange.bootstrapSwitch', function(event, state) {
                var status = $(this).prop('checked') == true ? 1 : 0;
                var questionbank_id = $(this).data('id');

                $.ajax({
                    type: "GET",
                    dataType: "json",
                    url: '{{ route('questionbank.statusChange') }}',
                    data: {
                        'status': status,
                        'questionbank_id': questionbank_id
                    },
                    success: function(data) {
                        if (data.success) {
                            $('#alert').append(
                                "<div class='alert alert-success alert-dismissible fade show' " +
                                "role='alert'><strong>Question Status</strong>Updated Successfully<button type='button' " +
                                "class='close' data-dismiss='alert' aria-label='close'><span aria-hidden='true'>&times;</span></button></div>"
                            );


                        }
                    }
                });
            });
        });


        $(document).on('change', '#department', function() {
            $('#attach').html('');
            let department_id = $(this).val();

            if (department_id) {
                $.ajax({
                    url: "{{ route('questionbank.getajax') }}",
                    type: 'GET',
                    data: {
                        id: department_id
                    },
                    success: function(response) {

                        $('.attach').html(response.options);


                    }
                });

            } else {


            }


        });

        function questionDetailView(id) {
            $.ajax({
                type: "get",
                url: "{{ route('admin.questiondetail.view') }}",
                data: {
                    id: id
                },
                success: function(response) {
                    console.log(response)
                    $('#question_detail_view').html(response);
                    $('#questionDetailModal').modal('show');
                }
            });
        }
    </script>
@endsection
