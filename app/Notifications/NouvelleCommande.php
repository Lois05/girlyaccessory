<?php

namespace App\Notifications;

use App\Models\Commande;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;

class NouvelleCommande extends Notification implements ShouldQueue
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
            'type' => 'commande',
            'commande_id' => $this->commande->id,
            'numero_commande' => $this->commande->numero_commande,
            'client' => $this->commande->utilisateur->prenom . ' ' . $this->commande->utilisateur->nom,
            'montant' => $this->commande->total,
            'message' => "🛒 Nouvelle commande #{$this->commande->numero_commande} de {$this->commande->utilisateur->prenom}",
            'url' => route('admin.commandes.show', $this->commande->id),
            'icon' => 'ni ni-cart',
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
