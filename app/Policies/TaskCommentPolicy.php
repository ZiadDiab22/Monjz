<?php
// app/Policies/TaskCommentPolicy.php
namespace App\Policies;

use App\Enums\Role;
use App\Models\User;
use App\Models\TaskComment;
use App\Models\Task;

class TaskCommentPolicy
{
  public function view(User $user, TaskComment $comment): bool
  {
    $task = Task::find($comment->task_id);
    return $task && ($user->id === $task->assigned_to || $user->id === $task->assigned_by || $user->hasRole(Role::Admin));
  }

  public function create(User $user, TaskComment $comment): bool
  {
    $task = Task::find($comment->task_id);
    return $task && $user->id === $comment->user_id && ($user->id === $task->assigned_to || $user->id === $task->assigned_by);
  }
}
