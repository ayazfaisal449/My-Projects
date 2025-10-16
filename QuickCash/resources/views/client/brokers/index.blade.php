@extends('layouts.portal.master')
@section('title')
    Brokers
@endsection
@section('type')
    Client
@endsection
@section('style')
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/order-grey-icon.png') }}" alt="Dashboard Icon" />
            </li>
            <li class="breadcrumb-item text-dark ">Broker</li>
        </ol>

    </nav>
@endsection
@section('content')
    <div class="container-fluid py-2">

        <div class="card p-4 ">

            <div class="d-lg-flex">
                <div>
                    <h5 class="mb-0">Brokers</h5>
                </div>

                <div class="ms-auto">
                    <div>

                        <button type="button" class="btn   mb-0 btn-info" data-bs-toggle="modal" class="cursor-pointer"
                            data-bs-target="#createbrokerModal">
                            Connect New Broker
                        </button>

                    </div>

                </div>
            </div>


            <div class="table-responsive h-600">
                <table class="table table-flush h-600" id="products-list">
                    <colgroup>
                        <col style="width: 20%;">
                        <col style="width: 20%;">
                        <col style="width: 30%;">
                        <col style="width: 20%;">
                        <col style="width: 20%;">
                    </colgroup>
                    <thead class="thead-light">
                        <tr>
                            <th class="text-dark opacity-9" style="width: 23.2796% !important;">ID</th>
                            <th class="text-dark opacity-9" style="width: 23.2796% !important;">BROKER CODE</th>
                            <th class="text-dark opacity-9" style="width: 23.2796% !important;">BROKER NAME</th>
                            <th class="text-dark opacity-9" style="width: 23.2796% !important;">STATUS</th>
                            <th class="text-dark opacity-9" style="width: 23.2796% !important;">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($brokers->isEmpty())
                            <tr>
                                <td colspan="5" class="text-center text-muted">No brokers found.</td>
                            </tr>
                        @else
                            @foreach ($brokers as $index => $broker)
                                <tr id="broker-{{ $broker?->id }}">
                                    <td class="text-sm">{{ $index + 1 }}</td>
                                    <td class="text-sm">{{ $broker?->code }}</td>
                                    <td class="text-sm">{{ $broker?->name }}</td>
                                    <td class="text-sm">
                                        <span
                                            class="badge badge-{{ $broker->status == 'approved' ? 'success' : ($broker?->status == 'rejected' ? 'danger' : 'warning') }}">
                                            {{ ucfirst($broker?->status) }}
                                        </span>
                                    </td>
                                    <td class="text-sm">
                                        <button class="btn btn-sm btn-success edit-broker" data-id="{{ $broker?->id }}">
                                            <i class="fa-solid fa-pen"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger delete-broker" data-id="{{ $broker?->id }}">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        @endif


                    </tbody>

                </table>
            </div>
        </div>
    </div>
    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="addContentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="overflow: hidden; border: none">
                <div class="d-flex flex-column align-items-center pt-5 pb-3 px-3">
                    <img src="{{ asset('portal/assets/images/delete.png') }}" alt="" class="w-20" />
                    <b class="mb-0 my-4 text-dark" style="font-size: 22px; text-align: center; font-weight: 600;">
                        Are you sure you want to delete<br /> the <span id="delete_broker_name">Broker</span>?
                    </b>
                </div>
                <div style="background-color: white; width: 100%"
                    class="d-flex justify-content-center pb-3 my-4 align-items-center gap-2">
                    <button class="btn btn-lg btn-outline-danger" style="color: #DF4861;" data-bs-dismiss="modal">
                        No
                    </button>
                    <button class="btn btn-lg bg-info text-white" id="confirm-delete">
                        Yes
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- Create Broker Modal -->
    <div class="modal fade" id="createbrokerModal" tabindex="-1" aria-labelledby="addContentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="overflow: hidden; border: none">
                <div class="modal-header d-flex justify-content-between align-items-center">
                    <h5 class="modal-title" id="addContentModalLabel">Connect New Broker</h5>
                    <img src="{{ asset('portal/assets/images/close-icon.png') }}" data-bs-dismiss="modal"
                        aria-label="Close" style="cursor: pointer" alt="" />
                </div>
                <form id="create-broker-form">
                    @csrf
                    <div class="modal-body">
                        <div class="col-12 col-md-12">
                            <b class="mb-1 text-sm text-dark">Broker Code</b>
                        </div>
                        <div class="col-12 col-md-12">
                            <input type="text" name="code" class="form-control" placeholder="MC123" required />
                        </div>
                        <div class="col-12 mt-3 col-md-12">
                            <b class="mb-1 text-sm text-dark">Broker Name</b>
                        </div>
                        <div class="col-12 col-md-12">
                            <input type="text" name="name" class="form-control" placeholder="Ryan Holland"
                                required />
                        </div>
                    </div>
                    <div class="modal-footer" style="border-top: 0">
                        <button type="submit" class="btn btn-info">
                            Send Request
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Broker Modal -->
    <div class="modal fade" id="editbrokerModal" tabindex="-1" aria-labelledby="editContentModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="overflow: hidden; border: none">
                <div class="modal-header d-flex justify-content-between align-items-center">
                    <h5 class="modal-title" id="editContentModalLabel">Edit Broker</h5>
                    <img src="{{ asset('portal/assets/images/close-icon.png') }}" data-bs-dismiss="modal"
                        aria-label="Close" style="cursor: pointer" alt="" />
                </div>
                <form id="edit-broker-form">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="broker_id" id="edit_broker_id">
                    <div class="modal-body">
                        <div class="col-12 col-md-12">
                            <b class="mb-1 text-sm text-dark">Broker Code</b>
                        </div>
                        <div class="col-12 col-md-12">
                            <input type="text" name="code" id="edit_broker_code" class="form-control" required />
                        </div>
                        <div class="col-12 mt-3 col-md-12">
                            <b class="mb-1 text-sm text-dark">Broker Name</b>
                        </div>
                        <div class="col-12 col-md-12">
                            <input type="text" name="name" id="edit_broker_name" class="form-control" required />
                        </div>
                    </div>
                    <div class="modal-footer" style="border-top: 0">
                        <button type="submit" class="btn btn-info">
                            Update Broker
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        if (document.getElementById('products-list')) {
            const dataTableSearch = new simpleDatatables.DataTable("#products-list", {
                searchable: true,
                fixedHeight: false,
                perPage: 10
            });
        }
        document.addEventListener("DOMContentLoaded", function() {
            var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
            var popoverList = popoverTriggerList.map(function(popoverTriggerEl) {
                return new bootstrap.Popover(popoverTriggerEl);
            });
        });
        if (document.getElementById('datatable-basic')) {
            const dataTableSearch = new simpleDatatables.DataTable("#datatable-basic", {
                searchable: true,
                fixedHeight: true,
                // perPage: ture
            });
        }



        $(document).on("submit", "#create-broker-form", function(e) {
            e.preventDefault();

            // Get form and submit button
            const form = $(this);
            const submitBtn = form.find('button[type="submit"]');
            const originalBtnText = submitBtn.html();

            // Clear previous validation errors
            form.find(".is-invalid").removeClass("is-invalid");
            form.find(".invalid-feedback").remove();

            // Validation rules
            const validationRules = {
                code: {
                    required: true,
                    minLength: 2,
                    message: "Broker code is required and must be at least 2 characters long",
                },
                name: {
                    required: true,
                    minLength: 2,
                    message: "Broker name is required and must be at least 2 characters long",
                },
            };

            // Validate form
            let isValid = true;

            Object.keys(validationRules).forEach(function(fieldName) {
                const field = form.find(`[name="${fieldName}"]`);
                const rules = validationRules[fieldName];
                const value = field.val().trim();

                // Check if field exists
                if (field.length === 0) return;

                // Required validation
                if (rules.required && !value) {
                    showFieldError(field, rules.message);
                    isValid = false;
                    return;
                }

                // Skip other validations if field is empty and not required
                if (!value) return;

                // Email validation
                if (rules.email && !isValidEmail(value)) {
                    showFieldError(field, rules.message);
                    isValid = false;
                    return;
                }

                // Min length validation
                if (rules.minLength && value.length < rules.minLength) {
                    showFieldError(field, rules.message);
                    isValid = false;
                    return;
                }

                // Phone validation (basic)
                if (fieldName === "code" && value.length < 2) {
                    showFieldError(field, "Broker code must be at least 2 characters");
                    isValid = false;
                    return;
                }
            });

            // Stop if validation fails
            if (!isValid) {
                Toaster.show("Please correct the highlighted fields", {
                    type: "warning",
                    title: "<strong>Validation Error</strong>",
                    icon: '<i class="fa fa-exclamation-triangle"></i>',
                    duration: 5000,
                    dismissible: true
                });
                return;
            }

            // Show loader and disable button
            submitBtn.prop("disabled", true);
            submitBtn.html(`<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                Sending Request...`);

            // Submit form
            $.ajax({
                url: '{{ route('client.brokers.store') }}',
                type: "POST",
                data: form.serialize(),
                success: function(response) {
                    $("#createbrokerModal").modal("hide");
                    Toaster.show(response.message || "Broker request sent successfully", {
                        type: "success",
                        title: "<strong>Success!</strong>",
                        icon: '<i class="fa fa-check"></i>',
                        duration: 5000,
                        dismissible: true,
                        onHide: () => {
                            window.location = "{{ route('client.brokers.index') }}";
                        }
                    });


                },
                error: function(xhr) {
                    let errorMessage = "Something went wrong!";

                    if (xhr.responseJSON) {
                        if (xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        } else if (xhr.responseJSON.errors) {
                            // Handle Laravel validation errors
                            const errors = xhr.responseJSON.errors;
                            Object.keys(errors).forEach(function(fieldName) {
                                const field = form.find(`[name="${fieldName}"]`);
                                if (field.length > 0) {
                                    showFieldError(field, errors[fieldName][0]);
                                }
                            });
                            errorMessage = "Please correct the highlighted fields";
                        }
                    }

                    Toaster.show(errorMessage, {
                        type: "danger",
                        title: "<strong>Error!</strong>",
                        icon: '<i class="fa fa-exclamation-triangle"></i>',
                        duration: 5000,
                        dismissible: true
                    });


                },
                complete: function() {
                    // Re-enable button and restore original text
                    submitBtn.prop("disabled", false);
                    submitBtn.html(originalBtnText);
                },
            });
        });

        // Helper function to show field errors
        function showFieldError(field, message) {
            field.addClass("is-invalid");
            field.after(`<div class="invalid-feedback">${message}</div>`);
        }

        // Helper function to validate email
        function isValidEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }

        // Helper function to validate phone
        function isValidPhone(phone) {
            const phoneRegex = /^[\+]?[1-9]?[\d\s\-\(\)]{8,15}$/;
            return phoneRegex.test(phone.replace(/\s/g, ""));
        }

        $(document).on("click", ".edit-broker", function(e) {
            e.preventDefault();
            var brokerId = $(this).data('id');
            $.ajax({
                url: '{{ url('client/brokers') }}/' + brokerId + '/edit',
                type: 'GET',
                success: function(response) {
                    $('#edit_broker_id').val(response.id);
                    $('#edit_broker_code').val(response.code);
                    $('#edit_broker_name').val(response.name);
                    $('#editbrokerModal').modal('show');
                }
            });
        });

        $('#edit-broker-form').submit(function(e) {
            e.preventDefault();

            // Get form and submit button
            const form = $(this);
            const submitBtn = form.find('button[type="submit"]');
            const originalBtnText = submitBtn.html();
            const brokerId = $('#edit_broker_id').val();

            // Check if broker ID exists
            if (!brokerId) {
                Toaster.show('Broker ID is missing. Please try again.', {
                    type: 'danger',
                    title: '<strong>Error!</strong>',
                    icon: '<i class="fa fa-exclamation-triangle"></i>',
                    duration: 5000,
                    dismissible: true
                });


                return;
            }

            // Clear previous validation errors
            form.find('.is-invalid').removeClass('is-invalid');
            form.find('.invalid-feedback').remove();

            // Validation rules
            const validationRules = {
                'code': {
                    required: true,
                    minLength: 2,
                    message: 'Broker code is required and must be at least 2 characters long'
                },
                'name': {
                    required: true,
                    minLength: 2,
                    message: 'Broker name is required and must be at least 2 characters long'
                }
            };

            // Validate form
            let isValid = true;

            Object.keys(validationRules).forEach(function(fieldName) {
                const field = form.find(`[name="${fieldName}"]`);
                const rules = validationRules[fieldName];
                const value = field.val().trim();

                // Check if field exists
                if (field.length === 0) return;

                // Required validation
                if (rules.required && !value) {
                    showFieldError(field, rules.message);
                    isValid = false;
                    return;
                }

                // Skip other validations if field is empty and not required
                if (!value) return;

                // Min length validation
                if (rules.minLength && value.length < rules.minLength) {
                    showFieldError(field, rules.message);
                    isValid = false;
                    return;
                }
            });

            // Stop if validation fails
            if (!isValid) {
                Toaster.show('Please fix the highlighted fields', {
                    type: 'warning',
                    title: '<strong>Validation Error</strong>',
                    icon: '<i class="fa fa-exclamation-triangle"></i>',
                    duration: 5000,
                    dismissible: true
                });
                return;
            }

            // Show loader and disable button
            submitBtn.prop('disabled', true);
            submitBtn.html(`
                        <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                        Updating...
                    `);

            // Submit form
            $.ajax({
                url: '{{ url('client/brokers') }}/' + brokerId,
                type: 'POST',
                data: form.serialize() + '&_method=PUT',

                success: function(response) {
                    $('#editbrokerModal').modal('hide');

                    Toaster.show(response.message || 'Broker updated successfully', {
                        type: 'success',
                        title: '<strong>Success!</strong>',
                        icon: '<i class="fa fa-check"></i>',
                        duration: 5000,
                        dismissible: true,
                        onHide: () => {
                            window.location.reload();
                        }
                    });


                },
                error: function(xhr) {
                    let errorMessage = 'Something went wrong!';

                    if (xhr.responseJSON) {
                        if (xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        } else if (xhr.responseJSON.errors) {
                            // Handle Laravel validation errors
                            const errors = xhr.responseJSON.errors;
                            Object.keys(errors).forEach(function(fieldName) {
                                const field = form.find(`[name="${fieldName}"]`);
                                if (field.length > 0) {
                                    showFieldError(field, errors[fieldName][0]);
                                }
                            });
                            errorMessage = 'Please correct the highlighted fields';
                        }
                    }

                    Toaster.show(errorMessage, {
                        type: 'danger',
                        title: '<strong>Error!</strong>',
                        icon: '<i class="fa fa-exclamation-triangle"></i>',
                        duration: 5000,
                        dismissible: true
                    });


                },
                complete: function() {
                    // Re-enable button and restore original text
                    submitBtn.prop('disabled', false);
                    submitBtn.html(originalBtnText);
                }
            });
        });


        var deleteBrokerId;
        var name;
        var code;
        $('.delete-broker').click(function() {
            deleteBrokerId = $(this).data('id');
            name = $(this).closest('tr').find('td:nth-child(3)').text();
            code = $(this).closest('tr').find('td:nth-child(2)').text();

            $('#delete_broker_name').text(`Broker "${name} ${code}"`);
            $('#confirmModal').modal('show');
        });
        $('#confirm-delete').click(function() {
            $.ajax({
                url: '{{ url('client/brokers') }}/' + deleteBrokerId,
                type: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                beforeSend: function() {
                    $('#confirm-delete').prop('disabled', true).html(
                        '<i class="fas fa-spinner fa-spin"></i> Deleting...');
                },
                success: function(response) {
                    $('#confirmModal').modal('hide');



                    Toaster.show(response.message, {
                        type: 'success',
                        title: '<strong>Deleted!</strong>',
                        icon: '<i class="fa fa-check"></i>',
                        duration: 5000,
                        dismissible: true,
                        onHide: () => {
                            window.location.reload();
                        }
                    });

                    $('#broker-' + deleteBrokerId).remove();
                },
                error: function(xhr) {
                    $('#confirm-delete').prop('disabled', false).text('Yes');
                    Toaster.show(xhr.responseJSON.message || 'Something went wrong!', {
                        type: 'danger',
                        title: '<strong>Error!</strong>',
                        icon: '<i class="fa fa-exclamation-triangle"></i>',
                        duration: 5000,
                        dismissible: true
                    });

                },
                complete: function() {
                    $('#confirm-delete').prop('disabled', false).text('Yes');
                }
            });
        });
    </script>
@endsection
