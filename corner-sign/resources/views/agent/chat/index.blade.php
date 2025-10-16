@extends('agent.layout.master')
@section('title')
    Chat
@endsection
@section('type')
    Agent
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
            <li class="breadcrumb-item text-sm text-dark font-weight-bold" aria-current="page">Chat</li>
        </ol>
    </nav>
@endsection
@section('style')
    <style>
        .selectedChat {
            border: 2px solid rgb(46, 80, 105);
            border-radius: 10px;
            background-color: #f6f6f6;
        }

        .chat-message {
            word-wrap: break-word;
        }

        .message-time {
            font-size: 0.75rem;
            opacity: 0.7;
        }

        .no-messages {
            text-align: center;
            padding: 2rem;
            color: #6c757d;
        }
    </style>
@endsection
@section('content')
    <div class="container-fluid py-4">
        <div class="row ms-2 ">
            <div class="d-lg-flex">
                <h5>Chat</h5>
            </div>
        </div>
        <div class="row mx-3">
            <div class="card mt-3 card-body">
                <div class="row mt-1 mx-1">
                    <div class="col-md-12 col-sm-12 col-lg-4 p-0 border-radius-lg" style="border: 1px solid #cbcbcb;">
                        <div class="overflow-auto overflow-x-hidden mb-5 mb-lg-0">
                            <div class="card-header p-3">
                                <h5>Chat</h5>
                                <div class="input-group">
                                    <span class="input-group-text text-body">
                                        <i class="fas fa-search" aria-hidden="true"></i>
                                    </span>
                                    <input type="text" class="form-control" placeholder="Search Contact"
                                        id="searchContact">
                                </div>
                            </div>
                            {{-- //left side --}}
                            <div class="card-body p-3" id="contacts">
                                @if (count($connectedDrivers) > 0)
                                    @foreach ($connectedDrivers as $index => $driver)
                                        <a href="javascript:"
                                            onclick="selectDriver({{ $driver['order_id'] }}, '{{ $driver['name'] }}', '{{ $driver['profile_picture'] }}', '{{ $driver['order_address'] }}')"
                                            id="contact{{ $index }}"
                                            class="contact viewUserChat {{ $index === 0 ? 'selectedChat' : '' }} d-block p-2"
                                            style="border-bottom: 2px solid #808080;"
                                            data-order-id="{{ $driver['order_id'] }}"
                                            data-driver-name="{{ $driver['name'] }}">
                                            <i class="fa fa-circle d-flex justify-content-end" style="color: #6AEC80;"
                                                aria-hidden="true"></i>
                                            <div class="d-flex p-3 px-0 mt-n4">
                                                <img alt="Image" src="{{ $driver['profile_picture'] }}"
                                                    class="avatar avatar-lg shadow rounded-circle">
                                                <div class="ms-3">
                                                    <div class="justify-content-between align-items-center">
                                                        <h6 class="mb-0">{{ $driver['name'] }}</h6>
                                                        <p class="mb-0 text-sm text-dark">
                                                            @if ($driver['message_at'])
                                                                {{ \Carbon\Carbon::parse($driver['message_at'])->diffForHumans() }}
                                                            @else
                                                                No messages yet
                                                            @endif
                                                        </p>
                                                        <small class="text-muted">{{ $driver['order_address'] }}</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    @endforeach
                                @else
                                    <div class="text-center p-4">
                                        <p class="text-muted">No connected drivers found</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- //right side --}}
                    <div class="col-md-12 col-sm-12 col-lg-8 border-radius-lg" id="chat-window">
                        <div id="chat-window-content">
                            <div class="card-header p-0 position-relative mt-2 mx-3 z-index-2 bg-transparent">
                                <div class="border-radius-lg p-2" style="border: 1px solid #d0d0d0;">
                                    <div class="row">
                                        <div class="col-md-9 col-lg-10">
                                            <div class="d-flex align-items-center">
                                                <img alt="Image" src="{{ asset('portal/assets/img/team-3.jpg') }}"
                                                    class="avatar avatar-lg rounded-circle" id="selected-driver-image">
                                                <div class="ms-3">
                                                    <h6 class="mb-0 d-block" id="selected-driver-name">Select a driver to
                                                        start chatting</h6>
                                                    <small class="text-muted" id="selected-order-address"></small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body overflow-auto overflow-x-hidden" id="messages-container">
                                <div class="no-messages">
                                    <p>Select a driver to view messages</p>
                                </div>
                            </div>
                            <div class="card-footer d-block mt-5" id="message-form" style="display: none;">
                                <form class="align-items-center" id="send-message-form">
                                    <input type="hidden" id="current-order-id">
                                    <div class="d-flex">
                                        <div class="input-group">
                                            <input type="text" class="form-control" placeholder="Type here"
                                                aria-label="Message example input" id="message-input">
                                        </div>
                                        <button type="submit" class="btn btn-primary mb-0 ms-2" id="send-button">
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
@endsection
@section('script')
    <script>
        let currentOrderId = null;
        let currentDriverName = null;
        let currentDriverImage = null;

        // Initialize chat when page loads
        // document.addEventListener('DOMContentLoaded', function() {
        //     // Auto-select first contact if available
        //     const firstContact = document.querySelector('.contact');
        //     if (firstContact) {
        //         firstContact.click();
        //     }
        // });
        document.addEventListener('DOMContentLoaded', function() {
            const preselectOrderId = "{{ $preselectOrderId }}";


            // Try to select based on preselectOrderId
            if (preselectOrderId) {
                const contactToSelect = document.querySelector(`.contact[data-order-id="${preselectOrderId}"]`);
                if (contactToSelect) {
                    contactToSelect.click();

                }
            }

            // Fallback: select first if nothing selected
            // if (!selected) {
            //     const firstContact = document.querySelector('.contact');
            //     if (firstContact) {
            //         firstContact.click();
            //     }
            // }
        });

        // Search functionality
        document.getElementById('searchContact').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const contacts = document.querySelectorAll('.contact');

            contacts.forEach(contact => {
                const driverName = contact.getAttribute('data-driver-name').toLowerCase();
                if (driverName.includes(searchTerm)) {
                    contact.style.display = 'block';
                } else {
                    contact.style.display = 'none';
                }
            });
        });

        // Select a driver and load messages
        function selectDriver(orderId, driverName, driverImage, orderAddress) {
            console.log('Selecting driver:', driverName, 'for order:', orderId);

            currentOrderId = orderId;
            currentDriverName = driverName;
            currentDriverImage = driverImage;

            // Update selected contact styling
            document.querySelectorAll('.contact').forEach(contact => {
                contact.classList.remove('selectedChat');
            });
            event.currentTarget.classList.add('selectedChat');

            // Update header
            document.getElementById('selected-driver-name').textContent = driverName;
            document.getElementById('selected-driver-image').src = driverImage;
            document.getElementById('selected-order-address').textContent = orderAddress;

            // Show message form
            document.getElementById('message-form').style.display = 'block';
            document.getElementById('current-order-id').value = orderId;

            // Load messages
            loadMessages(orderId);
        }

        // Load messages for selected driver
        function loadMessages(orderId) {
            console.log('Loading messages for order:', orderId);

            const messagesContainer = document.getElementById('messages-container');
            messagesContainer.innerHTML =
            '<div class="text-center p-4"><p class="text-muted">Loading messages...</p></div>';

            fetch('{{ route('agent.chat.fetch.messages') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        order_id: orderId
                    })
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Messages response:', data);
                    if (data.error) {
                        throw new Error(data.error);
                    }
                    displayMessages(data.messages || []);
                })
                .catch(error => {
                    console.error('Error loading messages:', error);
                    displayError('Failed to load messages. Please try again.');
                });
        }

        // Display messages in the chat window
        function displayMessages(messages) {
            const container = document.getElementById('messages-container');

            if (!messages || messages.length === 0) {
                container.innerHTML = '<div class="no-messages"><p>No messages yet. Start the conversation!</p></div>';
                return;
            }

            let html = '';
            messages.forEach(message => {
                try {
                    const messageTime = formatMessageTime(message.message_at || message.created_at);
                    const isCurrentUser = message.is_from_current_user;

                    if (isCurrentUser) {
                        // Current user's message (right side)
                        html += `
                            <div class="row justify-content-end text-right mb-4">
                                <div class="col-auto">
                                    <div class="card bg-primary">
                                        <div class="card-body py-2 px-3 text-white">
                                            <p class="mb-1 chat-message">${escapeHtml(message.message)}</p>
                                            <div class="d-flex align-items-center justify-content-end text-sm opacity-6">
                                                <i class="ni ni-check-bold text-sm me-1"></i>
                                                <small class="message-time">${messageTime}</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <img src="${escapeHtml(getProfilePicture(message.sender))}"
                                         class="avatar avatar-lg rounded-circle"
                                         alt="${escapeHtml(message.sender?.name || 'You')}">
                                </div>
                            </div>
                        `;
                    } else {
                        // Other user's message (left side)
                        html += `
                            <div class="row justify-content-start mb-4">
                                <div class="col-auto">
                                    <img src="${escapeHtml(getProfilePicture(message.sender))}"
                                         class="avatar avatar-lg rounded-circle"
                                         alt="${escapeHtml(message.sender?.name || 'User')}">
                                </div>
                                <div class="col-auto">
                                    <div class="card">
                                        <div class="card-body py-2 px-3">
                                            <p class="mb-1 chat-message">${escapeHtml(message.message)}</p>
                                            <div class="d-flex align-items-center text-sm opacity-6">
                                                <i class="ni ni-check-bold text-sm me-1"></i>
                                                <small class="message-time">${messageTime}</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                    }
                } catch (e) {
                    console.error('Error rendering message:', e, message);
                }
            });

            container.innerHTML = html;
            container.scrollTop = container.scrollHeight;
        }

        // Display error message
        function displayError(message) {
            const container = document.getElementById('messages-container');
            container.innerHTML = `
                <div class="no-messages">
                    <p>${escapeHtml(message)}</p>
                    <button onclick="loadMessages(currentOrderId)" class="btn btn-sm btn-primary mt-2">
                        Retry
                    </button>
                </div>
            `;
        }

        // Send message functionality
        document.getElementById('send-message-form').addEventListener('submit', function(e) {
            e.preventDefault();

            const messageInput = document.getElementById('message-input');
            const message = messageInput.value.trim();

            if (!message || !currentOrderId) {
                return;
            }

            // Disable send button
            const sendButton = document.getElementById('send-button');
            sendButton.disabled = true;
            sendButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

            fetch('{{ route('agent.chat.send.message') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        order_id: currentOrderId,
                        message: message
                    })
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        messageInput.value = '';
                        loadMessages(currentOrderId);
                    } else {
                        throw new Error(data.error || 'Unknown error');
                    }
                })
                .catch(error => {
                    console.error('Error sending message:', error);
                    alert('Error sending message: ' + error.message);
                })
                .finally(() => {
                    sendButton.disabled = false;
                    sendButton.innerHTML = '<i class="ni ni-send"></i>';
                });
        });

        // Helper functions
        function formatMessageTime(timestamp) {
            try {
                const now = new Date();
                const messageTime = new Date(timestamp);
                const diffInHours = (now - messageTime) / (1000 * 60 * 60);

                if (diffInHours < 24) {
                    return messageTime.toLocaleTimeString([], {
                        hour: '2-digit',
                        minute: '2-digit'
                    });
                } else {
                    return messageTime.toLocaleDateString([], {
                        month: 'short',
                        day: 'numeric'
                    });
                }
            } catch (e) {
                console.error('Error formatting time:', e);
                return '';
            }
        }

        function getProfilePicture(user) {
            if (!user) return '{{ asset('portal/assets/img/no-image.png') }}';
            return user.profile_picture ||
                user.getUserPic?.() ||
                '{{ asset('portal/assets/img/no-image.png') }}';
        }

        function escapeHtml(unsafe) {
            if (!unsafe) return '';
            return unsafe.toString()
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }

        // Auto-refresh messages every 10 seconds
        setInterval(() => {
            if (currentOrderId) {
                loadMessages(currentOrderId);
            }
        }, 10000);

        // Handle Enter key in message input
        document.getElementById('message-input').addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                document.getElementById('send-message-form').dispatchEvent(new Event('submit'));
            }
        });
    </script>
@endsection
