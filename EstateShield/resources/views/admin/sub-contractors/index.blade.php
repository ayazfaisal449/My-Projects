@extends('admin.layouts.master')
@section('style')
    <style>
        .choices__inner {
            border: 1px solid #d2d6da;
        }

        .choices__input {
            background-image: none !important;
        }

        .nav-link {
            color: inherit;
        }

        .nav-tabs .nav-link.active {
            border-bottom: 4px solid #26B86E;
            background: inherit;
        }

        .nav-tabs .nav-link {
            border: none;
        }
    </style>
@endsection
@section('content')
    <div class="container-fluid py-2" style="overflow: hidden;">
        <div class="d-lg-flex">
            <div class="col-lg-2 mb-0">
                <h6 class="mb-0">Advisors</h6>
                <div class="d-flex">
                    <p class="font-weight-bolder text-xs">Advisor</p>
                    <ul>
                        <li class="text-xs">List</li>
                    </ul>
                </div>
            </div>
            <div class="ms-auto my-auto mt-lg-0 mt-4">
                <div class="ms-auto my-auto">
                    <div class="dropdown d-inline">
                        <a href="javascript:;" style="padding-bottom: 5px; padding-top: 5px;"
                            class="btn btn-outline-dark dropdown-toggle mb-0 " data-bs-toggle="dropdown"
                            id="navbarDropdownMenuLink2">
                            Status
                        </a>
                        <ul class="dropdown-menu dropdown-menu-lg-start px-2 py-3" aria-labelledby="navbarDropdownMenuLink2"
                        data-popper-placement="left-start">
                        <li><a class="dropdown-item border-radius-md" href="javascript:;" onclick="ajaxFilter(1)">Active</a></li>
                        <li><a class="dropdown-item border-radius-md" href="javascript:;"  onclick="ajaxFilter(0)">InActive</a></li>
                        <li><a class="dropdown-item border-radius-md" href="javascript:;"  onclick="ajaxFilter('all')">All</a></li>
                    </ul>
                    </div>
                    <div class="dropdown d-inline">
                        <a href="javascript:;" style="padding-bottom: 5px; padding-top: 5px;"
                            class="btn btn-outline-dark dropdown-toggle mb-0 " data-bs-toggle="dropdown"
                            id="navbarDropdownMenuLink2">
                            Role
                        </a>
                        <ul class="dropdown-menu dropdown-menu-lg-start px-2 py-3" aria-labelledby="navbarDropdownMenuLink2"
                            data-popper-placement="left-start">
                            <li><a class="dropdown-item border-radius-md"  onclick="ajaxFilter('Advisor')">Advisor</a></li>
                            <li><a class="dropdown-item border-radius-md"  onclick="ajaxFilter('Attorney')">Attorney</a></li>
                            <li><a class="dropdown-item border-radius-md"  onclick="ajaxFilter('all')">All</a></li>
                        </ul>
                    </div>
                    <button type="button" style="background: #01de98;text-transform:"
                        class="btn bg-gradient-primary btn-sm mb-0" data-bs-toggle="modal" data-bs-target="#exampleModal">
                        Add New Advisor</button>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div>
                    <!-- Nav tabs -->
                    <ul class="nav nav-tabs bg-light ">
                        <li class="nav-item">
                            <a class="nav-link active" data-text="profile" data-bs-toggle="tab"
                                href="#registerClients">Register Clients</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-text="cases" data-bs-toggle="tab" href="#cases">Pending
                                Invitation(s)</a>
                        </li>
                    </ul>
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <!-- profile summary -->
                        <div class="tab-pane container active" id="registerClients">
                            <div class="row mt-3 mb-3">
                                <div class="card">
                                    <div class="row  ">
                                        <div class="col-lg-12">
                                            <div class="table-responsive" id="filterAdvisors">
                                                <table class="table align-items-center mb-0" id="products-list">
                                                    <thead
                                                        style="background-color: #F4F6F8;border-radius: 10px !important;">
                                                        <tr>
                                                            <th class="text-xs font-weight-bolder  "
                                                                style="text-transform: none;">
                                                                <div>
                                                                    <div class="d-flex px-3 mb-0  ">
                                                                        <div class="form-check my-auto">
                                                                            <input class="form-check-input customCheckhead"
                                                                                type="checkbox">
                                                                        </div>
                                                                        Name
                                                                    </div>
                                                                </div>
                                                            </th>
                                                            <th class="text-center  text-xs font-weight-bolder "
                                                                style="text-transform: none;">Email</th>
                                                            <th class="text-xs font-weight-bolder "
                                                                style="text-transform: none;">Contact</th>
                                                            <th class="text-xs font-weight-bolder "
                                                                style="text-transform: none;">Role</th>
                                                            <th class="text-xs font-weight-bolder  ps-2"
                                                                style="text-transform: none;">Status</th>
                                                            <th class="text-center text-xs font-weight-bolder "
                                                                style="text-transform: none;">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($data as $advisor)
                                                            <tr>
                                                                <td>
                                                                    <div>
                                                                        <div class="d-flex px-3 mb-0  ">
                                                                            <div class="form-check my-auto">
                                                                                <input class="form-check-input"
                                                                                    type="checkbox" id="customCheck1">
                                                                            </div>
                                                                            <a
                                                                                href="{{ route('advisors.show', encrypt($advisor->id)) }}">
                                                                                <p
                                                                                    class="mb-0 py-1 mx-2 font-weight-normal text-xs text-dark">
                                                                                    {{ $advisor->full_name ?? '' }}</p>
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="text-xs text-dark">{{ $advisor->email }}</td>
                                                                <td class="text-xs text-dark">{{ $advisor->contact ?? '' }}
                                                                </td>
                                                                <td class="text-xs text-dark">
                                                                    {{ $advisor->roles->first()->name ?? 'No Role Assigned' }}
                                                                </td>
                                                                @if ($advisor->status == 1)
                                                                    <td class=" text-dark">
                                                                        <a
                                                                            href="{{ route('update.advisor.status', $advisor->id) }}">
                                                                            <button
                                                                                class="badge border-none badge-success  px-2 py-2"
                                                                                style="border:none;min-width:69px">Active</button></a>
                                                                    </td>
                                                                @else
                                                                    <td class=" text-dark">
                                                                        <a
                                                                            href="{{ route('update.advisor.status', $advisor->id) }}">
                                                                            <button
                                                                                class="badge border-none badge-danger px-2 py-2"
                                                                                style="border:none">InActive</button>
                                                                        </a>
                                                                    </td>
                                                                @endif
                                                                <td class="align-middle text-center">
                                                                    <a href="javascript:;" data-bs-toggle="tooltip"
                                                                        data-bs-original-title="Preview product">
                                                                        <i class="material-icons text-secondary position-relative text-lg pe-3"
                                                                            onclick="editAdvisor(this)"
                                                                            data-edit="{{ $advisor }}">edit</i>
                                                                    </a>
                                                                    <a href="{{ route('advisors.show', encrypt($advisor->id)) }}"
                                                                        data-bs-toggle="tooltip"
                                                                        data-bs-original-title="Preview product">
                                                                        <i
                                                                            class="material-icons text-secondary position-relative text-lg">visibility</i>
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
                        </div>
                        <!-- Invitation -->
                        <div class="tab-pane container fade" id="cases">
                            <div class="row mt-3 mb-3">
                                <div class="card">
                                    <!-- </div> -->
                                    <div class="row  ">
                                        <div class="col-lg-12">

                                            <div class="table-responsive">
                                                <table class="table align-items-center mb-0" id="products-list">
                                                    <thead
                                                        style="background-color: #F4F6F8;border-radius: 10px !important;">
                                                        <tr>
                                                            <th class="text-xs font-weight-bolder  "
                                                                style="text-transform: none;">
                                                                <div>
                                                                    <div class="d-flex  mb-0  ">
                                                                        <div class="form-check my-auto">
                                                                            <input class="form-check-input customCheckhead"
                                                                                type="checkbox">
                                                                        </div>
                                                                        Name
                                                                    </div>
                                                                </div>
                                                            </th>
                                                            <th class="text-xs font-weight-bolder"
                                                                style="text-transform: none;">Role Type
                                                            </th>
                                                            <th class="text-xs font-weight-bolder"
                                                                style="text-transform: none;">Contact #
                                                            </th>
                                                            <th class="text-xs font-weight-bolder"
                                                                style="text-transform: none;">Email</th>
                                                            <th class="text-xs font-weight-bolder"
                                                                style="text-transform: none;"> Invite Date
                                                            </th>
                                                            <th class="text-xs font-weight-bolder"
                                                                style="text-transform: none;"> Invite By
                                                            </th>
                                                            <th class="text-xs font-weight-bolder"
                                                                style="text-transform: none;"> Action
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($invite as $client)
                                                            <tr>
                                                                <td>
                                                                    <div>
                                                                        <div class="d-flex px-3 mb-0  ">
                                                                            <div class="form-check my-auto">
                                                                                <input class="form-check-input"
                                                                                    type="checkbox" id="customCheck1">
                                                                            </div>
                                                                            <a href="javascript:;">
                                                                                <p
                                                                                    class="mb-0 py-1 mx-2 font-weight-normal text-xs text-dark">
                                                                                    {{ $client->fullname }}</p>
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="  text-xs ps-4">
                                                                    {{ $client->role_type ?? 'NA' }}</td>
                                                                <td class="text-xs text-dark ps-4">
                                                                    {{ $client->contact ?? 'NA' }}</td>
                                                                <td class="text-xs text-dark ps-4">
                                                                    {{ $client->email ?? '' }}</td>
                                                                <td class="text-xs text-dark ps-4">
                                                                    {{ $client->created_at->format('d-m-Y') ?? '' }}</td>
                                                                <td class="text-xs text-dark ps-4">
                                                                    {{ $client->addedBy->full_name ?: '--' }}</td>
                                                                <td class="text-xs text-dark ps-4">
                                                                    <p class="text-xs font-weight-normal mb-0">
                                                                    <div class="dropstart">
                                                                        <a href="javascript:;" class="text-secondary"
                                                                            id="dropdownMarketingCard"
                                                                            data-bs-toggle="dropdown"
                                                                            aria-expanded="false">
                                                                            <i class="material-icons text-xl">more_vert</i>
                                                                        </a>
                                                                        <ul class="dropdown-menu dropdown-menu-lg-start px-2 py-3"
                                                                            aria-labelledby="dropdownMarketingCard">
                                                                            <li class="d-flex">
                                                                                <div
                                                                                    class="d-flex align-items-center py-1">
                                                                                    <div class="ms-2">
                                                                                        <h6
                                                                                            class="text-xs font-weight-normal my-auto">
                                                                                            <a
                                                                                                href="{{ route('advisor.resend.invite', $client->id) }}">Resend
                                                                                                Invite</a>

                                                                                        </h6>
                                                                                    </div>
                                                                                </div>
                                                                            </li>
                                                                            {{-- <li>
                                                                        <div class="d-flex align-items-center py-1">
                                                                          <div class="ms-2">
                                                                            <h6 class="text-xs font-weight-normal my-auto">
                                                                          <a href=" ">Edit</a>
                                                                            </h6>
                                                                          </div>
                                                                        </div>
                                                                      </li> --}}
                                                                            <li>
                                                                                <div
                                                                                    class="d-flex align-items-center py-1">
                                                                                    <div class="ms-2">
                                                                                        <h6
                                                                                            class="text-xs font-weight-normal my-auto">
                                                                                            <form class="d-inline-block"
                                                                                                action="{{ route('advisor.delete.invite', $client->id) }}"
                                                                                                method="POST">
                                                                                                @csrf
                                                                                                @method('DELETE')
                                                                                                <button type="submit"
                                                                                                    class=" dropdown-item  show-alert-delete-box px-0 text-bold"
                                                                                                    id="delete">
                                                                                                    Delete
                                                                                                </button>
                                                                                            </form>
                                                                                        </h6>
                                                                                    </div>
                                                                                </div>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                    </p>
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
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ------------------------------------------------------------------Modal 1--------------------------------------------------------------------- -->
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-weight-normal" id="exampleModalLabel">Add New Advisor</h5>
                    <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('advisors.store') }}" method="POST">
                        @csrf
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">Name<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline">
                                <input type="text" class="form-control" name="fullname" required autocomplete="off">
                            </div>
                        </div>
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">Email<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline">
                                <input type="email" class="form-control" name="email" required autocomplete="off">
                            </div>
                        </div>
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">Telephone<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline">
                                <input type="text" class="form-control" name="contact" required autocomplete="off">
                            </div>
                        </div>
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">Role<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline">

                                <select class="form-control" name="role" required>
                                    <option value="" disabled>Select Role</option>
                                    <option value="Attorney">Attorney</option>
                                    <option value="Advisor">Financial Advisor</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer ">
                            <button type="submit" style="margin-bottom:0px ;    margin-top: 4px;"
                                data-bs-dismiss="modal" aria-label="Close"
                                class="btn btn-sm py-2  btn_base_color text-white">Add</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- ------------------------------------------------------------------ Edit Modal 1--------------------------------------------------------------------- -->
    <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-weight-normal" id="exampleModalLabel">Edit Advisor</h5>
                    <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('admin.advisor.update') }}" method="POST">
                        @csrf
                        <input type="hidden" class="form-control" id="edit_id" name="id">
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">Name<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline">
                                <input type="text" class="form-control" id="edit_name" name="full_name" required
                                    autocomplete="off">
                            </div>
                        </div>
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">Email<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline">
                                <input type="email" class="form-control" id="edit_email" name="email" required
                                    >
                            </div>
                        </div>
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">Telephone<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline">
                                <input type="text" class="form-control" id="edit_contact" name="contact" required
                                    autocomplete="off">
                            </div>
                        </div>
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">DOB<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline">
                                <input type="date" class="form-control" id="edit_dob" name="dob" required
                                    autocomplete="off">
                            </div>
                        </div>
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">Location<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline">
                                <input type="text" class="form-control" id="edit_address" name="address" required
                                    autocomplete="off">
                            </div>
                        </div>
                        <div class="modal-footer ">
                            <button type="submit" style="margin-bottom:0px ;    margin-top: 4px;"
                                data-bs-dismiss="modal" aria-label="Close"
                                class="btn btn-sm py-2  btn_base_color text-white">Add</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        function editAdvisor(val) {
            data = $(val).attr('data-edit');
            data = JSON.parse(data);

            $('#edit_id').val(data.id);
            $('#edit_name').val(data.full_name);
            $('#edit_email').val(data.email);
            $('#edit_contact').val(data.contact);
            if (data.dob) {
                let dob = new Date(data.dob);
                let formattedDOB = dob.toISOString().split('T')[0]; // Format: YYYY-MM-DD
                $('#edit_dob').val(formattedDOB);
            } else {
                $('#edit_dob').val('');
            }
            $('#edit_address').val(data.address);
            /* var base = data.image;
             $("#edit_image").attr('src', base)*/
            $('#editModal').modal('show');
        };
    </script>

<script>
    function ajaxFilter(status) {

        var url = "{{ route('advisors.ajax.filter', ':status') }}";
            url = url.replace(':status', status);
            $.ajax({
                type: 'get',
                url: url,
                success: function(result) {
                    $("#filterAdvisors").html(result);
                    const dataTableSearch = new simpleDatatables.DataTable("#products-list", {
            searchable: true,
            fixedHeight: false,
            perPage: 5
        });
                },
                error: function(error) {
                    //   console.log('asd');
                    // console.log(error);
                }
            });
}
</script>
@endsection
