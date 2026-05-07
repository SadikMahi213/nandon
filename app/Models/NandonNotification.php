<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Modules\Shared\Traits\HasCompanyScope;

class NandonNotification extends Model
{
    protected $table = 'nandon_notifications';

    use HasCompanyScope;

    protected $fillable = [
        'company_id', 'user_id', 'type', 'title', 'body',
        'data', 'action_url', 'is_read', 'read_at',
    ];

    protected function casts(): array
    {
        return [
            'data' => 'json',
            'is_read' => 'boolean',
            'read_at' => 'datetime',
        ];
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function markAsRead(): void
    {
        $this->update(['is_read' => true, 'read_at' => now()]);
    }
}
