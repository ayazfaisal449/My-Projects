@extends('layouts.portal.master')
@section('title')
    Reporting
@endsection
@section('type')
    Admin
@endsection
@section('style')
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/order-grey-icon.png') }}" alt="settings Icon" />
            </li>
            <li class="breadcrumb-item text-dark ">Reporting</li>
        </ol>

    </nav>
@endsection
@section('content')
    <div class="container-fluid pb-5 ">
        <div class="row ">
            <div class="col-12">
                <div style="
                background-color: #f5f5f5;
                border-radius: 50px;
                width:fit-content;
              "
                    class=" col-12  d-flex flex-wrap p-2">
                    <button class="btn mb-0" onclick="window.location.href = '{{ route('admin.reporting.invoices') }}'"
                        style="background-color: transparent; box-shadow: none">
                        Invoices
                    </button>
                    <button class="btn mb-0 active custom-btn" style="background-color: transparent; box-shadow: none"
                        onclick="window.location.href = '{{ route('admin.reporting.clients') }}'">
                        Clients
                    </button>
                    <button class="btn mb-0" style="background-color: transparent; box-shadow: none"
                        onclick="window.location.href = '{{ route('admin.reporting.payments') }}'">
                        Payments
                    </button>
                </div>
                <div class="card p-4 mt-3">
                    <div class="card-header p-0 d-flex flex-wrap justify-content-between align-items-center ">
                        <h6 class="mb-0" style="width: fit-content;">Clients</h6>
                        <div class="d-flex flex-wrap  align-items-center gap-2">

                            <button type="button" class="btn btn-info"
                                onclick="window.location.href = '{{ route('admin.reporting.export', ['type' => 'client']) }}'">
                                <i class="fa-solid fa-file-import me-2"></i>Export
                            </button>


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
                                    <th class="text-dark opacity-9">REQUEST STATUS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($clients->isEmpty())
                                    <tr>
                                        <td colspan="8" class="text-center">No Clients Found</td>
                                    </tr>
                                @else
                                    @foreach ($clients as $key => $client)
                                        <tr>
                                            <td class="text-sm">{{ $key + 1 }}</td>
                                            <td class="text-sm">{{ $client->first_name }} {{ $client->last_name }}</td>
                                            <td class="text-sm">{{ $client->email }}</td>
                                            <td class="text-sm">{{ $client->phone ?? 'N/A' }}</td>
                                            <td class="text-sm">
                                                @if ($client->businessInformation)
                                                    {{ $client->businessInformation->address }},
                                                    {{ $client->businessInformation->city }},
                                                    {{ $client->businessInformation->state }},
                                                    {{ $client->businessInformation->zip_code }}
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                            <td class="text-sm">
                                                @if ($client->businessInformation)
                                                    {{ $client->businessInformation->address }},
                                                    {{ $client->businessInformation->city }}
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                            <td class="text-sm">
                                                @if ($client->businessInformation)
                                                    {{ $client->businessInformation->type ?? 'N/A' }}
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                            <td class="text-sm">
                                                @php
                                                    $statusText = $client->status;
                                                    $statusClass = 'info';

                                                    if ($client->status == 'active') {
                                                        $statusText = 'Accepted';
                                                        $statusClass = 'success';
                                                    } elseif ($client->status == 'inactive') {
                                                        $statusText = 'Rejected';
                                                        $statusClass = 'danger';
                                                    }
                                                @endphp
                                                <span class="badge badge-{{ $statusClass }} w-80">
                                                    {{ $statusText }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif

                            </tbody>
                        </table>
                    </div>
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
@endsection
