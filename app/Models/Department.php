<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Department extends Model
{
    use HasUuids;

    protected $fillable = [
        'name',
        'description',
        'head_id',
        'parent_department_id',
    ];

    public function head()
    {
        return $this->belongsTo(User::class, 'head_id');
    }

    public function parent()
    {
        return $this->belongsTo(Department::class, 'parent_department_id');
    }

    public function children()
    {
        return $this->hasMany(Department::class, 'parent_department_id');
    }

    public function teams()
    {
        return $this->hasMany(Team::class);
    }

    public function jobPositions()
    {
        return $this->hasMany(JobPosition::class);
    }
}
