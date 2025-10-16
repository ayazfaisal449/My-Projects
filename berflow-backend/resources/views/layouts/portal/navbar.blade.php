<!-- Navbar -->
<nav class="navbar navbar-main navbar-expand-lg position-sticky position-fixed shadow-none z-index-sticky" id="navbarBlur"
    data-scroll="true" style="background-color: #F4F5F6;">
    <div class="container-fluid py-1 px-3">

        @yield('breadcrumb')

        <div class="sidenav-toggler sidenav-toggler-inner d-xl-block d-none me-2">
            <a href="javascript:;" class="nav-link text-body p-0">
                <div class="sidenav-toggler-inner">
                    <i class="sidenav-toggler-line"></i>
                    <i class="sidenav-toggler-line"></i>
                    <i class="sidenav-toggler-line"></i>
                </div>
            </a>
        </div>

        <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
            <div class="ms-md-auto pe-md-3 d-flex align-items-center">
                <!-- Search can be added here if needed -->
            </div>

            <ul class="navbar-nav justify-content-end">
                <!-- Dynamic Notifications Dropdown -->
                <li class="nav-item dropdown pe-2 d-flex align-items-center">
                    <a href="javascript:;" class="nav-link text-body position-relative" id="dropdownMenuButton"
                        data-bs-toggle="dropdown" aria-expanded="false" onclick="loadNotifications()">
                        <i class="fas fa-bell cursor-pointer" style="font-size: 18px; color: #6c757d;"></i>
                        <!-- Dynamic notification badge -->
                        <span id="notification-badge"
                            class="position-absolute translate-middle badge rounded-pill bg-danger border border-white d-none">
                            <span id="notification-count" class="large">0</span>
                            <span class="visually-hidden">unread notifications</span>
                        </span>
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end px-2 py-3 me-sm-n4" aria-labelledby="dropdownMenuButton"
                        style="width: 350px; max-height: 500px; overflow-y: auto;">

                        <!-- Notification Header -->
                        <div class="p-2 mb-1 d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">Notifications</h6>
                                <p class="mb-0 text-sm" id="notification-summary">Loading...</p>
                            </div>
                            <button class="btn btn-sm btn-outline-secondary" onclick="markAllAsRead()" id="mark-all-btn"
                                style="display: none;">
                                Mark All Read
                            </button>
                        </div>

                        <hr class="horizontal dark" />

                        <!-- Loading State -->
                        <div id="notifications-loading" class="text-center py-3">
                            <div class="spinner-border spinner-border-sm" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="text-sm mt-2 mb-0">Loading notifications...</p>
                        </div>

                        <!-- Notifications Container -->
                        <div id="notifications-container">
                            <!-- Dynamic notifications will be loaded here -->
                        </div>

                        <!-- Empty State -->
                        <div id="no-notifications" class="text-center py-4 d-none">
                            <svg width="120" height="120" viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg">
                                <defs>
                                    <linearGradient id="bellGradient" x1="0%" y1="0%" x2="100%"
                                        y2="100%">
                                        <stop offset="0%" style="stop-color:#e0e0e0;stop-opacity:1" />
                                        <stop offset="100%" style="stop-color:#bdbdbd;stop-opacity:1" />
                                    </linearGradient>
                                </defs>

                                <!-- Background circle -->
                                <circle cx="60" cy="60" r="55" fill="#f5f5f5" stroke="#e0e0e0"
                                    stroke-width="2" />

                                <!-- Bell icon -->
                                <g transform="translate(60, 60)">
                                    <!-- Bell body -->
                                    <path
                                        d="M-12 -8 C-12 -18, -6 -24, 0 -24 C6 -24, 12 -18, 12 -8 L12 4 C12 8, 16 8, 16 12 L-16 12 C-16 8, -12 8, -12 4 Z"
                                        fill="url(#bellGradient)" stroke="#9e9e9e" stroke-width="1" />

                                    <!-- Bell clapper -->
                                    <circle cx="0" cy="16" r="3" fill="#9e9e9e" />

                                    <!-- Notification dot (crossed out) -->
                                    <circle cx="8" cy="-16" r="6" fill="#f5f5f5" stroke="#e0e0e0"
                                        stroke-width="2" />

                                    <!-- Cross/slash over the notification area -->
                                    <line x1="-18" y1="-18" x2="18" y2="18" stroke="#bdbdbd"
                                        stroke-width="3" opacity="0.7" />
                                </g>

                                <!-- Subtle shadow -->
                                <ellipse cx="60" cy="110" rx="30" ry="5" fill="#e0e0e0"
                                    opacity="0.3" />
                            </svg>
                            <p class="text-sm text-muted mt-2 mb-0">No notifications yet</p>
                        </div>

                        <hr class="horizontal dark" id="notifications-divider" style="display: none;" />

                        <!-- Footer Actions -->
                        <div class="text-center" id="notification-actions" style="display: none;">
                            <a href="{{ route('notifications.show') }}"
                                class="text-info font-weight-bold text-sm text-decoration-underline">
                                View All Notifications
                            </a>
                        </div>
                    </ul>
                </li>

                <li class="nav-item d-xl-none d-flex align-items-center">
                    <a href="javascript:;" class="nav-link text-body p-0" id="iconNavbarSidenav">
                        <div class="sidenav-toggler-inner">
                            <i class="sidenav-toggler-line"></i>
                            <i class="sidenav-toggler-line"></i>
                            <i class="sidenav-toggler-line"></i>
                        </div>
                    </a>
                </li>
                <li class="nav-item  d-flex align-items-center ">
                    <a href="#" class="nav-link w-100" id="profileDropdown" data-bs-toggle="dropdown"
                        aria-expanded="false">

                        <div class="avatar avatar-md bg-light align-items-center text-center rounded-circle">
                            <img src="{{ auth()->user()->getUserPic() }}" class="avatar avatar-md rounded-circle" />
                        </div>

                    </a>
                    <ul class="dropdown-menu dropdown-menu-end px-2  me-sm-3   mt-n1 custom-dropdown-position"
                        aria-labelledby="profileDropdown">
                        <li class="mb-2">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item ">
                                    <div class="d-flex align-items-center">
                                        <img src="{{ asset('portal/assets/img/logout-icon.png') }}" class="me-2"
                                            alt="Logout Icon">
                                        <span>Logout</span>
                                    </div>

                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Custom CSS -->
