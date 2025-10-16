@extends('employee.layouts.app') 
@section('page_heading', 'Leave Requests') 
@section('content') 
@section('add_on_crumbs')
<div class="row justify-content-end">
   <div class="col-7 ps-5 pe-1">
      <div class="input-group input-group-outline mb-3">
         <span class="right-input-group-text px-2 bg-transparent"><i class="fas fa fa-search"></i></span>
         <input placeholder="Search" id="mysearch" type="text" name="city" class="form-control right-group" />
      </div>
   </div>
   <div class="col-4 px-0">
      <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#leaves-modal" class="btn btn-sm btn-success border-radius-md green-gradient w-100 py-2">
         Apply for leaves
      </a>
   </div>
</div>
@endsection

@include('employee.leaves.cards')

<div class="container-fluid py-0">
   <div class="row mt-2">
      <div class="col-12">
         <div class="card">
            <!-- Card header -->
            <div class="card-header p-0"><x-validation-error /></div>
               <div class="row">
                  <div class="col-md-12 text-end pt-3" style="margin: -7px;">
                     <a href="{{ route('employee.leave_requests.accrual_policy') }}" class="btn btn-sm btn-primary">Accrual Policy</a>
                  </div>
               </div>
            <div class="table-responsive pt-0">
               <table class="table table-flush" id="datatable-search">
                  <thead class="thead-light bg-lightgreen">
                     <tr>
                        <th class="text-start">Leave Type</th>
                        <th class="text-start">Duration</th>
                        <th class="text-start">Date</th>
                        <th class="text-start">Status</th>
                        <th class="text-start">Reason</th>
                     </tr>
                  </thead>
                  <tbody style="font-size: 15px;">
                    @forelse ($requests as $request)
                    <tr>
                        <td class="text-start">{{ $request->leaveType->title ?? '' }}</td>
                        <td class="text-start">
                            @php
                                $totalDays = \Carbon\Carbon::parse($request->start_date)->diffInDays(\Carbon\Carbon::parse($request->end_date));
                            @endphp
                            {{ $totalDays }} {{ $totalDays == 1 ? 'day' : 'days' }}
                        </td>
                        <td class="text-start">{{ \Carbon\Carbon::parse($request->start_date)->format('d F Y') }} - {{ \Carbon\Carbon::parse($request->end_date)->format('d F Y') }}</td>
                        <td class="text-start">
                           @if ($request->status == 'pending')
                              <span class="badge badge-info px-3"> 
                                 <i class="fa fa-regular fa fa-ellipsis"></i></i> Pending 
                              </span>
                           @elseif ($request->status == 'approved')
                              <span class="badge badge-success"> <i class="fa fa-regular fa-circle-check"></i> Approved </span>
                           @elseif ($request->status == 'cancelled')
                              <span class="badge badge-danger"> <i class="fa fa-regular fa-circle-xmark"></i> Cancelled </span>
                           @endif
                        </td>
                        <td class="text-start">
                           <span data-toggle="tooltip" data-placement="top" title="{{ $request->reason ?? '' }}">{{ Str::limit($request->reason, 20, '...') }}</span></td>
                        </td>
                     </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">{{ __('No Requests Found !!') }}</td>
                    </tr>
                    @endforelse
                  </tbody>
               </table>
            </div>
         </div>
      </div>
   </div>
</div>
<div class="modal fade" id="leaves-modal" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true">
   <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h6 class="modal-title text-bolder" id="exampleModalLabel">Request Leave</h6>
            <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">×</span>
            </button>
         </div>
         <form action="{{ route('employee.leave_requests.store') }}" method="post" id="leaves-form">
            @csrf
            <div class="modal-body">
                <div class="py-1">
                <div class="row">
                    <div class="col-md-12">
                        <label class="form-label text-bold mb-0">Leave Type</label>
                        <div class="input-group input-group-outline my-1">
                            <select name="leave_type_id" class="form-select border px-2 w-100 rounded"> 
                            <option value="" selected>Select Leave Type</option>
                            @foreach ($leaveTypes as $leaveType)
                                <option value="{{ $leaveType->id }}">{{ $leaveType->title ?? '' }}</option>
                            @endforeach
                            </select>
                        </div>
                        <div id="policy_data" class="alert alert-danger d-flex align-items-top mt-2 rounded p-1 d-none" role="alert" style="background-image: linear-gradient(195deg, #e9bcbc 0%, #f5c2c0 100%);">
                            <div>
                              <i class="fas fa-exclamation-circle me-2"></i>
                            </div>
                            <div class="p-0 m-0" id="leave-type-data">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-6">
                        <label class="form-label text-bold mb-0">Date From</label>
                        <div class="input-group input-group-outline my-1">
                            <input type="date" class="form-control w-100 rounded" name="start_date" />
                        </div>
                    </div>
                    <div class="col-6">
                        <label class="form-label text-bold mb-0">Date To</label>
                        <div class="input-group input-group-outline my-1">
                            <input type="date" class="form-control w-100 rounded" name="end_date" />
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <label class="form-label text-bold mb-0">Reason</label>
                        <div class="input-group input-group-outline my-1">
                            <input type="text" class="form-control w-100 rounded" name="reason" placeholder="Enter Reason" />
                        </div>
                    </div>
                </div>
                </div>
            </div>
            <div class="py-1 px-3 text-end">
                <button type="submit" id="btn_submit_leave" class="btn btn-sm btn-success border-radius-md green-gradient p-2 px-3">
                    Submit
                </button>
            </div>
         </form>
      </div>
   </div>
