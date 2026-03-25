<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable; // ← Cette ligne est cruciale pour les notifications

    protected $table = 'utilisateurs';

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'password',
        'sexe',
        'telephone',
        'photo',
        'est_admin',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'est_admin' => 'boolean',
    ];

    // Relations
    public function adresses()
    {
        return $this->hasMany(Adresse::class, 'utilisateur_id');
    }

    public function commandes()
    {
        return $this->hasMany(Commande::class, 'utilisateur_id');
    }

    public function avis()
    {
        return $this->hasMany(Avis::class, 'utilisateur_id');
    }

    public function favoris()
    {
        return $this->hasMany(Favori::class, 'utilisateur_id');
    }

    // Accesseur pour le nom complet
    public function getNomCompletAttribute()
    {
        return $this->prenom . ' ' . $this->nom;
    }

    // Accesseur pour l'avatar
    public function getAvatarAttribute()
    {
        if ($this->photo) {
            return asset('storage/'.$this->photo);
        }
        return null;
    }

      // Dans app/Models/User.php - À AJOUTER

/**
 * Conversations en tant que client
 */
public function conversationsClient()
{
    return $this->hasMany(Conversation::class, 'client_id');
}

/**
 * Conversations en tant qu'admin
 */
public function conversationsAdmin()
{
    return $this->hasMany(Conversation::class, 'admin_id');
}

/**
 * Messages envoyés
 */
public function messagesEnvoyes()
{
    return $this->hasMany(Message::class, 'expediteur_id');
}

/**
 * Messages reçus
 */
public function messagesRecus()
{
    return $this->hasMany(Message::class, 'destinataire_id');
}

/**
 * Messages non lus
 */
public function messagesNonLus()
{
    return $this->messagesRecus()->where('lu', false);
}

/**
 * Notifications non lues
 */
public function notificationsNonLues()
{
    return $this->unreadNotifications;
}

/**
 * Logs d'activité concernant cet utilisateur
 */
public function logsActivite()
{
    return $this->morphMany(LogActivite::class, 'reference');
}
}
