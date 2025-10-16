@extends('layouts.portal.master')
@section('title')
    Clients
@endsection
@section('type')
    Admin
@endsection
@section('style')
    <style>
        .invoice-card {
            background-color: #F7FAFD;
            padding: 1rem 1.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            margin-bottom: 1rem;
            border: 2px solid transparent;
        }

        .btn:hover:focus {
            background-color: #28a745;
            color: white;
        }

        .invoice-card.active {
            border-color: #007bff;
            /* Blue border */
        }

        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 0.5rem;
            font-weight: 550;
            font-weight: 450 !important;
        }

        .invoice-id {
            font-weight: bold;
            color: #333;
            font-size: small;
        }

        .invoice-date {
            font-size: 0.9rem;
            color: #888;
        }

        .invoice-details {

            font-size: 0.95rem;
            color: #333;
            font-weight: 500;
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }

        .btn-accept {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 5px 15px;
            border-radius: 5px;
        }

        .btn-reject {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 5px 15px;
            border-radius: 5px;
        }

        @media (max-width: 576px) {
            .invoice-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }

            .action-buttons {
                flex-direction: column;
                width: 100%;
            }

            .btn-accept,
            .btn-reject {
                width: 100%;
            }

            .invoice-details {
                margin-top: -10px;
                font-size: 0.95rem;
                color: #333;
            }
        }
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/order-grey-icon.png') }}" alt="Dashboard Icon" />
            </li>
            <li class="breadcrumb-item text-dark ">Clients</li>
        </ol>

    </nav>
