<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;

class NouvelInscrit extends Notification implements ShouldQueue
{
    use Queueable;

    protected $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public function via($notifiable)
    {
        return ['database', 'broadcast'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'type' => 'inscription',
            'user_id' => $this->user->id,
            'prenom' => $this->user->prenom,
            'nom' => $this->user->nom,
            'email' => $this->user->email,
            'message' => "👤 Nouvel inscrit : {$this->user->prenom} {$this->user->nom}",
            'url' => route('admin.clients.show', $this->user->id),
            'icon' => 'ni ni-users',
            'color' => 'info'
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'id' => $this->id,
            'data' => $this->toDatabase($notifiable),
            'created_at' => now()->toISOString()
        ]);
    }
}
