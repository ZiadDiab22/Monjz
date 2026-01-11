<?php

namespace App\Enums;

enum ReportType: string
{
  case Daily = 'daily';
  case Weekly = 'weekly';
  case Monthly = 'monthly';
}
