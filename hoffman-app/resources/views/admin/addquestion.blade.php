@extends('admin.layouts.master',['title'=> 'Question Bank'])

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
                <div class="card ">
                    <div class="card-header ">
                        <h4 class="card-title">Add Question</h4>
                    </div>
                    <div class="card-body ">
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
                        <form method="post" action="{{ route('questionbank.store') }}">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Select Department</label>
                                        <div class="form-group mydiv" id="mydiv">
                                            <select id="department" name="department_id" class="form-select form-control">
                                                <option value=" ">Select Department</option>
                                                @foreach ($department as $item)
                                                    <option value="{{ $item->id }}">{{ $item->dep_name }}</option>

                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mt-3 attach" >
                                        <select required name="section_id[]" class="selectpicker w-100 mg ms" title="Select Section" multiple>
                                                    <option value=" ">Select Department First</option>


                                        </select>
                                    </div>


                                </div>
                                <div class="col-12">
                                    <label>Enter Question</label>
                                    <div class="form-group">
                                        <input name="question" type="text" class="form-control @error('question') is-invalid @enderror " placeholder="Enter Question">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label>Enter Option1 (Right option)</label>
                                    <div class="form-group">
                                        <input name="answer" type="text" class="form-control @error('answer') is-invalid @enderror" placeholder="Enter Option 1">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label>Enter Option2 (Wrong option)</label>
                                    <div class="form-group">
                                        <input name="option2" type="text" class="form-control @error('option2') is-invalid @enderror" placeholder="Enter Option 2">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label>Enter Option3 (Wrong option)</label>
                                    <div class="form-group">
                                        <input name="option3" type="text" class="form-control @error('option3') is-invalid @enderror" placeholder="Enter Option 3">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label>Enter Option4 (Wrong option)</label>
                                    <div class="form-group">
                                        <input name="option4" type="text" class="form-control @error('option4') is-invalid @enderror" placeholder="Enter Option 4">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <label>Reference (Optional)</label>
                                    <div class="form-group">
                                        <textarea name="reference" class="form-control @error('reference') is-invalid @enderror" rows="3"></textarea>
                                    </div>
                                </div>
                            </div>

                    </div>
                    <div class="card-footer text-right">
                        <button type="submit" class="btn btn-info btn-round">Submit</button>
                    </div>
                </div>
                </form>
            </div>

        </div>

    </div>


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

            }
            else{


            }


        });
    </script>
@endsection
