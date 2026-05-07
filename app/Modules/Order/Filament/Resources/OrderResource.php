<?php

namespace App\Modules\Order\Filament\Resources;

use Filament\Schemas\Schema;
use App\Models\Order;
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
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;

use Filament\Infolists\Components\TextEntry;

use Filament\Infolists\Components\RepeatableEntry;
use App\Models\Product;

use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\Action;
class OrderResource extends Resource
{
    protected static ?string $model = Order::class;
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-shopping-cart';
    protected static string|\UnitEnum|null $navigationGroup = 'Orders';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Order Information')->schema([
                    Select::make('customer_id')
                        ->relationship('customer', 'name')
                        ->required()
                        ->searchable()
                        ->preload()
                        ->createOptionForm([
                            TextInput::make('name')->required(),
                            TextInput::make('phone')->required(),
                            TextInput::make('code')->required(),
                        ]),
                    Select::make('warehouse_id')
                        ->relationship('warehouse', 'name')
                        ->required()
                        ->searchable(),
                    DatePicker::make('order_date')->required()->default(now()),
                    DatePicker::make('delivery_date')->nullable(),
                    Select::make('priority')
                        ->options(['low' => 'Low', 'normal' => 'Normal', 'high' => 'High', 'urgent' => 'Urgent'])
                        ->default('normal'),
                ])->columns(3),
                Section::make('Order Items')->schema([
                    Repeater::make('items')
                        ->relationship('items')
                        ->schema([
                            Select::make('product_id')
                                ->label('Product')
                                ->options(fn () => Product::active()->pluck('name', 'id'))
                                ->required()
                                ->searchable()
                                ->reactive()
                                ->afterStateUpdated(fn ($state, callable $set) => 
                                    $set('unit_price', Product::find($state)?->unit_price ?? 0)
                                ),
                            TextInput::make('quantity')->numeric()->required()->default(1)->reactive()
                                ->afterStateUpdated(fn ($state, callable $get, callable $set) => 
                                    $set('subtotal', $state * ($get('unit_price') ?? 0))
                                ),
                            TextInput::make('unit_price')->numeric()->required()->prefix('৳'),
                            TextInput::make('discount')->numeric()->default(0)->prefix('৳'),
                            TextInput::make('subtotal')->numeric()->disabled()->prefix('৳'),
                        ])->columns(5)
                        ->defaultItems(1)
                        ->reorderable(false),
                ]),
                Section::make('Summary')->schema([
                    TextInput::make('discount')->numeric()->default(0)->prefix('৳')->label('Order Discount'),
                    Textarea::make('notes')->nullable(),
                ])->columns(2),
                Hidden::make('created_by')->default(auth()->id()),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order_number')->searchable()->sortable(),
                TextColumn::make('customer.name')->searchable()->sortable(),
                TextColumn::make('total')->money('BDT')->sortable(),
                TextColumn::make('paid_amount')->money('BDT')->sortable(),
                TextColumn::make('due_amount')->money('BDT')->sortable()->color(fn ($record) => $record->due_amount > 0 ? 'danger' : 'success'),
                TextColumn::make('status')->badge()->color(fn ($state) => match($state) {
                    'pending' => 'warning', 'confirmed' => 'info', 'processing' => 'primary',
                    'ready' => 'success', 'partially_delivered' => 'warning', 'delivered' => 'success', 'cancelled' => 'danger',
                }),
                TextColumn::make('payment_status')->badge()->color(fn ($state) => match($state) {
                    'unpaid' => 'danger', 'partial' => 'warning', 'paid' => 'success',
                }),
                TextColumn::make('priority')->badge()->color(fn ($state) => match($state) {
                    'low' => 'gray', 'normal' => 'info', 'high' => 'warning', 'urgent' => 'danger',
                }),
                TextColumn::make('order_date')->date()->sortable(),
                TextColumn::make('creator.name')->label('Created By'),
            ])
            ->filters([
                SelectFilter::make('status')->options([
                    'pending' => 'Pending', 'confirmed' => 'Confirmed', 'processing' => 'Processing',
                    'ready' => 'Ready', 'delivered' => 'Delivered', 'cancelled' => 'Cancelled',
                ]),
                SelectFilter::make('payment_status')->options(['unpaid' => 'Unpaid', 'partial' => 'Partial', 'paid' => 'Paid']),
                SelectFilter::make('priority')->options(['low' => 'Low', 'normal' => 'Normal', 'high' => 'High', 'urgent' => 'Urgent']),
            ])
            ->actions([
                ViewAction::make(),
                EditAction::make(),
                Action::make('approve')
                    ->action(fn ($record) => $record->update(['status' => 'confirmed', 'approved_by' => auth()->id(), 'approved_at' => now()]))
                    ->requiresConfirmation()->color('success')->icon('heroicon-o-check')
                    ->visible(fn ($record) => $record->status === 'pending' && auth()->user()->can('approve_orders')),
                Action::make('cancel')
                    ->action(fn ($record, $data) => $record->update(['status' => 'cancelled', 'cancellation_reason' => $data['reason']]))
                    ->form([Textarea::make('reason')->required()])
                    ->requiresConfirmation()->color('danger')->icon('heroicon-o-x-circle')
                    ->visible(fn ($record) => !in_array($record->status, ['delivered', 'cancelled']) && auth()->user()->can('cancel_orders')),
            ])
            ->bulkActions([]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Order Details')->schema([
                    TextEntry::make('order_number'),
                    TextEntry::make('customer.name'),
                    TextEntry::make('warehouse.name'),
                    TextEntry::make('order_date')->date(),
                    TextEntry::make('delivery_date')->date(),
                    TextEntry::make('priority')->badge(),
                ])->columns(3),
                Section::make('Items')->schema([
                    RepeatableEntry::make('items')->schema([
                        TextEntry::make('product.name'),
                        TextEntry::make('quantity')->numeric(2),
                        TextEntry::make('unit_price')->money('BDT'),
                        TextEntry::make('subtotal')->money('BDT'),
                    ])->columns(4),
                ]),
                Section::make('Financial Summary')->schema([
                    TextEntry::make('subtotal')->money('BDT'),
                    TextEntry::make('discount')->money('BDT'),
                    TextEntry::make('total')->money('BDT'),
                    TextEntry::make('paid_amount')->money('BDT'),
                    TextEntry::make('due_amount')->money('BDT'),
                ])->columns(3),
                Section::make('Status')->schema([
                    TextEntry::make('status')->badge(),
                    TextEntry::make('payment_status')->badge(),
                    TextEntry::make('creator.name')->label('Created By'),
                    TextEntry::make('approver.name')->label('Approved By'),
                    TextEntry::make('cancellation_reason')->visible(fn ($record) => $record->status === 'cancelled'),
                ])->columns(2),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            \App\Modules\Order\Filament\Resources\OrderResource\RelationManagers\DeliveriesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Modules\Order\Filament\Resources\OrderResource\Pages\ListOrders::route('/'),
            'create' => \App\Modules\Order\Filament\Resources\OrderResource\Pages\CreateOrder::route('/create'),
            'view' => \App\Modules\Order\Filament\Resources\OrderResource\Pages\ViewOrder::route('/{record}'),
            'edit' => \App\Modules\Order\Filament\Resources\OrderResource\Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
