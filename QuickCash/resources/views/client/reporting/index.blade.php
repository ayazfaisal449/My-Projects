@extends('layouts.portal.master')
@section('title')
    Reporting
@endsection
@section('type')
    Client
@endsection
@section('style')
    {{-- <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css"> --}}
    <style>
        .badge-purple {
            background-color: #72009b81;
            color: #72009B;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .custom-btn {
            background-color: #F88B37 !important;
            border-radius: 50px !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1) !important;
        }

        .datatable-loading {
            display: none;
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.7);
            z-index: 100;
            align-items: center;
            justify-content: center;
        }

        .datatable-wrapper {
            position: relative;
        }

        td {
            font-size: 0.875rem;
            /* Typically what text-sm does (14px) */
            line-height: 1.25rem;
            /* Typically Tailwind's text-sm line-height */
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid pb-5">
        <div class="row">
            <div class="col-12">
                <div class="tab-buttons" style="background-color: #f5f5f5; border-radius: 50px; width:fit-content;">
                    <button id="invoices-tab" class="btn mb-0 custom-btn">
                        Invoices
                    </button>
                    <button id="payments-tab" class="btn mb-0">
                        Payments
                    </button>
                </div>

                <!-- Invoices Tab Content -->
                <div id="invoices-content" class="tab-content active">
                    <div class="card p-4 mt-3">
                        <div class="card-header p-0 d-flex flex-wrap justify-content-between align-items-center">
                            <h6 class="mb-0">Invoices</h6>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-info" id="export-invoices-btn">
                                    <i class="fa-solid fa-file-import me-2"></i>Export
                                </button>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <div id="invoices-loading" class="datatable-loading">
                                <div class="spinner-border text-primary" role="status"></div>
                            </div>
                            <table id="invoices-datatable" class="table table-flush">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-dark opacity-9">ID</th>
                                        <th class="text-dark opacity-9">Broker Code</th>
                                        <th class="text-dark opacity-9">Invoice No</th>
                                        <th class="text-dark opacity-9">Invoice Date</th>
                                        <th class="text-dark opacity-9">Due Date</th>
                                        <th class="text-dark opacity-9">Customer</th>
                                        <th class="text-dark opacity-9">Amount</th>
                                        <th class="text-dark opacity-9">Currency</th>
                                        <th class="text-dark opacity-9">Status</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Payments Tab Content -->
                <div id="payments-content" class="tab-content">
                    <div class="card p-4 mt-3">
                        <div class="card-header p-0 d-flex flex-wrap justify-content-between align-items-center">
                            <h6 class="mb-0">Payments</h6>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-info" id="export-payments-btn">
                                    <i class="fa-solid fa-file-import me-2"></i>Export
                                </button>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <div id="payments-loading" class="datatable-loading">
                                <div class="spinner-border text-primary" role="status"></div>
                            </div>
                            <table id="payments-datatable" class="table table-flush">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-dark opacity-9">ID</th>
                                        <th class="text-dark opacity-9">Invoice No</th>
                                        <th class="text-dark opacity-9">Advance Payment</th>
                                        <th class="text-dark opacity-9">Factoring Fee</th>
                                        <th class="text-dark opacity-9">Balance Due</th>
                                        <th class="text-dark opacity-9">Final Payment</th>
                                        <th class="text-dark opacity-9">Status</th>
                                        <th class="text-dark opacity-9">Payment Date</th>
                                        <th class="text-dark opacity-9">Customer Payment Date</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let invoicesTable, paymentsTable;
            let invoicesInitialized = false,
                paymentsInitialized = false;

            // Initialize the invoices table first
            initializeInvoicesTable();

            function initializeInvoicesTable() {
                if (invoicesInitialized) return;

                showLoading('invoices');

                fetch("{{ route('client.reporting.invoices') }}")
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            invoicesTable = new simpleDatatables.DataTable("#invoices-datatable", {
                                data: {
                                    headings: [
                                        'ID', 'Broker Code', 'Invoice No', 'Invoice Date',
                                        'Due Date', 'Customer', 'Amount', 'Currency', 'Status'
                                    ],
                                    data: data.data.map(item => [
                                        item.id,
                                        item.broker_code,
                                        item.invoice_no,
                                        item.invoice_date,
                                        item.due_date,
                                        item.customer_name,
                                        '$ ' + item.amount,
                                        item.currency,
                                        `<span class="badge badge-${getStatusClass(item.status)}">${item.status.replace(/_/g, ' ').replace(/\b\w/g, char => char.toUpperCase())}</span>`
                                    ])
                                },
                                searchable: true,
                                fixedHeight: false,
                                perPage: 10,
                                perPageSelect: [10, 25, 50, 100],
                                render: {
                                    cell: (content, td) => {
                                        td.classList.add(
                                            'text-sm'); // Add text-sm class to every cell
                                        return td;
                                    }
                                }
                            });
                            hideLoading('invoices');
                            invoicesInitialized = true;
                        } else {
                            throw new Error('Failed to load data');
                        }
                    })
                    .catch(error => {
                        hideLoading('invoices');
                        console.error('Error:', error);
                        alert('Error loading invoices data');
                    });
            }

            function initializePaymentsTable() {
                if (paymentsInitialized) return;

                showLoading('payments');

                fetch("{{ route('client.reporting.payments') }}")
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            paymentsTable = new simpleDatatables.DataTable("#payments-datatable", {
                                data: {
                                    headings: [
                                        'ID', 'Invoice No', 'Advance Payment', 'Factoring Fee',
                                        'Balance Due', 'Final Payment', 'Status', 'Payment Date',
                                        'Customer Payment Date'
                                    ],
                                    data: data.data.map(item => [
                                        item.id,
                                        item.invoice_no,
                                        '$ ' + item.advance_received,
                                        '$ ' + item.factoring_fee,
                                        '$ ' + item.remaining_balance,
                                        '$ ' + item.final_amount,
                                        `<span class="badge badge-${getStatusClass(item.status)}">${item.status.replace(/_/g, ' ').replace(/\b\w/g, char => char.toUpperCase())}</span>`,
                                        item.payment_date,
                                        item.customer_payment_date
                                    ])
                                },
                                searchable: true,
                                fixedHeight: false,
                                perPage: 10,
                                perPageSelect: [10, 25, 50, 100],
                                render: {
                                    cell: (content, td) => {
                                        td.classList.add(
                                            'text-sm'); // Add text-sm class to every cell
                                        return td;
                                    }
                                }
                            });
                            hideLoading('payments');
                            paymentsInitialized = true;
                        } else {
                            throw new Error('Failed to load data');
                        }
                    })
                    .catch(error => {
                        hideLoading('payments');
                        console.error('Error:', error);
                        alert('Error loading payments data');
                    });
            }

            // Rest of your functions remain the same...
            function getStatusClass(status) {
                const statusMap = {
                    'pending': 'info',
                    'approved': 'warning',
                    'paid': 'success',
                    'partially_paid': 'info',
                    'rejected': 'danger',
                    'unpaid': 'danger',
                    'requested': 'purple'
                };
                return statusMap[status.toLowerCase()] || 'secondary';
            }
            document.getElementById('invoices-tab').addEventListener('click', () => switchTab('invoices'));
            document.getElementById('payments-tab').addEventListener('click', () => switchTab('payments'));

            function switchTab(tabName) {
                document.querySelectorAll('.tab-content').forEach(content => {
                    content.classList.remove('active');
                });
                document.getElementById(tabName + '-content').classList.add('active');

                document.getElementById('invoices-tab').classList.remove('custom-btn');
                document.getElementById('payments-tab').classList.remove('custom-btn');
                document.getElementById(tabName + '-tab').classList.add('custom-btn');

                if (tabName === 'payments' && !paymentsInitialized) {
                    initializePaymentsTable();
                }
            }

            function showLoading(type) {
                document.getElementById(`${type}-loading`).style.display = 'flex';
            }

            function hideLoading(type) {
                document.getElementById(`${type}-loading`).style.display = 'none';
            }


            document.getElementById('export-invoices-btn').addEventListener('click', () => exportInvoices());
            document.getElementById('export-payments-btn').addEventListener('click', () => exportPayments());

            function exportInvoices() {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route('client.reporting.invoices.export') }}';

                // Add CSRF token
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                form.appendChild(csrfToken);

                document.body.appendChild(form);
                form.submit();
                document.body.removeChild(form);
            }

            function exportPayments() {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route('client.reporting.payments.export') }}';

                // Add CSRF token
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                form.appendChild(csrfToken);

                document.body.appendChild(form);
                form.submit();
                document.body.removeChild(form);
            }
        });
    </script>
@endsection
