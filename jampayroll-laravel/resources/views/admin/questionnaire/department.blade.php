@extends('admin.layouts.app-auth')
@section('content')
<main class="main-content mt-0 px-5">
    <div class="min-vh-60 m-3 border-radius-xl bg-lightgreen shadow">
        <x-validation-error />
        <form id="departmentForm" action="{{ route('department.store', ['company_id' => request()->company_id]) }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-8 col-sm-12 p-6 pb-0">
                    <h2 class="mb-3">Would you like to add departments?</h2>
                    <div class="w-70 mx-3">
                        <div id="departmentsWrapper">
                            @forelse ($departments as $department)
                            <div class="departments-row row">
                                <div class="col-12">
                                    <label class="form-label text-bold text-dark">Department Name</label>
                                    <div class="input-group input-group-outline mb-3">
                                        <input type="hidden" name="departments[{{ $loop->index }}][id]" value="{{ $department->id ?? '' }}" />
                                        <input type="text" name="departments[{{ $loop->index }}][department_name]" value="{{ $department->department_name ?? '' }}" class="form-control w-100 rounded" placeholder="Enter Name" />
                                    </div>
                                </div>
                            </div>
                            @empty
                            <div class="departments-row row">
                                <div class="col-12">
                                    <label class="form-label text-bold text-dark">Department Name</label>
                                    <div class="input-group input-group-outline mb-3">
                                         <input type="hidden" name="departments[0][id]" value="0" />
                                        <input type="text" name="departments[0][department_name]" class="form-control w-100 rounded" placeholder="Enter Name" />
                                    </div>
                                </div>
                            </div>
                            @endforelse
                        </div>
                        <div class="col-12 mb-5">
                            <a href="javascript:void(0)" onclick="duplicateForm()" class="text-decoration-underline text-info">
                                + Add More
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-4 d-lg-inline d-none p-5 pb-0">
                    <img src="{{ asset('assets/img/payroll-setup.png') }}" width="100%" alt="payroll-setup" />
                </div>
                <div id="footer-btn" class="col-6 text-end pb-3 px-5 mt-sm-n4">
                    <a href="{{ route('job', ['company_id' => request()->company_id]) }}" class="btn btn-outline-danger ms-3 px-4 py-2 mb-0 skip_btn"> Skip <span class="fa fa-step-forward text-dark"></span> </a>
                    <button class="btn btn-success green-gradient border-radius-md ms-3 px-4 py-2 mb-0" type="submit">
                        Next
                    </button>
                </div>
            </div>
        </form>
    </div>
</main>
{{--
<div class="modal fade" id="next-step" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true">
    <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="py-3 text-center">
                    <img src="{{asset('assets/img/question.svg')}}" width="25%" alt="questions" />
                    <h5 class="text-gradient text-dark mt-4">Do you want to continue to adding more employees?</h5>
                </div>
                <div class="py-3 my-3 text-center">
                    <a href="{{url('/dashboard')}}" class="btn btn-sm btn-outline-success text-dark my-4 border-radius-md px-2 mx-1">
                        Go to Dashboard
                    </a>
                    <a href="{{url('/addemployee')}}" class="btn btn-sm btn-success my-4 border-radius-md green-gradient px-5">
                        Yes
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
--}}
@endsection
@push('custom-css')
<style>
    body {
        overflow-x: hidden !important;
    }
</style>
@endpush
@section('scripts')
<script>
    let depCount = {{ count($departments) }};
    let countDepartment = depCount > 0 ? depCount : 1;
    
    function duplicateForm() {
        const wrapper = document.getElementById("departmentsWrapper");
        const newDiv = document.createElement("div");
        newDiv.classList.add("departments-row", "row");
        newDiv.innerHTML = `
                <div class="col-12">
                    <label class="form-label text-bold text-dark">Department Name</label>
                    <div class="input-group input-group-outline mb-3">
                        <input type="hidden" name="departments[${countDepartment}][id]" value="0" />
                        <input type="text" name="departments[${countDepartment}][department_name]" class="form-control w-100 rounded" placeholder="Enter Name" />
                    </div>
                </div>
            `;
        wrapper.appendChild(newDiv);

        // Add jQuery validation rules dynamically
        $(`[name="departments[${countDepartment}][department_name]"]`).rules("add", {
            required: true,
            maxlength: 200,
            messages: {
                required: "Please enter department name",
                maxlength: "Department name should not exceed 200 characters",
            },
        });
        countDepartment++;
    }

$(document).ready(function () {
    $("#departmentForm").validate({
        rules: {
            "departments[0][department_name]": {
                required: true,
                maxlength: 200,
            },
        },
        messages: {
            "departments[0][department_name]": {
                required: "Please enter department name",
                maxlength: "Department name should not exceed 200 characters",
            },
        },
    });
});
</script>
@endsection
