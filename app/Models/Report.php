<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Enums\ReportType;
use App\Enums\ReportStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Report extends Model
{
    use HasUuids;

    protected $fillable = [
        'user_id',
        'report_type',
        'title',
        'content',
        'status',
        'report_date',
        'reviewed_by',
        'review_comment',
        'submitted_at',
        'reviewed_at',
    ];

    protected $casts = [
        'report_type'  => ReportType::class,
        'status'       => ReportStatus::class,
        'report_date'  => 'date',
        'submitted_at' => 'datetime',
        'reviewed_at'  => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
