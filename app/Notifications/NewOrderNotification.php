<?php

namespace App\Notifications;

use App\Models\Commande;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewOrderNotification extends Notification
{
    use Queueable;

    protected $commande;

    public function __construct(Commande $commande)
    {
        $this->commande = $commande;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'type' => 'commande',
            'title' => 'Nouvelle commande #' . $this->commande->numero_commande,
            'message' => 'Une nouvelle commande de ' . $this->commande->total . ' FCFA a été passée.',
            'commande_id' => $this->commande->id,
        ];
    }
}
