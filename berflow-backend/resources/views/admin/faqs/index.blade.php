@extends('layouts.portal.master')
@section('title')
    FAQS
@endsection
@section('type')
    Super Admin
@endsection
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
<style>
    /* Improve badge visibility & alignment */
    .badge-notification {
        position: absolute;
        top: -8px;
        /* Adjust to move up/down */
        right: -8px;
        /* Adjust to move left/right */
        font-size: 0.7rem;
        padding: 0.25em 0.5em;
        border-radius: 10px;
        background: #ff4d4f;
        /* Bright red */
        color: white;
        border: 2px solid white;
        /* White border for contrast */
        min-width: 20px;
        /* Ensures circular shape even for "1" */
        text-align: center;
        box-shadow: 0 0 0 1px rgba(0, 0, 0, 0.1);
        /* Optional: subtle shadow */
    }


    .btn-with-badge {
        position: relative;
        /* Required for absolute positioning of the badge */
        display: inline-flex;
        align-items: center;
        padding-right: 20px;
        /* Extra space to prevent text overlap */
    }
</style>
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div><img src="{{ asset('portal/assets/img/dashboard gray.png') }}" class="mx-1 " /></div>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">/
                Dashboard
            </li>
        </ol>
        <h6>Frequently Asked Questions</h6>

    </nav>
