<?php

namespace App\Modules\FraudDetection\Listeners;

use App\Modules\FraudDetection\Events\FraudAlertTriggered;
use Illuminate\Support\Facades\Log;

class LogFraudAlert
{
    public function handle(FraudAlertTriggered $event): void
    {
        $alert = $event->alert;

        Log::critical('Fraud alert triggered', [
            'type' => $alert->type,
            'severity' => $alert->severity,
            'description' => $alert->description,
            'deviation' => $alert->deviation_percentage,
        ]);

        // Notify admins
        dispatch(new \App\Modules\Notification\Jobs\SendFraudAlertNotification($alert));
    }
}
