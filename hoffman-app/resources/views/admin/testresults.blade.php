@extends('admin.layouts.master', ['title' => 'Test Results'])


@section('content')
    <div class="content">
        <div class="row">
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="card card-stats">
                    <div class="card-body ">
                        <div class="row">
                            <div class="col-5 col-md-4">
                                <div class="icon-big text-center icon-warning">
                                    <i class="nc-icon nc-globe text-warning"></i>
                                </div>
                            </div>
                            <div class="col-7 col-md-8">
                                <div class="numbers">
                                    <p class="card-category">Tests Taken</p>
                                    <p class="card-title">{{ $filter->count() }}
                                    <p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ">
                        <hr>
                        <div class="stats">
                            <i class="fa fa-refresh"></i>
                            (This Month)
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="card card-stats">
                    <div class="card-body ">
                        <div class="row">
                            <div class="col-5 col-md-4">
                                <div class="icon-big text-center icon-warning">
                                    <i class="nc-icon nc-money-coins text-success"></i>
                                </div>
                            </div>
                            <div class="col-7 col-md-8">
                                <div class="numbers">
                                    <p class="card-category">Right Answers </p>
                                    <p class="card-title">{{ $filter->sum('no_of_right') }}
                                    <p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ">
                        <hr>
                        <div class="stats">
                            <i class="fa fa-calendar-o"></i>
                            (This Month)
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="card card-stats">
                    <div class="card-body ">
                        <div class="row">
                            <div class="col-5 col-md-4">
                                <div class="icon-big text-center icon-warning">
                                    <i class="nc-icon nc-vector text-danger"></i>
                                </div>
                            </div>
                            <div class="col-7 col-md-8">
                                <div class="numbers">
                                    <p class="card-category">Wrong Answers </p>
                                    <p class="card-title">{{ $filter->sum('no_of_wrongs') }}
                                    <p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ">
                        <hr>
                        <div class="stats">
                            <i class="fa fa-clock-o"></i>
                            (This Month)
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="card card-stats">
                    <div class="card-body ">
                        <div class="row">
                            <div class="col-5 col-md-4">
                                <div class="icon-big text-center icon-warning">
                                    <i class="nc-icon nc-favourite-28 text-primary"></i>
                                </div>
                            </div>
                            <div class="col-7 col-md-8">
                                <div class="numbers">
                                    <p class="card-category">Overall Accuracy </p>
                                    <p class="card-title">
                                        {{ !empty($filter->count()) ? round($filter->sum('accuracy') / $filter->count('accuracy'), 2) : '0' }}%
                                    <p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer ">
                        <hr>
                        <div class="stats">
                            <i class="fa fa-refresh"></i>
                            (This Month)
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">

            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Results</h4>
                    </div>
                    <div class="card-body">
                        <div class="toolbar">
                            <!-- Here you can write extra buttons/actions for the toolbar -->
                        </div>
                        <table id="datatable" class="table table-striped table-bordered" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Client Name</th>
                                    <th>Question</th>
                                    <th>Right</th>
                                    <th>Wrong</th>
                                    <th class="text-center">Accuracy</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($results as $result)
                                    <tr>
                                        <td>{{ $result->created_at->format('d-M-Y') }}</td>
                                        <td>{{ $result->users->name }}</td>
                                        <td>{{ $result->no_of_question }}</td>
                                        <td>{{ $result->no_of_right }}</td>
                                        <td>{{ $result->no_of_wrongs }}</td>
                                        <td class="text-center">{{ round($result->accuracy, 2) . '%' }}</td>
                                        <td class="text-center">
                                            <a href="javascript:;" onclick="exampleModal({{ $result->id }})"><i
                                                    class="fa fa-eye text-info"></i>
                                                {{-- <a href="" data-toggle="modal"

                                                data-target="#exampleModal{{ $result->id }}"><i
                                                    class="fa fa-eye text-info"></i> --}}
                                            </a>

                                        </td>

                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div><!-- end content-->
                </div><!--  end card  -->
            </div>
            <!-- end col-md-12 -->
        </div> <!-- end row -->
    </div>


    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header pb-2">
                    <h4 class="py-0 my-0">Result</h4>
                </div>
                <div class="modal-body">

                </div>
            </div>
        </div>
    </div>
    <script>
        function exampleModal(id) {
            $.ajax({
                type: "GET",
                url: "{{ route('test.model.show') }}",
                data: {
                    id: id
                },
                success: function(data) {
                    console.log(data)
                    $('#exampleModal').modal('show');
                    $('.modal-body').html(data);
                    // data table reintialize
                    $('#datatable1').DataTable({
                        responsive: true,
                        language: {
                            search: "_INPUT_",
                            searchPlaceholder: "Search records",
                        }
                    });

                }
            });
        }
    </script>
@endsection
