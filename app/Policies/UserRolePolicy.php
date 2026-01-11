<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\User;
use App\Models\UserRole;

class UserRolePolicy
{
  public function view(User $user, UserRole $role): bool
  {
    return $user->id === $role->user_id || $user->hasRole(Role::Admin);
  }

  public function manage(User $user): bool
  {
    return $user->hasRole(Role::Admin);
  }
}
