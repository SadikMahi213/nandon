<?php

namespace App\Modules\Order\Filament\Resources\OrderResource\Pages;

use App\Modules\Order\Filament\Resources\OrderResource;
use Filament\Resources\Pages\CreateRecord;
use App\Modules\Order\Services\OrderService;

class CreateOrder extends CreateRecord
{
    protected static string $resource = OrderResource::class;

    protected function handleRecordCreation(array $data): \Illuminate\Database\Eloquent\Model
    {
        $service = app(OrderService::class);
        return $service->createOrder($data);
    }
}
