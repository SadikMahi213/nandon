<?php

namespace App\Modules\Order\Filament\Resources\OrderResource\Pages;

use App\Modules\Order\Filament\Resources\OrderResource;
use Filament\Resources\Pages\ViewRecord;

class ViewOrder extends ViewRecord
{
    protected static string $resource = OrderResource::class;
}
