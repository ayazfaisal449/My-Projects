@extends('admin.layouts.app')
@section('page_heading', 'Employee Management')
@section('content')
    @include('admin.employee.cards')
    <style>
        .red-gradient {
            background: linear-gradient(141deg, #e6194b 0%, #e6194b 51%, #e6194b 100%);
        }
    </style>
    <div class="container-fluid py-1">

        <div class="row mt-2">
            <div class="col-12">
                <div class="card">
                    <!-- Card header -->
                    <div class="card-header pb-0 ">
                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="mb-0">All Employees</h5>
                            </div>
                            <div class="col-md-3 align-content-end">
                                <div class="input-group input-group-outline mb-3">
                                    <span class="right-input-group-text px-3"><i class="fas fa fa-search"></i></span>
                                    <input placeholder="Search" id="mysearch" type="text"
                                        class="form-control right-group">
                                </div>
                            </div>
                            {{-- <div class="col-md-2 px-0">
                            </div> --}}
                            <div class="col-md-3 px-0 d-flex justify-content-end">
                                <a href="{{ route('emp.create') }}"
                                    class="btn btn-success green-gradient text-xxs px-2 mx-1"><i
                                        class="fa fa-plus-circle"></i> Add New Employee</a>
                                <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#next-step"
                                    class="btn btn-success green-gradient text-xxs px-2"> <i
                                        class="fa-solid fa-file-csv"></i> Upload CSV File</a>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-flush" id="datatable-search">
                            <thead class="thead-light bg-lightgreen">
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone#</th>
                                    <th>Department</th>
                                    <th>Job Title</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $user)
                                    @php
                                        $detail = $user->employeeDetails;
                                    @endphp
                                    <tr>
                                        <td class="text-sm font-weight-normal">EMP-{{ $loop->iteration ?? '' }}</td>
                                        <td class="text-sm font-weight-normal">{{ ucwords($detail->first_name ?? '') }}</td>
                                        <td class="text-sm font-weight-normal">{{ $detail->email ?? '' }}</td>
                                        <td class="text-sm font-weight-normal">{{ $detail->mobile ?? '' }}</td>
                                        <td class="text-sm font-weight-normal">
                                            {{ ucfirst($detail->companyDetails->department->department_name ?? '') }}</td>
                                        <td class="text-sm font-weight-normal">
                                            {{ ucfirst($detail->companyDetails->job_title ?? '') }}</td>
                                        <td class="text-sm font-weight-normal">{{ $user->getRoleNames()[0] ?? '' }}</td>
                                        <td class="text-sm font-weight-normal">
                                            <span
                                                class="badge {{ $user->verify == '1' ? 'badge-success' : 'badge-danger' }} px-3">{{ $user->verify == '1' ? 'Active' : 'Inactive' }}</span>
                                        </td>
                                        <td class="text-sm font-weight-normal d-flex gap-1">
                                            <a href="{{ route('emp.show', ['id' => encrypt_id($user->id)]) }}">
                                                <i class="text-info fa fa-eye"></i>
                                            </a>
                                            <a href="{{ route('emp.edit', encrypt_id($detail->id ?? '')) }}">
                                                <i class="text-success fa fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-link text-danger p-0 mb-0 btn_delete_emp"
                                                data-id="{{ encrypt_id($user->id) }}">
                                                <i class="text-danger fa fa-trash"></i>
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

    <div class="modal fade" id="next-step" tabindex="-1" role="dialog" aria-labelledby="modal-notification"
        aria-hidden="true">
        <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5>Upload CSV File</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="import-form" method="POST" action="{{ route('emp.import') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div>
                            <p>Download the template from here <a href="{{ route('emp.export.template') }}"
                                    class="text-success text-decoration-underline">Download</a></p>
                        </div>
                        <div class="py-2 text-center">
                            <img src="{{ asset('assets/img/csv_icon.svg') }}" width="25%" alt="questions">
                            <h5 class="text-gradient text-dark mt-2">Upload the CSV File here</h5>
                        </div>
                        <div class="mb-3">
                            {{-- <input type="file" class="form-control" name="csv_file" accept=".xlsx,.xls,.csv" required
                                style="padding: 0; border: none; height: auto; background: transparent;"> --}}
                            <div style="position: relative; margin-top: 10px;">
                                <div style="border: 2px dashed #6fba4c; border-radius: 12px; padding: 25px; text-align: center; background: rgba(76, 161, 175, 0.05); transition: all 0.3s ease;"
                                    onmouseover="this.style.background='rgba(76, 161, 175, 0.1)'; this.style.borderColor='#2C3E50'"
                                    onmouseout="this.style.background='rgba(76, 161, 175, 0.05)'; this.style.borderColor='#4CA1AF'">
                                    <i class="fas fa-cloud-upload-alt"
                                        style="font-size: 32px; color: #6fba4c; margin-bottom: 10px;"></i>
                                    <p style="margin: 0; color: #2C3E50; font-weight: 500;">Drag & drop your file here or
                                        <span style="color: #6fba4c; cursor: pointer;"
                                            onclick="document.querySelector('input[name=csv_file]').click()">browse
                                            files</span>
                                    </p>
                                    <p style="margin: 8px 0 0 0; font-size: 13px; color: #6fba4c;">Supported formats: .xlsx,
                                        .xls</p>
                                </div>
                                <input type="file" class="form-control" name="csv_file" accept=".xlsx,.xls" required
                                    style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer;"
                                    onchange="document.getElementById('file-name').textContent = this.files[0].name">
                            </div>
                            <div id="file-name"
                                style="text-align: center; margin-top: 10px; font-size: 14px; color: #6fba4c;"></div>
                        </div>
                        <div id="import-errors" class="alert alert-danger" style="display: none;">
                            <h6>Import Errors:</h6>
                            <ul class="mb-0"></ul>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-danger my-4 border-radius-md red-gradient px-5"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit"
                            class="btn btn-sm btn-success my-4 border-radius-md green-gradient px-5">Import</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <script src="{{ asset('assets/js/plugins/sweetalert.min.js') }}"></script>
    <script>
        const dataTableSearch = new simpleDatatables.DataTable("#datatable-search", {
            searchable: false,
            fixedHeight: true,
            perPageSelect: false,
        });
        $('#mysearch').on('keyup', function() {
            dataTableSearch.search(this.value).draw();
        });

        $("#showSwal").click(function() {
            Swal.fire({
                title: "Successfully Uploaded CSV File",
                text: 'Your payroll system is now ready to use',
                icon: "success",
                showCancelButton: false,
                reverseButtons: true,
                confirmButtonText: "Continue",
                // cancelButtonText: "Back",
                customClass: {
                    title: 'custom-swal-title',
                    confirmButton: 'custom-confirm-button px-5',
                    // cancelButton: 'bg-white text-dark border border-success px-5'
                }
            });
        });

        $(document).on("click", ".btn_delete_emp", function() {
            let id = $(this).data("id");

            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    let deleteForm = $("<form>", {
                        method: "POST",
                        action: `{{ route('emp.delete', ':id') }}`.replace(':id', id)
                    });

                    deleteForm.append('<input type="hidden" name="_token" value="{{ csrf_token() }}">');
                    deleteForm.append('<input type="hidden" name="_method" value="DELETE">');

                    $("body").append(deleteForm);
                    deleteForm.submit();
                }
            });
        });
        // Display success message if session has 'success'
        @if (session('success'))
            Swal.fire({
                title: "Success!",
                text: @json(session('success')),
                icon: "success",
                confirmButtonText: "OK"
            });
        @endif
        @if (session('error'))
            Swal.fire({
                title: "Error!",
                text: @json(session('error')),
                icon: "error",
                confirmButtonText: "OK"
            });
        @endif
    </script>
    <script>
        $(document).ready(function() {

            $('#import-form').on('submit', function(e) {
                e.preventDefault();

                let formData = new FormData(this);
                let submitBtn = $(this).find('button[type="submit"]');
                let cancelBtn = $(this).find('button[data-bs-dismiss="modal"]');

                submitBtn.prop('disabled', true).html(
                    '<i class="fas fa-spinner fa-spin"></i> Importing...');
                cancelBtn.prop('disabled', true);


                $('#import-errors').empty().hide();

                $.ajax({
                    url: "{{ route('emp.import') }}",
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {

                            Swal.fire({
                                title: "Success!",
                                text: response.message,
                                icon: "success",
                                confirmButtonText: "OK"
                            }).then((result) => {

                                $('#next-step').modal('hide');
                                location.reload();
                            });
                        } else {

                            $('#import-errors').show();
                            $.each(response.errors, function(index, error) {
                                $('#import-errors').append('<li>' + error + '</li>');
                            });


                            submitBtn.prop('disabled', false).html('Import');
                            cancelBtn.prop('disabled', false);
                        }
                    },
                    error: function(xhr) {
                        // Handle 422 and other error status codes
                        if (xhr.status === 422) {
                            // Parse the response to get error details
                            const response = xhr.responseJSON;
                            console.log(response);

                            if (response && response.errors) {
                                // Clear previous errors
                                $('#import-errors').empty();

                                // Display each error
                                $.each(response.errors, function(index, errorObj) {
                                    let errorHtml = `
                                    <li class="error-item">
                                        <span class="error-badge">Row ${errorObj.row}</span>
                                        <strong>${errorObj.attribute}:</strong> ${errorObj.errors[0]}
                                    </li>
                                `;
                                    $('#import-errors').append(errorHtml);
                                });

                                $('#import-errors').show();
                                setTimeout(function() {
                                    $('#import-errors').empty().hide();
                                }, 5000);
                            } else {
                                // Fallback for other 422 responses
                                $('#import-errors').show();
                                $('#import-errors ul').append(
                                    '<li>Validation error occurred. Please check your data.</li>'
                                );
                            }
                            Swal.fire({
                                title: "Error!",
                                text: 'Validation error occurred. Please check your data.',
                                icon: "error",
                                confirmButtonText: "OK"
                            });
                        } else {
                            // Handle other error status codes
                            let errorMessage = 'Import failed. Please try again.';

                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                errorMessage = xhr.responseJSON.message;
                            }

                            Swal.fire({
                                title: "Error!",
                                text: errorMessage,
                                icon: "error",
                                confirmButtonText: "OK"
                            });
                        }

                        // Re-enable buttons
                        submitBtn.prop('disabled', false).html('Import');
                        cancelBtn.prop('disabled', false);
                    }
                });
            });


            $('#next-step').on('hidden.bs.modal', function() {
                $('#import-form')[0].reset();
                $('#import-errors').empty().hide();
                $('#import-form').find('button[type="submit"]').prop('disabled', false).html('Import');
                $('#import-form').find('button[data-bs-dismiss="modal"]').prop('disabled', false);
            });


            // on closing modal clear the data and hide the errors
            $('#next-step').on('hidden.bs.modal', function() {
                $('#import-form')[0].reset();
                $('#import-errors').empty().hide();
                $('#file-name').text('');
            });

        });
    </script>
    <script>
        var win = navigator.platform.indexOf('Win') > -1;
        if (win && document.querySelector('#sidenav-scrollbar')) {
            var options = {
                damping: '0.5'
            }
            Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
        }
    </script>
@endsection
