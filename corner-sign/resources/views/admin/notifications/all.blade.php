@extends('admin.layout.master')

@section('title', 'All Notifications')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                        <h6 class="text-white text-capitalize ps-3">
                            <i class="fas fa-bell me-2"></i>All Notifications
                            <span class="badge bg-white text-primary ms-2">{{ $unreadCount }} unread</span>
                        </h6>
                    </div>
                </div>
                <div class="card-body px-0 pb-2">
                    @if($notifications->count() > 0)
                        <div class="table-responsive p-0">
                            <table class="table align-items-center mb-0">
                                <thead>
                                    <tr>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Notification</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Status</th>
                                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Date</th>
                                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($notifications as $notification)
                                        <tr class="{{ $notification->status === 'sent' || $notification->status === 'pending' ? 'table-warning' : '' }}">
                                            <td>
                                                <div class="d-flex px-2 py-1">
                                                    <div class="me-3">
                                                        <div class="avatar avatar-sm rounded-circle bg-primary d-flex align-items-center justify-content-center">
                                                            <i class="fas fa-bell text-white" style="font-size: 12px;"></i>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex flex-column justify-content-center">
                                                        <h6 class="mb-0 text-sm">{{ $notification->message }}</h6>
                                                        @if($notification->data && isset($notification->data['url']))
                                                            <p class="text-xs text-secondary mb-0">
                                                                <i class="fas fa-link me-1"></i>
                                                                <a href="{{ $notification->data['url'] }}" class="text-info">View Details</a>
                                                            </p>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                @if($notification->status === 'sent' || $notification->status === 'pending')
                                                    <span class="badge badge-sm bg-warning">Unread</span>
                                                @else
                                                    <span class="badge badge-sm bg-success">Read</span>
                                                @endif
                                            </td>
                                            <td class="align-middle text-center text-sm">
                                                <span class="text-secondary text-xs font-weight-bold">
                                                    {{ $notification->created_at->format('M d, Y') }}
                                                </span>
                                                <br>
                                                <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                                            </td>
                                            <td class="align-middle text-center">
                                                @if($notification->status === 'sent' || $notification->status === 'pending')
                                                    <button class="btn btn-link text-success text-sm font-weight-bold px-3 mb-0" 
                                                            onclick="markAsRead('{{ $notification->id }}')">
                                                        <i class="fas fa-check me-1"></i>Mark as Read
                                                    </button>
                                                @else
                                                    <span class="text-muted text-sm">Already Read</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $notifications->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-bell-slash text-muted" style="font-size: 48px;"></i>
                            <h5 class="text-muted mt-3">No notifications found</h5>
                            <p class="text-muted">You don't have any notifications yet.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    // Mark notification as read
    function markAsRead(notificationId) {
        $.ajax({
            url: '{{ route("admin.notifications.mark-as-read", ":id") }}'.replace(':id', notificationId),
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    // Reload the page to update the status
                    location.reload();
                } else {
                    alert('Failed to mark notification as read');
                }
            },
            error: function(xhr) {
                console.error('Failed to mark notification as read:', xhr.responseText);
                alert('Failed to mark notification as read');
            }
        });
    }

    // Mark all notifications as read
    function markAllAsRead() {
        if (confirm('Are you sure you want to mark all notifications as read?')) {
            $.ajax({
                url: '{{ route("admin.notifications.mark-all-as-read") }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        location.reload();
                    } else {
                        alert('Failed to mark all notifications as read');
                    }
                },
                error: function(xhr) {
                    console.error('Failed to mark all notifications as read:', xhr.responseText);
                    alert('Failed to mark all notifications as read');
                }
            });
        }
    }
</script>
@endsection
