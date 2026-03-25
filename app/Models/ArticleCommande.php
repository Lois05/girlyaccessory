<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArticleCommande extends Model
{
    use HasFactory;

    protected $table = 'articles_commande';

    protected $fillable = [
        'commande_id',
        'variation_id',
        'quantite',
        'prix_unitaire',
        'total_ligne'
    ];

    public function commande()
    {
        return $this->belongsTo(Commande::class, 'commande_id');
    }

    public function variation()
    {
        return $this->belongsTo(Variation::class, 'variation_id');
    }

    public function produit()
    {
        return $this->hasOneThrough(
            Produit::class,
            Variation::class,
            'id',
            'id',
            'variation_id',
            'produit_id'
        );
    }
}