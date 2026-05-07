<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Modules\Shared\Traits\Auditable;
use App\Modules\Shared\Traits\HasCompanyScope;

class Customer extends Model
{
    use SoftDeletes, Auditable, HasCompanyScope;

    protected $fillable = [
        'company_id', 'name', 'code', 'type', 'phone',
        'alternative_phone', 'address', 'district', 'upazila',
        'credit_limit', 'current_balance', 'total_purchases',
        'total_payments', 'total_due', 'nid_number',
        'trade_license', 'is_active', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'credit_limit' => 'decimal:2',
            'current_balance' => 'decimal:2',
            'total_purchases' => 'decimal:2',
            'total_payments' => 'decimal:2',
            'total_due' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function deliveries()
    {
        return $this->hasMany(Delivery::class);
    }

    public function calculateDue(): void
    {
        $totalDue = $this->orders()
            ->whereIn('status', ['delivered', 'partially_delivered'])
            ->sum('due_amount');

        $this->update(['total_due' => $totalDue]);
    }
}
