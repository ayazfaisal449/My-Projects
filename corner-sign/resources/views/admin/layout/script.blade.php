<!--   Core JS Files   -->
<script src="{{ asset('portal/assets/js/core/popper.min.js') }}"></script>
<script src="{{ asset('portal/assets/js/core/bootstrap.min.js') }}"></script>
<script src="{{ asset('portal/assets/js/plugins/perfect-scrollbar.min.js') }}"></script>
<script src="{{ asset('portal/assets/js/plugins/smooth-scrollbar.min.js') }}"></script>
<script src="{{ asset('portal/assets/js/plugins/sweetalert.min.js') }}"></script>

<!-- Kanban Scripts -->
<script src="{{ asset('portal/assets/js/plugins/dragula/dragula.min.js') }}"></script>
<script src="{{ asset('portal/assets/js/plugins/jkanban/jkanban.js') }}"></script>

<!-- jQuery -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>

<!-- Bootstrap Notify -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/mouse0270-bootstrap-notify/3.1.7/bootstrap-notify.min.js"></script>
<script>
    const STRIPE_PUBLIC_KEY = "{{ env('STRIPE_KEY') }}";
</script>
<script>
    let win = navigator.platform.indexOf('Win') > -1;
    if (win && document.querySelector('#sidenav-scrollbar')) {
        let options = {
            damping: '0.5'
        }
        Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
    }

    $(document).ready(function () {
        $('body').tooltip({
            selector: '[data-toggle="tooltip"]',
            trigger: 'hover',
        });
    });

    $(document).on('click', '.tab-link-update', function(event) {
        event.preventDefault();
        const tabName = $(this).data('tab');
        const url = new URL(window.location);
        url.searchParams.set('tab', tabName);
        window.history.pushState({}, '', url);
    });

    $(document).on('click', '.tab-link-remove', function(event) {
        event.preventDefault();
        const url = new URL(window.location);
        let tabName = $(this).data('tab');

        // Remove the 'tab' parameter from the URL
        url.searchParams.delete(tabName);

        // Update the browser's history without reloading the page
        window.history.pushState({}, '', url);
    });

    $(document).on('keydown', 'input', function (e) {
        if (e.key === "Enter" || e.keyCode === 13) {
            e.preventDefault();
            return false;
        }
    });

    $(document).on('click', 'input[type="date"]', function () {
        this.showPicker?.();
    });
</script>
<!-- Functions -->
<script src="{{ asset('portal/assets/js/functions.js') }}?v={{ time() }}"></script>

<!-- Github Buttons -->
<script async defer src="https://buttons.github.io/buttons.js"></script>

<!-- Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc -->
<script src="{{ asset('portal/assets/js/soft-ui-dashboard.min.js?v=1.2.0') }}"></script>

