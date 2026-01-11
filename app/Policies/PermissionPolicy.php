<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\User;
use App\Models\Permission;

class PermissionPolicy
{
  public function view(User $user, Permission $permission): bool
  {
    return true;
  }

  public function manage(User $user): bool
  {
    return $user->hasRole(Role::Admin);
  }
}
