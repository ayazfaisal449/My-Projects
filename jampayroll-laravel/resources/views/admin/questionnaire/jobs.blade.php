@extends('admin.layouts.app-auth')
@section('content')
<main class="main-content mt-0 px-5">
    <div class="min-vh-60 m-3 border-radius-xl bg-lightgreen shadow">
        <form id="jobForm" action="{{ route('job.store',['company_id' => request()->company_id]) }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-8 col-sm-12 p-6 pb-0">
                    <h2 class="mb-3">
                        What job titles are used in your organization?
                    </h2>
                    <div class="w-70 mx-3">
                        <div class="row">
                            <div id="jobsWrapper">
                                @forelse ($jobs as $job)
                                <div class="jobs-row row">
                                    <div class="col-12">
                                        <label class="form-label text-bold text-dark">Job Title</label>
                                        <div class="input-group input-group-outline mb-3 focused is-focused">
                                            <input type="hidden" name="jobs[{{ $loop->index }}][id]" value="{{ $job->id ?? '' }}" />
                                            <input type="text" name="jobs[{{ $loop->index }}][job_title]" value="{{ $job->job_title ?? '' }}" class="form-control w-100 rounded" placeholder="Manager" />
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <div class="jobs-row row">
                                    <div class="col-12">
                                        <label class="form-label text-bold text-dark">Job Title</label>
                                        <div class="input-group input-group-outline mb-3 focused is-focused">
                                            <input type="hidden" name="jobs[0][id]" value="0" />
                                            <input type="text" name="jobs[0][job_title]" class="form-control w-100 rounded" placeholder="Manager" />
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
                </div>
                <div class="col-4 d-lg-inline d-none p-5 pb-0">
                    <img src="{{asset('assets/img/payroll-setup.png')}}" width="100%" alt="payroll-setup" />
                    <!-- <div class="align-content-end mt-5 text-end px-4">
                        <button data-bs-toggle="modal" data-bs-target="#next-step" class="btn btn-success green-gradient border-radius-md ms-3 px-4 py-2 mb-0" type="submit">Let's go</button>
                    </div> -->
                </div>
                <div id="footer-btn" class="col-6 text-end pb-3 px-5 mt-sm-n4">
                    <a href="{{url('/todo')}}" class="btn btn-outline-danger ms-3 px-4 py-2 mb-0 skip_btn"> Skip <span class="fa fa-step-forward text-dark"></span> </a>
                    <a href="{{url('/todo')}}">
                        <button class="btn btn-success green-gradient border-radius-md ms-3 px-4 py-2 mb-0" type="submit">Next</button>
                    </a>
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
    let jobCount = {{ count($jobs) }};
    let countJob = jobCount > 0 ? jobCount : 1;

    function duplicateForm() {
        const wrapper = document.getElementById("jobsWrapper");
        const newDiv = document.createElement("div");
        newDiv.classList.add("jobs-row", "row");
        newDiv.innerHTML = `
            <div class="col-12">
                <label class="form-label text-bold text-dark">Job Title</label>
                <div class="input-group input-group-outline mb-3">
                    <input type="hidden" name="jobs[${countJob}][id]" value="0" />
                    <input type="text" name="jobs[${countJob}][job_title]" class="form-control w-100 rounded" placeholder="Manager" />
                </div>
            </div>
            `;
        wrapper.appendChild(newDiv);

        // Add jQuery validation rules dynamically
        $(`[name="jobs[${countJob}][job_title]"]`).rules("add", {
            required: true,
            maxlength: 200,
            messages: {
                required: "Job title is required",
                maxlength: "Job title should not exceed 200 characters"
            },
        });
        countJob++;
    }
    
    $(document).ready(function () {
        $("#jobForm").validate({
            rules: {
                "jobs[0][job_title]": {
                    required: true,
                    maxlength: 200
                }
            },
            messages: {
                "jobs[0][job_title]": {
                    required: "Job title is required",
                    maxlength: "Job title should not exceed 200 characters"
                }
            }
        });
    });
</script>
@endsection
