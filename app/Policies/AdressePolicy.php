<?php

namespace App\Policies;

use App\Models\Adresse;
use App\Models\User;

class AdressePolicy
{
    public function update(User $user, Adresse $adresse)
    {
        return $user->id === $adresse->utilisateur_id;
    }

    public function delete(User $user, Adresse $adresse)
    {
        return $user->id === $adresse->utilisateur_id;
    }
}