</div>
@endsection 
@push('custom-css')
<style>
   .bread-crumb-expection {
      display: none !important;
   }
   .input-group.input-group-outline .right-group {
      padding: 0.5rem 1.85rem !important;
   }
   .dataTable-wrapper .dataTable-top {
      padding: 0px !important;
   }
</style>
@endpush 
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
   const dataTableSearch = new simpleDatatables.DataTable("#datatable-search", {
      searchable: false,
      fixedHeight: true,
      perPageSelect: false,
   });
   $("#mysearch").on("keyup", function () {
      dataTableSearch.search(this.value).draw();
   });
</script>
<script>
// Error display
   @if(session('success'))
      Swal.fire({
            title: "Success!",
            text: @json(session('success')),
            icon: "success",
            confirmButtonText: "OK",
      });
   @endif
   @if(session('error'))
      Swal.fire({
            title: "Error!",
            text: @json(session('error')),
            icon: "error",
            confirmButtonText: "OK",
      });
   @endif
</script>
<script>
    $(document).ready(function () {
         $.validator.addMethod("endAfterStart", function(value, element) {
               let startDate = $('input[name="start_date"]').val();
               if (!startDate || !value) return true;
               return new Date(startDate) < new Date(value);
         }, "End date must be after start date.");

         $.validator.addMethod("futureDate", function(value, element) {
               if (!value) return true;
               let today = new Date();
               today.setHours(0, 0, 0, 0);
               let inputDate = new Date(value);
               inputDate.setHours(0, 0, 0, 0);
               return inputDate > today;
         }, "Start Date must be in the future");

        $('#leaves-form').validate({
            rules: {
                leave_type_id: {
                    required: true,
                },
                start_date: {
                    required: true,
                    futureDate: false,
                },
                end_date: {
                    required: true,
                     endAfterStart: false,
                },
                reason: {
                    required: true,
                  //   minlength: 5,
                    maxlength: 200,
                }
            },
            messages: {
                leave_type_id: {
                    required: "Please select leave type",
                },
                start_date: {
                    required: "Please select from date",
                },
                end_date: {
                    required: "Please select to date",
                },
                reason: {
                    required: "Please enter reason",
                    minlength: "Reason must be at least 5 characters",
                    maxlength: "Reason must be less than 200 characters",
                }
            }
        });

        $('select[name="leave_type_id"]').on('change', function() {
            var leaveTypeId = $(this).val();
            const url = "{{ route('employee.leave_requests.check_leave_balance', ['leaveId' => '__ID__']) }}".replace('__ID__', leaveTypeId);
            $.ajax({
               url: url,
               type: 'GET',
               success: function(response) {
                  if (response.success) {
                     if (response.leave_type !== null) {
                        $('#policy_data').removeClass('d-none');
                        $('#leave-type-data').html(
                           `<p class="p-0 m-0" style="font-weight: 400;">Yearly Total: ${response.leave_type.yearly_total}</p>
                           <p class="p-0 m-0" style="font-weight: 400;">Accrued: ${response.leave_type.accrued}</p>
                           <p class="p-0 m-0" style="font-weight: 400;">Available: ${response.available_balance}</p>`
                           );
                           $('#btn_submit_leave').prop('disabled', false);
                     } else {
                        $('#policy_data').removeClass('d-none');
                        $('#leave-type-data').html(`<p class="p-0 m-0" style="font-weight: 400;">You are not eligible for this leave type.</p>`);
                        $('#btn_submit_leave').prop('disabled', true);
                     }
                  } else {
                     $('#policy_data').removeClass('d-none');
                     $('#leave-type-data').html(`<p class="p-0 m-0" style="font-weight: 400;">You are not eligible for this leave type.</p>`);
                     $('#btn_submit_leave').prop('disabled', true);
                  }
               }
            });
         });
    });
</script>
@endsection
