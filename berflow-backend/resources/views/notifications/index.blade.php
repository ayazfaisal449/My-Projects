@extends('layouts.portal.master')

@section('title', 'Notifications')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title">Notifications</h3>
                        <div class="card-tools">
                            <div class="input-group input-group-sm">
                                <input type="text" id="search-input" class="form-control"
                                    placeholder="Search notifications..." value="{{ request('search') }}">
                                <div class="input-group-append">
                                    <button class="btn btn-primary" id="search-btn">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th width="5%">#</th>
                                        <th width="65%">Notification</th>
                                        <th width="20%">Date</th>
                                        <th width="10%">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="notifications-container">
                                    <!-- Notifications will be loaded via AJAX -->
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="card-footer clearfix">
                        <div class="float-left">
                            <button class="btn btn-sm btn-success" id="mark-all-seen">
                                <i class="fas fa-check-circle"></i> Mark All as Seen
                            </button>
                            <button class="btn btn-sm btn-danger" id="clear-all">
                                <i class="fas fa-trash"></i> Clear All
                            </button>
                        </div>
                        <div class="float-right" id="pagination-links">
                            <!-- Pagination links will be loaded via AJAX -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Notification dropdown (for smaller screens) -->
    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right" id="notification-dropdown" style="display: none;">
        <!-- Dropdown content will be loaded via AJAX -->
    </div>
@endsection

