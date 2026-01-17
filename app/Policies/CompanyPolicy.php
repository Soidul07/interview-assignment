<?php

namespace App\Policies;

use App\Models\Company;
use App\Models\User;

class CompanyPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === 'superadmin';
    }

    public function create(User $user): bool
    {
        return $user->role === 'superadmin';
    }

    public function update(User $user, Company $company): bool
    {
        return $user->role === 'superadmin';
    }

    public function delete(User $user, Company $company): bool
    {
        return $user->role === 'superadmin';
    }
}
