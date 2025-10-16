@extends('layouts.portal.master')
@section('title')
    Invoices
@endsection
@section('type')
    Client
@endsection
@section('style')
    <style>
        .bg-purple {
            background-color: #72009B;
        }
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/order-grey-icon.png') }}" alt="Dashboard Icon" />
            </li>
            <li class="breadcrumb-item text-dark ">Invoices</li>
        </ol>

    </nav>
@endsection
@section('content')
    @if (session('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>
    @endif
    <div class="container-fluid py-2">
        <div class="card p-4 ">
            <div class="d-lg-flex">
                <div>
                    <h5 class="mb-0">Invoices</h5>
                </div>

                <div class="ms-auto">
                    <div>

                        <button type="button" class="btn   mb-0 btn-info"
                            onclick="window.location.href = '{{ route('client.invoices.create') }}'">
                            Upload Invoice
                        </button>

                    </div>

                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-flush" id="products-list">
                    <colgroup>
                        <col style="width: 10%;">
                        <col style="width: 20%;">
                        <col style="width: 20%;">
                        <col style="width: 20%;">
                        <col style="width: 20%;">
                        <col style="width: 20%;">
                        <col style="width: 20%;">
                        <col style="width: 20%;">
                        <col style="width: 20%;">
                    </colgroup>
                    <thead class="thead-light">
                        <tr>
                            <th class="text-dark opacity-9" style="width: 11.42358% !important;">ID</th>
                            <th class="text-dark opacity-9">BROKER CODE</th>
                            <th class="text-dark opacity-9">INVOICE NO</th>
                            <th class="text-dark opacity-9">CUSTOMER NAME</th>
                            <th class="text-dark opacity-9">CREATE DATE</th>
                            <th class="text-dark opacity-9">AMOUNT</th>
                            <th class="text-dark opacity-9">DUE DATE</th>
                            <th class="text-dark opacity-9 ">STATUS</th>
                            <th class="text-dark opacity-9">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($invoices->isEmpty())
                            <tr>
                                <td colspan="9" class="text-center text-muted">No invoices found.</td>
                            </tr>
                        @else
                            @foreach ($invoices as $key => $invoice)
                                <tr>
                                    <td class="text-sm">{{ $key + 1 }}</td>
                                    <td class="text-sm">{{ $invoice?->broker?->code }}</td>
                                    <td class="text-sm">{{ $invoice?->invoice_no }}</td>
                                    <td class="text-sm">{{ $invoice->customer_name }}</td>
                                    <td class="text-sm">
                                        {{ Carbon\Carbon::parse($invoice->created_at)->format('d/m/Y') }}
                                    </td>
                                    <td class="text-sm">{{ number_format($invoice?->amount, 2) }}</td>
                                    <td class="text-sm">
                                        {{ Carbon\Carbon::parse($invoice->due_date)->format('d/m/Y') }}

                                    </td>
                                    <td class="text-sm">
                                        @php
                                            $badgeClasses = [
                                                'pending' => 'bg-warning text-dark',
                                                'approved' => 'bg-primary text-white',
                                                'paid' => 'bg-success text-white',
                                                'partially_paid' => 'bg-info text-white',
                                                'rejected' => 'bg-danger text-white',
                                                'requested' => 'bg-purple text-white',
                                            ];
                                        @endphp
                                        <span class="badge {{ $badgeClasses[$invoice->status] }} w-md-100">
                                            {{ ucfirst(str_replace('_', ' ', $invoice->status)) }}

                                        </span>
                                    </td>
                                    <td class="">
                                        @if ($invoice->status == 'pending' || $invoice->status == 'requested')
                                            <a href="{{ route('client.invoices.edit', $invoice->id) }}"
                                                class="badge bg-success">
                                                <i class="fa-solid fa-pen text-sm"></i>
                                            </a>
                                        @endif
                                        <a href="{{ route('client.invoices.download-all', $invoice->id) }}"
                                            class="badge bg-secondary">
                                            <i class="fa-solid fa-download text-sm"></i>
                                        </a>
                                        <button class="badge ms-2 bg-danger" data-bs-toggle="modal"
                                            data-bs-target="#confirmModal" data-invoice-id="{{ $invoice->id }}"
                                            data-invoice-number="{{ $invoice->invoice_no }}">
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
        <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="overflow: hidden; border: none">
                    <form id="deleteForm" method="POST">
                        @csrf
                        <div class="d-flex flex-column align-items-center pt-5 pb-3 px-3">
                            <img src="{{ asset('portal/assets/images/delete.png') }}" alt="" class="w-20" />
                            <b class="mb-0 my-4 text-dark" style="font-size: 22px; text-align: center; font-weight: 600;">
                                Are you sure you want to delete <br /> the Invoice No <b id="invoiceNumber"></b>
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
        document.addEventListener('DOMContentLoaded', function() {
            const confirmModal = document.getElementById('confirmModal');

            confirmModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const invoiceId = button.getAttribute('data-invoice-id');
                const invoiceNumber = button.getAttribute('data-invoice-number');

                const modalTitle = confirmModal.querySelector('#invoiceNumber');
                const deleteForm = confirmModal.querySelector('#deleteForm');

                modalTitle.textContent = `"${invoiceNumber}"`;
                deleteForm.action = "{{ route('client.invoices.delete', ':id') }}".replace(':id',
                    invoiceId);
            });
        });
    </script>
@endsection
