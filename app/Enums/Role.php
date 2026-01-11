<?php

namespace App\Enums;

enum Role: string
{
  case Employee         = 'employee';
  case Senior           = 'senior';
  case Lead             = 'lead';
  case Supervisor       = 'supervisor';
  case SeniorSupervisor = 'senior_supervisor';
  case TeamLeader       = 'team_leader';
  case Admin            = 'admin';

  public function priority(): int
  {
    return match ($this) {
      self::Admin            => 1,
      self::TeamLeader       => 2,
      self::SeniorSupervisor => 3,
      self::Supervisor       => 4,
      self::Lead             => 5,
      self::Senior           => 6,
      self::Employee         => 7,
    };
  }
}
