<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\TrainingEvent;
use App\Models\User;

class TrainingEventPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, TrainingEvent $trainingEvent): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, TrainingEvent $trainingEvent): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, TrainingEvent $trainingEvent): bool
    {
        return $user->isAdmin();
    }

    public function restore(User $user, TrainingEvent $trainingEvent): bool
    {
        return $user->isAdmin();
    }

    public function forceDelete(User $user, TrainingEvent $trainingEvent): bool
    {
        return $user->isAdmin();
    }
}
