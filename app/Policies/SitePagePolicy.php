<?php

namespace App\Policies;

use App\Models\SitePage;
use App\Models\User;

class SitePagePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, SitePage $sitePage): bool
    {
        return $user->isAdmin();
    }
}
