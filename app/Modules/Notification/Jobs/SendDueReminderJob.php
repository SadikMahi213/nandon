<?php

namespace App\Modules\Notification\Jobs;

use App\Models\Customer;
use App\Models\DueReminder;
use App\Models\User;
use App\Models\NandonNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendDueReminderJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Customer $customer
    ) {}

    public function handle(): void
    {
        if ($this->customer->total_due <= 0) {
            return;
        }

        $dueReminder = DueReminder::create([
            'company_id' => $this->customer->company_id,
            'customer_id' => $this->customer->id,
            'due_amount' => $this->customer->total_due,
            'due_date' => now(),
            'reminder_date' => now(),
            'reminder_type' => 'auto',
            'created_by' => User::where('email', 'system@nandon.com')->first()?->id ?? 1,
            'status' => 'sent',
        ]);

        $admins = User::role(['super_admin', 'admin', 'accountant'])->get();
        foreach ($admins as $admin) {
            NandonNotification::create([
                'company_id' => $admin->company_id,
                'user_id' => $admin->id,
                'type' => 'due_reminder',
                'title' => 'Due Payment Reminder',
                'body' => "Customer {$this->customer->name} has due of ৳" . number_format($this->customer->total_due, 2),
                'data' => [
                    'customer_id' => $this->customer->id,
                    'due_amount' => $this->customer->total_due,
                    'reminder_id' => $dueReminder->id,
                ],
                'action_url' => "/admin/customers/{$this->customer->id}",
            ]);
        }
    }
}