<!-- Notification Functions -->
<script>
    // Mark a specific notification as read
    function markAsRead(notificationId) {
        $.ajax({
            url: '{{ route("admin.notifications.mark-as-read", ":id") }}'.replace(':id', notificationId),
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    // Update UI - remove unread styling
                    $(`a[onclick="markAsRead('${notificationId}')"]`).removeClass('unread-notification');
                    
                    // Update unread count
                    updateUnreadCount();
                }
            },
            error: function(xhr) {
                console.error('Failed to mark notification as read:', xhr.responseText);
            }
        });
    }

    // Mark all notifications as read
    function markAllAsRead() {
        $.ajax({
            url: '{{ route("admin.notifications.mark-all-as-read") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    // Update UI - remove all unread styling
                    $('.unread-notification').removeClass('unread-notification');
                    
                    // Update unread count to 0
                    $('#unreadCount').text('0');
                    $('#dropdownUnreadCount').text('0');
                    
                    // Show success message
                    $.notify({
                        title: "<strong>Success!</strong>",
                        message: "<br>All notifications marked as read",
                        icon: "fa fa-check"
                    }, {
                        type: "success",
                        z_index: 2000,
                        animate: {
                            enter: "animated bounceInDown",
                            exit: "animated bounceOutUp"
                        }
                    });
                }
            },
            error: function(xhr) {
                console.error('Failed to mark all notifications as read:', xhr.responseText);
            }
        });
    }

    // Update unread notification count
    function updateUnreadCount() {
        $.ajax({
            url: '{{ route("admin.notifications.unread-count") }}',
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    $('#unreadCount').text(response.unread_count);
                    $('#dropdownUnreadCount').text(response.unread_count);
                    
                    // Hide badge if no unread notifications
                    if (response.unread_count === 0) {
                        $('#unreadCount').parent().hide();
                    } else {
                        $('#unreadCount').parent().show();
                    }
                }
            },
            error: function(xhr) {
                console.error('Failed to update unread count:', xhr.responseText);
            }
        });
    }

    // Refresh notifications list
    function refreshNotifications() {
        $.ajax({
            url: '{{ route("admin.notifications.get") }}',
            type: 'GET',
            data: {
                limit: 10,
                unread_only: true
            },
            success: function(response) {
                if (response.success) {
                    updateNotificationList(response.notifications);
                    updateUnreadCount();
                }
            },
            error: function(xhr) {
                console.error('Failed to refresh notifications:', xhr.responseText);
            }
        });
    }

    // Update notification list in dropdown
    function updateNotificationList(notifications) {
        const notificationList = $('#notificationList');
        
        if (notifications.length === 0) {
            notificationList.html(`
                <li class="mb-2">
                    <a class="dropdown-item border-radius-md" href="javascript:;">
                        <div class="d-flex py-3">
                            <div class="d-flex flex-column justify-content-center w-100 text-center">
                                <i class="fas fa-bell-slash text-muted mb-2" style="font-size: 24px;"></i>
                                <h6 class="text-sm font-weight-normal mb-1 text-muted">
                                    No unread notifications
                                </h6>
                                <small class="text-muted">You're all caught up!</small>
                            </div>
                        </div>
                    </a>
                </li>
            `);
            return;
        }

        let html = `
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="badge bg-primary">UNREAD</span>
                <small class="text-muted">${notifications.length} notifications</small>
            </div>
        `;
        
        notifications.forEach(function(notification) {
            html += `
                <li class="mb-2">
                    <a class="dropdown-item border-radius-md unread-notification"
                       href="javascript:;"
                       onclick="markAsRead('${notification.id}')">
                        <div class="d-flex py-2">
                            <div class="my-auto">
                                <div class="avatar avatar-sm rounded-circle bg-primary d-flex align-items-center justify-content-center">
                                    <i class="fas fa-bell text-white" style="font-size: 12px;"></i>
                                </div>
                            </div>
                            <div class="d-flex flex-column justify-content-center ms-2" style="flex: 1;">
                                <h6 class="text-sm font-weight-normal mb-1 text-dark">
                                    ${notification.message}
                                </h6>
                                <p class="text-xs text-secondary mb-0">
                                    <i class="fa fa-clock me-1"></i>
                                    ${formatTimeAgo(notification.created_at)}
                                </p>
                            </div>
                            <div class="my-auto">
                                <div class="badge bg-danger rounded-circle" style="width: 8px; height: 8px;"></div>
                            </div>
                        </div>
                    </a>
                </li>
            `;
        });
        
        // Add View All button
        html += `
            <div class="text-center mt-3">
                <a href="{{ route('admin.notifications.all') }}" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-list me-1"></i>View All Notifications
                </a>
            </div>
        `;
        
        notificationList.html(html);
    }

    // Format time ago (simple version)
    function formatTimeAgo(dateString) {
        const date = new Date(dateString);
        const now = new Date();
        const diffInSeconds = Math.floor((now - date) / 1000);
        
        if (diffInSeconds < 60) return 'Just now';
        if (diffInSeconds < 3600) return Math.floor(diffInSeconds / 60) + ' minutes ago';
        if (diffInSeconds < 86400) return Math.floor(diffInSeconds / 3600) + ' hours ago';
        return Math.floor(diffInSeconds / 86400) + ' days ago';
    }

    // Auto-refresh notifications every 30 seconds
    $(document).ready(function() {
        // Initial load
        updateUnreadCount();
        
        // Set up auto-refresh
        setInterval(function() {
            updateUnreadCount();
        }, 30000); // 30 seconds
    });
</script>

@yield('script')
