<!--
=========================================================
* Material Dashboard 2 PRO - v3.0.5
=========================================================

* Product Page:  https://www.creative-tim.com/product/material-dashboard-pro
* Copyright 2022 Creative Tim (https://www.creative-tim.com)
* Coded by Creative Tim

=========================================================

* The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.
-->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('backend/assets/img/Fav icon.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('/backend/assets/img/Fav icon.png') }}">


    <title>
    MyEstateShield – USVI Wills & Trusts
    </title>
    <!--     Fonts and icons     -->
    <link rel="stylesheet" type="text/css"
        href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700,900|Roboto+Slab:400,700" />
    <!-- Nucleo Icons -->
    <link href="{{ asset('/backend/assets/css/nucleo-icons.css') }}" rel="stylesheet" />
    <!-- <link href="{{ asset('/backend/assets/css/nucleo-icons.css') }}" rel="stylesheet" /> -->
    <link href="{{ asset('/backend/assets/css/nucleo-svg.css') }}" rel="stylesheet" />
    <!-- Font Awesome Icons -->
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
    <!-- CSS Files -->
    <link id="pagestyle" href="{{ asset('/backend/assets/css/material-dashboard.css?v=3.0.5') }}" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Sharp:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />

    <style>
        .card {

            box-shadow: 0 4px 25px 1px rgb(0 0 0 / 5%), 0 1px 2px 1px rgb(0 0 0 / 6%);

        }

        .bg-secondary {
            background-color: #d0e2eb !important
        }
    </style>
</head>

@php
    $user=App\Models\User::where('id',base64_decode(last(request()->segments())))->first();

@endphp
<body class="">
    <nav class=" navbar-expand-lg  border-radius-lg top-0 z-index-3  position-absolute mt-4 py-2 start-0 end-0 mx-4">
        <div class="container-fluid ps-2 pe-0">
            <a class="navbar-brand font-weight-bolder ms-lg-0 ms-3 " href="#">
                <img src="{{ asset('/backend/assets/img/Fav icon.png') }}" style="width: 75px; height:75px">
            </a>


        </div>
    </nav>
    <main class="main-content  mt-0">
        <div class="container my-7">
            <div class="row">
                <div class="col-12 text-center">
                    <h4>Select Your Plan</h4>
                    <p>Not Sure which plan is you need? <a href="#"><u>Take Our Quize</u></a> & lets help you to
                        select the right one</p>
                </div>
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="text-center my-3">Create an Estate Plan</h4>
                            <div class="row">
                                <div class="col-md-6 mb-lg-0 mb-4">
                                    <div class="card shadow-lg">
                                        <div class="card-body text-lg-start text-center pt-0">
                                            <div class="p-3 ">
                                                <div class="d-flex justify-content-between">
                                                    <h6>Wills</h6>

                                                </div>
                                                <h4>$600 <small> <sub>ONE TIME</sub></small></h4>
                                            </div>
                                            <div class="d-flex justify-content-lg-start justify-content-center p-2">
                                                <i
                                                    class="material-icons my-auto rounded-circle p-0 bg-secondary text-info">done</i>
                                                <span class="ps-3">Lorem ipsum is a dummy text </span>
                                            </div>
                                            <div class="d-flex justify-content-lg-start justify-content-center p-2">
                                                <i
                                                    class="material-icons my-auto rounded-circle p-0 bg-secondary text-info">done</i>
                                                <span class="ps-3">Lorem ipsum is a dummy text</span>
                                            </div>
                                            <div class="d-flex justify-content-lg-start justify-content-center p-2">
                                                <i
                                                    class="material-icons my-auto rounded-circle p-0 bg-secondary text-info">remove</i>
                                                <span class="ps-3">Lorem ipsum is a dummy text</span>
                                            </div>
                                            <div class="d-flex justify-content-lg-start justify-content-center p-2">
                                                <i
                                                    class="material-icons my-auto rounded-circle p-0 bg-secondary text-info">remove</i>
                                                <span class="ps-3">Lorem ipsum is a dummy text </span>
                                            </div>
                                            <div class="d-flex justify-content-lg-start justify-content-center p-2">
                                                <i
                                                    class="material-icons my-auto rounded-circle p-0 bg-secondary text-info">remove</i>
                                                <span class="ps-3">Lorem ipsum is a dummy text </span>
                                            </div>
                                            <div class="d-flex justify-content-lg-start justify-content-center p-2">
                                                <i
                                                    class="material-icons my-auto rounded-circle p-0 bg-secondary text-info">remove</i>
                                                <span class="ps-3">Lorem ipsum is a dummy text </span>
                                            </div>
                                            <div>
                                                <span
                                                    class="ms-3">..................................................</span>
                                            </div>
                                            <div class="d-flex justify-content-lg-start justify-content-center p-2">
                                                <h5>Document Included</h5>
                                            </div>
                                            <div class="d-flex justify-content-lg-start justify-content-center p-2">
                                                <i
                                                    class="material-icons my-auto rounded-circle p-0 bg-secondary text-info">remove</i>
                                                <span class="ps-3">Lorem ipsum is a dummy text </span>
                                            </div>
                                            <div class="d-flex justify-content-lg-start justify-content-center p-2">
                                                <i
                                                    class="material-icons my-auto rounded-circle p-0 bg-secondary text-info">remove</i>
                                                <span class="ps-3">Lorem ipsum is a dummy text </span>
                                            </div>
                                            <div class="d-flex justify-content-lg-start justify-content-center p-2">
                                                <i
                                                    class="material-icons my-auto rounded-circle p-0 bg-secondary text-info">remove</i>
                                                <span class="ps-3">Lorem ipsum is a dummy text </span>
                                            </div>
                                            {{-- <a href="javascript:;"
                                                class="btn btn-icon bg-gradient-dark d-lg-block mt-5 mb-0"
                                                data-bs-toggle="modal" data-bs-target="#myModal"
                                                style="text-transform:none;">
                                                Get Started
                                                <i class="fas fa-arrow-right ms-1"></i>
                                            </a> --}}
                                            <a href="{{url('/client/payment/'.base64_encode($user->id).'/'.base64_encode('600').'/'.base64_encode('Wills').'/'.base64_encode('1'))}}"
                                                class="btn btn-icon bg-gradient-dark d-lg-block mt-5 mb-0" style="text-transform:none;">
                                                Get Started
                                                <i class="fas fa-arrow-right ms-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-lg-0 mb-4">
                                    <div class="card  shadow-lg">
                                        <div class="p-3 ">
                                            <div class="d-flex justify-content-between">
                                                <h6>Trust</h6>


                                            </div>
                                            <h4>$1500 <small><sub>ONE TIME</sub></small></h4>
                                        </div>
                                        <div class="card-body text-lg-start text-center pt-0">
                                            <div class="d-flex justify-content-lg-start justify-content-center p-2">
                                                <i
                                                    class="material-icons my-auto rounded-circle p-0 bg-secondary text-info ">done</i>
                                                <span class="ps-3 ">Lorem ipsum is a dummy
                                                    text</span>
                                            </div>
                                            <div class="d-flex justify-content-lg-start justify-content-center p-2">
                                                <i
                                                    class="material-icons my-auto rounded-circle p-0 bg-secondary text-info ">done</i>
                                                <span class="ps-3 ">Lorem ipsum is a dummy
                                                    text</span>
                                            </div>
                                            <div class="d-flex justify-content-lg-start justify-content-center p-2">
                                                <i
                                                    class="material-icons my-auto rounded-circle p-0 bg-secondary text-info ">done</i>
                                                <span class="ps-3 ">Lorem ipsum is a dummy
                                                    text </span>
                                            </div>
                                            <div class="d-flex justify-content-lg-start justify-content-center p-2">
                                                <i
                                                    class="material-icons my-auto rounded-circle p-0 bg-secondary text-info ">done</i>
                                                <span class="ps-3 ">Lorem ipsum is a dummy
                                                    text</span>
                                            </div>
                                            <div class="d-flex justify-content-lg-start justify-content-center p-2">
                                                <i
                                                    class="material-icons my-auto rounded-circle p-0 bg-secondary text-info ">remove</i>
                                                <span class="ps-3 ">Lorem ipsum is a dummy
                                                    text</span>
                                            </div>
                                            <div class="d-flex justify-content-lg-start justify-content-center p-2">
                                                <i
                                                    class="material-icons my-auto rounded-circle p-0 bg-secondary text-info ">remove</i>
                                                <span class="ps-3 ">Lorem ipsum is a dummy
                                                    text</span>
                                            </div>
                                            <div>
                                                <span
                                                    class="ms-3">..................................................</span>
                                            </div>
                                            <div class="d-flex justify-content-lg-start justify-content-center p-2">
                                                <h5>Document Included</h5>
                                            </div>
                                            <div class="d-flex justify-content-lg-start justify-content-center p-2">
                                                <i
                                                    class="material-icons my-auto rounded-circle p-0 bg-secondary text-info">remove</i>
                                                <span class="ps-3">Lorem ipsum is a dummy text </span>
                                            </div>
                                            <div class="d-flex justify-content-lg-start justify-content-center p-2">
                                                <i
                                                    class="material-icons my-auto rounded-circle p-0 bg-secondary text-info">remove</i>
                                                <span class="ps-3">Lorem ipsum is a dummy text </span>
                                            </div>
                                            <div class="d-flex justify-content-lg-start justify-content-center p-2">
                                                <i
                                                    class="material-icons my-auto rounded-circle p-0 bg-secondary text-info">remove</i>
                                                <span class="ps-3">Lorem ipsum is a dummy text </span>
                                            </div>
                                            {{-- <a href="javascript:;"
                                                class="btn btn-icon bg-gradient-dark d-lg-block mt-5 mb-0"
                                                data-bs-toggle="modal" data-bs-target="#myModal">
                                                Get Started
                                                <i class="fas fa-arrow-right ms-1"></i>
                                            </a> --}}
                                            <a href="{{url('/client/payment/'.base64_encode($user->id).'/'.base64_encode('1500').'/'.base64_encode('Trust').'/'.base64_encode('2'))}}" class="btn btn-icon bg-gradient-dark d-lg-block mt-5 mb-0" style="text-transform:none;">
                                                Get Started
                                                <i class="fas fa-arrow-right ms-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="text-center my-3 mb-2">Start Probate</h4>

                            <div class="card shadow-lg" style="background-color:#ebeff1">
                                <div class="p-3 ">
                                    <div class="d-flex justify-content-between">
                                        <h6>Probate</h6>
                                        <span class="material-symbols-outlined rounded-circle p-2"
                                            style="background-color: #6ea39d;color: #ffffff;">
                                            star
                                        </span>

                                    </div>
                                    <h4>$20</h4>
                                </div>
                                <div class="card-body text-lg-start text-center pt-0">
                                    <div class="d-flex justify-content-lg-start justify-content-center p-2">
                                        <i
                                            class="material-icons my-auto rounded-circle p-0 bg-secondary text-info">done</i>
                                        <span class="ps-3">Lorem ipsum is a dummy text</span>
                                    </div>
                                    <div class="d-flex justify-content-lg-start justify-content-center p-2">
                                        <i
                                            class="material-icons my-auto rounded-circle p-0 bg-secondary text-info">done</i>
                                        <span class="ps-3">Lorem ipsum is a dummy text</span>
                                    </div>
                                    <div class="d-flex justify-content-lg-start justify-content-center p-2">
                                        <i
                                            class="material-icons my-auto rounded-circle p-0 bg-secondary text-info">done</i>
                                        <span class="ps-3">Lorem ipsum is a dummy text</span>
                                    </div>
                                    <div class="d-flex justify-content-lg-start justify-content-center p-2">
                                        <i
                                            class="material-icons my-auto rounded-circle p-0 bg-secondary text-info">done</i>
                                        <span class="ps-3">Lorem ipsum is a dummy text</span>
                                    </div>
                                    <div class="d-flex justify-content-lg-start justify-content-center p-2">
                                        <i
                                            class="material-icons my-auto rounded-circle p-0 bg-secondary text-info">done</i>
                                        <span class="ps-3">Lorem ipsum is a dummy text</span>
                                    </div>
                                    <div class="d-flex justify-content-lg-start justify-content-center p-2">
                                        <i
                                            class="material-icons my-auto rounded-circle p-0 bg-secondary text-info">done</i>
                                        <span class="ps-3">Lorem ipsum is a dummy text</span>
                                    </div>
                                    <div class="d-flex justify-content-lg-start justify-content-center p-2">
                                        <i
                                            class="material-icons my-auto rounded-circle p-0 bg-secondary text-info">remove</i>
                                        <span class="ps-3">Lorem ipsum is a dummy text </span>
                                    </div>
                                    <div class="d-flex justify-content-lg-start justify-content-center p-2">
                                        <i
                                            class="material-icons my-auto rounded-circle p-0 bg-secondary text-info">remove</i>
                                        <span class="ps-3">Lorem ipsum is a dummy text </span>
                                    </div>
                                    <div class="d-flex justify-content-lg-start justify-content-center p-2">
                                        <i
                                            class="material-icons my-auto rounded-circle p-0 bg-secondary text-info">remove</i>
                                        <span class="ps-3">Lorem ipsum is a dummy text </span>
                                    </div>

                                    <a href="javascript:;" class="btn btn-icon bg-gradient-dark d-lg-block mt-8 mb-0"
                                        data-bs-toggle="modal" data-bs-target="#myModal"
                                        style="text-transform:none;">
                                        Get Started
                                        <i class="fas fa-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}


            </div>
        </div>
    </main>
    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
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
                            <label><input type="checkbox"  class="me-2"/> ACH Method</label>
                            <span class="m-auto">
                                <i class=""></i>
                            </span>
                        </div>
                        <div class="modal-footer border-0 pb-0">
                            <a href="{{route('onbordingprocess')}}"><button type="button" class="btn btn-default text-white"
                                    id="signin" data-dismiss="myModal"
                                    style="background-color: #26B86E;">Pay</button></a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!--   Core JS Files   -->
        <script src="{{ asset('/backend/assets/js/core/popper.min.js') }}"></script>
        <script src="{{ asset('/backend/assets/js/core/bootstrap.min.js') }}"></script>
        <script src="{{ asset('/backend/assets/js/plugins/perfect-scrollbar.min.js') }}"></script>
        <script src="{{ asset('/backend/assets/js/plugins/smooth-scrollbar.min.js') }}"></script>
        <!-- Kanban scripts -->
        <script src="{{ asset('/backend/assets/js/plugins/dragula/dragula.min.js') }}"></script>
        <script src="{{ asset('/backend/assets/js/plugins/jkanban/jkanban.js') }}"></script>
        <script>
            var win = navigator.platform.indexOf('Win') > -1;
            if (win && document.querySelector('#sidenav-scrollbar')) {
                var options = {
                    damping: '0.5'
                }
                Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
            }
        </script>
        <!-- Github buttons -->
        <script async defer src="https://buttons.github.io/buttons.js"></script>
        <!-- Control Center for Material Dashboard: parallax effects, scripts for the example pages etc -->
        <script src="{{ asset('/backend/assets/js/material-dashboard.min.js?v=3.0.5') }}"></script>
</body>

</html>
