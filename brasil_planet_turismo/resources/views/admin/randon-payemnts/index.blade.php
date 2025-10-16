@extends('layout.portal.master')
@section('title')
    Random Payments
@endsection
@section('type')
    Admin
@endsection
@section('page')
    Random Payments
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/dashboard-grey-icon.png') }}" alt="Dashboard Icon" class="mx-1" />
            </li>
            <li class="breadcrumb-item text-dark mt-1"><a class="opacity-5 text-dark" href="{{ route('admin.random.payments.index') }}">Random Payments</a></li>
        </ol>
        <h6 class="mt-0">Random Payments</h6>
    </nav>
@endsection
@section('style')
@endsection

@section('content')
    <div class="container-fluid py-4">
        <div class="row mt-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
                            <div class="d-flex gap-2 align-items-center">
                                <h5 class="mb-0">Random Payments</h5>
                            </div>
                            <div class="d-flex gap-2 align-items-center">
                                <div class="input-group me-2 w-100">
                                    <span class="input-group-text" id="basic-addon1">
                                        <i class="bi bi-search"></i>
                                    </span>
                                    <input type="text" id="dataTableSearchBox" class="form-control" placeholder="Search" />
                                </div>
                                <button type="button" class="btn mb-0 w-100" style="background-color: #2e5492; color: white" data-bs-toggle="modal" data-bs-target="#addRandomPaymentModal">
                                    ADD NEW
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="table-responsive">
                            <table class="table table-flush" id="random-payments-table">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-uppercase text-secondary w-25 text-xxs font-weight-bolder opacity-7">
                                            ID
                                        </th>
                                        <th class="text-uppercase text-secondary w-35 text-xxs font-weight-bolder opacity-7">
                                            CLIENT NAME
                                        </th>
                                        <th class="text-uppercase text-secondary w-35 text-xxs font-weight-bolder opacity-7">
                                            DATE
                                        </th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            PAYMENT
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($random_payments as $payment)
                                        <tr>
                                            <td class="text-sm font-weight-normal">{{ $loop->iteration }}</td>
                                            <td class="text-sm font-weight-normal">
                                                <div style="display: flex; align-items: center; position: relative; ">
                                                    <img src="{{ asset('portal/assets/images/team-2.jpg') }}" class="avatar avatar-md rounded" style="width: 32px; height: 32px; margin-left: -10px; position: relative; z-index: 2; " alt="Profile" />
                                                    <span style="font-weight: bold" class="ms-2">{{ $payment->client_name }}</span>
                                                </div>
                                            </td>
                                            <td class="text-sm font-weight-normal">{{ $payment->date }}</td>
                                            <td class="text-sm font-weight-normal">${{ $payment->amount }}</td>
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

    <!-- TODO: MODALS  -->
    <div class="modal fade" id="addRandomPaymentModal" tabindex="-1" aria-labelledby="addContentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="addRandomPayment-form">
                    @csrf
                    <div class="modal-header d-flex justify-content-between align-items-center">
                        <h5 class="modal-title" id="addContentModalLabel">
                            Confirm Payment
                        </h5>
                        <img src="{{ asset('portal/assets/images/close-icon.png') }}" data-bs-dismiss="modal" aria-label="Close" style="cursor: pointer" alt="" />
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12">
                                <label class="form-label">Client Name <span style="color: #f94343">*</span></label>
                                <input type="text" name="client_name" class="form-control" placeholder="Enter Client Name" />
                            </div>
                            <div class="col-12 mt-3">
                                <label class="form-label">Amount <span style="color: #f94343">*</span></label>
                                <input type="text" name="amount" class="form-control" placeholder="Enter Amount" />
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer" style="border-top: 0">
                        <button type="button" class="btn add-random-payment" style="background-color: #2e5492; color: white" data-action-url="{{ route('admin.random.payments.store') }}">
                            ADD
                            <div id="addRandomPayment-loader" class="spinner-border text-green-700 d-none overflow-hidden" role="status"
                                style="height: 17px !important;width: 17px !important;margin-left: 5px;font-size: 16px;margin-top: 0;color: #ffffff;">
                                <span class="sr-only">Loading...</span>
                            </div>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- <div class="modal fade" id="updateRandomPaymentModal" tabindex="-1" aria-labelledby="addContentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="updateRandomPayment-form">
                    @csrf
                    <div class="modal-header d-flex justify-content-between align-items-center">
                        <h5 class="modal-title" id="addContentModalLabel">
                            Confirm Payment
                        </h5>
                        <img src="{{ asset('portal/assets/images/close-icon.png') }}" data-bs-dismiss="modal" aria-label="Close" style="cursor: pointer" alt="" />
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12">
                                <label class="form-label">Client Name <span style="color: #f94343">*</span></label>
                                <input type="text" name="client_name" class="form-control" placeholder="Enter Client Name" />
                            </div>
                            <div class="col-12 mt-3">
                                <label class="form-label">Amount <span style="color: #f94343">*</span></label>
                                <input type="text" name="amount" class="form-control" placeholder="Enter Amount" />
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer" style="border-top: 0">
                        <button type="button" class="btn add-random-payment" style="background-color: #2e5492; color: white" data-action-url="{{ route('admin.random.payments.store') }}">
                            ADD
                            <div id="updateRandomPayment-loader" class="spinner-border text-green-700 d-none overflow-hidden" role="status"
                                style="height: 17px !important;width: 17px !important;margin-left: 5px;font-size: 16px;margin-top: 0;color: #ffffff;">
                                <span class="sr-only">Loading...</span>
                            </div>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div> --}}
