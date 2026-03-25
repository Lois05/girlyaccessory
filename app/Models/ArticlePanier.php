<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class ArticlePanier extends Model
{

      use HasFactory;
    protected $table = 'articles_panier';

    protected $fillable = [
        'panier_id',
        'variation_id',
        'quantite',
        'prix_unitaire',
    ];

    protected $casts = [
        'prix_unitaire' => 'float',
    ];

    public function panier()
    {
        return $this->belongsTo(Panier::class, 'panier_id');
    }

    public function variation()
    {
        return $this->belongsTo(Variation::class, 'variation_id');
    }

    public function getTotalAttribute()
    {
        return $this->prix_unitaire * $this->quantite;
    }
}
