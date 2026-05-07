<?php

namespace App\Modules\RawMaterial\Events;

use App\Models\RawMaterialIntake;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class RawMaterialIntakeCreated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public RawMaterialIntake $intake
    ) {}
}
