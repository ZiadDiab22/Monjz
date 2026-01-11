<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Enums\ContractType;
use App\Enums\ContractStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Contract extends Model
{
    use HasUuids;

    protected $fillable = [
        'user_id',
        'contract_type',
        'status',
        'start_date',
        'end_date',
        'base_salary',
        'currency',
        'terms',
        'created_by',
    ];

    protected $casts = [
        'contract_type' => ContractType::class,
        'status'        => ContractStatus::class,
        'start_date'    => 'date',
        'end_date'      => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
