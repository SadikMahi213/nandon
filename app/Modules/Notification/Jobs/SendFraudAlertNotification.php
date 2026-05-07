<?php

namespace App\Modules\Notification\Jobs;

use App\Models\FraudAlert;
use App\Models\User;
use App\Models\NandonNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendFraudAlertNotification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public FraudAlert $alert
    ) {}

    public function handle(): void
    {
        $admins = User::role(['super_admin', 'admin', 'auditor'])->get();

        foreach ($admins as $admin) {
            NandonNotification::create([
                'company_id' => $admin->company_id,
                'user_id' => $admin->id,
                'type' => 'fraud_alert',
                'title' => 'Fraud Alert: ' . str_replace('_', ' ', $this->alert->type),
                'body' => $this->alert->description,
                'data' => $this->alert->metadata,
                'action_url' => '/admin/fraud-alerts',
            ]);
        }
    }
}
