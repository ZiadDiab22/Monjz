<?php
namespace App\Policies;

use App\Enums\Role;
use App\Models\User;
use App\Models\JobPosition;

class JobPositionPolicy
{
  public function view(User $user, JobPosition $position): bool
  {
    return true;
  }

  public function manage(User $user): bool
  {
    return $user->hasRole(Role::Admin);
  }
}
