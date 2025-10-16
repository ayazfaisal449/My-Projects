@extends('layouts.portal.master')
@section('title')
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    Communication
@endsection
@section('type')
    Client
@endsection

@section('style')
    <style>
        /* Chat Container Styles */
        #chat-messages {
            height: 500px;
            overflow-y: auto;
            padding: 15px;
            scroll-behavior: smooth;
            background-color: #f9f9f9;
        }

        /* Message Bubble Styles */
        .chat-message {
            max-width: 70%;
            padding: 12px 16px;
            border-radius: 18px;
            margin-bottom: 8px;
            word-wrap: break-word;
            position: relative;
            line-height: 1.4;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        /* Received Messages (Left) */
        .custom-left-message {
            background-color: #ffffff;
            border-top-left-radius: 5px !important;
            border: 1px solid #e5e5e5;
            color: #333;
            margin-right: auto;
        }

        /* Sent Messages (Right) */
        .custom-right-message {
            background-color: #007bff;
            color: #000;
            border-top-right-radius: 5px !important;
            margin-left: auto;
        }

        /* Date Separator */
        .message-date-separator {
            display: flex;
            align-items: center;
            margin: 20px 0;
            color: #6c757d;
            font-size: 0.8rem;
            font-weight: 500;
            text-transform: uppercase;
        }

        .message-date-separator::before,
        .message-date-separator::after {
            content: "";
            flex: 1;
            height: 1px;
            background-color: #e0e0e0;
            margin: 0 12px;
        }

        /* File Attachment Styles */
        .document-preview {
            display: flex;
            align-items: center;
            margin-top: 10px;
            padding: 8px 12px;
            background-color: rgba(0, 0, 0, 0.05);
            border-radius: 6px;
            font-size: 0.9rem;
        }

        .document-preview i {
            margin-right: 8px;
            font-size: 1.2rem;
        }

        .document-preview a {
            color: inherit;
            text-decoration: none;
        }

        .document-preview a:hover {
            text-decoration: underline;
        }

        /* Unread Indicator */
        .unread-indicator {
            position: absolute;
            right: 15px;
            top: 15px;
            width: 10px;
            height: 10px;
            background-color: #007bff;
            border-radius: 50%;
            box-shadow: 0 0 0 2px #f0f8ff;
        }

        /* Active Conversation Highlight */
        .active-conversation {
            background-color: #f0f8ff;
            border-left: 3px solid #007bff;
        }

        /* Online Status Indicator */
        .status-indicator {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            position: absolute;
            top: 0;
            right: 20px;
            background-color: #14bf11;
            border: 2px solid #ffffff;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        }

        /* Input Container Fix */
        #message-input-container {
            border-radius: 30px !important;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        #message-input-container .form-control {
            border: none !important;
            padding: 12px 20px !important;
        }

        #message-input-container .input-group-text {
            background: transparent;
            border: none !important;
            padding-left: 20px;
        }

        #message-input-container .send-btn {
            border: none !important;
            padding-right: 20px;
            background: transparent;
            color: #007bff;
            box-shadow: none;
            margin: 10px;

        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            #chat-messages {
                height: 300px;
                padding: 10px;
            }

            .chat-message {
                max-width: 85%;
                padding: 10px 12px;
            }
        }
    </style>
@endsection

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/order-grey-icon.png') }}" alt="Dashboard Icon" />
            </li>
            <li class="breadcrumb-item text-dark">Communication</li>
        </ol>
    </nav>
@endsection

