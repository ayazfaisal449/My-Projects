@extends('layouts.portal.master')
@section('title')
    Communication
@endsection
@section('type')
    Patient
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

        @media (max-width: 768px) {
            .row {
                flex-direction: column;
            }
            .col-auto, .col {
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
            h6, p {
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

        .dropdown-submenu {
            position: relative;
        }

        .dropdown-submenu .dropdown-menu {
            top: 0;
            left: 100%;
            margin-top: -0.5rem;
            display: none;
            position: absolute;
        }

        .dropdown-submenu:hover .dropdown-menu {
            display: block;
        }

        .unread-message {
            background-color: #f8f9fa;
            font-weight: bold;
        }

        .message-time {
            font-size: 0.8rem;
            color: #6c757d;
        }

        .message-content {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 200px;
        }

        .attachment-badge {
            background-color: #e9ecef;
            border-radius: 10px;
            padding: 2px 8px;
            font-size: 0.75rem;
            margin-right: 5px;
        }

        .active-conversation {
            background-color: #e9f5ff;
            border-left: 3px solid #1F36C7;
        }

        .message-container {
            max-height: 500px;
            overflow-y: auto;
        }

        .message-container {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .message {
            max-width: 70%;
            padding: 10px;
            border-radius: 10px;
        }

        .sent {
            align-self: flex-end;
            background: #dcf8c6;
        }

        .received {
            align-self: flex-start;
            background: #ffffff;
        }

        .message-header {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 5px;
        }

        .avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
        }
    </style>

    <style>
        .blink-circle {
            background-color: #28a745;
            animation: blink 1s infinite;
            box-shadow: 0 0 5px rgba(40, 167, 69, 0.8);
        }

        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.4; }
        }
    </style>
    
@endsection

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div><img src="{{ asset('portal/assets/img/Communication gray.png') }}" class="mx-1" /></div>
            <li class="breadcrumb-item text-dark mt-1 text-sl" aria-current="page">
                Communication
            </li>
            <li class="breadcrumb-item text-dark mt-1 text-sl" aria-current="page">
                Communication
            </li>
        </ol>
    </nav>
@endsection

@section('content')

    @if (session('success'))
        <div class="alert alert-success alert-dismissible text-white" role="alert">
            <span class="text-sm"><b>Success!</b> {{ session('success') ?? 'Success' }}</span>
            <button type="button" class="btn-close text-lg py-3 opacity-10" data-bs-dismiss="alert"
                aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible text-white" role="alert">
            <span class="text-sm"><b>Error!</b> {{ session('error') ?? 'Error' }}</span>
            <button type="button" class="btn-close text-lg py-3 opacity-10" data-bs-dismiss="alert"
                aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="container-fluid py-2">
        <div class="row card py-2 px-2 mx-2">
            {{-- <div class="col-md-3">
                <div class="nav flex-row nav-pills my-3 v-links p-1" id="v-pills-tab" role="tablist"
                    aria-orientation="horizontal">
                    <a href="{{ route('doctor.communication.index', ['type' => 'email']) }}"
                       class="nav-link h-navlinks py-2 v-links my-0 {{ $active_tab === 'email' ? 'active' : '' }}">
                        <span class="nav-link1 d-flex align-items-center px-0 mx-0">
                            Email
                        </span>
                    </a>
                    <a href="{{ route('doctor.communication.index', ['type' => 'sms']) }}"
                       class="nav-link h-navlinks py-2 v-links my-0 px-3 {{ $active_tab === 'sms' ? 'active' : '' }}">
                        <span class="nav-link1 d-flex align-items-center px-0 mx-0">
                            SMS
                        </span>
                    </a>
                </div>
            </div> --}}

            <div class="row col-md-12">
            <!-- Left Side: Email & SMS -->
                <div class="col-md-4">
                    <div class="nav flex-row nav-pills my-3 v-links p-1" id="v-pills-tab" role="tablist"
                        aria-orientation="horizontal">
                        <a href="{{ route('doctor.communication.index', ['type' => 'email']) }}"
                            class="nav-link h-navlinks py-2 v-links my-0 {{ $active_tab === 'email' ? 'active' : '' }}">
                            <span class="nav-link1 d-flex align-items-center px-0 mx-0">
                                Email
                            </span>
                        </a>
                        <a href="{{ route('doctor.communication.index', ['type' => 'sms']) }}"
                            class="nav-link h-navlinks py-2 v-links my-0 px-3 {{ $active_tab === 'sms' ? 'active' : '' }}">
                            <span class="nav-link1 d-flex align-items-center px-0 mx-0">
                                SMS
                            </span>
                        </a>
                    </div>
                </div>

                <!-- Right Side: New Chat Button -->
                <div class="flex-row nav-pills col-md-8 d-flex justify-content-end align-items-center my-3">

                    <a href="#"
                        class="nav-link h-navlinks text-white px-3"
                        style="background-color: #22C7B8;"
                        data-bs-toggle="modal"
                        data-bs-target="#newChatModal">
                        <span class="nav-link1 d-flex align-items-center px-0 mx-0">
                            New Chat
                        </span>
                        </a>
                </div>
            </div>
            <div class="col-md-12 m-auto">
                <div class="tab-content" id="v-pills-tabContent">
                    <!-- Email Tab -->
                    <div class="tab-pane fade {{ $active_tab === 'email' ? 'show active' : '' }}" id="v-pills-home" role="tabpanel"
                        aria-labelledby="v-pills-home-tab">
                        <div class="card mt-3 card-body" style="background-color: #FCFCFC;">
                            <div class="row mt-1 mx-1">
                                <div class="col-md-12 col-sm-12 col-lg-4 p-0 border-radius-lg" style="border: 1px solid #cbcbcb;">
                                    <div class="overflow-auto overflow-x-hidden mb-5 mb-lg-0">
                                        <div class="card-header p-3" style="background-color: #FCFCFC;">
                                            <div class="dropdown">
                                                {{-- <button type="button"
                                                    class="nav-link px-2 py-2 w-100 text-start btn btn-outline-secondary align-items-start"
                                                    id="dropdownMenuAccount" data-bs-toggle="dropdown" aria-expanded="false">
                                                    Select
                                                    <img src="{{ asset('portal/assets/img/down-arrow-white.svg') }}"
                                                        alt="down-arrow" class="arrow ms-1 d-lg-block d-none">
                                                    <img src="{{ asset('portal/assets/img/down-arrow-dark.svg')}}"
                                                        alt="down-arrow" class="arrow ms-1 d-lg-none d-block">
                                                </button> --}}
                                                <div class="dropdown-menu dropdown-menu-animation dropdown-md border-radius-xl p-3 mt-0 mt-lg-3"
                                                    aria-labelledby="dropdownMenuAccount">
                                                    <div class="d-none d-lg-flex">
                                                        <div class="col-12 ps-0 d-flex justify-content-center flex-column">
                                                            {{-- <ul class="list-group">
                                                                <li class="nav-item dropdown dropdown-hover dropdown-subitem list-group-item border-0 p-0">
                                                                    <a class="dropdown-item border-radius-md ps-3 d-flex align-items-center mb-1 text-dark"
                                                                        id="dropdownSignIn">
                                                                        <span>Hospitals</span>
                                                                        <img src="{{ asset('portal/assets/img/down-arrow.svg') }}"
                                                                            alt="down-arrow" class="arrow ms-auto">
                                                                    </a>
                                                                    <div class="dropdown-menu mt-0 py-3 px-2"
                                                                        aria-labelledby="dropdownSignIn">
                                                                        <a class="dropdown-item ps-3 border-radius-md mb-1" href="#">
                                                                            <label>
                                                                                <input type="checkbox" value="1"
                                                                                    name="ms1" class="me-2" /> All Hospitals
                                                                            </label>
                                                                        </a>
                                                                        @foreach($conversations->filter(function($conv) {
                                                                            return $conv->lastMessage && $conv->lastMessage->type === 'email';
                                                                        })->flatMap->communications->where('receiver_type', 'hospital')->pluck('receiver')->unique() as $hospital)
                                                                            <a class="dropdown-item ps-3 border-radius-md mb-1" href="#">
                                                                                <label>
                                                                                    <input type="checkbox" value="{{ $hospital->id }}"
                                                                                        name="ms1" class="me-2" /> {{ $hospital->name }}
                                                                                </label>
                                                                            </a>
                                                                        @endforeach
                                                                    </div>
                                                                </li>
                                                                <li class="nav-item dropdown dropdown-hover dropdown-subitem list-group-item border-0 p-0">
                                                                    <a class="dropdown-item border-radius-md ps-3 d-flex align-items-center mb-1 text-dark"
                                                                        id="dropdownSignUp">
                                                                        <span>Patients</span>
                                                                        <img src="{{ asset('portal/assets/img/down-arrow.svg') }}"
                                                                            alt="down-arrow" class="arrow ms-auto">
                                                                    </a>
                                                                    <div class="dropdown-menu mt-0 py-3 px-2"
                                                                        aria-labelledby="dropdownSignUp">
                                                                        <a class="dropdown-item ps-3 border-radius-md mb-1" href="#">
                                                                            <label>
                                                                                <input type="checkbox" value="1"
                                                                                    name="ms1" class="me-2" /> Pharmacies
                                                                            </label>
                                                                        </a>
                                                                        <a class="dropdown-item ps-3 border-radius-md mb-1" href="#">
                                                                            <label>
                                                                                <input type="checkbox" value="1"
                                                                                    name="ms1" class="me-2" /> Laboratories
                                                                            </label>
                                                                        </a>
                                                                    </div>
                                                                </li>
                                                            </ul> --}}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="input-group">
                                                <span class="input-group-text text-body"><i class="fas fa-search" aria-hidden="true"></i></span>
                                                <input type="text" class="form-control" placeholder="Search messages..." id="messageSearch">
                                            </div>
                                        </div>
                                        <div class="row ms-2" style="border-bottom: 2px solid #A1A1A1;">
                                            <div class="row gap-4">
                                                {{-- <li class="nav-item d-flex align-items-center me-3 col-md-3 d-block" onclick="setActive(this)">
                                                    <a href="#" class="nav-link" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                                        All <i class="fa fa-angle-down" aria-hidden="true"></i>
                                                    </a>
                                                    <ul class="dropdown-menu dropdown-menu-end px-2 py-3 me-sm-3 mt-n1" aria-labelledby="dropdownMenuButton">
                                                        <li class="mb-2">
                                                            <a class="dropdown-item border-radius-md" href="#">
                                                                <div class="d-flex flex-column justify-content-center">
                                                                    <h6 class="text-sm font-weight-normal ms-3 mb-1">
                                                                        <span class="font-weight-bold">All</span>
                                                                    </h6>
                                                                </div>
                                                            </a>
                                                            <a class="dropdown-item border-radius-md" href="#">
                                                                <div class="d-flex flex-column justify-content-center">
                                                                    <h6 class="text-sm font-weight-normal ms-3 mb-1">
                                                                        <span class="font-weight-bold">Assigned to me</span>
                                                                    </h6>
                                                                </div>
                                                            </a>
                                                            <a class="dropdown-item border-radius-md" href="#">
                                                                <div class="d-flex flex-column justify-content-center">
                                                                    <h6 class="text-sm font-weight-normal ms-3 mb-1">
                                                                        <span class="font-weight-bold">Hospitals</span>
                                                                    </h6>
                                                                </div>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </li> --}}
                                                {{-- <li class="nav-item d-flex align-items-center me-3 col-md-3 d-block" onclick="setActive(this)">
                                                    <a href="#" class="nav-link" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                                        Sent <i class="fa fa-angle-down" aria-hidden="true"></i>
                                                    </a>
                                                    <ul class="dropdown-menu dropdown-menu-end px-2 py-3 me-sm-3 mt-n1" aria-labelledby="dropdownMenuButton">
                                                        <li class="mb-2">
                                                            <a class="dropdown-item border-radius-md" href="#">
                                                                <div class="d-flex flex-column justify-content-center">
                                                                    <h6 class="text-sm font-weight-normal ms-3 mb-1">
                                                                        <span class="font-weight-bold">All Sent</span>
                                                                    </h6>
                                                                </div>
                                                            </a>
                                                            <a class="dropdown-item border-radius-md" href="#">
                                                                <div class="d-flex flex-column justify-content-center">
                                                                    <h6 class="text-sm font-weight-normal ms-3 mb-1">
                                                                        <span class="font-weight-bold">Assigned to me</span>
                                                                    </h6>
                                                                </div>
                                                            </a>
                                                            <a class="dropdown-item border-radius-md" href="#">
                                                                <div class="d-flex flex-column justify-content-center">
                                                                    <h6 class="text-sm font-weight-normal ms-3 mb-1">
                                                                        <span class="font-weight-bold">Hospitals</span>
                                                                    </h6>
                                                                </div>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </li> --}}
                                                {{-- <li class="nav-item d-flex align-items-center me-3 col-md-3 d-block" onclick="setActive(this)">
                                                    <a href="#" class="nav-link" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                                        Failed <i class="fa fa-angle-down" aria-hidden="true"></i>
                                                    </a>
                                                    <ul class="dropdown-menu dropdown-menu-end px-2 py-3 me-sm-3 mt-n1" aria-labelledby="dropdownMenuButton">
                                                        <li class="mb-2">
                                                            <a class="dropdown-item border-radius-md" href="#">
                                                                <div class="d-flex flex-column justify-content-center">
                                                                    <h6 class="text-sm font-weight-normal ms-3 mb-1">
                                                                        <span class="font-weight-bold">All Failed</span>
                                                                    </h6>
                                                                </div>
                                                            </a>
                                                            <a class="dropdown-item border-radius-md" href="#">
                                                                <div class="d-flex flex-column justify-content-center">
                                                                    <h6 class="text-sm font-weight-normal ms-3 mb-1">
                                                                        <span class="font-weight-bold">Assigned to me</span>
                                                                    </h6>
                                                                </div>
                                                            </a>
                                                            <a class="dropdown-item border-radius-md" href="#">
                                                                <div class="d-flex flex-column justify-content-center">
                                                                    <h6 class="text-sm font-weight-normal ms-3 mb-1">
                                                                        <span class="font-weight-bold">Hospitals</span>
                                                                    </h6>
                                                                </div>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </li> --}}
                                            </div>
                                        </div>
                                        <div class="card-body p-3" id="contacts">
                                            @php
                                                $emailConversations = $conversations->filter(function($conv) {
                                                    return $conv->lastMessage && $conv->lastMessage?->type === 'email';
                                                });
                                            @endphp

                                            @forelse($emailConversations as $conversation)
                                                @php
                                                    $lastMessage = $conversation->lastMessage;
                                                    $otherUser = $lastMessage->sender_id == auth()->id()
                                                        ? $lastMessage->receiver
                                                        : $lastMessage->sender;
                                                    $isUnread = $lastMessage->receiver_id == auth()->id()
                                                        && is_null($lastMessage->read_at);
                                                @endphp
                                                <a href="{{ route('doctor.communication.index', ['type' => 'email', 'conversation_id' => $conversation->id]) }}"
                                                   class="contact d-block p-2 {{ $isUnread ? 'unread-message' : '' }} {{ $active_conversation && $active_conversation->id == $conversation->id ? 'active-conversation' : '' }}">
                                                    <p class="text-end message-time">
                                                        {{ $lastMessage->created_at?->format('H:i') }}
                                                    </p>
                                                    @if($lastMessage->receiver_id == auth()->id() && $lastMessage->read_at == null)
                                                        <button class="btn p-0 bg-success rounded-circle d-inline-flex align-items-center justify-content-center blink-circle"
                                                                style="width: 10px; height: 10px; background-color: #12df41; font-size: 10px;top:15px;left:25px">
                                                        </button>
                                                    @endif
                                                    <div class="row">
                                                        <div class="col-md-1 p-3 mt-n4">
                                                            <img alt="Image" src="{{ $otherUser->getUserPic() ?? asset('portal/assets/img/team-2.jpg') }}"
                                                                class="avatar rounded-circle shadow">
                                                        </div>
                                                        <div class="col-md-5 ms-3 p-3 mt-n4">
                                                            <div class="justify-content-between align-items-center">
                                                                <h6 class="mb-0">{{ $otherUser?->first_name .' '. $otherUser?->last_name ?? 'Unknown User' }}</h6>
                                                                <p class="mb-0 text-sm message-content">
                                                                    {!! Str::limit($lastMessage->content, 10) !!}
                                                                </p>
                                                                @if($lastMessage->attachments?->count() > 0)
                                                                    <span class="attachment-badge">
                                                                        <i class="fas fa-paperclip"></i> {{ $lastMessage->attachments?->count() }}
                                                                    </span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </a>
                                                <hr class="horizontal dark" />
                                            @empty
                                                <div class="text-center py-4">
                                                    <p>No email conversations found</p>
                                                </div>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12 col-sm-12 col-lg-8 border-radius-lg" id="chat-window">
                                    @if($active_conversation && $active_tab === 'email')
                                        <div id="chat-window-one" style="display: block;">
                                            <div class="">
                                                <div class="card-header p-0 position-relative mt-2 mx-3 z-index-2 bg-transparent">
                                                    <div class="row">
                                                        <div class="col-12 d-flex justify-content-between">
                                                            <h6>{{ $active_conversation->lastMessage?->subject ?? 'No subject' }}</h6>
                                                            <i class="fa fa-ellipsis-v" aria-hidden="true"></i>
                                                        </div>
                                                    </div>
                                                    <hr class="horizontal dark my-2" />
                                                </div>

                                                <div class="card-body overflow-auto message-container">
                                                    @foreach($active_conversation->communications as $message)
                                                        <div class="message {{ $message->sender_id == auth()->id() ? 'sent' : 'received' }}">
                                                            <div class="message-header">
                                                                <img src="{{ $message->sender->getUserPic() ?? asset('portal/assets/img/team-2.jpg') }}"
                                                                    class="avatar" />
                                                                <h6>{{ $message->sender?->first_name .' '. $message->sender?->last_name ?? 'Unknown Sender' }}</h6>
                                                            </div>
                                                            <div class="message-body">
                                                                {!! $message->content !!}
                                                            </div>
                                                            <div class="message-footer">
                                                                <small class="message-time">{{ $message->created_at?->format('m-d-Y H:i') }}</small>
                                                            </div>
                                                            @if($message->attachments?->count() > 0)
                                                                <div class="attachments mt-2">
                                                                    @foreach($message->attachments as $attachment)
                                                                        <div class="attachment">
                                                                            <a href="{{ route('doctor.communication.download', $attachment->id) }}" target="_blank">
                                                                                <i class="fas fa-paperclip me-1"></i>
                                                                                {{ $attachment->original_name }}
                                                                            </a>
                                                                        </div>
                                                                    @endforeach
                                                                </div>
                                                            @endif
                                                        </div>
                                                    @endforeach
                                                </div>

                                                <div class="mt-3">
                                                    <form action="{{ route('doctor.communication.reply', $active_conversation->id) }}" method="POST" enctype="multipart/form-data" id="emailForm">
                                                        @csrf
                                                        <input type="hidden" name="type" value="email">

                                                        @php
                                                            $firstMessage = $active_conversation->communications?->first();
                                                            $otherUser = ($firstMessage->sender_id == auth()->id())
                                                                ? $firstMessage->receiver
                                                                : $firstMessage->sender;
                                                        @endphp

                                                        <input type="hidden" name="receiver_id" value="{{ $otherUser->id }}">
                                                        <input type="hidden" name="receiver_type" value="{{ $otherUser->type }}">
                                                        <input type="hidden" name="conversation_id" value="{{ $active_conversation->id }}">

                                                        @if($active_conversation->lastMessage?->subject)
                                                            <input type="hidden" name="subject" value="{{ $active_conversation->lastMessage?->subject }}">
                                                        @endif

                                                        <div id="editor-one"></div>
                                                        <input type="hidden" name="content" id="editorContent">

                                                        <div class="mt-2">
                                                            <input type="file" name="attachments[]" multiple class="form-control mb-2">
                                                            <button type="submit" class="btn btn-info mb-0 ms-2">
                                                                <i class="ni ni-send"></i> Send Reply
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @elseif($active_tab === 'email')
                                        <div class="d-flex justify-content-center align-items-center h-100">
                                            <div class="text-center">
                                                <i class="fas fa-envelope fa-4x text-muted mb-3"></i>
                                                <h5>Select an email to view messages</h5>
                                                <p class="text-muted">Click on a conversation from the list to view its contents</p>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SMS Tab -->
                    <div class="tab-pane fade {{ $active_tab === 'sms' ? 'show active' : '' }}" id="v-pills-Vaccine" role="tabpanel"
                        aria-labelledby="v-pills-Vaccine-tab">
                        <div class="card mt-3 card-body" style="background-color: #FCFCFC;">
                            <div class="row mt-1 mx-1">
                                <div class="col-md-12 col-sm-12 col-lg-4 p-0 border-radius-lg" style="border: 1px solid #cbcbcb;">
                                    <div class="overflow-auto overflow-x-hidden mb-5 mb-lg-0">
                                        <div class="card-header p-3">
                                            <div class="input-group">
                                                <span class="input-group-text text-body"><i class="fas fa-search" aria-hidden="true"></i></span>
                                                <input type="text" class="form-control" placeholder="Search SMS..." id="smsSearch">
                                            </div>
                                        </div>
                                        <div class="card-body p-3" id="smsContacts">
                                            @php
                                                $smsConversations = $conversations->filter(function($conv) {
                                                    return $conv->lastMessage && $conv->lastMessage?->type === 'sms';
                                                });
                                            @endphp

                                            @forelse($smsConversations as $conversation)
                                                @php
                                                    $lastMessage = $conversation->lastMessage;
                                                    $otherUser = $lastMessage->sender_id == auth()->id()
                                                        ? $lastMessage->receiver
                                                        : $lastMessage->sender;
                                                    $isUnread = $lastMessage->receiver_id == auth()->id()
                                                        && is_null($lastMessage->read_at);
                                                @endphp
                                                <a href="{{ route('doctor.communication.index', ['type' => 'sms', 'conversation_id' => $conversation->id]) }}"
                                                   class="contact d-block p-2 {{ $isUnread ? 'unread-message' : '' }} {{ $active_conversation && $active_conversation->id == $conversation->id ? 'active-conversation' : '' }}">
                                                    <p class="d-flex justify-content-end text-end message-time">
                                                        {{ $lastMessage->created_at?->format('H:i') }}
                                                    </p>
                                                    @if($lastMessage->receiver_id == auth()->id() && $lastMessage->read_at == null)
                                                        <button class="btn p-0 bg-success rounded-circle d-inline-flex align-items-center justify-content-center blink-circle"
                                                                style="width: 10px; height: 10px; background-color: #12df41; font-size: 10px;top:15px;left:25px">
                                                        </button>
                                                    @endif
                                                    <div class="d-flex p-3 col-md-12 mt-n4">
                                                        <img alt="Image" src="{{ $otherUser->getUserPic() ?? asset('portal/assets/img/team-2.jpg') }}"
                                                            class="avatar rounded-circle shadow">
                                                        <div class="ms-3">
                                                            <div class="justify-content-between align-items-center">
                                                                <h6 class="mb-0">{{ $otherUser?->first_name .' '. $otherUser?->last_name ?? 'Unknown User' }}</h6>
                                                                <p class="mb-0 text-sm text-info message-content">
                                                                    {{ Str::limit($lastMessage?->content, 30) }}
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </a>
                                                <hr class="horizontal dark" />
                                            @empty
                                                <div class="text-center py-4">
                                                    <p>No SMS conversations found</p>
                                                </div>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12 col-sm-12 col-lg-8 border-radius-lg" id="smsChatWindow">
                                    @if($active_conversation && $active_tab === 'sms')
                                        <div id="sms-chat-window" style="display: block;">
                                            <div class="card-header p-0 position-relative mt-2 mx-3 z-index-2 bg-transparent">
                                                <div class="col-md-12 d-flex justify-content-between col-lg-12">
                                                    <div class="d-flex">
                                                        <div><img src="{{ $active_conversation->lastMessage?->sender?->getUserPic() ?? asset('portal/assets/img/team-2.jpg') }}"
                                                            class="avatar rounded-circle" /></div>
                                                        <div>
                                                            <h6 class="mb-0 ms-2">{{ $active_conversation->lastMessage?->sender?->first_name .' '. $active_conversation->lastMessage?->sender?->last_name ?? 'Unknown Sender' }}</h6>
                                                            <p class="opacity-9 ms-1">Active {{ $active_conversation->lastMessage?->created_at?->diffForHumans() }}</p>
                                                        </div>
                                                    </div>
                                                    <p class="opacity-5 my-2 ms-3">...</p>
                                                </div>
                                            </div>
                                            <div class="card-body overflow-auto message-container">
                                                @foreach($active_conversation->communications as $message)
                                                    @if($message->sender_id == auth()->id())
                                                        <div class="message sent">
                                                            <div class="message-body">
                                                                {{ $message->content }}
                                                            </div>
                                                            <div class="message-footer">
                                                                <small class="message-time">{{ $message->created_at?->format('m-d-Y H:i') }}</small>
                                                            </div>
                                                        </div>
                                                    @else
                                                        <div class="message received">
                                                            <div class="message-header">
                                                                <img src="{{ $message->sender->getUserPic() ?? asset('portal/assets/img/team-2.jpg') }}"
                                                                    class="avatar" />
                                                                <h6>{{ $message->sender?->first_name .' '. $message->sender?->last_name ?? 'Unknown Sender' }}</h6>
                                                            </div>
                                                            <div class="message-body">
                                                                {{ $message->content }}
                                                            </div>
                                                            <div class="message-footer">
                                                                <small class="message-time">{{ $message->created_at?->format('m-d-Y H:i') }}</small>
                                                            </div>
                                                        </div>
                                                    @endif
                                                @endforeach
                                            </div>
                                            <div class="card-footer d-block">
                                                <form action="{{ route('doctor.communication.reply', $active_conversation->id) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="type" value="sms">
                                                    <input type="hidden" name="receiver_id" value="{{ $active_conversation->lastMessage?->sender_id == auth()->id() ? $active_conversation->lastMessage?->receiver_id : $active_conversation->lastMessage?->sender_id }}">
                                                    <input type="hidden" name="receiver_type" value="{{ $active_conversation->lastMessage?->sender_id == auth()->id() ? $active_conversation->lastMessage?->receiver_type : $active_conversation->lastMessage?->sender_type }}">
                                                    <input type="hidden" name="conversation_id" value="{{ $active_conversation->id }}">
                                                    <div class="d-flex">
                                                        <div class="input-group">
                                                            <input type="text" name="content" class="form-control" placeholder="Type your SMS message..." required>
                                                        </div>
                                                        <button type="submit" class="btn btn-info rounded-circle mb-0 ms-2">
                                                            <i class="ni ni-send"></i>
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    @elseif($active_tab === 'sms')
                                        <div class="d-flex justify-content-center align-items-center h-100">
                                            <div class="text-center">
                                                <i class="fas fa-sms fa-4x text-muted mb-3"></i>
                                                <h5>Select an SMS conversation to view messages</h5>
                                                <p class="text-muted">Click on a conversation from the list to view its contents</p>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- Model for new chats --}}

    <div class="modal fade" id="newChatModal" tabindex="-1" aria-labelledby="newChatModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header text-white">
                    <h5 class="modal-title" id="newChatModalLabel">Start New Chat</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('doctor.communication.initiate-new-chat') }}" method="POST">
                        @method('put')
                        @csrf
                        <div class="mb-3">
                            <label for="selectUser" class="form-label">Select User</label>
                            <select id="selectUser" name="user_id" class="form-select" style="width: 100%;" required>
                                <option value="">Search user...</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->first_name .' '. $user->last_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="text-end">
                            <button type="button" class="btn btn-secondary"   style="background-color: #0d6efd;" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Start Chat</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Initialize Quill editor for email replies
            if (document.getElementById('editor-one')) {
                const quill = new Quill('#editor-one', {
                    theme: 'snow',
                    placeholder: 'Type your reply here...',
                    modules: {
                        toolbar: [
                            ['bold', 'italic', 'underline'],
                            [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                            ['link']
                        ]
                    }
                });

                // Update hidden input with HTML content
                quill.on('text-change', function() {
                    document.getElementById('editorContent').value = quill.root.innerHTML;
                });

                // Handle form submission
                document.getElementById('emailForm').addEventListener('submit', function(e) {
                    // Ensure content is captured
                    document.getElementById('editorContent').value = quill.root.innerHTML;

                    // Validate content
                    if (quill.getText().trim() === '') {
                        e.preventDefault();
                        alert('Please enter a message');
                        return false;
                    }
                });
            }

            // Auto-scroll message containers to bottom
            const messageContainers = document.querySelectorAll('.message-container');
            messageContainers.forEach(container => {
                container.scrollTop = container.scrollHeight;
            });

            // Search functionality for messages
            const messageSearch = document.getElementById('messageSearch');
            if (messageSearch) {
                messageSearch.addEventListener('input', function() {
                    const searchTerm = this.value.toLowerCase();
                    const messages = document.querySelectorAll('#contacts .contact');

                    messages.forEach(message => {
                        const text = message.textContent.toLowerCase();
                        message.style.display = text.includes(searchTerm) ? 'block' : 'none';
                    });
                });
            }

            // Search functionality for SMS
            const smsSearch = document.getElementById('smsSearch');
            if (smsSearch) {
                smsSearch.addEventListener('input', function() {
                    const searchTerm = this.value.toLowerCase();
                    const smsMessages = document.querySelectorAll('#smsContacts .contact');

                    smsMessages.forEach(message => {
                        const text = message.textContent.toLowerCase();
                        message.style.display = text.includes(searchTerm) ? 'block' : 'none';
                    });
                });
            }

            // Handle dropdown menus
            const dropdownSubmenus = document.querySelectorAll(".dropdown-submenu");
            dropdownSubmenus.forEach((submenu) => {
                submenu.addEventListener("mouseenter", function() {
                    const dropdownMenu = this.querySelector(".dropdown-menu");
                    if (dropdownMenu) dropdownMenu.style.display = "block";
                });

                submenu.addEventListener("mouseleave", function() {
                    const dropdownMenu = this.querySelector(".dropdown-menu");
                    if (dropdownMenu) dropdownMenu.style.display = "none";
                });
            });
        });

        function setActive(element) {
            const siblings = document.querySelectorAll(".row .col-1");
            siblings.forEach((sibling) => sibling.classList.remove("active"));
            element.classList.add("active");
        }
    </script>

    <script>
        $(document).ready(function () {
            $('#selectUser').select2({
                dropdownParent: $('#newChatModal'), // fixes modal select2 issue
                placeholder: "Search user...",
                allowClear: true
            });
        });
    </script>
@endsection
