<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Avis extends Model
{
      use HasFactory;
    protected $table = 'avis';

    protected $fillable = [
        'utilisateur_id',
        'produit_id',
        'note',
        'titre',
        'commentaire',
        'est_approuve',
    ];

    protected $casts = [
        'note' => 'integer',
        'est_approuve' => 'boolean',
    ];

    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'utilisateur_id');
    }

    public function produit()
    {
        return $this->belongsTo(Produit::class, 'produit_id');
    }
}
