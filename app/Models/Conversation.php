<?php
// app/Models/Conversation.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Conversation extends Model
{
    use HasFactory;

    protected $table = 'conversations';

    protected $fillable = [
        'client_id',
        'admin_id',
        'statut',
        'dernier_message_at'
    ];

    protected $casts = [
        'dernier_message_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Client de la conversation
     */
    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    /**
     * Admin assigné à la conversation
     */
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    /**
     * Tous les messages de la conversation
     */
    public function messages()
    {
        return $this->hasMany(Message::class, 'conversation_id');
    }

    /**
     * Dernier message de la conversation
     */
    public function dernierMessage()
    {
        return $this->hasOne(Message::class, 'conversation_id')->latest();
    }

    /**
     * Messages non lus pour un utilisateur donné
     */
    public function messagesNonLus($userId)
    {
        return $this->messages()
            ->where('destinataire_id', $userId)
            ->where('lu', false)
            ->count();
    }

    /**
     * Marquer tous les messages comme lus pour un utilisateur
     */
    public function marquerToutCommeLu($userId)
    {
        return $this->messages()
            ->where('destinataire_id', $userId)
            ->where('lu', false)
            ->update([
                'lu' => true,
                'lu_at' => now()
            ]);
    }

    /**
     * Scope pour les conversations ouvertes
     */
    public function scopeOuvertes($query)
    {
        return $query->where('statut', 'ouverte');
    }

    /**
     * Scope pour les conversations avec messages non lus
     */
    public function scopeAvecMessagesNonLus($query, $userId)
    {
        return $query->whereHas('messages', function($q) use ($userId) {
            $q->where('destinataire_id', $userId)
              ->where('lu', false);
        });
    }
}
