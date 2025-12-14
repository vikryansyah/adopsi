<?php

namespace App\Policies;

use App\Models\Pet;
use App\Models\User;

class PetPolicy
{
    public function create(User $user)
    {
        return $user->isShelter();
    }

    public function manage(User $user)
    {
        return $user->isShelter();
    }

    public function update(User $user, Pet $pet)
    {
        return $user->isShelter() && $user->shelter->id === $pet->shelter_id;
    }

    public function delete(User $user, Pet $pet)
    {
        return $user->isShelter() && $user->shelter->id === $pet->shelter_id;
    }
}