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

    $(document).ready(function() {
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

    $(document).on('keydown', 'input', function(e) {
        if (e.key === "Enter" || e.keyCode === 13) {
            e.preventDefault();
            return false;
        }
    });

    $(document).on('click', 'input[type="date"]', function() {
        this.showPicker?.();
    });
</script>
<!-- Functions -->
<script src="{{ asset('portal/assets/js/functions.js') }}?v={{ time() }}"></script>

<!-- Github Buttons -->
<script async defer src="https://buttons.github.io/buttons.js"></script>

<!-- Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc -->
<script src="{{ asset('portal/assets/js/soft-ui-dashboard.min.js?v=1.2.0') }}"></script>

{{-- Notification Script --}}
<script>
    function markAsRead(notificationId) {
        fetch(`/agent/notifications/${notificationId}/read`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update badge count
                    document.querySelector('.badge .large').textContent = data.unread_count;

                    // Optionally remove the 'new' indicator from the notification
                    const notificationElement = document.querySelector(`a[onclick*="${notificationId}"]`);
                    if (notificationElement) {
                        notificationElement.classList.remove('unread');
                    }
                }
            });
    }

    function markAllAsRead() {
        fetch('/agent/notifications/read-all', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update badge count to 0
                    document.querySelector('.badge .large').textContent = '0';

                    // Optionally mark all notifications as read in the UI
                    document.querySelectorAll('.unread').forEach(el => {
                        el.classList.remove('unread');
                    });
                }
            });
    }

    // Periodically check for new notifications (every 60 seconds)
    setInterval(() => {
        fetch('/agent/notifications/unread-count')
            .then(response => response.json())
            .then(data => {
                document.querySelector('.badge .large').textContent = data.count;
            });
    }, 60000);
</script>
@yield('script')
