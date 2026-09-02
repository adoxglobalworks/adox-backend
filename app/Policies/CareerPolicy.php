<?php

namespace App\Policies;

use App\Models\Career;
use App\Models\User;

class CareerPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Career $career): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Career $career): bool
    {
        return true;
    }

    public function delete(User $user, Career $career): bool
    {
        return true;
    }

    public function restore(User $user, Career $career): bool
    {
        return true;
    }

    public function forceDelete(User $user, Career $career): bool
    {
        return true;
    }
}
