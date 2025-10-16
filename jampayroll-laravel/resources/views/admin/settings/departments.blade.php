@extends('admin.layouts.app')
@section('page_heading', 'Settings')
@section('content')
<main class="main-content mt-0 px-2">
    <div class="container-fluid py-1">
        <div class="row mb-5">
            <div class="col-lg-3">
                @include('admin.settings.tabs')
            </div>
            <div class="col-lg-9 mt-lg-0 mt-4">
                <div class="card card-body px-0" id="basic-info">
                    <div class="card-header">
                        <x-validation-error />
                        <div class="row">
                            <div class="col-6">
                                <h5>Departments</h5>
                            </div>
                            <div class="col-6 text-end">
                                <button data-bs-toggle="modal" data-bs-target="#department-modal" class="btn btn-success green-gradient border-radius-md ms-3 px-4 py-2 mb-0">
                                    Add Department
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="card-body pt-0 px-0">
                        <div class="table-responsive">
                            <table class="table align-items-center mb-0">
                                <thead class="bg-lightgreen">
                                    <tr>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            Department Name
                                        </th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            Status
                                        </th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                            Action
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($departments as $department)
                                    <tr>
                                        <td class="px-4 py-1">
                                            {{ $department->department_name ?? 'No Department' }}
                                        </td>
                                        <td class="d-flex align-items-center">
                                            <span id="badge_{{ $department->id ?? '' }}" class="status-label badge {{ $department->status ? 'badge-success' : 'badge-danger' }}">
                                                {{ $department->status ? 'Active' : 'Inactive' }}
                                            </span>
                                            <div class="mx-2 form-check form-switch my-auto is-filled">
                                                <input class="form-check-input bg-secondary toggle-status" type="checkbox" data-id="{{ $department->id }}" {{ $department->status ? 'checked' : '' }}>
                                            </div>
                                        </td>
                                        <td class="px-2 py-1">
                                            <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#department-modal-{{ $department->id}}" class="btn btn-sm rounded-circle shadow text-success p-2 py-1">
                                                <i class="fa fa-edit fa-sm"></i>
                                            </a>

                                            <a href="javascript:void(0)" class="btn btn-sm rounded-circle shadow text-danger p-2 py-1 delete-department" data-id="{{ $department->id }}">
                                                <i class="fa fa-trash fa-sm"></i>
                                            </a>
                                            
                                            <!-- Edit Department Modal -->
                                            <div class="modal fade" id="department-modal-{{ $department->id }}" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true">
                                                <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h6 class="modal-title font-weight-normal" id="exampleModalLabel">Edit Department</h6>
                                                            <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">×</span>
                                                            </button>
                                                        </div>
                                        
                                                        <form id="depEditForm{{ $department->id ?? '' }}" action="{{ route('setting.department.update', $department->id) }}" method="POST">
                                                            @csrf
                                                            @method('PUT')
                                                            <div class="modal-body">
                                                                <div class="py-1">
                                                                    <label class="form-label text-bold mb-0">Department name</label>
                                                                    <div class="input-group input-group-outline my-1">
                                                                        <input type="text" name="department_name" value="{{ $department->department_name }}" class="form-control w-100 rounded" placeholder="Department Name" required />
                                                                    </div>
                                                                </div>
                                                                <div class="py-1 my-3 text-end">
                                                                    <button class="btn btn-sm btn-success border-radius-md green-gradient px-5 editDeptBtn" type="submit" id="{{ $department->id ?? '' }}">
                                                                        Update
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="text-center">
                                            {{ __('No department found !!') }}
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Department Modal -->
    <div class="modal fade" id="department-modal" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true">
        <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title font-weight-normal" id="exampleModalLabel">Add Department</h6>
                    <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>

                <form id="createDepartmentForm" action="{{route('setting.department.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="py-1">
                            <label class="form-label text-bold mb-0">Department name</label>
                            <div class="input-group input-group-outline my-1">
                                <input type="text" name="department_name" class="form-control w-100 rounded" placeholder="Department Name" required />
                            </div>
                        </div>
                        <div class="py-1 my-3 text-end">
                            <button class="btn btn-sm btn-success border-radius-md green-gradient px-5" type="submit">
                                Save
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function () {
        $(".toggle-status").change(function () {
            var id = $(this).data("id");
            var isChecked = $(this).prop("checked");
    
            $.ajax({
                url: "{{ route('setting.department.status') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: id
                },
                success: function (response) {
                    if (response.success) {
                        let statusLabel = $('#badge_' + id);
    
                        // Update badge text and color
                        if (isChecked) {
                            statusLabel.addClass("badge-success").removeClass("badge-danger").text("Active");
                        } else {
                            statusLabel.addClass("badge-danger").removeClass("badge-success").text("Inactive");
                        }
                    } else {
                        alert("Failed to update status!");
                    }
                },
                error: function () {
                    alert("Error updating status!");
                }
            });
        });
    });
</script>
<script>
    $(document).ready(function () {
        $(document).on("click", ".delete-department", function () {
            let locationId = $(this).data("id");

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
                        action: `/settings/department/${locationId}`
                    });

                    deleteForm.append('<input type="hidden" name="_token" value="{{ csrf_token() }}">');
                    deleteForm.append('<input type="hidden" name="_method" value="DELETE">');

                    $("body").append(deleteForm);
                    deleteForm.submit();
                }
            });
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
    $(document).ready(function () {
        $('#createDepartmentForm').validate({
            rules: {
                department_name: {
                    required: true,
                    minlength: 3,
                    maxlength: 50
                }
            },
            messages: {
                department_name: {
                    required: "Please enter a department name",
                    minlength: "Department name must be at least 3 characters long",
                    maxlength: "Department name cannot exceed 50 characters"
                }
            }
        });

        $('.editDeptBtn').click(function(e){
            var id = $(this).attr('id');
            $('#depEditForm'+id).validate({
                rules: {
                    department_name: {
                        required: true,
                        minlength: 3,
                        maxlength: 50
                    }
                },
                messages: {
                    department_name: {
                        required: "Please enter a department name",
                        minlength: "Department name must be at least 3 characters long",
                        maxlength: "Department name cannot exceed 50 characters"
                    }
                }
            });
        });
    });
</script>
@endsection
@push('custom-css')
<style>
    .small-icon {
        font-size: 20px;
    }
</style>
@endpush
