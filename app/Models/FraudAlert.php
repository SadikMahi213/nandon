<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Modules\Shared\Traits\HasCompanyScope;

class FraudAlert extends Model
{
    use HasCompanyScope;

    protected $fillable = [
        'company_id', 'alertable_type', 'alertable_id', 'type',
        'severity', 'description', 'metadata', 'expected_value',
        'actual_value', 'deviation_percentage', 'flagged_by',
        'resolved_at', 'resolved_by', 'resolution_notes', 'status',
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'json',
            'expected_value' => 'decimal:2',
            'actual_value' => 'decimal:2',
            'deviation_percentage' => 'decimal:2',
            'resolved_at' => 'datetime',
        ];
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function alertable()
    {
        return $this->morphTo();
    }

    public function flager()
    {
        return $this->belongsTo(User::class, 'flagged_by');
    }

    public function resolver()
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }
}
