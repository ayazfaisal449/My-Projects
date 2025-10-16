<form method="POST" action="{{ route('questionbank.update', $item->questions->id) }}">
    @csrf
    @method('PUT')
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Edit Question</h5>
        </div>
        <div class="modal-body">
            <div class="row">
                <div class="col-md-6">
                    <label>Department</label>
                    <div class="form-group">
                        <input readonly value="{{ $item->questions->department->dep_name }}" type="text"
                            class="form-control" placeholder="Department">
                    </div>
                </div>
                <div class="col-md-6">
                    <label>Sections</label>
                    <div class="form-group">
                        @foreach ($item->questions->distinctSections as $section)
                            <input readonly value="{{ $section->section_name }} " type="text"
                                class="form-control" placeholder="Section">
                        @endforeach
                    </div>
                </div>
                <div class="col-12">
                    <label>Enter Question</label>
                    <div class="form-group">
                        <input name="question" value="{{ $item->questions->question }}" type="text"
                            class="form-control @error('question') is-invalid @enderror "
                            placeholder="Enter Question">
                    </div>
                </div>
                <div class="col-md-6">
                    <label>Enter Option1 (Right option)</label>
                    <div class="form-group">
                        <input name="answer" value="{{ $item->questions->answer }}" type="text"
                            class="form-control @error('answer') is-invalid @enderror"
                            placeholder="Enter Option 1">
                    </div>
                </div>
                <div class="col-md-6">
                    <label>Enter Option2 (Wrong option)</label>
                    <div class="form-group">
                        <input name="option2" value="{{ $item->questions->option2 }}" type="text"
                            class="form-control @error('option2') is-invalid @enderror"
                            placeholder="Enter Option 2">
                    </div>
                </div>
                <div class="col-md-6">
                    <label>Enter Option3 (Wrong option)</label>
                    <div class="form-group">
                        <input name="option3" type="text" value="{{ $item->questions->option3 }}"
                            class="form-control @error('option3') is-invalid @enderror"
                            placeholder="Enter Option 3">
                    </div>
                </div>
                <div class="col-md-6">
                    <label>Enter Option4 (Wrong option)</label>
                    <div class="form-group">
                        <input name="option4" value="{{ $item->questions->option4 }}" type="text"
                            class="form-control @error('option4') is-invalid @enderror"
                            placeholder="Enter Option 4">
                    </div>
                </div>
                <div class="col-md-12">
                    <label>Reference (Optional)</label>
                    <div class="form-group">
                        <textarea name="reference" class="form-control @error('reference') is-invalid @enderror" rows="3">{{ $item->questions->reference }}</textarea>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <a href="{{ route('reportedquestions.delete', $item->id) }}" class="btn btn-secondary btn-round">
                Delete</a>

            <button type="button" class="btn btn-secondary btn-round" data-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary btn-round">Submit</button>
        </div>
    </div>

</form>
