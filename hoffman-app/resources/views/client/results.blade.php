@extends('client.layouts.master',['title'=>'Results'])

@section('content')
<div class="content">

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
                            <th>Question</th>
                            <th>Right</th>
                            <th>Wrong</th>
                            <th class="text-center">Accuracy</th>
                            <th class="text-center">Action</th>
                        </tr>
                        </thead>

                        <tbody>
                        @foreach($results as $result)
                            <tr>
                                <td>{{ $result->created_at->format('d-M-Y') }}</td>

                                <td>{{ $result->no_of_question }}</td>
                                <td>{{ $result->no_of_right }}</td>
                                <td>{{ $result->no_of_wrongs }}</td>
                                <td class="text-center">{{ round($result->accuracy,2) .'%'}}</td>
                                <td class="text-center">
                                    <a href="" data-toggle="modal" data-target="#exampleModal{{ $result->id }}"><i class="fa fa-eye text-info"></i>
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

@foreach($results as $result)
    <div class="modal fade" id="exampleModal{{ $result->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header pb-2">
                    <h4 class="py-0 my-0">Result</h4>
                </div>
                <div class="modal-body">
                    <div class="col-12">
                        <table id="datatable1" class="table table-striped table-bordered" cellspacing="0" width="100%">
                            <thead>
                            <tr>
                                <th>Sr</th>
                                <th>Deparment</th>
                                <th>Reference</th>
                                <th>Question</th>
                                <th>Answers</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($result->test_details as $test)
                                <tr>
                                    <td>{{ $loop->index+1 }}</td>
                                    <td>{{ $test->question->department->dep_name }}</td>
                                    <td>{{ $test->question->reference }}</td>
                                    <td>{{ $test->question->question }}</td>
                                    <td><i class="fa fa-{{ $test->answer == 1 ? 'check' : 'close' }} text-{{ $test->answer == 1 ? 'success' : 'danger' }}"></i></td>


                                </tr>

                            @endforeach


                            </tbody>
                        </table>

                    </div>
                    <div class="col-12">
                        <div>
                            <button class="btn btn-info">Total: {{ $result->no_of_question }}</button>
                            <button class="btn btn-primary">Correct Answer: {{ $result->no_of_right }}</button>
                            <button class="btn btn-danger">Wrong Answer: {{$result->no_of_wrongs}}</button>
                            <button class="btn btn-success bg-success">Accuracy:{{ round($result->accuracy,2) }}%</button>
                        </div>

                        <!--                     <div class="text-right"> -->
                        <!--                         <button class="btn btn-success bg-danger" data-dismiss="modal">close</button> -->
                        <!--                     </div> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach


@endsection

@section('scripts')
    <script type="text/javascript">
        $(document).ready( function()
        {
            console.log('#exampleModal{{$resultID}}')
            $('#exampleModal{{$resultID}}').modal('show');
        });
    </script>

@endsection

