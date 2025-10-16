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
                                <h5 class="">Edit Role</h5>
                            </div>
                        </div>
                    </div>
                    <form id="create_role" action="{{ route('settings.user.roles.update',$role) }}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="card-body pt-0 px-4">
                            <label class="form-label text-bold mb-0">Role Title</label>
                            <div class="input-group input-group-outline my-1">
                                <input type="text" class="form-control w-100 rounded" id="roleName" value="{{ old('name',Str::beforeLast($role->name, '-' . $role->created_by) ?? '') }}" name="name" placeholder="Role Title" />
                            </div>
                            <label class="form-label text-bold mb-0">Description</label>
                            <div class="input-group input-group-outline my-1">
                                <textarea class="form-control w-100 rounded" name="description" id="" rows="4">{{ old('description',$role->description) }}</textarea>
                            </div>
                            <table class="table align-items-center mb-0">
                                <thead class="bg-lightgreen">
                                    <tr>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            Permissions
                                        </th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                            Full Access
                                        </th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                            Read Only
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $permissions = [
                                            'Dashboard' => ['dashboard_read','dashboard_full'],
                                            'Employee Management' => ['employee_read','employee_full'],
                                            'Recruitment' => ['recruitment_read','recruitment_full'],
                                            'Attendance' => ['attendance_read','attendance_full'],
                                            'Payrolls' => ['payroll_read','payroll_full'],
                                            'Time Off Management' => ['timeoff_read','timeoff_full'],
                                            'Performance Evaluation' => ['performance_read','performance_full'],
                                            'Reports' => ['report_read','report_full'],
                                            'Settings' => ['settings_read','settings_full'],
                                        ];
                                    @endphp
                                    @foreach ($permissions as $permission => $permission_groups)
                                    <tr>
                                        <td class="px-4 py-1">
                                            {{ $permission }}
                                        </td>
                                        <td class="px-2 py-1">
                                            <input type="checkbox" class="custom-control-input" name="permissions[]" value="{{ $permission_groups[1] }}"
                                                {{ in_array($permission_groups[1], $selectedPermissions) ? 'checked' : '' }} />
                                        </td>
                                        <td class="px-2 py-1">
                                            <input type="checkbox" class="custom-control-input" name="permissions[]" value="{{ $permission_groups[0] }}"
                                                {{ in_array($permission_groups[0], $selectedPermissions) ? 'checked' : '' }} />
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div id="permission_error"></div>
                            <div class="text-end py-3">
                                <button type="submit" class="btn btn-sm btn-success border-radius-md green-gradient px-3">
                                    Save
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection @push('custom-css')
<style>
    .small-icon {
        font-size: 20px;
    }
</style>
@endpush 
@section('scripts') 
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function () {
        $('#create_role').validate({
            rules: {
                name: {
                    required: true,
                    minlength: 2,
                    maxlength: 20,
                },
                description: {
                    required: true,
                    minlength: 5,
                    maxlength: 200,
                },
                'permissions[]': {
                    required: true,
                }
            },
            messages: {
                name: {
                    required: "Please enter role name",
                    minlength: "Role name must be at least 2 characters",
                    maxlength: "Role name must be less than 20 characters",
                },
                description: {
                    required: "Please enter role description",
                    minlength: "Role description must be at least 5 characters",
                    maxlength: "Role description must be less than 200 characters",
                },
                'permissions[]': {
                    required: "Please select at least one permission",
                }
            },
            errorPlacement: function (error, element) {
                if (element.attr("name") === "permissions[]") {
                    error.appendTo("#permission_error");
                } else {
                    error.insertAfter(element);
                }
                
            }
        });

        $('#roleName').on('keydown', function (e) {
            if (e.key === ' ') {
                e.preventDefault();
            }
        });

        $('#roleName').on('input', function () {
            this.value = this.value.replace(/\s+/g, '');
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
@endsection
