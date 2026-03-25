<?php

namespace App\Notifications;

use App\Models\Produit;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;

class StockFaible extends Notification implements ShouldQueue
{
    use Queueable;

    protected $produit;

    public function __construct(Produit $produit)
    {
        $this->produit = $produit;
    }

    public function via($notifiable)
    {
        return ['database', 'broadcast'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'type' => 'stock',
            'produit_id' => $this->produit->id,
            'nom' => $this->produit->nom,
            'stock' => $this->produit->stock,
            'message' => "⚠️ Stock faible : {$this->produit->nom} (plus que {$this->produit->stock})",
            'url' => route('admin.produits.edit', $this->produit->id),
            'icon' => 'ni ni-box',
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
