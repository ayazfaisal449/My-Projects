@extends('admin.layouts.app')
@section('page_heading', 'Employee Management')
@section('content')
    <div class="container-fluid py-1">
        @include('admin.employee.cards') 
        <div class="row mt-2">
            <div class="col-12">
                <div class="card">
                    <!-- Card header -->
                    <div class="card-header pb-0 ">
                        <x-validation-error />
                        <div class="row">
                            <div class="col-12 border-radius-lg card my-3 p-5">
                                <h5 class="mb-3">Employee Details</h5>
                                <div class="row p-3 px-3 row-bg-green">
                                    <div class="col-lg-2 col-md-2 col-sm-12 d-flex justify-content-center ">
                                        @if ($user->documents()->where('type', 'emp_profile')->exists())
                                            @php
                                                $document = $user->documents()->where('type', 'emp_profile')->first();
                                            @endphp
                                            <img src="{{ asset($document->path) }}" class="avatar avatar-xxl">
                                        @else
                                         <img src="{{ asset('assets/img/defaultEmp.png') }}" class="avatar avatar-xxl">
                                        @endif
                                    </div>
                                    <div class="col-5">
                                        <div class="my-2 text-bold">
                                            <span class="text-success">{{ ucfirst($employee->first_name) }} {{ ucfirst($employee->last_name) }}</span>
                                            <span class="mx-3 text-info">EMP-0{{ $employee->id ?? '' }}</span>
                                            <span class="text-dark">
                                                Termination Date: 16-jan-2025
                                            </span>
                                        </div>
                                        <div class="my-2">
                                            <i class="fa fa-envelope"></i> {{ $employee->email ?? '' }}
                                        </div>
                                        <div class="my-2">
                                            <i class="fa fa-phone"></i> {{ $employee->mobile ?? '' }}
                                        </div>
                                    </div>
                                    <div class="col-3 d-flex justify-content-end py-3 mt-3 px-0">
                                        <div>
                                            @if (isset($employee->user) && $employee->user->verify == '0')
                                                <form action="{{ route('emp.send.portal.invite') }}" method="post">
                                                    @csrf
                                                    <input type="hidden" name="user_id" value="{{ encrypt_id($employee->user->id) }}">
                                                    <button type="submit" class="btn btn-outline-success">
                                                        Send Portal Invite
                                                    </button>
                                                </form>
                                            @else
                                            <button class="btn btn-outline-info" disabled>
                                                {{ __('Invite Sent') }}
                                            </button>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-2  mt-4 py-3 px-0">
                                        <div class="d-flex justify-content-center text-success">
                                            Active
                                            <div class=" mx-2 form-check form-switch my-auto is-filled text-success">
                                                <input class="form-check-input" checked="" type="checkbox"
                                                    id="termination_checkbox">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row my-3 px-0">
                                    <div class="col-lg-12 col-sm-12 px-0">
                                        <div class="nav-wrapper position-relative end-0">
                                            <ul class="nav nav-pills nav-fill p-1 text-xs" role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <a class="nav-link mb-0 px-2 py-1 {{ $view == 'index' ? 'active' : 'text-dark'}}" 
                                                        href="{{ route('emp.show',encrypt_id($user->id)) }}" role="tab" aria-selected="true"
                                                        aria-selected="true">
                                                        Employee Details
                                                    </a>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <a class="nav-link mb-0 px-2 py-1  {{request()->query('template') == 'bank_info' ? 'active' : 'text-dark'}}" href="{{ route('emp.show',['id'=>encrypt_id($user->id),'template'=>'bank_info']) }}" tabindex="-1">
                                                        Bank Information
                                                    </a>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <a class="nav-link mb-0 px-2 py-1 {{request()->query('template') == 'compensation' ? 'active' : 'text-dark'}} " href="{{ route('emp.show',['id'=>encrypt_id($user->id),'template'=>'compensation']) }}" tabindex="-1">
                                                        Compensation Details
                                                    </a>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <a class="nav-link mb-0 px-2 py-1 {{request()->query('template') == 'pay_slips' ? 'active' : 'text-dark'}} " href="{{ route('emp.show',['id'=>encrypt_id($user->id),'template'=>'pay_slips']) }}" tabindex="-1">
                                                        Pay slips
                                                    </a>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <a class="nav-link mb-0 px-2 py-1 {{request()->query('template') == 'salary_history' ? 'active' : 'text-dark'}} " href="{{ route('emp.show',['id'=>encrypt_id($user->id),'template'=>'salary_history']) }}" tabindex="-1">
                                                        Salary History
                                                    </a>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <a class="nav-link mb-0 px-2 py-1 {{request()->query('template') == 'leave_history' ? 'active' : 'text-dark'}} " href="{{ route('emp.show',['id'=>encrypt_id($user->id),'template'=>'leave_history']) }}" tabindex="-1">
                                                        Leave History
                                                    </a>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <a class="nav-link mb-0 px-2 py-1 {{request()->query('template') == 'attendance' ? 'active' : 'text-dark'}} " href="{{ route('emp.show',['id'=>encrypt_id($user->id),'template'=>'attendance']) }}" tabindex="-1">
                                                        Attendance
                                                    </a>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <a class="nav-link mb-0 px-2 py-1 {{request()->query('template') == 'performance' ? 'active' : 'text-dark'}} " href="{{ route('emp.show',['id'=>encrypt_id($user->id),'template'=>'performance']) }}" tabindex="-1">
                                                        Performance Evaluations
                                                    </a>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <a class="nav-link mb-0 px-2 py-1 {{request()->query('template') == 'accrual_policy' ? 'active' : 'text-dark'}} " href="{{ route('emp.show',['id'=>encrypt_id($user->id),'template'=>'accrual_policy']) }}" tabindex="-1">
                                                        Accural Policy
                                                    </a>
                                                </li>

                                                {{-- <div class="moving-tab position-absolute nav-link"
                                                    style="padding: 0px; transition: 0.5s; transform: translate3d(0px, 0px, 0px); width: 199px;">
                                                    <a class="nav-link mb-0 px-0 py-1  active " data-bs-toggle="tab"
                                                        href="#payroll_frequency" role="tab"
                                                        aria-selected="true">-</a>
                                                </div> --}}
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                @php
                                    $viewPath = 'admin.employee.managment_tabs.' . $view;

                                    if (view()->exists($viewPath)) {
                                    } else {
                                        abort(404); // Throw 404 error if the view doesn't exist
                                    }

                                @endphp
                                @include('admin.employee.managment_tabs.' . $view)
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modal-form" tabindex="-1" role="dialog" aria-labelledby="modal-form" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title font-weight-bold" id="exampleModalLabel">Termination Date</h6>
                <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body p-0">
                <div class="card card-plain">
                    <div class="card-body pt-3">
                        <form role="form text-left">
                            <div class="input-group input-group-outline mb-3 focused is-focused">
                                <label class="form-label">Select Date</label>
                                <input type="date" class="form-control" id="date" name="date" />
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn btn-round bg-gradient-success btn-sm w-100 mb-0">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </div>
@endsection
@push('custom-css')
<style>
    .row-bg-green {
        background: rgba(78, 200, 96, 0.1);
        /* #4EC860 with 10% opacity */
        border-radius: 8px;
    }

    .small-icon {
        font-size: 20px;
        /* Adjust the size as needed */
    }

    .nav-pills .nav-link {
        color: #333;
        /* Default color for non-active tabs */
        background-color: transparent;
        /* Ensure no background color */
        border-bottom: 2px solid transparent;
        /* Invisible underline for non-active tabs */
    }

    .nav-pills .nav-link.active {
        color: #09C063;
        /* Active tab color */
        background-color: transparent;
        box-shadow: none;
        /* Remove background color */
        border-bottom: 3px solid #09C063;
        border-radius: 0%;
        /* Green underline for active tab */
    }

    .form-switch .form-check-input:checked {
        border-color: #09C063;
        background-color: #09C063;
    }

    .bg-greengradient {
        background: #8AC267;
    }
