<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Modules\Shared\Traits\HasCompanyScope;

class DueReminder extends Model
{
    use HasCompanyScope;

    protected $fillable = [
        'company_id', 'customer_id', 'due_amount', 'reminded_amount',
        'due_date', 'reminder_date', 'reminder_type', 'notes',
        'created_by', 'status',
    ];

    protected function casts(): array
    {
        return [
            'due_amount' => 'decimal:2',
            'reminded_amount' => 'decimal:2',
            'due_date' => 'date',
            'reminder_date' => 'date',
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

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
