<?php

namespace App\Modules\DuePayment\Jobs;

use App\Models\Customer;
use App\Modules\Notification\Jobs\SendDueReminderJob;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Foundation\Bus\Dispatchable;

class GenerateDueRemindersJob implements ShouldQueue
{
    use Queueable;

    public function __construct() {}

    public function handle(): void
    {
        $customersWithDue = Customer::where('total_due', '>', 0)
            ->where('is_active', true)
            ->get();

        foreach ($customersWithDue as $customer) {
            dispatch(new SendDueReminderJob($customer))->delay(now()->addSeconds(5));
        }
    }
}
