@extends("agent.layout.master")

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                    <h6>Notifications</h6>
                    <button class="btn btn-sm btn-primary" onclick="markAllAsRead()">Mark All as Read</button>
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive p-0">
                        <ul class="list-group list-group-flush">
                            @forelse ($notifications as $notification)
                                <li class="list-group-item border-bottom {{ $notification->status === 'pending' ? 'bg-gray-100' : '' }}">
                                    <a href="{{ $notification->data['url'] ?? '#' }}"
                                       class="d-flex align-items-center text-decoration-none"
                                       onclick="markAsRead('{{ $notification->id }}')">
                                        <div class="avatar avatar-sm me-3">
                                            <img src="{{ asset('portal/assets/img/team-4.jpg') }}" alt="avatar" class="rounded-circle">
                                        </div>
                                        <div class="d-flex flex-column">
                                            <h6 class="mb-1 text-sm {{ $notification->status === 'pending' ? 'font-weight-bold' : '' }}">
                                                {{ $notification->message }}
                                            </h6>
                                            <span class="text-xs text-secondary">
                                                <i class="fa fa-clock me-1"></i>
                                                {{ $notification->created_at->diffForHumans() }}
                                            </span>
                                        </div>
                                    </a>
                                </li>
                            @empty
                                <li class="list-group-item text-center py-4">
                                    <p class="text-muted">No notifications found</p>
                                </li>
                            @endforelse
                        </ul>
                    </div>
                    <div class="px-4 pt-3">
                        {{ $notifications->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
    // Reuse the same notification functions from the navbar
</script>
@endpush
