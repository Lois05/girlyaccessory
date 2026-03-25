<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Variation extends Model
{
      use HasFactory;
    protected $table = 'variations';

    protected $fillable = [
        'produit_id',
        'prix',
        'stock',
        'sku',
        'image',
    ];

    protected $casts = [
        'prix' => 'float',
    ];

    public function produit()
    {
        return $this->belongsTo(Produit::class, 'produit_id');
    }

    public function valeursAttribut()
    {
        return $this->belongsToMany(ValeurAttribut::class, 'variation_valeurs', 'variation_id', 'valeur_attribut_id');
    }

    public function articlesPanier()
    {
        return $this->hasMany(ArticlePanier::class, 'variation_id');
    }

    public function articlesCommande()
    {
        return $this->hasMany(ArticleCommande::class, 'variation_id');
    }

    // Accesseur pour le prix effectif (si null, prend le prix du produit)
    public function getPrixEffectifAttribute()
    {
        return $this->prix ?? $this->produit->prix;
    }
}
