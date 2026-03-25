<div class="nk-notification-item dropdown-inner {{ $read ? '' : 'is-unread' }}" data-id="{{ $id }}">
    <div class="nk-notification-icon">
        <em class="icon icon-circle {{ $bg }} ni {{ $icon }}"></em>
    </div>
    <div class="nk-notification-content">
        <div class="nk-notification-text">{{ $title }}</div>
        <div class="nk-notification-text small text-muted">{{ $message }}</div>
        <div class="nk-notification-time">{{ $time }}</div>
    </div>
    @if(!$read)
    <div class="nk-notification-action">
        <button class="btn btn-sm btn-icon btn-trigger mark-notification-read" data-id="{{ $id }}" title="Marquer comme lu">
            <em class="icon ni ni-check-circle"></em>
        </button>
    </div>
    @endif
</div>
