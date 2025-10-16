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
                        <x-validation-error/>
                        <div class="row">
                            <div class="col-6">
                                <h5 class="">Users & Roles</h5>
                            </div>
                            <div class="col-6 text-end"></div>
                            <div class="col-6 align-items-center">
                                <div class="col-lg-12 col-sm-8">
                                    <div class="nav-wrapper position-relative end-0">
                                        <ul class="nav nav-pills nav-fill p-1" role="tablist">
                                            <li class="nav-item" role="presentation">
                                                <a class="nav-link mb-0 px-0 py-1 active" data-bs-toggle="tab" href="#payroll_frequency" role="tab" aria-selected="true">
                                                    Users
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link mb-0 px-0 py-1" data-bs-toggle="tab" href="#shifts" role="tab" aria-selected="false">
                                                    Roles
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body pt-0 px-0">
                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="payroll_frequency" role="tabpanel" aria-labelledby="home-tab">
                                <div class="text-end my-2">
                                    <button data-bs-toggle="modal" data-bs-target="#payroll-modal" class="btn btn-success green-gradient border-radius-md ms-3 px-4 py-2 mb-0 mx-3" type="submit">Invite User</button>
                                </div>
                                <div class="table table-responsive">
                                    <table class="table align-items-center mb-0">
                                        <thead class="bg-lightgreen">
                                            <tr>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Name
                                                </th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                                    Email
                                                </th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                                    Role
                                                </th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                                    Status
                                                </th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                                    Action
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($users as $user)
                                            @php
                                               $explode = explode('-',$user->getRoleNames()[0]);
                                               $role = $explode[0];
                                            @endphp
                                            <tr>
                                                <td class="px-4 py-1">{{ $user->name ?? '' }}</td>
                                                <td>{{ $user->email ?? '' }}</td>
                                                <td>{{ $role ?? '' }}</td>
                                                <td class="d-flex">
                                                    <span id="status_{{ $user->id ?? '' }}" class="{{ $user->verify == '1' ? 'text-success' : 'text-secondary' }}">{{ $user->verify == '1' ? 'Active' : 'Inactive' }}</span>
                                                    <div class="mx-2 form-check form-switch my-auto is-filled">
                                                        <input class="form-check-input toggle-status" data-id="{{ $user->id ?? '' }}" @checked($user->verify == '1') type="checkbox" />
                                                    </div>
                                                </td>
                                                <td class="px-2 py-1">
                                                    <div class="d-flex align-items-center">
                                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#invite-model-{{ $user->id ?? '' }}"><i class="fa fa-edit text-success"></i></a>
                                                        <button type="button" data-deleteInvite="{{ $user->id ?? '' }}" class="btn btn-link text-danger text-gradient mb-0 p-2 btnDeleteInvite">
                                                            <i style="font-size: 15px;" class="fa fa-trash text-danger"></i>
                                                        </button>
                                                    </div>
                                                    <div class="modal fade" id="invite-model-{{ $user->id ?? '' }}" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true">
                                                        <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h6 class="modal-title font-weight-normal" id="exampleModalLabel">Invite User</h6>
                                                                    <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                                                                        <span aria-hidden="true">×</span>
                                                                    </button>
                                                                </div>
                                                                <form id="editUserForm_{{ $user->id }}" action="{{ route('settings.user.invite.update',$user) }}" method="post">
                                                                    @csrf
                                                                    @method('PUT')
                                                                    <div class="modal-body">
                                                                        <div class="py-1">
                                                                            <label class="form-label text-bold mb-0">Name</label>
                                                                            <div class="input-group input-group-outline my-1">
                                                                                <input type="text" value="{{ $user->name ?? '' }}" class="form-control w-100 rounded" placeholder="Enter Name" name="name" />
                                                                            </div>
                                                                            <label class="form-label text-bold mb-0">Email</label>
                                                                            <div class="input-group input-group-outline my-1">
                                                                                <input type="text" class="form-control w-100 rounded" readonly value="{{ $user->email ?? '' }}" placeholder="Enter Email" name="email" />
                                                                            </div>
                                                                            <label class="form-label text-bold mb-0">Role</label>
                                                                            <div class="input-group input-group-outline my-1">
                                                                                <select class="form-select px-2 my-1 w-100 rounded border" name="role">
                                                                                    <option value="">Select Role</option>
                                                                                    @foreach ($roles as $role)
                                                                                        <option @selected($role->name == $user->getRoleNames()[0]) value="{{ $role->name }}">
                                                                                            {{ Str::beforeLast($role->name, '-' . $role->created_by) }}
                                                                                        </option>
                                                                                    @endforeach
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="py-1 my-3 px-2 text-end">
                                                                        <button type="submit" id="{{ $user->id ?? '' }}" class="btn btn-sm btn-success border-radius-md green-gradient px-5 btnInviteEdit">
                                                                            Update
                                                                        </button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>  
                                            @empty
                                            <td colspan="5" class="text-center">
                                                {{ __('No Roles Found !!') }}
                                            </td>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="tab-pane fade show Shifts" id="shifts" role="tabpanel" aria-labelledby="home-tab">
                                <div class="text-end my-2">
                                    <a href="{{ route('settings.user.roles.create') }}" class="btn btn-success green-gradient border-radius-md ms-3 px-4 py-2 mb-0 mx-3">New Role</a>
                                </div>
                                <div class="table table-responsive">
                                    <table class="table align-items-center mb-0">
                                        <thead class="bg-lightgreen">
                                            <tr>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Role Name
                                                </th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Description
                                                </th>

                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                                    Action
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($roles as $role)
                                            <tr>
                                                <td class="px-4 py-1">
                                                    {{ Str::beforeLast($role->name, '-' . $role->created_by) }}
                                                </td>
                                                <td>
                                                    {{ $role->description }}
                                                </td>
                                                <td class="px-2 py-1 d-flex">
                                                    <a href="{{ route('settings.user.roles.edit',$role) }}"> <i class="fa fa-edit text-success"></i></a>
                                                    <button type="submit" class="bg-white border-0 delete-role" data-id="{{ $role->id ?? '' }}">
                                                        <i class="fa fa-trash text-danger"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                            @empty 
                                            <td colspan="3" class="text-center">
                                                {{ __('No Roles Found !!') }}
                                            </td>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="payroll-modal" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true">
        <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title font-weight-normal" id="exampleModalLabel">Invite User</h6>
                    <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="createUserForm" action="{{ route('settings.user.invite.send') }}" method="post">
                    @csrf
                    <div class="modal-body">
                        <div class="py-1">
                            <label class="form-label text-bold mb-0">Name</label>
                            <div class="input-group input-group-outline my-1">
                                <input type="text" class="form-control w-100 rounded" placeholder="Enter Name" name="name" />
                            </div>
                            <label class="form-label text-bold mb-0">Email</label>
                            <div class="input-group input-group-outline my-1">
                                <input type="text" class="form-control w-100 rounded" placeholder="Enter Email" name="email" />
                            </div>
                            <label class="form-label text-bold mb-0">Role</label>
                            <div class="input-group input-group-outline my-1">
                                <select class="form-select px-2 my-1 w-100 rounded border" name="role">
                                    <option value="">Select Role</option>
                                    @foreach ($roles as $role)
                                        <option value="{{ $role->name }}">{{ Str::beforeLast($role->name, '-' . $role->created_by) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="py-1 my-3 px-2 text-end">
                        <button type="submit" class="btn btn-sm btn-success border-radius-md green-gradient px-5">
                            Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
@endsection 
@push('custom-css')
    <style>
        .small-icon {
            font-size: 20px;
            /* Adjust the size as needed */
        }

        .nav-pills .nav-link {
            color: #333;
            /* Default color for non-active tabs */
            background-color: transparent;
            /* Ensure no background color */
            border-bottom: 2px solid transparent;
            /* Invisible underline for non-active tabs */
        }

        .nav-pills .nav-link.active {
            color: #09c063;
            /* Active tab color */
            background-color: transparent;
            box-shadow: none;
            /* Remove background color */
            border-bottom: 3px solid #09c063;
            border-radius: 0%;
            /* Green underline for active tab */
        }

        .form-switch .form-check-input:checked {
            border-color: #09c063;
            background-color: #09c063;
        }

        .bg-greengradient {
            background: #8ac267;
        }
    </style>
@endpush 
@section('scripts') 
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function () {
        $(document).on("click", ".delete-role", function (e) {
            let roleId = $(this).data("id");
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
                        action: `{{ route('settings.user.roles.destroy', ':roleId') }}`.replace(':roleId', roleId)
                    });

                    deleteForm.append('<input type="hidden" name="_token" value="{{ csrf_token() }}">');
                    deleteForm.append('<input type="hidden" name="_method" value="DELETE">');

                    $("body").append(deleteForm);
                    deleteForm.submit();
                }
            });
        });
        
        $(document).on("click", ".btnDeleteInvite", function (e) {
            let userId = $(this).data("deleteinvite");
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
                        action: `{{ route('settings.user.invite.delete', ':userId') }}`.replace(':userId', userId)
                    });

                    deleteForm.append('<input type="hidden" name="_token" value="{{ csrf_token() }}">');
                    deleteForm.append('<input type="hidden" name="_method" value="DELETE">');

                    $("body").append(deleteForm);
                    deleteForm.submit();
                }
            });
        });

        let rules = {
            name: {required: true,maxlength: 50},
            email: { required: true, email: true},
            role: { required: true}
        };
        let messages = {
            name: { required: "Please enter a name", maxlength: "Name cannot exceed 50 characters" },
            email: { required: "Please enter an email address", email: "Please enter a valid email address"},
            role: { required: "Please select a role"}
        };

        $('#createUserForm').validate({
            rules:rules,
            messages: messages,
        });

        $('.btnInviteEdit').click(function () {
            let userId = $(this).attr('id');
            $('#editUserForm_'+userId).validate({
                rules:rules,
                messages: messages,
            });
        });

        $(".toggle-status").change(function () {
            var id = $(this).data("id");
            var isChecked = $(this).prop("checked");
    
            $.ajax({
                url: "{{ route('settings.user.status.update') }}",
                type: "PUT",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: id,
                },
                success: function (response) {
                    console.log(response);
                    
                    if (response.success) {
                        let statusLabel = $('#status_' + id);
    
                        // Update badge text and color
                        if (isChecked) {
                            statusLabel.addClass("text-success").removeClass("text-secondary").text("Active");
                        } else {
                            statusLabel.addClass("text-secondary").removeClass("text-success").text("Inactive");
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