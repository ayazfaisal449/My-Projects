@extends('client.onboarding.layout')
@section('style')
    <style>
        .card {

            box-shadow: 0 4px 25px 1px rgb(0 0 0 / 5%), 0 1px 2px 1px rgb(0 0 0 / 6%);

        }

        .bg-secondary {
            background-color: #d0e2eb !important
        }

        .multisteps-form__progress-btn {
            color: black;
        }

        .multisteps-form__progress-btn.js-active span {
            color: #0b699e;
        }

        .multisteps-form__progress-btn.js-active:before {
            background-color: #0b699e;
        }

        .multisteps-form__progress-btn.js-active {
            color: #0b699e;
        }

        input[type=number]::-webkit-inner-spin-button {
            opacity: 1
        }

        .table thead th {

            text-align: right;
            padding-right: 11px;
        }

        .table thead {
            background-color: #01de98 !important;
            color: white !important;
        }

        .table thead input {
            color: white !important;
        }

        .table thead input::placeholder {
            color: white !important;
            /* font-size: small !important; */
        }

        .table {
            border: 1px solid #e0dbdb;
        }

        .table td,
        .table th {
            white-space: unset;
        }
    </style>
@endsection
@section('content')
    <div class="container my-7">
        <div class="row">
            <div class="col-12 text-center">
                <h4>ONBOARDING PROCESS</h4>

            </div>
            <div class="col-md-12">
                <div class="card-header p-0 position-relative  mx-3 z-index-2">
                    <div class="bg-gradient-transparent border-radius-lg pt-4 pb-3">
                        <div class="multisteps-form__progress">
                            <button class="multisteps-form__progress-btn js-active" type="button" title="Welcome"
                                id="welcome-tab">
                                <span>Welcome</span>
                            </button>
                            <button class="multisteps-form__progress-btn" type="button" title="Basic Information"
                                id="basicinfo-tab">
                                <span>Basic Information</span>
                            </button>
                            <button class="multisteps-form__progress-btn" type="button" title="Trust Assests"
                                id="trustassets-tab">Estate
                                Assets</button>
                            <button class="multisteps-form__progress-btn" type="button" title="Liabilities"
                                id="liabilities-tab">Liabilities
                            </button>
                            <button class="multisteps-form__progress-btn" type="button" title="Who Gets What"
                                id="whogetswhat-tab">Who
                                Gets What</button>
                            <button class="multisteps-form__progress-btn" type="button" title="Build your Team"
                                id="yourteam-tab">Build your Team</button>
                            <button class="multisteps-form__progress-btn" type="button" title="Advance Directives"
                                id="advance-directives-tab">Advance
                                Directives</button>
                            <button class="multisteps-form__progress-btn" type="button" title="Special Considerations"
                                id="spacial-consideration-tab">
                                Special Considerations</button>

                        </div>
                    </div>
                </div>

                {{-- <form class="multisteps-form__form"  > --}}
                <div class="multisteps-form__form">
                    <!--single form panel-->
                    <!---Welcome tab----->
                    <div class="multisteps-form__panel pt-3 border-radius-xl bg-white  js-active" data-animation="FadeIn"
                        id="welcome-tab-body">
                        {{-- <h5 class="font-weight-bolder">Welcome </h5> --}}
                        @include('client.onboarding.onboarding_form_steps.welcome')
                    </div>
                    <div class="multisteps-form__panel pt-3 border-radius-xl bg-white" data-animation="FadeIn"
                        id="basicinfo-tab-body">
                        <h5 class="font-weight-bolder">Basic information</h5>
                        @include('client.onboarding.onboarding_form_steps.basic_information')
                    </div>
                    <!--single form panel-->
                    <div class="multisteps-form__panel pt-3 border-radius-xl bg-white scrollable_content2"
                        data-animation="FadeIn" id="trustassets-tab-body">
                        <div class="d-flex justify-content-between">
                            <h5 class="font-weight-bolder">Inventory Of Assets</h5>

                        </div>
                        @include('client.onboarding.onboarding_form_steps.trust_assets')
                    </div>
                    <!--single form panel-->
                    <div class="multisteps-form__panel pt-3 border-radius-xl bg-white scrollable_content2"
                        data-animation="FadeIn" id="liabilities-tab-body">
                        <div class="d-flex justify-content-between">
                            <h5 class="font-weight-bolder">Liabilities</h5>

                        </div>
                        @include('client.onboarding.onboarding_form_steps.liabilities')
                    </div>
                    <!--single form panel-->
                    <div class="multisteps-form__panel pt-3 border-radius-xl bg-white scrollable_content3"
                        data-animation="FadeIn" id="whogetswhat-tab-body">
                        <div class="d-flex justify-content-between">
                            <h5 class="font-weight-bolder">Who Gets What</h5>

                        </div>
                        @include('client.onboarding.onboarding_form_steps.who_gets_what')

                    </div>
                    <!--single form panel-->
                    <div class="multisteps-form__panel pt-3 border-radius-xl bg-white" data-animation="FadeIn"
                        id="yourteam-tab-body">
                        <div class="d-flex justify-content-between">
                            <h5 class="font-weight-bolder">Select Your Team</h5>

                        </div>
                        @include('client.onboarding.onboarding_form_steps.build_your_team')
                    </div>
                    <div class="multisteps-form__panel pt-3 border-radius-xl bg-white" data-animation="FadeIn"
                        id="advance-directives-tab-body">
                        <div class="d-flex justify-content-between">
                            <h5 class="font-weight-bolder">Advance Medical Directives </h5>

                        </div>
                        @include('client.onboarding.onboarding_form_steps.advance_medical_directive')
                    </div>

                    <!-- Spacial consideration-->
                    <div class="multisteps-form__panel pt-3 border-radius-xl bg-white " data-animation="FadeIn"
                        id="spacial-consideration-tab-body">
                        <div class="d-flex justify-content-between">
                            <h5 class="font-weight-bolder">Special Considerations</h5>
                        </div>
                        @include('client.onboarding.onboarding_form_steps.spacial_consideration')
                    </div>

                </div>
                {{-- </form> --}}

            </div>



        </div>
    </div>
    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-sl  modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title"> <span class="material-symbols-sharp px-2 float-start">
                            payments
                        </span> Payment</h6>
                    </h5>
                    <button type="button" class="btn-close text-primary" data-bs-dismiss="modal"
                        aria-label="Close">X</button>
                </div>
                <div class="modal-body">
                    <form role="form" action='#' method="post">
                        <div class="col-12 d-flex">
                            <label><input type="checkbox" checked class="me-2" /> Stripe</label>
                            <span class="m-auto">
                                <i class=""></i>
                            </span>
                        </div>
                        <div class="card">
                            <div class="card-body py-2">
                                <label class="form-label text-dark">Name on Card</label>
                                <div class="input-group input-group-outline mb-3"
                                    style="border-color: #384B6B !important;">
                                    <input type="text" class="form-control" placeholder="Johan Doe">
                                </div>
                                <label class="form-label text-dark">Card Number</label>
                                <div class="input-group input-group-outline mb-3"
                                    style="border-color: #384B6B !important;">
                                    <input type="text" class="form-control" placeholder="1234*******">
                                </div>
                                <div class="d-flex justify-content-between">
                                    <div class="col-lg-5">
                                        <label class="form-label text-dark">MM/YY</label>
                                        <div class="input-group input-group-outline mb-3"
                                            style="border-color: #384B6B !important;">
                                            <input type="date" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-lg-5">
                                        <label class="form-label text-dark">CVV</label>
                                        <div class="input-group input-group-outline mb-3"
                                            style="border-color: #384B6B !important;">
                                            <input type="text" class="form-control" pl>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="col-12 d-flex mt-3">
                            <label><input type="checkbox" class="me-2" /> ACH Method</label>
                            <span class="m-auto">
                                <i class=""></i>
                            </span>
                        </div>
                        <div class="modal-footer border-0 pb-0">
                            <a href="#"><button type="button" class="btn btn-default text-white" id="signin"
                                    data-dismiss="myModal" style="background-color: #26B86E;">Pay</button></a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Tooltips Modal -->
    <!-- ------------------------------------------------------------------Modal 1--------------------------------------------------------------------- -->
    <div class="modal fade" id="tooltipModal" tabindex="-1" role="dialog" style="z-index: 99999"
        aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md" role="document" id="tooltipmodalbody">

        </div>
    </div>
