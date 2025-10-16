@extends('admin.layouts.master',['title'=> 'Team'])

@section('content')
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-6">
                                <h4 class="card-title">Team</h4>
                            </div>
                            <div class="col-md-6 text-right">
                                <a href="#" data-toggle="modal" data-target="#exampleModal" class="btn btn-info btn-round"><i
                                        class="fa fa-plus mr-2"></i> Add New Team</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="toolbar">
                            <!--        Here you can write extra buttons/actions for the toolbar              -->
                            <div id="alert">

                            </div>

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
                                    <th>User Name</th>
                                    <th>Contact</th>
                                    <th>Roles</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                    <th class="disabled-sorting text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                           @foreach($team as $item)
                               <tr>
                                   <td>{{ $item->name }}</td>
                                   <td>{{ $item->contact }}</td>
                                   <td>{{ $item->role == 1 ? 'Admin' : 'Team' }}</td>
                                   <td>{{ $item->email }}</td>
                                   <td>
                                       <input data-id="{{ $item->id }}" class="bootstrap-switch status" {{ $item->status ? 'checked' : '' }} type="checkbox" data-toggle="switch"
                                              data-off-color="primary" data-on-color="primary">
                                   </td>
                                   <td class="text-right">
                                       <form action="{{ route('team.destroy', $item->id) }}" method="post"
                                             class="form">

                                       <a href="" data-toggle="modal" data-target="#EditModal{{ $item->id }}" class="btn btn-warning btn-link btn-icon btn-sm"><i
                                               class="fa fa-edit"></i></a>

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


{{--    ADD user Modal --}}
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add New Team</h5>

                </div>
                <div class="modal-body">
                    <form method="post" action="{{ route('team.store') }}" enctype='multipart/form-data'>
                        @csrf
                        <div class="form-group">
                            <label for="recipient-name" class="col-form-label">UserName:</label>
                            <input name="name" type="text" class="form-control  @error('name') is-invalid @enderror" id="recipient-name">
                        </div>
                        <div class="form-group">
                            <label for="recipient-name" class="col-form-label">Contact:</label>
                            <input name="contact" type="text" class="form-control  @error('contact') is-invalid @enderror" id="recipient-name">
                        </div>
                        <div class="form-group">
                            <label for="recipient-name" class="col-form-label">Role:</label>
                            <select name="role" class="form-control">
                                <option value="1">Admin</option>
                                <option value="2">Team</option>


                            </select>
                        </div>
                        <div class="form-group">
                            <label for="recipient-name" class="col-form-label">Email:</label>
                            <input required  name="email" type="email" class="form-control  @error('email') is-invalid @enderror" id="recipient-name">
                        </div>
                        <div class="form-group">
                            <label for="recipient-name" class="col-form-label">Password:</label>
                            <input name="password" type="password" class="form-control  @error('password') is-invalid @enderror" id="recipient-name">
                        </div>
{{--                            <div class="form-group">--}}
{{--                                <label for="recipient-name" class="col-form-label">Image:</label>--}}
{{--                                <input name="image" type="file" class="form-control" style='position: inherit;opacity: 1;' id="recipient-name">--}}
{{--                            </div>--}}


                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-round" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary btn-round">Submit</button>
                </div>
                </form>
            </div>
        </div>
    </div>

{{--    ADD User Modal End--}}

{{--    Edit User MOdal --}}
    @foreach($team as $item)
    <div class="modal fade" id="EditModal{{ $item->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Edit Team</h5>

                </div>
                <div class="modal-body">
                    <form method="post" action="{{ route('team.update',$item->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="recipient-name" class="col-form-label">UserName:</label>
                            <input value="{{ $item->name }}" name="name" type="text" class="form-control  @error('name') is-invalid @enderror" id="recipient-name">
                        </div>
                        <div class="form-group">
                            <label for="recipient-name" class="col-form-label">Contact:</label>
                            <input value="{{ $item->contact }}" name="contact" type="text" class="form-control  @error('contact') is-invalid @enderror" id="recipient-name">
                        </div>
                        <div class="form-group">
                            <label for="recipient-name" class="col-form-label">Role:</label>
                            <select name="role" class="form-control">
                                <option {{ $item->role==1 ? 'selected' : '' }} value="1">Admin</option>
                                <option {{ $item->role==2 ? 'selected' : '' }} value="2">Team</option>


                            </select>
                        </div>
                        <div class="form-group">
                            <label for="recipient-name" class="col-form-label">Email:</label>
                            <input required value="{{ $item->email }}"  name="email" type="email" class="form-control  @error('email') is-invalid @enderror" id="recipient-name">
                        </div>
                        <div class="form-group">
                            <label for="recipient-name" class="col-form-label">Password:</label>
                            <input name="password" type="password" class="form-control  @error('password') is-invalid @enderror" id="recipient-name">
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

    @endforeach
{{--    Edit User MOdal ENd--}}


@endsection

@section('scripts')
    <script>


        $(function() {
             $('.bootstrap-switch').on('switchChange.bootstrapSwitch', function (event, state)  {
                 var status = $(this).prop('checked') == true ? 1 : 0;
                 var user_id = $(this).data('id');

                 $.ajax({
                     type: "GET",
                     dataType: "json",
                     url: '{{ route('team.statusChange') }}',
                     data: {'status': status, 'user_id': user_id},
                     success: function(data){
                       if(data.success)
                       {
                        $('#alert').append("<div class='alert alert-success alert-dismissible fade show' " +
                            "role='alert'><strong>User Status</strong>Updated Successfully<button type='button' " +
                            "class='close' data-dismiss='alert' aria-label='close'><span aria-hidden='true'>&times;</span></button></div>");


                       }
                     }
                 });
            });
        });


    </script>


@endsection
