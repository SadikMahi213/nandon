<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Modules\Shared\Traits\Auditable;
use App\Modules\Shared\Traits\HasCompanyScope;

class ProcessingBatch extends Model
{
    use SoftDeletes, Auditable, HasCompanyScope;

    protected $fillable = [
        'company_id', 'batch_number', 'raw_material_intake_id',
        'product_id', 'input_quantity', 'output_quantity',
        'wastage_quantity', 'yield_percentage', 'stage',
        'supervisor_id', 'operator_id', 'started_at',
        'completed_at', 'notes', 'status',
    ];

    protected function casts(): array
    {
        return [
            'input_quantity' => 'decimal:2',
            'output_quantity' => 'decimal:2',
            'wastage_quantity' => 'decimal:2',
            'yield_percentage' => 'decimal:2',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function rawMaterialIntake()
    {
        return $this->belongsTo(RawMaterialIntake::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function supervisor()
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    public function operator()
    {
        return $this->belongsTo(User::class, 'operator_id');
    }

    public function steps()
    {
        return $this->hasMany(ProcessingStep::class);
    }

    public function wastages()
    {
        return $this->hasMany(Wastage::class);
    }

    public function calculateYield(): float
    {
        if ($this->input_quantity > 0) {
            return ($this->output_quantity / $this->input_quantity) * 100;
        }
        return 0;
    }
}
