<?php

namespace App\Modules\Dealer\Filament\Resources;

use Filament\Schemas\Schema;
use App\Models\Customer;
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
use Filament\Infolists\Components\TextEntry;

use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
class CustomerResource extends Resource
{
    protected static ?string $model = Customer::class;
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-users';
    protected static string|\UnitEnum|null $navigationGroup = 'Dealers';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Dealer Information')->schema([
                    TextInput::make('name')->required()->label('Dealer Name'),
                    TextInput::make('code')->required()->unique(ignoreRecord: true)->label('Dealer Code'),
                    Select::make('type')
                        ->options(['dealer' => 'Dealer', 'retailer' => 'Retailer', 'direct' => 'Direct Customer'])
                        ->default('dealer'),
                    TextInput::make('phone')->tel()->required(),
                    TextInput::make('alternative_phone')->tel()->nullable(),
                ])->columns(2),
                Section::make('Address')->schema([
                    TextInput::make('address')->nullable(),
                    TextInput::make('district')->nullable(),
                    TextInput::make('upazila')->nullable(),
                ])->columns(3),
                Section::make('Financial')->schema([
                    TextInput::make('credit_limit')->numeric()->default(0)->prefix('৳'),
                    TextInput::make('current_balance')->numeric()->default(0)->prefix('৳')->disabled(),
                    TextInput::make('total_due')->numeric()->default(0)->prefix('৳')->disabled(),
                ])->columns(3),
                Section::make('Documents')->schema([
                    TextInput::make('nid_number')->nullable()->label('NID Number'),
                    TextInput::make('trade_license')->nullable(),
                ])->columns(2),
                Section::make('Additional')->schema([
                    Toggle::make('is_active')->default(true),
                    Textarea::make('notes')->nullable()->columnSpanFull(),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('code')->searchable()->badge(),
                TextColumn::make('phone')->searchable(),
                TextColumn::make('district')->sortable(),
                TextColumn::make('total_due')->money('BDT')->sortable()->color(fn ($record) => $record->total_due > 0 ? 'danger' : 'success'),
                TextColumn::make('credit_limit')->money('BDT')->sortable(),
                IconColumn::make('is_active')->boolean()->sortable(),
            ])
            ->filters([
                SelectFilter::make('type')->options(['dealer' => 'Dealer', 'retailer' => 'Retailer', 'direct' => 'Direct']),
                SelectFilter::make('district')->options(fn () => Customer::distinct()->pluck('district', 'district')->toArray()),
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
                Section::make('Dealer Details')->schema([
                    TextEntry::make('name'),
                    TextEntry::make('code'),
                    TextEntry::make('type'),
                    TextEntry::make('phone'),
                    TextEntry::make('alternative_phone'),
                ])->columns(2),
                Section::make('Financial Status')->schema([
                    TextEntry::make('total_purchases')->money('BDT'),
                    TextEntry::make('total_payments')->money('BDT'),
                    TextEntry::make('total_due')->money('BDT'),
                    TextEntry::make('credit_limit')->money('BDT'),
                ])->columns(2),
                Section::make('Address')->schema([
                    TextEntry::make('address'),
                    TextEntry::make('district'),
                    TextEntry::make('upazila'),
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
            'index' => \App\Modules\Dealer\Filament\Resources\CustomerResource\Pages\ListCustomers::route('/'),
            'create' => \App\Modules\Dealer\Filament\Resources\CustomerResource\Pages\CreateCustomer::route('/create'),
            'view' => \App\Modules\Dealer\Filament\Resources\CustomerResource\Pages\ViewCustomer::route('/{record}'),
            'edit' => \App\Modules\Dealer\Filament\Resources\CustomerResource\Pages\EditCustomer::route('/{record}/edit'),
        ];
    }
}
