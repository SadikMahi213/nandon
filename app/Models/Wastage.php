<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Modules\Shared\Traits\Auditable;
use App\Modules\Shared\Traits\HasCompanyScope;

class Wastage extends Model
{
    use SoftDeletes, Auditable, HasCompanyScope;

    protected $fillable = [
        'company_id', 'wastage_number', 'product_id', 'batch_id',
        'processing_batch_id', 'warehouse_id', 'quantity',
        'wastage_type', 'reason', 'estimated_loss', 'reported_by',
        'approved_by', 'approved_at', 'status', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'estimated_loss' => 'decimal:2',
            'approved_at' => 'datetime',
        ];
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }

    public function processingBatch()
    {
        return $this->belongsTo(ProcessingBatch::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
