<?php

namespace App\Modules\Dashboard\Widgets;

use App\Models\Customer;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class DueCollectionWidget extends BaseWidget
{
    protected static ?int $sort = 5;
    protected int | string | array $columnSpan = 'half';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Customer::where('total_due', '>', 0)
                    ->orderByDesc('total_due')
                    ->limit(10)
            )
            ->columns([
                TextColumn::make('name')->searchable(),
                TextColumn::make('total_due')
                    ->money('BDT')
                    ->color('danger')
                    ->sortable(),
                TextColumn::make('total_purchases')
                    ->money('BDT'),
                TextColumn::make('last_payment')
                    ->label('Last Payment')
                    ->getStateUsing(fn ($record) => $record->payments()
                        ->where('status', 'approved')
                        ->latest()
                        ->first()?->payment_date?->format('d/m/Y') ?? 'N/A'),
            ]);
    }
}
