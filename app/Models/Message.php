<?php
// app/Models/Message.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Message extends Model
{
    use HasFactory;

    protected $table = 'messages';

    protected $fillable = [
        'conversation_id',
        'expediteur_id',
        'destinataire_id',
        'contenu',
        'piece_jointe',
        'lu',
        'lu_at'
    ];

    protected $casts = [
        'lu' => 'boolean',
        'lu_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Conversation associée
     */
    public function conversation()
    {
        return $this->belongsTo(Conversation::class, 'conversation_id');
    }

    /**
     * Expéditeur du message
     */
    public function expediteur()
    {
        return $this->belongsTo(User::class, 'expediteur_id');
    }

    /**
     * Destinataire du message
     */
    public function destinataire()
    {
        return $this->belongsTo(User::class, 'destinataire_id');
    }

    /**
     * Marquer le message comme lu
     */
    public function marquerLu()
    {
        if (!$this->lu) {
            $this->update([
                'lu' => true,
                'lu_at' => now()
            ]);
        }
    }

    /**
     * Vérifier si le message est lu
     */
    public function estLu()
    {
        return $this->lu === true;
    }

    /**
     * Obtenir le temps de lecture formaté
     */
    public function getLuAtFormattedAttribute()
    {
        return $this->lu_at ? $this->lu_at->diffForHumans() : null;
    }

    /**
     * Scope pour les messages non lus
     */
    public function scopeNonLus($query)
    {
        return $query->where('lu', false);
    }

    /**
     * Scope pour les messages d'une conversation
     */
    public function scopeDeConversation($query, $conversationId)
    {
        return $query->where('conversation_id', $conversationId);
    }

    /**
     * Scope pour les messages envoyés à un utilisateur
     */
    public function scopePourUtilisateur($query, $userId)
    {
        return $query->where('destinataire_id', $userId);
    }
}
