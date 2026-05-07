<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Modules\Shared\Traits\Auditable;
use App\Modules\Shared\Traits\HasCompanyScope;

class Warehouse extends Model
{
    use SoftDeletes, Auditable, HasCompanyScope;

    protected $fillable = [
        'company_id', 'name', 'code', 'location', 'phone',
        'type', 'temperature_min', 'temperature_max',
        'capacity_kg', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'temperature_min' => 'decimal:1',
            'temperature_max' => 'decimal:1',
            'capacity_kg' => 'decimal:2',
        ];
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
