@extends('admin.layouts.app')
@section('page_heading', 'Settings')
@section('content')
<main class="main-content  mt-0 px-2">
   <div class="container-fluid  py-1">
      <div class="row mb-5">
         <div class="col-lg-3">
            @include('admin.settings.tabs')
         </div>
         <div class="col-lg-9 mt-lg-0 mt-4">
            <div class="card card-body px-0" id="basic-info">
               <div class="card-header">
                  <x-validation-error />
                  <div class="row">
                     <div class="col-6">
                        <h5 class="">Leave Types</h5>
                     </div>
                     <div class="col-6 text-end">
                        <button data-bs-toggle="modal" data-bs-target="#add-leave-type"
                           class="btn btn-success green-gradient border-radius-md ms-3 px-4 py-2 mb-0"
                           type="submit">Add Leave</button>
                     </div>
                  </div>
               </div>
               <div class="card-body pt-0 px-0">
                  <div class="table table-responsive">
                     <table class="table align-items-center mb-0">
                        <thead class="bg-lightgreen">
                           <tr>
                              <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                 Title
                              </th>
                              <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                 Leave Type
                              </th>
                              <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                 Status
                              </th>
                              <th
                                 class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                 Action
                              </th>
                           </tr>
                        </thead>
                        <tbody>
                           @forelse ($leaveTypes as $leaveType)
                           <tr>
                              <td class="px-4 py-1">{{ $leaveType->title }}</td>
                              <td class="px-4 py-1">
                                 <span class="status-label badge {{ $leaveType->leave_type == 'paid' ? 'badge-success' : 'badge-danger' }}">
                                 {{ ucfirst($leaveType->leave_type) }}
                                 </span>
                              </td>
                              <td class="d-flex align-items-center ">
                                 <span class="font-weight-bolder {{ $leaveType->status == '1' ? 'text-success' : 'text-secondary' }}">
                                 {{ $leaveType->status == '1' ? 'Active' : 'Inactive' }}
                                 </span>
                              </td>
                              <td class="px-2 py-1">
                                 <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#add-leave-type-{{ $leaveType->id }}"
                                    class="btn btn-sm rounded-circle shadow text-success p-2 py-1">
                                    <i class="fa fa-edit fa-sm"></i>
                                 </a>
                                 <a href="javascript:void(0)" class="btn btn-sm rounded-circle shadow text-danger p-2 py-1 delete-leave-type"
                                    data-id="{{ $leaveType->id }}">
                                    <i class="fa fa-trash fa-sm"></i>
                                 </a>
                                 <div class="modal fade" id="add-leave-type-{{ $leaveType->id }}" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true">
                                    <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
                                       <div class="modal-content" style="background: white">
                                          <div class="modal-header">
                                             <h6 class="modal-title font-weight-normal" id="exampleModalLabel">Edit Leaves</h6>
                                             <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                                             <span aria-hidden="true">×</span>
                                             </button>
                                          </div>
                                          <form id="editLeaveType_{{ $leaveType->id }}" action="{{ route('settings.leave_type.update', $leaveType->id) }}" method="POST">
                                             @csrf
                                             @method('PUT')
                                             <div class="modal-body">
                                                <div class="py-1 ">
                                                   <label class="form-label text-bold mb-0">Title</label>
                                                   <div class="input-group input-group-outline my-1">
                                                      <input type="text" class="form-control w-100 rounded" name="title" value="{{ old('title', $leaveType->title ?? '') }}" placeholder="Sick leave" required>
                                                   </div>
                                                   <label class="form-label text-bold mb-0">Leave Type</label>
                                                   <div class="input-group input-group-outline my-1">
                                                      @php
                                                      $leave_types = ['paid', 'unpaid'];
                                                      @endphp
                                                      <select class="form-select border px-2 w-100 rounded" name="leave_type" required>
                                                         <option value="" disabled>Select</option>
                                                         @foreach ($leave_types as $leave_type)
                                                         <option @selected($leave_type == $leaveType->leave_type) value="{{ $leave_type }}">{{ ucfirst($leave_type) }}</option>
                                                         @endforeach
                                                      </select>
                                                   </div>
                                                   <label class="form-label text-bold mb-0">Status</label>
                                                   <div class="input-group input-group-outline my-1">
                                                      <div class="input-group input-group-outline my-1">
                                                         @php
                                                         $statuses = ['1' => 'Active', '0'=>'Inactive'];
                                                         @endphp
                                                         <select class="form-select border px-2 w-100 rounded" name="status" required>
                                                            <option value="" disabled>Select</option>
                                                            @foreach ($statuses as $key => $status)
                                                            <option @selected($key == $leaveType->status)  value="{{ $key }}">{{ $status }}</option>
                                                            @endforeach
                                                         </select>
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="py-1 my-3 mb-0 text-end">
                                                   <button id="{{ $leaveType->id }}" class="btn btn-sm btn-success border-radius-md green-gradient px-5 edit-leave-type" type="submit">
                                                   {{ __('Update') }}
                                                   </button>
                                                </div>
                                             </div>
                                          </form>
                                       </div>
                                    </div>
                                 </div>
                              </td>
                           </tr>
                           @empty
                           <tr>
                              <td colspan="4" class="text-center">
                                 {{ __('No Leave Type Found !!') }}
                              </td>
                           </tr>
                           @endforelse
                        </tbody>
                     </table>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
   <div class="modal fade" id="add-leave-type" tabindex="-1" role="dialog" aria-labelledby="modal-notification"
      aria-hidden="true">
      <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
         <div class="modal-content">
            <div class="modal-header">
               <h6 class="modal-title font-weight-normal" id="exampleModalLabel">Add Leaves</h6>
               <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">×</span>
               </button>
            </div>
            <form id="storeLeaveForm" action="{{ route('settings.leave_type.store') }}" method="POST">
               @csrf
               <div class="modal-body">
                  <div class="py-1 ">
                     <label class="form-label text-bold mb-0">Title</label>
                     <div class="input-group input-group-outline my-1">
                        <input type="text" class="form-control w-100 rounded" name="title" placeholder="Sick leave" required>
                     </div>
                     <label class="form-label text-bold mb-0">Leave Type</label>
                     <div class="input-group input-group-outline my-1">
                        @php
                        $leave_types = ['paid', 'unpaid'];
                        @endphp
                        <select class="form-select border px-2 w-100 rounded" name="leave_type" required>
                           <option value="" disabled>Select</option>
                           @foreach ($leave_types as $leave_type)
                           <option value="{{ $leave_type }}">{{ ucfirst($leave_type) }}</option>
                           @endforeach
                        </select>
                     </div>
                     <label class="form-label text-bold mb-0">Status</label>
                     <div class="input-group input-group-outline my-1">
                        <div class="input-group input-group-outline my-1">
                           @php
                           $statuses = ['1' => 'Active', '0'=>'Inactive'];
                           @endphp
                           <select class="form-select border px-2 w-100 rounded" name="status" required>
                              <option value="" disabled>Select</option>
                              @foreach ($statuses as $key => $status)
                              <option value="{{ $key }}">{{ $status }}</option>
                              @endforeach
                           </select>
                        </div>
                     </div>
                  </div>
                  <div class="py-1 my-3 mb-0 text-end">
                     <button class="btn btn-sm btn-success border-radius-md green-gradient px-5" type="submit">
                     Save
                     </button>
                  </div>
               </div>
            </form>
         </div>
      </div>
   </div>