<style>
    .notification-item {
        transition: all 0.3s ease;
        border-left: 3px solid transparent;
    }

    .notification-item.unread {
        background-color: #f8f9ff;
        border-left-color: #667eea;
    }

    .notification-item.read {
        background-color: transparent;
        opacity: 0.8;
    }

    .notification-item:hover {
        background-color: #f1f3f4;
        border-radius: 8px;
    }

    .notification-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        font-size: 14px;
    }

    .notification-time {
        font-size: 11px;
        color: #6c757d;
    }

    .notification-badge-pulse {
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.1);
        }

        100% {
            transform: scale(1);
        }
    }

    #notification-badge.has-new {
        animation: pulse 2s infinite;
    }

    .dropdown-menu {
        box-shadow: 0 4px 25px rgba(0, 0, 0, 0.15);
        border: none;
        border-radius: 12px;
    }
</style>

<!-- Notification JavaScript -->
<script>
    let notificationsLoaded = false;
    let currentNotifications = [];

    // Load notifications on dropdown open
    function loadNotifications() {
        if (notificationsLoaded) {
            return; // Already loaded
        }

        showLoading(true);

        fetch('/notifications', {
                method: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + getAuthToken(),
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    currentNotifications = data.data.data || [];
                    displayNotifications(currentNotifications);
                    updateNotificationBadge(data.unread_count || 0);
                    notificationsLoaded = true;
                } else {
                    showError('Failed to load notifications');
                }
            })
            .catch(error => {
                console.error('Error loading notifications:', error);
                showError('Error loading notifications');
            })
            .finally(() => {
                showLoading(false);
            });
    }

    // Display notifications in dropdown
    function displayNotifications(notifications) {
        const container = document.getElementById('notifications-container');
        const noNotifications = document.getElementById('no-notifications');
        const divider = document.getElementById('notifications-divider');
        const actions = document.getElementById('notification-actions');
        const markAllBtn = document.getElementById('mark-all-btn');

        if (!notifications || notifications.length === 0) {
            container.innerHTML = '';
            noNotifications.classList.remove('d-none');
            divider.style.display = 'none';
            actions.style.display = 'none';
            markAllBtn.style.display = 'none';
            updateSummary(0, 0);
            return;
        }

        noNotifications.classList.add('d-none');
        divider.style.display = 'block';
        actions.style.display = 'block';

        const unseenCount = notifications.filter(n => n.status === 'Unseen').length;
        if (unseenCount > 0) {
            markAllBtn.style.display = 'inline-block';
        }

        container.innerHTML = notifications.map(notification => createNotificationHTML(notification)).join('');
        updateSummary(notifications.length, unseenCount);
    }

    // Create HTML for single notification
    function createNotificationHTML(notification) {
        const isUnread = notification.status === 'Unseen';
        const timeAgo = formatTimeAgo(notification.created_at);
        const notificationText = notification.notification?.notification || 'No content';

        return `
        <div class="notification-item ${isUnread ? 'unread' : 'read'} mb-2 p-2 rounded cursor-pointer"
             onclick="markNotificationAsRead(${notification.id})"
             data-notification-id="${notification.id}">
            <div class="d-flex">
                <div class="notification-avatar me-3 flex-shrink-0">
                    <i class="fas fa-bell"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="d-flex justify-content-between align-items-start">
                        <h6 class="text-sm font-weight-normal mb-1 ${isUnread ? 'font-weight-bold' : ''}"
                            style="line-height: 1.4;">
                            ${truncateText(notificationText, 60)}
                        </h6>
                        ${isUnread ? '<div class="bg-primary rounded-circle" style="width: 8px; height: 8px;"></div>' : ''}
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="notification-time mb-0">
                            <i class="fa fa-clock me-1"></i>
                            ${timeAgo}
                        </p>
                        ${isUnread ? '<span class="badge badge-sm bg-primary">NEW</span>' : ''}
                    </div>
                </div>
            </div>
        </div>
    `;
    }

    // Mark single notification as read
    function markNotificationAsRead(notificationId) {
        fetch(`/notifications/${notificationId}/seen`, {
                method: 'PATCH',
                headers: {
                    'Authorization': 'Bearer ' + getAuthToken(),
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update the notification in the UI
                    const notificationElement = document.querySelector(
                        `[data-notification-id="${notificationId}"]`);
                    if (notificationElement) {
                        notificationElement.classList.remove('unread');
                        notificationElement.classList.add('read');

                        // Remove NEW badge and unread styling
                        const newBadge = notificationElement.querySelector('.badge');
                        if (newBadge) newBadge.remove();

                        const title = notificationElement.querySelector('h6');
                        if (title) title.classList.remove('font-weight-bold');

                        const indicator = notificationElement.querySelector('.bg-primary.rounded-circle');
                        if (indicator) indicator.remove();
                    }

                    // Update badge count
                    refreshNotificationBadge();

                    // Update summary
                    const unseenCount = currentNotifications.filter(n => n.status === 'Unseen' && n.id !==
                        notificationId).length;
                    updateSummary(currentNotifications.length, unseenCount);

                    // Update current notifications array
                    const notification = currentNotifications.find(n => n.id === notificationId);
                    if (notification) {
                        notification.status = 'Seen';
                    }
                }
            })
            .catch(error => {
                console.error('Error marking notification as read:', error);
            });
    }

    // Mark all notifications as read
    function markAllAsRead() {
        fetch('/notifications/mark-all-seen', {
                method: 'PATCH',
                headers: {
                    'Authorization': 'Bearer ' + getAuthToken(),
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update all notifications in the UI
                    document.querySelectorAll('.notification-item.unread').forEach(element => {
                        element.classList.remove('unread');
                        element.classList.add('read');

                        const newBadge = element.querySelector('.badge');
                        if (newBadge) newBadge.remove();

                        const title = element.querySelector('h6');
                        if (title) title.classList.remove('font-weight-bold');

                        const indicator = element.querySelector('.bg-primary.rounded-circle');
                        if (indicator) indicator.remove();
                    });

                    // Update badge
                    updateNotificationBadge(0);

                    // Update summary and hide mark all button
                    updateSummary(currentNotifications.length, 0);
                    document.getElementById('mark-all-btn').style.display = 'none';

                    // Update current notifications array
                    currentNotifications.forEach(notification => {
                        notification.status = 'Seen';
                    });
                }
            })
            .catch(error => {
                console.error('Error marking all notifications as read:', error);
            });
    }

    // Update notification badge
    function updateNotificationBadge(count) {
        const badge = document.getElementById('notification-badge');
        const countElement = document.getElementById('notification-count');

        if (count > 0) {
            badge.classList.remove('d-none');
            badge.classList.add('has-new');
            countElement.textContent = count > 99 ? '99+' : count;
        } else {
            badge.classList.add('d-none');
            badge.classList.remove('has-new');
        }
    }

    // Refresh notification badge count
    function refreshNotificationBadge() {
        fetch('/notifications/stats', {
                method: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + getAuthToken(),
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateNotificationBadge(data.data.unseen || 0);
                }
            })
            .catch(error => {
                console.error('Error refreshing badge:', error);
            });
    }

    // Update summary text
    function updateSummary(total, unseen) {
        const summary = document.getElementById('notification-summary');
        if (total === 0) {
            summary.textContent = 'No notifications';
        } else if (unseen === 0) {
            summary.textContent = `You have ${total} notification${total !== 1 ? 's' : ''}`;
        } else {
            summary.textContent = `You have ${unseen} unread notification${unseen !== 1 ? 's' : ''}`;
        }
    }

    // Helper functions
    function showLoading(show) {
        const loading = document.getElementById('notifications-loading');
        loading.style.display = show ? 'block' : 'none';
    }

    function showError(message) {
        const container = document.getElementById('notifications-container');
        container.innerHTML = `
        <div class="text-center py-3">
            <i class="fas fa-exclamation-triangle text-warning mb-2"></i>
            <p class="text-sm text-muted mb-0">${message}</p>
        </div>
    `;
    }

    function truncateText(text, maxLength) {
        if (text.length <= maxLength) return text;
        return text.substring(0, maxLength) + '...';
    }

    function formatTimeAgo(dateString) {
        const date = new Date(dateString);
        const now = new Date();
        const diffInSeconds = Math.floor((now - date) / 1000);

        if (diffInSeconds < 60) return 'Just now';
        if (diffInSeconds < 3600) return Math.floor(diffInSeconds / 60) + 'm ago';
        if (diffInSeconds < 86400) return Math.floor(diffInSeconds / 3600) + 'h ago';
        if (diffInSeconds < 2592000) return Math.floor(diffInSeconds / 86400) + 'd ago';

        return date.toLocaleDateString();
    }

    function getAuthToken() {
        // Return your auth token - adjust based on your auth system
        return localStorage.getItem('auth_token') || '';
        // Or if using session-based auth, you might not need this
    }

    // Initialize notification badge on page load
    document.addEventListener('DOMContentLoaded', function() {
        // Load initial notification count
        refreshNotificationBadge();

        // Optional: Set up periodic refresh (every 30 seconds)
        setInterval(refreshNotificationBadge, 30000);

        // Reset loaded state when dropdown closes
        document.getElementById('dropdownMenuButton').addEventListener('hidden.bs.dropdown', function() {
            // You can choose to keep notifications loaded or reset
            // notificationsLoaded = false;
        });
    });
</script>
