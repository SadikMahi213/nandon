<?php

namespace App\Modules\Inventory\Filament\Resources;

use Filament\Schemas\Schema;
use App\Models\Product;
use Filament\Forms;

use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;


use Filament\Infolists\Components\TextEntry;

use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
class ProductResource extends Resource
{
    protected static ?string $model = Product::class;
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cube';
    protected static string|\UnitEnum|null $navigationGroup = 'Inventory';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Product Information')->schema([
                    TextInput::make('name')->required()->label('Product Name'),
                    TextInput::make('sku')->required()->unique(ignoreRecord: true),
                    TextInput::make('barcode')->nullable()->unique(ignoreRecord: true),
                    Select::make('category_id')
                        ->relationship('category', 'name')
                        ->nullable()
                        ->searchable()
                        ->preload(),
                    Select::make('product_type')
                        ->options([
                            'raw_chicken' => 'Raw Chicken',
                            'processed_chicken' => 'Processed Chicken',
                            'frozen_product' => 'Frozen Product',
                            'packaged_goods' => 'Packaged Goods',
                            'by_product' => 'By-Product',
                            'waste' => 'Waste',
                        ])->required(),
                ])->columns(2),
                Section::make('Pricing')->schema([
                    TextInput::make('unit_price')->numeric()->required()->prefix('৳'),
                    TextInput::make('cost_price')->numeric()->required()->prefix('৳'),
                    TextInput::make('wholesale_price')->numeric()->nullable()->prefix('৳'),
                ])->columns(3),
                Section::make('Stock Settings')->schema([
                    TextInput::make('unit')->default('kg')->required(),
                    TextInput::make('minimum_stock')->numeric()->default(0)->label('Minimum Stock Alert'),
                    TextInput::make('maximum_stock')->numeric()->nullable()->label('Maximum Stock'),
                    TextInput::make('weight_kg')->numeric()->nullable()->step('0.001')->label('Weight per Unit (kg)'),
                    TextInput::make('current_stock')->numeric()->default(0)->disabled()->label('Current Stock'),
                ])->columns(3),
                Section::make('Additional')->schema([
                    Toggle::make('is_active')->default(true),
                    Textarea::make('description')->nullable()->columnSpanFull(),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('sku')->searchable()->badge(),
                TextColumn::make('category.name')->sortable(),
                TextColumn::make('product_type')->badge()->formatStateUsing(fn ($state) => ucwords(str_replace('_', ' ', $state))),
                TextColumn::make('current_stock')
                    ->numeric(2)
                    ->sortable()
                    ->color(fn ($record) => $record->isLowStock() ? 'danger' : ($record->current_stock > 0 ? 'success' : 'warning')),
                TextColumn::make('unit_price')->money('BDT')->sortable(),
                IconColumn::make('is_active')->boolean()->sortable(),
            ])
            ->filters([
                SelectFilter::make('category_id')->relationship('category', 'name'),
                SelectFilter::make('product_type')
                    ->options([
                        'raw_chicken' => 'Raw Chicken',
                        'processed_chicken' => 'Processed Chicken',
                        'frozen_product' => 'Frozen Product',
                    ]),
                Filter::make('low_stock')
                    ->query(fn ($query) => $query->whereColumn('current_stock', '<=', 'minimum_stock'))
                    ->label('Low Stock'),
            ])
            ->actions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Product Details')->schema([
                    TextEntry::make('name'),
                    TextEntry::make('sku'),
                    TextEntry::make('barcode'),
                    TextEntry::make('category.name'),
                    TextEntry::make('product_type')->formatStateUsing(fn ($state) => ucwords(str_replace('_', ' ', $state))),
                ])->columns(2),
                Section::make('Stock Information')->schema([
                    TextEntry::make('current_stock')->numeric(2),
                    TextEntry::make('minimum_stock')->numeric(2),
                    TextEntry::make('maximum_stock')->numeric(2),
                    TextEntry::make('unit'),
                ])->columns(2),
                Section::make('Pricing')->schema([
                    TextEntry::make('unit_price')->money('BDT'),
                    TextEntry::make('cost_price')->money('BDT'),
                    TextEntry::make('wholesale_price')->money('BDT'),
                ])->columns(3),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Modules\Inventory\Filament\Resources\ProductResource\Pages\ListProducts::route('/'),
            'create' => \App\Modules\Inventory\Filament\Resources\ProductResource\Pages\CreateProduct::route('/create'),
            'view' => \App\Modules\Inventory\Filament\Resources\ProductResource\Pages\ViewProduct::route('/{record}'),
            'edit' => \App\Modules\Inventory\Filament\Resources\ProductResource\Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
