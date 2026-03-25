<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PageStatique extends Model
{
    use HasFactory;

    protected $table = 'pages_statiques';

    protected $fillable = [
        'titre',
        'slug',
        'contenu',
        'est_active'
    ];

    protected $casts = [
        'est_active' => 'boolean'
    ];
}
