<?php

namespace App\Policies;

use App\Models\User;
use App\Models\InternalMessage;

class InternalMessagePolicy
{
  public function view(User $user, InternalMessage $msg): bool
  {
    return $user->id === $msg->sender_id || $user->id === $msg->recipient_id;
  }

  public function create(User $user, InternalMessage $msg): bool
  {
    return $user->id === $msg->sender_id;
  }

  public function update(User $user, InternalMessage $msg): bool
  {
    return $user->id === $msg->recipient_id;
  }
}
