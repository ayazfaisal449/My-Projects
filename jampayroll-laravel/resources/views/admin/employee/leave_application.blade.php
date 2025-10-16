@extends('admin.layouts.app')
@section('page_heading', 'Employee Management')
@section('content')
    @include('admin.employee.cards')
    <div class="container-fluid py-1">

        <div class="row mt-2">
            <div class="col-12">
                <div class="card mb-4">
                    <!-- Card header -->
                    <div class="card-header pb-0 ">
                        <div class="row">
                            <div class="col-md-5">
                                <h5 class="mb-0">Leave Request</h5>

                            </div>
                            <div class="col-md-3 text-end">
                                <div class="input-group input-group-outline mb-3 ">
                                    <span class="right-input-group-text px-2 bg-transparent"><i class="fas fa fa-search"></i></span>
                                    <input placeholder="Search" id="mysearch" type="text" name="city" class="form-control right-group" />
                                </div>
                            </div>

                            <div class="col-md-2 align-content-end px-2 text-end">
                                <div class="input-group input-group-outline mb-3">
                                    <span class="right-input-group-text px-3"><i class="fas fa fa-filter"></i></span>
                                    <select name="" class="form-control right-group" id="">
                                        <option value="">Filter By Employee</option>
                                        <option value="">Employee ID</option>
                                        <option value="">Status</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-2 px-0 text-end">
                                <a onclick="exportCurrentPage()" href="javascript:void(0)" class="btn btn-success green-gradient  text-xxs px-3"> 
                                    <i class="fa fa-upload"></i> Export into PDF
                                </a>
                            </div>
                        </div>

                    </div>
                    <div class="table-responsive">
                        <table id="datatable-search" class="table align-items-center mb-0 table-borderless">
                            <thead class="bg-lightgreen">
                                <tr class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                    <th>Employee Name</th>
                                    <th>Leave Type</th>
                                    <th>Duration</th>
                                    <th class="ps-2">Date</th>
                                    <th class="ps-2">Status</th>
                                    <th class="ps-2">Reason</th>
                                    <th class="ps-2">Actions</th></tr>
                            </thead>
                            <tbody style="font-size: 15px;">
                                @forelse ($leaveRequests as $leaveRequest)
                                @php
                                    $leaveReqId = encrypt_id($leaveRequest->id);
                                @endphp
                                    <tr>
                                    <td class="px-4">{{ ucfirst($leaveRequest->employee->employeeDetails->first_name ?? '') }}</td>
                                    <td class="px-4 py-1">{{ ucfirst($leaveRequest->leaveType->title ?? '') }}</td>
                                    <td>
                                        @php
                                            $totalDays = \Carbon\Carbon::parse($leaveRequest->start_date)->diffInDays(\Carbon\Carbon::parse($leaveRequest->end_date));
                                        @endphp
                                        {{ $totalDays }} {{ $totalDays == 1 ? 'day' : 'days' }}
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($leaveRequest->start_date)->format('d F Y') }} - {{ \Carbon\Carbon::parse($leaveRequest->end_date)->format('d F Y') }}</td>
                                    <td id="status-{{ $leaveReqId }}">
                                        @if ($leaveRequest->status == 'pending')
                                            <span class="badge badge-info px-3">
                                                <i class="fa fa-regular fa fa-ellipsis"></i></i> Pending 
                                            </span>
                                        @elseif ($leaveRequest->status == 'approved')
                                            <span class="badge badge-success">
                                                <i class="fa fa-regular fa-circle-check"></i> Approved 
                                            </span>
                                        @elseif ($leaveRequest->status == 'cancelled')
                                            <span class="badge badge-danger">
                                                <i class="fa fa-regular fa-circle-xmark"></i> Cancelled 
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <span data-toggle="tooltip" data-placement="top" title="{{ $leaveRequest->reason ?? '' }}">{{ Str::limit($leaveRequest->reason, 20, '...') }}</span></td>
                                    </td>
                                    <td class="px-2 py-1">
                                        <button type="button" @disabled($leaveRequest->status == 'approved') id="approve-{{ $leaveReqId ?? '' }}" data-id="{{ $leaveReqId ?? '' }}" data-type="approved" class="btn btn-success btn-sm mx-1 btn_status" data-toggle="tooltip" data-placement="top" title="Approve"> 
                                            <i class="fa fa-thumbs-up"style="color: #49BA49"></i>
                                        </button>
                                        <button type="button" @disabled($leaveRequest->status == 'cancelled') id="cancelled-{{ $leaveReqId ?? '' }}" data-id="{{ $leaveReqId ?? '' }}" data-type="cancelled" class="btn btn-danger btn-sm mx-1 btn_status" data-toggle="tooltip" data-placement="top" title="Cancelled">
                                            <i class="fa fa-thumbs-down" style="color: #D6343C"></i>
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                    
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <input type="hidden" id="current_page" value="1" />
    <!-- Modal -->
    <div class="modal fade" id="reasonModel" tabindex="-1" role="dialog" aria-labelledby="reasonModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title text-bolder text-dark" id="reasonModalLabel">Reason</h5>
            <button type="button" class="btn-close" style="color: red;opacity:none;" data-bs-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>
            <form id="reasonForm" method="POST">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <label class="form-label text-bold text-dark">Enter the reason for disapproving the request?</label>
                            <div class="input-group input-group-outline mb-3 focused is-focused">
                                <input type="text" class="form-control w-100 rounded" placeholder="reason" name="cancel_reason" id="cancel_reason" />
                                <input type="hidden" id="canceled_id" value="" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-success green-gradient border-radius-md px-4" id="btn_cancelled" type="submit">Submit</button>
                </div>
            </form>
        </div>
        </div>
    </div>