@push('styles')
    <style>
        .notification-item {
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .notification-item:hover {
            background-color: #f8f9fa;
        }

        .notification-unread {
            background-color: #f8f9fa;
            font-weight: 500;
        }

        .notification-time {
            font-size: 0.8rem;
            color: #6c757d;
        }

        .empty-notifications {
            text-align: center;
            padding: 20px;
            color: #6c757d;
        }
    </style>
@endpush

@push('scripts')
    <script>
        $(document).ready(function() {
            // Load notifications on page load
            loadNotifications();

            // Search functionality
            $('#search-input').on('keyup', function(e) {
                if (e.key === 'Enter') {
                    loadNotifications();
                }
            });

            $('#search-btn').click(function() {
                loadNotifications();
            });

            // Mark all as seen
            $('#mark-all-seen').click(function() {
                $.ajax({
                    url: '{{ route('notifications.mark-all-seen') }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            loadNotifications();
                        }
                    },
                    error: function(xhr) {
                        toastr.error(xhr.responseJSON.message || 'Failed to mark all as seen');
                    }
                });
            });

            // Clear all notifications
            $('#clear-all').click(function() {
                if (!confirm('Are you sure you want to clear all notifications?')) {
                    return;
                }

                $.ajax({
                    url: '{{ route('notifications.clear-all') }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            loadNotifications();
                        }
                    },
                    error: function(xhr) {
                        toastr.error(xhr.responseJSON.message ||
                            'Failed to clear all notifications');
                    }
                });
            });

            // Function to load notifications
            function loadNotifications(page = 1) {
                const search = $('#search-input').val();
                const status = '{{ request('status') }}';

                $.ajax({
                    url: '{{ route('notifications.paginated') }}',
                    method: 'GET',
                    data: {
                        page: page,
                        search: search,
                        status: status,
                        per_page: 15
                    },
                    success: function(response) {
                        if (response.success) {
                            renderNotifications(response.data.data);
                            renderPagination(response.data);
                            updateUnreadCount(response.unread_count);
                        }
                    },
                    error: function(xhr) {
                        toastr.error(xhr.responseJSON.message || 'Failed to load notifications');
                    }
                });
            }

            // Function to render notifications
            function renderNotifications(notifications) {
                const container = $('#notifications-container');
                container.empty();

                if (notifications.length === 0) {
                    container.append(`
                <tr>
                    <td colspan="4" class="empty-notifications">
                        <i class="fas fa-bell-slash fa-2x mb-2"></i>
                        <p>No notifications found</p>
                    </td>
                </tr>
            `);
                    return;
                }

                notifications.forEach(function(notification, index) {
                    const notificationClass = notification.status === 'Unseen' ? 'notification-unread' : '';
                    const timeAgo = moment(notification.created_at).fromNow();

                    container.append(`
                <tr class="notification-item ${notificationClass}" data-id="${notification.id}">
                    <td>${index + 1}</td>
                    <td>
                        <div class="d-flex justify-content-between">
                            <span>${notification.notification.notification}</span>
                            <span class="notification-time">${timeAgo}</span>
                        </div>
                    </td>
                    <td>${moment(notification.created_at).format('MMM D, YYYY h:mm A')}</td>
                    <td>
                        <div class="btn-group">
                            <button class="btn btn-sm btn-info mark-seen" data-id="${notification.id}">
                                <i class="fas fa-check"></i>
                            </button>
                            <button class="btn btn-sm btn-danger delete-notification" data-id="${notification.id}">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `);
                });

                // Add click handlers for each notification
                $('.notification-item').click(function() {
                    const notificationId = $(this).data('id');
                    markAsSeen(notificationId);
                    // You can add additional logic here to handle the click (e.g., redirect)
                });

                // Add click handlers for mark as seen buttons
                $('.mark-seen').click(function(e) {
                    e.stopPropagation();
                    const notificationId = $(this).data('id');
                    markAsSeen(notificationId);
                });

                // Add click handlers for delete buttons
                $('.delete-notification').click(function(e) {
                    e.stopPropagation();
                    const notificationId = $(this).data('id');
                    deleteNotification(notificationId);
                });
            }

            // Function to render pagination
            function renderPagination(data) {
                const pagination = $('#pagination-links');
                pagination.empty();

                if (data.total > data.per_page) {
                    let links = '';

                    if (data.current_page > 1) {
                        links +=
                            `<a href="#" class="btn btn-sm btn-outline-primary mr-1" onclick="loadNotifications(${data.current_page - 1})">Previous</a>`;
                    }

                    for (let i = 1; i <= data.last_page; i++) {
                        if (i === data.current_page) {
                            links +=
                                `<a href="#" class="btn btn-sm btn-primary mr-1" onclick="return false;">${i}</a>`;
                        } else {
                            links +=
                                `<a href="#" class="btn btn-sm btn-outline-primary mr-1" onclick="loadNotifications(${i})">${i}</a>`;
                        }
                    }

                    if (data.current_page < data.last_page) {
                        links +=
                            `<a href="#" class="btn btn-sm btn-outline-primary" onclick="loadNotifications(${data.current_page + 1})">Next</a>`;
                    }

                    pagination.append(links);
                }
            }

            // Function to update unread count in the UI
            function updateUnreadCount(count) {
                $('.unread-count').text(count);
                if (count > 0) {
                    $('.unread-count').removeClass('d-none');
                } else {
                    $('.unread-count').addClass('d-none');
                }
            }

            // Function to mark notification as seen
            function markAsSeen(notificationId) {
                $.ajax({
                    url: `/notifications/${notificationId}/seen`,
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            $(`tr[data-id="${notificationId}"]`).removeClass('notification-unread');
                            updateUnreadCount(response.unread_count);
                        }
                    },
                    error: function(xhr) {
                        toastr.error(xhr.responseJSON.message || 'Failed to mark notification as seen');
                    }
                });
            }

            // Function to delete notification
            function deleteNotification(notificationId) {
                if (!confirm('Are you sure you want to delete this notification?')) {
                    return;
                }

                $.ajax({
                    url: `/notifications/${notificationId}`,
                    method: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            $(`tr[data-id="${notificationId}"]`).remove();
                            updateUnreadCount(response.unread_count);
                        }
                    },
                    error: function(xhr) {
                        toastr.error(xhr.responseJSON.message || 'Failed to delete notification');
                    }
                });
            }
        });
    </script>
@endpush
