<?php

namespace App\Policies;

use App\Models\HeroSlide;
use App\Models\User;

class HeroSlidePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, HeroSlide $slide): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, HeroSlide $slide): bool
    {
        return true;
    }

    public function delete(User $user, HeroSlide $slide): bool
    {
        return true;
    }

    public function restore(User $user, HeroSlide $slide): bool
    {
        return true;
    }

    public function forceDelete(User $user, HeroSlide $slide): bool
    {
        return true;
    }
}
