@extends('client.layouts.master',['title'=>'Profile'])

@section('content')

<div class="content">
    <div class="row">
        <div class="col-md-4">
            <div class="card card-user">
                <div class="image">
                    <img src="../../assets/img/bg/damir-bosnjak.jpg" alt="...">
                </div>
                <div class="card-body">
                    <div class="author mt-0">
                        <a href=" " data-toggle="modal"
                           data-target="#imageModal">
                            <img class="avatar border-gray" src="{{ auth::user()->image ? asset('image/client/'.auth::user()->image) : asset('image/client/default.jpg') }}" alt="...">
                            <h5 class="title">{{ $user->name }}</h5>
                        </a>
                        <p class="description">
                            {{ $rank->where('id', $user->rank_id)->first()->rank_name }}
                        </p>
                    </div>

                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="title">Edit Profile</h5>
                </div>
                <div class="card-body">
                    @if (session()->has('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <button type="button" aria-hidden="true" class="close" data-dismiss="alert"
                                    aria-label="Close">
                                <i class="nc-icon nc-simple-remove"></i>
                            </button>
                            {{ session('success') }}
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

                    <form method='POST' action='{{ route('clientprofile.update',$user->id) }}'>
                        @csrf
                        @method('PUT')
                        @php

                            $firstname = head(explode(' ', trim($user->name)));
                         $lastname = last(explode(' ', trim($user->name)));


                        @endphp


                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>First Name</label>
                                    <input name='first_name' type="text" placeholder="enter name" value="{{ $firstname }}" class="form-control ">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Last Name</label>
                                    <input name='last_name' type="text" placeholder="enter name" value="{{ $lastname }}" class="form-control ">
                                </div>
                            </div>

                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Department</label>
                                    <input readonly name='department_id' type="text" placeholder="Department Name" value="{{ $user->department->dep_name }}" class="form-control ">

                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Rank</label>
                                <div class="form-group">
                                    <select class="form-select form-control" name='rank_id'>
                                      @forelse($rank as $item)
                                            <option value='{{$item->id}}'{{ $item->id==$user->rank_id ? 'selected' : ' ' }}>{{$item->rank_name}}</option>
                                        @empty
                                            <option value=''>No Ranks</option>
                                            @endforelse
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>City</label>
                                    <input name='city' type="text" placeholder="City" value="{{ $user->city }}" class="form-control ">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>State</label>
                                    <input name='state' type="text" placeholder="State" value="{{ $user->state }}" class="form-control ">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Zip Code</label>
                                    <input name='zip_code' type="tel" placeholder="Zip Code" max="99999"  value="{{ $user->zip_code }}" class="form-control ">
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Contact</label>
                                    <input name='contact' type="text" placeholder="+12" value="{{ $user->contact }}" class="form-control ">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Email</label>
                                    <input name='email' type="text" placeholder="Email@example.com" value="{{ $user->email }}" class="form-control ">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Password</label>
                                    <input name='password' type="password" placeholder="Leave Blank If you want keep Previous"  class="form-control ">
                                </div>
                            </div>

                            <div class="col-12 text-right">
                                <button type="submit" class="btn btn-info btn-round  mb-3">Update Profile</button>

                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{--    import question modal --}}
<div class="modal fade" id="imageModal" tabindex="-1" role="dialog"
     aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form method="POST" action="{{ route('clientprofileimage', ['id' => $user->id]) }}" enctype='multipart/form-data'>
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Change image</h5>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <label>File</label>
                            <div class="form-group">
                                <input required name="image" type="file" class="form-control @error('file') is-invalid @enderror " style='opacity: 1;position: inherit'>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-round" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary btn-round">Update</button>
                </div>
            </div>

        </form>
    </div>
</div>
{{--    End import question modal--}}

@endsection
