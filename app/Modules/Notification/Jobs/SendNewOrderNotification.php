<?php

namespace App\Modules\Notification\Jobs;

use App\Models\Order;
use App\Models\User;
use App\Models\NandonNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendNewOrderNotification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Order $order
    ) {}

    public function handle(): void
    {
        $users = User::role(['super_admin', 'admin', 'manager', 'supervisor'])->get();

        foreach ($users as $user) {
            NandonNotification::create([
                'company_id' => $user->company_id,
                'user_id' => $user->id,
                'type' => 'new_order',
                'title' => 'New Order Created',
                'body' => "Order {$this->order->order_number} from {$this->order->customer->name} - ৳" . number_format($this->order->total, 2),
                'data' => [
                    'order_id' => $this->order->id,
                    'order_number' => $this->order->order_number,
                    'customer_name' => $this->order->customer->name,
                    'total' => $this->order->total,
                ],
                'action_url' => "/admin/orders/{$this->order->id}",
            ]);
        }
    }
}
