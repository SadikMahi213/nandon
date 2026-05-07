<?php

namespace App\Modules\Dashboard\Widgets;

use App\Models\Order;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentOrdersWidget extends BaseWidget
{
    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Order::with(['customer', 'items'])
                    ->latest()
                    ->limit(10)
            )
            ->columns([
                TextColumn::make('order_number')->searchable(),
                TextColumn::make('customer.name')->searchable(),
                TextColumn::make('total')->money('BDT'),
                TextColumn::make('status')->badge()->color(fn ($state) => match($state) {
                    'pending' => 'warning', 'confirmed' => 'info', 'processing' => 'primary',
                    'ready' => 'success', 'delivered' => 'success', 'cancelled' => 'danger',
                }),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->actions([
                Action::make('view')
                    ->url(fn ($record) => \App\Modules\Order\Filament\Resources\OrderResource::getUrl('view', ['record' => $record]))
                    ->icon('heroicon-o-eye'),
            ]);
    }
}
