@extends('layouts.portal.master')
@section('title')
    EOB
@endsection
@section('type')
    Doctor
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

        /* Additional styles for functionality */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .file-info {
            margin-top: 10px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 5px;
            font-size: 14px;
        }
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div><img src="{{ asset('portal/assets/img/Billing gray.png') }}" class="mx-1 " /></div>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">
                EOBs
            </li>
        </ol>
        <h6>/ EOBs</h6>
    </nav>
@endsection
@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <!-- Card header -->
                    <div class="card-header pb-0 mb-0">
                        <div class="d-lg-flex">
                            <div>
                                <h5 class="mb-0">EOBs</h5>
                            </div>
                            <div class="ms-auto my-auto mt-lg-0 mt-4">
                                <div class="ms-auto my-auto">
                                    <a href="#" class="btn btn-info " data-bs-toggle="modal"
                                        data-bs-target="#addimport"> ADD NEW</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body px-0 pb-0 my-0 py-0">
                        <div class="table-responsive">
                            <table class="table table-flush" id="products-list">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-dark opacity-9">PATIENT NAME</th>
                                        <th class="text-dark opacity-9">EOB</th>
                                        <th class="text-dark opacity-9">DATE</th>
                                        <th class="text-dark opacity-9">ACTIONS</th>
                                    </tr>
                                </thead>
                                <tbody id="eobsTableBody">
                                    @foreach ($eobs as $eob)
                                        <tr data-eob-id="{{ $eob->id }}">
                                            <td>
                                                <div class="d-flex  py-1">
                                                    <div>
                                                        <img src="{{ $eob->patient?->user?->getUserPic() ?? asset('portal/assets/img/team-3.jpg') }}"
                                                            class="avatar border-radius-lg me-3 avatar-sm" alt="image">
                                                    </div>
                                                    <div class="d-flex flex-column justify-content-center">
                                                        <h6 class=" mb-0">{{ $eob->patient_name }}</h6>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-sm">
                                                <h6 class="text-info text-decoration-underline" style="cursor: pointer;"
                                                    onclick="downloadEob('{{ encrypt_id($eob->id) }}')">
                                                    {{ $eob->eob_file_name }}
                                                </h6>
                                            </td>
                                            <td class="text-sm">{{ $eob->formatted_eob_date }}</td>
                                            <td class="text-sm">
                                                <button class="btn btn-sm btn-outline-primary me-1"
                                                    onclick="viewEob('{{ encrypt_id($eob->id) }}')" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-warning me-1"
                                                    onclick="editEob('{{ encrypt_id($eob->id) }}')" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-danger"
                                                    onclick="deleteEob('{{ encrypt_id($eob->id) }}')" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>


                    </div>
                </div>
            </div>
        </div>

        <!-- Add/Edit Modal -->
        <div class="modal fade" id="addimport" tabindex="-1" role="dialog" aria-labelledby="modal-default"
            aria-hidden="true">
            <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title" id="modal-title-default">Add New EOB</h6>
                        <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <form id="eobForm" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" id="eobId" name="eob_id">
                        <input type="hidden" id="formMethod" name="_method" value="POST">

                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label  mb-0 text-xs font-weight-bold">Patient Name<sup
                                            class="text-danger text-sm">*</sup></label>
                                    <select class="form-control" name="patient_id" id="choices-sizes2" required>
                                        <option value="">Select Patient</option>
                                        @foreach ($patients as $patient)
                                            <option value="{{ $patient->patient?->id }}">{{ $patient->first_name }}
                                                {{ $patient->last_name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label class="form-label  mb-0 text-xs font-weight-bold">EOB Date<sup
                                            class="text-danger text-sm">*</sup></label>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="date" max="{{ date('Y-m-d') }}" class="form-control"
                                            name="eob_date" id="eobDate" required>
                                    </div>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="col-md-12 ">
                                    <label class="form-label  mb-0 text-xs font-weight-bold">Attachment<sup
                                            class="text-danger text-sm">*</sup></label>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="file" class="form-control" name="eob_file" id="eobFile"
                                            accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                    </div>
                                    <div class="invalid-feedback"></div>
                                    <div id="fileInfo" class="file-info d-none"></div>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label  mb-0 text-xs font-weight-bold">Description</label>
                                    <div class="input-group input-group-outline mb-3">
                                        <textarea class="form-control" name="description" id="description" rows="3"
                                            placeholder="Optional description..."></textarea>
                                    </div>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-info  ml-auto" id="submitBtn">
                                <span class="spinner-border spinner-border-sm d-none me-2" role="status"></span>
                                ADD
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- View Modal -->
        <div class="modal fade" id="viewModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title">EOB Details</h6>
                        <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body" id="eobDetails">
                        <!-- EOB details will be loaded here -->
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="spinner-border text-light" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            if (document.getElementById('choices-sizes2')) {
                choicesInstance = new Choices('#choices-sizes2', {
                    searchEnabled: true,
                });
            }
            // File input change handler
            $('#eobFile').on('change', function() {
                const file = this.files[0];
                const fileInfo = $('#fileInfo');

                if (file) {
                    const fileSize = (file.size / 1024 / 1024).toFixed(2);
                    fileInfo.removeClass('d-none').html(`
                <i class="fas fa-file"></i>
                <strong>${file.name}</strong> (${fileSize} MB)
            `);
                } else {
                    fileInfo.addClass('d-none').empty();
                }
            });

            // Form submission
            $('#eobForm').on('submit', function(e) {
                e.preventDefault();

                const formData = new FormData(this);
                const isEdit = $('#eobId').val() !== '';
                const url = isEdit ? `/doctor/billing/eobs/${$('#eobId').val()}` :
                    '/doctor/billing/eobs';

                if (isEdit) {
                    formData.append('_method', 'PUT');
                }

                showLoading(true);
                clearErrors();

                $.ajax({
                    url: url,
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        showLoading(false);
                        if (response.success) {
                            showAlert('success', response.message);
                            $('#addimport').modal('hide');
                            location.reload();
                        } else {
                            showAlert('error', response.message);
                        }
                    },
                    error: function(xhr) {
                        showLoading(false);
                        if (xhr.status === 422) {
                            showValidationErrors(xhr.responseJSON.errors);
                        } else {
                            showAlert('error', 'An error occurred. Please try again.');
                        }
                    }
                });
            });

            // Reset modal on close
            $('#addimport').on('hidden.bs.modal', function() {
                resetForm();
            });
        });

        // Show/hide loading
        function showLoading(show) {
            const overlay = $('#loadingOverlay');
            const spinner = $('#submitBtn .spinner-border');

            if (show) {
                overlay.css('display', 'flex');
                spinner.removeClass('d-none');
                $('#submitBtn').prop('disabled', true);
            } else {
                overlay.hide();
                spinner.addClass('d-none');
                $('#submitBtn').prop('disabled', false);
            }
        }

        // Show alerts
        function showAlert(type, message) {
            showNotify(message, type);

        }

        // Show validation errors
        function showValidationErrors(errors) {
            $.each(errors, function(field, messages) {
                const input = $(`[name="${field}"]`);
                input.addClass('is-invalid');
                input.next('.invalid-feedback').text(messages[0]);
            });
        }

        // Clear errors
        function clearErrors() {
            $('.is-invalid').removeClass('is-invalid');
            $('.invalid-feedback').text('');
        }

        // Reset form
        function resetForm() {
            $('#eobForm')[0].reset();
            $('#eobId').val('');
            $('#formMethod').val('POST');
            $('#modal-title-default').text('Add New EOB');
            $('#submitBtn').text('ADD');
            $('#fileInfo').addClass('d-none').empty();
            clearErrors();
        }

        // Edit EOB
        function editEob(id) {
            showLoading(true);

            $.ajax({
                url: `/doctor/billing/eobs/${id}`,
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function(response) {
                    showLoading(false);
                    if (response.success) {
                        const eob = response.data;
                        // enc
                        $('#eobId').val(id);
                        $('#formMethod').val('PUT');
                        if (element) {
                            example.setChoiceByValue(eob.patient_id.toString());
                        }
                        if (choicesInstance) {
                            choicesInstance.setChoiceByValue(eob.patient_id.toString());
                        }
                        if ($('#eobDate').length) {
                            $('#eobDate').val(eob.eob_date.split('T')[0]);
                        }
                        $('#description').val(eob.description);

                        $('#modal-title-default').text('Edit EOB');
                        $('#submitBtn').text('UPDATE');

                        $('#fileInfo').removeClass('d-none').html(`
                    <i class="fas fa-file"></i>
                    Current: <strong>${eob.eob_file_name}</strong>
                    <br><small class="text-muted">Leave empty to keep current file</small>
                `);

                        $('#addimport').modal('show');
                    }
                },
                error: function(xhr) {
                    showLoading(false);
                    showAlert('error', 'Error loading EOB data');
                }
            });
        }

        // View EOB
        function viewEob(id) {
            showLoading(true);

            $.ajax({
                url: `/doctor/billing/eobs/${id}`,
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function(response) {
                    showLoading(false);
                    if (response.success) {
                        const eob = response.data;
                        const detailsHtml = `
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Patient:</strong> ${eob.patient_name}</p>
                            <p><strong>File:</strong> ${eob.eob_file_name}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Date:</strong> ${eob.formatted_eob_date}</p>
                            <p><strong>Size:</strong> ${eob.formatted_file_size}</p>
                        </div>
                        <div class="col-md-12 mt-3">
                            <p><strong>Description:</strong></p>
                            <p>${eob.description || 'No description provided'}</p>
                        </div>
                    </div>
                `;

                        $('#eobDetails').html(detailsHtml);
                        $('#viewModal').modal('show');
                    }
                },
                error: function(xhr) {
                    showLoading(false);
                    showAlert('error', 'Error loading EOB details');
                }
            });
        }

        // Download EOB
        function downloadEob(id) {
            window.open(`/doctor/billing/eobs/${id}/download`, '_blank');
        }

        // Delete EOB
        function deleteEob(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    showLoading(true);

                    $.ajax({
                        url: `/doctor/billing/eobs/${id}`,
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            showLoading(false);
                            if (response.success) {
                                Swal.fire(
                                    'Deleted!',
                                    response.message,
                                    'success'
                                );
                                $(`tr[data-eob-id="${id}"]`).fadeOut(300, function() {

                                    $(this).remove();
                                });
                            } else {
                                Swal.fire(
                                    'Error!',
                                    response.message,
                                    'error'
                                );
                            }
                        },
                        error: function(xhr) {
                            showLoading(false);
                            Swal.fire(
                                'Error!',
                                xhr.responseJSON?.message || 'Failed to delete EOB',
                                'error'
                            );
                        }
                    });
                }
            });
        }
    </script>
@endsection
