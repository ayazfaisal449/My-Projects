@extends('layouts.portal.master')
@section('title')
    Communication
@endsection
@section('type')
    Doctor
@endsection
@section('style')
    <style>
        .avatar {
            width: 50px;
            height: 50px;
            object-fit: cover;
        }

        .nav.nav-pills {
            background: #f4f4f5;
            border-radius: 0.75rem;
            position: relative;
            width: fit-content;
        }

        #editor {
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 5px;
            min-height: 100px;
            overflow-y: auto;
        }

        /* Media Queries for Responsiveness */
        @media (max-width: 768px) {
            .row {
                flex-direction: column;
            }

            .col-auto,
            .col {
                text-align: center;
            }

            .col-auto img {
                margin-bottom: 10px;
            }

            .card-footer {
                text-align: center;
            }
        }

        @media (max-width: 576px) {
            .avatar {
                width: 40px;
                height: 40px;
            }

            .rotate-icon {
                transform: rotate(45deg);
            }

            h6,
            p {
                font-size: 0.9rem;
            }

            #editor {
                font-size: 0.85rem;
            }
        }

        .active-circle {
            position: absolute;
            margin-left: 45px;
        }

        .nav.nav-pills {
            background: #f4f4f5;
            border-radius: 0.75rem;
            position: relative;
            width: 65%;
        }

        .nav.nav-pills .nav-link.active {
            animation: 0.2s ease;
            border: 2px solid #AEB9FF;
            color: #1F36C7;
            background: transparent linear-gradient(180deg, #FFFFFF 0%, #FFFFFF 100%) 0% 0% no-repeat padding-box;
        }

        .nav.nav-pills .nav-link.active .nav-link1 {
            font-weight: 500;
            color: #1F36C7;
        }


        a {
            text-decoration: none;
        }

        a:hover {
            text-decoration: none;
        }


        .btn {
            border: 1px solid;
            margin-bottom: 1rem;
            letter-spacing: 0;
            text-transform: none;
            background-size: 150%;
            background-position-x: 25%;
            position: relative;
            overflow: hidden;

        }
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div><img src="{{ asset('portal/assets/img/Communication gray.png') }}" class="mx-1 " /></div>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">
                Communication
            </li>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">
                Communication
            </li>
        </ol>
    </nav>
@endsection
@section('content')
    <div class="container-fluid py-2">
        <div class="row card py-2 px-2 mx-2">
            <div class="col-md-3">
                <div class="nav  flex-row nav-pills   my-3 v-links p-1  " id="v-pills-tab" role="tablist"
                    aria-orientation="horizontal">
                    <button class="nav-link h-navlinks py-2 v-links my-0 active " id="v-pills-home-tab"
                        data-bs-toggle="pill" data-bs-target="#v-pills-home" type="button" role="tab"
                        aria-controls="v-pills-profile" aria-selected="false">
                        <a class="nav-link1 d-flex align-items-center px-0 mx-0 ">
                            Email
                        </a>
                    </button>
                    <button class="nav-link h-navlinks py-2 v-links my-0 px-3" id="v-pills-Vaccine-tab"
                        data-bs-toggle="pill" data-bs-target="#v-pills-Vaccine" type="button" role="tab"
                        aria-controls="v-pills-Vaccine" aria-selected="false">
                        <a class="nav-link1  d-flex align-items-center px-0 mx-0">
                            SMS
                        </a>
                    </button>

                </div>
            </div>
            <div class="col-md-12 m-auto ">
                <div class="tab-content" id="v-pills-tabContent">
                    <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel"
                        aria-labelledby="v-pills-home-tab">
                        <div class="card mt-3 card-body   " style="background-color: #FCFCFC;">
                            <div class="row mt-1 mx-1 ">
                                <div class="col-md-12 col-sm-12 col-lg-4 p-0 border-radius-lg"
                                    style="border: 1px solid #cbcbcb;">
                                    <div class="  overflow-auto overflow-x-hidden mb-5 mb-lg-0">
                                        <div class="card-header p-3" style="background-color: #FCFCFC;">
                                            <!-- <div class="dropdown">
                                                                                        <button type="button"
                                                                                            class="nav-link px-2 py-2 w-100 d-flex justify-content-between cursor-pointer btn btn-outline-secondary dropdown-toggle align-items-center"
                                                                                            id="dropdownMenuAccount" data-bs-toggle="dropdown"
                                                                                            aria-expanded="false">
                                                                                            Select
                                                                                            <img src="{{ asset('portal/assets/img/down-arrow-dark.svg') }}"
                                                                                                alt="down-arrow" class="arrow ms-1 d-lg-none d-block">
                                                                                        </button>
                                                                                        <div class="dropdown-menu dropdown-menu-animation dropdown-md border-radius-xl p-3 mt-0 mt-lg-3"
                                                                                            aria-labelledby="dropdownMenuAccount">
                                                                                            <div class="d-none d-lg-flex">
                                                                                                <div
                                                                                                    class="col-md-12 ps-0 d-flex justify-content-center flex-column">
                                                                                                    <ul class="list-group">

                                                                                                        <li class="list-group-item border-0 p-0">
                                                                                                            <a class="dropdown-item border-radius-md ps-3 d-flex align-items-center mb-1 text-dark"
                                                                                                                data-bs-toggle="collapse"
                                                                                                                href="#hospitalsSubmenu" role="button"
                                                                                                                aria-expanded="false"
                                                                                                                aria-controls="hospitalsSubmenu">
                                                                                                                <span>Hospitals</span>
                                                                                                                <img src="{{ asset('portal/assets/img/down-arrow.svg') }}"
                                                                                                                    alt="down-arrow" class="arrow ms-auto">
                                                                                                            </a>
                                                                                                            <div class="collapse" id="hospitalsSubmenu">
                                                                                                                <a class="dropdown-item ps-3 border-radius-md mb-1"
                                                                                                                    href="#">
                                                                                                                    <label>
                                                                                                                        <input type="checkbox" value="1"
                                                                                                                            name="ms1" class="me-2" /> All
                                                                                                                        Hospitals
                                                                                                                    </label>
                                                                                                                </a>
                                                                                                                <a class="dropdown-item ps-3 border-radius-md mb-1"
                                                                                                                    href="#">
                                                                                                                    <label>
                                                                                                                        <input type="checkbox" value="1"
                                                                                                                            name="ms1" class="me-2" /> City
                                                                                                                        Hospital
                                                                                                                    </label>
                                                                                                                </a>
                                                                                                                <a class="dropdown-item ps-3 border-radius-md"
                                                                                                                    href="#">
                                                                                                                    <label>
                                                                                                                        <input type="checkbox" value="1"
                                                                                                                            name="ms1" class="me-2" /> Green
                                                                                                                        Hill Hospital
                                                                                                                    </label>
                                                                                                                </a>
                                                                                                                <a class="dropdown-item ps-3 border-radius-md mb-1"
                                                                                                                    href="#">
                                                                                                                    <label>
                                                                                                                        <input type="checkbox" value="1"
                                                                                                                            name="ms1" class="me-2" /> Pearl
                                                                                                                        Hospital
                                                                                                                    </label>
                                                                                                                </a>
                                                                                                                <a class="dropdown-item ps-3 border-radius-md"
                                                                                                                    href="#">
                                                                                                                    <label>
                                                                                                                        <input type="checkbox" value="1"
                                                                                                                            name="ms1" class="me-2" />
                                                                                                                        Riverside Hospital
                                                                                                                    </label>
                                                                                                                </a>
                                                                                                                <a class="dropdown-item ps-3 border-radius-md"
                                                                                                                    href="#">
                                                                                                                    <label>
                                                                                                                        <input type="checkbox" value="1"
                                                                                                                            name="ms1" class="me-2" />
                                                                                                                        Evergreen Hospital
                                                                                                                    </label>
                                                                                                                </a>
                                                                                                            </div>
                                                                                                        </li>

                                                                                                        <li class="list-group-item border-0 p-0">
                                                                                                            <a
                                                                                                                class="dropdown-item border-radius-md ps-3 d-flex align-items-center mb-1 text-dark">
                                                                                                                <span>Patients</span>
                                                                                                                <img src="{{ asset('portal/assets/img/down-arrow.svg') }}"
                                                                                                                    alt="down-arrow" class="arrow ms-auto">
                                                                                                            </a>
                                                                                                        </li>
                                                                                                        <li class="list-group-item border-0 p-0">
                                                                                                            <a
                                                                                                                class="dropdown-item border-radius-md ps-3 d-flex align-items-center mb-1 text-dark">
                                                                                                                <span>Pharmacies</span>
                                                                                                                <img src="{{ asset('portal/assets/img/down-arrow.svg') }}"
                                                                                                                    alt="down-arrow" class="arrow ms-auto">
                                                                                                            </a>
                                                                                                        </li>
                                                                                                        <li class="list-group-item border-0 p-0">
                                                                                                            <a
                                                                                                                class="dropdown-item border-radius-md ps-3 d-flex align-items-center mb-1 text-dark">
                                                                                                                <span>Laboratories</span>
                                                                                                                <img src="{{ asset('portal/assets/img/down-arrow.svg') }}"
                                                                                                                    alt="down-arrow" class="arrow ms-auto">
                                                                                                            </a>
                                                                                                        </li>
                                                                                                    </ul>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div> -->
                                            <div class="dropdown ">
                                                <button type="button"
                                                    class="nav-link px-2 py-2 w-100 text-start btn btn-outline-secondary  align-items-start"
                                                    id="dropdownMenuAccount" data-bs-toggle="dropdown"
                                                    aria-expanded="false">
                                                    Select
                                                    <img src=" {{ asset('portal/assets/img/down-arrow-white.svg') }} "
                                                        alt="down-arrow" class="arrow ms-1 d-lg-block d-none">

                                                    <img src="{{ asset('portal/assets/img/down-arrow-dark.svg') }}"
                                                        alt="down-arrow" class="arrow ms-1 d-lg-none d-block">
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-animation dropdown-md border-radius-xl p-3 mt-0 mt-lg-3"
                                                    aria-labelledby="dropdownMenuAccount">
                                                    <div class="d-none d-lg-flex">
                                                        <div class="col-12 ps-0 d-flex justify-content-center flex-column">
                                                            <ul class="list-group">
                                                                <li
                                                                    class="nav-item dropdown dropdown-hover dropdown-subitem list-group-item border-0 p-0">
                                                                    <a class="dropdown-item border-radius-md ps-3 d-flex align-items-center mb-1 text-dark"
                                                                        id="dropdownSignIn">

                                                                        <span>Hospitals</span>
                                                                        <img src="{{ asset('portal/assets/img/down-arrow.svg') }}"
                                                                            alt="down-arrow" class="arrow ms-auto">
                                                                    </a>
                                                                    <div class="dropdown-menu mt-0 py-3 px-2"
                                                                        aria-labelledby="dropdownSignIn">
                                                                        <a class="dropdown-item ps-3 border-radius-md mb-1"
                                                                            href="#">

                                                                            <label>
                                                                                <input type="checkbox" value="1"
                                                                                    name="ms1" class="me-2" /> All
                                                                                Hospitals</label>
                                                                        </a>
                                                                        <a class="dropdown-item ps-3 border-radius-md mb-1"
                                                                            href="#">
                                                                            <label>
                                                                                <input type="checkbox" value="1"
                                                                                    name="ms1" class="me-2" /> City
                                                                                Hospital</label>
                                                                        </a>
                                                                        <a class="dropdown-item ps-3 border-radius-md"
                                                                            href="#">
                                                                            <label>
                                                                                <input type="checkbox" value="1"
                                                                                    name="ms1" class="me-2" />Pearl
                                                                                Hospital</label>
                                                                        </a>
                                                                        <a class="dropdown-item ps-3 border-radius-md"
                                                                            href="#">
                                                                            <label>
                                                                                <input type="checkbox" value="1"
                                                                                    name="ms1" class="me-2" />
                                                                                Riverside Hospital</label>
                                                                        </a>
                                                                        <a class="dropdown-item ps-3 border-radius-md"
                                                                            href="#">
                                                                            <label>
                                                                                <input type="checkbox" value="1"
                                                                                    name="ms1" class="me-2" />
                                                                                Evergreen Hospital</label>
                                                                        </a>

                                                                    </div>
                                                                </li>
                                                                <li
                                                                    class="nav-item dropdown dropdown-hover dropdown-subitem list-group-item border-0 p-0">
                                                                    <a class="dropdown-item border-radius-md ps-3 d-flex align-items-center mb-1 text-dark"
                                                                        id="dropdownSignUp">

                                                                        <span>Patients</span>
                                                                        <img src="{{ asset('portal/assets/img/down-arrow.svg') }}"
                                                                            alt="down-arrow" class="arrow ms-auto">
                                                                    </a>
                                                                    <div class="dropdown-menu mt-0 py-3 px-2"
                                                                        aria-labelledby="dropdownSignUp">
                                                                        <a class="dropdown-item ps-3 border-radius-md mb-1"
                                                                            href="#">
                                                                            <label>
                                                                                <input type="checkbox" value="1"
                                                                                    name="ms1" class="me-2"
                                                                                    onclick="switchDocument()" />
                                                                                Pharmacies</label>
                                                                        </a>
                                                                        <a class="dropdown-item ps-3 border-radius-md mb-1"
                                                                            href="#">
                                                                            <label>
                                                                                <input type="checkbox" value="1"
                                                                                    name="ms1" class="me-2"
                                                                                    onclick="switchDocument()" />
                                                                                Laboratories</label>
                                                                        </a>

                                                                    </div>
                                                                </li>

                                                            </ul>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="input-group">
                                                <span class="input-group-text text-body"><i class="fas fa-search"
                                                        aria-hidden="true"></i></span>
                                                <input type="text" class="form-control" placeholder="">
                                            </div>
                                        </div>
                                        <div class="row ms-2" style="border-bottom: 2px solid #A1A1A1;">
                                            <div class="row   gap-4">
                                                <li class="nav-item d-flex align-items-center me-3 col-md-3 d-block"
                                                    onclick="setActive(this)">
                                                    <a href="#" class="nav-link  " id="dropdownMenuButton"
                                                        data-bs-toggle="dropdown" aria-expanded="false">All
                                                        <i class="fa fa-angle-down" aria-hidden="true"></i>
                                                    </a>
                                                    <ul class="dropdown-menu dropdown-menu-end px-2 py-3 me-sm-3 mt-n1"
                                                        aria-labelledby="dropdownMenuButton">
                                                        <li class="mb-2">
                                                            <a class="dropdown-item border-radius-md" href="#">
                                                                <div class="d-flex flex-column justify-content-center">
                                                                    <h6 class="text-sm font-weight-normal ms-3 mb-1">
                                                                        <span class="font-weight-bold">All
                                                                    </h6>

                                                                </div>
                                                            </a>
                                                            <a class="dropdown-item border-radius-md" href="#">
                                                                <div class="d-flex flex-column justify-content-center">
                                                                    <h6 class="text-sm font-weight-normal ms-3 mb-1">
                                                                        <span class="font-weight-bold">Assigned to
                                                                            me
                                                                    </h6>

                                                                </div>
                                                            </a>
                                                            <a class="dropdown-item border-radius-md" href="#">
                                                                <div class="d-flex flex-column justify-content-center">
                                                                    <h6 class="text-sm font-weight-normal ms-3 mb-1">
                                                                        <span class="font-weight-bold">Hospitals
                                                                    </h6>

                                                                </div>
                                                            </a>
                                                        </li>

                                                    </ul>
                                                </li>
                                                <li class="nav-item d-flex align-items-center me-3 col-md-2 d-block"
                                                    onclick="setActive(this)">
                                                    <a href="#" class="nav-link  " id="dropdownMenuButton"
                                                        data-bs-toggle="dropdown" aria-expanded="false">Sent
                                                        <i class="fa fa-angle-down" aria-hidden="true"></i>
                                                    </a>
                                                    <ul class="dropdown-menu dropdown-menu-end px-2 py-3 me-sm-3 mt-n1"
                                                        aria-labelledby="dropdownMenuButton">
                                                        <li class="mb-2">
                                                            <a class="dropdown-item border-radius-md" href="#">
                                                                <div class="d-flex flex-column justify-content-center">
                                                                    <h6 class="text-sm font-weight-normal ms-3 mb-1">
                                                                        <span class="font-weight-bold">All Sent
                                                                    </h6>

                                                                </div>
                                                            </a>
                                                            <a class="dropdown-item border-radius-md" href="#">
                                                                <div class="d-flex flex-column justify-content-center">
                                                                    <h6 class="text-sm font-weight-normal ms-3 mb-1">
                                                                        <span class="font-weight-bold">Assigned to
                                                                            me
                                                                    </h6>

                                                                </div>
                                                            </a>
                                                            <a class="dropdown-item border-radius-md" href="#">
                                                                <div class="d-flex flex-column justify-content-center">
                                                                    <h6 class="text-sm font-weight-normal ms-3 mb-1">
                                                                        <span class="font-weight-bold">Hospitals
                                                                    </h6>

                                                                </div>
                                                            </a>
                                                        </li>

                                                    </ul>
                                                </li>
                                                <li class="nav-item d-flex align-items-center me-3 col-md-2 d-block"
                                                    onclick="setActive(this)">
                                                    <a href="#" class="nav-link  " id="dropdownMenuButton"
                                                        data-bs-toggle="dropdown" aria-expanded="false">Failed
                                                        <i class="fa fa-angle-down" aria-hidden="true"></i>
                                                    </a>
                                                    <ul class="dropdown-menu dropdown-menu-end px-2 py-3 me-sm-3 mt-n1"
                                                        aria-labelledby="dropdownMenuButton">
                                                        <li class="mb-2">
                                                            <a class="dropdown-item border-radius-md" href="#">
                                                                <div class="d-flex flex-column justify-content-center">
                                                                    <h6 class="text-sm font-weight-normal ms-3 mb-1">
                                                                        <span class="font-weight-bold">All Failed
                                                                    </h6>

                                                                </div>
                                                            </a>
                                                            <a class="dropdown-item border-radius-md" href="#">
                                                                <div class="d-flex flex-column justify-content-center">
                                                                    <h6 class="text-sm font-weight-normal ms-3 mb-1">
                                                                        <span class="font-weight-bold">Assigned to
                                                                            me
                                                                    </h6>

                                                                </div>
                                                            </a>
                                                            <a class="dropdown-item border-radius-md" href="#">
                                                                <div class="d-flex flex-column justify-content-center">
                                                                    <h6 class="text-sm font-weight-normal ms-3 mb-1">
                                                                        <span class="font-weight-bold">Hospitals
                                                                    </h6>

                                                                </div>
                                                            </a>
                                                        </li>

                                                    </ul>
                                                </li>
                                            </div>
                                        </div>
                                        <div class="card-body p-3 " id="contacts">
                                            <a href="javascript:;" onclick="switchPropertyDocument()" id="contact1"
                                                class="contact d-block p-2">
                                                <p class="text-end">11:11</p>
                                                <div class="row ">
                                                    <div class="col-md-1  p-3   mt-n4">
                                                        <img alt="Image"
                                                            src="{{ asset('portal/assets/img/team-2.jpg') }}"
                                                            class="avatar  rounded-circle shadow">

                                                    </div>
                                                    <div class="col-md-5 ms-3 p-3   mt-n4">
                                                        <div class="justify-content-between align-items-center">
                                                            <h6 class=" mb-0">Dr. Dennis Sanders </h6>
                                                            <p class=" mb-0 text-sm text-info">Family Doctor</p>
                                                        </div>
                                                    </div>
                                                </div>


                                            </a>
                                            <hr class="horizontal dark" />
                                            <a href="javascript:; " onclick="switchPropertyDocument()" id="contact2"
                                                class=" contact d-block p-2 my-2  ">
                                                <p class="text-end">11:11</p>
                                                <div class="row ">
                                                    <div class="col-md-1  p-3   mt-n4">
                                                        <img alt="Image"
                                                            src="{{ asset('portal/assets/img/team-2.jpg') }}"
                                                            class="avatar  rounded-circle shadow">

                                                    </div>
                                                    <div class="col-md-5 ms-3 p-3   mt-n4">
                                                        <div class="justify-content-between align-items-center">
                                                            <h6 class=" mb-0">Dr. Dennis Sanders </h6>
                                                            <p class=" mb-0 text-sm text-info">Family Doctor</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                            <hr class="horizontal dark" />
                                            <a href="javascript:;" onclick="switchPropertyDocument()" id="contact3"
                                                class="contact d-block p-2 border-radius-lg  ">
                                                <p class="text-end">11:11</p>
                                                <div class="row ">
                                                    <div class="col-md-1  p-3   mt-n4">
                                                        <img alt="Image"
                                                            src="{{ asset('portal/assets/img/team-2.jpg') }}"
                                                            class="avatar  rounded-circle shadow">

                                                    </div>
                                                    <div class="col-md-5 ms-3 p-3   mt-n4">
                                                        <div class="justify-content-between align-items-center">
                                                            <h6 class=" mb-0">Dr. Dennis Sanders </h6>
                                                            <p class=" mb-0 text-sm text-info">Family Doctor</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                            <hr class="horizontal dark" />
                                            <a href="javascript:;" onclick="switchPropertyDocument()" id="contact4"
                                                class=" contact d-block p-2 my-2 ">
                                                <p class="text-end">11:11</p>
                                                <div class="row ">
                                                    <div class="col-md-1  p-3   mt-n4">
                                                        <img alt="Image"
                                                            src="{{ asset('portal/assets/img/team-2.jpg') }}"
                                                            class="avatar  rounded-circle shadow">

                                                    </div>
                                                    <div class="col-md-5 ms-3 p-3   mt-n4">
                                                        <div class="justify-content-between align-items-center">
                                                            <h6 class=" mb-0">Dr. Dennis Sanders </h6>
                                                            <p class=" mb-0 text-sm text-info">Family Doctor</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>

                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12 col-sm-12 col-lg-8 border-radius-lg" id="chat-window">
                                    <div id="chat-window-one" style="display: block;">
                                        <div class="">
                                            <!-- Card Header -->
                                            <div
                                                class="card-header p-0 position-relative mt-2 mx-3 z-index-2 bg-transparent">
                                                <div class="row">
                                                    <div class="col-12 d-flex justify-content-between">
                                                        <h6 class="opacity-5">Add Subject Here</h6>
                                                        <i class="fa fa-ellipsis-v" aria-hidden="true"></i>
                                                    </div>
                                                </div>
                                                <hr class="horizontal dark my-2" />
                                            </div>

                                            <!-- Card Body -->
                                            <div class="card-body overflow-auto">
                                                <!-- Message 1 -->
                                                <div class="row align-items-center mb-3">
                                                    <div class="col-auto">
                                                        <img src="{{ asset('portal/assets/img/team-2.jpg') }}"
                                                            class="avatar rounded-circle img-fluid" />
                                                    </div>
                                                    <div class="col d-flex flex-wrap gap-3">
                                                        <h6 class="mb-1">Julie Boyd</h6>
                                                        <p class="mb-0 opacity-5">Lorem ipsum is a dummy text and a
                                                        </p>
                                                    </div>
                                                    <div class="col-auto text-end">
                                                        <p class="mb-0 opacity-5">01-23-2023 09:06</p>
                                                    </div>
                                                </div>
                                                <hr class="horizontal dark my-2" />

                                                <!-- Message 2 -->
                                                <div class="row align-items-center mb-3">
                                                    <div class="col-auto">
                                                        <i class="fa fa-share text-large rotate-icon"
                                                            aria-hidden="true"></i>
                                                    </div>
                                                    <div class="col d-flex flex-wrap gap-3">
                                                        <h6 class="mb-1">You</h6>
                                                        <p class="mb-0 opacity-5 ">Lorem ipsum is a dummy text and a
                                                        </p>
                                                    </div>
                                                    <div class="col-auto text-end">
                                                        <p class="mb-0 opacity-5">01-23-2023 09:06</p>
                                                    </div>
                                                </div>
                                                <hr class="horizontal dark my-2" />

                                                <!-- Additional Content -->
                                                <div class="row mb-3">
                                                    <div class="col-auto">
                                                        <img src="{{ asset('portal/assets/img/team-2.jpg') }}"
                                                            class="avatar rounded-circle img-fluid" />
                                                    </div>
                                                    <div class="col-12">
                                                        <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit.
                                                            Eligendi id eveniet, quasi culpa natus a, odio, eaque
                                                            eius inventore.</p>
                                                        <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit.
                                                            Eligendi id eveniet, quasi culpa natus a, odio, eaque
                                                            eius inventore.</p>
                                                    </div>
                                                </div>
                                                <!-- Attachments -->
                                                <div class="row align-items-center mb-3">
                                                    <div class="col-auto">
                                                        <strong>Attachments:</strong>
                                                    </div>
                                                    <div class="col-auto text-end">
                                                        Image.jpg <i class="fa fa-download ms-2" aria-hidden="true"></i>
                                                    </div>
                                                </div>

                                                <!-- Editor -->
                                                <div class="mt-3">
                                                    <div id="editor-one">
                                                        <p>Hello World!</p>
                                                        <p>Some initial <strong>bold</strong> text</p>
                                                        <p><br></p>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Card Footer -->
                                            <div class="card-footer d-block ">
                                                <form class="align-items-center">
                                                    <div class="d-flex ">
                                                        <div class="input-group">
                                                            <input type="text" class="form-control" placeholder=""
                                                                aria-label="Message example input">
                                                        </div>
                                                        <button class="btn btn-info  mb-0 ms-2">
                                                            <i class="ni ni-send"></i>
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="chat-window-two" style="display: none;">
                                        <div class="">
                                            <!-- Card Header -->
                                            <div
                                                class="card-header p-0 position-relative mt-2 mx-3 z-index-2 bg-transparent">
                                                <div class="row">
                                                    <div class="col-12 d-flex justify-content-between">
                                                        <h6 class="opacity-5">Add Subject Here</h6>
                                                        <i class="fa fa-ellipsis-v" aria-hidden="true"></i>
                                                    </div>
                                                </div>
                                                <hr class="horizontal dark my-2" />
                                            </div>

                                            <!-- Card Body -->
                                            <div class="card-body overflow-auto">
                                                <!-- Message 1 -->
                                                <div class="row align-items-center mb-3">
                                                    <div class="col-auto">
                                                        <img src="{{ asset('portal/assets/img/team-2.jpg') }}"
                                                            class="avatar rounded-circle img-fluid" />
                                                    </div>
                                                    <div class="col d-flex flex-wrap gap-3">
                                                        <h6 class="mb-1">Julie Boyd</h6>
                                                        <p class="mb-0 opacity-5">Lorem ipsum is a dummy text and a
                                                        </p>
                                                    </div>
                                                    <div class="col-auto text-end">
                                                        <p class="mb-0 opacity-5">01-23-2023 09:06</p>
                                                    </div>
                                                </div>
                                                <hr class="horizontal dark my-2" />

                                                <!-- Message 2 -->
                                                <div class="row align-items-center mb-3">
                                                    <div class="col-auto">
                                                        <i class="fa fa-share text-large rotate-icon"
                                                            aria-hidden="true"></i>
                                                    </div>
                                                    <div class="col d-flex flex-wrap gap-3">
                                                        <h6 class="mb-1">You</h6>
                                                        <p class="mb-0 opacity-5 ">Lorem ipsum is a dummy text and a
                                                        </p>
                                                    </div>
                                                    <div class="col-auto text-end">
                                                        <p class="mb-0 opacity-5">01-23-2023 09:06</p>
                                                    </div>
                                                </div>
                                                <hr class="horizontal dark my-2" />

                                                <!-- Additional Content -->
                                                <div class="row mb-3">
                                                    <div class="col-auto">
                                                        <img src="{{ asset('portal/assets/img/team-2.jpg') }}"
                                                            class="avatar rounded-circle img-fluid" />
                                                    </div>
                                                    <div class="col-12">
                                                        <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit.
                                                            Eligendi id eveniet, quasi culpa natus a, odio, eaque
                                                            eius inventore.</p>
                                                        <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit.
                                                            Eligendi id eveniet, quasi culpa natus a, odio, eaque
                                                            eius inventore.</p>
                                                    </div>
                                                </div>
                                                <!-- Attachments -->
                                                <div class="row align-items-center mb-3">
                                                    <div class="col-auto">
                                                        <strong>Attachments:</strong>
                                                    </div>
                                                    <div class="col-auto text-end">
                                                        Image.jpg <i class="fa fa-download ms-2" aria-hidden="true"></i>
                                                    </div>
                                                </div>

                                                <!-- Editor -->
                                                <div class="mt-3">
                                                    <div id="editor-two">
                                                        <p>Hello World!</p>
                                                        <p>Some initial <strong>bold</strong> text</p>
                                                        <p><br></p>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Card Footer -->
                                            <div class="card-footer d-block ">
                                                <form class="align-items-center">
                                                    <div class="d-flex ">
                                                        <div class="input-group">
                                                            <input type="text" class="form-control" placeholder=""
                                                                aria-label="Message example input">
                                                        </div>
                                                        <button class="btn btn-info  mb-0 ms-2">
                                                            <i class="ni ni-send"></i>
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="chat-window-three" style="display: none;">
                                        <div class="">
                                            <!-- Card Header -->
                                            <div
                                                class="card-header p-0 position-relative mt-2 mx-3 z-index-2 bg-transparent">
                                                <div class="row">
                                                    <div class="col-12 d-flex justify-content-between">
                                                        <h6 class="opacity-5">Add Subject Here</h6>
                                                        <i class="fa fa-ellipsis-v" aria-hidden="true"></i>
                                                    </div>
                                                </div>
                                                <hr class="horizontal dark my-2" />
                                            </div>

                                            <!-- Card Body -->
                                            <div class="card-body overflow-auto">
                                                <!-- Message 1 -->
                                                <div class="row align-items-center mb-3">
                                                    <div class="col-auto">
                                                        <img src="{{ asset('portal/assets/img/team-2.jpg') }}"
                                                            class="avatar rounded-circle img-fluid" />
                                                    </div>
                                                    <div class="col d-flex flex-wrap gap-3">
                                                        <h6 class="mb-1">Julie Boyd</h6>
                                                        <p class="mb-0 opacity-5">Lorem ipsum is a dummy text and a
                                                        </p>
                                                    </div>
                                                    <div class="col-auto text-end">
                                                        <p class="mb-0 opacity-5">01-23-2023 09:06</p>
                                                    </div>
                                                </div>
                                                <hr class="horizontal dark my-2" />

                                                <!-- Message 2 -->
                                                <div class="row align-items-center mb-3">
                                                    <div class="col-auto">
                                                        <i class="fa fa-share text-large rotate-icon"
                                                            aria-hidden="true"></i>
                                                    </div>
                                                    <div class="col d-flex flex-wrap gap-3">
                                                        <h6 class="mb-1">You</h6>
                                                        <p class="mb-0 opacity-5 ">Lorem ipsum is a dummy text and a
                                                        </p>
                                                    </div>
                                                    <div class="col-auto text-end">
                                                        <p class="mb-0 opacity-5">01-23-2023 09:06</p>
                                                    </div>
                                                </div>
                                                <hr class="horizontal dark my-2" />

                                                <!-- Additional Content -->
                                                <div class="row mb-3">
                                                    <div class="col-auto">
                                                        <img src="{{ asset('portal/assets/img/team-2.jpg') }}"
                                                            class="avatar rounded-circle img-fluid" />
                                                    </div>
                                                    <div class="col-12">
                                                        <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit.
                                                            Eligendi id eveniet, quasi culpa natus a, odio, eaque
                                                            eius inventore.</p>
                                                        <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit.
                                                            Eligendi id eveniet, quasi culpa natus a, odio, eaque
                                                            eius inventore.</p>
                                                    </div>
                                                </div>
                                                <!-- Attachments -->
                                                <div class="row align-items-center mb-3">
                                                    <div class="col-auto">
                                                        <strong>Attachments:</strong>
                                                    </div>
                                                    <div class="col-auto text-end">
                                                        Image.jpg <i class="fa fa-download ms-2" aria-hidden="true"></i>
                                                    </div>
                                                </div>

                                                <!-- Editor -->
                                                <div class="mt-3">
                                                    <div id="editor-three">
                                                        <p>Hello World!</p>
                                                        <p>Some initial <strong>bold</strong> text</p>
                                                        <p><br></p>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Card Footer -->
                                            <div class="card-footer d-block ">
                                                <form class="align-items-center">
                                                    <div class="d-flex ">
                                                        <div class="input-group">
                                                            <input type="text" class="form-control" placeholder=""
                                                                aria-label="Message example input">
                                                        </div>
                                                        <button class="btn btn-info  mb-0 ms-2">
                                                            <i class="ni ni-send"></i>
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="chat-window-four" style="display: none;">
                                        <div class="">
                                            <!-- Card Header -->
                                            <div
                                                class="card-header p-0 position-relative mt-2 mx-3 z-index-2 bg-transparent">
                                                <div class="row">
                                                    <div class="col-12 d-flex justify-content-between">
                                                        <h6 class="opacity-5">Add Subject Here</h6>
                                                        <i class="fa fa-ellipsis-v" aria-hidden="true"></i>
                                                    </div>
                                                </div>
                                                <hr class="horizontal dark my-2" />
                                            </div>

                                            <!-- Card Body -->
                                            <div class="card-body overflow-auto">
                                                <!-- Message 1 -->
                                                <div class="row align-items-center mb-3">
                                                    <div class="col-auto">
                                                        <img src="{{ asset('portal/assets/img/team-2.jpg') }}"
                                                            class="avatar rounded-circle img-fluid" />
                                                    </div>
                                                    <div class="col d-flex flex-wrap gap-3">
                                                        <h6 class="mb-1">Julie Boyd</h6>
                                                        <p class="mb-0 opacity-5">Lorem ipsum is a dummy text and a
                                                        </p>
                                                    </div>
                                                    <div class="col-auto text-end">
                                                        <p class="mb-0 opacity-5">01-23-2023 09:06</p>
                                                    </div>
                                                </div>
                                                <hr class="horizontal dark my-2" />

                                                <!-- Message 2 -->
                                                <div class="row align-items-center mb-3">
                                                    <div class="col-auto">
                                                        <i class="fa fa-share text-large rotate-icon"
                                                            aria-hidden="true"></i>
                                                    </div>
                                                    <div class="col d-flex flex-wrap gap-3">
                                                        <h6 class="mb-1">You</h6>
                                                        <p class="mb-0 opacity-5 ">Lorem ipsum is a dummy text and a
                                                        </p>
                                                    </div>
                                                    <div class="col-auto text-end">
                                                        <p class="mb-0 opacity-5">01-23-2023 09:06</p>
                                                    </div>
                                                </div>
                                                <hr class="horizontal dark my-2" />

                                                <!-- Additional Content -->
                                                <div class="row mb-3">
                                                    <div class="col-auto">
                                                        <img src="{{ asset('portal/assets/img/team-2.jpg') }}"
                                                            class="avatar rounded-circle img-fluid" />
                                                    </div>
                                                    <div class="col-12">
                                                        <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit.
                                                            Eligendi id eveniet, quasi culpa natus a, odio, eaque
                                                            eius inventore.</p>
                                                        <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit.
                                                            Eligendi id eveniet, quasi culpa natus a, odio, eaque
                                                            eius inventore.</p>
                                                    </div>
                                                </div>
                                                <!-- Attachments -->
                                                <div class="row align-items-center mb-3">
                                                    <div class="col-auto">
                                                        <strong>Attachments:</strong>
                                                    </div>
                                                    <div class="col-auto text-end">
                                                        Image.jpg <i class="fa fa-download ms-2" aria-hidden="true"></i>
                                                    </div>
                                                </div>

                                                <!-- Editor -->
                                                <div class="mt-3">
                                                    <div id="editor-four">
                                                        <p>Hello World!</p>
                                                        <p>Some initial <strong>bold</strong> text</p>
                                                        <p><br></p>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Card Footer -->
                                            <div class="card-footer d-block ">
                                                <form class="align-items-center">
                                                    <div class="d-flex ">
                                                        <div class="input-group">
                                                            <input type="text" class="form-control" placeholder=""
                                                                aria-label="Message example input">
                                                        </div>
                                                        <button class="btn btn-info  mb-0 ms-2">
                                                            <i class="ni ni-send"></i>
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <!-- 2nd tab -->
                    <div class="tab-pane fade  " id="v-pills-Vaccine" role="tabpanel"
                        aria-labelledby="v-pills-Vaccine-tab">
                        <div class="card mt-3 card-body   " style="background-color: #FCFCFC;">
                            <div class="row mt-1 mx-1 ">
                                <div class="col-md-12 col-sm-12 col-lg-4 p-0 border-radius-lg"
                                    style="border: 1px solid #cbcbcb;">
                                    <div class="  overflow-auto overflow-x-hidden mb-5 mb-lg-0">
                                        <div class="card-header p-3">

                                            <div class="input-group">
                                                <span class="input-group-text text-body"><i class="fas fa-search"
                                                        aria-hidden="true"></i></span>
                                                <input type="text" class="form-control" placeholder="...">
                                            </div>
                                        </div>
                                        <div class="card-body p-3" id="contacts">
                                            <a href="javascript:;" onclick="switchPropertyDocument()" id="contact1"
                                                class="contact d-block p-2">
                                                <p class="d-flex justify-content-end text-end">11:11</p>
                                                <div class="d-flex p-3 col-md-12  mt-n4">
                                                    <img alt="Image" src="{{ asset('portal/assets/img/team-2.jpg') }}"
                                                        class="avatar  rounded-circle shadow">
                                                    <div class="ms-3">
                                                        <div class="justify-content-between align-items-center">
                                                            <h6 class=" mb-0">Dr. Dennis Sanders </h6>
                                                            <p class=" mb-0 text-sm text-info">Family Doctor</p>
                                                        </div>
                                                    </div>
                                                </div>

                                            </a>
                                            <a href="javascript:;" onclick="switchPropertyDocument()" id="contact2"
                                                class=" contact d-block p-2  ">
                                                <p class="d-flex justify-content-end text-end">11:11</p>
                                                <div class="d-flex p-3  col-md-12 mt-n4">
                                                    <img alt="Image" src="{{ asset('portal/assets/img/team-2.jpg') }}"
                                                        class="avatar  rounded-circle shadow">
                                                    <div class="ms-3">
                                                        <div class="justify-content-between align-items-center">
                                                            <h6 class=" mb-0">Dr. Dennis Sanders </h6>
                                                            <p class=" mb-0 text-sm text-info">Family Doctor</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                            <a href="javascript:;" onclick="switchPropertyDocument()" id="contact3"
                                                class="contact d-block p-2  ">
                                                <p class="d-flex justify-content-end text-end">11:11</p>
                                                <div class="d-flex p-3 col-md-12  mt-n4">
                                                    <img alt="Image" src="{{ asset('portal/assets/img/team-2.jpg') }}"
                                                        class="avatar  rounded-circle shadow">
                                                    <div class="ms-3">
                                                        <div class="justify-content-between align-items-center">
                                                            <h6 class=" mb-0">Dr. Dennis Sanders </h6>
                                                            <p class=" mb-0 text-sm text-info">Family Doctor</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                            <a href="javascript:;" onclick="switchPropertyDocument()" id="contact4"
                                                class=" contact d-block p-2  ">
                                                <p class="d-flex justify-content-end text-end">11:11</p>
                                                <div class="d-flex p-3  col-md-12 mt-n4">
                                                    <img alt="Image" src="{{ asset('portal/assets/img/team-2.jpg') }}"
                                                        class="avatar  rounded-circle shadow">
                                                    <div class="ms-3">
                                                        <div class="justify-content-between align-items-center">
                                                            <h6 class=" mb-0">Dr. Dennis Sanders </h6>
                                                            <p class=" mb-0 text-sm text-info">Family Doctor</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>

                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12 col-sm-12 col-lg-8 border-radius-lg" id="chat-window">
                                    <div id="chat-window-one" style="display: block;">
                                        <div class="card-header p-0 position-relative mt-2 mx-3 z-index-2 bg-transparent">
                                            <div class="col-md-12 d-flex justify-content-between col-lg-12">
                                                <div class="d-flex">
                                                    <div><img src="{{ asset('portal/assets/img/team-2.jpg') }}"
                                                            class="avatar rounded-circle" /></div>

                                                    <div>
                                                        <h6 class="mb-0 ms-2">Dr. Dennis Sanders</h6>
                                                        <p class="opacity-9 ms-1 ">Active 3min ago</p>
                                                    </div>
                                                </div>
                                                <p class="opacity-5  my-2 ms-3 ">...</p>
                                            </div>

                                        </div>
                                        <div class="card-body overflow-auto overflow-x-hidden">
                                            <!-- <small class="text-sm text-center">1 WEEK AGO</small> -->
                                            <div class="col-4">
                                                <div class="border-radius-lg p-3" style="background-color: #F2F2F2;">
                                                    <small>Hi Mrs Boluwatife, Please send the images as discussed on
                                                        your last visit</small>
                                                </div>
                                                <p><small class="text-sm float-end">DOC 28 min ago</small></p>
                                            </div>
                                            <div class="col-md-12 d-flex justify-content-end">
                                                <div>
                                                    <div class="border-radius-lg p-3" style="background-color: #F2F2F2;">
                                                        <small>Hi Mrs Boluwatife, Please send the images as
                                                            discussed on
                                                            your last visit</small>
                                                    </div>
                                                    <p><small class="text-sm float-start">DOC 28 min ago</small></p>
                                                    <img src="{{ asset('portal/assets/img/avatar-1.png') }}"
                                                        class="rounded-circle float-end w-5" />
                                                </div>

                                            </div>
                                            <div class="col-md-12 d-flex justify-content-end mt-3">
                                                <div class="d-flex gap-2">
                                                    <img src="{{ asset('portal/assets/img/avatar-1.png') }}" />
                                                    <img src="{{ asset('portal/assets/img/avatar-2.png') }}" /> <img
                                                        src="{{ asset('portal/assets/img/avatar-1.png') }}" />
                                                </div>


                                            </div>


                                        </div>
                                        <div class="card-footer d-block ">
                                            <form class="align-items-center">
                                                <div class="d-flex">
                                                    <div class="input-group">
                                                        <input type="text" class="form-control" placeholder=""
                                                            aria-label="Message example input">
                                                    </div>
                                                    <button class="btn btn-info rounded-circle mb-0 ms-2">
                                                        <i class="ni ni-send"></i>
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    <div id="chat-window-two" style="display: none;">
                                        <div class="card-header p-0 position-relative mt-2 mx-3 z-index-2 bg-transparent">
                                            <div class="row">
                                                <div class="col-md-12 d-flex justify-content-between col-lg-12">
                                                    <h6 class="opacity-5">Add Subject Here</h6>
                                                    <i class="fa fa-ellipsis-v" aria-hidden="true"></i>
                                                </div>
                                                <hr class="horizontal dark my-2" />
                                            </div>

                                        </div>
                                        <div class="card-body overflow-auto overflow-x-hidden">
                                            <div class="row">
                                                <div class="col-md-12 d-flex justify-content-between col-lg-12">
                                                    <div class="d-flex">
                                                        <div><img src="{{ asset('portal/assets/img/team-2.jpg') }}"
                                                                class="avatar rounded-circle" /></div>
                                                        <h6 class="my-2 ms-2">Julie Boyd</h6>
                                                        <p class="opacity-5  my-2 ms-3 ">Lorem ipsum is a dummy text
                                                            and a</p>
                                                    </div>
                                                    <p class="opacity-5  my-2 ms-3 ">01-23-2023 09:06</p>
                                                </div>
                                            </div>
                                            <hr class="horizontal dark my-2" />
                                            <div class="row">
                                                <div class="col-md-12 d-flex justify-content-between col-lg-12">
                                                    <div class="d-flex">
                                                        <div><i class="fa fa-share text-large rotate-icon"
                                                                aria-hidden="true"></i>
                                                        </div>
                                                        <h6 class="my-2 ms-2">You</h6>
                                                        <p class="opacity-5  my-2 ms-3 ">Lorem ipsum is a dummy text
                                                            and a</p>
                                                    </div>
                                                    <p class="opacity-5  my-2 ms-3 ">01-23-2023 09:06</p>
                                                </div>
                                            </div>
                                            <hr class="horizontal dark my-2" />
                                            <div class="row">
                                                <div class="col-md-12 d-flex justify-content-between col-lg-12">
                                                    <div class="d-flex">
                                                        <div><img src="{{ asset('portal/assets/img/team-2.jpg') }}"
                                                                class="avatar rounded-circle" /></div>
                                                        <h6 class="my-2 ms-2">Julie Boyd</h6>
                                                        <p class="opacity-5  my-2 ms-3 ">Lorem ipsum is a dummy text
                                                            and a</p>
                                                    </div>
                                                    <p class="opacity-5  my-2 ms-3 ">01-23-2023 09:06</p>
                                                </div>
                                                <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit.
                                                    Eligendi id eveniet, quasi culpa natus a, odio, eaque eius
                                                    inventore placeat officiis minus sit maiores dicta consectetur
                                                    porro deserunt itaque accusamus?</p>
                                                <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit.
                                                    Eligendi id eveniet, quasi culpa natus a, odio, eaque eius
                                                    inventore placeat officiis minus sit maiores dicta consectetur
                                                    porro deserunt itaque accusamus?</p>
                                                <div class="col-6 mb-3 d-flex justify-content-between ">
                                                    <div>Attachments</div>
                                                    <div>Image.jpg <i class="fa fa-download mx-2" aria-hidden="true"></i>
                                                    </div>
                                                </div>
                                                <div class="mt-3 ">
                                                    <div id="editor-five">
                                                        <p>Hello World!</p>
                                                        <p>Some initial <strong>bold</strong> text</p>
                                                        <p><br></p>
                                                    </div>
                                                </div>

                                            </div>

                                        </div>
                                        <div class="card-footer d-block ">
                                            <form class="align-items-center">
                                                <div class="d-flex">
                                                    <div class="input-group">
                                                        <input type="text" class="form-control" placeholder=""
                                                            aria-label="Message example input">
                                                    </div>
                                                    <button class="btn btn-info rounded-circle mb-0 ms-2">
                                                        <i class="ni ni-send"></i>
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    <div id="chat-window-three" style="display: none;">
                                        <div class="card-header p-0 position-relative mt-2 mx-3 z-index-2 bg-transparent">
                                            <div class="row">
                                                <div class="col-md-12 d-flex justify-content-between col-lg-12">
                                                    <h6 class="opacity-5">Add Subject Here</h6>
                                                    <i class="fa fa-ellipsis-v" aria-hidden="true"></i>
                                                </div>
                                                <hr class="horizontal dark my-2" />
                                            </div>

                                        </div>
                                        <div class="card-body overflow-auto overflow-x-hidden">
                                            <div class="row">
                                                <div class="col-md-12 d-flex justify-content-between col-lg-12">
                                                    <div class="d-flex">
                                                        <div><img src="{{ asset('portal/assets/img/team-2.jpg') }}"
                                                                class="avatar rounded-circle" /></div>
                                                        <h6 class="my-2 ms-2">Julie Boyd</h6>
                                                        <p class="opacity-5  my-2 ms-3 ">Lorem ipsum is a dummy text
                                                            and a</p>
                                                    </div>
                                                    <p class="opacity-5  my-2 ms-3 ">01-23-2023 09:06</p>
                                                </div>
                                            </div>
                                            <hr class="horizontal dark my-2" />
                                            <div class="row">
                                                <div class="col-md-12 d-flex justify-content-between col-lg-12">
                                                    <div class="d-flex">
                                                        <div><i class="fa fa-share text-large rotate-icon"
                                                                aria-hidden="true"></i>
                                                        </div>
                                                        <h6 class="my-2 ms-2">You</h6>
                                                        <p class="opacity-5  my-2 ms-3 ">Lorem ipsum is a dummy text
                                                            and a</p>
                                                    </div>
                                                    <p class="opacity-5  my-2 ms-3 ">01-23-2023 09:06</p>
                                                </div>
                                            </div>
                                            <hr class="horizontal dark my-2" />
                                            <div class="row">
                                                <div class="col-md-12 d-flex justify-content-between col-lg-12">
                                                    <div class="d-flex">
                                                        <div><img src="{{ asset('portal/assets/img/team-2.jpg') }}"
                                                                class="avatar rounded-circle" /></div>
                                                        <h6 class="my-2 ms-2">Julie Boyd</h6>
                                                        <p class="opacity-5  my-2 ms-3 ">Lorem ipsum is a dummy text
                                                            and a</p>
                                                    </div>
                                                    <p class="opacity-5  my-2 ms-3 ">01-23-2023 09:06</p>
                                                </div>
                                                <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit.
                                                    Eligendi id eveniet, quasi culpa natus a, odio, eaque eius
                                                    inventore placeat officiis minus sit maiores dicta consectetur
                                                    porro deserunt itaque accusamus?</p>
                                                <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit.
                                                    Eligendi id eveniet, quasi culpa natus a, odio, eaque eius
                                                    inventore placeat officiis minus sit maiores dicta consectetur
                                                    porro deserunt itaque accusamus?</p>
                                                <div class="col-6 mb-3 d-flex justify-content-between ">
                                                    <div>Attachments</div>
                                                    <div>Image.jpg <i class="fa fa-download mx-2" aria-hidden="true"></i>
                                                    </div>
                                                </div>
                                                <div class="mt-3 ">
                                                    <div id="editor-six">
                                                        <p>Hello World!</p>
                                                        <p>Some initial <strong>bold</strong> text</p>
                                                        <p><br></p>
                                                    </div>
                                                </div>

                                            </div>

                                        </div>
                                        <div class="card-footer d-block ">
                                            <form class="align-items-center">
                                                <div class="d-flex">
                                                    <div class="input-group">
                                                        <input type="text" class="form-control" placeholder=""
                                                            aria-label="Message example input">
                                                    </div>
                                                    <button class="btn btn-info rounded-circle mb-0 ms-2">
                                                        <i class="ni ni-send"></i>
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    <div id="chat-window-four" style="display: none;">
                                        <div class="card-header p-0 position-relative mt-2 mx-3 z-index-2 bg-transparent">
                                            <div class="row">
                                                <div class="col-md-12 d-flex justify-content-between col-lg-12">
                                                    <h6 class="opacity-5">Add Subject Here</h6>
                                                    <i class="fa fa-ellipsis-v" aria-hidden="true"></i>
                                                </div>
                                                <hr class="horizontal dark my-2" />
                                            </div>

                                        </div>
                                        <div class="card-body overflow-auto overflow-x-hidden">
                                            <div class="row">
                                                <div class="col-md-12 d-flex justify-content-between col-lg-12">
                                                    <div class="d-flex">
                                                        <div><img src="{{ asset('portal/assets/img/team-2.jpg') }}"
                                                                class="avatar rounded-circle" /></div>
                                                        <h6 class="my-2 ms-2">Julie Boyd</h6>
                                                        <p class="opacity-5  my-2 ms-3 ">Lorem ipsum is a dummy text
                                                            and a</p>
                                                    </div>
                                                    <p class="opacity-5  my-2 ms-3 ">01-23-2023 09:06</p>
                                                </div>
                                            </div>
                                            <hr class="horizontal dark my-2" />
                                            <div class="row">
                                                <div class="col-md-12 d-flex justify-content-between col-lg-12">
                                                    <div class="d-flex">
                                                        <div><i class="fa fa-share text-large rotate-icon"
                                                                aria-hidden="true"></i>
                                                        </div>
                                                        <h6 class="my-2 ms-2">You</h6>
                                                        <p class="opacity-5  my-2 ms-3 ">Lorem ipsum is a dummy text
                                                            and a</p>
                                                    </div>
                                                    <p class="opacity-5  my-2 ms-3 ">01-23-2023 09:06</p>
                                                </div>
                                            </div>
                                            <hr class="horizontal dark my-2" />
                                            <div class="row">
                                                <div class="col-md-12 d-flex justify-content-between col-lg-12">
                                                    <div class="d-flex">
                                                        <div><img src="{{ asset('portal/assets/img/team-2.jpg') }}"
                                                                class="avatar rounded-circle" /></div>
                                                        <h6 class="my-2 ms-2">Julie Boyd</h6>
                                                        <p class="opacity-5  my-2 ms-3 ">Lorem ipsum is a dummy text
                                                            and a</p>
                                                    </div>
                                                    <p class="opacity-5  my-2 ms-3 ">01-23-2023 09:06</p>
                                                </div>
                                                <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit.
                                                    Eligendi id eveniet, quasi culpa natus a, odio, eaque eius
                                                    inventore placeat officiis minus sit maiores dicta consectetur
                                                    porro deserunt itaque accusamus?</p>
                                                <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit.
                                                    Eligendi id eveniet, quasi culpa natus a, odio, eaque eius
                                                    inventore placeat officiis minus sit maiores dicta consectetur
                                                    porro deserunt itaque accusamus?</p>
                                                <div class="col-6 mb-3 d-flex justify-content-between ">
                                                    <div>Attachments</div>
                                                    <div>Image.jpg <i class="fa fa-download mx-2" aria-hidden="true"></i>
                                                    </div>
                                                </div>
                                                <div class="mt-3 ">
                                                    <div id="editor-seven">
                                                        <p>Hello World!</p>
                                                        <p>Some initial <strong>bold</strong> text</p>
                                                        <p><br></p>
                                                    </div>
                                                </div>

                                            </div>

                                        </div>
                                        <div class="card-footer d-block ">
                                            <form class="align-items-center">
                                                <div class="d-flex">
                                                    <div class="input-group">
                                                        <input type="text" class="form-control" placeholder=""
                                                            aria-label="Message example input">
                                                    </div>
                                                    <button class="btn btn-info rounded-circle mb-0 ms-2">
                                                        <i class="ni ni-send"></i>
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>


            </div>
        </div>


    </div>
@endsection
@section('script')
    <script>
        // Ensure Bootstrap dropdown behaviors work properly
        document.addEventListener("DOMContentLoaded", function() {
            // Enable Bootstrap 5 dropdown functionality
            const dropdownSubmenus = document.querySelectorAll(".dropdown-submenu");

            dropdownSubmenus.forEach((submenu) => {
                submenu.addEventListener("mouseenter", function() {
                    const dropdownMenu = this.querySelector(".dropdown-menu");
                    if (dropdownMenu) {
                        dropdownMenu.style.display = "block";
                    }
                });

                submenu.addEventListener("mouseleave", function() {
                    const dropdownMenu = this.querySelector(".dropdown-menu");
                    if (dropdownMenu) {
                        dropdownMenu.style.display = "none";
                    }
                });
            });
        });


        function setActive(element) {
            // Remove 'active' class from all sibling elements
            const siblings = document.querySelectorAll(".row .col-1");
            siblings.forEach((sibling) => sibling.classList.remove("active"));

            // Add 'active' class to the clicked element
            element.classList.add("active");
        }


        if (document.getElementById('editor-three')) {
            var quill = new Quill('#editor-three', {
                theme: 'snow' // Specify theme in configuration
            });
        }

        if (document.getElementById('editor-one')) {
            var quill = new Quill('#editor-one', {
                theme: 'snow' // Specify theme in configuration
            });
        }

        if (document.getElementById('editor-two')) {
            var quill = new Quill('#editor-two', {
                theme: 'snow' // Specify theme in configuration
            });
        }

        if (document.getElementById('editor-four')) {
            var quill = new Quill('#editor-four', {
                theme: 'snow' // Specify theme in configuration
            });
        }

        if (document.getElementById('editor-five')) {
            var quill = new Quill('#editor-five', {
                theme: 'snow' // Specify theme in configuration
            });
        }

        document.querySelector(".rotate-icon").addEventListener("click", function() {
            this.classList.toggle("rotated");
        });

        const contacts = document.querySelectorAll('.contact');

        function selectContact(contactId) {
            // Reset all borders
            contacts.forEach(contact => {
                contact.style.border = 'none';
            });

            // Apply border to the selected contact
            if (contactId === 'contact1') {
                document.getElementById('contact1').style.background = '#EEEEEE';
                document.getElementById('contact1').style.borderRadius = '10px';
                document.getElementById('chat-window-one').style.display = 'block';
                document.getElementById('chat-window-two').style.display = 'none';
                document.getElementById('chat-window-three').style.display = 'none';
                document.getElementById('chat-window-four').style.display = 'none';
            } else if (contactId === 'contact2') {
                document.getElementById('contact2').style.background = '#EEEEEE';
                document.getElementById('contact2').style.borderRadius = '10px';
                // Update chat window content for Jane Doe
                document.getElementById('chat-window-two').style.display = 'block';
                document.getElementById('chat-window-one').style.display = 'none';
                document.getElementById('chat-window-three').style.display = 'none';
                document.getElementById('chat-window-four').style.display = 'none';
            } else if (contactId === 'contact3') {
                document.getElementById('contact3').style.background = '#EEEEEE';
                document.getElementById('contact3').style.borderRadius = '10px';
                // Update chat window content for Mila Skylar
                document.getElementById('chat-window-three').style.display = 'block';
                document.getElementById('chat-window-two').style.display = 'none';
                document.getElementById('chat-window-one').style.display = 'none';
                document.getElementById('chat-window-four').style.display = 'none';
            } else if (contactId === 'contact4') {
                document.getElementById('contact4').style.background = '#EEEEEE';
                document.getElementById('contact4').style.borderRadius = '10px';
                // Update chat window content for Sofia Scarlett
                document.getElementById('chat-window-four').style.display = 'block';
                document.getElementById('chat-window-two').style.display = 'none';
                document.getElementById('chat-window-three').style.display = 'none';
                document.getElementById('chat-window-one').style.display = 'none';
            }
        }

        // Add click event listeners to each contact
        contacts.forEach(contact => {
            contact.addEventListener('click', () => selectContact(contact.id));
        });

        function switchPropertyDocument() {
            if (document.getElementById('Diveight').style.display == 'none') {
                document.getElementById('Diveight').style.display = 'block';
                document.getElementById('Divnine').style.display = 'none';
                document.getElementById('Divten').style.display = 'none';
                document.getElementById('Diveleven').style.display = 'none';

            } else if (document.getElementById('Divnine').style.display == 'none') {
                document.getElementById('Diveight').style.display = 'none';
                document.getElementById('Divnine').style.display = 'block';
                document.getElementById('Divten').style.display = 'none';
                document.getElementById('Diveleven').style.display = 'none';

            } else if (document.getElementById('Divten').style.display == 'none') {
                document.getElementById('Diveight').style.display = 'none';
                document.getElementById('Divnine').style.display = 'none';
                document.getElementById('Divten').style.display = 'block';
                document.getElementById('Diveleven').style.display = 'none';

            } else if (document.getElementById('Diveleven').style.display == 'none') {
                document.getElementById('Diveight').style.display = 'none';
                document.getElementById('Divnine').style.display = 'none';
                document.getElementById('Divten').style.display = 'none';
                document.getElementById('Diveleven').style.display = 'block';

            }

        }

        $(".checkbox-dropdown").click(function() {
            $(this).toggleClass("is-active");
        });

        $(".checkbox-dropdown ul").click(function(e) {
            e.stopPropagation();
        });

        // Get the select element and the extra fields div
        const selectProgram = document.getElementById('choices-program');
        const extraFields = document.getElementById('extra-fields');

        // Add event listener to the select element
        selectProgram.addEventListener('change', function() {
            const selectedValue = selectProgram.value;

            // Check if the selected value should show the extra fields
            if (selectedValue === 'type 1' || selectedValue === 'type 2' || selectedValue === 'type 3' ||
                selectedValue === 'type 4') {
                extraFields.classList.remove('hidden'); // Show the fields
            } else {
                extraFields.classList.add('hidden'); // Hide the fields
            }
        });

        $(".checkbox-dropdown").click(function() {
            $(this).toggleClass("is-active");
        });

        $(".checkbox-dropdown ul").click(function(e) {
            e.stopPropagation();
        });

        document.addEventListener('DOMContentLoaded', function() {
            const dropdownInput = document.getElementById('dropdownInput');
            const dropdownMenu = document.getElementById('dropdownMenu');
            const selectAllCheckbox = document.getElementById('selectAll');
            const houseCheckboxes = document.querySelectorAll('.house-checkbox');
            const selectedHousesElement = document.getElementById('selectedHouses');

            // Toggle dropdown menu when input is clicked
            dropdownInput.addEventListener('click', function() {
                dropdownMenu.classList.toggle('show');
            });

            // Function to update the selected houses display
            function updateSelectedHouses() {
                const selectedHouses = [];
                houseCheckboxes.forEach((checkbox) => {
                    if (checkbox.checked) {
                        selectedHouses.push(checkbox.value);
                    }
                });
                selectedHousesElement.textContent = selectedHouses.join(', ');
                dropdownInput.value = selectedHouses.length > 0 ? selectedHouses.join(', ') : 'Select Houses';
            }

            // Handle "Select All" functionality
            selectAllCheckbox.addEventListener('change', function() {
                const isChecked = this.checked;
                houseCheckboxes.forEach((checkbox) => {
                    checkbox.checked = isChecked;
                });
                updateSelectedHouses();
            });

            // Handle individual house checkbox changes
            houseCheckboxes.forEach((checkbox) => {
                checkbox.addEventListener('change', function() {
                    // If any checkbox is unchecked, uncheck "Select All"
                    if (!this.checked) {
                        selectAllCheckbox.checked = false;
                    }

                    // If all checkboxes are checked, check "Select All"
                    if (Array.from(houseCheckboxes).every(checkbox => checkbox.checked)) {
                        selectAllCheckbox.checked = true;
                    }

                    updateSelectedHouses();
                });
            });

            // Initial update for selected houses
            updateSelectedHouses();

            // Close dropdown when clicking outside of it
            document.addEventListener('click', function(event) {
                if (!dropdownMenu.contains(event.target) && !dropdownInput.contains(event.target)) {
                    dropdownMenu.classList.remove('show');
                }
            });
        });
    </script>
@endsection
