<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;
use App\Enums\Role;

class TaskPolicy
{
  public function view(User $user, Task $task): bool
  {
    return
      $task->assigned_to === $user->id ||
      $task->assigned_by === $user->id ||
      $user->hasRole(Role::Admin) ||
      $user->hasRole(Role::TeamLeader);
  }

  public function create(User $user): bool
  {
    return
      $user->hasRole(Role::Admin) ||
      $user->hasRole(Role::TeamLeader) ||
      $user->hasRole(Role::Supervisor) ||
      $user->hasRole(Role::SeniorSupervisor);
  }

  public function update(User $user, Task $task): bool
  {
    return
      $task->assigned_to === $user->id ||
      $task->assigned_by === $user->id ||
      $user->hasRole(Role::Admin);
  }
}
