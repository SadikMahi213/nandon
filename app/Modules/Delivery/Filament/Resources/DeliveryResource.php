<?php

namespace App\Modules\Delivery\Filament\Resources;

use Filament\Schemas\Schema;
use App\Models\Delivery;
use Filament\Forms;

use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Hidden;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\RepeatableEntry;

use Filament\Actions\ViewAction;
use Filament\Actions\Action;
class DeliveryResource extends Resource
{
    protected static ?string $model = Delivery::class;
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-truck';
    protected static string|\UnitEnum|null $navigationGroup = 'Deliveries';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Delivery Information')->schema([
                    Select::make('order_id')
                        ->relationship('order', 'order_number')
                        ->required()
                        ->searchable()
                        ->reactive()
                        ->afterStateUpdated(fn ($state, callable $set) => 
                            $set('customer_id', \App\Models\Order::find($state)?->customer_id)
                        ),
                    Select::make('customer_id')
                        ->relationship('customer', 'name')
                        ->required()
                        ->searchable(),
                    Select::make('warehouse_id')
                        ->relationship('warehouse', 'name')
                        ->required(),
                    DatePicker::make('delivery_date')->required()->default(now()),
                ])->columns(2),
                Section::make('Delivery Items')->schema([
                    Repeater::make('items')
                        ->relationship('items')
                        ->schema([
                            Select::make('order_item_id')
                                ->label('Order Item')
                                ->options(fn (callable $get) => 
                                    \App\Models\OrderItem::where('order_id', $get('../../order_id'))
                                        ->where('pending_quantity', '>', 0)
                                        ->get()
                                        ->mapWithKeys(fn ($item) => [$item->id => $item->product->name . ' (Pending: ' . $item->pending_quantity . ')'])
                                        ->toArray()
                                )
                                ->required()
                                ->searchable()
                                ->reactive()
                                ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                    $item = \App\Models\OrderItem::with('product')->find($state);
                                    if ($item) {
                                        $set('product_id', $item->product_id);
                                        $set('unit_price', $item->unit_price);
                                    }
                                }),
                            Hidden::make('product_id'),
                            Select::make('batch_id')
                                ->relationship('batch', 'batch_number')
                                ->required()
                                ->searchable(),
                            TextInput::make('quantity')->numeric()->required(),
                            TextInput::make('unit_price')->numeric()->required()->prefix('৳'),
                            TextInput::make('subtotal')->numeric()->disabled()->prefix('৳'),
                        ])->columns(5)->defaultItems(1),
                ]),
                Section::make('Transport')->schema([
                    Select::make('driver_id')->relationship('driver', 'name')->nullable()->label('Driver'),
                    TextInput::make('vehicle_number')->nullable(),
                    TextInput::make('delivery_charge')->numeric()->default(0)->prefix('৳'),
                    Textarea::make('delivery_address')->nullable(),
                ])->columns(2),
                Hidden::make('created_by')->default(auth()->id()),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('delivery_number')->searchable()->sortable(),
                TextColumn::make('order.order_number')->searchable()->sortable(),
                TextColumn::make('customer.name')->searchable()->sortable(),
                TextColumn::make('total_quantity')->numeric(2)->suffix(' kg')->sortable(),
                TextColumn::make('total_amount')->money('BDT')->sortable(),
                TextColumn::make('status')->badge()->color(fn ($state) => match($state) {
                    'pending' => 'warning', 'loading' => 'info', 'in_transit' => 'primary',
                    'delivered' => 'success', 'partial' => 'warning', 'cancelled' => 'danger',
                }),
                TextColumn::make('delivery_date')->date()->sortable(),
                TextColumn::make('driver.name')->label('Driver'),
            ])
            ->filters([
                SelectFilter::make('status')->options([
                    'pending' => 'Pending', 'loading' => 'Loading', 'in_transit' => 'In Transit',
                    'delivered' => 'Delivered', 'cancelled' => 'Cancelled',
                ]),
            ])
            ->actions([
                ViewAction::make(),
                Action::make('verify')
                    ->action(fn ($record) => $record->update(['verified_by' => auth()->id(), 'verified_at' => now()]))
                    ->requiresConfirmation()->color('success')->icon('heroicon-o-check-badge')
                    ->visible(fn ($record) => $record->status === 'delivered' && !$record->verified_by),
                Action::make('mark_delivered')
                    ->action(fn ($record) => $record->update(['status' => 'delivered', 'delivery_time' => now()]))
                    ->requiresConfirmation()->color('success')->icon('heroicon-o-check-circle')
                    ->visible(fn ($record) => in_array($record->status, ['in_transit']) && auth()->user()->can('verify_deliveries')),
            ])
            ->bulkActions([]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Delivery Details')->schema([
                    TextEntry::make('delivery_number'),
                    TextEntry::make('order.order_number'),
                    TextEntry::make('customer.name'),
                    TextEntry::make('warehouse.name'),
                    TextEntry::make('delivery_date')->date(),
                ])->columns(3),
                Section::make('Items')->schema([
                    RepeatableEntry::make('items')->schema([
                        TextEntry::make('product.name'),
                        TextEntry::make('batch.batch_number'),
                        TextEntry::make('quantity')->numeric(2),
                        TextEntry::make('unit_price')->money('BDT'),
                        TextEntry::make('subtotal')->money('BDT'),
                    ])->columns(5),
                ]),
                Section::make('Transport')->schema([
                    TextEntry::make('driver.name'),
                    TextEntry::make('vehicle_number'),
                    TextEntry::make('delivery_charge')->money('BDT'),
                    TextEntry::make('delivery_address'),
                ])->columns(2),
                Section::make('Status')->schema([
                    TextEntry::make('status')->badge(),
                    TextEntry::make('departure_time')->dateTime(),
                    TextEntry::make('delivery_time')->dateTime(),
                    TextEntry::make('creator.name')->label('Created By'),
                    TextEntry::make('verifier.name')->label('Verified By'),
                ])->columns(3),
            ]);
    }

    public static function getRelations(): array { return []; }

    public static function getPages(): array
    {
        return [
            'index' => \App\Modules\Delivery\Filament\Resources\DeliveryResource\Pages\ListDeliveries::route('/'),
            'create' => \App\Modules\Delivery\Filament\Resources\DeliveryResource\Pages\CreateDelivery::route('/create'),
            'view' => \App\Modules\Delivery\Filament\Resources\DeliveryResource\Pages\ViewDelivery::route('/{record}'),
            'edit' => \App\Modules\Delivery\Filament\Resources\DeliveryResource\Pages\EditDelivery::route('/{record}/edit'),
        ];
    }
}
