<?php

namespace App\Modules\RawMaterial\Filament\Resources;

use Filament\Schemas\Schema;
use App\Models\RawMaterialIntake;
use Filament\Forms;

use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DateTimePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Infolists\Components\TextEntry;

use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\Action;
class RawMaterialIntakeResource extends Resource
{
    protected static ?string $model = RawMaterialIntake::class;
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-truck';
    protected static string|\UnitEnum|null $navigationGroup = 'Raw Material';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Intake Information')->schema([
                    Select::make('supplier_id')
                        ->relationship('supplier', 'name')
                        ->required()
                        ->searchable()
                        ->preload()
                        ->label('Supplier'),
                    Select::make('product_id')
                        ->relationship('product', 'name')
                        ->required()
                        ->searchable()
                        ->preload(),
                    Select::make('warehouse_id')
                        ->relationship('warehouse', 'name')
                        ->required()
                        ->searchable(),
                ])->columns(3),
                Section::make('Weighing')->schema([
                    TextInput::make('gross_weight')->numeric()->required()->suffix('kg'),
                    TextInput::make('tare_weight')->numeric()->default(0)->suffix('kg'),
                    TextInput::make('net_weight')->numeric()->required()->suffix('kg'),
                    TextInput::make('quantity')->numeric()->default(1)->label('Number of Birds/Pieces'),
                ])->columns(2),
                Section::make('Pricing')->schema([
                    TextInput::make('unit_price')->numeric()->required()->prefix('৳')->suffix('/kg'),
                    TextInput::make('total_amount')->numeric()->required()->prefix('৳'),
                ])->columns(2),
                Section::make('Quality & Transport')->schema([
                    Select::make('quality_grade')->options(['A' => 'Grade A', 'B' => 'Grade B', 'C' => 'Grade C', 'rejected' => 'Rejected']),
                    TextInput::make('temperature_celsius')->numeric()->nullable()->suffix('°C'),
                    TextInput::make('vehicle_number')->nullable(),
                    TextInput::make('driver_name')->nullable(),
                    TextInput::make('driver_phone')->nullable(),
                ])->columns(3),
                Section::make('Additional')->schema([
                    Textarea::make('notes')->nullable()->columnSpanFull(),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('intake_number')->searchable()->sortable(),
                TextColumn::make('supplier.name')->searchable()->sortable(),
                TextColumn::make('product.name')->searchable()->sortable(),
                TextColumn::make('net_weight')->numeric(2)->suffix(' kg')->sortable(),
                TextColumn::make('total_amount')->money('BDT')->sortable(),
                TextColumn::make('quality_grade')->badge()->color(fn ($state) => match($state) { 'A' => 'success', 'B' => 'warning', 'C' => 'danger', 'rejected' => 'gray', default => 'gray' }),
                TextColumn::make('status')->badge()->color(fn ($state) => match($state) { 'pending' => 'warning', 'approved' => 'success', 'rejected' => 'danger', 'processed' => 'info' }),
                TextColumn::make('receiver.name')->label('Received By'),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options(['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected']),
                SelectFilter::make('supplier_id')->relationship('supplier', 'name'),
                SelectFilter::make('quality_grade')->options(['A' => 'A', 'B' => 'B', 'C' => 'C', 'rejected' => 'Rejected']),
            ])
            ->actions([
                ViewAction::make(),
                EditAction::make(),
                Action::make('approve')
                    ->action(fn ($record) => $record->update(['status' => 'approved', 'approved_by' => auth()->id(), 'approved_at' => now()]))
                    ->requiresConfirmation()
                    ->color('success')
                    ->icon('heroicon-o-check')
                    ->visible(fn ($record) => $record->status === 'pending' && auth()->user()->can('approve_raw_material')),
            ])
            ->bulkActions([]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Intake Details')->schema([
                    TextEntry::make('intake_number'),
                    TextEntry::make('supplier.name'),
                    TextEntry::make('product.name'),
                    TextEntry::make('warehouse.name'),
                ])->columns(2),
                Section::make('Weights')->schema([
                    TextEntry::make('gross_weight')->numeric(2)->suffix(' kg'),
                    TextEntry::make('tare_weight')->numeric(2)->suffix(' kg'),
                    TextEntry::make('net_weight')->numeric(2)->suffix(' kg'),
                    TextEntry::make('quantity')->label('Pieces'),
                ])->columns(2),
                Section::make('Financial')->schema([
                    TextEntry::make('unit_price')->money('BDT'),
                    TextEntry::make('total_amount')->money('BDT'),
                ])->columns(2),
                Section::make('Status')->schema([
                    TextEntry::make('status')->badge(),
                    TextEntry::make('quality_grade')->badge(),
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
            'index' => \App\Modules\RawMaterial\Filament\Resources\RawMaterialIntakeResource\Pages\ListRawMaterialIntakes::route('/'),
            'create' => \App\Modules\RawMaterial\Filament\Resources\RawMaterialIntakeResource\Pages\CreateRawMaterialIntake::route('/create'),
            'view' => \App\Modules\RawMaterial\Filament\Resources\RawMaterialIntakeResource\Pages\ViewRawMaterialIntake::route('/{record}'),
            'edit' => \App\Modules\RawMaterial\Filament\Resources\RawMaterialIntakeResource\Pages\EditRawMaterialIntake::route('/{record}/edit'),
        ];
    }
}
