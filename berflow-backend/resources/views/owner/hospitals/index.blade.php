@extends('layouts.portal.master')
@section('title')
    Affiliated Hospitals
@endsection
@section('type')
    Owner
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
            height: 150px;
            /* Default height */
        }

        .bg-info {
            background-color: #140f4b !important;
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

        .custom-background {
            background-image: url("{{ asset('portal/assets/img/header-img.png') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            width: 100%;
            height: 150px;
            border-radius: 16px;
        }

        @media (max-width: 768px) {
            .custom-background {
                height: 400px;
            }
        }
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div><img src="{{ asset('portal/assets/img/hospital-grey-com.png') }}" class="mx-1 " /></div>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">/
                Affiliated Hospitals
            </li>
        </ol>
        <h6>Affiliated Hospitals</h6>

    </nav>
@endsection
@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header pb-0 pb-0">
                        <div class="row align-items-center">
                            <!-- Left Section -->
                            <div class="col-md-6  ">
                                <h5 class="mb-0">Affiliated Hospitals</h5>
                            </div>

                            <!-- Right Section -->
                            <div class="col-md-4 ms-auto">
                                <div class="d-flex gap-2 justify-content-end ">
                                    <!-- Dropdown -->
                                    {{-- <div class="flex-grow-1 flex-md-shrink-0">
                                        <div class="input-group">
                                            <span class="input-group-text text-body"><i class="fas fa-search"
                                                    aria-hidden="true"></i></span>
                                            <input type="text" class="form-control" placeholder="Type here...">
                                        </div>
                                    </div> --}}

                                    <!-- Button -->
                                    <div class="flex-shrink-0">
                                        <a href="#" class="btn btn-info " data-bs-toggle="modal"
                                            data-bs-target="#addimport"> ADD NEW</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="card-header pb-0 pb-0">
                                                                                                                                                                                                                                                                                                                            <div class="d-lg-flex">
                                                                                                                                                                                                                                                                                                                                <div>
                                                                                                                                                                                                                                                                                                                                    <h5 class="mb-0">Affiliated Hospitals </h5>
                                                                                                                                                                                                                                                                                                                                </div>
                                                                                                                                                                                                                                                                                                                                <div class="ms-auto my-auto d-flex gap-1">
                                                                                                                                                                                                                                                                                                                                    <div>
                                                                                                                                                                                                                                                                                                                                        <div class="input-group">
                                                                                                                                                                                                                                                                                                                                            <span class="input-group-text text-body"><i class="fas fa-search"
                                                                                                                                                                                                                                                                                                                                                    aria-hidden="true"></i></span>
                                                                                                                                                                                                                                                                                                                                            <input type="text" class="form-control" placeholder="Type here...">
                                                                                                                                                                                                                                                                                                                                        </div>
                                                                                                                                                                                                                                                                                                                                    </div>
                                                                                                                                                                                                                                                                                                                                    <div>
                                                                                                                                                                                                                                                                                                                                        <a href="#" class="btn btn-info " data-bs-toggle="modal"
                                                                                                                                                                                                                                                                                                                                            data-bs-target="#addimport"> ADD NEW</a>
                                                                                                                                                                                                                                                                                                                                    </div>
                                                                                                                                                                                                                                                                                                                                </div>

                                                                                                                                                                                                                                                                                                                            </div>
                                                                                                                                                                                                                                                                                                                        </div> -->
                    <div class="table-responsive">
                        <table class="table table-flush" id="products-list">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-dark opacity-9">ID</th>
                                    <th class="text-dark opacity-9">HOSPITAL NAME</th>
                                    <th class="text-dark opacity-9">EMAIL</th>
                                    <th class="text-dark opacity-9">LOCATION</th>
                                    <th class="text-dark opacity-9">MANAGED BY</th>
                                    <th class="text-dark opacity-9">STATUS</th>
                                    <th class="text-dark opacity-9">ACTION</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($hospitals as $index => $hospital)
                                    <tr>
                                        <td class="text-sm">
                                            <h6>{{ $index + 1 }}</h6>
                                        </td>

                                        <td>
                                            <div class="d-flex py-1">
                                                <div>

                                                </div>
                                                <div class="d-flex flex-column justify-content-center">
                                                    <h6 class="text-dark text-secondary mb-0">{{ $hospital['name'] }}</h6>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="text-sm">
                                            {{ $hospital['email'] }}
                                        </td>

                                        <td class="text-sm">
                                            {{ $hospital['street_address'] }}
                                        </td>

                                        <td>
                                            <div class="d-flex py-1">
                                                <div>
                                                    <img src="{{ $hospital['owner_pic'] }}"
                                                        class="avatar border-radius-lg me-3 avatar-sm" alt="image">
                                                </div>
                                                <div class="d-flex flex-column justify-content-center">
                                                    <h6 class="text-dark text-secondary mb-0">{{ $hospital['managed_by'] }}
                                                    </h6>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="text-sm">
                                            <select id="statusDropdown_{{ $index }}"
                                                style="padding: 5px 10px; border: 2px solid rgb(156 238 186); background-color: rgb(156, 238, 186); color: rgb(17, 162, 70); font-size: 16px; border-radius: 5px; cursor: pointer;">
                                                <option value="pending"
                                                    {{ $hospital['status'] === 'Active' ? 'selected' : '' }}>Active
                                                </option>
                                                <option value="approved"
                                                    {{ $hospital['status'] === 'In-Active' ? 'selected' : '' }}>InActive
                                                </option>
                                            </select>
                                        </td>

                                        <td>
                                            <a href="{{ route('owner.hospitals.view', $hospital['id']) }}">
                                                <img src="{{ asset('portal/assets/img/view.png') }}" />
                                            </a>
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
    <div class="modal fade" id="addimport" tabindex="-1" role="dialog" aria-labelledby="modal-default" aria-hidden="true">
        <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
            <div class="modal-content">
                <form id="createHospitalForm" class="ajax-form" action="{{ route('owner.hospitals.store') }}"
                    method="POST" novalidate>
                    @csrf
                    <div class="modal-header">
                        <h6 class="modal-title" id="modal-title-default">Add New Hospital</h6>
                        <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="col-md-12">
                            <label class="form-label mb-0 text-xs font-weight-bold">Hospital Name<sup
                                    class="text-danger text-sm">*</sup></label>
                            <div class="input-group input-group-outline mb-3">
                                <input type="text" name="name" class="form-control" placeholder="Enter Hospital Name"
                                    required>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label mb-0 text-xs font-weight-bold">Location<sup
                                    class="text-danger text-sm">*</sup></label>
                            <div class="input-group input-group-outline mb-3">
                                <input type="text" name="street_address" class="form-control"
                                    placeholder="Enter Location" required>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label mb-0 text-xs font-weight-bold">Managed By<sup
                                    class="text-danger text-sm">*</sup></label>
                            <div class="input-group input-group-outline mb-3">
                                <input type="text" name="managed_by" class="form-control" placeholder="Managed By"
                                    required>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label mb-0 text-xs font-weight-bold">Hospital Email<sup
                                    class="text-danger text-sm">*</sup></label>
                            <div class="input-group input-group-outline mb-3">
                                <input type="email" name="email" class="form-control"
                                    placeholder="Enter Hospital Email" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-info">
                            <span class="submit-text">Add</span>
                            <span class="loading-spinner d-none">
                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                Processing...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            $("#createHospitalForm").on("submit", function(e) {
                e.preventDefault();

                // Clear previous validation errors
                $(".is-invalid").removeClass("is-invalid");
                $(".invalid-feedback").remove();

                // Get form data
                var formData = new FormData(this);

                // Show loading state if needed
                var submitBtn = $(this).find('button[type="submit"]');
                var originalText = submitBtn.html();
                submitBtn.prop('disabled', true).html(
                    '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...'
                );

                $.ajax({
                    url: $(this).attr('action'),
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,

                    success: function(response) {
                        $("#addimport").modal("hide");

                        if (response.success) {
                            // Redirect to the hospital page
                            window.location.href = "{{ route('owner.hospitals.index') }}";
                        } else if (!response.success && response.message) {
                            showNotify(response.message, 'error');
                        }
                    },
                    error: function(xhr) {
                        // Handle validation errors
                        if (xhr.status === 422) {
                            // Check if it's a validation error with field-specific errors
                            if (xhr.responseJSON && xhr.responseJSON.errors) {
                                var errors = xhr.responseJSON.errors;
                                $.each(errors, function(field, messages) {
                                    var input = $('[name="' + field + '"]');
                                    input.addClass('is-invalid');
                                    input.after('<div class="invalid-feedback">' +
                                        messages[0] + '</div>');
                                });
                            }
                            // Handle custom error messages with 422 status
                            else if (xhr.responseJSON && xhr.responseJSON.message) {
                                showNotify(xhr.responseJSON.message, 'error');
                            }
                            // Generic 422 error
                            else {
                                showNotify(
                                    'Unable to process your request. Please check your input.',
                                    'error');
                            }
                        }
                    },
                    complete: function() {
                        // Restore button state
                        submitBtn.prop('disabled', false).html(originalText);
                    }
                });
            });

            $("#addimport").on("hidden.bs.modal", function() {
                $("#createHospitalForm").trigger("reset");
                $(".is-invalid").removeClass("is-invalid");
                $(".invalid-feedback").remove();
            });
        });
    </script>
@endsection
