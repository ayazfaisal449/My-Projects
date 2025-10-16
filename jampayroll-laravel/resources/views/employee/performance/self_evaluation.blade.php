@extends('employee.layouts.app')
@section('page_heading', 'Performance')
@section('add_on_crumbs')
    <div class="row justify-content-end mt-n4">
        <div class="col-6">
            <div class="input-group input-group-outline mb-1">
                <span class="right-input-group-text px-3 bg-transparent"><i class="fas fa fa-search"></i></span>
                <input placeholder="Search" id="mysearch" type="text" name="city" class="form-control right-group">
            </div>
        </div>
    </div>
@endsection
@section('content')
    @include('employee.performance.cards')
    <style>
        .input-group.input-group-outline>.custom-padding {
            padding: 0.325rem 0.75rem !important;
        }
    </style>
    <div class="row mt-2 h-100 py-1 px-4">
        <div class="col-12">
            <div class="card px-3">
                <!-- Card header -->
                <div class="card-header pb-0 ">
                    <div class="row justify-content-center">
                        <div class="col-md-9 my-1">
                            <h5 class="mb-0 ">Self Evaluation</h5>
                        </div>
                        <div class="col-md-3 my-1">
                        </div>
                        <div class="car-body">
                            <div class="row bg-lightgreen border-radius-lg  shadow" style="opacity: 0.7 !important">
                                <div class="col-2 my-2 text-bold text-dark">
                                    Title
                                </div>
                                <div class="col-7 my-2 text-bold text-dark">
                                    Title
                                </div>
                                <div class="col-3  my-2">
                                    <div class="row">
                                        <div class="col-6 text-bold">Assigned To</div>
                                        <div class="col-6">Everyone</div>

                                    </div>
                                </div>
                                <div class="col-2 my-2 text-bold text-dark">
                                    Description
                                </div>
                                <div class="col-7 my-2 text-bold text-dark">
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor
                                    incididunt ut
                                    labore et dolore magna aliqua.
                                </div>
                                <div class="col-3 my-2">
                                    <div class="row">
                                        <div class="col-6 text-bold px-1">Performed By</div>
                                        <div class="col-6">John Doe</div>
                                    </div>
                                </div>
                                <div class="col-2 my-2 text-bold text-dark">
                                    Comments
                                </div>
                                <div class="col-10 my-2 text-bold text-dark">
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor
                                    incididunt ut
                                    labore et dolore magna aliqua.
                                </div>

                            </div>
                        </div>
                        <div class="row border card shadow-none my-3">
                            <div class="col-12 my-2 text-bold">
                                Section 01
                            </div>
                            <div class="col-12 my-2">
                                Question 01 Lorem ipsum dolor sit amet, consectetur?
                            </div>
                            <div class="col-12 my-2 text-bold d-flex">
                                <span class="mx-2"> Answer</span>
                                <span>
                                    <div class="d-flex">
                                        <div class="form-check  ps-2 text-dark">
                                            <input class="form-check-input" type="radio" name="flexRadioDefault"
                                                id="customRadio1">
                                            <label class="custom-control-label" for="customRadio1">Yes</label>
                                        </div>
                                        <div class="form-check ">
                                            <input class="form-check-input" type="radio" name="flexRadioDefault"
                                                id="customRadio2">
                                            <label class="custom-control-label" for="customRadio2">No</label>
                                        </div>

                                    </div>
                                </span>
                            </div>
                            <div class="col-12 my-2">
                                Question 02 Lorem ipsum dolor sit amet, consectetur?
                            </div>
                            <div class="col-12 my-2 text-bold d-flex">
                                <span class="mx-2"> Answer</span>
                                <span>
                                    <div class="d-flex">
                                        <div class="form-check  ps-2 text-dark">
                                            <input class="form-check-input" type="radio" name="flexRadioDefault"
                                                id="customRadio1">
                                            <label class="custom-control-label" for="customRadio1">A</label>
                                        </div>
                                        <div class="form-check ">
                                            <input class="form-check-input" type="radio" name="flexRadioDefault"
                                                id="customRadio2">
                                            <label class="custom-control-label" for="customRadio2">B</label>
                                        </div>

                                    </div>
                                </span>
                            </div>
                            <div class="col-12 my-2">
                                Question 03 Lorem ipsum dolor sit amet, consectetur?
                            </div>
                            <div class="col-12 my-2 text-bold d-flex">
                                <span class="mx-2"> Answer</span>
                                <span class="w-40 before-review">
                                    <div class="text-normal">
                                        <div class="input-group input-group-outline">
                                            <input type="text" class="form-control custom-padding"
                                                placeholder="add text">
                                        </div>
                                    </div>
                                </span>
                                <span class="after-review d-none">
                                    <div class="text-normal">
                                        Lorem ipsum dolor sit amet, consectetur.
                                    </div>
                                </span>
                            </div>

                        </div>
                        <div class="py-0 my-1 px-3 text-end before-review">
                            <a href="javascript:void(0)" id="check-review"
                                class="btn btn-sm btn-success  border-radius-md green-gradient p-2 px-3">
                                Review
                            </a>
                        </div>
                        <div class="py-0 my-1 px-3 text-end d-none after-review">
                            <a href="javascript:void(0)" id="cancel-review"
                                class="btn btn-sm btn-outline-success  border-radius-md p-2 px-4">
                                Back
                            </a>
                            <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#submit-form"
                                class="btn btn-sm btn-success  border-radius-md green-gradient p-2 px-4">
                                Submit
                            </a>
                        </div>

                    </div>

                </div>

            </div>
        </div>
    </div>
    <div class="modal fade" id="submit-form" tabindex="-1" role="dialog" aria-labelledby="modal-notification"
        aria-hidden="true">
        <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="py-3 text-center">
                        <img src="{{ asset('assets/img/question.svg') }}" width="25%" alt="questions">
                        <h4 class="text-gradient text-dark text-bolder  mt-4">Are your sure you want to submit?</h4>

                    </div>
                    <div class="py-3 my-3 text-center">

                        <a href=""
                            class="btn btn-sm bg-gradient-danger text-dark my-4 border-radius-md px-5 my-4 text-white">
                            No
                        </a>
                        <a href="javascript:void(0)" id="submit_info"
                            class="btn btn-sm btn-success my-4 border-radius-md green-gradient px-5">
                            Yes
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <script src="{{ asset('assets/js/plugins/sweetalert.min.js') }}"></script>

    <script>
        $('#cancel-review,#check-review').click(function() {
            $('.before-review,.after-review').toggleClass('d-none');
        });
        $('#submit_info').click(function() {
            Swal.fire({
                title: "Submitted Successfully",
                icon: "success",
                confirmButtonText: "Continue",
                customClass: {
                    confirmButton: 'custom-confirm-button px-5 green-gradient',
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '{{url("/employee_portal/performance")}}'; // Replace with your desired URL
                }
            });
        });
    </script>
@endsection
