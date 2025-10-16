@extends('layouts.portal.master')
@section('title')
    Connections Requests
@endsection
@section('type')
    Admin
@endsection
@section('style')
    <style>
        .form-select option:hover,
        .form-select option:focus {
            background-color: green !important;
            color: white;
        }

        .status-indicator {
            width: 10px;
            height: 10px;
            border-radius: 20px;
        }

        .card-header {
            overflow-x: auto;
            white-space: nowrap;
        }

        .form-group {
            flex-shrink: 0;
        }

        .popover {
            background-color: #D9EDFF !important;
            /* Blue background */
            color: #343434 !important;
            /* White text */
            border-radius: 8px;
            /* Rounded corners */
            border: none !important;
        }

        .popover-header {
            background-color: #D9EDFF !important;
            /* Darker blue for header */
            color: #343434 !important;
            border-bottom: none !important;
        }

        .popover-body {
            background-color: #D9EDFF !important;
            /* Same blue as popover */
            color: #343434 !important;
        }

        /* Arrow color */
        .popover.bs-popover-right>.popover-arrow::before {
            border-right-color: #D9EDFF !important;
        }

        .popover.bs-popover-right>.popover-arrow::after {
            border-right-color: #D9EDFF !important;
        }

        .settings-tooltip {
            position: relative;
            display: inline-block;
        }

        .settings-tooltip .tooltip-menu {
            display: none;
            position: absolute;
            top: 100%;
            /* position below the icon */
            right: 0;
            background-color: #fff;
            border-radius: 50px;
            box-shadow: -20px 20px 40px #00000029;
            z-index: 999;
            padding: 10px 20px;
            white-space: nowrap;
        }

        .settings-tooltip:hover .tooltip-menu {
            display: block;
        }

        .tooltip-menu a {
            text-decoration: none;
            color: #14141436;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .tooltip-menu a span {
            color: #000;
        }
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/order-grey-icon.png') }}" alt="settings Icon" />
            </li>
            <li class="breadcrumb-item text-dark ">Connections Requests</li>
        </ol>

    </nav>
