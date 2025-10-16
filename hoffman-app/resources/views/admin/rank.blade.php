@extends('admin.layouts.master',['title' => 'Ranks'])

@section('content')

    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-6">
                                <h4 class="card-title">Rank</h4>
                            </div>
                            <div class="col-md-6 text-right">
                                <a href="#" data-toggle="modal" data-target="#exampleModal" class="btn btn-info btn-round"><i
                                        class="fa fa-plus mr-2"></i> Add New Rank</a>
                            </div>

                        </div>
                    </div>
                    <div class="card-body">
                        <div class="toolbar">
                            <!-- Here you can write extra buttons/actions for the toolbar              -->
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
                                    <th>Sr No</th>
                                    <th>Rank Name</th>
                                    <th>Rank Description</th>
                                    <th class="disabled-sorting text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($ranks as $item)
                                    <tr>
                                        <td>{{ $loop->index + 1 }}</td>
                                        <td>{{ $item->rank_name }}</td>
                                        <td>{{ $item->rank_des }}</td>

                                        <td class="text-right">
                                            <form action="{{ route('ranks.destroy', $item->id) }}" method="post"
                                                class="form">

                                                <a href="" data-toggle="modal"
                                                    data-target="#exampleModal{{ $item->id }}"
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

    {{-- ADD rank Modal --}}
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add New Rank</h5>

                </div>
                <div class="modal-body">
                    <form action="{{ route('ranks.store') }}" method="post">
                        @csrf
                        <div class="form-group">
                            <label for="recipient-name" class="col-form-label">Rank Name:</label>
                            <input type="text" class="form-control @error('rank_name') is-invalid @enderror"
                                id="recipient-name" name="rank_name">
                        </div>

                        <div class="form-group">
                            <label for="recipient-name" class="col-form-label">Rank Description:</label>
                            <input type="text" class="form-control  @error('rank_name') is-invalid @enderror"
                                id="recipient-name" name="rank_des">
                        </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-round" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary btn-round">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- ADD rank Modal end --}}

    {{-- Edit rank Modal --}}

    @forelse ($ranks as $item)
        <div class="modal fade" id="exampleModal{{ $item->id }}" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Edit Rank</h5>

                    </div>

                    <div class="modal-body">
                        <form method="post" action="{{ route('ranks.update', $item->id) }}">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label for="recipient-name" class="col-form-label">Rank Name:</label>
                                <input value="{{ $item->rank_name }}" type="text"
                                    class="form-control  @error('rank_name') is-invalid @enderror" id="recipient-name"
                                    name="rank_name">
                            </div>

                            <div class="form-group">
                                <label for="recipient-name" class="col-form-label">Rank Description:</label>
                                <input value="{{ $item->rank_des }}" type="text"
                                    class="form-control  @error('rank_name') is-invalid @enderror" id="recipient-name"
                                    name="rank_des">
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

    {{-- Edit Rank Modal End --}}




@endsection