@endsection
@section('scripts')
    <script src="{{ asset('assets/js/plugins/sweetalert.min.js') }}"></script>
    <script>
        const dataTableSearch = new simpleDatatables.DataTable("#datatable-search", {
            searchable: false,
            perPageSelect: false,
            fixedHeight: false,
            // perPage: 3,
        });

        // Re-initialize Bootstrap tooltips after page change
        dataTableSearch.on('datatable.page', function() {
            $('[data-toggle="tooltip"]').tooltip();
            const currentPage = dataTableSearch.currentPage;
            $('#current_page').val(currentPage);
        });

        // Optional: Also reinitialize on sorting or search (if you enable those features)
        dataTableSearch.on('datatable.sort', function() {
            $('[data-toggle="tooltip"]').tooltip();
        });

        $("#mysearch").on("keyup", function () {
            dataTableSearch.search(this.value).draw();
        });

        var win = navigator.platform.indexOf('Win') > -1;
        if (win && document.querySelector('#sidenav-scrollbar')) {
            var options = {
                damping: '0.5'
            }
            Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
        }

        function exportCurrentPage(event) {
            const currentPage = $('#current_page').val();
            const url = `{{ route('emp.leave-applications.download.pdf') }}?page=${currentPage}`;
            window.location.href = url;
        }
    </script>
    <script>
        $(document).ready(function () {
            $(document).on('click', '.btn_status', function (event) {
                event.preventDefault();
                var status = $(this).data('type');
                var id = $(this).data('id');

                let title = '';
                let text = '';
                let icon = '';

                if (status == 'approved') {
                    title = 'Approve Request?';
                    text = 'Are You Sure You Want To Approve The Request?';
                    icon = 'success';
                }

                if (status == 'cancelled') {
                    title = 'Disapprove Request?';
                    text = 'Are You Sure You Want To Disapprove The Request?';
                    icon = 'error';
                }

                Swal.fire({
                    title: title,
                    text: text,
                    icon: icon,
                    showCancelButton: true,
                    confirmButtonText: "Yes",
                    cancelButtonText: "No",
                    reverseButtons: true,
                    customClass: {
                        title: 'custom-swal-title',
                        confirmButton: 'custom-confirm-button px-5',
                        cancelButton: 'custom-cancel-button px-5'
                    }
                }).then((result) => {

                    if (result.isConfirmed) {
                        if (status == 'cancelled') {
                            $('#reasonModel').modal('toggle');
                            $('#canceled_id').val(id);
                        }

                        if (status == 'approved') {
                            updateStatus(id, status);
                        }
                    }
                });
            });

            $('#btn_cancelled').click(function (e) {
                $('#reasonForm').validate({
                    rules: {
                        cancel_reason: {
                            required: true,
                            minlength: 5,
                            maxlength: 150,
                        }
                    },
                    messages: {
                        cancel_reason: {
                            required: "Please enter a cancellation reason.",
                        }
                    }
                });
                if ($('#reasonForm').valid()) {
                    let id = $('#canceled_id').val();
                    let reason = $('#cancel_reason').val();
                    let status = 'cancelled';
                    e.preventDefault();
                    updateStatus(id, status, reason);
                }
            });
        });


        function updateStatus(id, status, cancellation_reason = null) {
            $.ajax({
                url: "{{ route('emp.leave-applications.update.status', ':id') }}".replace(':id', id),
                type: "PUT",
                data: {
                    _token: "{{ csrf_token() }}",
                    status: status,
                    cancellation_reason: cancellation_reason,
                },
                success: function (response) {
                    if (response.success) {
                        let statusLabel = $("#status-" + id);

                        if (response.type === 'same_req') {
                            Swal.fire({
                                title: "Oops !",
                                text: response.message,
                                icon: "info",
                                confirmButtonText: "OK",
                            });   
                        } else {
                            Swal.fire({
                                title: "Success!",
                                text: response.message,
                                icon: "success",
                                confirmButtonText: "OK",
                            });
                        }
                        
                        if (status === "approved") {
                            statusLabel.html('<span class="badge badge-success"><i class="fa fa-regular fa-circle-check"></i> Approved</span>').removeClass("badge-danger").addClass("badge-success");
                            $('#approve-'+id).attr("disabled", true);
                            $('#cancelled-'+id).attr("disabled", false);
                        }
                        if (status === "cancelled") {
                            statusLabel.html('<span class="badge badge-danger"><i class="fa fa-regular fa-circle-xmark"></i> Cancelled</span>').removeClass("badge-success").addClass("badge-danger");
                            $('#reasonModel').modal('toggle');
                            $('#cancel_reason').val('');
                            $('#canceled_id').val('');
                            $('#cancelled-'+id).attr("disabled", true);
                            $('#approve-'+id).attr("disabled", false);
                        }

                        $(this).attr("disabled", true);
                    } else {
                        Swal.fire({
                            title: "Error!",
                            text: response.message,
                            icon: "error",
                            confirmButtonText: "OK",
                        });
                    }
                },
                error: function () {
                    alert("Error updating status!");
                }
            });
        }
    </script>
@endsection