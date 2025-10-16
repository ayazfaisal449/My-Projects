@extends('client.layouts.master')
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
            /* font-size: x-small !important; */
        }

        .table {
            border: 1px solid #e0dbdb;
        }

        .table td,
        .table th {
            white-space: unset;
        }

        .swal2-container:not(.in) {
            pointer-events: fill;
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
                                <button class="multisteps-form__progress-btn" type="button" title="Basic Information"
                                    id="basicinfo-tab">
                                    <span>Basic Information</span>
                                </button>
                                <button class="multisteps-form__progress-btn" type="button" title="Trust Assests"
                                    id="trustassets-tab">Estate
                                    Assets</button>
                                <button class="multisteps-form__progress-btn" type="button" title="Liabilities"
                                    id="liabilities-tab">Liabilities</button>
                                <button class="multisteps-form__progress-btn whoGetWhatStep" type="button"
                                    title="Who Gets What" id="whogetswhat-tab">Who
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
                    <!---Welcome tab----->
                    <div class="multisteps-form__panel pt-3 border-radius-xl bg-white  js-active" data-animation="FadeIn"
                        id="welcome-tab-body">
                        {{-- <h5 class="font-weight-bolder">Welcome </h5> --}}
                        @include('client.onboarding.onboarding_form_steps.welcome')
                    </div>
                    <!--single form panel-->
                    <div class="multisteps-form__panel pt-3 border-radius-xl bg-white" data-animation="FadeIn"
                        id="basicinfo-tab-body">
                        <h5 class="font-weight-bolder">Basic information</h5>
                          @if (Auth::user()->onboarding_completed_steps >= 1)
                        @include('client.onboarding.onboarding_edit_form_steps.basic_information')
                        @else
                        @include('client.onboarding.onboarding_form_steps.basic_information')
                        @endif
                    </div>
                    <!--single form panel-->
                    <div class="multisteps-form__panel pt-3 border-radius-xl bg-white" data-animation="FadeIn"
                        id="trustassets-tab-body">
                        <h5 class="font-weight-bolder">Estate Assets</h5>
                        @if (Auth::user()->onboarding_completed_steps > '1')
                            @include('client.onboarding.onboarding_edit_form_steps.trust_assets')
                        @else
                            @include('client.onboarding.onboarding_form_steps.trust_assets')
                        @endif
                    </div>
                    <!--single form panel-->
                    <div class="multisteps-form__panel pt-3 border-radius-xl bg-white" data-animation="FadeIn"
                        id="liabilities-tab-body">
                        <h5 class="font-weight-bolder">Liabilities</h5>
                        @if (Auth::user()->onboarding_completed_steps > '2')
                            @include('client.onboarding.onboarding_edit_form_steps.liabilities')
                        @else
                            @include('client.onboarding.onboarding_form_steps.liabilities')
                        @endif
                    </div>
                    <!--single form panel-->
                    <div class="multisteps-form__panel pt-3 border-radius-xl bg-white" data-animation="FadeIn"
                        id="whogetswhat-tab-body">
                        <h5 class="font-weight-bolder">Who Gets What</h5>
                        @if (Auth::user()->onboarding_completed_steps > '3')
                        @include('client.onboarding.onboarding_form_steps.who_gets_what_edit')
                                @else
                        @include('client.onboarding.onboarding_form_steps.who_gets_what')
                        @endif
                    </div>
                    <!--single form panel-->
                    <div class="multisteps-form__panel pt-3 border-radius-xl bg-white" data-animation="FadeIn"
                        id="yourteam-tab-body">
                        <h5 class="font-weight-bolder">Select Your Team</h5>
                        @if (Auth::user()->onboarding_completed_steps > '4')
                            @include('client.onboarding.onboarding_edit_form_steps.build_your_team')
                        @else
                            @include('client.onboarding.onboarding_form_steps.build_your_team')
                        @endif
                    </div>
                    <div class="multisteps-form__panel pt-3 border-radius-xl bg-white" data-animation="FadeIn"
                        id="advance-directives-tab-body">
                        <h5 class="font-weight-bolder">Advance Medical Directives </h5>
                        @if (Auth::user()->onboarding_completed_steps > '5')
                            @include('client.onboarding.onboarding_edit_form_steps.advance_medical_directive')
                        @else
                            @include('client.onboarding.onboarding_form_steps.advance_medical_directive')
                        @endif
                    </div>
                    <!-- Spacial consideration-->
                    <div class="multisteps-form__panel pt-3 border-radius-xl bg-white " data-animation="FadeIn"
                        id="spacial-consideration-tab-body">
                        <h5 class="font-weight-bolder">Special Considerations</h5>
                        @if (Auth::user()->onboarding_completed_steps > '6')
                            @include('client.onboarding.onboarding_edit_form_steps.spacial_consideration')
                        @else
                            @include('client.onboarding.onboarding_form_steps.spacial_consideration')
                        @endif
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
                                <div class="input-group input-group-outline mb-3" style="border-color: #384B6B !important;">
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
    <script src="{{ asset('backend/assets/js/plugins/chartjs.min.js') }}"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/onboarding-validation.js') }}"></script>

    <!----Call whi get what dropdowns------->
    <script>
        $(document).on('click', '.whoGetWhatStep', function() {
            var $this = $(this);
            let trustId = $('#trustId').val();

            $.ajax({
                type: 'get',
                url: "{{ route('who.get.all.dropdowns') }}",
                data: {
                    trust_id: trustId,
                    type: '1'
                },
                success: function(response) {
                    if (response.success) {
                        $(".who-gets-what").html(response.realestate_assets);
                        $(".who-gets-what-business").html(response.trust_business_name);
                        $(".who-gets-what-lifeincurance").html(response.insurance_company_name);
                        $(".who-gets-what-financial").html(response.financial_institute_name);
                        $(".who-gets-what-auto-mobile").html(response.auto_mobile_list);
                        $(".who-gets-what-house-hold").html(response.house_hold_list);
                    } else {

                        $.each(response.error, function(key, value) {

                            toastr.error(value);
                        });

                    }
                },
                error: function(error) {
                    //   console.log('asd');
                    // console.log(error);
                }
            });


        });
    </script>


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
        let checkStep = {{ Auth::user()->onboarding_completed_steps }}

        @if (isset($basicInfo))
        var basicInfoExists = true;
        var basicInfoId = '{{ $basicInfo->id }}';
    @else
        var basicInfoExists = false;
    @endif

     if (basicInfoExists) {
        // Set the value if $basicInfo is set
        $('#trustId').val(basicInfoId);
    }
        //check that is sattlor 2 is exist , if not then remove sattlor 2 fieilds from onboarding
        let checksettlor2 = {{ $checksettlor2 }}

        if (checksettlor2 == 1) {
            // Hide the '.healthcareSattlor2' element and disable input fields
            $('.healthcareSattlor2').addClass('d-none');
            $('.healthcareSattlor2 input, .healthcareSattlor2 select, .healthcareSattlor2 textarea, .healthcareSattlor2 :radio, .healthcareSattlor2 :checkbox')
                .prop('disabled', true);
        } else {
            // Show the '.healthcareSattlor2' element and enable input fields
            $('.healthcareSattlor2').removeClass('d-none');
            $('.healthcareSattlor2 input, .healthcareSattlor2 select, .healthcareSattlor2 textarea, .healthcareSattlor2 input[type="radio"], .healthcareSattlor2 input[type="checkbox"]')
                .prop('disabled', false);
        }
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
                    data: [0, 0],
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

            let clickedButtonType = "";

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
                                var route = "{{ route('client.dashboard') }}";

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
            let clickedButtonType = "";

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
                        // toastr.success(response.success);
                        if (response.success) {

                            if (clickedButtonType == 0) {
                                var route = "{{ route('client.dashboard') }}";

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
                                $(".who-gets-what-auto-mobile").html(response.auto_mobile_list);
                                $(".who-gets-what-house-hold").html(response.house_hold_list);
                                //real estate
                                // var $mySelect = $('#mySelect');
                                // $("#mySelect").empty();
                                // $("#mySelect").append(new Option("Select Real Estate Property",
                                //     "value"));

                                // $.each(response['financial_assets'], function(key, value) {
                                //     var $option = $("<option/>", {
                                //         value: key,
                                //         text: value
                                //     });
                                //     $mySelect.append($option);
                                // });
                                // //business assets
                                // var $step2_business_name = $('#step2_business_name');
                                // $("#step2_business_name").empty();
                                // $("#step2_business_name").append(new Option("Select Business Name",
                                //     "value"));

                                // $.each(response['trust_business_name'], function(key, value) {
                                //     var $option = $("<option/>", {
                                //         value: key,
                                //         text: value
                                //     });
                                //     $step2_business_name.append($option);
                                // });
                                // //Insurance Company names
                                // var $step2_insurance_company = $('#step2_insurance_company');
                                // $("#step2_insurance_company").empty();
                                // $("#step2_insurance_company").append(new Option(
                                //     "Select Insurance Company Name",
                                //     "value"));

                                // $.each(response['insurance_company_name'], function(key, value) {
                                //     var $option = $("<option/>", {
                                //         value: key,
                                //         text: value
                                //     });
                                //     $step2_insurance_company.append($option);
                                // });
                                // //Financial Institute Name
                                // var $step2_financial_institute = $('#step2_financial_institute');
                                // $("#step2_financial_institute").empty();
                                // $("#step2_financial_institute").append(new Option(
                                //     "Select Financial Institution",
                                //     "value"));

                                // $.each(response['financial_institute_name'], function(key, value) {
                                //     var $option = $("<option/>", {
                                //         value: key,
                                //         text: value
                                //     });
                                //     $step2_financial_institute.append($option);
                                // });
                                // $('.selectpicker').selectpicker('refresh');
                            }
                        } else {
                            toastr.error(response.error);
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
            let clickedButtonType = "";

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
                                var route = "{{ route('client.dashboard') }}";

                                window.location.href = route;
                            } else if (clickedButtonType == 2) {
                                toastr.info('Data Saved Successfully');
                            } else {

                                //  toastr.success(response.success);
                                // $('#basicinfo-tab').removeClass('js-active');
                                $('#whogetswhat-tab-body').removeClass('js-active');
                                $('#yourteam-tab').addClass('js-active');
                                $('#yourteam-tab-body').addClass('js-active');
                                if (response.checksattlor >= 2) {
                                    // $('.healthcareSattlor2').removeClass('d-none');
                                } else {
                                    $('.healthcareSattlor2').html('');
                                    //$('.healthcareSattlor2').addClass('d-none');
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
            let clickedButtonType = "";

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
                                var route = "{{ route('client.dashboard') }}";

                                window.location.href = route;
                            } else if (clickedButtonType == 2) {
                                toastr.info('Data Saved Successfully');
                            } else {

                                //  toastr.success(response.success);
                                $('#yourteam-tab-body').removeClass('js-active');
                                $('#advance-directives-tab').addClass('js-active');
                                $('#advance-directives-tab-body').addClass('js-active')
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
            let clickedButtonType = "";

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
                                var route = "{{ route('client.dashboard') }}";

                                window.location.href = route;
                            } else if (clickedButtonType == 2) {
                                toastr.info('Data Saved Successfully');
                            } else {

                                //  toastr.success(response.success);
                                $('#advance-directives-tab-body').removeClass('js-active');
                                $('#spacial-consideration-tab').addClass('js-active');
                                $('#spacial-consideration-tab-body').addClass('js-active');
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
        var loginRoute = "{{ route('client.dashboard') }}";
        $(document).ready(function() {
            $('#SpacialConsiderationSubmit').submit(function(e) {
                $("html, body").animate({
                    scrollTop: 0
                }, "slow");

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

                            //   toastr.success(response.success);
                            // $('#spacial-consideration-tab-body').removeClass('js-active');
                            // $('#basicinfo-tab-body').addClass('js-active');


                            window.location.href = loginRoute;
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
    <!--Dynamic average Calculation of team build-->
    <script>
        //table 1 function
        function tb1_col1(val) {
            var total = 0;
            var count = 0;
            var data = $(val).attr('data-type');
            $('.' + data).each(function() {
                //   alert($(this).val());
                if ($(this).val() != "" && $(this).val() != null) {

                    total += parseFloat($(this).val());
                    count += 1;

                }

            })
            if (count > 0) {
                var average = total / count;
                if (data == "tb1_col1") {
                    //  $('#tb1_col1_avg').text(average.toFixed(4));
                    $('#tb1_col1_avg').val(average.toFixed(2));
                } else if (data == "tb1_col2") {
                    $('#tb1_col2_avg').val(average.toFixed(2));
                } else if (data == "tb1_col3") {
                    $('#tb1_col3_avg').val(average.toFixed(4));
                } else if (data == "tb1_col4") {
                    $('#tb1_col4_avg').val(average.toFixed(4));
                }
            }
            //Calcualte Rank of tb 1
            var averageScores = [
                parseFloat($('#tb1_col1_avg').val()),
                parseFloat($('#tb1_col2_avg').val()),
                parseFloat($('#tb1_col3_avg').val()),
                parseFloat($('#tb1_col4_avg').val())
            ];

            // Sort the average scores in descending order and store their indexes
            var sortedIndices = averageScores.map(function(_, index) {
                return index;
            }).sort(function(a, b) {
                return averageScores[b] - averageScores[a];
            });

            // Assign ranks to candidates based on the sorted scores
            $('.tb1_rank').each(function(index) {
                var average = parseFloat($(this).parent().prev().find('input')
                    .val()); // Get the average from the input in the previous column
                var rank = sortedIndices.indexOf(index) + 1;
                $(this).val(rank); // Set the rank as the value of the input field
            });
        }

        //table 2 function
        function tb2_col(val) {
            var total = 0;
            var count = 0;
            var data = $(val).attr('data-type');
            $('.' + data).each(function() {
                //   alert($(this).val());
                if ($(this).val() != "") {

                    total += parseFloat($(this).val());
                    count += 1;

                }

            })
            if (count > 0) {
                var average = total / count;
                if (data == "tb2_col1") {
                    $('#tb2_col1_avg').val(average.toFixed(2));
                } else if (data == "tb2_col2") {
                    $('#tb2_col2_avg').val(average.toFixed(2));
                } else if (data == "tb2_col3") {
                    $('#tb2_col3_avg').val(average.toFixed(2));
                } else if (data == "tb2_col4") {
                    $('#tb2_col4_avg').val(average.toFixed(2));
                }
            }

            //Calcualte Rank of tb 2
            var averageScores = [
                parseFloat($('#tb2_col1_avg').val()),
                parseFloat($('#tb2_col2_avg').val()),
                parseFloat($('#tb2_col3_avg').val()),
                parseFloat($('#tb2_col4_avg').val())
            ];

            // Sort the average scores in descending order and store their indexes
            var sortedIndices = averageScores.map(function(_, index) {
                return index;
            }).sort(function(a, b) {
                return averageScores[b] - averageScores[a];
            });

            // Assign ranks to candidates based on the sorted scores
            $('.tb2_rank').each(function(index) {
                var average = parseFloat($(this).parent().prev().find('input')
                    .val()); // Get the average from the input in the previous column
                var rank = sortedIndices.indexOf(index) + 1;
                $(this).val(rank); // Set the rank as the value of the input field
            });
        }
        //table 8 execture 2 function
        function tb8_col(val) {
            var total = 0;
            var count = 0;
            var data = $(val).attr('data-type');
            $('.' + data).each(function() {
                //   alert($(this).val());
                if ($(this).val() != "") {

                    total += parseFloat($(this).val());
                    count += 1;

                }

            })
            if (count > 0) {
                var average = total / count;
                if (data == "tb8_col1") {
                    $('#tb8_col1_avg').val(average.toFixed(2));
                } else if (data == "tb8_col2") {
                    $('#tb8_col2_avg').val(average.toFixed(2));
                } else if (data == "tb8_col3") {
                    $('#tb8_col3_avg').val(average.toFixed(2));
                } else if (data == "tb8_col4") {
                    $('#tb8_col4_avg').val(average.toFixed(2));
                }
            }

            //Calcualte Rank of tb 2
            var averageScores = [
                parseFloat($('#tb8_col1_avg').val()),
                parseFloat($('#tb8_col2_avg').val()),
                parseFloat($('#tb8_col3_avg').val()),
                parseFloat($('#tb8_col4_avg').val())
            ];

            // Sort the average scores in descending order and store their indexes
            var sortedIndices = averageScores.map(function(_, index) {
                return index;
            }).sort(function(a, b) {
                return averageScores[b] - averageScores[a];
            });

            // Assign ranks to candidates based on the sorted scores
            $('.tb8_rank').each(function(index) {
                var average = parseFloat($(this).parent().prev().find('input')
                    .val()); // Get the average from the input in the previous column
                var rank = sortedIndices.indexOf(index) + 1;
                $(this).val(rank); // Set the rank as the value of the input field
            });
        }
        //table 3 function
        function tb3_col(val) {
            var total = 0;
            var count = 0;
            var data = $(val).attr('data-type');
            $('.' + data).each(function() {
                //   alert($(this).val());
                if ($(this).val() != "") {

                    total += parseFloat($(this).val());
                    count += 1;

                }

            })
            if (count > 0) {
                var average = total / count;
                if (data == "tb3_col1") {
                    $('#tb3_col1_avg').val(average.toFixed(2));
                } else if (data == "tb3_col2") {
                    $('#tb3_col2_avg').val(average.toFixed(2));
                } else if (data == "tb3_col3") {
                    $('#tb3_col3_avg').val(average.toFixed(2));
                } else if (data == "tb3_col4") {
                    $('#tb3_col4_avg').val(average.toFixed(2));
                }
            }

            //Calcualte Rank of tb 3
            var averageScores = [
                parseFloat($('#tb3_col1_avg').val()),
                parseFloat($('#tb3_col2_avg').val()),
                parseFloat($('#tb3_col3_avg').val()),
                parseFloat($('#tb3_col4_avg').val())
            ];

            // Sort the average scores in descending order and store their indexes
            var sortedIndices = averageScores.map(function(_, index) {
                return index;
            }).sort(function(a, b) {
                return averageScores[b] - averageScores[a];
            });

            // Assign ranks to candidates based on the sorted scores
            $('.tb3_rank').each(function(index) {
                var average = parseFloat($(this).parent().prev().find('input')
                    .val()); // Get the average from the input in the previous column
                var rank = sortedIndices.indexOf(index) + 1;
                $(this).val(rank); // Set the rank as the value of the input field
            });

        }
        //table 4 function
        function tb4_col(val) {

            var total = 0;
            var count = 0;
            var data = $(val).attr('data-type');
            $('.' + data).each(function() {
                if ($(this).val() != "") {

                    total += parseFloat($(this).val());
                    count += 1;

                }

            })
            if (count > 0) {
                var average = total / count;
                if (data == "tb4_col1") {
                    $('#tb4_col1_avg').val(average.toFixed(2));
                } else if (data == "tb4_col2") {
                    $('#tb4_col2_avg').val(average.toFixed(2));
                } else if (data == "tb4_col3") {
                    $('#tb4_col3_avg').val(average.toFixed(2));
                } else if (data == "tb4_col4") {
                    $('#tb4_col4_avg').val(average.toFixed(2));
                }
            }

            //Calcualte Rank of tb 4
            var averageScores = [
                parseFloat($('#tb4_col1_avg').val()),
                parseFloat($('#tb4_col2_avg').val()),
                parseFloat($('#tb4_col3_avg').val()),
                parseFloat($('#tb4_col4_avg').val())
            ];

            // Sort the average scores in descending order and store their indexes
            var sortedIndices = averageScores.map(function(_, index) {
                return index;
            }).sort(function(a, b) {
                return averageScores[b] - averageScores[a];
            });

            // Assign ranks to candidates based on the sorted scores
            $('.tb4_rank').each(function(index) {
                var average = parseFloat($(this).parent().prev().find('input')
                    .val()); // Get the average from the input in the previous column
                var rank = sortedIndices.indexOf(index) + 1;
                $(this).val(rank); // Set the rank as the value of the input field
            });
        }
        //table 5 function
        function tb5_col(val) {

            var total = 0;
            var count = 0;
            var data = $(val).attr('data-type');
            $('.' + data).each(function() {
                if ($(this).val() != "") {

                    total += parseFloat($(this).val());
                    count += 1;

                }

            })
            if (count > 0) {
                var average = total / count;
                if (data == "tb5_col1") {
                    $('#tb5_col1_avg').val(average.toFixed(2));
                } else if (data == "tb5_col2") {
                    $('#tb5_col2_avg').val(average.toFixed(2));
                } else if (data == "tb5_col3") {
                    $('#tb5_col3_avg').val(average.toFixed(2));
                } else if (data == "tb5_col4") {
                    $('#tb5_col4_avg').val(average.toFixed(2));
                }
            }


            //Calcualte Rank of tb 5
            var averageScores = [
                parseFloat($('#tb5_col1_avg').val()),
                parseFloat($('#tb5_col2_avg').val()),
                parseFloat($('#tb5_col3_avg').val()),
                parseFloat($('#tb5_col4_avg').val())
            ];

            // Sort the average scores in descending order and store their indexes
            var sortedIndices = averageScores.map(function(_, index) {
                return index;
            }).sort(function(a, b) {
                return averageScores[b] - averageScores[a];
            });

            // Assign ranks to candidates based on the sorted scores
            $('.tb5_rank').each(function(index) {
                var average = parseFloat($(this).parent().prev().find('input')
                    .val()); // Get the average from the input in the previous column
                var rank = sortedIndices.indexOf(index) + 1;
                $(this).val(rank); // Set the rank as the value of the input field
            });

        }

        //table 6 function
        function tb6_col(val) {

            var total = 0;
            var count = 0;
            var data = $(val).attr('data-type');
            $('.' + data).each(function() {
                if ($(this).val() != "") {

                    total += parseFloat($(this).val());
                    count += 1;

                }

            })
            if (count > 0) {
                var average = total / count;
                if (data == "tb6_col1") {
                    $('#tb6_col1_avg').val(average.toFixed(2));
                } else if (data == "tb6_col2") {
                    $('#tb6_col2_avg').val(average.toFixed(2));
                } else if (data == "tb6_col3") {
                    $('#tb6_col3_avg').val(average.toFixed(2));
                } else if (data == "tb6_col4") {
                    $('#tb6_col4_avg').val(average.toFixed(2));
                }
            }


            //Calcualte Rank of tb 6
            var averageScores = [
                parseFloat($('#tb6_col1_avg').val()),
                parseFloat($('#tb6_col2_avg').val()),
                parseFloat($('#tb6_col3_avg').val()),
                parseFloat($('#tb6_col4_avg').val())
            ];

            // Sort the average scores in descending order and store their indexes
            var sortedIndices = averageScores.map(function(_, index) {
                return index;
            }).sort(function(a, b) {
                return averageScores[b] - averageScores[a];
            });

            // Assign ranks to candidates based on the sorted scores
            $('.tb6_rank').each(function(index) {
                var average = parseFloat($(this).parent().prev().find('input')
                    .val()); // Get the average from the input in the previous column
                var rank = sortedIndices.indexOf(index) + 1;
                $(this).val(rank); // Set the rank as the value of the input field
            });

        }

        //table 7 function
        function tb7_col(val) {

            var total = 0;
            var count = 0;
            var data = $(val).attr('data-type');
            $('.' + data).each(function() {
                if ($(this).val() != "") {

                    total += parseFloat($(this).val());
                    count += 1;

                }

            })
            if (count > 0) {
                var average = total / count;
                if (data == "tb7_col1") {
                    $('#tb7_col1_avg').val(average.toFixed(2));
                } else if (data == "tb7_col2") {
                    $('#tb7_col2_avg').val(average.toFixed(2));
                } else if (data == "tb7_col3") {
                    $('#tb7_col3_avg').val(average.toFixed(2));
                } else if (data == "tb7_col4") {
                    $('#tb7_col4_avg').val(average.toFixed(2));
                }
            }

            //Calcualte Rank of tb 7
            var averageScores = [
                parseFloat($('#tb7_col1_avg').val()),
                parseFloat($('#tb7_col2_avg').val()),
                parseFloat($('#tb7_col3_avg').val()),
                parseFloat($('#tb7_col4_avg').val())
            ];

            // Sort the average scores in descending order and store their indexes
            var sortedIndices = averageScores.map(function(_, index) {
                return index;
            }).sort(function(a, b) {
                return averageScores[b] - averageScores[a];
            });

            // Assign ranks to candidates based on the sorted scores
            $('.tb7_rank').each(function(index) {
                var average = parseFloat($(this).parent().prev().find('input')
                    .val()); // Get the average from the input in the previous column
                var rank = sortedIndices.indexOf(index) + 1;
                $(this).val(rank); // Set the rank as the value of the input field
            });
        }
    </script>
@endsection