@endsection

@section('script')
    <script src="{{ asset('portal/assets/js/plugins/datatables.js') }}"></script>
    <script>
        const randomPaymentsTableSearch = new simpleDatatables.DataTable("#random-payments-table", {
            searchable: true,
            fixedHeight: false,
            perPage: 10,
            labels: {
                placeholder: "Search...",
                perPage: "{select} entries per page",
                noRows: `<div style="text-align: center;">
                            <img src="{{ asset('portal/assets/img/no-data-found.png') }}" alt="No Data Available" style="width: 200px; height: auto; margin: 20px 0;" />
                            <br />
                            <p class="font-weight-bold">No entries found</p>
                        </div> `,
                info: "Showing {start} to {end} of {rows} entries"
            }
        });

        document.getElementById('dataTableSearchBox').addEventListener('input', function(e) {
            randomPaymentsTableSearch.search(e.target.value);
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#addRandomPayment-form').validate({
                rules: {
                    client_name: {
                        required: true
                    },
                    amount: {
                        required: true
                    },
                },
                messages: {
                    client_name: {
                        required: "Client name is required"
                    },
                    amount: {
                        required: "Please Enter Amount"
                    },
                },
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    error.insertAfter(element);
                },
                highlight: function(element) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element) {
                    $(element).removeClass('is-invalid');
                }
            });

            $(document).on('click', '.add-random-payment', function(e) {
                if ($('#addRandomPayment-form').valid()) {
                    let actionType = 'post';
                    let loaderId = 'addRandomPayment-loader';
                    let actionURL = $(this).attr('data-action-url');
                    let reset_form_id = 'addRandomPayment-form';
                    let close_modal_id = 'addRandomPaymentModal';
                    let processData = $('#addRandomPayment-form').serialize();

                    saveInfo(actionURL, actionType, processData, loaderId, reset_form_id, null, close_modal_id);
                }
            });

            // $(document).on('click', '.editRandomPayment-info', function(e) {
            //     let id = $(this).attr('data-user-id');
            //     let name = $(this).attr('data-user-name');
            //     let email = $(this).attr('data-user-email');
            //     let contact_no = $(this).attr('data-user-contact');
            //     let status = $(this).attr('data-user-status');
            //     let actionURL = $(this).attr('data-action-url');
            //     let showHide = 'addRandomPayment-form';
            //     let loaderId = 'addRandomPayment-loader';

            //     // Set the form values
            //     $('#editName').val(name);
            //     $('#editEmail').val(email);
            //     $('#editContactNo').val(contact_no);
            //     $('#editStatus').prop('checked', status === 'Active');
            //     $('.addRandomPayment-info').attr('data-action-url', actionURL);
            //     $(`#${loaderId}`).removeClass('d-none');
            //     $(`#${showHide}`).addClass('d-none');
            //     $('#addRandomPaymentModal').modal('show');

            //     // Simulate loading
            //     setTimeout(function() {
            //         $.notify({
            //             title: 'Success!',
            //             message: '<br>Staff Member information retrieved successfully.',
            //             icon: 'fa fa-check',
            //         }, {
            //             type: 'success',
            //             z_index: 2000,
            //             animate: {
            //                 enter: 'animated bounceInDown',
            //                 exit: 'animated bounceOutUp'
            //             },
            //             template: `<div data-notify="container" class="col-xs-11 col-sm-4 alert alert-{0}" role="alert" style="color: white;">
        //         <span data-notify="icon"></span>
        //         <span data-notify="title" style="color: white;">{1}</span>
        //         <span data-notify="message" style="color: white;">{2}</span></div>`
            //         });

            //         $(`#${loaderId}`).addClass('d-none');
            //         $(`#${showHide}`).removeClass('d-none');
            //     }, 1000);

            // });

            // $(document).on('click', '.updateRandomPayment-info', function(e) {
            //     if ($('#updateRandomPayment-form').valid()) {
            //         let actionType = 'put';
            //         let loaderId = 'updateRandomPayment-loader';
            //         let actionURL = $(this).attr('data-action-url');
            //         let processData = $('#updateRandomPayment-form').serialize();
            //         let close_modal_id = 'updateRandomPaymentModal';
            //         let reset_form_id = 'updateRandomPayment-form';

            //         saveInfo(actionURL, actionType, processData, loaderId, reset_form_id, null, close_modal_id);
            //     }
            // });
        });
    </script>
@endsection