</style>
@endpush
@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        var win = navigator.platform.indexOf('Win') > -1;
        if (win && document.querySelector('#sidenav-scrollbar')) {
            var options = {
                damping: '0.5'
            }
            Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
        }
        function editInfo() {
            $('.editInfo,.infoClass').toggleClass('d-none');
        }
    </script>
    <script>
        $(document).ready(function () {
            $('#termination_checkbox').change(function() {
                if (!$(this).is(':checked')) {
                    $('#modal-form').modal('show');
                }
            });

            $('#bankDetailForm').validate({
                rules: {
                    account_holder_name: {
                        required: true,
                        minlength: 3,
                        maxlength: 100,
                        // lettersonly: true
                    },
                    account_number: {
                        required: true,
                        digits: true,
                        minlength: 8,
                        maxlength: 20
                    },
                    bank_name: {
                        required: true,
                        minlength: 3,
                        maxlength: 100
                    },
                    branch: {
                        required: true,
                        minlength: 2,
                        maxlength: 100
                    },
                    bank_code: {
                        required: true,
                        minlength: 3,
                        maxlength: 10
                    },
                    account_type: {
                        required: true
                    }
                },
                messages: {
                    account_holder_name: {
                        required: "Please enter the account holder's name",
                        lettersonly: "Name can only contain letters",
                        minlength: "Name must be at least 3 characters"
                    },
                    account_number: {
                        required: "Please enter the account number",
                        digits: "Account number must be digits only",
                        minlength: "Account number must be at least 8 digits",
                        maxlength: "Account number must be less than 20 digits"
                    },
                    bank_name: {
                        required: "Please enter the bank name"
                    },
                    branch: {
                        required: "Please enter the branch name"
                    },
                    bank_code: {
                        required: "Please enter the bank code",
                        alphanumeric: "Bank code must be alphanumeric"
                    },
                    account_type: {
                        required: "Please select an account type"
                    }
                }
            });

            @if(session('success'))
                Swal.fire({
                    title: "Success!",
                    text: @json(session('success')),
                    icon: "success",
                    confirmButtonText: "OK"
                });
            @endif
            @if(session('error'))
                Swal.fire({
                    title: "Error!",
                    text: @json(session('error')),
                    icon: "error",
                    confirmButtonText: "OK"
                });
            @endif


            let rules = {
                deduction_name: {required: true,minlength: 3,maxlength: 100},
                amount:{required: true,number: true},
                amount_currency:{required: true},
                threshold:{required: true,number: true},
                threshold_currency:{required: true},
                frequency:{required: true},
                start_date:{required: true},
                end_date:{
                    required: true,
                    //afterDate: '[name="start_date"]'
                    }
            };
            let messages = {
                deduction_name: {required: "Please enter a deduction name.",minlength: "Deduction name must be at least 3 characters long.",maxlength: "Deduction name cannot exceed 100 characters."},
                amount:{required: "Please enter an amount.",number: "Please enter a valid number."},
                amount_currency:{required: "Please select an amount currency."},
                threshold:{required: "Please enter a threshold.",number: "Please enter a valid number."},
                threshold_currency:{required: "Please select a threshold currency."},
                frequency:{required: "Please select a frequency."},
                start_date:{required: "Please select a start date."},
                end_date:{required: "Please select an end date."}
            };
            $('#addDeductionForm').validate({
                rules: rules,
                messages: messages,
            });

             // #############
            $(document).on("click", ".delete-deduction", function () {
                let deductionId = $(this).data("id");
                let url = "{{ route('emp.emp.delete-attach-deduction', ['id' => ':id']) }}".replace(':id', deductionId);

                Swal.fire({
                    title: "Are you sure?",
                    text: "You won't be able to revert this!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes, delete it!"
                }).then((result) => {
                    if (result.isConfirmed) {
                        let deleteForm = $("<form>", {
                            method: "POST",
                            action: url,
                        });

                        deleteForm.append('<input type="hidden" name="_token" value="{{ csrf_token() }}">');
                        deleteForm.append('<input type="hidden" name="_method" value="DELETE">');

                        $("body").append(deleteForm);
                        deleteForm.submit();
                    }
                });
            });

            $(document).on('change','.deduction-status',function () {
                var id = $(this).data("id");
                var isChecked = $(this).prop("checked");

                $.ajax({
                    url: "{{ route('emp.emp.deduction.status') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        id: id
                    },
                    success: function (response) {
                        if (response.success) {
                            let statusLabel = $('#status_deduction_' + id);

                            // Update badge text and color
                            if (isChecked) {
                                statusLabel.text("Active").removeClass("badge-danger").addClass("badge-success");
                            } else {
                                statusLabel.text("Inactive").removeClass("badge-success").addClass("badge-danger");
                            }
                        } else {
                            alert("Failed to update status!");
                        }
                    },
                    error: function () {
                        alert("Error updating status!");
                    }
                });
            });
        });
    </script>
@endsection
