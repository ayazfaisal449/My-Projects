@extends('admin.layouts.app') @section('page_heading', 'Settings') @section('content')
<main class="main-content mt-0 px-2">
    <div class="container-fluid py-1">
        <div class="row mb-5">
            <div class="col-lg-3">
                @include('admin.settings.tabs')
            </div>
            <div class="col-lg-9 mt-lg-0 mt-4">
                <div class="card card-body px-0" id="basic-info">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-6">
                                <h5 class="">Accrual Policies</h5>
                            </div>
                            <div class="col-6 text-end">
                                <a href="{{ route('settings.accrual_policies.add') }}" class="btn btn-success green-gradient border-radius-md ms-3 px-4 py-2 mb-0">
                                    Add New Policy
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body pt-0 px-0">
                        <div class="table table-responsive">
                            <table class="table align-items-center mb-0">
                                <thead class="bg-lightgreen">
                                    <tr>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            Policy Name
                                        </th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            Updated On
                                        </th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            Updated By
                                        </th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                            Action
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="">
                                    @forelse ($accrualPolicies as $accrual)
                                    <tr>
                                        <td>{{ $accrual->policy_name ?? '' }}</td>
                                        <td><span>{{ $accrual->updated_at->format('d M, Y h:i') }}</span></td>
                                        <td><span>{{ $accrual->updatedByUser->name ?? 'N/A' }} </span></td>
                                        <td>
                                            <a href="{{ route('settings.accrual_policies.view', encrypt_id($accrual->id)) }}">
                                                <i class="fa fa-eye text-info"></i>
                                            </a>
                                            <a href="{{ route('settings.accrual_policies.edit', ['policy'=>encrypt_id('show'),'policy_id'=>encrypt_id($accrual->id)]) }}">
                                                <i class="fa fa-edit text-success"></i>
                                            </a>
                                            <a href="javascript:void(0)" class="btn btn-sm rounded-circle shadow text-danger p-2 py-1 mt-2 delete-accrual" data-id="{{ $accrual->id }}" style="border: none; background: none;">
                                                <i class="fa fa-trash text-danger"></i>
                                            </a>

                                            {{--
                                            <form action="{{ route('settings.accrual_policies.delete', $accrual->id) }}" method="POST" style="display: inline;">
                                                @csrf @method('DELETE')
                                                <button type="submit" style="border: none; background: none;" class="delete-accrual">
                                                    <i class="fa fa-trash text-danger"></i>
                                                </button>
                                            </form>
                                            --}}
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="text-center">No policy found</td>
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
    <div class="modal fade" id="next-step" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true">
        <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title font-weight-normal" id="exampleModalLabel">Add Leaves</h6>
                    <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="py-1">
                        <label class="form-label text-bold mb-0">Title</label>
                        <div class="input-group input-group-outline my-1">
                            <input type="text" class="form-control" placeholder="Sick leave" />
                        </div>
                        <label class="form-label text-bold mb-0">Leave Type</label>
                        <div class="input-group input-group-outline my-1">
                            <select class="form-select px-2 my-1" aria-label="Default select example">
                                <option value="1">Paid</option>
                                <option value="2">Unpaid</option>
                            </select>
                        </div>
                        <label class="form-label text-bold mb-0">Credit Type</label>
                        <div class="input-group input-group-outline my-1">
                            <div class="input-group input-group-outline my-1">
                                <select class="form-select px-2 my-1" aria-label="Default select example">
                                    <option value="1">Per Month</option>
                                    <option value="2">Per Year</option>
                                </select>
                            </div>
                        </div>
                        <label class="form-label text-bold mb-0">Credit Leaves</label>
                        <div class="input-group input-group-outline my-1">
                            <input type="text" class="form-control" placeholder="Department Name" />
                        </div>
                    </div>
                    <div class="py-1 my-3 text-end">
                        <a href="" class="btn btn-sm btn-success border-radius-md green-gradient px-5">
                            Save
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection 
@push('custom-css')
<style>
    .small-icon {
        font-size: 20px;
    }
</style>
@endpush 
@section('scripts') 
@include('admin.sweet_alerts.settings.accural_scripts') 
@endsection
