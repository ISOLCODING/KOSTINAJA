<?php

namespace App\Policies;

use App\Models\Kost;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class KostPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        if ($user->hasRole('super_admin')) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'owner', 'tenant']);
    }

    public function view(User $user, Kost $kost): bool
    {
        if ($user->hasRole(['admin', 'tenant'])) {
            return true;
        }

        return $user->id === $kost->owner_id;
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'owner']);
    }

    public function update(User $user, Kost $kost): bool
    {
        return $user->hasRole('admin') || $user->id === $kost->owner_id;
    }

    public function delete(User $user, Kost $kost): bool
    {
        return $user->hasRole('admin') || $user->id === $kost->owner_id;
    }

    public function restore(User $user, Kost $kost): bool
    {
        return $user->hasRole('admin');
    }

    public function forceDelete(User $user, Kost $kost): bool
    {
        return $user->hasRole('admin');
    }
}
