import Echo from 'laravel-echo';
window.Pusher = require('pusher-js');

window.Echo = new Echo({
    broadcaster: 'pusher',
    key: import.meta.env.VITE_PUSHER_APP_KEY,
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
    forceTLS: true
});

class AdminDashboard {
    constructor(adminId) {
        this.adminId = adminId;
        this.init();
    }

    init() {
        this.listenForNotifications();
        this.loadNotifications();
        this.loadRecentMessages();
        setInterval(() => {
            this.loadNotifications();
            this.loadRecentMessages();
        }, 30000);
    }

    listenForNotifications() {
        if (!this.adminId) return;
        window.Echo.private(`App.Models.User.${this.adminId}`)
            .notification((notification) => {
                this.showToast(notification);
                this.addToLiveFeed(notification);
                this.incrementBadge();
            });
    }

    showToast(notification) {
        const toast = `
            <div class="toast-notification alert alert-${notification.data.color} alert-dismissible fade show" role="alert">
                <div class="d-flex align-items-center">
                    <span class="me-2">${notification.data.icon}</span>
                    <div>
                        <strong>${notification.data.message}</strong>
                        <div class="small">À l'instant</div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        $('#notification-toasts').prepend(toast);
        setTimeout(() => $('.toast-notification:first').alert('close'), 5000);
    }

    addToLiveFeed(notification) {
        const html = `
            <div class="activity-live-item border-bottom pb-2 mb-2">
                <small class="text-primary">À l'instant</small>
                <p class="mb-1">${notification.data.message}</p>
            </div>
        `;
        $('#live-activity-feed').prepend(html);
        if ($('#live-activity-feed .activity-live-item').length > 20) {
            $('#live-activity-feed .activity-live-item:last').remove();
        }
    }

    loadNotifications() {
        $.get('/admin/notifications/api/unread', (data) => {
            $('#notifications-container').html(data.html);
            if (data.count > 0) {
                $('#notification-badge').text(data.count).removeClass('d-none');
            } else {
                $('#notification-badge').addClass('d-none');
            }
        });
    }

    loadRecentMessages() {
        $.get('/admin/messages/api/recent', (data) => {
            $('#messages-container').html(data.html);
            if (data.count > 0) {
                $('#message-badge').text(data.count).removeClass('d-none');
            } else {
                $('#message-badge').addClass('d-none');
            }
        });
    }

    incrementBadge() {
        let count = parseInt($('#notification-badge').text()) || 0;
        $('#notification-badge').text(count + 1).removeClass('d-none');
    }
}

$(document).ready(function() {
    const adminId = $('#admin-id').val();
    if (adminId) {
        window.dashboard = new AdminDashboard(adminId);
    }

    // Marquer une notification comme lue
    $(document).on('click', '.mark-notification-read', function() {
        const id = $(this).data('id');
        const item = $(this).closest('.nk-notification-item');
        $.post(`/admin/notifications/api/${id}/read`, {
            _token: $('meta[name="csrf-token"]').attr('content')
        }, function() {
            item.fadeOut();
            window.dashboard.loadNotifications();
        });
    });

    // Marquer toutes comme lues
    $('#mark-all-read').on('click', function(e) {
        e.preventDefault();
        $.post('/admin/notifications/api/read-all', {
            _token: $('meta[name="csrf-token"]').attr('content')
        }, function() {
            $('#notifications-container').empty();
            $('#notification-badge').addClass('d-none');
        });
    });
});