@endsection
@section('content')
    <div class="container-fluid py-2">
        <div class="card p-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h5 class="mb-0">Connection Requests</h5>
                </div>

            </div>
            <div class="table-responsive">
                <table class="table table-flush h-400" id="products-list">
                    <thead class="thead-light">
                        <tr>
                            <th class="text-dark opacity-9">ID</th>
                            <th class="text-dark opacity-9">CLIENT NAME</th>
                            <th class="text-dark opacity-9">BROKER CODE</th>
                            <th class="text-dark opacity-9">BROKER NAME</th>
                            <th class="text-dark opacity-9">REQUESTS STATUS</th>
                            <th class="text-dark opacity-9">ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($brokers->count() > 0)
                            @foreach ($brokers as $index => $broker)
                                <tr>
                                    <td class="text-sm">{{ $index + 1 }}</td>
                                    <td class="text-sm">{{ $broker->user?->first_name }} {{ $broker->user?->last_name }}
                                    </td>
                                    <td class="text-sm">{{ $broker->code }}</td>
                                    <td class="text-sm">{{ $broker->name }}</td>
                                    <td class="text-sm">
                                        <span
                                            class="badge badge-{{ $broker->status == 'approved' ? 'success' : ($broker->status == 'pending' ? 'warning' : 'danger') }} w-md-60">
                                            {{ ucfirst($broker->status) }}
                                        </span>
                                    </td>

                                    <td class="">
                                        @if ($broker->status == 'pending')
                                            <span class="badge badge-sm cursor-pointer" style="background-color: #138203;"
                                                onclick="showAcceptModal({{ $broker->id }})">
                                                <i class="fa fa-check" aria-hidden="true"></i>
                                            </span>
                                            <span class="badge badge-danger badge-sm cursor-pointer"
                                                onclick="showRejectModal({{ $broker->id }})">
                                                <i class="fa fa-times" aria-hidden="true"></i>
                                            </span>
                                        @endif
                                    </td>

                                </tr>
                            @endforeach
                        @endif


                    </tbody>

                </table>
            </div>
        </div>
        <!-- Accept Modal - Added form and dynamic elements -->
        <div class="modal fade" id="acceptModal" tabindex="-1" aria-labelledby="acceptModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="overflow: hidden; border: none">
                    <form id="acceptForm" method="POST">
                        @csrf
                        <input type="hidden" name="broker_id" id="accept_broker_id">
                        <div class="d-flex flex-column align-items-center pt-5 pb-3 px-3">
                            <img src="{{ asset('portal/assets/images/checked.png') }}" alt="" class="w-20" />
                            <b class="mb-0 mt-3 text-dark" style="font-size: 22px; text-align: center; font-weight: 600;">
                                Are you sure you want to accept<br />this connection request?
                            </b>
                        </div>
                        <div style="background-color: white; width: 100%"
                            class="d-flex justify-content-center py-3 align-items-center gap-4">
                            <button type="button" class="btn w-30 btn-secondary" data-bs-dismiss="modal">
                                Cancel
                            </button>
                            <button type="submit" class="btn w-30 btn-info">
                                Confirm
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="overflow: hidden; border: none">
                    <div class="modal-header d-flex justify-content-between align-items-center">
                        <h5 class="modal-title" id="rejectModalLabel">Reject Request</h5>
                        <img src="{{ asset('portal/assets/images/close-icon.png') }}" data-bs-dismiss="modal"
                            aria-label="Close" style="cursor: pointer" alt="" />
                    </div>
                    <form id="rejectForm" method="POST">
                        @csrf
                        <input type="hidden" name="broker_id" id="broker_id">
                        <div class="modal-body">
                            <label for="reject_reason">Note</label>
                            <textarea name="reject_reason" id="reject_reason" placeholder="Note" rows="5" class="form-control" required></textarea>
                        </div>
                        <div class="modal-footer" style="border-top: 0">
                            <button type="submit" class="btn btn-info">
                                Send
                            </button>
                        </div>
                    </form>
                </div>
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
        if (document.querySelector('.datetimepicker')) {
            flatpickr('.datetimepicker', {
                allowInput: true
            }); // flatpickr
        }
    </script>
    <script>
        function showAcceptModal(brokerId) {
            document.getElementById('accept_broker_id').value = brokerId;
            new bootstrap.Modal(document.getElementById('acceptModal')).show();
        }

        function showRejectModal(brokerId) {
            document.getElementById('broker_id').value = brokerId;
            new bootstrap.Modal(document.getElementById('rejectModal')).show();
        }

        // Handle accept form submission
        document.getElementById('acceptForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const brokerId = formData.get('broker_id');
            const url = `{{ route('admin.connections.requests.accept', ['broker' => ':broker']) }}`.replace(
                ':broker',
                brokerId);
            fetch(url, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Close the modal
                        bootstrap.Modal.getInstance(document.getElementById('acceptModal')).hide();

                        Toaster.show('Connection request accepted successfully', {
                            type: 'success',
                            title: '<strong>Success!</strong>',
                            icon: '<i class="fa fa-check"></i>',
                            duration: 5000,
                            dismissible: true,
                            onHide: () => {
                                window.location.reload();
                            }
                        });

                    }
                });
        });

        // Reject form handler remains the same as before
        document.getElementById('rejectForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);

            fetch('{{ route('admin.connections.requests.reject') }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        bootstrap.Modal.getInstance(document.getElementById('rejectModal')).hide();
                        Toaster.show('Connection request rejected successfully', {
                            type: 'success',
                            title: '<strong>Success!</strong>',
                            icon: '<i class="fa fa-check"></i>',
                            duration: 5000,
                            dismissible: true,
                            onHide: () => {
                                window.location.reload();
                            }
                        })

                    }
                });
        });
    </script>
@endsection
