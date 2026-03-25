<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    use HasFactory;

    protected $table = 'commandes';

    protected $fillable = [
        'numero_commande',
        'utilisateur_id',
        'adresse_livraison_id',
        'adresse_facturation_id',
        'sous_total',
        'taxe',
        'frais_livraison',
        'total',
        'statut',
        'statut_paiement',
        'notes'
    ];

    protected $casts = [
        'sous_total' => 'decimal:2',
        'taxe' => 'decimal:2',
        'frais_livraison' => 'decimal:2',
        'total' => 'decimal:2'
    ];

    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'utilisateur_id');
    }

    public function adresseLivraison()
    {
        return $this->belongsTo(Adresse::class, 'adresse_livraison_id');
    }

    public function adresseFacturation()
    {
        return $this->belongsTo(Adresse::class, 'adresse_facturation_id');
    }

    public function articles()
    {
        return $this->hasMany(ArticleCommande::class, 'commande_id');
    }

    public function paiements()
    {
        return $this->hasMany(Paiement::class, 'commande_id');
    }
}