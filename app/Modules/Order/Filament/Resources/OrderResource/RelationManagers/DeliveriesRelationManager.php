<?php

namespace App\Modules\Order\Filament\Resources\OrderResource\RelationManagers;

use Filament\Forms;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

use Filament\Actions\Action;
class DeliveriesRelationManager extends RelationManager
{
    protected static string $resource = 'deliveries';
    protected static ?string $title = 'Deliveries';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('delivery_number')->searchable(),
                TextColumn::make('status')->badge(),
                TextColumn::make('total_quantity')->numeric(2)->suffix(' kg'),
                TextColumn::make('total_amount')->money('BDT'),
                TextColumn::make('delivery_date')->date(),
                TextColumn::make('driver.name'),
            ])
            ->filters([])
            ->headerActions([])
            ->actions([
                Action::make('view')
                    ->url(fn ($record) => \App\Modules\Delivery\Filament\Resources\DeliveryResource::getUrl('view', ['record' => $record]))
                    ->icon('heroicon-o-eye'),
            ]);
    }
}
