<?php

namespace App\Policies;

use App\Models\Report;
use App\Models\User;
use App\Enums\Role;
use App\Enums\ReportStatus;

class ReportPolicy
{
  public function view(User $user, Report $report): bool
  {
    return
      $report->user_id === $user->id ||
      $user->hasRole(Role::Admin) ||
      $user->hasRole(Role::TeamLeader) ||
      $user->hasRole(Role::Supervisor);
  }

  public function create(User $user): bool
  {
    return true;
  }

  public function update(User $user, Report $report): bool
  {
    if ($report->user_id === $user->id) {
      return in_array($report->status, [
        ReportStatus::Draft,
        ReportStatus::Rejected,
      ], true);
    }

    return
      $user->hasRole(Role::Admin) ||
      $user->hasRole(Role::TeamLeader);
  }
}
