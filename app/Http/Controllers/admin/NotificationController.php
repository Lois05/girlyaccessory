<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

class NotificationController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();
        $notifications = $user->notifications()->paginate(20);
        return view('admin.notifications.index', compact('notifications'));
    }

    public function markAsRead($id)
    {
        /** @var User $user */
        $user = Auth::user();
        $notification = $user->notifications()->findOrFail($id);
        $notification->markAsRead();

        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }
        return back()->with('success', 'Notification marquée comme lue.');
    }

    public function markAllAsRead()
    {
        /** @var User $user */
        $user = Auth::user();
        $user->unreadNotifications->markAsRead();

        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }
        return back()->with('success', 'Toutes les notifications ont été marquées comme lues.');
    }

    public function getUnread()
    {
        /** @var User $user */
        $user = Auth::user();
        $unreadNotifications = $user->unreadNotifications;
        $count = $unreadNotifications->count();

        $html = '';
        foreach ($unreadNotifications->take(5) as $notification) {
            $html .= $this->renderNotification($notification);
        }

        return response()->json([
            'count' => $count,
            'html' => $html,
            'has_more' => $count > 5
        ]);
    }

    private function renderNotification($notification)
    {
        $icon = 'ni ni-bell';
        $bg = 'bg-primary-dim';
        $title = 'Notification';
        $message = 'Vous avez une nouvelle notification';
        $time = $notification->created_at->diffForHumans();

        // Analyse du type de notification
        if (isset($notification->data['type'])) {
            switch ($notification->data['type']) {
                case 'commande':
                    $icon = 'ni ni-cart';
                    $bg = 'bg-success-dim';
                    $title = 'Nouvelle commande';
                    $message = $notification->data['message'] ?? 'Une nouvelle commande a été passée';
                    break;

                case 'avis':
                    $icon = 'ni ni-star';
                    $bg = 'bg-warning-dim';
                    $title = 'Nouvel avis';
                    $message = $notification->data['message'] ?? 'Un nouvel avis a été publié';
                    break;

                case 'stock':
                    $icon = 'ni ni-alert-circle';
                    $bg = 'bg-danger-dim';
                    $title = 'Stock faible';
                    $message = $notification->data['message'] ?? 'Un produit a atteint le seuil minimal de stock';
                    break;

                case 'client':
                    $icon = 'ni ni-users';
                    $bg = 'bg-info-dim';
                    $title = 'Nouveau client';
                    $message = $notification->data['message'] ?? 'Un nouveau client s\'est inscrit';
                    break;
            }
        } else {
            // Si pas de type défini, on utilise les données brutes
            $title = $notification->data['title'] ?? 'Notification';
            $message = $notification->data['message'] ?? 'Vous avez une nouvelle notification';
        }

        return View::make('admin.notifications._item', [
            'id' => $notification->id,
            'icon' => $icon,
            'bg' => $bg,
            'title' => $title,
            'message' => $message,
            'time' => $time,
            'read' => $notification->read_at !== null
        ])->render();
    }
}
