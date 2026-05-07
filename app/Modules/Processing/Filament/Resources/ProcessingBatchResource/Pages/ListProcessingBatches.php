<?php

namespace App\Modules\Processing\Filament\Resources\ProcessingBatchResource\Pages;

use App\Modules\Processing\Filament\Resources\ProcessingBatchResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProcessingBatches extends ListRecords
{
    protected static string $resource = ProcessingBatchResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
