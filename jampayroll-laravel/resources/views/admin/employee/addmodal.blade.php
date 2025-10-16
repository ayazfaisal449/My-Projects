@extends('admin.layouts.app-auth')
@section('content')
    <style>
        .red-gradient {
            background: linear-gradient(141deg, #e6194b 0%, #e6194b 51%, #e6194b 100%) !important;
        }
    </style>
    <main class="main-content  mt-0 px-5">
        <div class=" min-vh-60 m-3 border-radius-xl bg-lightgreen shadow">
            <div class="row ">
                <div class="col-md-8 col-sm-12 p-6">
                    <p class="text-success mb-3 fw-bold">
                        <a href="{{ route('todo.step4', $company) }}" class="text-success"> <i class="fa fa-arrow-left"></i>
                        </a> Add Employee
                    </p>
                    <h3>Select how you want to add employees?</h3>
                    <div class="row ">
                        <div class="col-md-12 col-sm-12 p-3">
                            <div class="row ">

                                <div class="col-md-4 col-sm-6 p-2 px-4">
                                    <input type="radio" name="payroll_frequency" class="d-none" id="add_csv"
                                        value="weekly">
                                    <label
                                        class="card text-center text-success px-4 py-2 vh-95 bg-white border border-success"
                                        for="add_csv">
                                        <div class="d-flex justify-content-center align-items-center flex-column mt-3 mb-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="35%" height="35%"
                                                viewBox="0 0 79.873 76.898" class="mt-3 d-none">
                                                <g id="calendar-grey" transform="translate(-65.1 -98.2)">
                                                    <path id="Path_45964" data-name="Path 45964"
                                                        d="M134.06,171h-9.639a2.789,2.789,0,0,0,0,5.577h9.639a5.171,5.171,0,0,1,5.335,4.964v3.932H70.686v-3.932a5.159,5.159,0,0,1,5.335-4.964H86.284a2.789,2.789,0,1,0,0-5.577H76.012A10.747,10.747,0,0,0,65.1,181.541v49.05a10.747,10.747,0,0,0,10.912,10.541H134.06a10.747,10.747,0,0,0,10.912-10.541V181.55A10.749,10.749,0,0,0,134.06,171Zm0,64.564H76.012a5.171,5.171,0,0,1-5.335-4.964V191.059h68.709V230.6A5.151,5.151,0,0,1,134.06,235.564Z"
                                                        transform="translate(0 -66.033)" fill="#d6d6d6"></path>
                                                    <path id="Path_45965" data-name="Path 45965"
                                                        d="M357.258,109.252a2.787,2.787,0,0,0-3.318.66,8.487,8.487,0,0,1-.372-2.612,8.378,8.378,0,0,1,.428-2.77,2.794,2.794,0,0,0,4.2-3.569,5,5,0,0,0-4.332-2.761c-3.4,0-5.865,3.83-5.865,9.091s2.454,9.109,5.856,9.109c1.915,0,3.625-1.246,4.685-3.411A2.794,2.794,0,0,0,357.258,109.252Zm17.5.13a2.787,2.787,0,0,0-3.318.66,8.488,8.488,0,0,1-.372-2.612,8.377,8.377,0,0,1,.428-2.77,2.794,2.794,0,0,0,4.2-3.569,5,5,0,0,0-4.332-2.761c-3.4,0-5.865,3.83-5.865,9.091s2.463,9.091,5.865,9.091c1.915,0,3.625-1.246,4.685-3.411A2.806,2.806,0,0,0,374.761,109.382Z"
                                                        transform="translate(-256.604)" fill="#d6d6d6"></path>
                                                    <path id="Path_45966" data-name="Path 45966"
                                                        d="M219.736,514.5H173.289a2.789,2.789,0,1,0,0,5.577h46.448a2.789,2.789,0,1,0,0-5.577Zm-2.956,16.294H209.9a2.789,2.789,0,0,0,0,5.577h6.878a2.789,2.789,0,0,0,0-5.577Zm-17.577,0H173.289a2.789,2.789,0,0,0,0,5.577H199.2a2.789,2.789,0,0,0,0-5.577Z"
                                                        transform="translate(-95.603 -377.604)" fill="#d6d6d6"></path>
                                                </g>
                                            </svg>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="26%" height="26%"
                                                viewBox="0 0 64.774 52.62" class="mt-3">
                                                <g id="Directly_Add_Employee" data-name="Directly Add Employee"
                                                    transform="translate(0 -2)">
                                                    <ellipse id="Ellipse_309" data-name="Ellipse 309" cx="6.5"
                                                        cy="5.5" rx="6.5" ry="5.5"
                                                        transform="translate(17 14.02)" fill="none" stroke="#21a364"
                                                        stroke-width="4" opacity="0.67"></ellipse>
                                                    <path id="Path_46130" data-name="Path 46130"
                                                        d="M29.31,19.077c0,3.357,0,6.077-12.155,6.077S5,22.434,5,19.077,10.442,13,17.155,13,29.31,15.721,29.31,19.077Z"
                                                        transform="translate(6.116 18.348)" fill="none" stroke="#21a364"
                                                        stroke-width="4" opacity="0.67"></path>
                                                    <path id="Path_46131" data-name="Path 46131"
                                                        d="M2,28.31C2,16.85,2,11.12,5.56,7.56S14.85,4,26.31,4H38.465c11.46,0,17.19,0,20.75,3.56s3.56,9.29,3.56,20.75,0,17.19-3.56,20.75-9.29,3.56-20.75,3.56H26.31c-11.46,0-17.19,0-20.75-3.56S2,39.769,2,28.31Z"
                                                        transform="translate(0 0)" fill="none" stroke="#1c274c"
                                                        stroke-width="4"></path>
                                                    <path id="Path_46132" data-name="Path 46132" d="M27.155,12H15"
                                                        transform="translate(26.503 16.31)" fill="none" stroke="#21a364"
                                                        stroke-linecap="round" stroke-width="4"></path>
                                                    <path id="Path_46133" data-name="Path 46133" d="M29.194,9H14"
                                                        transform="translate(24.465 10.194)" fill="none" stroke="#21a364"
                                                        stroke-linecap="round" stroke-width="4"></path>
                                                    <path id="Path_46134" data-name="Path 46134" d="M25.116,15H16"
                                                        transform="translate(28.542 22.426)" fill="none" stroke="#21a364"
                                                        stroke-linecap="round" stroke-width="4" opacity="0.9"></path>
                                                </g>
                                            </svg>

                                            <p class="mt-3 mx-4 mb-2 fw-bold text-xs text-nowrap">Directly Add Employee</p>
                                        </div>
                                    </label>
                                </div>
                                <div class="col-md-4 col-sm-6 p-2 px-4">
                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#next-step">
                                        <label class="card text-center  px-4 py-1 vh-90 bg-white border "
                                            for="add_directly">
                                            <div
                                                class="d-flex justify-content-center align-items-center flex-column mt-3 mb-3">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="25%" height="25%"
                                                    viewBox="0 0 132.313 137.562" class="mt-3">
                                                    <path id="Path_46140" data-name="Path 46140"
                                                        d="M92.461,125.683c.182.012.362.027.547.027h41.648a8.844,8.844,0,0,0,8.834-8.834V20.331a8.845,8.845,0,0,0-8.834-8.834H93.008c-.183,0-.365.016-.547.028V0L11.176,10.848V126.433l81.285,11.129Zm0-40.878h13.478v5.05H92.461Zm0-.631V79.031h13.478v5.143Zm0-5.774V72.5h13.478v5.9Zm0-6.531v-6.6h13.478v6.6Zm0-7.143V58.434h13.478v6.292Zm0-6.831V51.6H105.94v6.292Zm.547-41.348h41.647a3.79,3.79,0,0,1,3.786,3.786v96.546a3.791,3.791,0,0,1-3.786,3.786H93.008a3.464,3.464,0,0,1-.547-.057V90.394h44.7V50.433h-.027v-6.2H92.461V16.6A3.6,3.6,0,0,1,93.008,16.546ZM136.526,51.6V89.761h-5.891V53.444h-4.045V89.761h-3.37V57.175h-4.045V89.761h-2.968V60.86h-4.045v28.9h-5.684V51.6h30.048Zm-14.856-.537V44.773h14.92v5.66h-.064v.631Zm-.54,0h-14.92V44.773H121.13v6.291ZM31.716,75.49a13.094,13.094,0,0,0,4.651-.781l.848,4.678a14.839,14.839,0,0,1-6.333.968C22.6,80.134,18.435,74.546,18.435,67.3c0-8.686,5.706-13.671,12.99-13.862a13.626,13.626,0,0,1,6.089,1.016l-1.146,4.762a11.319,11.319,0,0,0-4.688-.9C27.33,58.385,24,61.229,24,66.958,24,72.113,26.828,75.408,31.716,75.49Zm15.519,5.3a16.452,16.452,0,0,1-7.257-1.81l1.164-4.951a14.5,14.5,0,0,0,6.439,1.77c2.713.047,4.161-1.1,4.161-2.87,0-1.695-1.249-2.669-4.392-3.849-4.28-1.565-7.034-4.014-7.034-7.878,0-4.536,3.629-8.1,9.746-8.264a15.694,15.694,0,0,1,6.786,1.205l-1.355,5.024a12.245,12.245,0,0,0-5.547-1.205C47.39,58,46.16,59.222,46.16,60.618c0,1.716,1.458,2.461,4.839,3.766,4.693,1.766,6.931,4.29,6.931,8.167C57.928,77.161,54.457,80.984,47.235,80.792Zm28.946.35-7.533-.195L59.78,53.134l6.833-.176,3.416,11.8c.969,3.34,1.854,6.564,2.529,10.088l.129,0c.719-3.389,1.614-6.744,2.6-9.985l3.7-12.221,7.108-.181Z"
                                                        transform="translate(-11.176)" fill="#6dac69"></path>
                                                </svg>


                                                <p class="mt-3 mx-4 mb-2 fw-bold text-xs text-nowrap">Upload CSV File</p>
                                            </div>
                                        </label>
                                    </a>
                                    <input type="radio" name="payroll_frequency" class="d-none" id="add_directly"
                                        value="weekly">
                                </div>


                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-4 d-lg-inline d-none p-5">
                    <img src="{{ asset('assets/img/payroll-setup.png') }}" width="90%" alt="payroll-setup">
                    </br>
                    <div class="align-content-end text-end px-5 my-4">
                        <a href="{{ route('employelist_details', ['company_id' => encrypt_id($company->id)]) }}"
                            class="btn btn-success green-gradient border-radius-md px-5">
                            Next
                        </a>


                    </div>
                </div>
            </div>

        </div>
    </main>
    <div class="modal fade" id="next-step" tabindex="-1" role="dialog" aria-labelledby="modal-notification"
        aria-hidden="true">
        <div class="modal-dialog modal-danger modal-dialog-centered modal- px-4" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5>Upload CSV File</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="import-form" method="POST" action="{{ route('emp.import') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div>
                            <p>Download the template from here <a href="{{ route('emp.export.template') }}"
                                    class="text-success text-decoration-underline">Download</a></p>
                        </div>
                        <div class="py-2 text-center">
                            <img src="{{ asset('assets/img/csv_icon.svg') }}" width="25%" alt="questions">
                            <h5 class="text-gradient text-dark mt-2">Upload the CSV File here</h5>
                        </div>
                        <div class="mb-3">
                            {{-- <input type="file" class="form-control" name="csv_file" accept=".xlsx,.xls,.csv" required
                                style="padding: 0; border: none; height: auto; background: transparent;"> --}}
                            <div style="position: relative; margin-top: 10px;">
                                <div style="border: 2px dashed #6fba4c; border-radius: 12px; padding: 25px; text-align: center; background: rgba(76, 161, 175, 0.05); transition: all 0.3s ease;"
                                    onmouseover="this.style.background='rgba(76, 161, 175, 0.1)'; this.style.borderColor='#2C3E50'"
                                    onmouseout="this.style.background='rgba(76, 161, 175, 0.05)'; this.style.borderColor='#4CA1AF'">
                                    <i class="fas fa-cloud-upload-alt"
                                        style="font-size: 32px; color: #6fba4c; margin-bottom: 10px;"></i>
                                    <p style="margin: 0; color: #2C3E50; font-weight: 500;">Drag & drop your file here or
                                        <span style="color: #6fba4c; cursor: pointer;"
                                            onclick="document.querySelector('input[name=csv_file]').click()">browse
                                            files</span>
                                    </p>
                                    <p style="margin: 8px 0 0 0; font-size: 13px; color: #6fba4c;">Supported formats:
                                        .xlsx,
                                        .xls</p>
                                </div>
                                <input type="file" class="form-control" name="csv_file" accept=".xlsx,.xls" required
                                    style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer;"
                                    onchange="document.getElementById('file-name').textContent = this.files[0].name">
                            </div>
                            <div id="file-name"
                                style="text-align: center; margin-top: 10px; font-size: 14px; color: #6fba4c;"></div>
                        </div>
                        <div id="import-errors" class="alert alert-danger" style="display: none;">
                            <h6>Import Errors:</h6>
                            <ul class="mb-0"></ul>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-danger border-radius-md red-gradient my-4 px-5"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit"
                            class="btn btn-sm btn-success my-4 border-radius-md green-gradient px-5">Import</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <script src="{{ asset('assets/js/plugins/sweetalert.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('input[name="payroll_frequency"]').change(function() {
                // Remove border-default class from all labels
                $('.card').removeClass('border-success').addClass('border-default');

                // Add border-success class to the selected label
                const selectedLabel = $('label[for="' + $(this).attr('id') + '"]');
                selectedLabel.addClass('border-success').removeClass('border-default');
            });
        });
        $('#add_directly').click(function() {
            $('#redirect_to').attr('href', '{{ url('/addemployeescv') }}')
        })

        // $('#add_csv').click(function() {
        //     $('#redirect_to').attr('href', '{{ url('/employee/create') }}')
        // })
    </script>
    <script>
        $(document).ready(function() {

            $('#import-form').on('submit', function(e) {
                e.preventDefault();

                let formData = new FormData(this);
                let submitBtn = $(this).find('button[type="submit"]');
                let cancelBtn = $(this).find('button[data-bs-dismiss="modal"]');

                submitBtn.prop('disabled', true).html(
                    '<i class="fas fa-spinner fa-spin"></i> Importing...');
                cancelBtn.prop('disabled', true);


                $('#import-errors').empty().hide();

                $.ajax({
                    url: "{{ route('emp.import') }}",
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {

                            Swal.fire({
                                title: "Success!",
                                text: response.message,
                                icon: "success",
                                confirmButtonText: "OK"
                            }).then((result) => {

                                $('#next-step').modal('hide');
                                location.reload();
                            });
                        } else {

                            $('#import-errors').show();
                            $.each(response.errors, function(index, error) {
                                $('#import-errors').append('<li>' + error + '</li>');
                            });


                            submitBtn.prop('disabled', false).html('Import');
                            cancelBtn.prop('disabled', false);
                        }
                    },
                    error: function(xhr) {
                        // Handle 422 and other error status codes
                        if (xhr.status === 422) {
                            // Parse the response to get error details
                            const response = xhr.responseJSON;
                            console.log(response);

                            if (response && response.errors) {
                                // Clear previous errors
                                $('#import-errors').empty();

                                // Display each error
                                $.each(response.errors, function(index, errorObj) {
                                    let errorHtml = `
                                    <li class="error-item">
                                        <span class="error-badge">Row ${errorObj.row}</span>
                                        <strong>${errorObj.attribute}:</strong> ${errorObj.errors[0]}
                                    </li>
                                `;
                                    $('#import-errors').append(errorHtml);
                                });

                                $('#import-errors').show();
                                setTimeout(function() {
                                    $('#import-errors').empty().hide();
                                }, 5000);
                            } else {
                                // Fallback for other 422 responses
                                $('#import-errors').show();
                                $('#import-errors ul').append(
                                    '<li>Validation error occurred. Please check your data.</li>'
                                );
                            }
                            Swal.fire({
                                title: "Error!",
                                text: 'Validation error occurred. Please check your data.',
                                icon: "error",
                                confirmButtonText: "OK"
                            });
                        } else {
                            // Handle other error status codes
                            let errorMessage = 'Import failed. Please try again.';

                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                errorMessage = xhr.responseJSON.message;
                            }

                            Swal.fire({
                                title: "Error!",
                                text: errorMessage,
                                icon: "error",
                                confirmButtonText: "OK"
                            });
                        }

                        // Re-enable buttons
                        submitBtn.prop('disabled', false).html('Import');
                        cancelBtn.prop('disabled', false);
                    }
                });
            });


            $('#next-step').on('hidden.bs.modal', function() {
                $('#import-form')[0].reset();
                $('#import-errors').empty().hide();
                $('#import-form').find('button[type="submit"]').prop('disabled', false).html('Import');
                $('#import-form').find('button[data-bs-dismiss="modal"]').prop('disabled', false);
            });


            $('#next-step').on('hidden.bs.modal', function() {
                $('#import-form')[0].reset();
                $('#import-errors').empty().hide();
                $('#file-name').text('');
            });

        });
    </script>
@endsection
@push('custom-css')
    <style>
        body {
            overflow-x: hidden !important;
        }
    </style>
@endpush
