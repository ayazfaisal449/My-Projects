<div class="row mt-2">
    <div class="col-12">
        <div class="card h-100">
            <div class="card-header p-0" style="height: 500px; overflow-y: auto;">
                <div class="row h-100 m-0">
                    <div class="col-md-12 h-100 p-3 d-flex flex-column">
                        <div class="row d-flex align-items-center mb-3">
                            <div class="col">
                                <h5 class="mb-0">Rating Scales</h5>
                            </div>
                            <div class="col-auto">
                                <!-- Add Button -->
                                <a class="btn btn-info btn-sm text-white" data-bs-toggle="modal" data-bs-target="#addModal"> 
                                    <i class="fa fa-plus-circle"></i> Add 
                                </a>
                            </div>
                        </div>

                        {{-- FILTER ALL CHECKBOX TYPE SCALES --}}
                        @php
                            $checkboxScales = $scales->where('field_type', 'checkbox');
                            $radioScales = $scales->where('field_type', 'radio');
                        @endphp

                        <div class="flex-grow-1" style="overflow-y: auto;">
                            @if ($scales->count() > 0)
                                {{-- CHECKBOX DISPLAY --}}
                                @if ($checkboxScales->count())
                                    <button class="accordion green-bg w-100">Check Boxes (Multiple Selection)</button>
                                    <div class="accordion-content">
                                        <div class="checkbox-group gap-1">
                                            @php
                                                $totalScore = 0;
                                            @endphp
                                            @foreach ($checkboxScales as $index => $scale)
                                            <p class="mb-0"><b>{{ $scale->name ?? '' }}</b></p> 
                                                <div class="checkbox-item  border rounded p-2">
                                                    <span>{{ $loop->iteration }}.</span>
                                                    @foreach ($scale->scaleItems as $item)
                                                        @php
                                                            $totalScore += $item->score;
                                                        @endphp
                                                        <input type="checkbox" name="scale_{{ $scale->id }}[]" value="{{ $item->id }}" @checked(true) />
                                                        <span>{{ $item->option }}</span>
                                                        @if ($loop->last)
                                                            (Score: {{ $totalScore  }})
                                                            <span data-toggle="tooltip" data-placement="top" title="{{ $scale->description ?? '' }}" class="info-icon">
                                                                <i class="fas fa-info-circle"></i>
                                                            </span>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                {{-- RADIO DISPLAY --}}
                                @if ($radioScales->count())
                                    <button class="accordion green-bg mt-3 w-100">Radio Choices (Single Selection)</button>
                                    <div class="accordion-content">
                                        <div class="checkbox-group gap-1">
                                            @php
                                                $totalScoreRadio = 0;
                                            @endphp
                                            @foreach ($radioScales as $index => $scale)
                                                <p class="mb-0"><b>{{ $scale->name ?? '' }}</b></p> 
                                                <div class="checkbox-item border rounded p-2">
                                                    <span>{{ $loop->iteration }}.</span>
                                                    @foreach ($scale->scaleItems as $item)
                                                        @php
                                                            $totalScoreRadio += $item->score;
                                                        @endphp
                                                        <div class="checkbox-labels">
                                                            <input type="radio" name="scale_{{ $scale->id }}" value="{{ $item->id }}" />
                                                            <span>{{ $item->option }}</span>
                                                        </div>
                                                        @if ($loop->last)
                                                            (Score: {{ $totalScoreRadio  }})
                                                            <span data-toggle="tooltip" data-placement="top" title="{{ $scale->description ?? '' }}" class="info-icon">
                                                                <i class="fas fa-info-circle"></i>
                                                            </span>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            @else   
                                <div class="text-center py-3">No Rating Scales Found</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="addModalLabel">Add New Rating Scale</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="add_new_scale_form" action="{{ route('emp.performance-evaluations.store.scale') }}" method="post">
                @csrf
                <div class="modal-body" style="max-height: 500px; overflow-y: auto;">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="badge bg-success">Total Score: <span id="total_score">0</span></span>
                        <button type="button" class="badge bg-info border-0" id="add-more"><i class="fa fa-plus-circle"></i> Add More</button>
                    </div>
                    <div class="row">
                        <div class="col-md-12 col-sm-12">
                            <div class="input-group input-group-outline mb-3 focused is-focused">
                                <label class="form-label">Name<strong>*</strong></label>
                                <input placeholder="Enter Name" type="text" name="name" class="form-control w-100 rounded border" />
                            </div>
                        </div>
                        <div class="col-md-12 col-sm-12">
                            <div class="input-group input-group-outline mb-3 focused is-focused">
                                <label class="form-label">Answer Type</label>
                                <select class="form-select px-3 border-top-0 answer-type border rounded " name="answer_type">
                                    <option value="radio">Radio (Single)</option>
                                    <option value="checkbox">Checkbox (Multiple)</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12 col-sm-12">
                            <div class="input-group input-group-outline mb-3 focused is-focused">
                                <label class="form-label">Description<strong>*</strong></label>
                                <input placeholder="Description" type="text" name="description" class="form-control w-100 rounded border" />
                            </div>
                        </div>
                    </div>
                    <div class="row answer-row" id="answer-container">
                        <div class="col-md-6 col-sm-12">
                            <div class="input-group input-group-outline mb-3 focused is-focused w-100">
                                <label class="form-label">Option <strong>*</strong></label>
                                <input placeholder="Yes" type="text" name="options[0][option]" class="form-control w-100 rounded border" />
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12">
                            <div class="input-group input-group-outline mb-3 focused is-focused w-100">
                                <label class="form-label">Score<strong>*</strong></label>
                                <input placeholder="Score" type="number" name="options[0][score]" class="form-control score-field w-100 rounded border" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary btn-sm">Add</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function () {
        let count = 1;
        // Form validation
        $('#add_new_scale_form').validate({
            rules: {
                'name': {
                    required: true
                },
                'answer_type': {
                    required: true
                },
                "options[0][option]": {
                    required: true
                },
                "description": {
                    required: false
                },
                "options[0][score]": {
                    required: false,
                    number: true
                }
            },
            messages: {
                'answer_type': {
                    required: "Please select answer type"
                },
                "options[0][option]": {
                    required: "Please enter option"
                }
            }
        });

        $("#add-more").click(function () {
            let html = `
                <div class="row answer-row">
                    <div class="col-md-6 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused w-100">
                            <label class="form-label">Option <strong>*</strong></label>
                            <input placeholder="Yes" type="text" name="options[${count}][option]" class="form-control w-100 rounded border" />
                        </div>
                    </div>
                    <div class="col-md-5 col-sm-12">
                        <div class="input-group input-group-outline mb-3 focused is-focused w-100">
                            <label class="form-label">Score<strong>*</strong></label>
                            <input placeholder="Score" type="number" name="options[${count}][score]" class="form-control w-100 rounded border score-field" />
                        </div>
                    </div>
                    <div class="col-md-1 col-sm-12 text-end">
                        <button class="btn btn-sm btn-outline-danger remove-row mt-2" type="button">
                            <i class="fa fa-trash"></i>
                        </button>
                    </div>
                </div>
            `;
            
            $("#answer-container").append(html);

            $(`[name="options[${count}][option]"]`).rules("add", {
                required: true,
                messages: {
                    required: "Please enter option"
                },
            });

            count++;
        });

        // Remove the entire answer row
        $(document).on("click", ".remove-row", function () {
            $(this).closest(".answer-row").remove();
        });

        // Display success message if session has 'success'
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

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const accordionBtns = document.querySelectorAll(".accordion");
        accordionBtns.forEach((accordion) => {
            accordion.onclick = function () {
                this.classList.toggle("is-open");
                let content = this.nextElementSibling;
                if (content.style.maxHeight) {
                    content.style.maxHeight = null;
                } else {
                    content.style.maxHeight = content.scrollHeight + "px";
                }
            };
        });

        const tooltipTriggers = document.querySelectorAll(".tooltip-trigger");
        tooltipTriggers.forEach((trigger) => {
            trigger.addEventListener("mouseenter", function (event) {
                let tooltip = this.nextElementSibling;
                tooltip.classList.add("show");
            });

            trigger.addEventListener("mouseleave", function () {
                let tooltip = this.nextElementSibling;
                tooltip.classList.remove("show");
            });
        });
    });
</script>
<script>
    // Function to recalculate total score
    function updateTotalScore() {
        let total = 0;

        // Loop through each score input
        $('.score-field').each(function () {
            const value = parseFloat($(this).val());
            if (!isNaN(value)) {
                total += value;
            }
        });

        // Update the badge
        console.log(total);
        
        $('#total_score').text(total);
    }

    // Recalculate when a score input is changed
    $(document).on('input', '.score-field', function () {
        updateTotalScore();
    });

    // Also call on modal open (optional if values prefill)
    $('#addModal').on('shown.bs.modal', function () {
        updateTotalScore();
    });
</script>
