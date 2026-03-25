<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ValeurAttribut extends Model
{
      use HasFactory;
    protected $table = 'valeurs_attribut';

    protected $fillable = [
        'attribut_id',
        'valeur',
        'code_couleur',
        'ordre',
    ];

    public function attribut()
    {
        return $this->belongsTo(Attribut::class, 'attribut_id');
    }

    public function variations()
    {
        return $this->belongsToMany(Variation::class, 'variation_valeurs', 'valeur_attribut_id', 'variation_id');
    }
}
