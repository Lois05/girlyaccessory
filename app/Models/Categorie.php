<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Categorie extends Model
{

      use HasFactory;
    protected $table = 'categories';

    protected $fillable = [
        'nom',
        'slug',
        'description',
        'categorie_parent_id',
        'est_active',
        'ordre',
    ];

    protected $casts = [
        'est_active' => 'boolean',
    ];

    public function parent()
    {
        return $this->belongsTo(Categorie::class, 'categorie_parent_id');
    }

    public function enfants()
    {
        return $this->hasMany(Categorie::class, 'categorie_parent_id');
    }

    public function produits()
    {
        return $this->hasMany(Produit::class, 'categorie_id');
    }

    public function scopeBlog($query)
{
    return $query->where('type', 'blog'); // ou une colonne spécifique
}
}
