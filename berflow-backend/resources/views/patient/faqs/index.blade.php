@extends('layouts.portal.master')
@section('title')
    Support FAQs
@endsection
@section('type')
    Patient
@endsection
@section('style')
    <style>
        .fc-event {
            border-radius: 30px !important;
            /* Rounded corners */
            padding: 5px 10px;
            /* Add some padding */
            font-size: 14px;
            /* Adjust font size */
            color: white;
            /* Text color */
            border: none;
            /* Remove borders */
        }

        .material-symbols-outlined {
            font-variation-settings:
                'FILL' 1,
                'wght' 700,
                'GRAD' 0,
                'opsz' 24
        }


        /* Remove default card styles */
        .banner-container {
            position: relative;
            border-radius: 21px;
            overflow: hidden;
            height: 170px;
            /* Default height */
        }

        /* Background image */
        .banner-background {
            object-fit: cover;
            height: 100%;
        }

        /* Text and content styling */
        .banner-content {
            background: transparent;

            height: 100%;
            padding: 30px;
            z-index: 1;
        }

        .banner-content h4 {
            font-size: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
        }

        .custom-btn {
            border: 1px solid #000;
            border-radius: 15px;
            color: white;
            background: transparent linear-gradient(180deg, #25BBE1 0%, #0272BE 100%) 0% 0% no-repeat padding-box;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .banner-container {
                height: 150px;
                /* Adjust height for smaller screens */
            }

            .banner-content h4 {
                font-size: 18px;
                /* Adjust font size for smaller screens */
            }
        }
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div><img src="{{ asset('portal/assets/img/dashboard gray.png') }}" class="mx-1 " /></div>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">/
                Need Help
            </li>
        </ol>
        <h6>Need Help</h6>

    </nav>
