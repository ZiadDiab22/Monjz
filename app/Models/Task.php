<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Enums\TaskStatus;

class Task extends Model
{
    use HasUuids;

    protected $fillable = [
        'title',
        'description',
        'status',
        'priority',
        'assigned_to',
        'assigned_by',
        'department_id',
        'team_id',
        'due_date',
        'completed_at',
        'is_urgent',
        'rating',
        'rating_comment',
        'rated_at',
        'rated_by',
        'closed_at',
        'closed_by',
        'accepted_at',
        'rejected_at',
        'rejection_reason',
    ];

    protected $casts = [
        'status'       => TaskStatus::class,
        'due_date'     => 'datetime',
        'completed_at' => 'datetime',
        'rated_at'     => 'datetime',
        'closed_at'    => 'datetime',
        'accepted_at'  => 'datetime',
        'rejected_at'  => 'datetime',
        'is_urgent'    => 'boolean',
    ];

    // علاقات المستخدمين
    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function assigner()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function ratedBy()
    {
        return $this->belongsTo(User::class, 'rated_by');
    }

    public function closedBy()
    {
        return $this->belongsTo(User::class, 'closed_by');
    }

    // علاقة القسم والفريق
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function comments()
    {
        return $this->hasMany(TaskComment::class);
    }

    public function phases()
    {
        return $this->hasMany(TaskPhase::class);
    }

    public function requests()
    {
        return $this->hasMany(TaskRequest::class);
    }

    public function timeline()
    {
        return $this->hasMany(TaskTimeline::class);
    }

    public function attachments()
    {
        return $this->hasMany(TaskAttachment::class);
    }
}
