<div class="row mt-2 h-100">
    <div class="col-12">
        <div class="card">
            <!-- Card header -->
            <div class="card-header pb-0">
                <div class="row justify-content-center">
                    <div class="col-md-9 my-2">
                        <h5 class="mb-0">Evaluation Templates</h5>
                    </div>
                    <div class="col-3 text-end my-4">
                        <button class="btn btn-outline-success btn-sm bg-lightgreen">
                            <span class="text-dark mx-2">Total Score</span>
                            <span class="fst-italic">{{ $template->total_score ?? 0 }}</span>
                        </button>
                    </div>
                    <div class="row bg-lightgreen border-radius-lg" style="opacity: 0.7 !important;">
                        <div class="col-2 my-2 text-bold text-dark">
                            Title
                        </div>
                        <div class="col-7 my-2 text-bold text-dark">
                            {{ $template->title ?? '' }}
                        </div>
                        <div class="col-3 text-end my-2"></div>
                        <div class="col-2 my-2 text-bold text-dark">
                            Description
                        </div>
                        <div class="col-10 my-2 text-bold text-dark">
                            {{ $template->description ?? '' }}
                        </div>
                        <div class="col-2 my-2 text-bold text-dark">
                            Comments
                        </div>
                        <div class="col-10 my-2 text-bold text-dark">
                            {{ $template->comments ?? '' }}
                        </div>
                    </div>
                    @foreach ($template->evaluationSections as $section)
                    <div class="row border card shadow-none mt-4 mb-2">
                        <div class="col-12 my-2 text-bold">
                            {{ $section->name ?? '' }}
                        </div>
                        @foreach ($section->evaluationQuestions as $question)
                        <div class="col-12 my-2">
                            {{ $question->question_text ?? '' }}
                        </div>
                        @if ($question->answer_type == 'input')
                            <div class="col-md-6 my-2">
                                <div class="input-group input-group-outline mb-3 focused is-focused">
                                    <label class="form-label">Title</label>
                                    <input type="text" class="form-control w-100" name="title" placeholder="Enter Title" required />
                                </div>
                            </div>
                        @elseif ($question->answer_type == 'radio')
                            <div class="col-12 my-2 text-bold d-flex">
                                <span class="mx-2"> Answer</span>
                                <span>
                                    <div class="d-flex">
                                        @foreach ($question->scale->scaleItems ?? [] as $item)
                                        <div class="form-check ps-2 text-dark">
                                            <input class="form-check-input" type="radio" name="radio_{{ $item->scale_id ?? '' }}" id="customRadio1" />
                                            <label class="custom-control-label">{{ $item->option ?? '' }}</label>
                                        </div>
                                        @endforeach 
                                    </div>
                                </span>
                            </div>
                        @elseif ($question->answer_type == 'checkbox')
                        <div class="col-12 my-2 text-bold d-flex">
                            <span class="mx-2"> Answer</span>
                            <span>
                                <div class="d-flex">
                                     @foreach ($question->scale->scaleItems ?? [] as $item)
                                    <div class="form-check ps-2 text-dark">
                                        <input class="form-check-input" type="checkbox" name="checkbox_{{ $item->scale_id ?? '' }}" id="customRadio1" />
                                        <label class="custom-control-label">{{ $item->option ?? '' }}</label>
                                    </div>
                                    @endforeach 
                                </div>
                            </span>
                        </div>
                        @endif
                        @endforeach
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
