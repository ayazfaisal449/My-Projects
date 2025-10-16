@extends('layout.portal.master')
@section('title')
    Upcoming Holidays
@endsection
@section('type')
    Admin
@endsection
@section('page')
    Dashboard - Upcoming Holidays
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/dashboard-grey-icon.png') }}" alt="Dashboard Icon" class="mx-1" />
            </li>
            <li class="breadcrumb-item text-dark mt-1"><a class="opacity-5 text-dark" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        </ol>
        <h6 class="mt-0">Upcoming Holidays</h6>
    </nav>
@endsection
@section('style')
@endsection

@section('content')
    <div class="container-fluid py-0">
        <div class="row mt-0">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
                            <div class="d-flex gap-2 align-items-center">
                                <a href="{{ route('admin.dashboard') }}" style="margin-top: 5px">
                                    <i class="bi bi-arrow-left-short" style="font-size: 32px; color: #445573"></i>
                                </a>
                                <h5 class="mb-0">Upcoming Holidays</h5>
                            </div>
                            <button type="button" class="btn mb-0" style="background-color: #2e5492; color: white" data-bs-toggle="modal" data-bs-target="#addHolidayModal">ADD NEW</button>
                        </div>
                    </div>

                    @include('admin.dashboard.holidays_card')
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addHolidayModal" tabindex="-1" aria-labelledby="addContentModalLabel" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">
                <form id="addHoliday-form">
                    @csrf
                    <div class="modal-header d-flex justify-content-between align-items-center">
                        <h5 class="modal-title" id="addContentModalLabel">Add New Upcoming Holidays</h5>
                        <img src="{{ asset('portal/assets/images/close-icon.png') }}" data-bs-dismiss="modal" aria-label="Close" style="cursor: pointer" alt="" />
                    </div>
                    <div class="modal-body">

                        <div class="mb-3">
                            <label for="titleInput" class="form-label">Holidays Title</label>
                            <input type="text" class="form-control" id="titleInput" name="title" placeholder="Enter Holidays Title" />
                        </div>
                        <div class="mb-3">
                            <label for="startDateInput" class="form-label">Start Date</label>
                            <input type="date" class="form-control" id="startDateInput" name="start_date" placeholder="Enter Start Date" />
                        </div>
                        <div class="mb-3">
                            <label for="endDateInput" class="form-label">End Date</label>
                            <input type="date" class="form-control" id="endDateInput" name="end_date" placeholder="Enter End Date" />
                        </div>

                    </div>
                    <div class="modal-footer" style="border-top: 0">
                        <button type="button" class="btn add-holiday-payment" style="background-color: #2e5492; color: white" data-action-url="{{ route('admin.dashboard.upcoming.holiday.store') }}">
                            ADD
                            <div id="addHoliday-loader" class="spinner-border text-green-700 d-none overflow-hidden" role="status" style="height: 17px !important;width: 17px !important;margin-left: 5px;font-size: 16px;margin-top: 0;color: #ffffff;">
                                <span class="sr-only">Loading...</span>
                            </div>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            $('#addHoliday-form').validate({
                rules: {
                    title: {
                        required: true
                    },
                    start_date: {
                        required: true
                    },
                    end_date: {
                        required: true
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

            $(document).on('click', '.add-holiday-payment', function(e) {
                if ($('#addHoliday-form').valid()) {
                    let actionType = 'post';
                    let loaderId = 'addHoliday-loader';
                    let actionURL = $(this).attr('data-action-url');
                    let reset_form_id = 'addHoliday-form';
                    let close_modal_id = 'addHolidayModal';
                    let processData = $('#addHoliday-form').serialize();

                    saveInfo(actionURL, actionType, processData, loaderId, reset_form_id, null, close_modal_id);
                }
            });
        });
    </script>
@endsection
