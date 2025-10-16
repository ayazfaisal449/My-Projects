@extends('layouts.portal.master')
@section('title')
    Notifications
@endsection
@section('type')
    {{ $role }}
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex">
            <li class="breadcrumb-item">
                <img src="{{ asset('portal/assets/images/grey-dashboard.png') }}" alt="Dashboard Icon" />
            </li>
            <li class="breadcrumb-item text-dark">Notifications</li>
        </ol>
    </nav>
@endsection
@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">All Notifications</h5>
                        <div>
                            <form action="{{ route('notifications.markAllRead') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-primary me-2">
                                    <i class="fas fa-check-double me-1"></i> Mark All as Read
                                </button>
                            </form>
                            <form action="{{ route('notifications.clearAll') }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-trash me-1"></i> Clear All
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="card-body px-0 pt-0 pb-2">
                        <div class="table-responsive p-0">
                            <div class="list-group list-group-flush">
                                @forelse($notifications as $notification)
                                    <div
                                        class="list-group-item border-bottom py-3 {{ $notification->unread() ? 'bg-gray-100' : '' }}">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="d-flex flex-column">
                                                <h6 class="mb-1 text-sm">{{ $notification->data['message'] }}</h6>
                                                <p class="text-xs text-secondary mb-0">
                                                    <i class="far fa-clock me-1"></i>
                                                    {{ $notification->created_at->diffForHumans() }}
                                                </p>
                                            </div>
                                            <div class="d-flex">
                                                @if ($notification->unread())
                                                    <form
                                                        action="{{ route('notifications.markAsRead', $notification->id) }}"
                                                        method="POST" class="me-2">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-outline-success">
                                                            <i class="fas fa-check me-1"></i> Mark Read
                                                        </button>
                                                    </form>
                                                @endif
                                                @isset($notification->data['action_url'])
                                                    <a href="{{ $notification->data['action_url'] }}"
                                                        class="btn btn-sm btn-outline-info">
                                                        <i class="fas fa-eye me-1"></i> View
                                                    </a>
                                                @endisset
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="list-group-item text-center py-4">
                                        <i class="fas fa-bell-slash fa-2x text-muted mb-3"></i>
                                        <p class="text-muted">No notifications found</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                    @if ($notifications->hasPages())
                        <div class="card-footer d-flex justify-content-center">
                            {{ $notifications->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
@endsection
