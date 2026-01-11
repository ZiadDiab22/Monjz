<?php

namespace App\Enums;

enum ReportStatus: string
{
  case Draft = 'draft';
  case Submitted = 'submitted';
  case Reviewed = 'reviewed';
  case Approved = 'approved';
  case Rejected = 'rejected';
}
