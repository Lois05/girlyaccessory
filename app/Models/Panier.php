<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
class Panier extends Model
{
      use HasFactory;
    protected $table = 'paniers';

    protected $fillable = [
        'utilisateur_id',
        'session_id',
        'statut',
    ];

    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'utilisateur_id');
    }

    public function articles()
    {
        return $this->hasMany(ArticlePanier::class, 'panier_id');
    }

    public function getTotalAttribute()
    {
        return $this->articles->reduce(function($total, $article) {
            return $total + ($article->prix_unitaire * $article->quantite);
        }, 0);
    }
}
