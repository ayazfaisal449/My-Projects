<div class="row mt-2">
    <div class="col-12">
        <form 
            id="edit_template_form" 
            action="{{ route('emp.performance-evaluations.update.template',['id'=> $template->id]) }}" 
            method="post">
            @csrf   
            @method('PUT')
            <div class="card">
                <!-- Card header -->
                <div class="card-header pb-0">
                    <div class="row">
                        <!-- Header Row -->
                        <div class="col-md-8 my-3">
                            <h5 class="mb-0">Edit Template</h5>
                        </div>
                        <div class="col-md-4 my-3 text-end">
                            <span class="btn btn-outline-success bg-lightgreen btn-sm">
                                <span class="text-dark mx-1">Total Score</span> 
                                <input type="hidden" name="total_score" value="{{ $template->total_score ?? 0 }}">
                                <span id="scoreCount">{{ $template->total_score ?? 0 }}</span>
                            </span>
                        </div>

                        <!-- Title -->
                        <div class="col-md-6 my-2">
                            <div class="input-group input-group-outline mb-3 focused is-focused">
                                <label class="form-label">Title</label>
                                <input type="text" class="form-control w-100" value="{{ $template->title ?? '' }}" name="title" placeholder="Enter Title" required />
                            </div>
                        </div>
                        <div class="col-6 my-2">
                            <div class="input-group input-group-outline mb-3 focused is-focused">
                                <label class="form-label">Evaluation Type</label>
                                <select class="form-control pb-4 w-100" name="evaluation_type">
                                    <option value="">Select Evaluation Type</option>
                                    @foreach (evaluationTypes() as $key => $value)
                                     <option @selected($key == $template->evaluation_type) value="{{ $key }}">{{ $value }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="col-md-12 my-1">
                            <div class="input-group input-group-outline mb-3 focused is-focused">
                                <label class="form-label">Description</label>
                                <input type="text" class="form-control w-100" value="{{ $template->description ?? '' }}" name="description" placeholder="Text" required />
                            </div>
                        </div>

                        <!-- Sections Container -->
                        <div class="col-12" id="sections-container">
                            @foreach ($template->evaluationSections as $sectionIndex => $section)
                                <!-- Initial Section -->
                                <div class="section-container border p-3 rounded mb-3">
                                    <!-- Section Header -->
                                    <div class="row align-items-center">
                                        <div class="col-10">
                                            <h6 class="mb-0">Section Name</h6>
                                        </div>
                                        @if($sectionIndex > 0)
                                        <div class="col-2 text-end">
                                            <button type="button" class="btn btn-danger btn-sm remove-section-btn">
                                                <i class="fa fa-trash"></i> Remove
                                            </button>
                                        </div>
                                        @endif
                                    </div>

                                    <!-- Section Input -->
                                    <div class="row mt-2">
                                        <div class="col-12">
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" class="form-control section-name w-100" name="sections[{{ $sectionIndex }}][name]" value="{{ $section->name ?? '' }}" placeholder="Section {{ $sectionIndex + 1 }}" style="height: 35px;" required />
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Questions Header -->
                                    <div class="row align-items-center">
                                        <div class="col-10">
                                            <h6 class="mb-0">Questions</h6>
                                        </div>
                                        <div class="col-2 text-end">
                                            <button type="button" class="btn btn-info btn-sm text-white add-question-btn">
                                                <i class="fa fa-plus-circle"></i> Add Question
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Questions Container -->
                                    <div class="questions-container mt-2">
                                        @foreach ($section->evaluationQuestions()->oldest()->get() ?? [] as $questionIndex => $question)
                                            @php
                                                $scales = [];
                                                if ($question->answer_type != 'input') {
                                                    $scales = App\Models\Scale::where('company_id', $company->id)
                                                        ->where('field_type', $question->answer_type)
                                                        ->get();
                                                }
                                            @endphp
                                            
                                            <!-- Question -->
                                            <div class="question-section mb-3">
                                                <div class="row">
                                                    <div class="col-3 my-1">
                                                        <div class="input-group input-group-outline mb-3 focused is-focused">
                                                            <label class="form-label">Question {{ $questionIndex + 1 }}</label>
                                                            <input type="text" class="form-control question-text w-100" 
                                                                value="{{ $question->question_text ?? '' }}" 
                                                                name="sections[{{ $sectionIndex }}][questions][{{ $questionIndex }}][text]" 
                                                                placeholder="Enter Text" required />
                                                        </div>
                                                    </div>
                                                    <div class="col-4 my-2">
                                                        <div class="input-group input-group-outline mb-3 focused is-focused">
                                                            <label class="form-label">Answer Type</label>
                                                            <select class="form-select px-2 answer-type border rounded border-top-0 w-100 answer_type_select" 
                                                                    id="section_{{ $sectionIndex }}_question_{{ $questionIndex }}" 
                                                                    name="sections[{{ $sectionIndex }}][questions][{{ $questionIndex }}][type]" required>
                                                                <option value="">Choose Type</option>
                                                                @foreach (answerTypes() as $key => $ansType)
                                                                    <option @selected($question->answer_type == $key) value="{{ $key }}">{{ $ansType }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-4 my-2">
                                                        <div class="input-group input-group-outline mb-3 focused is-focused">
                                                            <label class="form-label">Rating Scales</label>
                                                            <select 
                                                                class="form-select px-2 border rounded border-top-0 w-100 rating-scale RatingScales" 
                                                                id="rating_scales_section_{{ $sectionIndex }}_question_{{ $questionIndex }}" 
                                                                name="sections[{{ $sectionIndex }}][questions][{{ $questionIndex }}][scale]"
                                                                >
                                                                @if($question->answer_type == 'input')
                                                                    <option value="">Not applicable</option>
                                                                @else
                                                                    <option value="">Select a scale</option>
                                                                    @foreach($scales as $scale)
                                                                        <option value="{{ $scale->id }}" 
                                                                            data-score="{{ $scale->scaleItems->sum('score') }}"
                                                                            @selected($question->scale_id == $scale->id)>
                                                                            {{ $scale->name }}
                                                                        </option>
                                                                    @endforeach
                                                                @endif
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-1 my-2">
                                                        @if($questionIndex > 0)
                                                        <button type="button" class="btn btn-sm btn-outline-danger remove-question-btn">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Add Section Button -->
                        <div class="col-12 mt-2">
                            <button type="button" class="btn btn-info btn-sm text-white" id="add-section">
                                <i class="fa fa-plus-circle"></i> Add New Section
                            </button>
                        </div>

                        <!-- Comments -->
                        <div class="col-12 mt-4">
                            <div class="input-group input-group-outline mb-3 focused is-focused">
                                <label class="form-label">Comments</label>
                                <textarea name="comments" placeholder="Text" rows="3" class="form-control">{{ $template->comments ?? '' }}</textarea>
                            </div>
                        </div>

                        <!-- Submit -->
                        <div class="col-12 text-end px-3 my-4">
                            <button type="submit" class="btn btn-success green-gradient border-radius-md px-3">Done</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function () {
        let sectionCount = {{ count($template->evaluationSections) - 1 }};
        let questionCounts = [];
        
        @foreach ($template->evaluationSections as $sectionIndex => $section)
            questionCounts[{{ $sectionIndex }}] = {{ count($section->evaluationQuestions) }};
        @endforeach

        // Add new section at the end
        $("#add-section").click(function () {
            sectionCount++;
            questionCounts[sectionCount] = 1; // Start with 1 question
            
            let newSection = `
                <div class="section-container border p-3 rounded mb-3">
                    <div class="row align-items-center">
                        <div class="col-10">
                            <h6 class="mb-0">Section Name</h6>
                        </div>
                        <div class="col-2 text-end">
                            <button type="button" class="btn btn-danger btn-sm remove-section-btn">
                                <i class="fa fa-trash"></i> Remove
                            </button>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-12">
                            <div class="input-group input-group-outline mb-3">
                                <input type="text" class="form-control section-name w-100" 
                                       name="sections[${sectionCount}][name]" 
                                       placeholder="Section ${sectionCount + 1}" 
                                       style="height: 35px;" required />
                            </div>
                        </div>
                    </div>
                    <div class="row align-items-center">
                        <div class="col-10">
                            <h6 class="mb-0">Questions</h6>
                        </div>
                        <div class="col-2 text-end">
                            <button type="button" class="btn btn-info btn-sm text-white add-question-btn">
                                <i class="fa fa-plus-circle"></i> Add Question
                            </button>
                        </div>
                    </div>
                    <div class="questions-container mt-2">
                        <!-- Default question that can't be removed -->
                        <div class="question-section mb-3">
                            <div class="row">
                                <div class="col-3 my-1">
                                    <div class="input-group input-group-outline mb-3 focused is-focused">
                                        <label class="form-label">Question 1</label>
                                        <input type="text" class="form-control question-text w-100" 
                                               name="sections[${sectionCount}][questions][0][text]" 
                                               placeholder="Enter Text" required />
                                    </div>
                                </div>
                                <div class="col-4 my-2">
                                    <div class="input-group input-group-outline mb-3 focused is-focused">
                                        <label class="form-label">Answer Type</label>
                                        <select class="form-select px-2 answer-type border rounded border-top-0 w-100 answer_type_select" 
                                            id="section_${sectionCount}_question_0"
                                            name="sections[${sectionCount}][questions][0][type]" required>
                                            <option value="">Choose Type</option>
                                            @foreach (answerTypes() as $key => $ansType)
                                                <option value="{{ $key }}">{{ $ansType }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-4 my-2">
                                    <div class="input-group input-group-outline mb-3 focused is-focused">
                                        <label class="form-label">Rating Scales</label>
                                        <select class="form-select px-2 border rounded border-top-0 w-100 rating-scale RatingScales" 
                                        id="rating_scales_section_${sectionCount}_question_0"
                                            name="sections[${sectionCount}][questions][0][scale]">
                                        </select>
                                    </div>
                                </div>
                                <div class="col-1 my-2">
                                    <!-- No remove button for first question -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            $("#sections-container").append(newSection);
            initializeSelect2();
        });

        // Add question to specific section
        $(document).on("click", ".add-question-btn", function (e) {
            e.preventDefault();
            const sectionContainer = $(this).closest(".section-container");
            const questionsContainer = sectionContainer.find(".questions-container");
            const sectionIndex = $(".section-container").index(sectionContainer);
            const questionIndex = questionCounts[sectionIndex] || 1; // Start from 1 because first question is default
            const randomId = 'section_' + sectionIndex + '_question_' + questionIndex;
            
            let newQuestion = `
                <div class="question-section mb-3">
                    <div class="row">
                        <div class="col-3 my-1">
                            <div class="input-group input-group-outline mb-3 focused is-focused">
                                <label class="form-label">Question ${questionIndex + 1}</label>
                                <input type="text" class="form-control question-text w-100" 
                                       name="sections[${sectionIndex}][questions][${questionIndex}][text]" 
                                       placeholder="Enter Text" required />
                            </div>
                        </div>
                        <div class="col-4 my-2">
                            <div class="input-group input-group-outline mb-3 focused is-focused">
                                <label class="form-label">Answer Type</label>
                                <select class="form-select px-2 answer-type border rounded border-top-0 w-100 answer_type_select" 
                                    id="${randomId}"
                                    name="sections[${sectionIndex}][questions][${questionIndex}][type]" required>
                                    <option value="">Choose Type</option>
                                    @foreach (answerTypes() as $key => $ansType)
                                        <option value="{{ $key }}">{{ $ansType }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-4 my-2">
                            <div class="input-group input-group-outline mb-3 focused is-focused">
                                <label class="form-label">Rating Scales</label>
                                <select class="form-select px-2 border rounded border-top-0 w-100 rating-scale RatingScales" 
                                id="rating_scales_${randomId}"
                                    name="sections[${sectionIndex}][questions][${questionIndex}][scale]">
                                </select>
                            </div>
                        </div>
                        <div class="col-1 my-2">
                            <button type="button" class="btn btn-sm btn-outline-danger remove-question-btn">
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `;

            questionsContainer.append(newQuestion);
            questionCounts[sectionIndex] = questionIndex + 1;
            initializeSelect2();
        });

        // Remove section
        $(document).on("click", ".remove-section-btn", function () {
            const sectionContainer = $(this).closest(".section-container");
            const sectionIndex = $(".section-container").index(sectionContainer);
            
            // Can't remove the first section
            if (sectionIndex === 0) return;
            
            // Remove the question count for this section
            questionCounts.splice(sectionIndex, 1);
            
            sectionContainer.remove();
            
            // Update section numbers
            $(".section-container").each(function(index) {
                $(this).find(".section-name").attr("placeholder", "Section " + (index + 1));
                // Update all name attributes in the section
                $(this).find("[name^='sections[']").each(function() {
                    const name = $(this).attr('name').replace(/sections\[\d+\]/g, `sections[${index}]`);
                    $(this).attr('name', name);
                });
            });
            
            sectionCount--;
        });

        // Remove question (can't remove first question in each section)
        $(document).on("click", ".remove-question-btn", function () {
            const questionSection = $(this).closest(".question-section");
            const sectionContainer = $(this).closest(".section-container");
            const sectionIndex = $(".section-container").index(sectionContainer);
            
            questionSection.remove();
            
            // Update question numbers in this section
            sectionContainer.find(".question-section").each(function(index) {
                $(this).find(".form-label").text("Question " + (index + 1));
                // Update all name attributes in the question
                $(this).find("[name^='sections[" + sectionIndex + "][questions]']").each(function() {
                    const name = $(this).attr('name').replace(/questions\[\d+\]/g, `questions[${index}]`);
                    $(this).attr('name', name);
                });
            });
            
            // Update question count
            if (questionCounts[sectionIndex] > 1) {
                questionCounts[sectionIndex]--;
            }
        });

        // Load rating scales via AJAX
        function loadRatingScales(answerType, selectElement, selectedId) 
        {            
            if (answerType === 'input') 
            {
                selectElement.html('<option value="">Not applicable</option>').trigger('change');
                return;
            }
            
            $.ajax({
                type: 'POST',
                url: '{{ route('emp.performance-evaluations.get.scale.list') }}',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: { field_type: answerType },
                success: function(response) {
                    if (response.success) {
                        let options = '<option value="">Select a scale</option>';
                        response.scales.forEach(function(scale) {
                            const selected = (scale.id == selectedId) ? 'selected' : '';
                            options += `<option value="${scale.id}" ${selected}>${scale.name}</option>`;
                        });
                        selectElement.html(options).trigger('change');
                    }
                }
            });
        }

        // Handle answer type change
        $(document).on('change', '.answer_type_select', function() {
            const selectedValue = $(this).val();
            const id = $(this).attr('id');
            const ratingScaleSelect = $('#rating_scales_' + id);
            const selectedScaleId = ratingScaleSelect.find('option:selected').val();
            
            loadRatingScales(selectedValue, ratingScaleSelect, selectedScaleId);
        });

        // Form validation
        $('#edit_template_form').validate({
            rules: {
                title: {
                    required: true,
                },
                description: {
                    required: true,
                },
                evaluation_type: {
                    required: true,
                }
            },
            messages: {
                title: {
                    required: "Please enter a title.",
                },
                description: {
                    required: "Please enter a description.",
                }
            }
        });

        let totalScore = {{ $template->total_score ?? 0 }};

        // Initialize data-score for selected options on page load
        $('.RatingScales').each(function () {
            let selectedOption = $(this).find('option:selected');
            let score = parseFloat(selectedOption.data('score')) || 0;
            $(this).data('score', score); // store on the select
        });

        $(document).on('change','.RatingScales',function(){
            let $select = $(this);
            let selectedValue = $select.val();
            if (selectedValue === '') {
                // If user clears the dropdown, subtract previous score
                let previousScore = parseFloat($select.data('score')) || 0;
                totalScore -= previousScore;

                $select.data('score', 0);
                $('input[name="total_score"]').val(totalScore);
                $('#scoreCount').text(totalScore);
                return;
            }

            $.ajax({
                type: 'POST',
                url: '{{ route('emp.performance-evaluations.calculate.score') }}',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: { scaleId: selectedValue },
                success: function(response) {
                    if (response.success) {
                        let previousScore = parseFloat($select.data('score')) || 0;
                        let newScore = parseFloat(response.total_score) || 0;

                        totalScore = totalScore - previousScore + newScore;
                        $select.data('score', newScore); // Update data attribute
                        $('input[name="total_score"]').val(totalScore);
                        $('#scoreCount').text(totalScore);
                    }
                }
            });
        });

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
    });
</script>