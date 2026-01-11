<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\Role;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class UserRole extends Model
{
    use HasUuids;

    protected $fillable = [
        'user_id',
        'role',
        'department_id',
    ];

    protected $casts = [
        'role' => Role::class,
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}
