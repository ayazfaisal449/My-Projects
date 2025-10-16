<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('assets/img/apple-icon.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('assets/img/Transparent logo.png') }}">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <title>
        Multiple Choice Practice Portal
    </title>
    <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0, shrink-to-fit=no'
          name='viewport' />
    <!--     Fonts and icons     -->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700,200" rel="stylesheet" />
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css" rel="stylesheet">
    <!-- CSS Files -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/paper-dashboard.css?v=2.1.1') }}" rel="stylesheet" />
    <!-- CSS Just for demo purpose, don't include it in your project -->
    <link href="{{ asset('assets/demo/demo.css') }}" rel="stylesheet" />
    <style>
        .StripeElement {
            box-sizing: border-box;
            height: 40px;
            padding: 10px 12px;
            border: 1px solid transparent;
            border-radius: 4px;
            background-color: white;
            box-shadow: 0 1px 3px 0 #e6ebf1;
            -webkit-transition: box-shadow 150ms ease;
            transition: box-shadow 150ms ease;
        }

        .StripeElement--focus {
            box-shadow: 0 1px 3px 0 #cfd7df;
        }

        .StripeElement--invalid {
            border-color: #fa755a;
        }

        .StripeElement--webkit-autofill {
            background-color: #fefde5 !important;
        }
    </style>
</head>

<body class="login-page">
<!-- Navbar -->
<!-- End Navbar -->
<nav class="navbar navbar-expand-lg navbar-absolute fixed-top navbar-transparent">
    <div class="container">
        <div class="navbar-wrapper">
            <div class="navbar-toggle">
                <button type="button" class="navbar-toggler">
                    <span class="navbar-toggler-bar bar1"></span>
                    <span class="navbar-toggler-bar bar2"></span>
                    <span class="navbar-toggler-bar bar3"></span>
                </button>
            </div>
            <a class="navbar-brand" href="javascript:;">
                {{-- <img src="../assets/img/Transparent Logo.png" style="width:70%"> --}}
                <b>
                    Multiple Choice Practice Portal
                </b>

            </a>
        </div>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navigation"
                aria-controls="navigation-index" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-bar navbar-kebab"></span>
            <span class="navbar-toggler-bar navbar-kebab"></span>
            <span class="navbar-toggler-bar navbar-kebab"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navigation">
            <ul class="navbar-nav">

                                <li class="nav-item ">
                                    <a href="{{ route('logout') }}" class="nav-link">
                                        <i class="nc-icon nc-book-bookmark"></i>
                                        Logout
                                    </a>
                                </li>


            </ul>
        </div>
    </div>
</nav>

<div class="wrapper wrapper-full-page ">
    <div class="full-page section-image" filter-color="black"
         data-image="{{ asset('assets/img/bg/fabio-mangione.jpg') }}">
        <!--   you can change the color of the filter page using: data-color="blue | purple | green | orange | red | rose " -->
        <div class="content">
            <div class="container">
                <div class="col-lg-6 col-md-12 ml-auto mr-auto">
                    <form class="card-form" method="post" action="{{ route('payment.purchase') }}">
                        @csrf
                        <div class="card card-login">
                            <div class="card-header ">
                                <div class="card-header ">
                                    <h3 class="header text-center">
                                        Payment Details
                                    </h3>
                                </div>
                            </div>
                            <div class="card-body ">
                                @if ($errors->any())
                                    <div class="alert alert-danger alert-dismissible fade show">
                                        @foreach ($errors->all() as $error)
                                            {{ $error }}
                                        @endforeach

                                    </div>
                                @endif

                                    @if(session('message'))
                                        <div class="alert alert-success" role="alert">{{ session('message') }}</div>
                                    @endif
                                    @if(session('error'))
                                        <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
                                    @endif

                                <div class="form-group">
                                    <label for="department" class="col-form-label">Department:</label>
                                    <select class="form-select form-control" name="department_id" id='department_id'>
                                        <option value=''>Select Department..</option>
                                        @foreach ($departments as $department)
                                            <option value="{{ $department->id }}">{{ $department->dep_name }}</option>
                                        @endforeach
                                    </select>

                                </div>

                                    <div class="form-group">
                                        <label for="test-date" class="col-form-label">Test Date:</label>
                                        <input readonly name="test_date" type="date" class="form-control  @error('test_date') is-invalid @enderror"
                                               id="test_date">
                                    </div>

                                    <div class="form-group">
                                        <label for="Price" class="col-form-label">Price:(U.S Dollar)</label>
                                        <input readonly name="price_id" type="text" class="form-control col-lg-4 mb-3  @error('price_id') is-invalid @enderror"
                                               id="price_id" value=''>

                                        <input hidden type='text' name='api_id' value='' id='stripe_key'>
                                    </div>

                                    <div class="form-group">
                                        <input type="hidden" name="payment_method" class="payment-method">
                                        <input class="form-control mb-3" name="card_holder_name"
                                               placeholder="Card holder name" required>
                                    </div>

                                    <div class="col-lg-12 col-md-12">
                                        <div id="card-element"></div>
                                    </div>
                                    <div id="card-errors" role="alert"></div>



                                <div class="card-footer ">
                                    <button type="submit"
                                            class="btn btn-info btn-round btn-block mb-3">    {{ __('pay') }}</button>

                                </div>
                            </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!--   Core JS Files   -->
<script src="{{ asset('assets/js/core/jquery.min.js') }}"></script>
<script src="{{ asset('assets/js/core/popper.min.js') }}"></script>
<script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/perfect-scrollbar.jquery.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/moment.min.js') }}"></script>
<!--  Plugin for Switches, full documentation here: http://www.jque.re/plugins/version3/bootstrap.switch/ -->
<script src="{{ asset('assets/js/plugins/bootstrap-switch.js') }}"></script>
<!--  Plugin for Sweet Alert -->
<script src="{{ asset('assets/js/plugins/sweetalert2.min.js') }}"></script>
<!-- Forms Validations Plugin -->
<script src="{{ asset('assets/js/plugins/jquery.validate.min.js') }}"></script>
<!--  Plugin for the Wizard, full documentation here: https://github.com/VinceG/twitter-bootstrap-wizard -->
<script src="{{ asset('assets/js/plugins/jquery.bootstrap-wizard.js') }}"></script>
<!--	Plugin for Select, full documentation here: http://silviomoreto.github.io/bootstrap-select -->
<script src="{{ asset('assets/js/plugins/bootstrap-selectpicker.js') }}"></script>
<!--  Plugin for the DateTimePicker, full documentation here: https://eonasdan.github.io/bootstrap-datetimepicker/ -->
<script src="{{ asset('assets/js/plugins/bootstrap-datetimepicker.js') }}"></script>
<!--  DataTables.net Plugin, full documentation here: https://datatables.net/    -->
<script src="{{ asset('assets/js/plugins/jquery.dataTables.min.js') }}"></script>
<!--	Plugin for Tags, full documentation here: https://github.com/bootstrap-tagsinput/bootstrap-tagsinputs  -->
<script src="{{ asset('assets/js/plugins/bootstrap-tagsinput.js') }}"></script>
<!-- Plugin for Fileupload, full documentation here: http://www.jasny.net/bootstrap/javascript/#fileinput -->
<script src="{{ asset('assets/js/plugins/jasny-bootstrap.min.js') }}"></script>
<!--  Full Calendar Plugin, full documentation here: https://github.com/fullcalendar/fullcalendar    -->
<script src="{{ asset('assets/js/plugins/fullcalendar/fullcalendar.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/fullcalendar/daygrid.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/fullcalendar/timegrid.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/fullcalendar/interaction.min.js') }}"></script>
<!-- Vector Map plugin, full documentation here: http://jvectormap.com/documentation/ -->
<script src="{{ asset('assets/js/plugins/jquery-jvectormap.js') }}"></script>
<!--  Plugin for the Bootstrap Table -->
<script src="{{ asset('assets/js/plugins/nouislider.min.js') }}"></script>
<!-- Chart JS -->
<script src="{{ asset('assets/js/plugins/chartjs.min.js') }}"></script>
<!--  Notifications Plugin    -->
<script src="{{ asset('assets/js/plugins/bootstrap-notify.js') }}"></script>
<!-- Control Center for Now Ui Dashboard: parallax effects, scripts for the example pages etc -->
<script src="{{ asset('assets/js/paper-dashboard.min.js?v=2.1.1') }}" type="text/javascript"></script>
<!-- Paper Dashboard DEMO methods, don't include it in your project! -->
<script src="{{ asset('assets/demo/demo.js') }}"></script>
<script>$(document).ready(function() {
        demo.checkFullPageBackgroundImage();
    });
</script>

<script>

    $(document).on('change', '#department_id', function() {
        $('#attach').html('');
        let department_id = $(this).val();

        if (department_id) {
            $.ajax({
                url: "{{ route('dep.getAjax') }}",
                type: 'GET',
                data: {
                    id: department_id
                },
                success: function(response) {
                    console.log(response);
                    $('#test_date').val(response.option1);
                    $('#price_id').val(response.option2);
                    $('#stripe_key').val(response.option3);


                }
            });

        }
        else{
            $('#test_date').val('');
            $('#price_id').val('');
            $('#stripe_key').val('');


        }


    });

</script>
<script src="https://js.stripe.com/v3/"></script>
<script>
    let stripe = Stripe("{{ env('STRIPE_KEY') }}");
    let elements = stripe.elements();
    let style = {
        base: {
            color: '#32325d',
            fontFamily: '"Helvetica Neue", Helvetica, sans-serif',
            fontSmoothing: 'antialiased',
            fontSize: '16px',
            '::placeholder': {
                color: '#aab7c4'
            }
        },
        invalid: {
            color: '#fa755a',
            iconColor: '#fa755a'
        }
    };
    let card = elements.create('card', { style: style });
    card.mount('#card-element');
    let paymentMethod = null;
    $('.card-form').on('submit', function(e) {
        $('button.pay').attr('disabled', true);
        if (paymentMethod) {
            return true;
        }
        stripe.confirmCardSetup(
            "{{ $intent->client_secret }}",
            {
                payment_method: {
                    card: card,
                    billing_details: { name: $('.card_holder_name').val() }
                }
            }
        ).then(function(result) {
            if (result.error) {
                $('#card-errors').text(result.error.message);
                $('button.pay').removeAttr('disabled');
            } else {
                paymentMethod = result.setupIntent.payment_method;
                $('.payment-method').val(paymentMethod);
                $('.card-form').submit();
            }
        });
        return false;
    });
</script>
</body>

</html>
