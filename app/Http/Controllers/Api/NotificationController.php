<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

class NotificationController extends Controller
{
    public function unread()
    {
        $user = Auth::user();
        $notifications = $user->notifications()
            ->whereNull('read_at')
            ->latest()
            ->limit(10)
            ->get();

        $html = view('admin.partials.notifications', compact('notifications'))->render();

        return response()->json([
            'count' => $user->notifications()->whereNull('read_at')->count(),
            'html' => $html
        ]);
    }

    public function markAsRead($id)
    {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->markAsRead();
        return response()->json(['success' => true]);
    }

    public function markAllAsRead()
    {
        Auth::user()->unreadNotifications()->update(['read_at' => now()]);
        return response()->json(['success' => true]);
    }
}
