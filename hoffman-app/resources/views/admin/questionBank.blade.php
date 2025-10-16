@extends('admin.layouts.master',['title' => 'Question Bank'])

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
                            <h4 class="card-title">Question Bank</h4>
                        </div>
                        <div class="col-md-6 text-right">
                            <button data-toggle="modal"
                                data-target="#importModal" class="btn btn-danger btn-round"><i class="fa fa-download mr-2"></i> Import</button>

                            <a href="{{ route('questionbank.create') }}" class="btn btn-info btn-round"><i
                                    class="fa fa-plus mr-2"></i> Add New
                                Question</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="toolbar">
                        <!--        Here you can write extra buttons/actions for the toolbar              -->
                        @if (session()->has('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <button type="button" aria-hidden="true" class="close" data-dismiss="alert"
                                aria-label="Close">
                                <i class="nc-icon nc-simple-remove"></i>
                            </button>
                            {{ session('success') }}
                        </div>

                        @endif
                        @if (session()->has('fail'))
                        <div class="alert alert-danger alert-dismissible fade show " role="alert">
                            <button type="button" aria-hidden="true" class="close" data-dismiss="alert"
                                aria-label="Close">
                                <i class="nc-icon nc-simple-remove"></i>
                            </button>
                            {{ session('fail') }}
                        </div>

                        @endif
                    </div>
                    <table id="datatable" class="table table-striped table-bordered" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>Department Id</th>
                                <th style="width:30%">Department Name</th>
                                <th>No of Sections</th>
                                <th>No of Questions</th>
                                <th class="disabled-sorting text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($department as $item)
                            <tr>
                                <td>{{ $loop->index + 1 }}</td>
                                <td>{{ $item->dep_name }}</td>
                                <td>{{ $item->unique_section_count }}</td>
                                <td>{{ $item->question_bank_count }}</td>

                                <td class="text-right">
                                    <a href="{{ route('questiondetail.show',  $item->id) }}" class="btn btn-info btn-link btn-icon btn-sm "
                                        title="View Details"><i class="fa fa-eye"></i></a>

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

{{-- import question modal --}}
<div class="modal fade" id="importModal" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                                <input required name="file" type="file" class="form-control @error('file') is-invalid @enderror " style='opacity: 1;position: inherit'>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Select Department</label>
                                <div class="form-group mydiv" id="mydiv">
                                    <select id="department" name="department_id" class="form-select form-control">
                                        <option value=" ">Select Department</option>
                                        @foreach ($departments as $item)
                                        <option value="{{ $item->id }}">{{ $item->dep_name }}</option>

                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group mt-3 attach">
                                <label class="form-label">Select Section</label>
                                <select required name="section_id[]" class="selectpicker w-100 mg ms" title="Select Section" multiple>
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
{{-- End import question modal--}}



@endsection


@section('scripts')
<script>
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
</script>

@endsection
