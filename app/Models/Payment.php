<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Modules\Shared\Traits\Auditable;
use App\Modules\Shared\Traits\HasCompanyScope;

class Payment extends Model
{
    use SoftDeletes, Auditable, HasCompanyScope;

    protected $fillable = [
        'company_id', 'payment_number', 'customer_id', 'order_id',
        'delivery_id', 'amount', 'previous_due', 'remaining_due',
        'payment_type', 'reference_number', 'bank_name',
        'check_number', 'check_date', 'payment_date', 'notes',
        'received_by', 'approved_by', 'approved_at', 'status',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'previous_due' => 'decimal:2',
            'remaining_due' => 'decimal:2',
            'check_date' => 'date',
            'payment_date' => 'date',
            'approved_at' => 'datetime',
        ];
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function delivery()
    {
        return $this->belongsTo(Delivery::class);
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