@endsection
@section('content')
    <div class="container-fluid py-3">
        <div class="row  ">
            <div class="col-md-12 me-3 pe-4">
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

        <div class="card p-3 row  mx-2">
            <div class="d-lg-flex">
                <div class="col-md-2">
                    <button type="button" class="btn btn-info btn-sm   " data-bs-toggle="modal" data-bs-target="#addfaq">
                        Add Question</button>
                </div>
                <div class="ms-auto d-flex gap-2">

                    <div class="col-md-6">
                        <form id="searchForm" method="GET" action="{{ route('admin.faqs.index') }}">
                            @csrf
                            <div class="input-group">
                                <span class="input-group-text text-body"><i class="fas fa-search"
                                        aria-hidden="true"></i></span>
                                <input type="text" name="search" value="{{ request('search') ?? '' }}"
                                    class="form-control" placeholder="Type here...">

                            </div>
                        </form>
                    </div>

                    <div class="col-md-6">
                        <a href="{{ route('admin.faqs.view') }}">
                            <button type="button" class="btn btn-outline-info btn-sm btn-with-badge">
                                NEW REQUEST QUESTION
                                @if ($countOtherFaqs > 0)
                                    <span class="badge-notification">{{ $countOtherFaqs }}</span>
                                @endif
                            </button>
                        </a>

                    </div>
                </div>
            </div>
            <div class="">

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
    <div class="modal" id="addfaq" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sl" role="document">
            <div class="modal-content p-3">
                <div class="modal-header">
                    <h6 class="modal-title" id="ModalLabel">Add Question</h6>
                    <button type="button" class="btn-close text-xxl text-dark" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="faqForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <label class="form-label mb-0 text-xs font-weight-bold">Question</label>
                        <div class="input-group input-group-outline mb-1">
                            <input type="text" name="question" class="form-control" placeholder="Enter Question">
                        </div>
                        <div id="question-error" class="text-danger text-xs mb-2"></div>

                        <div class="col-md-12">
                            <label class="form-label mb-0 text-xs font-weight-bold">Response<b
                                    class="text-danger text-sm">*</b></label>
                            <div class="input-group input-group-outline">
                                <textarea name="response" class="multisteps-form__textarea form-control" rows="5" placeholder="Enter Response"></textarea>
                            </div>
                            <div id="response-error" class="text-danger text-xs mb-2"></div>
                        </div>
                    </div>
                    <div class="modal-footer mb-0 pb-0">
                        <button type="submit" class="btn btn-sm btn-info mb-0">Add</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal " id="import" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog  modal-dialog-centered  modal-sl " role="document">
            <div class="modal-content p-3">
                <div class="modal-header">
                    <h6 class="modal-title" id="ModalLabel">Request Question</h6>
                    <button type="button" class="btn-close text-xxl  text-dark" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form role="form" action='#' method="post">

                        <div class="col-md-12 ">
                            <label class="form-label  mb-0 text-xs font-weight-bold">Question<b
                                    class="text-danger text-sm">*</b></label>
                            <div class="input-group input-group-outline">
                                <textarea class="multisteps-form__textarea form-control" rows="5" placeholder="Enter Question"></textarea>
                            </div>
                        </div>


                    </form>
                </div>
                <div class="modal-footer mb-0 pb-0">
                    <button type="button" class="btn btn-sm btn-info mb-0 " data-bs-dismiss="modal"
                        aria-label="Close">SUBMIT</button>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        if (document.getElementById("calendar")) {


            var calendar = new FullCalendar.Calendar(document.getElementById("calendar"), {
                contentHeight: 'auto',
                initialView: "dayGridMonth",
                headerToolbar: {
                    start: '',
                    center: 'title',
                    end: 'timeGridDay timeGridWeek dayGridMonth'
                },
                selectable: true,
                editable: true,
                initialDate: '2020-12-01',
                events: [

                    {
                        title: 'Call with Dave',
                        start: '2020-11-18',
                        end: '2020-11-18',
                        time: '9 am - 9 pm',
                        className: 'bg-gradient-danger'
                    },
                    {
                        title: 'All day conference',
                        start: '2020-11-29',
                        end: '2020-11-29',
                        time: '9 am - 9 pm',
                        className: 'bg-gradient-success '
                    },

                    {
                        title: 'Meeting with Mary',
                        start: '2020-12-01',
                        end: '2020-12-01',
                        time: '9 am - 9 pm',
                        className: 'bg-gradient-info'
                    },

                    {
                        title: 'Winter Hackaton',
                        start: '2020-12-03',
                        end: '2020-12-03',
                        time: '9 am - 9 pm',
                        className: 'bg-gradient-danger'
                    },

                    {
                        title: 'Digital event',
                        start: '2020-12-07',
                        end: '2020-12-09',
                        time: '9 am - 9 pm',
                        className: 'bg-gradient-warning'
                    },

                    {
                        title: 'Marketing event',
                        start: '2020-12-10',
                        time: '9 am - 9 pm',
                        end: '2020-12-10',
                        className: 'bg-primary'
                    },



                    {
                        title: 'Black Friday',
                        start: '2020-12-23',
                        end: '2020-12-23',
                        time: '9 am - 9 pm',
                        className: 'bg-gradient-info'
                    },

                    {
                        title: 'Cyber Week',
                        start: '2020-12-02',
                        end: '2020-12-02',
                        time: '9 am - 9 pm',
                        className: 'bg-gradient-warning'
                    },

                ],
                eventContent: function(arg) {
                    return {
                        html: `
     <small class="d-flex justify-content-between p-1">   <b>${arg.event.title}</b>${arg.event.extendedProps.time}</small>

    `
                    };
                },
                eventClick: function(info) {
                    // Get event details
                    const event = info.event;
                    const description = event.extendedProps.description || 'No description available';

                    // Update popup content
                    document.getElementById('popup-title').innerText = event.title;
                    document.getElementById('popup-description').innerText = description;

                    // Display popup
                    const popup = document.getElementById('event-popup');
                    popup.style.display = 'block';
                    popup.style.top = `${info.jsEvent.pageY}px`;
                    popup.style.left = `${info.jsEvent.pageX}px`;
                },

                views: {
                    month: {
                        titleFormat: {
                            month: "long",
                            year: "numeric"
                        }
                    },
                    agendaWeek: {
                        titleFormat: {
                            month: "long",
                            year: "numeric",
                            day: "numeric"
                        }
                    },
                    agendaDay: {
                        titleFormat: {
                            month: "short",
                            year: "numeric",
                            day: "numeric"
                        }
                    }
                },
            });


            calendar.render();

            function closePopup() {
                document.getElementById('event-popup').style.display = 'none';
            }


        }
        $(document).ready(function() {
            $('#faqForm').on('submit', function(e) {
                e.preventDefault();

                // Clear previous errors
                $('.text-danger').text('');

                $.ajax({
                    url: "{{ route('admin.faqs.store') }}",
                    type: "POST",
                    data: $(this).serialize(),
                    dataType: "json",
                    success: function(response) {
                        if (response.status === 'success') {

                            showNotify(response.message, 'success');
                            $('#addfaq').modal('hide');
                            $('#faqForm')[0].reset();
                            window.location.reload();
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            // Validation errors
                            var errors = xhr.responseJSON.errors;

                            // Display errors under each field
                            if (errors.question) {
                                $('#question-error').text(errors.question[0]);
                            }
                            if (errors.response) {
                                $('#response-error').text(errors.response[0]);
                            }
                        } else {
                            // Other errors
                            showNotify('An error occurred. Please try again.', 'error');
                        }
                    }
                });
            });

            // Clear errors when modal is closed
            $('#addfaq').on('hidden.bs.modal', function() {
                $('.text-danger').text('');
            });
        });
    </script>
@endsection
