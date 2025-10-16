@extends('admin.layouts.master', ['title' => ' Reported Questions'])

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
                                <h4 class="card-title">Reported Question</h4>
                            </div>
                            <div class="col-md-6 text-right">
                                {{--                                <button data-toggle="modal" --}}
                                {{--                                        data-target="#importModal" class="btn btn-danger btn-round"><i class="fa fa-download mr-2"></i> Import</button> --}}
                                {{--                            <a href="")" class="btn btn-info btn-round"><i class="fa fa-plus mr-2"></i> Add New Question</a> --}}
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="toolbar">
                            <!--        Here you can write extra buttons/actions for the toolbar              -->
                            <div id="alert">
                                {{-- show message  --}}
                                @if (session()->has('success'))
                                    <div class="alert alert-danger">{{ session()->get('success') }}<button type='button' class='close' data-dismiss='alert' aria-label='close'><span aria-hidden='true'>&times;</span></button></div>
                                @endif
                                @if (session()->has('error'))
                                    <div class="alert alert-danger">{{ session()->get('error') }}<button type='button' class='close' data-dismiss='alert' aria-label='close'><span aria-hidden='true'>&times;</span></button></div>
                                @endif
                            </div>
                        </div>
                        <table id="datatable" class="table table-striped table-bordered" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th>QId#</th>
                                    <th>Question</th>
                                    <th>Department</th>
                                    <th>Reference</th>
                                    <th>Created By</th>
                                    <th>Created on</th>
                                    <th>Reported By</th>
                                    <th>Reported on</th>
                                    <th>Status</th>
                                    <th class="disabled-sorting text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($question_sections as $item)
                                    <tr>
                                        <td>{{ $item->questions ? $item->questions->id : '' }}</td>
                                        <td>{{ $item->questions ? $item->questions->question : '' }}</td>
                                        <td>{{ $item->questions ? $item->questions->department->dep_name : '' }}</td>
                                        <td>{{ $item->questions ? $item->questions->reference : '' }} </td>
                                        <td>{{ auth()->user()->name }}</td>
                                        <td>{{ $item->questions ? $item->questions->created_at->format('d/m/Y') : '' }}</td>
                                        <td>{{ $item->user->name ?? '--' }}</td>
                                        <td>{{ $item->created_at->format('d/m/Y') }}</td>
                                        <td>
                                            <input data-id="{{ $item->questions ? $item->questions->id : '' }}" class="bootstrap-switch status"
                                                {{ $item->questions && $item->questions->status ? 'checked' : '' }} type="checkbox"
                                                data-toggle="switch" data-off-color="primary" data-on-color="primary">
                                        </td>
                                        <td class="text-right">
                                            <form action="{{ route('reportedquestions.destroy', $item->id) }}"
                                                method="post" class="form">

                                                <a href="javascript:;" onclick="sectionModel({{ $item->id }})"
                                                    class="btn btn-warning btn-link btn-icon btn-sm"><i
                                                        class="fa fa-edit"></i></a>
                                                {{-- <a href="" data-toggle="modal"
                                                    data-target="#exampleModall{{ $item->id }}"
                                                    class="btn btn-warning btn-link btn-icon btn-sm"><i
                                                        class="fa fa-edit"></i></a> --}}
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-link btn-icon btn-sm "><i
                                                        class="fa fa-times"></i></button>

                                            </form>
                                        </td>
                                    </tr>
                                @endforeach



                            </tbody>
                        </table>
                    </div><!-- end content-->
                </div><!--  end card  -->
            </div> <!-- end col-md-12 -->
        </div> <!-- end row -->
    </div>

    {{-- Edit question model --}}
    {{-- @forelse ($question_sections as $item)
        <div class="modal fade" id="exampleModall{{ $item->id }}" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <form method="POST" action="{{ route('questionbank.update', $item->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Edit Question</h5>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <label>Department</label>
                                    <div class="form-group">
                                        <input readonly value="{{ $item->department->dep_name }}" type="text"
                                            class="form-control" placeholder="Department">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label>Sections</label>
                                    <div class="form-group">
                                        @foreach ($item->sections as $section)
                                            <input readonly value="{{ $section->section_name }} " type="text"
                                                class="form-control" placeholder="Section">
                                        @endforeach
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label>Enter Question</label>
                                    <div class="form-group">
                                        <input name="question" value="{{ $item->question }}" type="text"
                                            class="form-control @error('question') is-invalid @enderror "
                                            placeholder="Enter Question">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label>Enter Option1 (Right option)</label>
                                    <div class="form-group">
                                        <input name="answer" value="{{ $item->answer }}" type="text"
                                            class="form-control @error('answer') is-invalid @enderror"
                                            placeholder="Enter Option 1">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label>Enter Option2 (Wrong option)</label>
                                    <div class="form-group">
                                        <input name="option2" value="{{ $item->option2 }}" type="text"
                                            class="form-control @error('option2') is-invalid @enderror"
                                            placeholder="Enter Option 2">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label>Enter Option3 (Wrong option)</label>
                                    <div class="form-group">
                                        <input name="option3" type="text" value="{{ $item->option3 }}"
                                            class="form-control @error('option3') is-invalid @enderror"
                                            placeholder="Enter Option 3">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label>Enter Option4 (Wrong option)</label>
                                    <div class="form-group">
                                        <input name="option4" value="{{ $item->option4 }}" type="text"
                                            class="form-control @error('option4') is-invalid @enderror"
                                            placeholder="Enter Option 4">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <label>Reference (Optional)</label>
                                    <div class="form-group">
                                        <textarea name="reference" class="form-control @error('reference') is-invalid @enderror" rows="3">{{ $item->reference }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <a href="{{ route('questionbank.delete', $item->id) }}" class="btn btn-secondary btn-round">
                                Delete</a>
                            <button type="button" class="btn btn-secondary btn-round"
                                data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary btn-round">Submit</button>
                        </div>
                    </div>

                </form>
                <div>


                </div>
            </div>
        </div>


    @empty
    @endforelse --}}

    <div class="modal fade" id="sectionbModal" tabindex="-1" role="dialog" aria-labelledby="sectionbModalabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document" id="show-question-section">


        </div>
    </div>
    {{-- Edit question modal end --}}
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
                                "role='alert'><strong>Question Status </strong> Updated Successfully<button type='button' " +
                                "class='close' data-dismiss='alert' aria-label='close'><span aria-hidden='true'>&times;</span></button></div>"
                            );


                        }
                    }
                });
            });
        });

        function sectionModel(itemId) {

            $.ajax({
                type: "GET",
                url: "{{ route('questionbank.edit') }}",
                data: {
                    'id': itemId
                },
                success: function(data) {
                    console.log(data);
                    $('#sectionbModal').modal('show');
                    $('#show-question-section').html(data);

                },
                error: function(data) {
                    console.log('Error:', data);
                }


            });
        }
    </script>
@endsection