@section('content')
    <div class="container-fluid pb-4">
        <div class="row">
            <div class="col-12">
                <div class="card p-3">
                    <div class="d-lg-flex">
                        <h5 class="mb-0">Communication</h5>
                    </div>
                    <div class="card-body">
                        <div class="chat-container"
                            style="border: 1px solid #E7E7E7; background-color: #fafafa; border-radius: 8px; padding: 16px;">
                            <div class="row">
                                <!-- Conversation List Column -->
                                <div class="col-12 col-md-3">
                                    <div id="sidebar">
                                        <div class="d-flex justify-content-end py-3 d-md-none">
                                            <img src="{{ asset('portal/assets/images/close-icon.png') }}"
                                                onclick="toggleSidebar()" aria-label="Close Sidebar" alt="" />
                                        </div>

                                        <input type="text" id="search-contacts" placeholder="Search contacts..."
                                            class="form-control mb-3" />

                                        <div
                                            class="d-flex justify-content-between align-items-center gap-2 flex-wrap my-2 custom-chat-tabs">
                                            <div class="custom-chat-tab custom-chat-tab-active" data-target="member">
                                                <p class="mb-0">All Chats</p>
                                            </div>
                                        </div>
                                        <button id="start-conversation-btn" class="btn btn-primary w-100 mb-3">
                                            <i class="fas fa-plus"></i> Start Conversation
                                        </button>

                                        <div class="custom-member-list" id="conversation-list">
                                            <!-- Conversations will be loaded here via AJAX -->
                                            <div class="text-center py-5">
                                                <div class="spinner-border text-primary" role="status">
                                                    <span class="visually-hidden">Loading...</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Chat Window Column -->
                                <div class="col-12 col-md-9">
                                    <div id="chat-window">
                                        <!-- Chat Starter (when no conversation selected) -->
                                        <div class="custom-chat-starter">
                                            <div class="d-flex flex-column justify-content-center align-items-center"
                                                style="height: 550px">
                                                <img src="{{ asset('portal/assets/images/chat-icon.png') }}" alt="Chat Icon"
                                                    class="img-fluid" />
                                                <h5 class="mt-3">Select a conversation to start chatting</h5>
                                            </div>
                                        </div>

                                        <!-- Chat Messages Container (hidden by default) -->
                                        <div id="chat-messages" style="display: none;"></div>

                                        <!-- Message Input (hidden by default) -->
                                        <div class="input-group input-group-lg position-relative mt-3 d-flex align-items-stretch"
                                            id="message-input-container">
                                            <span class="input-group-text px-3" style="cursor: pointer"
                                                onclick="document.getElementById('file-input').click();">
                                                <i class="fas fa-paperclip text-lg"></i>
                                            </span>
                                            <input type="file" id="file-input" style="display: none;" multiple>
                                            <div id="file-preview" class="mt-2"></div>
                                            <input type="text" id="message-input"
                                                class="form-control border-start-0 border-end-0"
                                                placeholder="Type your message..." onfocus="focused(this)"
                                                onfocusout="defocused(this)">

                                            <button id="send-button" class="btn btn-primary send-btn px-3"
                                                style="border-top-left-radius: 0; border-bottom-left-radius: 0;">
                                                <i class="fas fa-paper-plane"></i>
                                            </button>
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
        // Pass PHP variables to JS
        window.chatConfig = {
            adminData: @json($admin),
            currentUserId: {{ Auth::id() }},
            routes: {
                conversations: '{{ route('client.communication.conversations') }}',
                messages: '{{ route('client.communication.messages', ['conversationId' => ':id']) }}',
                markRead: '{{ route('client.communication.mark.read', ['conversationId' => ':id']) }}',
                sendMessage: '{{ route('client.communication.send.message') }}',
                checkAdminConversation: '{{ route('client.communication.check.admin.conversation') }}',
                startWithAdmin: '{{ route('client.communication.start.with.admin') }}'
            },
            assets: {
                defaultAvatar: '{{ asset('portal/assets/images/default-avatar.png') }}',
                profileImages: '{{ asset('portal/assets/upload/profile-images/') }}',
                storage: '{{ asset('storage') }}'
            },
            csrfToken: '{{ csrf_token() }}'
        };
    </script>
    <script src="{{ asset('portal/assets/js/chat.js') }}"></script>
@endsection
