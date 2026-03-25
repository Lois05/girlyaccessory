<?php

namespace App\Notifications;

use App\Models\Avis;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;

class NouvelAvis extends Notification implements ShouldQueue
{
    use Queueable;

    protected $avis;

    public function __construct(Avis $avis)
    {
        $this->avis = $avis;
    }

    public function via($notifiable)
    {
        return ['database', 'broadcast'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'type' => 'avis',
            'avis_id' => $this->avis->id,
            'produit' => $this->avis->produit->nom,
            'note' => $this->avis->note,
            'message' => "⭐ Nouvel avis {$this->avis->note}/5 sur {$this->avis->produit->nom}",
            'url' => route('admin.avis.index'),
            'icon' => 'ni ni-star',
            'color' => 'warning'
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
