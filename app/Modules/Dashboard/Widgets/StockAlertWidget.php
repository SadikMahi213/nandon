<?php

namespace App\Modules\Dashboard\Widgets;

use App\Models\Product;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class StockAlertWidget extends BaseWidget
{
    protected static ?int $sort = 3;
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Product::lowStock()
                    ->active()
                    ->with('category')
                    ->orderBy('current_stock')
                    ->limit(10)
            )
            ->columns([
                TextColumn::make('name')->searchable(),
                TextColumn::make('sku')->badge(),
                TextColumn::make('category.name'),
                TextColumn::make('current_stock')
                    ->numeric(2)
                    ->color('danger')
                    ->suffix(' kg'),
                TextColumn::make('minimum_stock')
                    ->numeric(2)
                    ->suffix(' kg'),
                TextColumn::make('stock_status')
                    ->badge()
                    ->color(fn ($record) => $record->current_stock <= 0 ? 'danger' : 'warning')
                    ->label('Status')
                    ->getStateUsing(fn ($record) => $record->current_stock <= 0 ? 'Out of Stock' : 'Low Stock'),
            ]);
    }
}
