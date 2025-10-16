@extends('admin.layouts.master')
@section('style')
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Sharp:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />

    <style>
        .choices__inner {
            border: 1px solid #d2d6da;
        }

        .choices__input {
            background-image: none !important;
        }

        .nav-link {
            color: inherit;
        }

        .nav-tabs .nav-link.active {
            border-bottom: 4px solid #26B86E;
            background: inherit;
        }

        .nav-tabs .nav-link {
            border: none;
        }
    </style>
@endsection
@section('content')
    <div class="container-fluid py-2" style="overflow: hidden;">
        <div class="">
            <div class="d-flex justify-content-between">
                <div class="col-lg-5 mb-0">
                    <h6 class="mb-0">{{ $client->first_name ?? '' }} {{ $client->last_name ?? '' }}</h6>
                    <div class="d-flex">
                        <p class="font-weight-bolder text-xs">Clients</p>
                        {{-- <ul class="d-flex justify-content-between"><li class="mx-1 text-xs">Profile</li> <li class=" mx-4 text-xs">General Information</li></ul> --}}
                        <ul class="d-flex ">
                            <li class="mx-1 text-xs">List</li>
                            <li class="mx-3 text-xs">{{ $client->first_name ?? '' }} {{ $client->last_name ?? '' }}</li>
                            <li class="mx-3 text-xs tabs_text">profile</li>
                        </ul>
                    </div>
                </div>
                <div>
                    <a href="{{route('admin.client.client-login',encrypt($client->id))}}" type="button" class="btn btn-primary btn-sm">login as a client</a>
                    <a href="{{url('admin/client/case-details',encrypt($client->id))}}" type="button" class="btn btn-primary btn-sm">client info</a>
                </div>

            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="row  ">
                        <div class="col-lg-12">
                            <div>
                                <!-- Nav tabs -->
                                @php
                                if (request()->query('step')) {
                                    $step =    request()->query('step');
                                }else {
                                    $step = 1;
                                }

                                @endphp
                                <ul class="nav nav-tabs bg-light ">
                                    <li class="nav-item">
                                        <a class="nav-link  @if ($step== 1)active @endif" data-text="profile" data-bs-toggle="tab"
                                            href="#profilesummary">Profile Summary</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link @if ($step == 2)active @endif" data-text="cases" data-bs-toggle="tab" href="#cases">Cases</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link @if ($step == '3a') active @elseif ($step =='3b') active @endif" data-text="document manager" data-bs-toggle="tab"
                                            href="#documentnanager">Vault</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link @if ($step == 4) active @endif" data-text="subscription" data-bs-toggle="tab"
                                            href="#subscription">Subscription</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link @if ($step == 5) active @endif" data-text="account" data-bs-toggle="tab"
                                            href="#account">Account</a>
                                    </li>
                                </ul>

                                <!-- Tab panes -->
                                <div class="tab-content">
                                    <!-- profile summary -->
                                    <div class="tab-pane container @if ($step == 1)active @endif" id="profilesummary">
                                        <div class="row mt-3 mb-3">
                                            <div class="col-md-3 col-sm-6">
                                                <div class="card">
                                                    <div class="card-header userprofile"></div>
                                                    <div class="card-body profilebody2">
                                                        <div class="text-center pt-4">{{ $client->first_name }}
                                                            {{ $client->last_name ?? '' }}</div>
                                                        <div class="text-center pt-1 text-info">{{ $client->email }}</div>
                                                    </div>
                                                    <div class="card-footer px-2">
                                                        <div class="d-flex text-center">
                                                            <p class="text-xs" style="padding-right:20px"><i class="fa fa-volume-control-phone" style="padding-right: 9px"></i>{{ $client->contact }}
                                                            </p>
                                                            <p class="text-xs"><i class="fa fa-user" style="padding-right:4px"></i>{{ $client->created_at->format('d-m-Y') }}
                                                            </p>
                                                        </div>
                                                        <div>
                                                            <p class="text-sm"><i class="fa fa-map-marker text-primary" style="padding-right: 9px"></i>{{ $client->address }}
                                                            </p>
                                                        </div>
                                                        <div class="d-flex justify-content-end">
                                                            <a href="javascript:;" class="">
                                                                <i class="material-icons text-secondary position-relative text-lg pe-3" onclick="editClient(this)" data-edit="{{ $client }}">edit</i>
                                                              </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            {{-- <div class="col-md-3 col-sm-6">
                                                <div class="card">
                                                    <div class="card-header userprofile"></div>
                                                    <div class="card-body profilebody">
                                                        <div class="text-center pt-4">Johan Deo</div>
                                                        <div class="text-center pt-1 text-info">johandeo@gmail.com</div>
                                                    </div>
                                                    <div class="card-footer px-2">
                                                        <div class="d-flex text-center">
                                                            <p class="text-xs" style="padding-right:20px"><i
                                                                    class="fa fa-volume-control-phone"
                                                                    style="padding-right: 9px"></i>(123)3205454</p>
                                                            <p class="text-xs"><i class="fa fa-user"
                                                                    style="padding-right: 4px"></i>12/02/2023</p>
                                                        </div>
                                                        <div>
                                                            <p class="text-sm"><i class="fa fa-map-marker text-primary"
                                                                    style="padding-right: 9px"></i>112, golra mor street,
                                                                CA, Islamabad</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div> --}}
                                        </div>
                                    </div>
                                    <!-- cases -->
                                    <div class="tab-pane container   @if ($step == 2)active @endif" id="cases">
                                        <div class="row mt-3 mb-2">
                                            <div class="col-lg-3 ">

                                                <div class="card " style="background-color: #F5F5F5 ;">
                                                    <div class="text-center px-5 py-4  cursor-pointer"
                                                        data-bs-toggle="modal" data-bs-target="#caseModal">
                                                        <span
                                                            class="material-symbols-outlined rounded-circle font-weight-bolder mb-3 p-3"
                                                            style="background-color: #cdcdcd29;color: #01A6FF!important;">
                                                            add_circle
                                                        </span>


                                                        <p class="font-weight-bold text-xs mt-2 " style="color: #01A6FF;">
                                                            Create New Case</p>
                                                    </div>
                                                </div>

                                            </div>
                                            @foreach ($clientCase as $index => $case)
                                                @php
                                                    $color = $caseColor[$index % count($caseColor)];
                                                @endphp
                                                <div class="col-lg-3 mb-3">
                                                    {{-- <a href="{{ route('admin.client.casedetail', encrypt($case->id)) }}"> --}}
                                                    <a href="{{ url('admin/kanban-details/'.$case->id.'/1') }}">
                                                        <div class="card" style="background-color: {{ $color['card_bg_color'] }};">
                                                            <div class="text-center px-5 py-3">

                                                                <span class="material-symbols-rounded rounded-circle font-weight-bolder mb-2 p-3" style="background-color: {{ $color['circle_bg_color'] }};color: {{ $color['text_color'] }}!important;">
                                                                    {{ $color['google_icon'] }}
                                                                </span>

                                                                <p class="font-weight-bold text-xs" style="color: {{ $color['text_color'] }};">
                                                                    {{ $case->case_name }}</p>
                                                                <p class=" text-xs" style="color: {{ $color['text_color'] }};">
                                                                    {{ $case->caseType->name??'' }}</p>
                                                            </div>
                                                        </div>
                                                    </a>

                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <!-- Document Manager!-->
                                    <div class="tab-pane @if ($step == '3a') active @elseif ($step =='3b') active @endif" id="documentnanager">

                                        <ul class="nav nav-tabs bg-light">
                                            <li class="nav-item">
                                                <a class="nav-link @if ($step == '3a')active @endif" data-bs-toggle="tab" href="#tab_default_1">Supporting Documents</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link @if ($step == '3b')active @endif" data-bs-toggle="tab" href="#tab_default_2">Deliverables</a>
                                            </li>
                                        </ul>

                                        <div class="tab-content px-3 my-3">
                                            <div class="tab-pane @if ($step == '3a')active @endif" id="tab_default_1">
                                                <div class="card p-3">
                                                    <div class="col-lg-12 d-flex justify-content-between">

                                                        <div class="col-lg-8">
                                                            @foreach ($clientDocuments as $document)
                                                                @if ($document->document_type == 1)
                                                                    <div class="d-flex  mt-2 "
                                                                        style="border: 1px solid #efefef;border-radius: 5px;">
                                                                        <a  href="{{ route('dropbox.force.download', basename($document->file)) }}"
                                                                             rel="tooltip"
                                                                            title="{{ $document->name }}">
                                                                            <div class="d-flex">
                                                                                <span
                                                                                    class="material-symbols-outlined font-weight-bolder flex-grow-1"
                                                                                    style="font-size: 35px;color: #00669E;">
                                                                                    description
                                                                                </span>
                                                                                <h6 class="my-2 mx-3 ">
                                                                                    {{ $document->name ?? '' }}.{{ $document->file_type ?? '' }}
                                                                                </h6>
                                                                            </div>
                                                                        </a>
                                                                        <p class="my-2 text-sm px-6">
                                                                            {{ $document->created_at->format('d-m-Y h:m A') }}
                                                                        </p>
                                                                        <p class="text-xs font-weight-normal mb-0">
                                                                        <div class="dropstart ms-auto pt-2">
                                                                            <a href="javascript:;" class="text-secondary"
                                                                                id="dropdownMarketingCard"
                                                                                data-bs-toggle="dropdown"
                                                                                aria-expanded="false">
                                                                                <i
                                                                                    class="material-icons text-xl">more_vert</i>
                                                                            </a>
                                                                            <ul class="dropdown-menu dropdown-menu-lg-start px-2 py-3"
                                                                                aria-labelledby="dropdownMarketingCard">
                                                                                <li>
                                                                                    <div
                                                                                        class="d-flex align-items-center py-1">
                                                                                        <div class="ms-2">
                                                                                            <a  href="{{ route('dropbox.force.download', basename($document->file)) }}"

                                                                                                rel="tooltip"
                                                                                                title="{{ $document->name }}">
                                                                                                <h6
                                                                                                    class="text-xs font-weight-normal my-auto">
                                                                                                    View
                                                                                                </h6>
                                                                                            </a>
                                                                                        </div>
                                                                                    </div>
                                                                                </li>
                                                                                <li>
                                                                                    <div
                                                                                        class="d-flex align-items-center py-1">
                                                                                        <div class="ms-2">
                                                                                            <h6
                                                                                                class="text-xs font-weight-normal my-auto">
                                                                                                <form
                                                                                                    class="d-inline-block"
                                                                                                    action="{{ route('client-document.destroy', $document->id) }}"
                                                                                                    method="POST">
                                                                                                    @csrf
                                                                                                    @method('DELETE')
                                                                                                    <button type="submit"
                                                                                                        class=" dropdown-item  show-alert-delete-box px-0 text-bold"
                                                                                                        id="delete">
                                                                                                        Delete
                                                                                                    </button>
                                                                                                </form>
                                                                                            </h6>
                                                                                        </div>
                                                                                    </div>
                                                                                </li>

                                                                            </ul>
                                                                        </div>
                                                                        </p>
                                                                    </div>
                                                                @endif
                                                            @endforeach
                                                        </div>
                                                        <div class="col-lg-4 px-1">
                                                            <!-- <div class="card bg-light align-items-center">
                                                  <img src="./assets/img/upload.png" class="img-fluid" style="width: 100px;">
                                                  <input type="file" placeholder="hidden">
                                                </div> -->
                                                            <form action="{{ route('client-document.store') }}"
                                                                method="POST" enctype="multipart/form-data">
                                                                @csrf
                                                                <input type="hidden" name="active_step" value="3a">
                                                                <input type="hidden" name="document_type"
                                                                    value="1">
                                                                <input type="hidden" name="client_id"
                                                                    value="{{ $client->id }}">
                                                                <input type="hidden" name="added_by"
                                                                    value="{{ Auth::id() }}">
                                                                <div class="card align-items-center py-2 "
                                                                    style="margin-left: 18px">

                                                                    <div id="profile-container">
                                                                        <img id="profileImage"
                                                                            src="{{ asset('backend/assets/img/UploadnewFile.png') }}" />

                                                                    </div>

                                                                    <input id="imageUpload" class="mt-2 ms-6 btn" type="file" name="file"
                                                                        required >
                                                                    <!-- <img src="./assets/img/kal-visuals-square.jpg" class="avatar"> -->
                                                                    <button type="submit" id="submitBtn"
                                                                        class="btn btn-ls mt-2   text-white"
                                                                        style="background-color: #00A6FF; text-transform: none; ">

                                                                        <span class=" ">Upload</span></button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane  @if ($step == '3b')active @endif" id="tab_default_2">
                                                <div class="card p-3">
                                                    <div class="col-lg-12 d-flex justify-content-between">

                                                        <div class="col-lg-7">
                                                            <div class="ms-auto my-auto mt-lg-0 mt-4">
                                                                <div class="ms-auto my-auto">
                                                                    <div class="dropdown d-inline">

                                                                        <select name=""  class="py-2 border-radius-md " id="caseid" data-type="filter"  onchange="ajaxCaseFilter(this)">
                                                                            <option  selected disabled> Filter By Case</option>
                                                                            @foreach ($clientCase as $case)
                                                                            <option value="{{$case->id  }}">{{ $case->case_name }}</option>
                                                                            @endforeach
                                                                        </select>

                                                                    </div>
                                                                    <div class="dropdown d-inline">
                                                                            <select style="width: 200px" class="py-2 border-radius-md mySelectFilter " id="tempId" name="selected_temp_id" onchange="ajaxCaseFilter(this)">

                                                                            </select>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                            <div id="filterTemplates">
                                                            @foreach ($clientDocuments as $document)
                                                                @if ($document->document_type == 3 && $document->is_signed == 1)
                                                                    <div class="d-flex  mt-2 "
                                                                        style="border: 1px solid #efefef;border-radius: 5px;">
                                                                        <a  href="{{ route('dropbox.force.download', basename($document->file)) }}"
                                                                           rel="tooltip"
                                                                            title="{{ $document->name }}">
                                                                            <div class="d-flex">
                                                                                <span
                                                                                    class="material-symbols-outlined font-weight-bolder flex-grow-1"
                                                                                    style="font-size: 35px;color: #00669E;">
                                                                                    description
                                                                                </span>
                                                                                <h6 class="my-2 mx-3 ">
                                                                                    {{ $document->name ?? '' }}.{{ $document->file_type ?? '' }}
                                                                                </h6>
                                                                            </div>
                                                                        </a>
                                                                        <p class="my-2 text-sm px-6">
                                                                            {{ $document->created_at->format('d-m-Y h:m A') }}
                                                                        </p>
                                                                        <p class="text-xs font-weight-normal mb-0">
                                                                        <div class="dropstart ms-auto pt-2">
                                                                            <a href="javascript:;" class="text-secondary"
                                                                                id="dropdownMarketingCard"
                                                                                data-bs-toggle="dropdown"
                                                                                aria-expanded="false">
                                                                                <i
                                                                                    class="material-icons text-xl">more_vert</i>
                                                                            </a>
                                                                            <ul class="dropdown-menu dropdown-menu-lg-start px-2 py-3"
                                                                                aria-labelledby="dropdownMarketingCard">
                                                                                <li>
                                                                                    <div
                                                                                        class="d-flex align-items-center py-1">
                                                                                        <div class="ms-2">
                                                                                            <a  href="{{ route('dropbox.force.download', basename($document->file)) }}"

                                                                                                rel="tooltip"
                                                                                                title="{{ $document->name }}">
                                                                                                <h6
                                                                                                    class="text-xs font-weight-normal my-auto">
                                                                                                    View
                                                                                                </h6>
                                                                                            </a>
                                                                                        </div>
                                                                                    </div>
                                                                                </li>
                                                                                <li>
                                                                                    <div
                                                                                        class="d-flex align-items-center py-1">
                                                                                        <div class="ms-2">
                                                                                            <h6
                                                                                                class="text-xs font-weight-normal my-auto">
                                                                                                <form
                                                                                                    class="d-inline-block"
                                                                                                    action="{{ route('client-document.destroy', $document->id) }}"
                                                                                                    method="POST">
                                                                                                    @csrf
                                                                                                    @method('DELETE')
                                                                                                    <button type="submit"
                                                                                                        class=" dropdown-item  show-alert-delete-box px-0 text-bold"
                                                                                                        id="delete">
                                                                                                        Delete
                                                                                                    </button>
                                                                                                </form>
                                                                                            </h6>
                                                                                        </div>
                                                                                    </div>
                                                                                </li>

                                                                            </ul>
                                                                        </div>
                                                                        </p>
                                                                    </div>
                                                                @endif
                                                            @endforeach
                                                        </div>
                                                        </div>
                                                        <div class="col-lg-5 px-1">

                                                             <form action="{{ route('replace.document.store') }}"
                                                                method="POST" enctype="multipart/form-data">
                                                                @csrf
                                                                <input type="hidden" name="document_type" value="3">
                                                                <input type="hidden" name="client_id" value="{{ $client->id ?? '' }}">
                                                                <input type="hidden" name="added_by" value="{{ Auth::id() }}">
                                                                <input type="hidden" name="is_signed" value="1">
                                                                <input type="hidden" name="status" value="completed">
                                                                 <input type="hidden" name="active_step" value="3b">

                                                                <div class="card  py-2 "
                                                                    style="margin-left: 18px">
                                                                    <div class="row mb-2 px-2">
                                                                        <h6 class="my-0 text-xs">Case<sup class="text-primary "></sup></h6>
                                                                        <div class="input-group input-group-outline">

                                                                            <select class="form-control case_id" data-type="add"   name="case_id" required>
                                                                                <option value="" selected disabled>Select Case</option>
                                                                                @foreach ($clientCase as $case)
                                                                                <option value="{{$case->id  }}">{{ $case->case_name }}</option>
                                                                                @endforeach
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mb-2 px-2">
                                                                        <h6 class="my-0 text-xs">Template<sup class="text-primary">Note: Only templates that exist in the approved stage of selected case are shown here.</sup></h6>
                                                                        <div class="input-group input-group-outline">

                                                                            <select class="form-control mySelect"  name="id" required>

                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                <div class="align-items-center justify-content-center row">
                                                                    <div class="row mb-2 px-2">
                                                                    <h6 class="my-0 text-xs">Sign Document<sup class="text-danger ">*(only pdf accepted)</sup> </h6>
                                                                    <input id="DeliverablesUpload" class="mt-2 ms-6 btn" type="file"
                                                                        name="file" required="" capture accept=".pdf">
                                                                    </div>
                                                                    <div class="row mb-2 px-2 ms-4">
                                                                    <button type="submit"
                                                                        class="btn btn-ls mt-2 px-3  w-50  text-white"
                                                                        style="background-color: #00A6FF; text-transform: none; ">

                                                                       Upload</button>
                                                                    </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane  @if ($step == 4)active @endif" id="subscription">

                                        <div class=" mt-3">
                                            <div class="card">
                                                <div class="row">
                                                    <div class="col-md-8 col-sm-12 px-5 py-2  ">
                                                        <p>Subscription Plans</p>
                                                        <div class="row  ">
                                                            <div class="col-lg-12">

                                                                <div class="table-responsive">
                                                                    <table class="table align-items-center mb-0">
                                                                        <thead>
                                                                            <tr>
                                                                                <th class=" text-xs font-weight-bolder px-2"
                                                                                    style="text-transform: none;">Plan Name</th>
                                                                                <th class=" text-xs font-weight-bolder px-2"
                                                                                    style="text-transform: none;">Payment Type</th>
                                                                                <th class="text-xs font-weight-bolder px-2"
                                                                                    style="text-transform: none;">Total Package Price</th>
                                                                            </tr>
                                                                        </thead>
                                                                        @php
                                                                            if($client->Plan->id == '3' || $client->Plan->id == '5'){

                                                                                $monthly_price='$'.$client->Plan->amount / 6;
                                                                            }elseif($client->Plan->id == '4' || $client->Plan->id == '6'){
                                                                                $monthly_price='$'.$client->Plan->amount / 12;
                                                                            }else{
                                                                                $monthly_price="";
                                                                            }
                                                                        @endphp
                                                                        <tbody>
                                                                            <tr>
                                                                                <td class="  text-xs"><h4>{{ $client->Plan->name ?? '' }}</h4></td>
                                                                                <td class="text-xs">
                                                                                    {{ ucwords($client->Subscription->payment_type ?? $client->Plan->plan_type) }}
                                                                                </td>
                                                                                {{-- <td class="  text-xs">{{ucwords($client->Plan->plan_type ?? '')}} <strong class="text-danger fs-5 fw-bold ps-2">{{$monthly_price ?? '' }} /month</strong></td> --}}
                                                                                <td class="text-xs "><h2 class="text-primary">${{$client->Plan->amount ?? '0'}}</h2></td>
                                                                            </tr>

                                                                        </tbody>
                                                                    </table>
                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>
                                                    {{-- <div class="col-md-4 col-sm-12 px-5 py-2  ">
                                                        <div class="d-flex">
                                                            <p>Subscription Plans</p>

                                                        </div>
                                                        <p class="fw-bold">{{ $client->Plan->name ?? '' }}</p>
                                                    </div> --}}
                                                    {{-- <div class="col-md-4 col-sm-12 ">
                                                        <h2 style="color:#00dd97;line-height: 88px;">${{$client->Plan->amount ?? '0'}}
                                                            <sub class="text-xs " style="color: #b7b7b7">/{{ucwords($client->Plan->plan_type ?? '')}}</sub>
                                                        </h2>
                                                    </div> --}}
                                                    <div class="col-md-4 col-sm-12  ">
                                                        <div style="float:left;">
                                                            <p class=""> <strong
                                                                    class="text-danger"></strong></p>
                                                            <button class="badge border-none badge-success "
                                                                style="border:none;margin-left: 127px; ">Active</button>
                                                        </div>
                                                        <span style="float:left"><img class=""
                                                                src="{{ asset('backend/assets/img/Card Illustration.png') }}"
                                                                style="    width: 87px;margin-top: -40px;"
                                                                alt=""></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @php
                                            $getSubscription=App\Models\Subscription::where('user_id',$client->id)->with('Installment')->first();

                                            // dd($getSubscription);
                                            $check_estate_guard_subscription = App\Models\EstateGuardSubscription::where(
                                                        'user_id',
                                                        $client->id,
                                                    )->first();
                                                    $check_trust_maximizer_subscription = App\Models\TrustMaximizerSubscription::where(
                                                        'user_id',
                                                        $client->id,
                                                    )->first();
                                            $get_installments = App\Models\Subscription::where(
                                                        'user_id',
                                                        $client->id,
                                                    )
                                                        ->where('payment_type', '!=', 'full')
                                                        ->get();
                                        // dd($get_installments);
                                        @endphp
                                        <div class="row mt-4  ">
                                            <div class="col-lg-12">
                                                <div class="card ">

                                                <div class="table-responsive">
                                                    <table class="table align-items-center mb-0">
                                                        <thead
                                                            style="background-color: #F4F6F8;border-radius: 10px !important;">
                                                            <tr>
                                                                <th class="text-xs font-weight-bolder"
                                                                    style="text-transform: none;">
                                                                    <div>
                                                                        <div class="d-flex mb-0">
                                                                            <div class="form-check my-auto">
                                                                                <input class="form-check-input customCheckhead" type="checkbox">
                                                                            </div>
                                                                            Package Name
                                                                        </div>
                                                                    </div>
                                                                </th>
                                                                <th class=" text-xs font-weight-bolder px-2"
                                                                    style="text-transform: none;">Date</th>
                                                                <th class=" text-xs font-weight-bolder px-2"
                                                                    style="text-transform: none;">Price</th>
                                                                <th class="text-xs font-weight-bolder px-2"
                                                                    style="text-transform: none;">Month</th>
                                                                <th class="text-xs font-weight-bolder px-2"
                                                                    style="text-transform: none;"> Status</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @if($getSubscription->payment_type == "full")

                                                            <tr>
                                                                <td>
                                                                    <div>
                                                                        <div class="d-flex px-3 mb-0">
                                                                            <div class="form-check my-auto">
                                                                                <input class="form-check-input"
                                                                                    type="checkbox" id="customCheck1">
                                                                            </div>
                                                                            <a href="#">
                                                                                <p class="mb-0 py-1 mx-2 font-weight-normal text-xs text-dark">
                                                                                    {{$getSubscription->Plan->name ?? ''}}</p>
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="  text-xs">{{Carbon\Carbon::parse($getSubscription->created_at)->format('d-m-Y h:i A') ?? ''}}</td>
                                                                <td class="  text-xs">${{$getSubscription->Plan->amount ?? '0'}}</td>
                                                                <td class="text-xs text-dark">{{$getSubscription->month ?? ''}}</td>
                                                                <td class=" text-dark">
                                                                    <button
                                                                        class="badge border-none badge-success  px-3 py-2"
                                                                        style="border:none;min-width:66px">{{$getSubscription->status ?? ''}}</button>
                                                                </td>

                                                            </tr>
                                                            @else
                                                            {{-- @foreach ($getSubscription->Installment as $InstallmentKeys=>$InstallmentValues)
                                                            <tr>
                                                                <td>
                                                                    <div>
                                                                        <div class="d-flex px-3 mb-0">
                                                                            <div class="form-check my-auto">
                                                                                <input class="form-check-input"
                                                                                    type="checkbox" id="customCheck1">
                                                                            </div>
                                                                            <a href="#">
                                                                                <p class="mb-0 py-1 mx-2 font-weight-normal text-xs text-dark">
                                                                                    {{$getSubscription->Plan->name ?? ''}}</p>
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="  text-xs">{{ Carbon\Carbon::parse($InstallmentValues->payment_schedule_date)->format('m/d/Y h:i A') ?? ''}}</td>
                                                                <td class="  text-xs">${{$InstallmentValues->stripe_amount_total ?? '0'}}</td>
                                                                <td class="text-xs text-dark">{{$InstallmentValues->payment_month ?? ''}}</td>
                                                                <td class=" text-dark">
                                                                    <button
                                                                        class="badge border-none badge-{{($InstallmentValues->stripe_payment_status == 'paid') ? 'success' : 'danger'}}  px-3 py-2"
                                                                        style="border:none;min-width:66px">{{$InstallmentValues->stripe_payment_status ?? ''}}</button>
                                                                </td>

                                                            </tr>
                                                            @endforeach --}}

                                                            @foreach ($get_installments as $SubscriptionKeys => $SubscriptionValues)
                                                            <tr>
                                                                <td>
                                                                    <div>
                                                                        <div class="d-flex px-3 mb-0">
                                                                            <div
                                                                                class="form-check my-auto">
                                                                                <input
                                                                                    class="form-check-input"
                                                                                    type="checkbox"
                                                                                    id="customCheck1">
                                                                            </div>
                                                                            <a href="#">
                                                                                <p
                                                                                    class="mb-0 py-1 mx-2 font-weight-normal text-xs text-dark">
                                                                                    {{ $SubscriptionValues->Plan->name ?? '' }}
                                                                                </p>
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="text-xs">
                                                                    {{ $SubscriptionValues->created_at->format('m/d/Y h:i A') }}
                                                                </td>
                                                                <td class="text-xs">
                                                                    ${{ $SubscriptionValues->paid_amount ?? '0' }}
                                                                </td>
                                                                <td class="text-xs text-dark">
                                                                    {{ $SubscriptionValues->month ?? '' }}
                                                                </td>
                                                                <td class="text-dark">
                                                                    <button
                                                                        class="badge border-none badge-{{ $SubscriptionValues->status == 'completed' || $SubscriptionValues->status == 'paid' ? 'success' : 'danger' }}  px-3 py-2"
                                                                        style="border:none;min-width:66px">{{ $SubscriptionValues->status ?? '' }}</button>
                                                                </td>

                                                            </tr>
                                                        @endforeach
                                                            @endif
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            </div>
                                        </div>
                                        <div class="row px-5 py-2">
                                            @if ($check_estate_guard_subscription == null)
                                            @else
                                                <hr class="text-dark">
                                                <div class="row">

                                                    <div class="col-md-12">

                                                        <h4 class="float-start">EverGuard</h4>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">

                                                    <div class="table-responsive">
                                                        <table class="table align-items-center mb-0">
                                                            <thead
                                                                style="background-color: #F4F6F8;border-radius: 10px !important;">
                                                                <tr>
                                                                    <th class="text-xs font-weight-bolder"
                                                                        style="text-transform: none;">Package
                                                                        Name
                                                                    </th>
                                                                    <th class="text-xs font-weight-bolder"
                                                                        style="text-transform: none;">Payment
                                                                        Date
                                                                    </th>
                                                                    <th class="text-xs font-weight-bolder"
                                                                        style="text-transform: none;">Price
                                                                    </th>
                                                                    <th class="text-xs font-weight-bolder"
                                                                        style="text-transform: none;">Status
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @php
                                                                    $get_history = App\Models\EstateGuardSubHistory::where(
                                                                        'sub_id',
                                                                        $check_estate_guard_subscription->id,
                                                                    )->get();
                                                                    // dd($get_history,$check_estate_guard_subscription->id);
                                                                @endphp
                                                                @if ($check_estate_guard_subscription->plan_id == 7)
                                                                    <tr>
                                                                        <td
                                                                            class="text-xs mb-0 py-1 mx-2 font-weight-normal text-xs text-dark">
                                                                            <p
                                                                                class="mb-0 py-1 mx-4 font-weight-normal text-xs text-dark">
                                                                                {{ TrustMaxPlan()->name }}</p>
                                                                        </td>
                                                                        <td class="text-xs">
                                                                            {{ $check_estate_guard_subscription->created_at ?? '' }}
                                                                        </td>
                                                                        <td class="text-xs">
                                                                            ${{ TrustMaxPlan()->amount }}</td>
                                                                        <td class="text-xs"><button
                                                                                class="badge border-none badge-success px-3 py-2"
                                                                                style="border:none;min-width:66px">Paid</button>
                                                                        </td>
                                                                    </tr>
                                                                @elseif($check_estate_guard_subscription->plan_id == 8)
                                                                    @if (count($get_history) < 1)
                                                                        <tr>
                                                                            <td class="text-xs text-center"
                                                                                colspan="4">
                                                                                <p
                                                                                    class="mb-0 py-1 mx-4 font-weight-normal text-xs text-dark">
                                                                                    Wait for few minutes for
                                                                                    payment
                                                                                    response...</p>
                                                                            </td>
                                                                        </tr>
                                                                    @else
                                                                        @foreach ($get_history as $get_history_keys => $get_history_values)
                                                                            <tr>
                                                                                <td class="text-xs">
                                                                                    <p
                                                                                        class="mb-0 py-1 mx-4 font-weight-normal text-xs text-dark">
                                                                                        Monthly</p>
                                                                                </td>
                                                                                <td class="text-xs">
                                                                                    {{ Carbon\Carbon::parse($get_history_values->payment_date)->format('m/d/Y h:i A') }}
                                                                                </td>
                                                                                <td class="text-xs">
                                                                                    ${{ $get_history_values->amount ?? '' }}
                                                                                    / mo</td>
                                                                                <td class="text-xs"><button
                                                                                        class="badge border-none badge-success px-3 py-2"
                                                                                        style="border:none;min-width:66px">{{ $get_history_values->payment_status ?? '' }}</button>
                                                                                </td>
                                                                            </tr>
                                                                        @endforeach
                                                                    @endif
                                                                @elseif($check_estate_guard_subscription->plan_id == 9)
                                                                    @if (count($get_history) < 1)
                                                                        <tr>
                                                                            <td class="text-xs text-center"
                                                                                colspan="4">
                                                                                <p
                                                                                    class="mb-0 py-1 mx-4 font-weight-normal text-xs text-dark">
                                                                                    Wait for few minutes for
                                                                                    payment
                                                                                    response...</p>
                                                                            </td>
                                                                        </tr>
                                                                    @else
                                                                        @foreach ($get_history as $get_history_keys => $get_history_values)
                                                                            <tr>
                                                                                <td class="text-xs">
                                                                                    <p
                                                                                        class="mb-0 py-1 mx-4 font-weight-normal text-xs text-dark">
                                                                                        Yearly</p>
                                                                                </td>
                                                                                <td class="text-xs">
                                                                                    {{ Carbon\Carbon::parse($get_history_values->payment_date)->format('m/d/Y h:i A') }}
                                                                                </td>
                                                                                <td class="text-xs">
                                                                                    ${{ $get_history_values->amount ?? '' }}
                                                                                    / yr</td>
                                                                                <td class="text-xs"><button
                                                                                        class="badge border-none badge-success px-3 py-2"
                                                                                        style="border:none;min-width:66px">{{ $get_history_values->payment_status ?? '' }}</button>
                                                                                </td>
                                                                            </tr>
                                                                        @endforeach
                                                                    @endif
                                                                @endif
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            @endif

                                            @if ($check_trust_maximizer_subscription == null)
                                            @else
                                                <hr class="text-dark">
                                                <h4>TrustMaximizer</h4>
                                                <div class="table-responsive">
                                                    <table class="table align-items-center mb-0">
                                                        <thead
                                                            style="background-color: #F4F6F8;border-radius: 10px !important;">
                                                            <tr>
                                                                <th class="text-xs font-weight-bolder"
                                                                    style="text-transform: none;">Package Name
                                                                </th>
                                                                <th class="text-xs font-weight-bolder"
                                                                    style="text-transform: none;">Payment Date
                                                                </th>
                                                                <th class="text-xs font-weight-bolder"
                                                                    style="text-transform: none;">Price</th>
                                                                <th class="text-xs font-weight-bolder"
                                                                    style="text-transform: none;">Status</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td
                                                                    class="text-xs mb-0 py-1 mx-2 font-weight-normal text-xs text-dark">
                                                                    <p
                                                                        class="mb-0 py-1 mx-4 font-weight-normal text-xs text-dark">
                                                                        {{ TrustMaxPlan()->name }}</p>
                                                                </td>
                                                                <td
                                                                    class="text-xs mb-0 py-1 mx-2 font-weight-normal text-xs text-dark">
                                                                    {{ \Carbon\Carbon::parse($check_trust_maximizer_subscription->created_at)->format('m/d/Y h:i A') }}
                                                                </td>
                                                                <td
                                                                    class="text-xs mb-0 py-1 mx-2 font-weight-normal text-xs text-dark">
                                                                    ${{ TrustMaxPlan()->amount }}</td>
                                                                <td><button
                                                                        class="badge border-none badge-success px-3 py-2"
                                                                        style="border:none;min-width:66px">Paid</button>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="tab-pane container @if ($step == 5)active @endif" id="account">
                                        <!-- Card Delete Account -->
                                        <div class="card mt-4 mb-4" id="delete">
                                            <div class="card-body">
                                                <div class="d-flex align-items-center mb-sm-0 mb-4">
                                                    <div class="w-50">
                                                        <h5>Deactivate Account</h5>
                                                        <p class="text-sm mb-0">Once you Deactivate a client account, the Client can no longer perform any actions. Please be certain.</p>
                                                    </div>
                                                    <div class="w-50 text-end">
                                                        @if ($client->status == 1)
                                                            <a href="{{ route('update.client.status', $client->id) }}">
                                                                <button
                                                                    class="btn btn-outline-secondary mb-3 mb-md-0 ms-auto"
                                                                    type="button" name="button">Deactivate</button>
                                                            </a>
                                                        @else
                                                            <a href="{{ route('update.client.status', $client->id) }}">
                                                                <button
                                                                    class="btn btn-outline-secondary mb-3 mb-md-0 ms-auto"
                                                                    type="button" name="button">Activate</button>
                                                            </a>
                                                        @endif
                                                        {{-- <button class="btn bg-gradient-danger mb-0 ms-2" type="button"
                                                            name="button">Delete Account</button> --}}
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
            </div>
        </div>
    </div>
    <!-- ------------------------------------------------------------------Create Case --------------------------------------------------------------------- -->
    <div class="modal fade" id="caseModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-weight-normal" id="exampleModalLabel">Add New Case</h5>
                    <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('cases.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="client_id" value="{{ $client->id }}">
                        <input type="hidden" name="active_step" value="2">
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">Client<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline">
                                <input type="text" class="form-control"
                                    value="{{ $client->first_name }} {{ $client->last_name }}" required readonly>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <h6 class="my-0 text-sm">Case #<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline">
                                {{-- <input type="text" class="form-control" name="case_id" value="Cas12344" readonly > --}}
                                <input type="text" class="form-control" name="case_number"
                                    value="{{ \Illuminate\Support\Str::random(3) . rand(10000, 99999) }}" readonly>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">Case Name<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline">
                                <input type="text" class="form-control" name="case_name" required autocomplete="off">
                            </div>
                        </div>
                        {{-- <div class="row mb-2">
                            <h6 class="my-0 text-xs">Case Type<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline">
                                <select class="form-control" name="case_type_id" required>
                                    <option value="" selected disabled>Select Case Type</option>
                                    <option value="{{ basicPlan()->id }}">{{ basicPlan()->name }}</option>
                                    <option value="{{ premiumPlan()->id }}">{{ premiumPlan()->name }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">Case Template<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline">
                                <select class="form-control" name="template_id[]" id="choices-tags" multiple required>
                                    @foreach ($templates as $template)
                                        <option value="{{ $template->id }}">{{ $template->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div> --}}
                        <div class="row mb-2">
                            <h6 class="my-0 text-sm">Case Manager<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline">
                                <select class="form-control" name="manager_id" required>
                                    <option value="" selected disabled>Select Case Manager</option>
                                    @foreach ($managers as $manager)
                                        <option value="{{ $manager->id }}">{{ $manager->full_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">Financial Advisor<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline">
                                <select class="form-control" name="advisor_id" required>
                                    <option value=""selected disabled>Select Financial Advisor</option>
                                    @foreach ($advisors as $advisor)
                                        <option value="{{ $advisor->id }}">{{ $advisor->full_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">Attorney<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline">
                                <select class="form-control" name="attorney_id" required>
                                    <option value=""selected disabled>Select Attorney</option>
                                    @foreach ($attorney as $attorney)
                                        <option value="{{ $attorney->id }}">{{ $attorney->full_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <h6 class="my-0 text-xs">Case Close Date<sup class="text-danger ">*</sup></h6>
                            <div class="input-group input-group-outline">
                                <input type="date" class="form-control" name="close_date" required
                                    autocomplete="off">
                            </div>
                        </div>
                        <div class="modal-footer ">
                            <button type="submit" style="margin-bottom:0px ;    margin-top: 4px;"
                                data-bs-dismiss="modal" aria-label="Close"
                                class="btn btn-sm py-2  btn_base_color text-white">Add</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
      <!-- ------------------------------------------------------------------ Edit Modal 1--------------------------------------------------------------------- -->
<div class="modal fade" id="editModal" tabindex="-1" role="diEdit Clientalog" aria-labelledby="myModalLabel"
aria-hidden="true">
<div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title font-weight-normal" id="exampleModalLabel"></h5>
            <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <form action="{{route('admin.client.update')}}" method="POST" >
                @csrf
               <input type="hidden" class="form-control" id="edit_id" name="id" >
               <input type="hidden" name="active_step" value="1">
               <div class="row mb-2">
                <h6 class="my-0 text-xs">First Name<sup class="text-danger ">*</sup></h6>
                <div class="input-group input-group-outline">
                    <input type="text" class="form-control" id="edit_fname" name="first_name" required autocomplete="off">
                </div>
            </div>
            <div class="row mb-2">
                <h6 class="my-0 text-xs">Last Name<sup class="text-danger ">*</sup></h6>
                <div class="input-group input-group-outline">
                    <input type="text" class="form-control" id="edit_lname" name="last_name" required autocomplete="off">
                </div>
            </div>
            <div class="row mb-2">
                <h6 class="my-0 text-xs">Contact<sup class="text-danger ">*</sup></h6>
                <div class="input-group input-group-outline">
                    <input type="text" class="form-control" id="edit_contact" name="contact" required autocomplete="off">
                </div>
            </div>
            <div class="row mb-2">
                <h6 class="my-0 text-xs">Email<sup class="text-danger ">*</sup></h6>
                <div class="input-group input-group-outline">
                    <input type="email" class="form-control" id="edit_email" name="email" required >
                </div>
            </div>
        <div class="row mb-2">
            <h6 class="my-0 text-xs">Location<sup class="text-danger ">*</sup></h6>
            <div class="input-group input-group-outline">
                <input type="text" class="form-control" id="edit_address" name="address" autocomplete="off" >
            </div>
      </div>
      <div class="row mb-2">
        <h6 class="my-0 text-xs">Plan<sup class="text-danger ">*</sup></h6>
        <div class="input-group input-group-outline">
            {{-- <input type="text" class="form-control" id="edit_address" name="address" required autocomplete="off" > --}}
            <select class="form-control" name="package_id" id="edit_plan">
                <option value="{{ basicPlan()->id }}">{{ basicPlan()->name }}</option>
                <option value="{{ premiumPlan()->id }}">{{ premiumPlan()->name }}</option>
            </select>
        </div>
    </div>
            <div class="modal-footer ">
            <button type="submit" style="margin-bottom:0px ;    margin-top: 4px;"
                    class="btn btn-sm py-2  btn_base_color text-white" >Update</button>
            </div>
       </form>
    </div>
</div>
</div>
</div>
@endsection
@section('script')
    <!--Multiple Select!-->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>


    <script>
        $('.case_id').change(function() {

            var id = $(this).val();
            var type = $(this).data('type')
            getTemplates(id,type);
        });
        function getTemplates(id,type)
        {
            $.ajax({
                method: "get",
                url: "{{ route('common.selected.templates', '') }}/" + parseInt(id),
                  data: {
                    type: type,
                },
                success: function(data) {
                    if (data) {
                        if (type =='add') {
                            var $mySelect = $('.mySelect');
                        $(".mySelect").empty();
                        $(".mySelect").append(new Option("Select Templates", " "));
                        $.each(data, function(key, value) {
                            var $option = $("<option/>", {
                                value: key,
                                text: value
                            });

                            $mySelect.append($option);

                        });
                        }else{
                            var $mySelectFilter = $('.mySelectFilter');
                        $(".mySelectFilter").empty();
                        $(".mySelectFilter").append(new Option("Filter By Templates", " "));
                        $.each(data, function(key, value) {
                            var $option = $("<option/>", {
                                value: key,
                                text: value
                            });

                            $mySelectFilter.append($option);

                        });
                        }

                        $('.selectpicker').selectpicker('refresh');
                    }
                }
            });
        }
    </script>

<script>
     function ajaxCaseFilter(event) {

        var id = $("#caseid").val();
        var tempId = $("#tempId").val();
        var type = "filter";
        getTemplates(id,type);
        var url = "{{ route('common.ajax.templates.filter') }}";
        $.ajax({
                    type: 'get',
                    url: url,
                    data:{
                        caseId:id,
                        tempId:tempId
                    },
                    success: function(result) {
                        $("#filterTemplates").html(result);

                    },
                    error: function(error) {
                        //   console.log('asd');
                        // console.log(error);
                    }
                });


    };
</script>
    <script>
        function editClient(val) {
            data = $(val).attr('data-edit');
            data = JSON.parse(data);

            $('#edit_id').val(data.id);
            $('#edit_fname').val(data.first_name);
            $('#edit_lname').val(data.last_name);
            $('#edit_email').val(data.email);
            $('#edit_contact').val(data.contact);
             $('#edit_address').val(data.address);
            $('#editModal').modal('show');
        };
    </script>
    <script>
        if (document.getElementById('choices-tags')) {
            var tags = document.getElementById('choices-tags');
            const examples = new Choices(tags, {
                removeItemButton: true
            });
        }
    </script>
    <!--Upload Image!-->
    <script>
        $(".nav-tabs .nav-link").on('click', function() {
            let dataText = $(this).attr('data-text');
            $('.tabs_text').text(dataText);
        })

        $("#profileImage").click(function(e) {
            $("#imageUpload").click();
        });

        function fasterPreview(uploader) {
            if (uploader.files && uploader.files[0]) {
                $('#profileImage').attr('src',
                    window.URL.createObjectURL(uploader.files[0]));

            }
        }

        $("#imageUpload").change(function() {
            fasterPreview(this);
        });
    </script>

    <!--Upload Image2!-->
    <script>
        $("#DeliverablesImage").click(function(e) {
            $("#DeliverablesUpload").click();
        });

        function fasterPreview1(uploader) {
            if (uploader.files && uploader.files[0]) {
                $('#DeliverablesImage').attr('src',
                    window.URL.createObjectURL(uploader.files[0]));
            }
        }

        $("#DeliverablesUpload").change(function() {
            fasterPreview1(this);
        });
    </script>
          {{-- <script>
            $(document).ready(function () {
                $('#imageUpload').on('change', function () {
                    var file = this.files[0];

                    // Check file size (2.4 MB = 2.4 * 1024 * 1024 bytes)
                    var maxSize = 15 * 1024 * 1024; // 2.4 MB in bytes

                    if (file && file.size > maxSize) {
                        // Disable the submit button
                        $('#submitBtn').prop('disabled', true);
                        // Show Toastr message
                        toastr.error('The file you are attempting to upload exceeds 15 MB size limit.');
                    } else {
                        // Enable the submit button if file size is valid
                        $('#submitBtn').prop('disabled', false);
                    }
                });
            });
        </script> --}}
@endsection
