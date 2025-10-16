@extends('admin.layouts.master',['title'=>'Client'])


@section('content')
<div class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-6">
                            <h4 class="card-title">Clients</h4>
                        </div>
                        <div class="col-md-6 text-right">
                            <a href="" data-toggle="modal" data-target="#exampleModal" class="btn btn-info btn-round"><i class="fa fa-plus mr-2"></i> Add New Client</a>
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
                            <th>Client Name</th>
                            <th>Department</th>
                            <th>City</th>
                            <th>State</th>
                            <th>Contact</th>
                            <th>Email</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th class="disabled-sorting text-right">Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($clients as $client)
                        <tr>
                            <td>{{ $client->name }} </td>
                            <td>{{ $client->department->dep_name }}</td>
                            <td>{{ $client->city }}</td>
                            <td>{{ $client->state }}</td>
                            <td>{{ $client->contact }}</td>
                            <td>{{ $client->email }}</td>
                            <td>{{ $client->type == 1 ? 'Paid' : 'Promotional' }}</td>
                            <td>
                                <input data-id="{{ $client->id }}" class="bootstrap-switch status" {{ $client->status ? 'checked' : '' }} type="checkbox" data-toggle="switch"
                                       data-off-color="primary" data-on-color="primary">
                            </td>
                            <td class="text-right">
                                <form action="{{ route('client.destroy', $client->id) }}" method="post"
                                      class="form">
                                <a href=""  data-toggle="modal" data-target="#exampleModaledit{{ $client->id }}" class="btn btn-warning btn-link btn-icon btn-sm"><i class="fa fa-edit"></i></a>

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

{{--ADD Client Modal --}}
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form method="post" action="{{ route('client.store') }}" enctype='multipart/form-data'>
            @csrf
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add New Client</h5>

            </div>
            <div class="modal-body">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="recipient-name" class="col-form-label">First Name:</label>
                                <input required name="first_name" type="text" class="form-control @error('first_name') is-invalid @enderror" id="recipient-name">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="recipient-name" class="col-form-label">Last Name:</label>
                                <input required name="last_name" type="text" class="form-control @error('last_name') is-invalid @enderror" id="recipient-name">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="recipient-name" class="col-form-label">Department:</label>
                                <select class="form-select form-control" name="department_id">
                                    @foreach ($department as $item)
                                        <option value="{{ $item->id }}">{{ $item->dep_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="recipient-name" class="col-form-label">Rank:</label>
                                <select class="form-select form-control" name="rank_id">
                                    @foreach ($ranks as $rank)
                                        <option value="{{ $rank->id }}">{{ $rank->rank_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="recipient-name" class="col-form-label">Address:</label>
                                <input name="address" type="text" class="form-control @error('address') is-invalid @enderror" id="recipient-name">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="recipient-name" class="col-form-label">State:</label>
                                <input name="state" type="text" class="form-control @error('state') is-invalid @enderror" id="recipient-name">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="recipient-name" class="col-form-label">Country:</label>
                                <input required name="country" type="text" class="form-control @error('country') is-invalid @enderror" id="recipient-name">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="recipient-name" class="col-form-label">City:</label>
                                <input required name="city"  type="text" class="form-control @error('city') is-invalid @enderror" id="recipient-name">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="recipient-name" class="col-form-label">Contact:</label>
                                <input name="contact" type="text" class="form-control @error('contact') is-invalid @enderror" id="recipient-name">
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="recipient-name" class="col-form-label">Email:</label>
                                <input name="email" type="email" class="form-control @error('email') is-invalid @enderror" id="recipient-name">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="recipient-name" class="col-form-label">Password:</label>
                                <input name="password" type="password" class="form-control @error('password') is-invalid @enderror" id="recipient-name">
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
{{-- End ADD Client Modal--}}

    @include('admin.editclient')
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
                    url: '{{ route('client.statusChange') }}',
                    data: {'status': status, 'user_id': user_id},
                    success: function(data){
                        if(data.success)
                        {
                            $('#alert').append("<div class='alert alert-success alert-dismissible fade show' " +
                                "role='alert'><strong>Client Status</strong>Updated Successfully<button type='button' " +
                                "class='close' data-dismiss='alert' aria-label='close'><span aria-hidden='true'>&times;</span></button></div>");


                        }
                    }
                });
            });
        });


    </script>


@endsection

