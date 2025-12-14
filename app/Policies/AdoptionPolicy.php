<?php

namespace App\Policies;

use App\Models\Adoption;
use App\Models\User;

class AdoptionPolicy
{
    public function view(User $user, Adoption $adoption)
    {
        return $user->id === $adoption->user_id || 
               ($user->isShelter() && $user->shelter->id === $adoption->pet->shelter_id);
    }

    public function update(User $user, Adoption $adoption)
    {
        return $user->isShelter() && $user->shelter->id === $adoption->pet->shelter_id;
    }
}