@endsection
@section('content')
    <div class="container-fluid py-2">
        <div class="row g-4 ">
            <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-4">
                <div class="card h-60  " style="box-shadow: 0px 20px 27px #0000000d">
                    <div class="card-body " aria-hidden="true" data-bs-toggle="modal" class="cursor-pointer"
                        data-bs-target="#totalInvoicesModal">
                        <div class="row">
                            <div class="col-9 col-sm-9 col-md-9 col-lg-9 col-xl-9 mt-2 me-md-3 ">
                                <p class="text-sm text-capitalize font-weight-bold" style="font-size: 19px">
                                    Total Client Requests
                                </p>
                                <div class="numbers">
                                    <h5 class="font-weight-bolder mb-0" style="font-size: 30px">
                                        {{ $pendingCount }}

                                    </h5>
                                </div>
                            </div>
                            <div class="col-xl-2 col-md-2 me-md-1 mt-4">
                                <div
                                    class="icon icon-shape bg-warning shadow text-center align-items-center border-radius-md d-flex justify-content-center">
                                    <img src="{{ asset('portal/assets/images/document.png') }}" class="text-center" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-4">
                <div class="card h-60 " style="box-shadow: 0px 20px 27px #0000000d">
                    <div class="card-body ">
                        <div class="row">
                            <div class="col-9 col-sm-9 col-md-9 col-lg-9 col-xl-9 mt-2 me-md-3 ">
                                <p class="text-sm text-capitalize font-weight-bold" style="font-size: 19px">
                                    Approved Client Requests
                                </p>
                                <div class="numbers">
                                    <h5 class="font-weight-bolder mb-0" style="font-size: 30px">
                                        {{ $activeCount }}

                                    </h5>
                                </div>
                            </div>
                            <div class="col-xl-2 col-md-2 me-md-1 mt-4">
                                <div
                                    class="icon icon-shape bg-success shadow text-center align-items-center border-radius-md d-flex justify-content-center">
                                    <img src="{{ asset('portal/assets/images/document.png') }}" class="text-center" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-4">
                <div class="card h-60 " style="box-shadow: 0px 20px 27px #0000000d">
                    <div class="card-body ">
                        <div class="row">
                            <div class="col-9 col-sm-9 col-md-9 col-lg-9 col-xl-9 mt-2 me-md-3 ">
                                <p class="text-sm text-capitalize font-weight-bold" style="font-size: 19px">
                                    Rejected Client Requests
                                </p>
                                <div class="numbers">
                                    <h5 class="font-weight-bolder mb-0" style="font-size: 30px">
                                        {{ $inactiveCount }}

                                    </h5>
                                </div>
                            </div>
                            <div class="col-xl-2 col-md-2 me-md-1 mt-4">
                                <div
                                    class="icon icon-shape bg-danger shadow text-center align-items-center border-radius-md d-flex justify-content-center">
                                    <img src="{{ asset('portal/assets/images/document.png') }}" class="text-center" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        @if (session()->has('success'))
            <div class="alert alert-success alert-dismissible text-white" role="alert">
                <span class="text-sm"><b>Success!</b> {{ session('success') ?? 'Success' }}</span>
                <button type="button" class="btn-close text-lg py-3 opacity-10" data-bs-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
        <div class="card p-4 mt-3">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h5 class="mb-0">Clients</h5>
                </div>

            </div>
            <div class="table-responsive">
                <table class="table table-flush" id="products-list">
                    <thead class="thead-light">
                        <tr>
                            <th class="text-dark opacity-9">ID</th>
                            <th class="text-dark opacity-9">CUSTOMER NAME</th>
                            <th class="text-dark opacity-9">EMAIL</th>
                            <th class="text-dark opacity-9">CONTACT NO</th>
                            <th class="text-dark opacity-9">ADDRESS</th>
                            <th class="text-dark opacity-9">BUSINESS LOCATION</th>
                            <th class="text-dark opacity-9">BUSINESS TYPE</th>
                            <th class="text-dark opacity-9">STATUS</th>
                            <th class="text-dark opacity-9">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($clients->count() > 0)
                            @foreach ($clients as $key => $client)
                                <tr>
                                    <td class="text-sm">{{ $loop->iteration }}</td>
                                    <td class="text-sm">{{ $client->first_name }} {{ $client->last_name }}</td>
                                    <td class="text-sm">{{ $client->email }}</td>
                                    <td class="text-sm">{{ $client->phone }}</td>
                                    <td class="text-sm">{{ $client->address }}</td>
                                    <td class="text-sm">{{ $client->businessInformation?->address }}</td>
                                    <td class="text-sm">{{ $client->businessInformation?->type }}</td>

                                    @php
                                        $statusMap = [
                                            'pending' => ['label' => 'Pending', 'class' => 'warning'],
                                            'active' => ['label' => 'Accepted', 'class' => 'success'],
                                            'inactive' => ['label' => 'Rejected', 'class' => 'danger'],
                                        ];
                                        $statusValue = $client->status ?? 'unknown';
                                        $status = $statusMap[strtolower($statusValue)] ?? [
                                            'label' => ucfirst($statusValue),
                                            'class' => 'secondary',
                                        ];
                                    @endphp

                                    <td class="text-sm">
                                        <span class="badge bg-{{ $status['class'] }} w-md-100">
                                            {{ $status['label'] }}
                                        </span>
                                    </td>

                                    <td class="text-sm">
                                        <a href="{{ route('admin.clients.view', $client->id) }}"
                                            class="text-decoration-none">
                                            <span class="badge bg-info me-3">
                                                <i class="fas fa-eye fa-sm"></i>
                                            </span>
                                        </a>
                                        <button class="badge ms-2 bg-danger" data-bs-toggle="modal"
                                            data-bs-target="#deleteModal" data-client-id="{{ $client->id }}"
                                            data-client-name="{{ $client->first_name }} {{ $client->last_name }}">
                                            <i class="fa-solid fa-trash text-sm"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        @endif

                    </tbody>

                </table>
            </div>
        </div>

        <div class="modal fade" id="totalInvoicesModal" tabindex="-1" aria-labelledby="addContentModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="overflow: hidden; border: none">
                    <div class="modal-header d-flex justify-content-between align-items-center">
                        <h5 class="modal-title" id="addContentModalLabel">Total Client Requests
                            ({{ count($pendingClients) }})</h5>
                        <img src="{{ asset('portal/assets/images/close-icon.png') }}" data-bs-dismiss="modal"
                            aria-label="Close" style="cursor: pointer" alt="Close" />
                    </div>
                    <div class="modal-body">
                        @forelse($pendingClients as $client)
                            <div class="invoice-card mb-3">
                                <div class="invoice-header" style="font-weight: 500 !important;">
                                    <span class="invoice-details">{{ $client->first_name }}
                                        {{ $client->last_name }}</span>
                                    <div class="text-end">
                                        <span class="invoice-id">
                                            Business Type:
                                            <strong>{{ $client->businessInformation?->type ?? 'N/A' }}</strong>
                                        </span><br />
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center flex-wrap">
                                    <div class="invoice-details">
                                        <span>
                                            {{ $client->email }}<br />
                                            {{ $client->businessInformation?->address }}, {{ $client->phone }}
                                        </span>
                                    </div>
                                    <div class="action-buttons ms-auto">
                                        <button class="btn btn-accept"
                                            onclick="updateClientStatus({{ $client->id }}, 'active', this)">
                                            Accept
                                        </button>
                                        <button class="btn btn-reject"
                                            onclick="updateClientStatus({{ $client->id }}, 'inactive', this)">
                                            Reject
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4">
                                <p>No pending client requests found</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="addContentModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="overflow: hidden; border: none">
                    <div class="d-flex flex-column align-items-center pt-5 pb-3 px-3">
                        <img src="{{ asset('portal/assets/images/checked.png') }}" alt="" class="w-20" />
                        <b class="mb-0 mt-3 text-dark" style=" font-size: 22px; text-align: center;    font-weight: 600;">
                            "Invoice request has been accepted <br /> Successfully"
                        </b>
                    </div>
                    <div style="background-color: white; width: 100%"
                        class="d-flex justify-content-center py-3 align-items-center gap-10">
                        <button type="button" class="btn w-30  btn-info" data-bs-toggle="modal" class="cursor-pointer"
                            data-bs-target="#paynowModal">
                            Continue
                        </button>

                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="paynowModal" tabindex="-1" aria-labelledby="addContentModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="overflow: hidden; border: none">
                    <div class="modal-header d-flex justify-content-between align-items-center">
                        <h5 class="modal-title" id="addContentModalLabel">Reject Request</h5>
                        <img src="{{ asset('portal/assets/images/close-icon.png') }}" data-bs-dismiss="modal"
                            aria-label="Close" style="cursor: pointer" alt="" />
                    </div>
                    <div class="modal-body mb-3">
                        <form>
                            <label for="">Pay Now</label>
                            <input type="text" class="form-control" placeholder="Enter (%)" />

                        </form>
                    </div>
                    <div class="modal-footer mb-2" style="border-top: 0">
                        <button type="button" class="btn btn-info" data-bs-dismiss="modal" aria-label="Close"
                            data-bs-toggle="modal" class="cursor-pointer" data-bs-target="#confirmModal">

                            Pay Now
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="addContentModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style=" overflow: hidden; border: none">
                    <div class="d-flex flex-column align-items-center pt-5 pb-3 px-3">
                        <img src="{{ asset('portal/assets/images/checked.png') }}" alt="" class="w-20" />
                        <b class="mb-0 mt-3 text-dark" style=" font-size: 22px; text-align: center;    font-weight: 600;">
                            Are you sure you want to pay off<br /> the advance amount <b>$50?</b>"
                        </b>
                    </div>
                    <div style="background-color: white; width: 100%"
                        class="d-flex justify-content-center py-3 align-items-center gap-2">
                        <p class="mb-0   btn btn-lg btn-outline-danger" style="color: #DF4861;cursor: pointer;"
                            data-bs-dismiss="modal" aria-label="Close">
                            No</p>
                        <p class="mb-0 btn btn-lg  bg-info   " style="color:#fff;cursor: pointer;"
                            data-bs-dismiss="modal" aria-label="Close">Yes
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>




    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="overflow: hidden; border: none">
                <form id="deleteForm" method="POST">
                    @csrf
                    <div class="d-flex flex-column align-items-center pt-5 pb-3 px-3">
                        <img src="{{ asset('portal/assets/images/delete.png') }}" alt="" class="w-20" />
                        <b class="mb-0 my-4 text-dark" style="font-size: 22px; text-align: center; font-weight: 600;">
                            Are you sure you want to delete <br /> the Client <b id="clientName"></b>
                        </b>
                    </div>
                    <div style="background-color: white; width: 100%"
                        class="d-flex justify-content-center pb-3 my-4 align-items-center gap-2">
                        <button type="button" class="mb-0 btn btn-lg btn-outline-danger" style="color: #DF4861;"
                            data-bs-dismiss="modal">
                            No
                        </button>
                        <button type="submit" class="mb-0 btn btn-lg bg-info" style="color:#fff;">
                            Yes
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
    </script>
    <script>
        function updateClientStatus(clientId, status, buttonElement) {
            // Disable the clicked button and show processing state
            const buttons = buttonElement.closest('.action-buttons').querySelectorAll('button');
            buttons.forEach(btn => {
                btn.disabled = true;
                btn.innerHTML = btn === buttonElement ?
                    '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...' :
                    'Please wait...';
            });

            fetch('{{ route('admin.clients.change.status') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        client_id: clientId,
                        status: status
                    })
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        Toaster.show(data.message || 'Status updated successfully', {
                            type: 'success',
                            title: '<strong>Success!</strong>',
                            icon: '<i class="fas fa-check"></i>',
                            duration: 3000,
                            dismissible: true,
                            onHide: () => {
                                window.location.reload();
                            }
                        });
                    } else {
                        throw new Error(data.message || 'Failed to update status');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Toaster.show(error.message || 'An error occurred', {
                        type: 'danger',
                        title: '<strong>Error!</strong>',
                        icon: '<i class="fas fa-times"></i>',
                        duration: 5000,
                        dismissible: true
                    });

                    // Re-enable buttons after error
                    buttons.forEach(btn => {
                        btn.disabled = false;
                        btn.innerHTML = btn.classList.contains('btn-accept') ? 'Accept' : 'Reject';
                    });
                });
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deleteModal = document.getElementById('deleteModal');

            deleteModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const clientId = button.getAttribute('data-client-id');
                const clientName = button.getAttribute('data-client-name');

                const modalTitle = deleteModal.querySelector('#clientName');
                const deleteForm = deleteModal.querySelector('#deleteForm');

                modalTitle.textContent = `"${clientName}"`;
                deleteForm.action = "{{ route('admin.clients.destroy', ':id') }}".replace(':id', clientId);
            });
        });
    </script>
@endsection
