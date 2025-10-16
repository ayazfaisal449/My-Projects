@extends('employee.layouts.app')
@section('page_heading', 'Performance')
@section('add_on_crumbs')
    <div class="row justify-content-end mt-n4">
        <div class="col-6">
            <div class="input-group input-group-outline mb-1">
                <span class="right-input-group-text px-3 bg-transparent"><i class="fas fa fa-search"></i></span>
                <input placeholder="Search" id="mysearch" type="text" name="city" class="form-control right-group">
            </div>
        </div>
    </div>
@endsection
@section('content')
    @include('employee.performance.cards')
    <div class="row mt-2 h-100 py-1 px-4">
        @php
            $response = $evaluationResponse ? json_decode($evaluationResponse->response, true) : [];
        @endphp
        <div class="col-12">
            <div class="card px-3">
                <!-- Card header -->
                <div class="card-header pb-0 ">
                    <div class="row justify-content-center">
                        <div class="col-md-9 mb-3">
                            <h5 class="mb-0 ">
                                @if ($evaluation->evaluation_type == 'self_evaluation')
                                    Self Evaluation
                                @elseif ($evaluation->evaluation_type == 'manager_evaluation')
                                    Manager Evaluation
                                @elseif ($evaluation->evaluation_type == 'peer_evaluation')
                                    Peer Evaluation
                                @endif
                            </h5>
                        </div>
                        <div class="col-md-3 my-1">
                        </div>
                        <div class="car-body">
                            <div class="row bg-lightgreen border-radius-lg shadow" style="opacity: 0.7 !important">
                                <div class="col-2 my-2 text-bold text-dark">
                                    Title
                                </div>
                                <div class="col-7 my-2 text-bold text-dark">
                                     {{ $evaluation->evaluationTemplate->title ?? '' }}
                                </div>
                                <div class="col-3 text-end my-2">
                                    <button class="btn btn-outline-success btn-sm bg-lightgreen">
                                            <span class="text-dark mx-2">Score</span> 
                                            <span class="fst-italic">{{ $evaluation->evaluationTemplate->total_score ?? '' }}</span>
                                    </button>
                                </div>
                                <div class="col-2 my-2 text-bold text-dark">
                                    Description
                                </div>
                                <div class="col-10 my-2 text-bold text-dark">
                                    {{ $evaluation->evaluationTemplate->description ?? '' }}
                                </div>
                                <div class="col-2 my-2 text-bold text-dark">
                                    Comments
                                </div>
                                <div class="col-10 my-2 text-bold text-dark">
                                    {{ $evaluation->evaluationTemplate->comments ?? '' }}
                                </div>
                                
                            </div>
                        </div>
                        <div class="card-body px-4">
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
                                                <label class="fw-bold me-2">Answer:</label>
                                                <p class="text-bold text-dark"> {{ isset($response[$question->slug]) ? $response[$question->slug] : 'N/A' }} </p>
                                            </div>

                                        @elseif ($question->answer_type == 'radio')
                                            <div class="mb-3">
                                                <label class="fw-bold me-2">Answer:</label>
                                                <div class="d-flex flex-wrap">
                                                    @foreach ($question->scale->scaleItems ?? [] as $item)
                                                        <div class="form-check me-3">
                                                            <input class="form-check-input" @checked(isset($response[$question->slug]) && $item->option == $response[$question->slug]) type="radio" name="{{ $question->slug ?? '' }}" id="radio_{{ $item->id }}" value="{{ $item->option }}">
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
                                                            <input class="form-check-input" {{ isset($response[$question->slug]) && in_array($item->option,$response[$question->slug]) ? 'checked' : '' }} type="checkbox" name="{{ $question->slug ?? '' }}[]" id="checkbox_{{ $item->id }}" value="{{ $item->option }}">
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
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('custom-css')
    <style>
        .input-group.input-group-outline>.custom-padding 
        {
            padding: 0.325rem 0.75rem !important;
        }
    </style>
@endpush
@section('scripts')
    
@endsection
