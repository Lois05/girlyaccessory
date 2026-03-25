<?php

namespace App\Notifications;

use App\Models\Commande;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;

class PaiementRecu extends Notification implements ShouldQueue
{
    use Queueable;

    protected $commande;

    public function __construct(Commande $commande)
    {
        $this->commande = $commande;
    }

    public function via($notifiable)
    {
        return ['database', 'broadcast'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'type' => 'paiement',
            'commande_id' => $this->commande->id,
            'numero_commande' => $this->commande->numero_commande,
            'montant' => $this->commande->total,
            'message' => "💰 Paiement reçu pour commande #{$this->commande->numero_commande}",
            'url' => route('admin.commandes.show', $this->commande->id),
            'icon' => 'ni ni-coin',
            'color' => 'success'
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