</main>
@endsection
@push('custom-css')
<style>
   .small-icon {
   font-size: 20px;
   /* Adjust the size as needed */
   }
</style>
@endpush
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
   $(document).ready(function () {
       $(document).on("click", ".delete-leave-type", function () {
           let leaveTypeId = $(this).data("id");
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
                       action: `/settings/leave_type/${leaveTypeId}`
                   });
   
                   deleteForm.append('<input type="hidden" name="_token" value="{{ csrf_token() }}">');
                   deleteForm.append('<input type="hidden" name="_method" value="DELETE">');
   
                   $("body").append(deleteForm);
                   deleteForm.submit();
               }
           });
       });
   
       // Display success message if session has 'success'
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

       $('#storeLeaveForm').validate({
        rules: {
            title: {
                required: true,
                minlength: 3,
                maxlength: 100
            },
            leave_type: {
                required: true
            },
            status: {
                required: true
            }
        },
        messages: {
            title: {
                required: "Please enter a title",
                minlength: "Title must be at least 3 characters long",
                maxlength: "Title cannot exceed 100 characters"
            },
            leave_type: {
                required: "Please select a leave type"
            },
            status: {
                required: "Please select a status"
            }
        }
       });

       $('.edit-leave-type').click( function () {
        let leaveTypeId = $(this).attr('id');
        $('#editLeaveType_'+leaveTypeId).validate({
            rules: {
                title: {
                    required: true,
                    minlength: 3,
                    maxlength: 100
                },
                leave_type: {
                    required: true
                },
                status: {
                    required: true
                }
            },
            messages: {
                title: {
                    required: "Please enter a title",
                    minlength: "Title must be at least 3 characters long",
                    maxlength: "Title cannot exceed 100 characters"
                },
                leave_type: {
                    required: "Please select a leave type"
                },
                status: {
                    required: "Please select a status"
                }
            }
        });
       });
   });
</script>
@endsection