<?php

namespace App\Enums;

enum TaskStatus: string
{
  case Pending = 'pending';
  case Accepted = 'accepted';
  case InProgress = 'in_progress';
  case Completed = 'completed';
  case Rejected = 'rejected';
  case AWAITING_REVIEW = 'awaiting_review';
  case REVIEWED = 'reviewed';
  case CLOSED = 'closed';
}
