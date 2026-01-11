<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Enums\ContractStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Enums\Role;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class User extends Authenticatable
{
    use HasUuids;

    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'avatar_url',
        'department_id',
        'team_id',
        'job_position_id',
        'direct_manager_id',
        'is_active',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function jobPosition()
    {
        return $this->belongsTo(JobPosition::class);
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'direct_manager_id');
    }

    public function subordinates()
    {
        return $this->hasMany(User::class, 'direct_manager_id');
    }

    public function roles()
    {
        return $this->hasMany(UserRole::class);
    }

    public function contracts()
    {
        return $this->hasMany(Contract::class);
    }

    public function tasksAssignedToMe()
    {
        return $this->hasMany(Task::class, 'assigned_to');
    }

    public function tasksAssignedByMe()
    {
        return $this->hasMany(Task::class, 'assigned_by');
    }

    public function hasRole(Role $role): bool
    {
        return $this->roles()->where('role', $role)->exists();
    }

    public function hasActiveContract(): bool
    {
        return $this->contracts()
            ->where('status', ContractStatus::Active)
            ->whereDate('start_date', '<=', now())
            ->whereDate('end_date', '>=', now())
            ->exists();
    }

    public function highestRole(): ?Role
    {
        return $this->roles
            ->pluck('role')
            ->sortBy(fn(Role $role) => $role->priority())
            ->first();
    }
}
