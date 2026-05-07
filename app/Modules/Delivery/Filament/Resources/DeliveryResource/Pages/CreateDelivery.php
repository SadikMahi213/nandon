<?php

namespace App\Modules\Delivery\Filament\Resources\DeliveryResource\Pages;

use App\Modules\Delivery\Filament\Resources\DeliveryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDelivery extends CreateRecord
{
    protected static string $resource = DeliveryResource::class;

    protected function handleRecordCreation(array $data): \Illuminate\Database\Eloquent\Model
    {
        $service = app(\App\Modules\Delivery\Services\DeliveryService::class);
        return $service->createDelivery($data);
    }
}
