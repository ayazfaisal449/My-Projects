@extends('admin.layouts.app-auth')
<style>
    body {
        overflow-x: hidden !important;
    }
</style>
@section('content')
    <main class="main-content  mt-0 px-5">
        <div class=" min-vh-60 m-3 border-radius-xl bg-lightgreen shadow">
            <div class="row ">
                <div class="col-md-8 col-sm-12 p-6">
                    <p class="text-success mb-3 fw-bold">
                        <i class="fa fa-arrow-left"></i> Add Employee
                    </p>
                    <h3>Select how you want to add employees?</h3>
                    <a href="" class="text-info font-italic"> <u>Download</u></a>
                    <div class="row ">
                        <div class="col-md-12 col-sm-12 p-3">
                            <div class="row ">

                                <div class="col-md-6 col-sm-6 p-2">
                                    <input type="file" name="payroll_frequency" class="d-none" id="csv_input"
                                        value="weekly">
                                    <label
                                        class="card text-center text-success px-4 py-1 vh-90 bg-white border border-success"
                                        for="csv_input">
                                        <div class="d-flex justify-content-center align-items-center flex-column mt-3 my-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20%" height="20%"
                                                viewBox="0 0 132.313 137.562" class="mt-3">
                                                <path id="Path_46140" data-name="Path 46140"
                                                    d="M92.461,125.683c.182.012.362.027.547.027h41.648a8.844,8.844,0,0,0,8.834-8.834V20.331a8.845,8.845,0,0,0-8.834-8.834H93.008c-.183,0-.365.016-.547.028V0L11.176,10.848V126.433l81.285,11.129Zm0-40.878h13.478v5.05H92.461Zm0-.631V79.031h13.478v5.143Zm0-5.774V72.5h13.478v5.9Zm0-6.531v-6.6h13.478v6.6Zm0-7.143V58.434h13.478v6.292Zm0-6.831V51.6H105.94v6.292Zm.547-41.348h41.647a3.79,3.79,0,0,1,3.786,3.786v96.546a3.791,3.791,0,0,1-3.786,3.786H93.008a3.464,3.464,0,0,1-.547-.057V90.394h44.7V50.433h-.027v-6.2H92.461V16.6A3.6,3.6,0,0,1,93.008,16.546ZM136.526,51.6V89.761h-5.891V53.444h-4.045V89.761h-3.37V57.175h-4.045V89.761h-2.968V60.86h-4.045v28.9h-5.684V51.6h30.048Zm-14.856-.537V44.773h14.92v5.66h-.064v.631Zm-.54,0h-14.92V44.773H121.13v6.291ZM31.716,75.49a13.094,13.094,0,0,0,4.651-.781l.848,4.678a14.839,14.839,0,0,1-6.333.968C22.6,80.134,18.435,74.546,18.435,67.3c0-8.686,5.706-13.671,12.99-13.862a13.626,13.626,0,0,1,6.089,1.016l-1.146,4.762a11.319,11.319,0,0,0-4.688-.9C27.33,58.385,24,61.229,24,66.958,24,72.113,26.828,75.408,31.716,75.49Zm15.519,5.3a16.452,16.452,0,0,1-7.257-1.81l1.164-4.951a14.5,14.5,0,0,0,6.439,1.77c2.713.047,4.161-1.1,4.161-2.87,0-1.695-1.249-2.669-4.392-3.849-4.28-1.565-7.034-4.014-7.034-7.878,0-4.536,3.629-8.1,9.746-8.264a15.694,15.694,0,0,1,6.786,1.205l-1.355,5.024a12.245,12.245,0,0,0-5.547-1.205C47.39,58,46.16,59.222,46.16,60.618c0,1.716,1.458,2.461,4.839,3.766,4.693,1.766,6.931,4.29,6.931,8.167C57.928,77.161,54.457,80.984,47.235,80.792Zm28.946.35-7.533-.195L59.78,53.134l6.833-.176,3.416,11.8c.969,3.34,1.854,6.564,2.529,10.088l.129,0c.719-3.389,1.614-6.744,2.6-9.985l3.7-12.221,7.108-.181Z"
                                                    transform="translate(-11.176)" fill="#6dac69" />
                                            </svg>


                                            <p class="mt-3 mx-4 mb-2 fw-bold text-xs text-nowrap">Directly Add Employee</p>
                                        </div>
                                    </label>
                                </div>


                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-4 d-lg-inline d-none p-5">
                    <img src="{{ asset('assets/img/payroll-setup.png') }}" width="90%" alt="payroll-setup">
                    </br>
                    <div class="align-content-end text-end px-5 my-4">
                      <a href="{{url('/employee/dashboard')}}">
                        <button class="btn btn-success green-gradient border-radius-md px-5" >Let's go</button>
                      </a>
                    </div>
                </div>
            </div>

        </div>
    </main>
    <div class="modal fade" id="step-unsuccessful" tabindex="-1" role="dialog" aria-labelledby="modal-notification"
        aria-hidden="true">
        <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="py-3 text-center">
                        <img src="{{ asset('assets/img/close_pr.png') }}" width="25%" alt="questions">
                        <h5 class="text-gradient text-dark  mt-4">Error!</h5>
                        <p>The CSV file you uploaded has errors</p>

                    </div>
                    <div class="py-3 my-2 text-center">

                        <button data-bs-dismiss="modal"
                            class="btn btn-sm btn-success my-2 border-radius-md green-gradient px-5">
                            Continue
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="step-successful" tabindex="-1" role="dialog" aria-labelledby="modal-notification"
        aria-hidden="true">
        <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="py-2 text-center">
                        <svg id="Success" xmlns="http://www.w3.org/2000/svg" width="17%" viewBox="0 0 127.57 127.57">
                            <path id="Path_46141" data-name="Path 46141"
                                d="M882.2,124.379a63.785,63.785,0,1,0,63.783,63.788A63.789,63.789,0,0,0,882.2,124.379Zm0,116.311a52.525,52.525,0,1,1,52.523-52.523A52.526,52.526,0,0,1,882.2,240.69Z"
                                transform="translate(-818.412 -124.379)" fill="#46af46" />
                            <path id="Path_46142" data-name="Path 46142"
                                d="M1015.335,309.779l-42.767,42.767a5.343,5.343,0,0,1-7.556,0l-14.878-14.878a5.993,5.993,0,0,1-.011-8.5,5.885,5.885,0,0,1,8.242.081l10.425,10.425,38.221-38.221a5.886,5.886,0,0,1,8.325,8.325Z"
                                transform="translate(-918.925 -260.01)" fill="#46af46" />
                        </svg>
                        <h5 class="text-gradient text-dark  mt-4">Successfully Uploaded CSV File</h5>
                        <p>Your payroll system is now ready to use</p>

                    </div>
                    <div class="py-3 my-2 text-center">

                        <a href="" class="btn btn-sm btn-success my-2 border-radius-md green-gradient px-5">
                            Continue
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <script>
        $(document).ready(function() {
            $('#csv_input').change(function() {
                // Get the file object from the input
                var file = this.files[0];

                // Check if the file exists and is of type CSV
                if (file && file.type === 'text/csv') {
                    $('#step-successful').modal('show');
                } else {
                  $('#step-unsuccessful').modal('show');
                }
            });
        });
    </script>
@endsection
