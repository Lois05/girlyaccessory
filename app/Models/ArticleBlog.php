<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArticleBlog extends Model
{
    protected $table = 'article_blogs'; // ou 'articles_blog' selon ta migration

    protected $fillable = [
        'titre', 'slug', 'contenu', 'extrait', 'image', 'auteur_id', 'categorie_id', 'est_publie', 'date_publication'
    ];

    protected $casts = [
        'date_publication' => 'datetime',
        'est_publie' => 'boolean',
    ];

    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'categorie_id');
    }

    public function auteur()
    {
        return $this->belongsTo(User::class, 'auteur_id');
    }
}
