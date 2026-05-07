<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Modules\Shared\Traits\HasCompanyScope;

class Batch extends Model
{
    use SoftDeletes, Auditable;

    use HasCompanyScope;

    protected $fillable = [
        'company_id', 'batch_number', 'product_id',
        'initial_quantity', 'current_quantity', 'unit_price',
        'manufacturing_date', 'expiry_date', 'received_date',
        'supplier_id', 'warehouse_id', 'status', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'initial_quantity' => 'decimal:2',
            'current_quantity' => 'decimal:2',
            'unit_price' => 'decimal:2',
            'manufacturing_date' => 'date',
            'expiry_date' => 'date',
            'received_date' => 'date',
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

    public function supplier()
    {
        return $this->belongsTo(Customer::class, 'supplier_id');
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function isExpired(): bool
    {
        return $this->expiry_date && $this->expiry_date->isPast();
    }

    public function isDepleted(): bool
    {
        return $this->current_quantity <= 0;
    }
}
