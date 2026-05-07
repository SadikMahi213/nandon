<?php

namespace App\Modules\DuePayment\Filament\Resources;

use Filament\Schemas\Schema;
use App\Models\Payment;
use Filament\Forms;

use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Infolists\Components\TextEntry;

use Filament\Actions\ViewAction;
use Filament\Actions\Action;
class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-banknotes';
    protected static string|\UnitEnum|null $navigationGroup = 'Due & Payment';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Payment Information')->schema([
                    Select::make('customer_id')
                        ->relationship('customer', 'name')
                        ->required()
                        ->searchable()
                        ->preload()
                        ->reactive()
                        ->afterStateUpdated(fn ($state, callable $set) => 
                            $set('previous_due', \App\Models\Customer::find($state)?->total_due ?? 0)
                        ),
                    Select::make('order_id')
                        ->relationship('order', 'order_number')
                        ->nullable()
                        ->searchable(),
                    DatePicker::make('payment_date')->required()->default(now()),
                ])->columns(3),
                Section::make('Amount')->schema([
                    TextInput::make('amount')->numeric()->required()->prefix('৳')->reactive()
                        ->afterStateUpdated(fn ($state, callable $get, callable $set) => 
                            $set('remaining_due', max(0, ($get('previous_due') ?? 0) - $state))
                        ),
                    TextInput::make('previous_due')->numeric()->disabled()->prefix('৳'),
                    TextInput::make('remaining_due')->numeric()->disabled()->prefix('৳'),
                ])->columns(3),
                Section::make('Payment Method')->schema([
                    Select::make('payment_type')
                        ->options(['cash' => 'Cash', 'bank' => 'Bank Transfer', 'mobile_banking' => 'Mobile Banking', 'check' => 'Check', 'adjustment' => 'Adjustment'])
                        ->required()
                        ->reactive(),
                    TextInput::make('reference_number')->nullable(),
                    TextInput::make('bank_name')->nullable()->visible(fn (callable $get) => $get('payment_type') === 'bank'),
                    TextInput::make('check_number')->nullable()->visible(fn (callable $get) => $get('payment_type') === 'check'),
                    DatePicker::make('check_date')->nullable()->visible(fn (callable $get) => $get('payment_type') === 'check'),
                ])->columns(3),
                Textarea::make('notes')->nullable()->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('payment_number')->searchable()->sortable(),
                TextColumn::make('customer.name')->searchable()->sortable(),
                TextColumn::make('amount')->money('BDT')->sortable(),
                TextColumn::make('payment_type')->badge(),
                TextColumn::make('payment_date')->date()->sortable(),
                TextColumn::make('status')->badge()->color(fn ($state) => match($state) {
                    'pending' => 'warning', 'approved' => 'success', 'rejected' => 'danger', 'cancelled' => 'gray',
                }),
                TextColumn::make('receiver.name')->label('Received By'),
            ])
            ->filters([
                SelectFilter::make('status')->options(['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected']),
                SelectFilter::make('payment_type')->options(['cash' => 'Cash', 'bank' => 'Bank', 'mobile_banking' => 'Mobile Banking', 'check' => 'Check']),
            ])
            ->actions([
                ViewAction::make(),
                Action::make('approve')
                    ->action(fn ($record) => $record->update(['status' => 'approved', 'approved_by' => auth()->id(), 'approved_at' => now()]))
                    ->requiresConfirmation()->color('success')->icon('heroicon-o-check')
                    ->visible(fn ($record) => $record->status === 'pending' && auth()->user()->can('approve_payments')),
            ])
            ->bulkActions([]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Payment Details')->schema([
                    TextEntry::make('payment_number'),
                    TextEntry::make('customer.name'),
                    TextEntry::make('order.order_number'),
                    TextEntry::make('payment_date')->date(),
                ])->columns(2),
                Section::make('Financial')->schema([
                    TextEntry::make('amount')->money('BDT'),
                    TextEntry::make('previous_due')->money('BDT'),
                    TextEntry::make('remaining_due')->money('BDT'),
                ])->columns(3),
                Section::make('Payment Method')->schema([
                    TextEntry::make('payment_type'),
                    TextEntry::make('reference_number'),
                    TextEntry::make('bank_name'),
                    TextEntry::make('check_number'),
                ])->columns(2),
                Section::make('Status')->schema([
                    TextEntry::make('status')->badge(),
                    TextEntry::make('receiver.name')->label('Received By'),
                    TextEntry::make('approver.name')->label('Approved By'),
                    TextEntry::make('approved_at')->dateTime(),
                ])->columns(2),
            ]);
    }

    public static function getRelations(): array { return []; }

    public static function getPages(): array
    {
        return [
            'index' => \App\Modules\DuePayment\Filament\Resources\PaymentResource\Pages\ListPayments::route('/'),
            'create' => \App\Modules\DuePayment\Filament\Resources\PaymentResource\Pages\CreatePayment::route('/create'),
            'view' => \App\Modules\DuePayment\Filament\Resources\PaymentResource\Pages\ViewPayment::route('/{record}'),
        ];
    }
}
