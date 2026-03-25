<?php
// app/Models/Visite.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Visite extends Model
{
    use HasFactory;

    public $timestamps = false; // On gère nous-mêmes avec visited_at

    protected $table = 'visites';

    protected $fillable = [
        'session_id',
        'ip_address',
        'page',
        'visited_at'
    ];

    protected $casts = [
        'visited_at' => 'datetime'
    ];

    /**
     * Scope pour les visites du jour
     */
    public function scopeDuJour($query)
    {
        return $query->whereDate('visited_at', today());
    }

    /**
     * Scope pour les visites de la semaine
     */
    public function scopeDeLaSemaine($query)
    {
        return $query->whereBetween('visited_at', [now()->startOfWeek(), now()->endOfWeek()]);
    }

    /**
     * Scope pour les visites du mois
     */
    public function scopeDuMois($query)
    {
        return $query->whereMonth('visited_at', now()->month)
                     ->whereYear('visited_at', now()->year);
    }

    /**
     * Compter les visiteurs uniques (par session)
     */
    public function scopeVisiteursUniques($query, $periode = 'jour')
    {
        return $query->when($periode === 'jour', function($q) {
                return $q->duJour();
            })
            ->when($periode === 'semaine', function($q) {
                return $q->deLaSemaine();
            })
            ->when($periode === 'mois', function($q) {
                return $q->duMois();
            })
            ->distinct('session_id')
            ->count('session_id');
    }

    /**
     * Enregistrer une visite
     */
    public static function enregistrer($request)
    {
        return self::create([
            'session_id' => session()->getId(),
            'ip_address' => $request->ip(),
            'page' => $request->path(),
            'visited_at' => now()
        ]);
    }
}
