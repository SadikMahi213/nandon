<?php

namespace App\Modules\RawMaterial\Filament\Resources\RawMaterialIntakeResource\Pages;

use App\Modules\RawMaterial\Filament\Resources\RawMaterialIntakeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRawMaterialIntakes extends ListRecords
{
    protected static string $resource = RawMaterialIntakeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
