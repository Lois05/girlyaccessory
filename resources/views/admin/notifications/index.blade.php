@extends('admin.layouts.admin')

@section('title', 'Notifications')

@section('content')
<div class="nk-block-head nk-block-head-sm">
    <div class="nk-block-between">
        <div class="nk-block-head-content">
            <h3 class="nk-block-title page-title">
                <em class="icon ni ni-bell me-2"></em>Notifications
            </h3>
        </div>
        <div class="nk-block-head-content">
            <form action="{{ route('admin.notifications.read-all') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-primary">
                    <em class="icon ni ni-check-circle"></em> Marquer tout comme lu
                </button>
            </form>
        </div>
    </div>
</div>

<div class="nk-block">
    <div class="card card-bordered">
        <div class="card-inner p-0">
            <div class="nk-notifications-list">
                @forelse($notifications as $notification)
                    @php
                        $icon = 'ni ni-bell';
                        $bg = 'bg-primary-dim';

                        if (isset($notification->data['type'])) {
                            switch ($notification->data['type']) {
                                case 'commande':
                                    $icon = 'ni ni-cart';
                                    $bg = 'bg-success-dim';
                                    break;
                                case 'avis':
                                    $icon = 'ni ni-star';
                                    $bg = 'bg-warning-dim';
                                    break;
                                case 'stock':
                                    $icon = 'ni ni-alert-circle';
                                    $bg = 'bg-danger-dim';
                                    break;
                                case 'client':
                                    $icon = 'ni ni-users';
                                    $bg = 'bg-info-dim';
                                    break;
                            }
                        }

                        $title = $notification->data['title'] ?? 'Notification';
                        $message = $notification->data['message'] ?? 'Vous avez une nouvelle notification';
                    @endphp

                    <div class="nk-notification-item dropdown-inner {{ $notification->read_at ? '' : 'is-unread' }}">
                        <div class="nk-notification-icon">
                            <em class="icon icon-circle {{ $bg }} ni {{ $icon }}"></em>
                        </div>
                        <div class="nk-notification-content">
                            <div class="nk-notification-text">{{ $title }}</div>
                            <div class="nk-notification-text small text-muted">{{ $message }}</div>
                            <div class="nk-notification-time">{{ $notification->created_at->diffForHumans() }}</div>
                        </div>
                        @if(!$notification->read_at)
                        <div class="nk-notification-action">
                            <form action="{{ route('admin.notifications.read', $notification->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-icon btn-trigger" title="Marquer comme lu">
                                    <em class="icon ni ni-check-circle"></em>
                                </button>
                            </form>
                        </div>
                        @endif
                    </div>
                @empty
                    <div class="text-center py-5">
                        <em class="icon ni ni-bell" style="font-size: 48px; opacity: 0.3;"></em>
                        <h5 class="mt-3">Aucune notification</h5>
                        <p class="text-muted">Vous n'avez pas encore de notifications.</p>
                    </div>
                @endforelse

                @if($notifications->hasPages())
                <div class="card-inner">
                    <div class="pagination justify-content-center">
                        {{ $notifications->links() }}
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
