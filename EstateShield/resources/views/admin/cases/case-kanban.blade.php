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

        .nav-tabs .nav-link.active {
            border-bottom: 2px solid #26B86E;

        }

        /*  */
        [data-steps] {
            display: flex;
            counter-reset: step;
            margin: 50px 0px;

        }

        .list {
            display: flex;
            justify-content: center;
            align-items: center;
            list-style: none;
            width: 33.33%;
            text-align: center;
            position: relative;
        }

        .list::before {
            content: counter(step);
            counter-increment: step;
            position: absolute;
            display: block;
            width: 30px;
            height: 30px;
            background-color: #ff0000;
            color: #ffffff;
            border-radius: 5px;
            line-height: 30px;
            top: -35px;
        }

        .list:not(:first-child)::after {
            content: " ";
            width: 100%;
            height: 2px;
            background-color: #000000;
            position: absolute;
            z-index: -1;
            left: -50%;
            top: -21px;
        }

        .list.active::before,
        .list:not(:first-child).active::after {
            background-color: #27AE60;
        }

        .btn-container {
            display: flex;
            justify-content: space-between;
            width: 50%;
        }

        .btn {
            border-radius: 4px;
            /* background-color: #0000ff; */
            padding: 0.5em;
            outline: none;
            /* color: #ffffff; */
            cursor: pointer;
        }

        .btn.disabled {
            background-color: #333;
            cursor: no-drop;
        }

        .single-form {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-around;
            position: relative;
            border: 1px solid;
            border-radius: 4px;
            width: 80%;
            min-height: 400px;
            margin: 0 auto;
        }

        .single-form.hide {
            display: none;
        }

        .input-field {
            width: 50%;
            padding: 1em;
            position: relative;
            outline: none;
        }

        .btn {
            border-radius: 4px;
            /* background-color: #0000ff; */
            padding: 0.5em;
            outline: none;
            color: #;
            cursor: pointer;
        }

        .input-field.invalid {
            border: 1px solid #FF0000;
        }

        #formData {
            width: 400px;
            white-space: break-spaces;
        }

        .card0 {
            background-color: #F5F5F5;
            border-radius: 8px;
            z-index: 0
        }

        .card00 {
            z-index: 0
        }

        .card1 {
            margin-left: 40px;
            z-index: 0;
            border-right: 1px solid #F5F5F5
        }

        .card2 {
            display: none
        }

        .card2.show {
            display: block
        }

        .custom-checkbox .custom-control-input:checked~.custom-control-label::before {
            background-color: #E53935
        }

        .next-button {
            width: 18%;
            height: 50px;
            background-color: #BDBDBD;
            color: #fff;
            border-radius: 6px;
            padding: 10px;
            cursor: pointer
        }

        .next-button:hover {
            background-color: #E53935;
            color: #fff
        }

        .get-bonus {
            margin-left: 154px
        }



        #progressbar {
            position: absolute;
            left: -9px;
            overflow: hidden;
            color: #E53935
        }

        #progressbar li {
            list-style-type: none;
            font-size: 8px;
            font-weight: 400;
            margin-bottom: 36px
        }

        #progressbar li:nth-child(3) {
            margin-bottom: 88px
        }

        #progressbar .step0:before {
            content: "";
            color: #fff
        }

        #progressbar li:before {
            width: 30px;
            height: 30px;
            line-height: 30px;
            display: block;
            font-size: 20px;
            background: #fff;
            border: 2px solid #E53935;
            border-radius: 50%;
            margin: auto
        }

        #progressbar li:last-child:before {
            width: 40px;
            height: 40px
        }

        #progressbar li:after {
            content: '';
            width: 3px;
            height: 66px;
            background: #BDBDBD;
            position: absolute;
            left: 58px;
            top: 15px;
            z-index: -1
        }

        #progressbar li:last-child:after {
            top: 147px;
            height: 132px
        }

        #progressbar li:nth-child(3):after {
            top: 81px
        }

        #progressbar li:nth-child(2):after {
            top: 0px
        }

        #progressbar li:first-child:after {
            position: absolute;
            top: -81px
        }

        #progressbar li.active:after {
            background: #E53935
        }

        #progressbar li.active:before {
            background: #E53935;
            font-family: FontAwesome;
            content: "\f00c"
        }

        .tick {
            width: 100px;
            height: 100px
        }

        .prev {
            display: block;
            position: absolute;
            left: 40px;
            top: 20px;
            cursor: pointer
        }

        .prev:hover {
            color: #D50000 !important
        }

        @media screen and (max-width: 912px) {
            .card00 {
                padding-top: 30px
            }

            .card1 {
                border: none;
                margin-left: 50px
            }

            .card2 {
                border-bottom: 1px solid #F5F5F5;
                margin-bottom: 25px
            }

            .social {
                height: 30px;
                width: 30px;
                font-size: 15px;
                padding-top: 8px;
                margin-top: 7px
            }

            .get-bonus {
                margin-top: 40px !important;
                margin-left: 75px
            }

            #progressbar {
                left: -9px
            }
        }

        .main {
            max-width: 200px;
            width: 200px;
        }

        .has-search .form-control {
            padding-left: 2.375rem;
        }

        .has-search .form-control-feedback {
            position: absolute;
            z-index: 2;
            display: block;
            /* width: 2.375rem; */
            padding-left: 15px;
            height: 2.375rem;
            line-height: 2.375rem;
            text-align: center;
            pointer-events: none;
            color: #aaa;

        }

        .search:focus {
            display: block;
            border-bottom: 1px solid #aaa;
            border-radius: 2px;
        }

        .tabbable-panel {
            border: 1px solid #eee;
            padding: 10px;
        }

        .tabbable-line>.nav-tabs {
            border: none;
            margin: 0px;
        }

        .tabbable-line>.nav-tabs>li {
            margin: 10px;
        }

        .tabbable-line>.nav-tabs>li>a {
            border: 0;
            margin-right: 0;
            color: #737373;
        }

        .tabbable-line>.nav-tabs>li>a>i {
            color: #a6a6a6;
        }

        /* .tabbable-line > .nav-tabs > li.open, .tabbable-line > .nav-tabs > li:hover {
                            border-bottom: 4px solid rgb(80,144,247);
                          } */
        .tabbable-line>.nav-tabs>li.open>a,
        .tabbable-line>.nav-tabs>li:hover>a {
            border: 0;
            background: none !important;
            color: #333333;
        }

        .tabbable-line>.nav-tabs>li.open>a>i,
        .tabbable-line>.nav-tabs>li:hover>a>i {
            color: #a6a6a6;
        }

        .tabbable-line>.nav-tabs>li.open .dropdown-menu,
        .tabbable-line>.nav-tabs>li:hover .dropdown-menu {
            margin-top: 0px;
        }

        .tabbable-line>.nav-tabs>li.active {
            border-bottom: 4px solid #26B86E;
            position: relative;
        }

        .tabbable-line>.nav-tabs>li.active>a {
            border: 0;
            color: #333333;
        }

        .tabbable-line>.nav-tabs>li.active>a>i {
            color: #404040;
        }

        .tabbable-line>.tab-content {
            margin-top: -3px;
            background-color: #fff;
            border: 0;
            border-top: 1px solid #eee;
            /* padding: 15px 0; */
        }

        .portlet .tabbable-line>.tab-content {
            padding-bottom: 0;
        }

        .card {
            box-shadow: 0 4px 25px 1px rgb(0 0 0 / 5%), 0 1px 2px 1px rgb(0 0 0 / 6%);
        }


        button.accordion {
            width: 100%;
            background-color: whitesmoke;
            border: none;
            outline: none;
            text-align: left;
            padding: 15px 20px;
            font-size: 18px;
            color: #333;
            cursor: pointer;
            transition: background-color 0.2s linear;
        }

        button.accordion:after {
            font-family: FontAwesome;
            content: "\f150";
            font-family: "fontawesome";
            font-size: 18px;
            float: right;
        }

        button.accordion.is-open:after {
            content: "\f151";
        }

        button.accordion:hover,
        button.accordion.is-open {
            background-color: #ddd;
        }

        .accordion-content {
            background-color: white;
            border-left: 1px solid whitesmoke;
            border-right: 1px solid whitesmoke;
            padding: 0 20px;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.2s ease-in-out;
        }
    </style>
