@extends('layouts.portal.master')
@section('title')
    Conversation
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

        .message-bubble {
            border-radius: 15px;
            padding: 10px 15px;
            margin-bottom: 10px;
            max-width: 70%;
            position: relative;
        }

        .received {
            background-color: #f1f1f1;
            margin-right: auto;
        }

        .sent {
            background-color: #1F36C7;
            color: white;
            margin-left: auto;
        }

        .message-time {
            font-size: 0.75rem;
            color: #6c757d;
            margin-top: 5px;
        }

        .sent .message-time {
            color: rgba(255, 255, 255, 0.7);
        }

        .attachment-item {
            display: inline-block;
            margin-right: 10px;
            margin-bottom: 10px;
        }

        .attachment-icon {
            font-size: 2rem;
            color: #1F36C7;
        }

        .conversation-header {
            border-bottom: 1px solid #e9ecef;
            padding-bottom: 15px;
            margin-bottom: 15px;
        }

        .message-container {
            max-height: 60vh;
            overflow-y: auto;
            padding-right: 10px;
        }

        /* Scrollbar styling */
        .message-container::-webkit-scrollbar {
            width: 6px;
        }

        .message-container::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .message-container::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 3px;
        }

        .message-container::-webkit-scrollbar-thumb:hover {
            background: #555;
        }

        .unread-indicator {
            width: 10px;
            height: 10px;
            background-color: #1F36C7;
            border-radius: 50%;
            display: inline-block;
            margin-left: 5px;
        }
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div><img src="{{ asset('portal/assets/img/Communication gray.png') }}" class="mx-1" /></div>
            <li class="breadcrumb-item text-dark mt-1 text-sl" aria-current="page">
                <a href="{{ route('patient.communication.index', ['type' => $active_tab]) }}">Communication</a>
            </li>
            <li class="breadcrumb-item text-dark mt-1 text-sl" aria-current="page">
                Conversation
            </li>
        </ol>
    </nav>
@endsection
@section('content')
    <div class="container-fluid py-2">
        <div class="row card py-2 px-2 mx-2">
            <div class="col-md-12">
                <div class="card mt-3 card-body" style="background-color: #FCFCFC;">
                    <div class="conversation-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <img src="{{ asset('portal/assets/img/team-2.jpg') }}"
                                     class="avatar rounded-circle me-3"
                                     alt="{{ $conversation->title }}">
                                <div>
                                    <h5 class="mb-0">{{ $conversation->title }}</h5>
                                    <small class="text-muted">
                                        {{ $active_tab === 'email' ? 'Email' : 'SMS' }} Conversation
                                    </small>
                                </div>
                            </div>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-link text-dark" type="button"
                                        id="conversationDropdown" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="conversationDropdown">
                                    <li>
                                        <form action="{{ route('patient.communication.delete', ['message' => $conversation->last_message_id]) }}"
                                              method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item text-danger">
                                                <i class="fas fa-trash me-2"></i> Delete Conversation
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="message-container mb-4">
                        @forelse($conversation->messages as $message)
                            <div class="d-flex mb-3 {{ $message->sender_id == auth()->id() ? 'justify-content-end' : 'justify-content-start' }}">
                                <div class="message-bubble {{ $message->sender_id == auth()->id() ? 'sent' : 'received' }}">
                                    @if($message->sender_id != auth()->id() && is_null($message->read_at))
                                        <span class="unread-indicator" title="Unread"></span>
                                    @endif

                                    <div class="message-content">
                                        {!! nl2br(e($message->content)) !!}
                                    </div>

                                    <div class="message-time text-end">
                                        {{-- {{ $message->created_at->format('M j, Y g:i A') }} --}}
                                        {{ optional($message->created_at)->format('M j, Y g:i A') ?? '' }}
                                        @if($message->sender_id == auth()->id())
                                            @if($message->read_at)
                                                <i class="fas fa-check-double ms-2" title="Read"></i>
                                            @else
                                                <i class="fas fa-check ms-2" title="Sent"></i>
                                            @endif
                                        @endif
                                    </div>

                                    @if($message->attachments->count() > 0)
                                        <div class="mt-2">
                                            @foreach($message->attachments as $attachment)
                                                <div class="attachment-item">
                                                    <a href="{{ route('patient.communication.attachment.download', ['attachment' => $attachment->id]) }}"
                                                       class="d-flex align-items-center text-decoration-none">
                                                        <i class="fas fa-paperclip attachment-icon me-2"></i>
                                                        <span>{{ Str::limit($attachment->original_name, 20) }}</span>
                                                    </a>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5">
                                <i class="ni ni-chat-round text-4xl opacity-10 mb-3"></i>
                                <p>No messages in this conversation yet</p>
                            </div>
                        @endforelse
                    </div>

                    <div class="message-form mt-4">
                        <form method="POST" action="{{ route('patient.communication.send.' . $active_tab) }}"
                              enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="conversation_id" value="{{ $conversation->id }}">
                            {{-- <input type="hidden" name="receiver_id"
                                   value="{{ $conversation->messages?->first()->sender_id == auth()->id() ? $conversation->messages?->first()->receiver_id : $conversation->messages?->first()->sender_id }}">
                            <input type="hidden" name="receiver_type"
                                   value="{{ $conversation->messages?->first()->sender_id == auth()->id() ? get_class($conversation->messages?->first()->receiver) : get_class($conversation->messages?->first()->sender) }}"> --}}
                            <input type="hidden" name="receiver_id"
                                   value="{{ $conversation->messages?->first()?->sender_id == auth()->id() ? $conversation->messages?->first()->receiver_id : $conversation->messages?->first()->sender_id }}">
                            {{-- <input type="hidden" name="receiver_type"
                                   value="{{ $conversation->messages?->first()?->sender_id == auth()->id() ? get_class($conversation->messages?->first()->receiver) : get_class($conversation->messages?->first()->sender) }}"> --}}

                            @if($active_tab === 'email')
                                <div class="mb-3">
                                    <input type="text" class="form-control" name="subject"
                                           placeholder="Subject" required
                                           value="Re: {{ $conversation->messages->first()->subject ?? '' }}">
                                </div>
                            @endif

                            <div class="mb-3">
                                <textarea class="form-control" name="content" rows="3"
                                          placeholder="Type your message here..." required></textarea>
                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <label for="attachment" class="btn btn-sm btn-outline-secondary mb-0">
                                        <i class="fas fa-paperclip me-1"></i> Attach Files
                                        <input type="file" name="attachments[]" multiple
                                               id="attachment" class="d-none">
                                    </label>
                                    <small class="text-muted ms-2">Max 10MB per file</small>
                                </div>
                                <button type="submit" class="btn btn-info">
                                    <i class="ni ni-send me-1"></i> Send
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Auto-scroll to bottom of messages
            const messageContainer = document.querySelector('.message-container');
            if (messageContainer) {
                messageContainer.scrollTop = messageContainer.scrollHeight;
            }

            // Show file names when attachments are selected
            document.getElementById('attachment').addEventListener('change', function(e) {
                if (this.files.length > 0) {
                    const fileNames = Array.from(this.files).map(file => file.name).join(', ');
                    alert(`Selected files: ${fileNames}`);
                }
            });

            // Handle message read status updates if needed
            @if($conversation->messages->where('receiver_id', auth()->id())->whereNull('read_at')->count() > 0)
                // You could add AJAX here to mark messages as read if needed
            @endif
        });
    </script>
@endsection
