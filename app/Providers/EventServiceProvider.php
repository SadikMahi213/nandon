<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        \App\Modules\RawMaterial\Events\RawMaterialIntakeApproved::class => [
            \App\Modules\RawMaterial\Listeners\ProcessIntakeApproval::class,
        ],
        \App\Modules\Order\Events\OrderStatusChanged::class => [
            \App\Modules\Order\Listeners\UpdateStockOnOrderStatus::class,
        ],
        \App\Modules\Delivery\Events\DeliveryCompleted::class => [
            \App\Modules\Delivery\Listeners\ProcessDeliveryCompletion::class,
        ],
        \App\Modules\Delivery\Events\DeliveryCancelled::class => [
            \App\Modules\Delivery\Listeners\RestoreStockOnCancellation::class,
        ],
        \App\Modules\Inventory\Events\StockMovementRecorded::class => [
            \App\Modules\Inventory\Listeners\CheckLowStock::class,
        ],
        \App\Modules\FraudDetection\Events\FraudAlertTriggered::class => [
            \App\Modules\FraudDetection\Listeners\LogFraudAlert::class,
        ],
        \App\Modules\DuePayment\Events\PaymentApproved::class => [
            \App\Modules\DuePayment\Listeners\UpdateDealerDue::class,
        ],
    ];

    public function boot(): void
    {
        parent::boot();
    }
}