@endsection
@section('content')
    <div class="container-fluid py-4">
        <div class="row  ">
            <div class="col-12 me-3 pe-4">
                <div class="banner-container position-relative mb-4">
                    <img src="{{ asset('portal/assets/img/header-img.png') }}" alt="pattern-lines"
                        class="banner-background w-100">
                    <div class="banner-content px-5  mt-2 position-absolute top-0 start-0 w-100 h-70 ">
                        <h4 class="text-white my-4">
                            Frequently Asked Questions
                        </h4>
                    </div>
                </div>
            </div>

        </div>

        <div class="card p-3 row mt-3 mx-2">
            <div class="">
                <div class="col-md-12 gap-2 d-flex flex-wrap justify-content-end">
                    <!-- Search Input -->
                    <div class="col-md-2 col-12 mb-2 mb-md-0">
                        <form method="POST" action="{{ route('patient.faqs.index') }}">
                            @csrf
                            <div class="input-group">
                                <span class="input-group-text text-body"><i class="fas fa-search"
                                        aria-hidden="true"></i></span>
                                <input type="text" name="search" value="{{ request('search') ?? '' }}"
                                    class="form-control" placeholder="Type here...">
                            </div>
                        </form>
                    </div>
                    <!-- Help Button -->
                    <div class="col-md-2 col-12">
                        <button type="button" class="btn custom-btn btn-sm w-100 text-md position-relative"
                            data-bs-toggle="modal" data-bs-target="#import">
                            <img src="{{ asset('portal/assets/img/question mark need help.png') }}"
                                class="position-absolute" style="top: -5px; left: 10px;">
                            HELP
                        </button>
                    </div>
                </div>
                <div>
                    <h6 class="text-center">FAQ’s</h6>
                    <p class="text-sm text-center">Let us help answer the most common questions.</p>
                </div>
                <div class="row">
                    <div class="col-md-12 mx-auto">
                        <div class="accordion" id="accordionRental">
                            @if (count($myFaqs) > 0)
                                @foreach ($myFaqs as $key => $faq)
                                    <div class="accordion-item mb-3 card">
                                        <h5 class="accordion-header" id="heading{{ $faq->id }}">
                                            <button class="accordion-button mb-0 font-weight-bold" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapse{{ $faq->id }}"
                                                aria-expanded="{{ $key === 0 ? 'true' : 'false' }}"
                                                aria-controls="collapse{{ $faq->id }}">
                                                {{ $faq->question }}
                                                <i
                                                    class="collapse-close fa fa-angle-down text-xs pt-1 position-absolute end-0 me-3"></i>
                                                <i
                                                    class="collapse-open fa fa-angle-up text-xs pt-1 position-absolute end-0 me-3"></i>
                                            </button>
                                        </h5>
                                        <div id="collapse{{ $faq->id }}"
                                            class="accordion-collapse collapse {{ $key === 0 ? 'show' : '' }}"
                                            aria-labelledby="heading{{ $faq->id }}" data-bs-parent="#accordionRental">
                                            <div class="accordion-body text-sm opacity-8">
                                                {{ $faq->answer }}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="alert alert-info">No FAQs found.</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <div class="modal" id="import" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sl" role="document">
            <div class="modal-content p-3">
                <div class="modal-header">
                    <h6 class="modal-title" id="ModalLabel">Request Question</h6>
                    <button type="button" class="btn-close text-xxl text-dark" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="questionForm" role="form">
                        @csrf
                        <div class="col-md-12">
                            <label class="form-label mb-0 text-xs font-weight-bold">
                                Question<b class="text-danger text-sm">*</b>
                            </label>
                            <div class="input-group input-group-outline">
                                <textarea class="multisteps-form__textarea form-control" name="question" id="question" rows="5"
                                    placeholder="Enter Question" required></textarea>
                            </div>
                            <div class="invalid-feedback" id="question-error"></div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer mb-0 pb-0">
                    <button type="button" class="btn btn-sm btn-secondary mb-0 me-2" data-bs-dismiss="modal">
                        CANCEL
                    </button>
                    <button type="button" class="btn btn-sm btn-info mb-0" id="submitQuestion">
                        <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                        SUBMIT
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        $(document).ready(function() {


            $('#submitQuestion').click(function(e) {
                e.preventDefault();

                const submitBtn = $(this);
                const spinner = submitBtn.find('.spinner-border');
                const questionText = $('#question').val().trim();

                // Clear previous errors
                $('#question-error').text('');
                $('#question').removeClass('is-invalid');
                $('#question-error').removeClass('d-block');

                // Basic validation
                if (!questionText) {
                    $('#question').addClass('is-invalid');
                    $('#question-error').text('Question is required.');
                    $('#question-error').addClass('d-block');

                    return;
                }

                // Show loading state
                submitBtn.prop('disabled', true);
                spinner.removeClass('d-none');

                // AJAX request
                $.ajax({
                    url: '{{ route('patient.faqs.store') }}',
                    type: 'POST',
                    data: {
                        question: questionText,
                        _token: $('input[name="_token"]').val()
                    },
                    success: function(response) {


                        showNotify(response.message, "success");

                        // Reset form and close modal
                        $('#questionForm')[0].reset();
                        $('#import').modal('hide');

                        // Reload the page
                        window.location.reload();
                    },
                    error: function(xhr) {
                        let errorMessage = 'An error occurred. Please try again.';

                        if (xhr.status === 422) {
                            // Validation errors
                            const errors = xhr.responseJSON.errors;
                            if (errors.question) {
                                $('#question').addClass('is-invalid');
                                $('#question-error').text(errors.question[0]);
                                $('#question-error').addClass('d-block');
                                return;
                            }
                        } else if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }

                        showNotify(errorMessage, "error");
                    },
                    complete: function() {
                        // Hide loading state
                        submitBtn.prop('disabled', false);
                        spinner.addClass('d-none');
                    }
                });
            });

            // Reset form when modal is closed
            $('#import').on('hidden.bs.modal', function() {
                $('#questionForm')[0].reset();
                $('#question').removeClass('is-invalid');
                $('#question-error').text('');
                $('#question-error').removeClass('d-block');
            });
        });
    </script>
@endsection
