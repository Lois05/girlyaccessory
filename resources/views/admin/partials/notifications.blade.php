@foreach($notifications as $notification)
<div class="nk-notification-item" data-id="{{ $notification->id }}">
    <div class="nk-notification-icon">
        <span class="badge badge-dot badge-{{ $notification->data['color'] ?? 'primary' }}"></span>
    </div>
    <div class="nk-notification-content">
        <div class="nk-notification-text">{{ $notification->data['message'] }}</div>
        <div class="nk-notification-time">{{ $notification->created_at->diffForHumans() }}</div>
    </div>
    <div class="nk-notification-actions">
        <a href="{{ $notification->data['url'] ?? '#' }}" class="btn btn-sm btn-primary">
            <em class="icon ni ni-eye"></em>
        </a>
        <button class="btn btn-sm btn-light mark-notification-read" data-id="{{ $notification->id }}">
            <em class="icon ni ni-check"></em>
        </button>
    </div>
</div>
@endforeach
