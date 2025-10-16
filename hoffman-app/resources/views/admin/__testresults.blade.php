<div class="col-12">
    <table id="datatable1" class="table table-striped table-bordered" cellspacing="0"
        width="100%">
        <thead>
            <tr>
                <th>Sr</th>
                <th>Department</th>
                <th>Section</th>
                <th>Question</th>
                <th>Answers</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($result->test_details as $test)
                <tr>
                    <td>{{ $loop->index + 1 }}</td>
                    <td>{{ $test->question->department->dep_name }}</td>
                    <td>
                        {{-- {{ $test->question->sections[0]->section_name }} --}}
                        @if (count($test->question->sections) > 0)
                            {{ $test->question->sections[0]->section_name }}
                        @else
                            --
                        @endif
                    </td>
                    <td>{{ $test->question->question }}</td>
                    <td><i
                            class="fa fa-{{ $test->answer == 1 ? 'check' : 'close' }} text-{{ $test->answer == 1 ? 'success' : 'danger' }}"></i>
                    </td>


                </tr>
            @endforeach


        </tbody>
    </table>

</div>
<div class="col-12">
    <div>
        <button class="btn btn-info">Total: {{ $result->no_of_question }}</button>
        <button class="btn btn-primary">Correct Answer: {{ $result->no_of_right }}</button>
        <button class="btn btn-danger">Wrong Answer: {{ $result->no_of_wrongs }}</button>
        <button
            class="btn btn-success bg-success">Accuracy:{{ round($result->accuracy, 2) }}%</button>
    </div>

</div>
