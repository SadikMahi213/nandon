<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Modules\Shared\Traits\HasCompanyScope;

class InventoryLedger extends Model
{
    use HasCompanyScope;

    protected $fillable = [
        'company_id', 'product_id', 'batch_id', 'warehouse_id',
        'voucher_type', 'voucher_number', 'reference_type', 'reference_id',
        'movement_type', 'quantity', 'unit_price', 'total_price',
        'stock_before', 'stock_after', 'batch_number', 'description',
        'ip_address', 'user_agent', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'unit_price' => 'decimal:2',
            'total_price' => 'decimal:2',
            'stock_before' => 'decimal:2',
            'stock_after' => 'decimal:2',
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

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function reference()
    {
        return $this->morphTo();
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