@endsection
@section('script')
    <!--tooltips -->
    <script>
        $(document).ready(function() {
            $('.hoverButton').on('click', function() {
                var id = $(this).data('id');

                var url = "{{ route('common.tooltip.view', ':id') }}";
                url = url.replace(':id', id);
                $.ajax({
                    type: 'get',
                    url: url,
                    success: function(result) {
                        console.log(result);
                        $('#tooltipModal').modal('show');
                        $("#tooltipmodalbody").html(result);
                    },
                    error: function(error) {
                        //   console.log('asd');
                        // console.log(error);
                    }
                });

            });
        });
    </script>
    <script>
        var ctx4 = document.getElementById("pie-chart1").getContext("2d");

        new Chart(ctx4, {
            type: "pie",
            data: {
                labels: ['Probate Assets', 'Non-Probate Assets'],
                datasets: [{
                    label: "Projects",
                    weight: 9,
                    cutout: 0,
                    tension: 0.9,
                    pointRadius: 2,
                    borderWidth: 2,
                    backgroundColor: ['#d7df23', '#00acc1'],
                    data: [80, 20],
                    fill: false
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false,
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index',
                },
                scales: {
                    y: {
                        grid: {
                            drawBorder: false,
                            display: false,
                            drawOnChartArea: false,
                            drawTicks: false,
                        },
                        ticks: {
                            display: false
                        }
                    },
                    x: {
                        grid: {
                            drawBorder: false,
                            display: false,
                            drawOnChartArea: false,
                            drawTicks: false,
                        },
                        ticks: {
                            display: false,
                        }
                    },
                },
            },
        });
    </script>

    <script>
        //****----BasicInfoSubmit----****

        $(document).ready(function() {
            let clickedButtonType = ""; // Variable to store the clicked button's data-type

            // Click event handler for the buttons to store the data-type value
            $('.save-exist, .save-next, .save-only').click(function() {
                clickedButtonType = $(this).attr('data-type');
            });
            $('#BasicInfoSubmit').submit(function(e) {

                $("html, body").animate({
                    scrollTop: 0
                }, "slow");

                var $button = $('button[type="submit"]');

                e.preventDefault(); // Prevent the default form submission
                $button.prop('disabled', true);

                // Clear any previous error messages
                $('.invalid-feedback').html('').hide();

                // Get the values of trust_name and settlor_name[]
                var trustName = $('#trust_name').val().trim();

                var settlorNames = $("input[name='settlor_name[]']");
                var isValid = true;

                // Validate trust_name
                if (trustName === "") {
                    $('#trust_name_error').html('Please enter the trust name.').show();
                    isValid = false;
                }

                // Validate each settlor_name
                settlorNames.each(function() {
                    if ($(this).val().trim() === "") {
                        $(this).next('.settlor_name_error').html('Please enter settlor name.')
                        .show();
                        isValid = false;
                    }
                });

                // If the form is not valid, stop the submission
                if (!isValid) {
                    return;
                }

                var formData = $('#BasicInfoSubmit').serialize(); // Serialize the form data

                var url =
                    "{{ route('onboarding.basic.information.store') }}"; // Replace '/your-route' with the actual route URL

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        $button.prop('disabled', false);
                        if (response.success) {
                            if (clickedButtonType == 0) {
                                var route = "{{ route('login') }}";

                                window.location.href = route;
                            } else if (clickedButtonType == 2) {
                                toastr.info('Data Saved Successfully');
                            } else {
                                // toastr.success(response.success);
                                // $('#basicinfo-tab').removeClass('js-active');
                                $('#basicinfo-tab-body').removeClass('js-active');
                                $('#trustassets-tab').addClass('js-active');
                                $('#trustassets-tab-body').addClass('js-active');
                                $('.trustInput').val(response.basic_info_id);


                                // if (response.checksattlor == 2) {
                                //     //$('.healthcareSattlor2').removeClass('d-none');
                                // } else {
                                //     $('.healthcareSattlor2').html('');
                                //     //$('.healthcareSattlor2').addClass('d-none');
                                // }

                                if (response.checksattlor >= 2) {

                                    $('.healthcareSattlor2').removeClass('d-none');

                                    $('.healthcareSattlor2 input, .healthcareSattlor2 select, .healthcareSattlor2 textarea, .healthcareSattlor2 input[type="radio"], .healthcareSattlor2 input[type="checkbox"]')
                                        .prop('disabled', false);

                                } else {

                                    $('.healthcareSattlor2').addClass('d-none');
                                    // Disable input fields in all divs with the 'd-none' class
                                    $('.healthcareSattlor2 input, .healthcareSattlor2 select, .healthcareSattlor2 textarea, .healthcareSattlor2 :radio, .healthcareSattlor2 :checkbox')
                                        .prop('disabled', true);

                                }
                            }
                        } else {
                            toastr.error(response.error);
                        }

                    },
                    error: function(response) {
                        $button.prop('disabled', false);
                        let errors = response.responseJSON.errors;
                        $.each(errors, function(field, messages) {
                            let input = $('[name="' + field + '"]');
                            input.addClass('is-invalid');
                            $.each(messages, function(index, message) {
                                input.after(
                                    '<div class="invalid-feedback">Enter data in required field you can changed later if  needed</div>'
                                    );
                            });
                        });
                    }
                });
            });
        });
    </script>


    <script>
        //****----Trust Assets Submit----****

        $(document).ready(function() {
            let clickedButtonType = ""; // Variable to store the clicked button's data-type

            // Click event handler for the buttons to store the data-type value
            $('.save-exist, .save-next, .save-only').click(function() {
                clickedButtonType = $(this).attr('data-type');
            });
            $('#TrustAssetsSubmit').submit(function(e) {


                $("html, body").animate({
                    scrollTop: 0
                }, "slow");
                var $button = $('button[type="submit"]');

                e.preventDefault(); // Prevent the default form submission
                $button.prop('disabled', true);

                var formData = $('#TrustAssetsSubmit').serialize(); // Serialize the form data

                var url =
                    "{{ route('onboarding.trust.assets.store') }}"; // Replace '/your-route' with the actual route URL

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        $button.prop('disabled', false);
                        console.log(response);
                        // toastr.success(response.success);
                        if (response.success) {

                            if (clickedButtonType == 0) {
                                var route = "{{ route('login') }}";
                                window.location.href = route;
                            } else if (clickedButtonType == 2) {
                                toastr.info('Data Saved Successfully');
                            } else {
                                // $('#trustassets-tab').removeClass('js-active');
                                $('#trustassets-tab-body').removeClass('js-active');
                                $('#liabilities-tab').addClass('js-active');
                                $('#liabilities-tab-body').addClass('js-active');

                                $(".who-gets-what").html(response.realestate_assets);
                                $(".who-gets-what-business").html(response.trust_business_name);
                                $(".who-gets-what-lifeincurance").html(response
                                    .insurance_company_name);
                                $(".who-gets-what-financial").html(response
                                    .financial_institute_name);
                            }
                        } else {

                            $.each(response.error, function(key, value) {

                                toastr.error(value);
                            });

                        }
                    },
                    error: function(xhr, status, error) {

                    $button.prop('disabled', false);

                    if (xhr.responseJSON) {
                        // Show the general message first
                        if (xhr.responseJSON.message) {
                            toastr.error(xhr.responseJSON.message);
                        }

                        // Show each validation error
                        if (xhr.responseJSON.error) {
                            xhr.responseJSON.error.forEach(function(err) {
                                toastr.error(err);
                            });
                        }
                    } else {
                        toastr.error('Something went wrong. Please try again.');
                    }
                    }
                });
            });
        });

        // $(document).on('change', '.realEstatePicker', function() {

        //     let trustId = $('#trustId').val();
        //     let whogetwhatID = $(this).data('id');
        //     $.ajax({
        //         method: "get",
        //         url: "{{ route('selected.realestate.store') }}",
        //         data: {
        //             whogetwhatID: whogetwhatID,
        //             trustId: trustId,
        //         },
        //         success: function(data) {
        //             select.innerHTML = data; // Append the new options to the select element

        //             // If using a select picker, refresh it
        //             if ($(select).hasClass('selectpicker')) {
        //                 $(select).selectpicker('refresh');
        //             }

        //             // Focus and open the select element with a slight delay
        //             setTimeout(function() {
        //                 $(select).selectpicker('toggle');
        //             }, 100); // Adjust the delay time as needed
        //         },
        //         error: function(xhr, status, error) {
        //             console.error('Error fetching options:', error);
        //         }
        //     });
        // });
    </script>

    <script>
        //****----Liabilities Submit----****

        $(document).ready(function() {
            let clickedButtonType = ""; // Variable to store the clicked button's data-type

            // Click event handler for the buttons to store the data-type value
            $('.save-exist, .save-next, .save-only').click(function() {
                clickedButtonType = $(this).attr('data-type');
            });
            $('#LiabilitiesSubmit').submit(function(e) {


                $("html, body").animate({
                    scrollTop: 0
                }, "slow");
                 var $button = $('button[type="submit"]');

                    e.preventDefault(); // Prevent the default form submission
                    $button.prop('disabled', true);

                var formData = $('#LiabilitiesSubmit').serialize(); // Serialize the form data

                var url =
                    "{{ route('onboarding.liabilities.store') }}"; // Replace '/your-route' with the actual route URL

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        $button.prop('disabled', false);
                        // toastr.success(response.success);
                        if (response.success) {

                            if (clickedButtonType == 0) {
                                var route = "{{ route('login') }}";

                                window.location.href = route;
                            } else if (clickedButtonType == 2) {
                                toastr.info('Data Saved Successfully');
                            } else {
                                // $('#liabilities-tab').removeClass('js-active');
                                $('#liabilities-tab-body').removeClass('js-active');
                                $('#whogetswhat-tab').addClass('js-active');
                                $('#whogetswhat-tab-body').addClass('js-active');

                            }
                        } else {

                            $.each(response.error, function(key, value) {

                                toastr.error(value);
                            });

                        }
                    },
                    error: function(error) {
                        $button.prop('disabled', false);
                        // Hide the loader if there's an error
                        loader.hide();

                        // Display an error message
                        // message.html('<div class="alert alert-danger">Error updating data</div>');
                        $.each(response.error, function(key, value) {

                            toastr.error(value);
                        });
                        // Handle error responses as needed
                    }
                });
            });
        });
    </script>
    <script>
        //****----WhoGetWhatSubmit----****

        $(document).ready(function() {
            let clickedButtonType = ""; // Variable to store the clicked button's data-type

            // Click event handler for the buttons to store the data-type value
            $('.save-exist, .save-next, .save-only').click(function() {
                clickedButtonType = $(this).attr('data-type');
            });
            $('#WhoGetWhatSubmit').submit(function(e) {

                $("html, body").animate({
                    scrollTop: 0
                }, "slow");

                var $button = $('button[type="submit"]');

                e.preventDefault(); // Prevent the default form submission
                $button.prop('disabled', true);
                var formData = $('#WhoGetWhatSubmit').serialize(); // Serialize the form data

                var url =
                    "{{ route('whoget.what.store') }}"; // Replace '/your-route' with the actual route URL

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        $button.prop('disabled', false);
                        if (response.success) {
                            if (clickedButtonType == 0) {
                                var route = "{{ route('login') }}";

                                window.location.href = route;
                            } else if (clickedButtonType == 2) {
                                toastr.info('Data Saved Successfully');
                            } else {
                                //  toastr.success(response.success);
                                // $('#basicinfo-tab').removeClass('js-active');
                                $('#whogetswhat-tab-body').removeClass('js-active');
                                $('#yourteam-tab').addClass('js-active');
                                $('#yourteam-tab-body').addClass('js-active');
                                // if (response.checksattlor == 2) {
                                //     $('.healthcareSattlor2').removeClass('d-none');
                                // } else {
                                //     $('.healthcareSattlor2').html('');
                                //     $('.healthcareSattlor2').addClass('d-none');
                                // }
                                if (response.checksattlor >= 2) {

                                    $('.healthcareSattlor2').removeClass('d-none');

                                    $('.healthcareSattlor2 input, .healthcareSattlor2 select, .healthcareSattlor2 textarea, .healthcareSattlor2 input[type="radio"], .healthcareSattlor2 input[type="checkbox"]')
                                        .prop('disabled', false);

                                } else {

                                    $('.healthcareSattlor2').addClass('d-none');
                                    // Disable input fields in all divs with the 'd-none' class
                                    $('.healthcareSattlor2 input, .healthcareSattlor2 select, .healthcareSattlor2 textarea, .healthcareSattlor2 :radio, .healthcareSattlor2 :checkbox')
                                        .prop('disabled', true);

                                }
                            }
                        } else {
                            toastr.error(response.error);
                        }
                    },
                    error: function(xhr, status, error) {
                         $button.prop('disabled', false);
                        toastr.error(response.error);
                        // Handle the error response
                    }
                });
            });
        });
    </script>

    <script>
        //****----TeamBuildSubmit----****

        $(document).ready(function() {
            let clickedButtonType = ""; // Variable to store the clicked button's data-type

            // Click event handler for the buttons to store the data-type value
            $('.save-exist, .save-next, .save-only').click(function() {
                clickedButtonType = $(this).attr('data-type');
            });
            $('#TeamBuildSubmit').submit(function(e) {

                $("html, body").animate({
                    scrollTop: 0
                }, "slow");

                var $button = $('button[type="submit"]');

                e.preventDefault(); // Prevent the default form submission
                $button.prop('disabled', true);

                var formData = $('#TeamBuildSubmit').serialize(); // Serialize the form data

                var url =
                    "{{ route('teambuild.what.store') }}"; // Replace '/your-route' with the actual route URL

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        $button.prop('disabled', false);
                        if (response.success) {
                            if (clickedButtonType == 0) {
                                var route = "{{ route('login') }}";

                                window.location.href = route;
                            } else if (clickedButtonType == 2) {
                                toastr.info('Data Saved Successfully');
                            } else {
                                //  toastr.success(response.success);
                                $('#yourteam-tab-body').removeClass('js-active');
                                $('#advance-directives-tab').addClass('js-active');
                                $('#advance-directives-tab-body').addClass('js-active');
                            }
                        } else {
                            toastr.error(response.error);
                        }
                    },
                    error: function(xhr, status, error) {
                        $button.prop('disabled', false);
                        toastr.error(response.error);
                        // Handle the error response
                    }
                });
            });
        });
    </script>

    <script>
        //****----AdvanceDirectivesSubmit----****

        $(document).ready(function() {
            let clickedButtonType = ""; // Variable to store the clicked button's data-type

            // Click event handler for the buttons to store the data-type value
            $('.save-exist, .save-next, .save-only').click(function() {
                clickedButtonType = $(this).attr('data-type');
            });
            $('#AdvanceDirectivesSubmit').submit(function(e) {

                $("html, body").animate({
                    scrollTop: 0
                }, "slow");
                var $button = $('button[type="submit"]');

                e.preventDefault(); // Prevent the default form submission
                $button.prop('disabled', true);

                var formData = $('#AdvanceDirectivesSubmit').serialize(); // Serialize the form data

                var url =
                    "{{ route('advance.directives.store') }}"; // Replace '/your-route' with the actual route URL

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        $button.prop('disabled', false);
                        if (response.success) {
                            if (clickedButtonType == 0) {
                                var route = "{{ route('login') }}";

                                window.location.href = route;
                            } else if (clickedButtonType == 2) {
                                toastr.info('Data Saved Successfully');
                            } else {

                                //  toastr.success(response.success);
                                $('#advance-directives-tab-body').removeClass('js-active');
                                $('#spacial-consideration-tab').addClass('js-active');
                                $('#spacial-consideration-tab-body').addClass('js-active');

                                window.scrollTo(0, 0);
                            }
                        } else {
                            toastr.error(response.error);
                        }
                    },
                    error: function(xhr, status, error) {
                        $button.prop('disabled', false);
                        toastr.error(response.error);
                        // Handle the error response
                    }
                });
            });
        });
    </script>
    <script>
        //****----SpacialConsiderationSubmit----****
        var loginRoute = "{{ route('login') }}";
        $(document).ready(function() {
            $('#SpacialConsiderationSubmit').submit(function(e) {


                e.preventDefault(); // Prevent the default form submission

                var formData = $('#SpacialConsiderationSubmit').serialize(); // Serialize the form data

                var url = "{{ route('spacial.sonsideration.store') }}";

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        if (response.success) {

                            $('#wellcomeMessage').modal('show')
                        } else {
                            // toastr.error(response.error);
                        }
                    },
                    error: function(xhr, status, error) {
                        // toastr.error(response.error);
                        // Handle the error response
                    }
                });
            });
        });
    </script>
@endsection
