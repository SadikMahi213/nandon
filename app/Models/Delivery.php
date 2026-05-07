<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Modules\Shared\Traits\Auditable;
use App\Modules\Shared\Traits\HasCompanyScope;

class Delivery extends Model
{
    use SoftDeletes, Auditable, HasCompanyScope;

    protected $fillable = [
        'company_id', 'delivery_number', 'order_id', 'customer_id',
        'warehouse_id', 'driver_id', 'vehicle_number', 'delivery_date',
        'departure_time', 'delivery_time', 'total_quantity',
        'total_amount', 'delivery_charge', 'status', 'delivery_address',
        'notes', 'cancellation_reason', 'created_by', 'verified_by', 'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'delivery_date' => 'date',
            'departure_time' => 'datetime',
            'delivery_time' => 'datetime',
            'total_quantity' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'delivery_charge' => 'decimal:2',
            'verified_at' => 'datetime',
        ];
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function items()
    {
        return $this->hasMany(DeliveryItem::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
