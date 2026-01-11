<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\User;
use App\Models\Team;

class TeamPolicy
{
  public function view(User $user, Team $team): bool
  {
    return true;
  }

  public function manage(User $user): bool
  {
    return $user->hasRole(Role::Admin);
  }
}
