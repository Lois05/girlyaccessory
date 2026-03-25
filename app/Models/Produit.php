<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Produit extends Model
{
      use HasFactory;
    protected $table = 'produits';

    protected $fillable = [
        'nom',
        'slug',
        'description',
        'prix',
        'prix_comparaison',
        'stock',
        'sku',
        'image',
        'categorie_id',
        'est_active',
    ];

    protected $casts = [
        'prix' => 'float',
        'prix_comparaison' => 'float',
        'est_active' => 'boolean',
    ];

    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'categorie_id');
    }

    public function images()
    {
        return $this->hasMany(ImageProduit::class, 'produit_id');
    }

    public function variations()
    {
        return $this->hasMany(Variation::class, 'produit_id');
    }

    public function avis()
    {
        return $this->hasMany(Avis::class, 'produit_id');
    }

    public function favoris()
    {
        return $this->hasMany(Favori::class, 'produit_id');
    }

   public function getImageUrlAttribute()
{
    if ($this->image && file_exists(storage_path('app/public/' . $this->image))) {
        return asset('storage/' . $this->image);
    }
    // Retourne une image par défaut si tu en as une
    return asset('admin-assets/assets/images/no-image.jpg');
    // Ou retourne null pour gérer l'affichage du placeholder
    // return null;
}
}
