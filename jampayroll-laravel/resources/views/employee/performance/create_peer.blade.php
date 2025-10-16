@extends('employee.layouts.app')

@section('page_heading','Performance')

@section('add_on_crumbs')
<div class="row justify-content-end mt-n4">
    <div class="col-6">
        <div class="input-group input-group-outline mb-1">
            <span class="right-input-group-text px-3 bg-transparent">
                <i class="fas fa fa-search"></i>
            </span>
            <input placeholder="Search" id="mysearch" type="text" name="city" class="form-control right-group">
        </div>
    </div>
</div>
@endsection

@section('content')
@include('employee.performance.cards')

<div class="container-fluid py-1">
    <div class="row mt-1">
        <div class="col-12">
            <div class="card">
                <!-- Card header -->
                <div class="card-header pb-0">
                    <div class="row">
                        <div class="col-md-5">
                            <h5 class="mb-0">Perform Evaluation</h5>
                        </div>
                    </div>
                </div>
                <form action="{{ route('employee.performance.store_evaluation') }}" method="POST">
                    @csrf
                    <input type="hidden" name="assign_evaluation_id" value="{{ $evaluation->id ?? '' }}">
                    <input type="hidden" name="assign_for_evaluation_id" value="{{ $forEvaluationId ?? '' }}">
                    <div class="card-body px-4">
                        <div class="col-12 d-flex mb-3">
                            <div class="form-check my-auto is-filled ps-0 mt-3">
                                <input class="form-check-input" type="checkbox" value="1" name="show_identity" />
                            </div>
                            <label class="form-label text-bold mb-0 mt-3">Show your name</label>
                        </div>
                        @foreach ($evaluation->evaluationTemplate->evaluationSections ?? [] as $section)
                            <div class="card border shadow-none mt-4 mb-2">
                                <div class="card-body">
                                    <div class="mb-3 fw-bold">
                                        {{ $section->name ?? '' }}
                                    </div>

                                    @foreach ($section->evaluationQuestions as $question)
                                        <div class="mb-2">
                                            <strong>{{ $question->question_text ?? '' }}</strong>
                                        </div>

                                        @if ($question->answer_type == 'input')
                                            <div class="mb-3 col-md-6">
                                                <div class="input-group input-group-outline focused is-focused">
                                                    <label class="form-label">Answer</label>
                                                    <input type="text" class="form-control w-100" name="{{ $question->slug ?? '' }}" placeholder="Enter Answer" required />
                                                </div>
                                            </div>

                                        @elseif ($question->answer_type == 'radio')
                                            <div class="mb-3">
                                                <label class="fw-bold me-2">Answer:</label>
                                                <div class="d-flex flex-wrap">
                                                    @foreach ($question->scale->scaleItems ?? [] as $item)
                                                        <div class="form-check me-3">
                                                            <input class="form-check-input" type="radio" name="{{ $question->slug ?? '' }}" id="radio_{{ $item->id }}" value="{{ $item->option.'|'.$item->score }}">
                                                            <label class="form-check-label" for="radio_{{ $item->id }}">
                                                                {{ $item->option ?? '' }}
                                                            </label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>

                                        @elseif ($question->answer_type == 'checkbox')
                                            <div class="mb-3">
                                                <label class="fw-bold me-2">Answer:</label>
                                                <div class="d-flex flex-wrap">
                                                    @foreach ($question->scale->scaleItems ?? [] as $item)
                                                        <div class="form-check me-3">
                                                            <input class="form-check-input" type="checkbox" name="{{ $question->slug ?? '' }}[]" id="checkbox_{{ $item->id }}" value="{{ $item->option.'|'.$item->score }}">
                                                            <label class="form-check-label" for="checkbox_{{ $item->id }}">
                                                                {{ $item->option ?? '' }}
                                                            </label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif

                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="card-footer">
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    @if(session('success'))
        Swal.fire({
            title: "Success!",
            text: @json(session('success')),
            icon: "success",
            confirmButtonText: "OK"
        });
    @endif
    @if(session('error'))
        Swal.fire({
            title: "Error!",
            text: @json(session('error')),
            icon: "error",
            confirmButtonText: "OK"
        });
    @endif
    const dataTableSearch = new simpleDatatables.DataTable("#datatable-search", {
        searchable: false,
        fixedHeight: true,
        perPageSelect: false
    });
    $('#mysearch').on('keyup', function() {
        dataTableSearch.search(this.value).draw();
    });

    var win = navigator.platform.indexOf('Win') > -1;
    if (win && document.querySelector('#sidenav-scrollbar')) {
        var options = { damping: '0.5' }
        Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
    }
</script>
@endsection
