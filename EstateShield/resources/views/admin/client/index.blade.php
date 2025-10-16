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

        nav[aria-label="Pagination Navigation"]>div:first-child {
            display: none;
            /* Equivalent to d-none */
        }
    </style>
@endsection
@section('content')
    <div class="container-fluid py-2" style="overflow: hidden;">

        <div class="d-lg-flex">
            <div>
                <div class="col-lg-2 mb-0">
                    <h6 class="mb-0">Clients</h6>
                    <div class="d-flex">
                        <p class="font-weight-bolder text-xs">Clients</p>
                        <ul>
                            <li class="text-xs">List</li>
                        </ul>
                    </div>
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
                            <li><a class="dropdown-item border-radius-md" href="javascript:;"
                                    onclick="ajaxFilter(1)">Active</a></li>
                            <li><a class="dropdown-item border-radius-md" href="javascript:;"
                                    onclick="ajaxFilter(0)">InActive</a></li>
                            <li><a class="dropdown-item border-radius-md" href="javascript:;"
                                    onclick="ajaxFilter('all')">All</a></li>
                        </ul>
                    </div>
                    <div class="dropdown d-inline">
                        <a href="javascript:;" style="padding-bottom: 5px; padding-top: 5px;"
                            class="btn btn-outline-dark dropdown-toggle mb-0 " data-bs-toggle="dropdown"
                            id="navbarDropdownMenuLink2">
                            Filter By
                        </a>
                        <ul class="dropdown-menu dropdown-menu-lg-start px-2 py-3" aria-labelledby="navbarDropdownMenuLink2"
                            data-popper-placement="left-start">
                            <li><a class="dropdown-item border-radius-md" href="javascript:;"
                                    onclick="ajaxFilter(7)">onboarding-completed</a></li>
                            <li><a class="dropdown-item border-radius-md" href="javascript:;"
                                    onclick="ajaxFilter(5)">onboarding-pending</a></li>
                            <li><a class="dropdown-item border-radius-md" href="javascript:;"
                                    onclick="ajaxFilter('all')">All</a></li>
                        </ul>
                    </div>
                    <button type="button" style="background: #01de98;text-transform:"
                        class="btn bg-gradient-primary btn-sm mb-0" data-bs-toggle="modal" data-bs-target="#exampleModal">
                        Invite New Client</button>
                    <button type="button" style="background: #01de98;text-transform:"
                        class="btn bg-gradient-primary btn-sm mb-0" data-bs-toggle="modal"
                        data-bs-target="#registerManuallyModal">
                        Add Client</button>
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
                        <li class="nav-item">
                            <a class="nav-link" data-text="PendingCheckput" data-bs-toggle="tab"
                                href="#PendingCheckput">Pending Checkout(s)</a>
                        </li>
                    </ul>
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <!-- profile summary -->
                        <div class="tab-pane container active" id="registerClients">
                            <div class="row mt-3 mb-3">
                                <div class="card">
                                    <!-- </div> -->
                                    <div class="row  ">
                                        <div class="col-lg-12">

                                            <div class="table-responsive" id="filterClients">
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
                                                                        First Name
                                                                    </div>
                                                                </div>
                                                            </th>
                                                            <th class="text-xs font-weight-bolder"
                                                                style="text-transform: none;">Last Name
                                                            </th>
                                                            <th class="text-xs font-weight-bolder"
                                                                style="text-transform: none;">Contact #
                                                            </th>
                                                            <th class="text-xs font-weight-bolder"
                                                                style="text-transform: none;">Email</th>
                                                            <th class="text-xs font-weight-bolder"
                                                                style="text-transform: none;"> Status
                                                            </th>
                                                             <th class="text-xs font-weight-bolder"
                                                                style="text-transform: none;"> Client Type
                                                            </th>
                                                            <th class="text-xs font-weight-bolder"
                                                                style="text-transform: none;"> Onboarding
                                                            </th>
                                                            <th class="text-xs font-weight-bolder"
                                                                style="text-transform: none;"> Promotional SMS
                                                            </th>


                                                            <th class="text-xs font-weight-bolder"
                                                                style="text-transform: none;">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($data as $client)
                                                            @if ($client->is_paid == 1)
                                                                <tr>
                                                                    <td>
                                                                        <div>
                                                                            <div class="d-flex px-3 mb-0  ">
                                                                                <div class="form-check my-auto">
                                                                                    <input class="form-check-input"
                                                                                        type="checkbox" id="customCheck1">
                                                                                </div>
                                                                                <a
                                                                                    href="{{ route('client.show', encrypt($client->id)) }}">
                                                                                    <p
                                                                                        class="mb-0 py-1 mx-2 font-weight-normal text-xs text-dark">
                                                                                        {{ $client->first_name }}</p>
                                                                                </a>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                    <td class="  text-xs">{{ $client->last_name ?? 'NA' }}
                                                                    </td>
                                                                    <td class="text-xs text-dark">
                                                                        {{ $client->contact ?? 'NA' }}</td>
                                                                    <td class="text-xs text-dark">{{ $client->email }}</td>
                                                                    @if ($client->status == 1)
                                                                        <td class=" text-dark">
                                                                            <a
                                                                                href="{{ route('update.client.status', $client->id) }}">
                                                                                <button
                                                                                    class="badge border-none badge-success  px-2 py-2"
                                                                                    style="border:none;min-width:69px">Active</button></a>
                                                                        </td>
                                                                    @else
                                                                        <td class=" text-dark">
                                                                            <a
                                                                                href="{{ route('update.client.status', $client->id) }}">
                                                                                <button
                                                                                    class="badge border-none badge-danger px-2 py-2"
                                                                                    style="border:none">InActive</button>
                                                                            </a>
                                                                        </td>
                                                                    @endif
                                                                     <td class="text-dark">
                                                                        @if ($client->client_case_type == 'manual')
                                                                            <button
                                                                                class="badge border-none badge-danger  px-2 py-2"
                                                                                style="border:none;min-width:69px "
                                                                                onclick="UpdateClientCaseType(this, '{{ $client->id }}', '{{ $client->client_case_type }}')">Manual</button>
                                                                        @else
                                                                            <button
                                                                                class="badge border-none badge-success px-2 py-2"
                                                                                onclick="UpdateClientCaseType(this, '{{ $client->id }}', '{{ $client->client_case_type }}')"
                                                                                style="border:none; min-width:69px">Gavel</button>
                                                                        @endif
                                                                    </td>
                                                                    @if ($client->onboarding_completed_steps == 7)
                                                                        <td class=" text-dark">
                                                                            <button
                                                                                class="badge border-none badge-success  px-2 py-2"
                                                                                style="border:none;min-width:69px">Completed</button>
                                                                        </td>
                                                                    @else
                                                                        <td class=" text-dark">
                                                                            <button
                                                                                class="badge border-none badge-danger px-2 py-2"
                                                                                style="border:none">Pending</button>
                                                                        </td>
                                                                    @endif
                                                                    <td class=" text-dark">
                                                                        @if ($client->promotional_sms_status == 'yes')
                                                                            <button
                                                                                class="badge border-none badge-success  px-2 py-2"
                                                                                style="border:none;min-width:69px">Yes</button>
                                                                        @else
                                                                            <button
                                                                                class="badge border-none badge-danger px-2 py-2"
                                                                                style="border:none">No</button>
                                                                        @endif
                                                                    </td>

                                                                    <td class="align-middle text-center">
                                                                        <p class="text-xs font-weight-normal mb-0">
                                                                        <div class="dropstart">
                                                                            <a href="javascript:;" class="text-secondary"
                                                                                id="dropdownMarketingCard"
                                                                                data-bs-toggle="dropdown"
                                                                                aria-expanded="false">
                                                                                <i
                                                                                    class="material-icons text-xl">more_vert</i>
                                                                            </a>
                                                                            <ul class="dropdown-menu dropdown-menu-lg-start px-2 py-3"
                                                                                aria-labelledby="dropdownMarketingCard">
                                                                                <li class="d-flex"
                                                                                    onclick="editClient(this)"
                                                                                    data-edit="{{ $client }}">
                                                                                    <div
                                                                                        class="d-flex align-items-center py-1">
                                                                                        <div class="ms-2">
                                                                                            <h6
                                                                                                class="text-xs font-weight-normal my-auto">
                                                                                                Edit
                                                                                            </h6>
                                                                                        </div>
                                                                                    </div>
                                                                                </li>
                                                                                <li>
                                                                                    <a
                                                                                        href="{{ route('client.show', encrypt($client->id)) }}">
                                                                                        <div
                                                                                            class="d-flex align-items-center py-1">
                                                                                            <div class="ms-2">
                                                                                                <h6
                                                                                                    class="text-xs font-weight-normal my-auto">

                                                                                                    View
                                                                                                </h6>
                                                                                            </div>
                                                                                        </div>
                                                                                    </a>
                                                                                </li>

                                                                            </ul>
                                                                        </div>
                                                                        </p>
                                                                    </td>
                                                                </tr>
                                                            @endif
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
                                                                        First Name
                                                                    </div>
                                                                </div>
                                                            </th>
                                                            <th class="text-xs font-weight-bolder"
                                                                style="text-transform: none;">Last Name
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
                                                                                    {{ $client->fname }}</p>
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="  text-xs ps-4">{{ $client->lname ?? 'NA' }}
                                                                </td>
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
                                                                                                href="{{ route('admin.client.resend.invite', $client->id) }}">Resend
                                                                                                Invite</a>

                                                                                        </h6>
                                                                                    </div>
                                                                                </div>
                                                                            </li>
                                                                            <li>
                                                                                <div
                                                                                    class="d-flex align-items-center py-1">
                                                                                    <div class="ms-2">
                                                                                        <h6
                                                                                            class="text-xs font-weight-normal my-auto">
                                                                                            <form class="d-inline-block"
                                                                                                action="{{ route('admin.client.delete.invite', $client->id) }}"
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
                        <!--PendingCheckput-->
                        <div class="tab-pane container " id="PendingCheckput">
                            <div class="row mt-3 mb-3">
                                <div class="card">
                                    <!-- </div> -->
                                    <div class="row  ">
                                        <div class="col-lg-12">

                                            <div class="d-lg-flex">
                                                <div>

                                                </div>
                                                <div class="ms-auto my-auto mt-lg-0 ">
                                                    <div class="ms-auto my-auto">
                                                        <a href="{{ route('admin.delete.all.pending_checkout_users') }}">
                                                            <button type="button"
                                                                class="btn bg-gradient-danger btn-sm mb-2 mt-2">
                                                                Delete all Pending Checkout(s)</button>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table-responsive" id="filterClients">
                                                <table class="table align-items-center mb-0" id="products-list">
                                                    <thead
                                                        style="background-color: #F4F6F8;border-radius: 10px !important;">
                                                        <tr>
                                                            <th class="text-xs font-weight-bolder  "
                                                                style="text-transform: none;">
                                                                <div>
                                                                    <div class="d-flex px-3 mb-0  ">

                                                                        First Name
                                                                    </div>
                                                                </div>
                                                            </th>
                                                            <th class="text-xs font-weight-bolder"
                                                                style="text-transform: none;">Last Name
                                                            </th>
                                                            <th class="text-xs font-weight-bolder"
                                                                style="text-transform: none;">Contact #
                                                            </th>
                                                            <th class="text-xs font-weight-bolder"
                                                                style="text-transform: none;">Email</th>

                                                            <th class="text-xs font-weight-bolder"
                                                                style="text-transform: none;"> Payment Status
                                                            </th>
                                                            <th class="text-xs font-weight-bolder"
                                                                style="text-transform: none;">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($pending_check_outs as $client)
                                                            {{-- @if ($client->is_paid != 1) --}}
                                                            <tr>
                                                                <td>
                                                                    <div>
                                                                        <div class="d-flex px-3 mb-0  ">

                                                                            <a href="javascript:;" {{-- href="{{ route('client.show', encrypt($client->id)) }}" --}}>
                                                                                <p
                                                                                    class="mb-0 py-1 mx-2 font-weight-normal text-xs text-dark">
                                                                                    {{ $client->first_name }}</p>
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="  text-xs">{{ $client->last_name ?? 'NA' }}
                                                                </td>
                                                                <td class="text-xs text-dark">
                                                                    {{ $client->contact ?? 'NA' }}</td>
                                                                <td class="text-xs text-dark">{{ $client->email }}
                                                                </td>
                                                                <td class=" text-dark">
                                                                    @if ($client->is_paid == 1)
                                                                        <button
                                                                            class="badge border-none badge-success  px-2 py-2"
                                                                            style="border:none;min-width:69px">Paid</button>
                                                                    @else
                                                                        <button
                                                                            class="badge border-none badge-danger px-2 py-2"
                                                                            style="border:none">Un Paid</button>
                                                                    @endif

                                                                </td>

                                                                <td class="align-middle text-center">
                                                                    {{-- <a href=""
                                                                        data-bs-toggle="tooltip"
                                                                        data-bs-original-title="Preview product">
                                                                        <i class="material-icons text-danger position-relative text-lg" title="Delete User">delete</i>
                                                                    </a> --}}
                                                                    <form class="d-inline-block"
                                                                        action="{{ route('client.destroy', $client->id) }}"
                                                                        method="POST">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="submit"
                                                                            class=" show-alert-delete-box px-0 border-0"
                                                                            id="delete"> <i
                                                                                class="material-icons text-danger position-relative text-lg"
                                                                                title="Delete User">delete</i>

                                                                        </button>
                                                                    </form>
                                                                </td>
                                                            </tr>
                                                            {{-- @endif --}}
                                                        @endforeach
                                                    </tbody>

                                                </table>
                                                {{ $pending_check_outs->links() }}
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
                    <h5 class="modal-title font-weight-normal" id="exampleModalLabel">Invite New Client</h5>
                    <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('client.store') }}" method="POST">
                        @csrf
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">First Name<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline">
                                <input type="text" class="form-control" name="fname" required autocomplete="off">
                            </div>
                        </div>
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">Last Name<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline">
                                <input type="text" class="form-control" name="lname" required autocomplete="off">
                            </div>
                        </div>
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">Contact<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline">
                                <input type="text" class="form-control" name="contact" required autocomplete="off">
                            </div>
                        </div>
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">Email<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline">
                                <input type="email" class="form-control" name="email" required autocomplete="off">
                            </div>
                        </div>

                        <div class="modal-footer ">
                            <button type="submit" style="margin-bottom:0px ;    margin-top: 4px;"
                                data-bs-dismiss="modal" aria-label="Close"
                                class="btn btn-sm py-2  btn_base_color text-white">Send
                                Invite</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="registerManuallyModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-weight-normal" id="exampleModalLabel">Add New Client</h5>
                    <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('admin.client.store_manually') }}" method="POST">
                        @csrf
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">First Name<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline">
                                <input type="text" class="form-control" name="fname" required autocomplete="off">
                            </div>
                        </div>
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">Last Name<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline">
                                <input type="text" class="form-control" name="lname" required autocomplete="off">
                            </div>
                        </div>
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">Contact<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline">
                                <input type="text" class="form-control" name="contact" required autocomplete="off">
                            </div>
                        </div>
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">Email<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline">
                                <input type="email" class="form-control" name="email" required autocomplete="off">
                            </div>
                        </div>
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">Plan<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline">

                                <select class="form-control" name="package_id" required>
                                    <option value="{{ basicPlan()->id }}">{{ basicPlan()->name }}</option>
                                    <option value="{{ premiumPlan()->id }}">{{ premiumPlan()->name }}</option>

                                </select>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">Register type<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline">

                                <select class="form-control" name="register_type" required>
                                    <option value="payroll">Payroll</option>
                                    <option value="check">Check</option>

                                </select>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">Employer/Group name</h6>
                            <div class="input-group input-group-outline">
                                <input type="text" class="form-control" name="employer_group_name"
                                    autocomplete="off">
                            </div>
                        </div>
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">Description</h6>
                            <div class="input-group input-group-outline">
                                {{-- <input type="text" class="form-control" name="employer_group_name" autocomplete="off"> --}}
                                <textarea class="form-control" name="description" id="description" cols="30" rows="5"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer ">
                            <button type="submit" style="margin-bottom:0px ;  margin-top: 4px;" data-bs-dismiss="modal"
                                aria-label="Close" class="btn btn-sm py-2  btn_base_color text-white">Send
                                Invite</button>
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
                    <h5 class="modal-title font-weight-normal" id="exampleModalLabel">Edit Client</h5>
                    <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('admin.client.update') }}" method="POST">
                        @csrf
                        <input type="hidden" class="form-control" id="edit_id" name="id">
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">First Name<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline">
                                <input type="text" class="form-control" id="edit_fname" name="first_name" required
                                    autocomplete="off">
                            </div>
                        </div>
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">Last Name<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline">
                                <input type="text" class="form-control" id="edit_lname" name="last_name" required
                                    autocomplete="off">
                            </div>
                        </div>
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">Contact<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline">
                                <input type="text" class="form-control" id="edit_contact" name="contact" required
                                    autocomplete="off">
                            </div>
                        </div>
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">Email<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline">
                                <input type="email" class="form-control" id="edit_email" name="email" required>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">Location<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline">
                                <input type="text" class="form-control" id="edit_address" name="address"
                                    autocomplete="off">
                            </div>
                        </div>
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">Promotional SMS Status<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline">
                                <select class="form-control" name="promotional_sms_status"
                                    id="edit_promotional_sms_status">
                                    <option value="yes">Yes</option>
                                    <option value="no">No</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">Plan<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline">
                                <select class="form-control" name="package_id" id="edit_plan">
                                    <option value="{{ basicPlan()->id }}">{{ basicPlan()->name }}</option>
                                    <option value="{{ premiumPlan()->id }}">{{ premiumPlan()->name }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer ">
                            <button type="submit" style="margin-bottom:0px ;    margin-top: 4px;"
                                class="btn btn-sm py-2  btn_base_color text-white">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!------------------case advancing type modal------->
    <div class="modal fade" id="caseAdvancingTypeModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sl" role="document">
            <div class="modal-content ">
                <div class="d-flex justify-content-end">
                </div>
                <div class="modal-body pb-0 px-0 " style="background-color: #8ed3e9">
                    <div class="row px-4">
                        <div class="d-flex justify-content-center">
                            <span class="material-symbols-outlined text-warning" style="font-size:60px;">
                                sentiment_satisfied
                            </span>
                        </div>
                        <h3 class=" text-center " style="color: #0079a0 !important">Are you sure</h3>
                         <p class="mb-3 d-none text-sm" style="color: #0079a0" id="manualNote">You want to update this case to the manual case document advancing flow .</p>
                        <div id="gavelNote" class="d-none">
                        <p class="mb-3 text-sm" style="color: #0079a0">You want to update this case to the new document automation flow .</p>
                        <p class=" pt-0 text-sm" style="color:#0079a0" >
                            VERY IMPORTANT: Please contact the client to input missing <span class="fw-bold">Onboarding</span>
                            data required in the new document automation flow. The areas that need new information are <span class="fw-bold">Who Gets What</span>
                            and <span class="fw-bold">Advanced Directives - Life Sustaining Measures</span>.
                        </p>
                        </div>
                    </div>
                    <form action="{{route('admin.client.update.case.type')  }}" method="POST">
                        @csrf
                        <input type="hidden" name="id" class="" id="edit_client_id">
                        <input type="hidden" name="client_case_type" class="" id="edit_case_type">
                        <div class="d-flex gap-3 justify-content-end pe-3">

                            <button class="btn btn-info" aria-label="Close" data-bs-toggle="modal">Yes do it</button>
                            <button type="button" class="btn btn-warning" data-bs-dismiss="modal" aria-label="Close"
                                data-bs-toggle="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        function editClient(val) {
            data = $(val).attr('data-edit');
            data = JSON.parse(data);

            $('#edit_id').val(data.id);
            $('#edit_fname').val(data.first_name);
            $('#edit_lname').val(data.last_name);
            $('#edit_email').val(data.email);
            $('#edit_contact').val(data.contact);
            $('#edit_address').val(data.address);
            $('#edit_plan').val(data.package_id).trigger('change');
            $('#edit_promotional_sms_status').val(data.promotional_sms_status).trigger('change');
            $('#editModal').modal('show');
        };
    </script>
    <script>
        function ajaxFilter(status) {

            var url = "{{ route('client.ajax.filter', ':status') }}";
            url = url.replace(':status', status);
            $.ajax({
                type: 'get',
                url: url,
                success: function(result) {
                    $("#filterClients").html(result);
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
    <script>
        function UpdateClientCaseType(val, id, type) {
            $('#caseAdvancingTypeModal').modal('show');

            if (type == 'manual') {
                $('#gavelNote').removeClass('d-none');
                 $('#manualNote').addClass('d-none');
            } else {
                $('#manualNote').removeClass('d-none');
                $('#gavelNote').addClass('d-none');
            }

            $('#edit_client_id').val(id);
            $('#edit_case_type').val(type);

        }
    </script>
@endsection
