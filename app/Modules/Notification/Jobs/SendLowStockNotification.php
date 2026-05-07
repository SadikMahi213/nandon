<?php

namespace App\Modules\Notification\Jobs;

use App\Models\Product;
use App\Models\User;
use App\Models\NandonNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendLowStockNotification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Product $product
    ) {}

    public function handle(): void
    {
        $admins = User::role(['super_admin', 'admin', 'manager'])->get();

        foreach ($admins as $admin) {
            NandonNotification::create([
                'company_id' => $admin->company_id,
                'user_id' => $admin->id,
                'type' => 'low_stock',
                'title' => 'Low Stock Alert',
                'body' => "Product {$this->product->name} ({$this->product->sku}) has low stock: {$this->product->current_stock} {$this->product->unit}",
                'data' => [
                    'product_id' => $this->product->id,
                    'current_stock' => $this->product->current_stock,
                    'minimum_stock' => $this->product->minimum_stock,
                ],
                'action_url' => "/admin/products/{$this->product->id}/edit",
            ]);
        }
    }
}
