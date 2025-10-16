@extends('admin.layouts.master', ['title' => 'Department'])

@section('content')

    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-6">
                                <h4 class="card-title">Department</h4>
                            </div>
                            <div class="col-md-6 text-right">
                                <a href="{{ route('section.index') }}"  class="btn btn-success btn-round"><i
                                        class="fa fa-plus mr-2"></i> Section</a>
                                <a href="#" data-toggle="modal" data-target="#exampleModal1" class="btn btn-info btn-round"><i
                                        class="fa fa-plus mr-2"></i> Add New Department</a>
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
                                <th>Test Date</th>
                                <th>Price</th>
                                <th class="disabled-sorting text-right">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse ($department as $item)
                                <tr>
                                    <td>{{ $loop->index + 1 }}</td>
                                    <td>{{ $item->dep_name }}</td>
                                    <td>{{  \Carbon\Carbon::parse($item->test_date)->format('m/d/Y')}}</td>
                                    <td>{{ $item->price->price_name }}</td> 

                                    <td class="text-right">
                                        <form action="{{ route('department.destroy', $item->id) }}" method="post"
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

        {{-- Add department modal --}}

    <div class="modal fade" id="exampleModal1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add New Department</h5>

                </div>
                <div class="modal-body">
                    <form method="POST" action="{{ route('department.store') }}">
                        @csrf
                        
                        <div class="form-group">
                            <label for="department-name" class="col-form-label">Department Name:</label>
                            <input required name="dep_name" type="text" class="form-control  @error('dep_name') is-invalid @enderror"
                                   id="department-name">
                        </div>

                        <div class="form-group">
                            <label for="test-date" class="col-form-label">Test Date:</label>
                            <input required name="test_date" type="date" class="form-control  @error('test_date') is-invalid @enderror"
                                   id="test-date">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Price</label>
                            <input required name="price_id" type="number" class="form-control  @error('test_date') is-invalid @enderror"
                                   id="test-date">
                        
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
    {{-- Add department modal end --}}

    {{-- Edit department model --}}
    @forelse ($department as $item)
        <div class="modal fade" id="exampleModall{{ $item->id }}" tabindex="-1" role="dialog"
             aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Edit Department</h5>

                    </div>
                    <div class="modal-body">
                        <form method="POST" action="{{ route('department.update', $item->id) }}">
                            @csrf
                            @method('PUT')
                            <input name="id" type="hidden" class="form-control"
                                   value='{{ $item->price->id}}'>
                            <div class="form-group">
                                <label for="recipient-name" class="col-form-label">Department Name:</label>
                                <input name="dep_name" type="text" value="{{ $item->dep_name }}"
                                       class="form-control  @error('dep_name') is-invalid @enderror" id="recipient-name">
                            </div>

                            <div class="form-group">
                                <label for="test-date" class="col-form-label">Test Date:</label>
                                <input required name="test_date" type="date" class="form-control  @error('test_date') is-invalid @enderror"
                                       id="test-date" value='{{ $item->test_date }}'>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Price</label>
                                <input required name="price_id" type="number" class="form-control  @error('test_date') is-invalid @enderror"
                                   id="test-date" value='{{ $item->price->price_name }}'>
                                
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

    {{-- Edit department modal end --}}

@endsection
