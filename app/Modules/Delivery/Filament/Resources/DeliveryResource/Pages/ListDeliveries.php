<?php

namespace App\Modules\Delivery\Filament\Resources\DeliveryResource\Pages;

use App\Modules\Delivery\Filament\Resources\DeliveryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDeliveries extends ListRecords
{
    protected static string $resource = DeliveryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
