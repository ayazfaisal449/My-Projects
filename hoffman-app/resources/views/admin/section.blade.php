@extends('admin.layouts.master', ['title' => 'Section'])

@section('content')

    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-6">
                                <h4 class="card-title">Section</h4>
                            </div>
                            <div class="col-md-6 text-right">
                                <a href="{{ route('department.index') }}"  class="btn btn-success btn-round"><i
                                        class="fa fa-plus mr-2"></i> Department</a>
                                <a href="#" data-toggle="modal" data-target="#exampleModal" class="btn btn-info btn-round"><i
                                        class="fa fa-plus mr-2"></i> Add New Section</a>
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
                            @if ($errors->any())
                                <div class="alert alert-danger alert-dismissible fade show">
                                    <button type="button" aria-hidden="true" class="close" data-dismiss="alert"
                                        aria-label="Close">
                                        <i class="nc-icon nc-simple-remove"></i>
                                    </button>
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                        <table id="datatable" class="table table-striped table-bordered" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Department name</th>
                                    <th>Section Name</th>
                                    <th class="disabled-sorting text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($section->sortBy('department_id') as $item)
                                    <tr>
                                        <td>{{ $loop->index + 1 }}</td>
                                        <td>{{ $item->department->dep_name }}</td>
                                        <td>{{ $item->section_name }}</td>

                                        <td class="text-right">
                                            <form action="{{ route('section.destroy', $item->id) }}" method="post"
                                                class="form">

                                                <a href="" data-toggle="modal"
                                                    data-target="#exampleModall{{ $item->id }}"
                                                    class="btn btn-warning btn-link btn-icon btn-sm"><i
                                                        class="fa fa-edit"></i></a>

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger btn-link btn-icon btn-sm "><i
                                                        class="fa fa-times"></i></button>

                                            </form>

                                        </td>
                                    </tr>


                                @empty

                                @endforelse

                            </tbody>
                        </table>
                    </div><!-- end content-->
                </div><!--  end card  -->
            </div> <!-- end col-md-12 -->
        </div> <!-- end row -->
    </div>

    {{-- add section modal --}}
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add New Section</h5>

                </div>
                <div class="modal-body">
                    <form method="POST" action="{{ route('section.store') }}">
                        @csrf
                        <div class="form-group">
                            <label class="form-label">Department</label>

                            <div class="form-group">
                                <select class="form-select form-control" name="department_id">
                                    <option value=''>Select Department...</option>
                                    @foreach ($department as $item)
                                        <option value="{{ $item->id }}">{{ $item->dep_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="recipient-name" class="col-form-label">Section Name:</label>
                            <input name="section_name" type="text"
                                class="form-control  @error('section_name') is-invalid @enderror" id="recipient-name">
                        </div>


                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-round" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary btn-round">Submit</button>
                </div>
                </form>
            </div>
        </div>
    </div>

    {{-- add section modal end --}}


    {{-- Edit section model --}}
    @forelse ($section as $sec)
        <div class="modal fade" id="exampleModall{{ $sec->id }}" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Edit Section</h5>

                    </div>
                    <div class="modal-body">
                        <form method="POST" action="{{ route('section.update', $sec->id) }}">
                            @csrf
                            @method('PUT')
                            <div class="form-group">
                                <label class="form-label">Department</label>
                                <div class="form-group">
                                    <select class="form-select form-control" name="department_id">
                                        @foreach ($department as $item)
                                            <option value="{{ $item->id }}"
                                                {{ $item->id == $sec->department_id ? 'selected' : '' }}>
                                                {{ $item->dep_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="recipient-name" class="col-form-label">Section Name:</label>
                                <input name="section_name" type="text" value="{{ $sec->section_name }}"
                                    class="form-control  @error('section_name') is-invalid @enderror" id="recipient-name">
                            </div>


                             </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-round" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-round">Submit</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>


    @empty

    @endforelse

    {{-- Edit section modal end --}}

@endsection
