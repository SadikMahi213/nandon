<?php

namespace App\Modules\Inventory\Events;

use App\Models\InventoryLedger;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class StockMovementRecorded
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public InventoryLedger $ledger
    ) {}
}
