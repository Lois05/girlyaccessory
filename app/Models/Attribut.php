<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Attribut extends Model
{

         use HasFactory;
    protected $table = 'attributs';

    protected $fillable = [
        'nom',
        'type',
    ];

    public function valeurs()
    {
        return $this->hasMany(ValeurAttribut::class, 'attribut_id');
    }
}
