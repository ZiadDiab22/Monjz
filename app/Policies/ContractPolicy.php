<?php
namespace App\Policies;

use App\Enums\Role;
use App\Models\User;
use App\Models\Contract;

class ContractPolicy
{
  public function view(User $user, Contract $contract): bool
  {
    return $user->id === $contract->user_id || $user->hasRole(Role::Admin);
  }

  public function manage(User $user): bool
  {
    return $user->hasRole(Role::Admin);
  }
}
