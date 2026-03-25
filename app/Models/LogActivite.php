<?php
// app/Models/LogActivite.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LogActivite extends Model
{
    use HasFactory;

    protected $table = 'logs_activite';

    protected $fillable = [
        'type',
        'reference_id',
        'message',
        'details'
    ];

    protected $casts = [
        'details' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Types de logs disponibles
     */
    const TYPES = [
        'commande',
        'inscription',
        'paiement',
        'avis',
        'stock',
        'message'
    ];

    /**
     * Relation polymorphique avec l'entité concernée
     */
    public function reference()
    {
        return $this->morphTo();
    }

    /**
     * Si le log concerne une commande
     */
    public function commande()
    {
        return $this->belongsTo(Commande::class, 'reference_id')
            ->when($this->type === 'commande', fn($q) => $q);
    }

    /**
     * Si le log concerne un utilisateur
     */
    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'reference_id')
            ->when(in_array($this->type, ['inscription', 'connexion']), fn($q) => $q);
    }

    /**
     * Créer un log d'activité
     */
    public static function ajouter($type, $message, $referenceId = null, $details = [])
    {
        return self::create([
            'type' => $type,
            'reference_id' => $referenceId,
            'message' => $message,
            'details' => $details
        ]);
    }

    /**
     * Log pour une nouvelle commande
     */
    public static function nouvelleCommande($commande)
    {
        return self::ajouter(
            'commande',
            "🛒 Nouvelle commande #{$commande->numero_commande}",
            $commande->id,
            [
                'montant' => $commande->total,
                'client' => $commande->utilisateur->email,
                'numero' => $commande->numero_commande
            ]
        );
    }

    /**
     * Log pour un nouvel inscrit
     */
    public static function nouvelInscrit($user)
    {
        return self::ajouter(
            'inscription',
            "👤 Nouvel inscrit : {$user->prenom} {$user->nom}",
            $user->id,
            [
                'email' => $user->email,
                'nom_complet' => $user->prenom . ' ' . $user->nom
            ]
        );
    }

    /**
     * Log pour un paiement
     */
    public static function paiementRecu($commande)
    {
        return self::ajouter(
            'paiement',
            "💰 Paiement reçu pour commande #{$commande->numero_commande}",
            $commande->id,
            [
                'montant' => $commande->total,
                'methode' => $commande->paiements->first()?->methode
            ]
        );
    }

    /**
     * Log pour un nouvel avis
     */
    public static function nouvelAvis($avis)
    {
        return self::ajouter(
            'avis',
            "⭐ Nouvel avis {$avis->note}/5",
            $avis->id,
            [
                'produit' => $avis->produit->nom,
                'note' => $avis->note
            ]
        );
    }

    /**
     * Log pour stock faible
     */
    public static function stockFaible($produit)
    {
        return self::ajouter(
            'stock',
            "⚠️ Stock faible : {$produit->nom}",
            $produit->id,
            [
                'stock' => $produit->stock,
                'sku' => $produit->sku
            ]
        );
    }

    /**
     * Scope pour les logs récents
     */
    public function scopeRecents($query, $limit = 10)
    {
        return $query->latest()->limit($limit);
    }

    /**
     * Scope par type
     */
    public function scopeDeType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Obtenir l'icône correspondant au type
     */
    public function getIconeAttribute()
    {
        return match($this->type) {
            'commande' => '🛒',
            'inscription' => '👤',
            'paiement' => '💰',
            'avis' => '⭐',
            'stock' => '📦',
            'message' => '💬',
            default => '📌'
        };
    }

    /**
     * Obtenir la couleur pour l'affichage
     */
    public function getCouleurAttribute()
    {
        return match($this->type) {
            'commande' => 'success',
            'inscription' => 'info',
            'paiement' => 'primary',
            'avis' => 'warning',
            'stock' => 'danger',
            'message' => 'secondary',
            default => 'light'
        };
    }
}
