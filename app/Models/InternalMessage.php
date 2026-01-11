<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Enums\MessageStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class InternalMessage extends Model
{
    use HasUuids;

    protected $fillable = [
        'sender_id',
        'recipient_id',
        'content',
        'is_edited',
        'edited_at',
        'is_deleted',
        'deleted_at',
        'deleted_for',
        'task_id'
    ];

    protected $casts = [
        'status'  => MessageStatus::class,
        'read_at' => 'datetime',
        'deleted_for' => 'array',
        'is_edited' => 'boolean',
        'is_deleted' => 'boolean',
        'edited_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function recipient()
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_message_id');
    }

    public function task()
    {
        return $this->belongsTo(Task::class);
    }
}
