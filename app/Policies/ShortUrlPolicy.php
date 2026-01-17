<?php

namespace App\Policies;

use App\Models\ShortUrl;
use App\Models\User;

class ShortUrlPolicy
{
    public function view(User $user, ShortUrl $shortUrl)
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->isAdmin()) {
            return $user->company_id === $shortUrl->company_id;
        }

        return $user->id === $shortUrl->user_id;
    }

    public function create(User $user)
    {
        return !$user->isSuperAdmin();
    }

    public function update(User $user, ShortUrl $shortUrl): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }
        
        if ($user->isAdmin() && $user->company_id === $shortUrl->company_id) {
            return true;
        }
        
        return $user->id === $shortUrl->user_id;
    }

    public function delete(User $user, ShortUrl $shortUrl)
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->isAdmin()) {
            return $user->company_id === $shortUrl->company_id;
        }

        return $user->id === $shortUrl->user_id;
    }
}
