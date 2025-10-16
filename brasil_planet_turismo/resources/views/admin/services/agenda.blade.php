@extends('layout.portal.master')
@section('title')
    Service Agenda
@endsection
@section('type')
    Admin
@endsection
@section('page')
    Service Agenda
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/supplier-grey-icon.png') }}" alt="Service Agenda Icon" class="mx-1" />
            </li>
            <li class="breadcrumb-item text-dark mt-1"><a class="opacity-5 text-dark" href="{{ route('admin.services.agenda.index') }}">Service Agenda</a></li>
        </ol>
        <h6 class="mt-0">Service Agenda</h6>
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
                                <h5 class="mb-0">Service Agenda</h5>
                            </div>
                            <div class="d-flex gap-2 align-items-center">
                                <div class="input-group me-2 w-100">
                                    <span class="input-group-text" id="basic-addon1">
                                        <i class="bi bi-search"></i>
                                    </span>
                                    <input type="text" id="dataTableSearchBox" class="form-control" placeholder="Search" />
                                </div>
                                <button type="button" class="btn mb-0 w-100" style="background-color: #2e5492; color: white" data-bs-toggle="modal" data-bs-target="#addServiceAgendaModal">
                                    ADD NEW
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="table-responsive">
                            <table class="table table-flush" id="service-agenda-table">
                                <thead class="thead-light">
                                <tr>
                                    <th class="text-uppercase text-secondary w-25 text-xxs font-weight-bolder opacity-7">
                                        ID
                                    </th>
                                    <th class="text-uppercase text-secondary w-35 text-xxs font-weight-bolder opacity-7">
                                        NAME
                                    </th>
                                    <th class="text-uppercase text-secondary w-35 text-xxs font-weight-bolder opacity-7">
                                        DATE
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        ACTION
                                    </th>
                                </tr>
                                </thead>
                                <tbody>
                                @php($service_agenda_no = 0)
                                @foreach ($services_agenda as $service_agenda)
                                    @php($service_agenda_no++)
                                    <tr class="remove_agenda_{{ $service_agenda_no }}">
                                        <td class="text-sm font-weight-normal">{{ $loop->iteration }}</td>
                                        <td class="text-sm font-weight-normal">
                                            <span style="font-weight: bold" class="ms-2">{{ $service_agenda->name }}</span>
                                        </td>
                                        <td class="text-sm font-weight-normal">{{ $service_agenda->created_at->format('Y-m-d') }}</td>
                                        <td class="text-sm font-weight-normal">
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="{{ asset('portal/assets/images/edit-icon.png') }}" alt="" class="cursor-pointer table-action-icon editServiceAgenda-info" data-user-id="{{ $service_agenda->id }}"
                                                     data-service-agenda="{{ $service_agenda->name }}"
                                                     data-action-url="{{ route('admin.services.agenda.update', Crypt::encrypt($service_agenda->id)) }}">
                                                
                                                <img src="{{ asset('portal/assets/images/delete-icon.png') }}" alt="" class="cursor-pointer table-action-icon delete-serviceAgenda-info" data-removed-class="remove_agenda_{{ $service_agenda_no }}"
                                                     data-action-url="{{ route('admin.services.agenda.delete', Crypt::encrypt($service_agenda->id)) }}">
                                            </div>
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

    <!-- TODO: MODALS  -->
    <div class="modal fade" id="addServiceAgendaModal" tabindex="-1" aria-labelledby="addContentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="addServiceAgenda-form">
                    @csrf
                    <div class="modal-header d-flex justify-content-between align-items-center">
                        <h5 class="modal-title" id="addContentModalLabel">
                            Service Agenda
                        </h5>
                        <img src="{{ asset('portal/assets/images/close-icon.png') }}" data-bs-dismiss="modal" aria-label="Close" style="cursor: pointer" alt="" />
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12">
                                <label class="form-label">Name <span style="color: #f94343">*</span></label>
                                <input type="text" name="name" class="form-control" placeholder="Enter Service Agenda Name" />
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer" style="border-top: 0">
                        <button type="button" class="btn add-service-agenda" style="background-color: #2e5492; color: white" data-action-url="{{ route('admin.services.agenda.store') }}">
                            ADD
                            <div id="addServiceAgenda-loader" class="spinner-border text-green-700 d-none overflow-hidden" role="status"
                                 style="height: 17px !important;width: 17px !important;margin-left: 5px;font-size: 16px;margin-top: 0;color: #ffffff;">
                                <span class="sr-only">Loading...</span>
                            </div>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="updateServiceAgendaModal" tabindex="-1" aria-labelledby="updateServiceAgendaLabel" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header d-flex justify-content-between align-items-center">
                    <h5 class="modal-title" id="addContentModalLabel">
                        Update Service Agenda
                    </h5>
                    <img src="{{ asset('portal/assets/images/close-icon.png') }}" data-bs-dismiss="modal" aria-label="Close" style="cursor: pointer" alt="" />
                </div>
                <div id="editServiceAgenda-loader" class="d-none text-center">
                    <span class="spinner-border spinner-border-lg" role="status" aria-hidden="true"></span>
                </div>
                <form id="updateServiceAgenda-form">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12 mt-3">
                                <label class="form-label mb-0">Name <span style="color: #f94343">*</span></label>
                                <input type="text" name="name" id="editName" class="form-control" placeholder="Enter Name" />
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer" style="border-top: 0">
                        <button type="button" class="btn updateServiceAgenda-info" style="background-color: #2e5492; color: white" data-action-url="">
                            UPDATE
                            <div id="updateServiceAgenda-loader" class="spinner-border text-green-700 d-none overflow-hidden" role="status"
                                 style="height: 17px !important;width: 17px !important;margin-left: 5px;font-size: 16px;margin-top: 0;color: #ffffff;">
                                <span class="sr-only">Loading...</span>
                            </div>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="deleteInfoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="deleteInfoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered " role="document" style="">
            <div class="modal-content">
                <div class="modal-body p-5">
                    <div class="d-flex justify-content-center">
                        <img src="{{ asset('portal/assets/images/warning.png') }}" alt="icon" />
                    </div>
                    <div class="text-center">
                        <h3>Are you sure?</h3>
                        <p class="text-dark font-weight-bold">You won't be able to revert this!</p>
                    </div>
                    <div class="conformation">
                        <div class="d-flex justify-content-center gap-2">
                            <button type="button" class="btn btn-danger float-end btn-md mt-3 mb-0 text-white removed-data">
                                <div id="removedData-loader" class="d-none">
                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                </div>
                                <span>YES DELETE IT</span>
                            </button>
                            <button type="button" class="btn btn-secondary float-end btn-md mt-3 mb-0 text-white" data-bs-dismiss="modal" aria-label="Close">
                                <span>CANCEL</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('portal/assets/js/plugins/datatables.js') }}"></script>
    <script>
        const serviceAgendaTableSearch = new simpleDatatables.DataTable("#service-agenda-table", {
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
            serviceAgendaTableSearch.search(e.target.value);
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#addServiceAgenda-form').validate({
                rules: {
                    name: {
                        required: true
                    },
                },
                messages: {
                    name: {
                        required: "Service agenda name is required"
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

            $(document).on('click', '.add-service-agenda', function(e) {
                if ($('#addServiceAgenda-form').valid()) {
                    let actionType = 'post';
                    let loaderId = 'addServiceAgenda-loader';
                    let actionURL = $(this).attr('data-action-url');
                    let reset_form_id = 'addServiceAgenda-form';
                    let close_modal_id = 'addServiceAgendaModal';
                    let processData = $('#addServiceAgenda-form').serialize();

                    saveInfo(actionURL, actionType, processData, loaderId, reset_form_id, null, close_modal_id);
                }
            });

            $(document).on('click', '.editServiceAgenda-info', function(e) {
                let id = $(this).attr('data-user-id');
                let name = $(this).attr('data-service-agenda');
                let actionURL = $(this).attr('data-action-url');
                let showHide = 'updateServiceAgenda-form';
                let loaderId = 'editServiceAgenda-loader';

                // Set the form values
                $('#editName').val(name);
                $('.updateServiceAgenda-info').attr('data-action-url', actionURL);
                $(`#${loaderId}`).removeClass('d-none');
                $(`#${showHide}`).addClass('d-none');
                $('#updateServiceAgendaModal').modal('show');

                // Simulate loading
                setTimeout(function() {
                    $.notify({
                        title: 'Success!',
                        message: '<br>Service agenda information retrieved successfully.',
                        icon: 'fa fa-check',
                    }, {
                        type: 'success',
                        z_index: 2000,
                        animate: {
                            enter: 'animated bounceInDown',
                            exit: 'animated bounceOutUp'
                        },
                        template: `<div data-notify="container" class="col-xs-11 col-sm-4 alert alert-{0}" role="alert" style="color: white;">
                    <span data-notify="icon"></span>
                    <span data-notify="title" style="color: white;">{1}</span>
                    <span data-notify="message" style="color: white;">{2}</span></div>`
                    });

                    $(`#${loaderId}`).addClass('d-none');
                    $(`#${showHide}`).removeClass('d-none');
                }, 1000);

            });
            $('#updateServiceAgenda-form').validate({
                rules: {
                    name: {
                        required: true
                    },
                },
                messages: {
                    name: {
                        required: "Service agenda is required"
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

            $(document).on('click', '.updateServiceAgenda-info', function(e) {
                if ($('#updateServiceAgenda-form').valid()) {
                    let actionType = 'put';
                    let loaderId = 'updateServiceAgenda-loader';
                    let actionURL = $(this).attr('data-action-url');
                    let processData = $('#updateServiceAgenda-form').serialize();
                    let close_modal_id = 'updateServiceAgendaModal';
                    let reset_form_id = 'updateServiceAgenda-form';

                    saveInfo(actionURL, actionType, processData, loaderId, reset_form_id, null, close_modal_id);
                }
            });
            /*----------- Edit Member end -----------*/

            /*----------- Removed Data Start -----------*/
            $(document).on('click', '.delete-serviceAgenda-info', function(e) {
                let removedClass = $(this).attr('data-removed-class');
                let actionURL = $(this).attr('data-action-url');

                $('.removed-data').attr('data-removed-class', removedClass);
                $('.removed-data').attr('data-action-url', actionURL);
                $('#deleteInfoModal').modal('show');
            });
            $(document).on('click', '.removed-data', function(e) {
                let actionType = 'delete';
                let loaderId = 'removedData-loader';
                let closedModalId = 'deleteInfoModal';
                let removedClass = $(this).attr('data-removed-class');
                let actionURL = $(this).attr('data-action-url');
                let processData = {
                    "_token": "{{ csrf_token() }}",
                };

                removeInfo(actionURL, actionType, processData, removedClass, closedModalId, loaderId);
            });
            /*----------- Removed Data End -----------*/
            
        });
    </script>
@endsection
