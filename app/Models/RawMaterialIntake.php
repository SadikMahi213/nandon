<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Modules\Shared\Traits\Auditable;
use App\Modules\Shared\Traits\HasCompanyScope;

class RawMaterialIntake extends Model
{
    use SoftDeletes, Auditable, HasCompanyScope;

    protected $fillable = [
        'company_id', 'intake_number', 'supplier_id', 'product_id',
        'warehouse_id', 'gross_weight', 'tare_weight', 'net_weight',
        'unit_price', 'total_amount', 'quantity', 'vehicle_number',
        'driver_name', 'driver_phone', 'notes', 'batch_number',
        'quality_grade', 'temperature_celsius', 'received_by',
        'approved_by', 'approved_at', 'status',
    ];

    protected function casts(): array
    {
        return [
            'gross_weight' => 'decimal:2',
            'tare_weight' => 'decimal:2',
            'net_weight' => 'decimal:2',
            'unit_price' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'temperature_celsius' => 'decimal:2',
            'approved_at' => 'datetime',
        ];
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Customer::class, 'supplier_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function processingBatches()
    {
        return $this->hasMany(ProcessingBatch::class);
    }
}