@endsection
@section('content')
    <div class="container-fluid py-2">
        <div class="">
            <div class="d-flex justify-content-between">
                <div class="col-lg-8">
                    <h6 class="mb-0">Cases </h6>
                    <div class="d-flex">
                        <p class="font-weight-bolder text-xs">Cases</p>
                        <ul class="d-flex justify-content-between">
                            <li class="text-xs tabs_text">{{ $clientCase->case_name ?? '' }}</li>
                            <li class="mx-4  text-xs tabs_text">Board</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="row">
                        <div class="col-lg-12">
                            <div>
                                <!-- Nav tabs -->
                                <ul class="nav nav-tabs bg-light">
                                    <li class="nav-item">
                                        <a class="nav-link {{ !in_array($activeStage, [20, 21]) ? 'active' : '' }} "
                                            data-text="Board" data-bs-toggle="tab" data-stage="1" href="#Board">Board</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link " data-text="Board" data-bs-toggle="tab" href="#taskList">Task
                                            List</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link @if ($activeStage == 20) active @elseif($activeStage == 21) active @endif "
                                            data-text="document manager" data-bs-toggle="tab"
                                            href="#documentnanager">Vault</a>
                                    </li>
                                </ul>

                                <!-- Tab panes -->
                                <div class="tab-content">
                                    <!-- Board -->
                                    <div class="tab-pane container {{ !in_array($activeStage, [20, 21]) ? 'active' : '' }}"
                                        id="Board">
                                        <div class="row m-3">
                                            @php

                                                $currentDate = \Carbon\Carbon::now();
                                                $closeDate = \Carbon\Carbon::parse($clientCase->close_date);

                                                // Calculate the difference in days
                                                $remainingDays = $currentDate->diffInDays($closeDate);
                                                $remainingDocuments = 0;
                                                $step5PendingTasks = 0;
                                                $step4PendingTasks = 0;
                                                $step3PendingTasks = 0;
                                                $step6PendingTasks = 0;
                                                $step7PendingTasks = 0;
                                                $remainingDocuments = $clientCase->gavelDocuments
                                                    ->where('current_stage_status', '<>', 'completed')
                                                    ->count();
                                                $step1PendingTasks = $tasks
                                                    ->where('status', 'pending')
                                                    ->where('task_stage', 1)
                                                    ->count();
                                                $step2PendingTasks = $tasks
                                                    ->where('status', 'pending')
                                                    ->where('task_stage', 2)
                                                    ->count();
                                                $step3TotalPendingTasks = $tasks
                                                    ->where('status', 'pending')
                                                    ->where('task_stage', 3)
                                                    ->count();
                                                $step3PendingTasks1 = legalReviewDocumentList(
                                                    $client->id,
                                                    $clientCase->id,
                                                )->count();
                                                $step3TotalPendingTasks = $step3TotalPendingTasks + $step3PendingTasks1;

                                                $step4TotalPendingTasks = $tasks
                                                    ->where('status', 'pending')
                                                    ->where('task_stage', 4)
                                                    ->count();
                                                $step4PendingTasks = DraftedDocumentList(
                                                    $client->id,
                                                    $clientCase->id,
                                                )->count();
                                                $step4TotalPendingTasks = $step4TotalPendingTasks + $step4PendingTasks;
                                                $step5PendingTasks = SentApprovalDocumentList(
                                                    $client->id,
                                                    $clientCase->id,
                                                )->count();

                                                $step6TotalPendingTasks = ApprovedDocumentList(
                                                    $client->id,
                                                    $clientCase->id,
                                                )->count();

                                                $step7TotalPendingTasks = CompletedDocumentList(
                                                    $client->id,
                                                    $clientCase->id,
                                                )->count();
                                                // $completedDocuments = $clientDocuments->where('is_signed', 1)->count();
                                                $completedDocuments = CompletedDocumentList(
                                                    $client->id,
                                                    $clientCase->id,
                                                )->count();
                                            @endphp

                                            <div class="d-flex justify-content-between  ">
                                                <div>
                                                    <p class="mb-3 font-weight-bold">General Information -
                                                        {{ $clientCase->case_number ?? '' }}</p>
                                                </div>

                                                <div>

                                                    <a href="{{ url('admin/client/case-details', encrypt($clientCase->client_id)) }}"
                                                        class="mb-3 btn btn-info">Update info</a>
                                                    <a href="javascript:;" class="mb-3 btn btn-primary btn-3d"
                                                        style="background: #76c37b;text-transform:"
                                                        onclick="editCase({{ $clientCase->id }})">Case Settings</a>
                                                    <p class="mb-3 btn btn-primary">
                                                        {{ $clientCase->case_stage == 1
                                                            ? 'Data Gathering'
                                                            : ($clientCase->case_stage == 2
                                                                ? 'Financial Review'
                                                                : ($clientCase->case_stage == 3
                                                                    ? 'Legal Review'
                                                                    : ($clientCase->case_stage == 4
                                                                        ? 'Pending Client Action(s)'
                                                                        : ($clientCase->case_stage == 5
                                                                            ? 'Documents Drafted'
                                                                            : ($clientCase->case_stage == 6
                                                                                ? 'Sent For Approval'
                                                                                : ($clientCase->case_stage == 7
                                                                                    ? 'Approved'
                                                                                    : ($clientCase->case_stage == 8
                                                                                        ? 'Documents Signed'
                                                                                        : ($clientCase->case_stage == 9
                                                                                            ? 'Completed'
                                                                                            : 'NA')))))))) }}
                                                    </p>

                                                    @if ($remainingDocuments < 1)
                                                        <p class=" btn btn-sm  btn-3d btn-success">Completed</p>
                                                        {{-- @elseif ($remainingDocuments <= 0)
                                                        <a href ="{{ route('casemanager.case.complete', $clientCase->id) }}"
                                                            class="mb-3 btn btn-sm  btn-3d btn-success">Mark As Complete</a> --}}
                                                    @else
                                                        <p class="mb-3 btn  text-bolde">Pending Estate Documents :
                                                            <strong>{{ $remainingDocuments }}</strong>
                                                        </p>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-6 col-sm-12">
                                                    <div class="row">
                                                        <div class="col-4 text-start">
                                                            <p class="font-weight-bold text-xs">Case Name:</p>
                                                            <p class="font-weight-bold text-xs">Add On:</p>
                                                            <p class="font-weight-bold text-xs">Financial Advisor:</p>
                                                            <p class="font-weight-bold text-xs">Pending Tasks:</p>
                                                            <p class="font-weight-bold text-xs">Client Email:</p>
                                                            <p class="font-weight-bold text-xs">Client Telephone:</p>

                                                        </div>
                                                        <div class="col-8 ">
                                                            <p class="text-xs">{{ $clientCase->case_name ?? '' }}</p>
                                                            <p class="text-xs">
                                                                {{ $clientCase->created_at->format('d-m-Y') }}</p>
                                                            <p class="text-xs">{{ $clientCase->advisor->full_name }}</p>
                                                            <p class="text-xs">
                                                                {{ $clientCase->tasks->where('status', 'pending')->count() }}
                                                            </p>
                                                            <p class="text-xs">{{ $clientCase->client->email ?? '' }}</p>
                                                            <p class="text-xs">{{ $clientCase->client->contact ?? '' }}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-sm-12">
                                                    <div class="row">
                                                        <div class="col-4 text-start">
                                                            <p class=" font-weight-bold text-xs">Client:</p>
                                                            <p class="font-weight-bold text-xs">Case Type:</p>
                                                            <p class="font-weight-bold text-xs">Case Manager:</p>
                                                            <p class="font-weight-bold text-xs">Attorney:</p>
                                                            <p class="font-weight-bold text-xs">Days To Close:</p>
                                                        </div>
                                                        <div class="col-8 ">
                                                            <p class="text-xs ">{{ $clientCase->client->first_name }}
                                                                {{ $clientCase->client->last_name }}</p>
                                                            <p class="text-xs">{{ $clientCase->caseType->name ?? '' }}</p>
                                                            <p class="text-xs">{{ $clientCase->manager->full_name }}</p>
                                                            <p class="text-xs">{{ $clientCase->attorney->full_name }} </p>

                                                            @if ($currentDate > $closeDate)
                                                                <p class="text-xs btn btn-3d btn-sm btn-danger">Overdue</p>
                                                            @else
                                                                <p class="text-xs">{{ $remainingDays }}</p>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12  ">
                                            <ul class="nav nav-tabs bg-light">
                                                <li class="nav-item">
                                                    <a class="nav-link assetoverview text-xs px-2  @if ($activeStage == 1) active @endif"
                                                        data-text="Asset Overview" data-bs-toggle="tab" data-stage="1"
                                                        href="#assetovervie">Data Gathering <span
                                                            class="text-danger fw-bolde">({{ $step1PendingTasks }})</span></a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link basicinformation-tab text-xs px-2  @if ($activeStage == 2) active @endif "
                                                        data-text="Basic information" data-bs-toggle="tab" data-stage="2"
                                                        href="#basicinformation">Financial Review <span
                                                            class="text-danger fw-bolde">({{ $step2PendingTasks }})</span></a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link trustassets-tab text-xs px-2  @if ($activeStage == 3) active @endif"
                                                        data-text="Estate Assests" data-bs-toggle="tab"
                                                        href="#estateassets" data-stage="3" id="">Legal Review
                                                        <span
                                                            class="text-danger fw-bolde">({{ $step3TotalPendingTasks }})</span></a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link whogetswhat-tab text-xs px-2  @if ($activeStage == 5) active @endif"
                                                        data-text="Who Gets What" data-bs-toggle="tab" data-stage="5"
                                                        href="#whogetswhat">Documents Drafted <span
                                                            class="text-danger fw-bolde">({{ $step4TotalPendingTasks }})</span></a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link yourteam-tab text-xs px-1  @if ($activeStage == 6) active @endif"
                                                        data-text="Estate Team" data-bs-toggle="tab" data-stage="6"
                                                        href="#estateteam">Sent For Approval <span
                                                            class="text-danger fw-bolde">({{ $step5PendingTasks }})</span></a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link advance-directives-tab text-xs px-2  @if ($activeStage == 7) active @endif"
                                                        data-text="Advanced Directives" data-bs-toggle="tab"
                                                        data-stage="7" href="#advanceddirectives">Approved <span
                                                            class="text-danger fw-bolde">({{ $step6TotalPendingTasks }})</span></a>
                                                </li>
                                                {{-- <li class="nav-item">
                                                    <a class="nav-link spacial-consideration-tab text-xs px-2  @if ($activeStage == 8) active @endif"
                                                        data-text="Special Circumstaces" data-bs-toggle="tab" data-stage="8"
                                                        href="#specialcircumstaces">Sign Documents <span
                                                            class="text-danger fw-bolde">({{ $step7TotalPendingTasks }})</span></a>
                                                </li> --}}
                                                <li class="nav-item">
                                                    <a class="nav-link spacial-consideration-tab text-xs px-2  @if ($activeStage == 9) active @endif"
                                                        data-text="Special Circumstaces" data-bs-toggle="tab"
                                                        data-stage="9" href="#completed-stage">Completed
                                                        <span
                                                            class="text-danger fw-bolde">({{ $completedDocuments }})</span>
                                                    </a>
                                                </li>

                                            </ul>

                                            <div class="card-body p-0">
                                                <!-- Tab panes -->
                                                <div class="tab-content">
                                                    <!-- Data gethring -->
                                                    <div class="tab-pane   @if ($activeStage == 1) active @endif"
                                                        id="assetovervie" data-animation="FadeIn"
                                                        id="basicinfo-tab-body">
                                                        <div class="row mt-3 mb-3">
                                                            @include('admin.cases.case-stages.data-gathering')

                                                        </div>
                                                    </div>
                                                    <!-- Financial Review -->
                                                    <div class="tab-pane   @if ($activeStage == 2) active @endif"
                                                        id="basicinformation" data-animation="FadeIn"
                                                        id="basicinfo-tab-body">
                                                        <div class="row mt-3 mb-3">
                                                            @include('admin.cases.case-stages.financial-review')

                                                        </div>
                                                    </div>
                                                    <!-- Legal Review -->
                                                    <div class="tab-pane   @if ($activeStage == 3) active @endif"
                                                        id="estateassets" data-animation="FadeIn"
                                                        id="basicinfo-tab-body">
                                                        <div class="row mt-3 mb-3">
                                                            @include('admin.cases.case-stages.legal-review')
                                                        </div>
                                                    </div>
                                                    <!--Documents Drafted-->
                                                    <div class="tab-pane   @if ($activeStage == 5) active @endif"
                                                        id="whogetswhat" data-animation="FadeIn" id="basicinfo-tab-body">
                                                        <div class="row mt-3 mb-3">
                                                            @include('admin.cases.case-stages.documents-drafted')

                                                        </div>
                                                    </div>
                                                    <!-- Sent For Approval -->
                                                    <div class="tab-pane   @if ($activeStage == 6) active @endif"
                                                        id="estateteam" data-animation="FadeIn" id="basicinfo-tab-body">
                                                        <div class="row mt-3 mb-3">
                                                            @include('admin.cases.case-stages.sent-for-approval')

                                                        </div>
                                                    </div>
                                                    <!-- Approved -->
                                                    <div class="tab-pane   @if ($activeStage == 7) active @endif"
                                                        id="advanceddirectives" data-animation="FadeIn"
                                                        id="basicinfo-tab-body">
                                                        <div class="row mt-3 mb-3">
                                                            @include('admin.cases.case-stages.approved')

                                                        </div>
                                                    </div>
                                                    <!-- Sign Documents -->
                                                    {{-- <div class="tab-pane   @if ($activeStage == 8) active @endif"
                                                        id="specialcircumstaces" data-animation="FadeIn"
                                                        id="basicinfo-tab-body">
                                                        <div class="row mt-3 mb-3">
                                                            @include('admin.cases.case-stages.documents-signed')

                                                        </div>
                                                    </div> --}}
                                                    <!-- Sign Documents -->
                                                    <div class="tab-pane   @if ($activeStage == 9) active @endif"
                                                        id="completed-stage" data-animation="FadeIn"
                                                        id="basicinfo-tab-body">
                                                        <div class="row mt-3 mb-3">
                                                            @include('admin.cases.case-stages.completed')

                                                        </div>
                                                    </div>

                                                </div>
                                            </div>

                                        </div>

                                    </div>
                                    <div class="tab-pane container " id="taskList">
                                        <div class="row m-3">
                                            <div class="table-responsive">
                                                <table class="table align-items-center mb-0" id="products-list">
                                                    <thead style="background-color: #F4F6F8;">
                                                        <tr>
                                                            <th class="text-xs font-weight-bolder  "
                                                                style="text-transform: none;">

                                                                Task Title

                                                            </th>
                                                            <th class=" text-xs font-weight-bolder  ps-2">Due Date</th>
                                                            <th class=" text-xs font-weight-bolder   ps-2">Status</th>
                                                            <th class=" text-xs font-weight-bolder   ps-2">Assign By</th>
                                                            <th class=" text-xs font-weight-bolder   ps-2">Assign To</th>
                                                            <th class="text-center  text-xs font-weight-bolder ">Action
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($tasks as $task)
                                                            {{-- @if ($task->task_stage == 3) --}}
                                                            <tr>
                                                                <td>

                                                                    <a href="javascript:void(0);"class="showTaskAjax"
                                                                        data-id="{{ $task->id }}">
                                                                        <p
                                                                            class="mb-0 py-1 mx-2 font-weight-normal text-xs">
                                                                            {{ $task->title }}</p>
                                                                    </a>

                                                                </td>
                                                                <td class="text-left  font-weight-normal text-xs">
                                                                    {{ $task->due_date }}
                                                                </td>
                                                                <td class="text-left font-weight-normal text-xs">
                                                                    {{ $task->status ?? '' }}
                                                                </td>
                                                                <td class="text-left font-weight-normal text-xs">
                                                                    {{ $task->assignBy->full_name ?? '' }}
                                                                </td>
                                                                <td class="text-left font-weight-normal text-xs">
                                                                    {{ $task->assignTo->full_name ?? '' }}
                                                                </td>
                                                                <td class="align-middle text-center">
                                                                    <p class="text-xs font-weight-normal mb-0">
                                                                    <div class="dropstart">
                                                                        <a href="javascript:;" class="text-secondary"
                                                                            id="dropdownMarketingCard"
                                                                            data-bs-toggle="dropdown"
                                                                            aria-expanded="false">
                                                                            <i class="material-icons text-xl">more_vert</i>
                                                                        </a>
                                                                        <ul class="dropdown-menu dropdown-menu-lg-start px-2 py-3"
                                                                            aria-labelledby="dropdownMarketingCard">
                                                                            <li class="d-flex">
                                                                                <div
                                                                                    class="d-flex align-items-center py-1">
                                                                                    <div class="ms-2">
                                                                                        <h6 class="text-xs font-weight-normal my-auto"
                                                                                            class="showTaskAjax"
                                                                                            data-id="{{ $task->id }}">
                                                                                            Edit/View
                                                                                        </h6>
                                                                                    </div>
                                                                                </div>
                                                                            </li>
                                                                            <li>
                                                                                <div
                                                                                    class="d-flex align-items-center py-1">
                                                                                    <div class="ms-2">
                                                                                        @if ($task->status != 'completed')
                                                                                            <a
                                                                                                href="{{ route('case.task.complete', $task->id) }}">
                                                                                                <h6
                                                                                                    class="text-xs font-weight-normal my-auto">
                                                                                                    Mark as Complete
                                                                                                </h6>
                                                                                            </a>
                                                                                        @else
                                                                                            <a href="javascript:;">
                                                                                                <h6 class="text-xs font-weight-normal my-auto "
                                                                                                    onclick="completeAlert(this)">
                                                                                                    Completed
                                                                                                </h6>
                                                                                            </a>
                                                                                        @endif
                                                                                    </div>
                                                                                </div>
                                                                            </li>
                                                                            @if ($task->status == 'completed' && $task->assign_by == Auth::id())
                                                                                <li>
                                                                                    <div
                                                                                        class="d-flex align-items-center py-1">
                                                                                        <div class="ms-2">
                                                                                            <a
                                                                                                href="{{ route('case.task.complete', $task->id) }}">
                                                                                                <h6
                                                                                                    class="text-xs font-weight-normal my-auto">
                                                                                                    Mark as InComplete
                                                                                                </h6>
                                                                                            </a>

                                                                                        </div>
                                                                                    </div>
                                                                                </li>
                                                                            @endif
                                                                            @if ($task->assign_by == Auth::id())
                                                                                <li>
                                                                                    <div
                                                                                        class="d-flex align-items-center py-1">
                                                                                        <div class="ms-2">
                                                                                            <h6
                                                                                                class="text-xs font-weight-normal my-auto">
                                                                                                <form
                                                                                                    class="d-inline-block"
                                                                                                    action="{{ route('common.task.delete', $task->id) }}"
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
                                                                            @endif
                                                                        </ul>
                                                                    </div>
                                                                    </p>
                                                                </td>
                                                            </tr>
                                                            {{-- @endif --}}
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Document Manager!-->
                                    <div class="tab-pane @if ($activeStage == 20) active @elseif($activeStage == 21) active @endif"
                                        id="documentnanager">

                                        <ul class="nav nav-tabs bg-light">
                                            <li class="nav-item">
                                                <a class="nav-link @if ($activeStage == 20) active @endif"
                                                    data-bs-toggle="tab" href="#tab_default_1" data-stage="20">Supporting
                                                    Documents</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link @if ($activeStage == 21) active @endif"
                                                    data-bs-toggle="tab" href="#tab_default_2"
                                                    data-stage="21">Deliverables</a>
                                            </li>
                                        </ul>

                                        <div class="tab-content px-3 my-3">
                                            <div class="tab-pane @if ($activeStage == 20) active @endif"
                                                id="tab_default_1">
                                                <div class="card p-3">
                                                    <div class="col-lg-12 d-flex justify-content-between">

                                                        <div class="col-lg-8">
                                                            @foreach ($docmanager as $document)
                                                                @if ($document->document_type == 1)
                                                                    <div class="d-flex align-items-center justify-content-between mt-2"
                                                                        style="border: 1px solid #efefef; border-radius: 5px; padding: 10px;">
                                                                        {{-- Left: Icon + File Name --}}
                                                                        <a href="{{ route('dropbox.force.download', basename($document->file)) }}"
                                                                            rel="tooltip" title="{{ $document->name }}"
                                                                            class="d-flex align-items-center text-decoration-none">
                                                                            <span
                                                                                class="material-symbols-outlined font-weight-bolder"
                                                                                style="font-size: 35px; color: #00669E;">
                                                                                description
                                                                            </span>
                                                                            <h6 class="my-0 ms-3">
                                                                                {{ $document->name ?? '' }}.{{ $document->file_type ?? '' }}
                                                                            </h6>
                                                                        </a>

                                                                        {{-- Right: Date and Action Dropdown --}}
                                                                        <div class="d-flex align-items-center ms-auto">
                                                                            {{-- Created Date --}}
                                                                            <p class="mb-0 me-4 text-sm">
                                                                                {{ $document->created_at->format('d-m-Y h:i A') }}
                                                                            </p>

                                                                            {{-- Action Dropdown --}}
                                                                            <div class="dropstart pt-2">
                                                                                <a href="javascript:;"
                                                                                    class="text-secondary"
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
                                                                                                <a href="{{ route('dropbox.force.download', basename($document->file)) }}"
                                                                                                    rel="tooltip"
                                                                                                    title="{{ $document->name }}">
                                                                                                    <h6
                                                                                                        class="text-xs font-weight-normal my-auto">
                                                                                                        View</h6>
                                                                                                </a>
                                                                                            </div>
                                                                                        </div>
                                                                                    </li>
                                                                                    <li>
                                                                                        <div
                                                                                            class="d-flex align-items-center py-1">
                                                                                            <div class="ms-2">
                                                                                                <form
                                                                                                    class="d-inline-block"
                                                                                                    action="{{ route('client-document.destroy', $document->id) }}"
                                                                                                    method="POST">
                                                                                                    @csrf
                                                                                                    @method('DELETE')
                                                                                                    <button type="submit"
                                                                                                        class="dropdown-item show-alert-delete-box px-0 text-bold"
                                                                                                        id="delete">
                                                                                                        Delete
                                                                                                    </button>
                                                                                                </form>
                                                                                            </div>
                                                                                        </div>
                                                                                    </li>
                                                                                </ul>
                                                                            </div>
                                                                        </div>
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

                                                                    <input id="imageUpload" class="mt-2 ms-6 btn"
                                                                        type="file" name="file" required>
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
                                            <div class="tab-pane @if ($activeStage == 21) active @endif "
                                                id="tab_default_2">
                                                <div class="card p-3">
                                                    <div class="col-lg-12 d-flex justify-content-between">

                                                        <div class="col-lg-7">
                                                            <div class="ms-auto my-auto mt-lg-0 mt-4 d-flex gap-2">
                                                                {{-- <div class="ms-auto my-auto">
                                                                <div class="dropdown d-inline">

                                                                   <select name="" style="width: 200px" class="py-2 border-radius-md "
                                                                            data-type="filter"onchange="ajaxCaseFilter(this)">
                                                                            <option selected disabled> Filter Template</option>
                                                                          @foreach (CompletedDocumentList($clientCase->client->id, $clientCase->id) as $temp)
                                                                        <option value="{{ $temp?->gavelDocument->id }}">{{ $temp->name??'' }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                   </div>
                                                                 </div> --}}
                                                                <div class="ms-auto my-auto">
                                                                    <select name="sort" id="sort"
                                                                        style="width: 200px;height:44px"
                                                                        class="py-2 border-radius-md">
                                                                        <option selected disabled>Sort By</option>
                                                                        <option value="asc">A-Z</option>
                                                                        <option value="latest">Latest</option>
                                                                        <option value="oldest">Oldest</option>
                                                                    </select>
                                                                </div>

                                                                <div class="ms-auto my-auto">
                                                                    <input name="sortByDate" id="sortByDate"
                                                                        type="date" style="width: 200px"
                                                                        class="py-2 border-radius-md">
                                                                </div>

                                                                <div class="ms-auto my-auto">
                                                                    <input name="query" id="query" type="text"
                                                                        placeholder="Enter query..." style="width: 200px"
                                                                        class="py-2 border-radius-md">
                                                                </div>

                                                            </div>
                                                            <div id="filterTemplates">
                                                                @foreach (CompletedDocumentList($clientCase->client->id, $clientCase->id) as $document)
                                                                    <div class="d-flex align-items-center justify-content-between mt-2"
                                                                        style="border: 1px solid #efefef; border-radius: 5px; padding: 10px;">
                                                                        {{-- Left: File icon and name --}}
                                                                        <a href="{{ route('dropbox.force.download', basename($document?->gavelDocument->file)) }}"
                                                                            rel="tooltip" title="{{ $document->name }}"
                                                                            class="d-flex align-items-center text-decoration-none">
                                                                            <span
                                                                                class="material-symbols-outlined font-weight-bolder"
                                                                                style="font-size: 35px; color: #00669E;">
                                                                                description
                                                                            </span>
                                                                            <h6 class="my-0 ms-3">
                                                                                {{ Str::limit($document['name'], 50) }}
                                                                            </h6>
                                                                        </a>

                                                                        {{-- Right: Created Date and Action Dropdown --}}
                                                                        <div class="d-flex align-items-center ms-auto">
                                                                            {{-- Created Date --}}
                                                                            <p class="mb-0 me-4 text-sm">
                                                                                {{ $document?->gavelDocument->created_at->format('d-m-Y h:i A') }}
                                                                            </p>

                                                                            {{-- Action Dropdown --}}
                                                                            <div class="dropstart">
                                                                                <a href="javascript:;"
                                                                                    class="text-secondary"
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
                                                                                                <a href="{{ route('dropbox.force.download', basename($document?->gavelDocument->file)) }}"
                                                                                                    rel="tooltip"
                                                                                                    title="{{ $document->name }}">
                                                                                                    <h6
                                                                                                        class="text-xs font-weight-normal my-auto">
                                                                                                        View</h6>
                                                                                                </a>
                                                                                            </div>
                                                                                        </div>
                                                                                    </li>
                                                                                    <li>
                                                                                        <div
                                                                                            class="d-flex align-items-center py-1">
                                                                                            <div class="ms-2">
                                                                                                <form
                                                                                                    class="d-inline-block"
                                                                                                    action="{{ route('client-document.destroy', $document?->gavelDocument->id) }}"
                                                                                                    method="POST">
                                                                                                    @csrf
                                                                                                    @method('DELETE')
                                                                                                    <button type="submit"
                                                                                                        class="dropdown-item px-0 text-bold show-alert-delete-box"
                                                                                                        id="delete">
                                                                                                        Delete
                                                                                                    </button>
                                                                                                </form>
                                                                                            </div>
                                                                                        </div>
                                                                                    </li>
                                                                                </ul>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-5 px-1">

                                                            <form action="{{ route('replace.document.store') }}"
                                                                method="POST" enctype="multipart/form-data">
                                                                @csrf
                                                                <input type="hidden" name="document_type"
                                                                    value="3">
                                                                <input type="hidden" name="case_id"
                                                                    value="{{ $clientCase->id }}">
                                                                <input type="hidden" name="client_id"
                                                                    value="{{ $client->id ?? '' }}">
                                                                <input type="hidden" name="added_by"
                                                                    value="{{ Auth::id() }}">
                                                                <input type="hidden" name="is_signed" value="1">
                                                                <input type="hidden" name="status" value="completed">

                                                                <div class="card  py-2 " style="margin-left: 18px">
                                                                    <div class="row mb-2 px-2">
                                                                        <h6 class="my-0 text-xs">Template<sup
                                                                                class="text-primary ">Note: Only templates
                                                                                that exist in the approved stage are shown
                                                                                here.</sup></h6>
                                                                        <div class="input-group input-group-outline">

                                                                            <select class="form-control" name="id"
                                                                                required>
                                                                                <option value="" selected disabled>
                                                                                    Select Template</option>
                                                                                @forelse (ApprovedDocumentList($clientCase->client->id,$clientCase->id) as $document)
                                                                                    <option
                                                                                        value="{{ $document?->gavelDocument->id }}">
                                                                                        {{ $document['name'] }}</option>
                                                                                @empty
                                                                                    <option value="" disabled>
                                                                                        Templates not exist.</option>
                                                                                @endforelse
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div
                                                                        class="align-items-center justify-content-center row">
                                                                        <div class="row mb-2 px-2">
                                                                            <h6 class="my-0 text-xs">Sign Document<sup
                                                                                    class="text-danger ">*(only pdf
                                                                                    accepted)</sup> </h6>
                                                                            <input id="DeliverablesUpload"
                                                                                class="mt-2 ms-6 btn" type="file"
                                                                                name="file" required="" capture
                                                                                accept=".pdf">
                                                                        </div>
                                                                        <!-- <img src="./assets/img/kal-visuals-square.jpg" class="avatar"> -->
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
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--Task Add Model-->
    <div class="modal fade" id="task_adding" style="display: none" tabindex="-1" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5>Add New Task</h5>
                    <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="pt-4 modal-body">
                    <form action="{{ route('admin.task.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="case_id" value="{{ $clientCase->id }}" />
                        <input type="hidden" id="task_stage" name="task_stage">
                        <div hidden>
                            <div class="input-group input-group-static mb-4">
                                <label>Task Assignee</label>
                                <input class="form-control" placeholder="Task Title" id="jkanban-task-title"
                                    type="text">
                            </div>
                            <div class="input-group input-group-static mb-4">
                                <label>Task Assignee</label>
                                <input class="form-control" placeholder="User" id="jkanban-task-assignee"
                                    type="text">
                            </div>
                            <div class="input-group input-group-static">
                                <textarea class="form-control" placeholder="Task Description" id="jkanban-task-description" rows="4"></textarea>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3"><b>Heading</b></div>
                            <div class="col-md-9  d-flex pb-3">
                                <i class="fa fa-header" aria-hidden="true"
                                    style="padding-right: 10px;font-size:28px;padding-top: 8px;"></i>
                                <div for="field" class="input-group input-group-outline  ">
                                    <input type="heading" name="title" class="form-control"
                                        placeholder="Sample case 01" required>
                                </div>
                            </div>
                            {{-- <div class="col-12">
               <h5><b>Sample case 01</b></h5>
            </div> --}}
                            <div class="col-md-3">
                                <p>Assign By</p>
                            </div>
                            <div class="col-md-9 d-flex pb-3">
                                <i class="fa fa-calendar-check-o" aria-hidden="true"
                                    style="padding-right: 10px;font-size:28px;padding-top: 8px;"></i>
                                <div for="field" class="input-group input-group-outline  ">
                                    <input type="text" readonly value="{{ Auth::user()->full_name }}"
                                        class="form-control">
                                    <input type="hidden" name="assign_by" value="{{ Auth::id() }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <p> Assign To</p>
                            </div>
                            <div class="col-md-9 d-flex pb-3">
                                <i class="fa fa-user" aria-hidden="true"
                                    style="padding-right: 10px;font-size:28px;padding-top: 8px;"></i>
                                <div for="field" class="input-group input-group-outline  ">
                                    <select class=" form-control" name="assign_to">
                                        <option value="" disabled selected>Select Assignee</option>
                                        <option value="{{ $clientCase->manager_id }}">
                                            {{ $clientCase->manager->full_name }} - (Manager)</option>
                                        <option value="{{ $clientCase->advisor_id }}">
                                            {{ $clientCase->advisor->full_name }} - (Advisor)</option>
                                        <option value="{{ $clientCase->attorney_id }}">
                                            {{ $clientCase->attorney->full_name }} - (Attorney)</option>
                                        <option value="{{ $clientCase->client_id }}">{{ $clientCase->client->firt_name }}
                                            {{ $clientCase->client->last_name }} - (Client)</option>
                                    </select>
                                </div>

                            </div>
                            <div class="col-md-3">
                                <p>Due Date</p>
                            </div>
                            <div class="col-md-9  d-flex pb-3">
                                <i class="fa fa-calendar-o" aria-hidden="true"
                                    style="padding-right: 10px;font-size:28px;padding-top: 8px;"></i>
                                <div for="field" class="input-group input-group-outline  ">
                                    <input type="date" name="due_date" class="form-control  date_picker">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <p>Description</p>
                            </div>
                            <div class="col-md-9">
                                <div for="field" class="input-group input-group-outline  ">
                                    <textarea name="description" class="form-control" rows="5" placeholder="Description"></textarea>
                                </div>
                            </div>

                        </div>
                        <div class="modal-footer ">
                            <button type="submit" style="margin-bottom:0px ;    margin-top: 4px;"
                                data-bs-dismiss="modal" aria-label="Close"
                                class="btn btn-sm py-2  btn_base_color text-white">Submit </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
    <!-- Kanban task modal!-->

    <div class="modal fade" id="jkanban-info-modal" style="display: none" tabindex="-1" role="dialog">
        <div class="modal-dialog" id="getmodalbody">

        </div>

    </div>

    </div>
    <!-- ------------------------------------------------------------------edit Case --------------------------------------------------------------------- -->
    <div class="modal fade" id="editCaseModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document" id="getcasemodalbody">
        </div>
    </div>
@endsection

@section('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    {{-- <script>
        function ajaxCaseFilter(event) {

            var tempId = $(event).val();

            var id = {{ $clientCase->id ?? '' }};

            var url = "{{ route('common.ajax.templates.filter') }}";
            $.ajax({
                type: 'get',
                url: url,
                data: {
                    caseId: id,
                    tempId: tempId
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
    </script> --}}
    <!------->
    <script>
        $(document).ready(function() {
            let caseId = {{ $clientCase->id ?? 'null' }};
            let debounceTimer;

            function fetchFilteredTemplates() {
                let sort = $('#sort').val();
                let sortByDate = $('#sortByDate').val();
                let query = $('#query').val();

                $.ajax({
                    url: "{{ route('common.complete.template.filter') }}",
                    method: "GET",
                    data: {
                        case_id: caseId,
                        sort: sort,
                        sortByDate: sortByDate,
                        query: query,
                    },
                    beforeSend: function() {
                        // Optional: Show loading spinner or disable inputs
                    },
                    success: function(response) {
                        $('#filterTemplates').html(response
                            .html); // Assuming partial blade HTML is returned
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                        toastr.error("Failed to filter templates. Try again.");
                    }
                });
            }

            // Listen to changes with debounce for better UX
            $('#sort, #sortByDate, #query').on('input change', function() {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(fetchFilteredTemplates, 300); // debounce delay
            });
        });
    </script>

    <!--Edit Case-->
    <script>
        function editCase(id) {

            var url = "{{ route('cases.edit', ':id') }}";
            url = url.replace(':id', id);
            $.ajax({
                type: 'get',
                url: url,
                success: function(result) {

                    console.log(result);
                    $('#editCaseModal').modal('show');
                    $("#getcasemodalbody").html(result);
                },
                error: function(error) {
                    //   console.log('asd');
                    // console.log(error);
                }
            });
        };
    </script>
    <script>
        if (document.getElementById('products-list')) {
            const dataTableSearch = new simpleDatatables.DataTable("#products-list", {
                searchable: true,
                fixedHeight: false,
                perPage: 5
            });

            document.querySelectorAll(".export").forEach(function(el) {
                el.addEventListener("click", function(e) {
                    var type = el.dataset.type;

                    var data = {
                        type: type,
                        filename: "material-" + type,
                    };

                    if (type === "csv") {
                        data.columnDelimiter = "|";
                    }

                    dataTableSearch.export(data);
                });
            });
        };

        // $(".nav-tabs .nav-link").on('click', function() {
        //     let dataText = $(this).attr('data-text');
        //     $('.tabs_text').text(dataText);
        // })
    </script>
    <script>
        function AddTask(stage) {


            $('#task_stage').val(stage);
            $('#task_adding').modal('show');
        }
    </script>
    <script>
        $(document).on('click', '.showTaskAjax', function() {
            var id = $(this).data('id');
            var url = "{{ route('admin.task.edit', ':id') }}";
            url = url.replace(':id', id);
            $.ajax({
                type: 'get',
                url: url,
                success: function(result) {
                    console.log(result);
                    $('#jkanban-info-modal').modal('show');
                    $("#getmodalbody").html(result);
                },
                error: function(error) {
                    //   console.log('asd');
                    console.log(error);
                }
            });
        });

        $('#jkanban-info-modal').on('hidden.bs.modal', function() {
            console.log('asd')
            $(this).removeData('bs.modal');
        });

        $(document).on("submit", "#chat_form", function(e) {
            e.preventDefault();
            let message = $("#chat_message").val();

            // var today = new Date();
            // var date = today.getFullYear()+'-'+(today.getMonth()+1)+'-'+today.getDate();
            // var time = today.getHours() + ":" + today.getMinutes() + ":" + today.getSeconds();
            var dt = new Date();
            var h = dt.getHours(),
                m = dt.getMinutes();
            var _time = (h > 12) ? (h - 12 + ':' + m + ' PM') : (h + ':' + m + ' AM');
            var date = (dt.getMonth() + 1) + '/' + dt.getDate() + '/' + dt.getFullYear();
            var fullDateTime = date + ' ' + _time;

            // if (chat_type != 1) {
            //     fullDateTime = _time
            // }

            console.log("Message >>>>>>>>>>>", message)

            let messageAppend = '';
            messageAppend += '<div class= "row mb-2 binnacleAddAppned">';
            messageAppend += '<div class= "col-2 mt-2 p-1 order-10" >';
            messageAppend +=
                '<span class="p-2 rounded-circle bg-primary text-white" > {{ ucfirst(Auth::user()->full_name[0] ? Auth::user()->full_name[0] : '') }} </span></div> ';
            messageAppend +=
                '<div class= "col-10 order-2" style = "background: #eeeeee;border-radius: 10px; " > ';
            messageAppend += '<class= "mb-0 pb-0" >';
            messageAppend += '<span style="font-size: 14px;"><b>';
            messageAppend += '{{ ucfirst(Auth::user()->full_name) }}';
            messageAppend += '</b></span>';
            messageAppend += '<span class= "text-lowercase" style="float:right;font-size: 14px;"><b>';
            messageAppend += fullDateTime;
            messageAppend += '</b></span> </p>';
            messageAppend +=
                '<p class="mb-0 pb-0 mt-0 pt-0" style="line-height: 20px;margin-top:5px;font-size: 12px;">';

            if (message != null) {
                messageAppend += message;

            }
            // messageAppend += '</p>';

            messageAppend += '</p></div></div>';


            console.log(messageAppend);
            $(".getMessage").append(messageAppend);
            // url = APP_URL + "/casemanager/task-comment-store";
            var url = "{{ route('admin.task.comment.store') }}";
            $('#chat_btn').attr('disabled', true);
            $.ajax({
                url: url,
                type: "post",
                data: new FormData(this),
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(result) {
                    $('#chat_btn').prop('disabled', false);
                    $("#chat_message").val("");
                    // $(".binnacleAddAppned").remove();

                    $('#chat_file').val('').closest('label').attr('data-original-title',
                            'Attach file')
                        .attr('title', 'Attach file');
                    // $(".getMessage").empty();

                },
                error: function(result) {
                    $('#chat_btn').prop('disabled', false);
                    if (result.status ==
                        422) { // when status code is 422, it's a validation issue
                        $.each(result.responseJSON.errors, function(i, error) {
                            toastr.error(error);
                        });
                    } else
                        toastr.error(result.error);
                    // toastr.error('{{ __('header.something_went_wrong') }}');
                }
            });
        });
        $('#chat_file').on('change', function(e) {
            var filename = e.target.files[0].name;
            $(this).closest('label').attr('data-original-title', filename).attr('title', filename);
        });


        function getTime(date_time) {
            date_time = new Date(date_time);
            return date_time.toLocaleString('en-US', {
                hour: 'numeric',
                minute: 'numeric',
                hour12: true,
                timeZone: 'America/New_York',
            })
        }

        function getDateTime(date_time) {
            date_time = new Date(date_time);
            return date_time.toLocaleString('en-US', {
                month: 'short',
                day: 'numeric',
                year: 'numeric',
                hour: 'numeric',
                minute: 'numeric',
                hour12: true,
                timeZone: 'America/New_York',
            });
        }
    </script>

    <!--*********************Kanban******-----!-->
    <script>
        const DOMstrings = {
            stepsBtnClass: 'multisteps-form__progress-btn',
            stepsBtns: document.querySelectorAll(`.multisteps-form__progress-btn`),
            stepsBar: document.querySelector('.multisteps-form__progress'),
            stepsForm: document.querySelector('.multisteps-form__form'),
            stepsFormTextareas: document.querySelectorAll('.multisteps-form__textarea'),
            stepFormPanelClass: 'multisteps-form__panel',
            stepFormPanels: document.querySelectorAll('.multisteps-form__panel'),
            stepPrevBtnClass: 'js-btn-prev',
            stepNextBtnClass: 'js-btn-next'
        };


        //remove class from a set of items
        const removeClasses = (elemSet, className) => {

            elemSet.forEach(elem => {

                elem.classList.remove(className);

            });

        };

        //return exect parent node of the element
        const findParent = (elem, parentClass) => {

            let currentNode = elem;

            while (!currentNode.classList.contains(parentClass)) {
                currentNode = currentNode.parentNode;
            }

            return currentNode;

        };

        //get active button step number
        const getActiveStep = elem => {
            return Array.from(DOMstrings.stepsBtns).indexOf(elem);
        };

        //set all steps before clicked (and clicked too) to active
        const setActiveStep = activeStepNum => {

            //remove active state from all the state
            removeClasses(DOMstrings.stepsBtns, 'js-active');

            //set picked items to active
            DOMstrings.stepsBtns.forEach((elem, index) => {

                if (index == activeStepNum) {
                    elem.classList.add('js-active');
                }

            });
        };

        //get active panel
        const getActivePanel = () => {

            let activePanel;

            DOMstrings.stepFormPanels.forEach(elem => {

                if (elem.classList.contains('js-active')) {

                    activePanel = elem;

                }

            });

            return activePanel;

        };

        //open active panel (and close unactive panels)
        const setActivePanel = activePanelNum => {

            //remove active class from all the panels
            removeClasses(DOMstrings.stepFormPanels, 'js-active');

            //show active panel
            DOMstrings.stepFormPanels.forEach((elem, index) => {
                if (index === activePanelNum) {

                    elem.classList.add('js-active');

                    setFormHeight(elem);

                }
            });

        };

        //set form height equal to current panel height
        const formHeight = activePanel => {

            const activePanelHeight = activePanel.offsetHeight;

            DOMstrings.stepsForm.style.height = `${activePanelHeight}px`;

        };

        const setFormHeight = () => {
            const activePanel = getActivePanel();

            formHeight(activePanel);
        };

        //STEPS BAR CLICK FUNCTION
        DOMstrings.stepsBar.addEventListener('click', e => {

            //check if click target is a step button
            const eventTarget = e.target;

            if (!eventTarget.classList.contains(`${DOMstrings.stepsBtnClass}`)) {
                return;
            }

            //get active button step number
            const activeStep = getActiveStep(eventTarget);

            //set all steps before clicked (and clicked too) to active
            setActiveStep(activeStep);

            //open active panel
            setActivePanel(activeStep);
        });

        //PREV/NEXT BTNS CLICK
        DOMstrings.stepsForm.addEventListener('click', e => {

            const eventTarget = e.target;

            //check if we clicked on `PREV` or NEXT` buttons
        if (!(eventTarget.classList.contains(`${DOMstrings.stepPrevBtnClass}`) || eventTarget.classList
                .contains(`${DOMstrings.stepNextBtnClass}`))) {
            return;
        }

        //find active panel
        const activePanel = findParent(eventTarget, `${DOMstrings.stepFormPanelClass}`);

        let activePanelNum = Array.from(DOMstrings.stepFormPanels).indexOf(activePanel);

        //set active step and active panel onclick
        if (eventTarget.classList.contains(`${DOMstrings.stepPrevBtnClass}`)) {
                activePanelNum--;

            } else {

                activePanelNum++;

            }

            setActiveStep(activePanelNum);
            setActivePanel(activePanelNum);

        });

        //SETTING PROPER FORM HEIGHT ONLOAD
        window.addEventListener('load', setFormHeight, false);

        //SETTING PROPER FORM HEIGHT ONRESIZE
        window.addEventListener('resize', setFormHeight, false);
    </script>
    <script>
        $(document).ready(function() {

            var current_fs, next_fs, previous_fs;

            // No BACK button on first screen
            if ($(".show").hasClass("first-screen")) {
                $(".prev").css({
                    'display': 'none'
                });
            }

            // Next button
            $(".next-button").click(function() {

                current_fs = $(this).parent().parent();
                next_fs = $(this).parent().parent().next();

                $(".prev").css({
                    'display': 'block'
                });

                $(current_fs).removeClass("show");
                $(next_fs).addClass("show");

                $("#progressbar li").eq($(".card2").index(next_fs)).addClass("active");

                current_fs.animate({}, {
                    step: function() {

                        current_fs.css({
                            'display': 'none',
                            'position': 'relative'
                        });

                        next_fs.css({
                            'display': 'block'
                        });
                    }
                });
            });

            // Previous button
            $(".prev").click(function() {

                current_fs = $(".show");
                previous_fs = $(".show").prev();

                $(current_fs).removeClass("show");
                $(previous_fs).addClass("show");

                $(".prev").css({
                    'display': 'block'
                });

                if ($(".show").hasClass("first-screen")) {
                    $(".prev").css({
                        'display': 'none'
                    });
                }

                $("#progressbar li").eq($(".card2").index(current_fs)).removeClass("active");

                current_fs.animate({}, {
                    step: function() {

                        current_fs.css({
                            'display': 'none',
                            'position': 'relative'
                        });

                        previous_fs.css({
                            'display': 'block'
                        });
                    }
                });
            });

        });
    </script>
    <script>
        function completeAlert(val) {
            toastr.warning('The task is already completed!');
        }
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
    <script>
        $(document).ready(function() {
            $('.nav-tabs .nav-link').on('click', function() {
                let newStage = $(this).data('stage'); // gets the data-stage="X" value

                if (newStage !== undefined) {
                    let currentUrl = window.location.href;
                    let newUrl = currentUrl.replace(/\/([^\/]*)$/, '/' + newStage);

                    // Update the browser URL without reload
                    window.history.replaceState({}, '', newUrl);
                }
            });
        });
    </script>
@endsection
