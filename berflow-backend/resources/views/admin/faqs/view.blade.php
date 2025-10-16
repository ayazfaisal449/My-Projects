@extends('layouts.portal.master')
@section('title')
    FAQs View
@endsection
@section('type')
    Super Admin
@endsection
@section('style')
    <style>
        .table-responsive {
            overflow-x: auto;
        }

        .table td,
        .table th {
            white-space: nowrap;
            max-width: 250px;
            overflow: hidden;

            text-overflow: ellipsis;

        }

        /* Optional: For question and response columns */
        .table td:nth-child(2),
        .table td:nth-child(3) {
            max-width: 300px;
            /* Set a max width for the question and response columns */
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Force breaking of long unbroken strings */
        .text-break-all {
            word-break: break-all;
            overflow-wrap: anywhere;
        }

        /* Optional: Add horizontal scroll for code-like content */
        .preformatted-wrap {
            white-space: pre-wrap;
            font-family: monospace;
        }

        /* Modal content scrolling */
        .modal-body {
            max-height: 70vh;
            overflow-y: auto;
        }
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div><img src="{{ asset('portal/assets/img/dashboard gray.png') }}" class="mx-1 " /></div>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">/
                Dashboard
            </li>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">
                FAQ
            </li>
        </ol>
        <h6>Frequently Asked Questions</h6>

    </nav>
@endsection
@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <!-- Card header -->
                    <div class="card-header mb-0 pb-0 ">
                        <div class="d-lg-flex">
                            <div>
                                <h5 class="mb-0">Request Questions</h5>

                            </div>

                        </div>
                    </div>
                    <div class="card-body my-0 py-0">
                        <div class="table-responsive">
                            <table class="table table-flush" id="products-list">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-dark opacity-9">S.No</th>
                                        <th class="text-dark opacity-9">QUESTION</th>
                                        <th class="text-dark opacity-9">RESPONSE</th>
                                        <th class="text-dark opacity-9">STATUS</th>
                                        <th class="text-dark opacity-9">ACTION</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($otherFaqs->count() > 0)
                                        @foreach ($otherFaqs as $index => $faq)
                                            <tr>
                                                <td>
                                                    <h6 class=" my-auto text-info text-decoration-underline">
                                                        {{ $index + 1 }}</h6>
                                                </td>
                                                <td>
                                                    <h6 class="text-dark text-secondary mb-0">
                                                        {{ $faq->question }}</h6>
                                                </td>
                                                <td class="text-sm"> {{ $faq->answer }}</td>
                                                <td>
                                                    @php
                                                        $statusColors = [
                                                            'Responded' => 'success',
                                                            'Response Pending' => 'warning',
                                                            'Active' => 'primary',
                                                            'In-active' => 'danger',
                                                        ];
                                                        $color = $statusColors[$faq->status] ?? 'secondary';
                                                    @endphp
                                                    <span
                                                        class="badge badge-{{ $color }} badge-lg">{{ $faq->status }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <a href="#" data-bs-toggle="modal"
                                                        data-bs-target="#{{ $faq->status == 'Responded' ? 'questionview' : 'import' }}"
                                                        data-faq-id="{{ encrypt_id($faq->id) }}"
                                                        data-no="{{ $index + 1 }}" data-faq-status="{{ $faq->status }}"
                                                        data-faq-question="{{ $faq->question }}"
                                                        data-faq-response="{{ $faq->answer ?? '' }}" class="faq-action">


                                                        <i class="fas fa-eye text-primary text-lg"
                                                            title="View Response"></i>

                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="5" class="text-center">No Data Found</td>
                                        </tr>
                                    @endif

                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <div class="modal fade" id="import" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sl" role="document">
            <div class="modal-content p-3">
                <div class="modal-header">
                    <h5 class="modal-title">Add Response</h5>
                    <button type="button" class="btn-close text-dark" data-bs-dismiss="modal"></button>
                </div>
                <form id="responseForm" method="POST">
                    @csrf
                    <input type="hidden" name="faq_id" id="importFaqId">

                    <div class="modal-body">
                        <div class="border-radius-lg p-2 bg-light" id="importQuestionText"></div>

                        <div class="col-12 mt-3">
                            <label class="form-label mb-0 font-weight-bold">
                                Response <sup class="text-danger text-sm">*</sup>
                            </label>
                            <div class="input-group input-group-outline">
                                <textarea name="response" class="multisteps-form__textarea form-control" rows="5" placeholder="Enter Response"
                                    required></textarea>
                            </div>
                            <div id="responseError" class="invalid-feedback text-danger text-xs"></div>
                        </div>
                    </div>

                    <div class="modal-footer mt-3">
                        <button type="submit" class="btn btn-sm btn-info" id="submitBtn">
                            <span class="submit-text">Submit</span>
                            <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="questionview" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content p-3">
                <div class="modal-header">
                    <h5 class="modal-title">S.No: <span id="modalFaqId"></span></h5>
                    <button type="button" class="btn-close text-dark" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label text-sm mb-2 font-weight-bold">Question</label>
                        <div class="border-radius-lg p-3 bg-light text-break overflow-auto" id="modalQuestion"
                            style="word-break: break-all;"></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-sm mb-2 font-weight-bold">Response</label>
                        <div class="border-radius-lg p-3 bg-white text-break overflow-auto" id="modalResponse"
                            style="word-break: break-all; min-height: 100px;"></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-sm mb-2 font-weight-bold">Status</label>
                        <div id="modalStatus"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection
@section('script')
    <script>
        document.getElementById('questionview').addEventListener('show.bs.modal', function(event) {
            // Get the triggering element
            const trigger = event.relatedTarget;

            // Extract data attributes
            const faqId = trigger.getAttribute('data-no');
            const status = trigger.getAttribute('data-faq-status');
            const question = trigger.getAttribute('data-faq-question');
            const response = trigger.getAttribute('data-faq-response');

            // Update modal content
            document.getElementById('modalFaqId').textContent = faqId;
            document.getElementById('modalQuestion').textContent = question;
            document.getElementById('modalResponse').textContent = response || 'No response yet';

            // Update status badge
            const statusElement = document.getElementById('modalStatus');
            statusElement.innerHTML = '';

            const badge = document.createElement('span');
            badge.className = `badge badge-lg ${
        status === 'Responded' ? 'badge-success' : 'badge-warning'
    }`;
            badge.textContent = status;
            statusElement.appendChild(badge);
        });

        document.getElementById('import').addEventListener('show.bs.modal', function(event) {
            const trigger = event.relatedTarget;
            const faqId = trigger.getAttribute('data-faq-id');
            const question = trigger.getAttribute('data-faq-question');

            document.getElementById('importQuestionText').textContent = question;
            document.getElementById('importFaqId').value = faqId;
        });

        // Handle form submission with validation
        document.getElementById('responseForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const form = this;
            const submitBtn = document.getElementById('submitBtn');
            const submitText = submitBtn.querySelector('.submit-text');
            const spinner = submitBtn.querySelector('.spinner-border');


            // Reset errors
            document.getElementById('responseError').textContent = '';
            form.querySelector('textarea').classList.remove('is-invalid');

            // Show loading state
            submitText.textContent = 'Processing...';
            spinner.classList.remove('d-none');
            submitBtn.disabled = true;

            try {
                const response = await fetch("{{ route('admin.faqs.store-response') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: new FormData(form)
                });

                const data = await response.json();

                if (!response.ok) throw data;

                if (data.success) {
                    // Close modal and refresh page
                    bootstrap.Modal.getInstance(document.getElementById('import')).hide();
                    window.location.reload();
                }
            } catch (error) {
                // Handle validation errors
                if (error.errors) {
                    if (error.errors.response) {
                        const textarea = form.querySelector('textarea');
                        textarea.classList.add('is-invalid');
                        document.getElementById('responseError').textContent = error.errors.response[0];
                    }
                } else {
                    showNotify('An error occurred. Please try again.', 'error');
                    console.error('Error:', error);
                }
            } finally {
                // Reset button state
                submitText.textContent = 'Submit';
                spinner.classList.add('d-none');
                submitBtn.disabled = false;
            }
        });
    </script>
@endsection
