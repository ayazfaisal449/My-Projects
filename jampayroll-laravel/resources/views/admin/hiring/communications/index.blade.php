@extends('admin.layouts.app') @section('page_heading', 'Recruitment & Onboarding') @section('content') @include('admin.hiring.tabs')
<div class="container-fluid px-2 py-1">
    <div class="card card-body mx-3 mt-2">
        <div class="row">
            <div class="col-md-5 col-lg-4">
                <div class="card blur shadow-blur max-height-vh-70 overflow-auto overflow-x-hidden mb-5 mb-lg-0" style="background-color: #f5f6fa !important;">
                    <div class="card-header p-3 pt-0 bg-transparent">
                        <div class="nav-wrapper position-relative end-0">
                            <ul class="nav nav-pills nav-fill p-1" role="tablist">
                                <li class="nav-item">
                                    {{--
                                    <a class="nav-link mb-0 px-0 py-1 bg-gradient-danger text-start" href="javascript:;" role="tab" aria-selected="true">
                                        <span class="ms-1 text-success">Inbox</span>
                                    </a>
                                    --}}
                                </li>
                                <li class="nav-item">
                                    {{--
                                    <a class="nav-link mb-0 px-0 py-1" href="/Communications/SMS" role="tab" aria-selected="false">
                                        <span class="ms-1">SMS</span>
                                    </a>
                                    --}}
                                </li>
                            </ul>
                        </div>
                        {{-- <div class="input-group input-group-outline">
                            <label class="form-label">Search </label>
                            <input type="text" id="search" class="form-control" />
                        </div> --}}
                        <div class="nav-wrapper position-relative end-0 mt-2">
                            <ul class="nav nav-pills nav-fill p-1 text-sm" role="tablist">
                                <li class="nav-item d-flex">
                                    <a class="nav-link mb-0 px-0 py-1 active" data-bs-toggle="tab" href="javascript:;" role="tab" aria-selected="true">
                                        <span class="ms-1">All Inbox</span>
                                    </a>
                                </li>
                                <li class="nav-item mt-1">
                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modal-form">
                                        <i class="fa fa-plus-circle"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-body p-2 bg-transparent" id="items-to-search">
                        @foreach ($conversations as $conversation)
                        @php
                            $latestMessage = "";
                            $user = $conversation->participant;
                            if ($conversation->messages()->exists()) {
                                $latestMessage = $conversation->messages()->latest()->first();
                            }
                        @endphp
                        <div 
                            data-search-data="{{ strtolower($user->name) ?? '' }}" 
                            class="d-block p-2 border-radius-lg {{ request()->get('conversation') && request()->get('conversation') == $conversation->id ? 'bg-white' : '' }}">
                                <a href="{{ route('recruitment-onboarding.inbox.lists',['conversation'=>$conversation->id ?? '']) }}" class="change_convo">
                                    <div class="d-flex p-2">
                                        <img alt="Image" src="{{ isset($user->photo) ? asset($user->photo) : asset('assets/img/default/default-images.jpg') }}" class="avatar shadow" />
                                        <div class="ms-3 w-100">
                                            <div class="justify-content-between align-items-center">
                                                <h6 class="mb-0">
                                                    <span>{{ $user->name ?? '' }}</span>;
                                                    <span class="float-end text-sm">{{ isset($conversation->last_message_time) ? \Carbon\Carbon::parse($conversation->last_message_time)->format('h:i A') : '00:00' }}</span>
                                                </h6>
                                                <p class="mb-0 text-sm">
                                                    {{ is_object($latestMessage) ? Str::limit(strip_tags($latestMessage->message), 20, '...') : '' }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-md-7 col-lg-8 mt-4">
                <div class="card blur shadow-blur max-height-vh-70">
                    <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2 bg-transparent">
                        <div class="border-radius-lg border p-3">
                            <div class="row">
                                <div class="col-md-9 col-lg-10">
                                    <input type="text" id="mail_subject" value="{{ old('hidden_subject','Add Subject Here') }}" style="font-size: 15px;" class="form-control" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body overflow-auto overflow-x-hidden"  id="chatContainer">
                        <div class="show_div">
                            <div class="row justify-content-start mb-4">
                                @foreach ($chates as $chat)
                                @php
                                    $user = $chat->conversation->participant;
                                @endphp
                                <div class="col-12">
                                    <div class="card-body py-2 px-3">
                                        <div class="row">
                                            <div class="col-1">
                                                <img src="{{ isset($user->photo) ? asset($user->photo) : asset('assets/img/default/default-images.jpg') }}" class="avatar avatar-sm" />
                                            </div>
                                            <div class="col-5">
                                                <div class="text-sm text-bold py-1">{{ $chat->conversation->participant->name ?? '' }}</div>
                                            </div>
                                            <div class="col-3">
                                                <div class="ms-3 w-100">
                                                    <div class="justify-content-between align-items-center"></div>
                                                </div>
                                            </div>
                                            <div class="col-3">
                                                <a class="ms-auto float-end">
                                                    <small>{{ $chat->created_at->format('h:i A') }}</small>
                                                </a>
                                            </div>
                                            <div class="col-12 mt-2">
                                                {!! $chat->message ?? '' !!}.
                                            </div>
                                            @if (isset($chat->files) && $chat->files()->count() > 0)
                                                <div class="col-12 pt-0">
                                                    <p class="text-success">Attachments</p>
                                                </div>
                                                <div class="col-12">
                                                    <div class="row">
                                                        @foreach ($chat->files as $file)
                                                            <div class="col-md-4">
                                                                <a href="{{ route('recruitment-onboarding.inbox.download',['id'=>$file->id]) }}">
                                                                    <p class="text-success">{{ $file->file_name }} <i class="fa fa-download"></i></p>
                                                                </a>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-block">
                        <form class="align-items-center" action="{{ route('recruitment-onboarding.inbox.mail.send') }}" method="POST"  enctype="multipart/form-data">
                            @csrf
                            <div id="edit-deschiption" class="h-25">{!! old('message') !!}</div>
                            <input type="hidden" name="message" id="messageInput" />
                            <input type="hidden" name="conversation_id" value="{{ request()->get('conversation') }}" />
                            <input type="hidden" name="subject" id="hidden_subject" value="{{ old('hidden_subject') }}" />
                            <input type="file" class="form-control mt-2 border p-1" style="font-size: 13px;" name="attachments[]" multiple />
                            <div class="col-12 mt-2 d-flex align-items-center justify-content-between">
                                @if ($errors->any())
                                    <span>{{ $errors->all() }}</span>
                                @endif
                                <span id="error_message" style="font-size: 12px;color:red;display:none;"> </span>
                                <!-- Submit button -->
                                <button id="message_btn" type="submit" @disabled(request()->get('conversation') == null) class="btn bg-gradient-primary ms-auto float-end btn-sm mb-0 py-1">
                                    <i class="material-icons me-1">send</i> Send
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="modal-form" tabindex="-1" role="dialog" aria-labelledby="modal-form" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title font-weight-bold" id="exampleModalLabel">Select Users for Chat</h6>
                <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body p-0">
                <div class="card card-plain">
                    <div class="card-body pt-3">
                        <form action="{{ route('recruitment-onboarding.inbox.chat.add-user') }}" method="POST" role="form text-left">
                            @csrf
                            <div class="input-group input-group-outline mb-3 focused is-focused">
                                <label class="form-label">Applicants</label>
                                <select class="form-control pb-4" name="applicant" style="padding: 9px !important; padding-left: 14px !important;">
                                    @foreach ($applicants as $applicant)
                                        <option value="{{ $applicant->id ?? '' }}">{{ $applicant->name ?? '' }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn btn-round bg-gradient-success btn-sm w-100 mb-0">Start Chat</button>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer text-center pt-0 px-lg-2 px-1">
                        {{--
                        <p class="mb-4 text-sm mx-auto">
                            Don't have an account?
                            <a href="javascript:;" class="text-info text-gradient font-weight-bold">Sign up</a>
                        </p>
                        --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 
@section('scripts')
<script src="{{ asset('assets/js/jquery-search.js') }}"></script>
<script src="{{ asset('/assets/js/plugins/quill.min.js') }}"></script>
<script>
    $(document).ready(function () {
    $('#items-to-search > div').jqSearch({
            searchInput:'#search',
            searchTarget:'data'
        });
    });
</script>
<script>
    $(".change_convo").click(function () {
        $(".change_convo").parent().removeClass("bg-white");
        $(".change_convo").parent().addClass("border");
        $(this).parent().removeClass("border");
        $(this).parent().addClass("bg-white");
        if ($("#show_div").css("visibility") === "hidden") {
            $("#show_div").css("visibility", "visible");
        } else {
            $("#show_div").css("visibility", "hidden");
        }
    });

    // Initialize Quill
    const quill = new Quill('#edit-deschiption', {
        theme: 'snow'
    });

    // Find the form
    const form = document.querySelector('form.align-items-center');

    // On submit, copy data from Quill and subject input
    form.addEventListener('submit', function (e) {
        // Copy Quill HTML to hidden input
        document.getElementById('messageInput').value = quill.root.innerHTML;

        // Copy subject input value to hidden input
        const subject = document.getElementById('mail_subject').value;
        document.getElementById('hidden_subject').value = subject;
    });


    function redirectanotherpage(obj) {
        window.location.href = $(obj).attr("data-url");
    }
    var ctx3 = document.getElementById("doughnut-chart").getContext("2d");
    
</script>
<script>
    const fileInput = document.getElementById('fileInput');
    const fileCountMessage = document.getElementById('fileCountMessage');
    function scrollToBottom() {
        const chatContainer = document.getElementById('chatContainer');
        if (chatContainer) {
            chatContainer.scrollTop = chatContainer.scrollHeight;
        }
    }

    window.onload = scrollToBottom;
</script>
<script>
    $(document).ready(function () {
        $('#message_btn').click(function (e) {
            const quillText = quill.getText().trim();
            if (quillText.length === 0) {
                e.preventDefault();
                $('#error_message').text('Message is required.').show();
                return;
            }
        })
    });
</script>
@endsection 
@push('custom-css')
<style>
    .nav-pills .nav-link {
        color: #333;
        /* Default color for non-active tabs */
        background-color: transparent;
        /* Ensure no background color */
        border-bottom: 2px solid transparent;
        /* Invisible underline for non-active tabs */
    }

    .nav-pills .nav-link.active {
        color: #09c063;
        /* Active tab color */
        background-color: transparent;
        box-shadow: none;
        /* Remove background color */
        border-bottom: 3px solid #09c063;
        border-radius: 0%;
        /* Green underline for active tab */
    }
</style>
@endpush
