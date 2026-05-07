<?php

namespace App\Modules\Wastage\Filament\Resources;

use Filament\Schemas\Schema;
use App\Models\Wastage;
use Filament\Forms;

use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Infolists\Components\TextEntry;

use Filament\Actions\ViewAction;
use Filament\Actions\Action;
class WastageResource extends Resource
{
    protected static ?string $model = Wastage::class;
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-trash';
    protected static string|\UnitEnum|null $navigationGroup = 'Wastage';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Wastage Information')->schema([
                    Select::make('product_id')->relationship('product', 'name')->required()->searchable(),
                    Select::make('batch_id')->relationship('batch', 'batch_number')->nullable()->searchable(),
                    Select::make('warehouse_id')->relationship('warehouse', 'name')->required()->searchable(),
                    Select::make('wastage_type')
                        ->options(['processing' => 'Processing Loss', 'spoilage' => 'Spoilage', 'damage' => 'Damage', 'expired' => 'Expired', 'other' => 'Other'])
                        ->required(),
                    TextInput::make('quantity')->numeric()->required()->suffix('kg'),
                    TextInput::make('estimated_loss')->numeric()->default(0)->prefix('৳'),
                ])->columns(3),
                Section::make('Additional')->schema([
                    Textarea::make('reason')->nullable(),
                    Textarea::make('notes')->nullable(),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('wastage_number')->searchable()->sortable(),
                TextColumn::make('product.name')->searchable()->sortable(),
                TextColumn::make('wastage_type')->badge(),
                TextColumn::make('quantity')->numeric(2)->suffix(' kg')->sortable(),
                TextColumn::make('estimated_loss')->money('BDT')->sortable(),
                TextColumn::make('status')->badge()->color(fn ($state) => match($state) {
                    'reported' => 'warning', 'approved' => 'danger', 'rejected' => 'gray',
                }),
                TextColumn::make('reporter.name')->label('Reported By'),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options(['reported' => 'Reported', 'approved' => 'Approved', 'rejected' => 'Rejected']),
                SelectFilter::make('wastage_type')->options(['processing' => 'Processing', 'spoilage' => 'Spoilage', 'damage' => 'Damage', 'expired' => 'Expired']),
            ])
            ->actions([
                ViewAction::make(),
                Action::make('approve')
                    ->action(fn ($record) => $record->update(['status' => 'approved', 'approved_by' => auth()->id(), 'approved_at' => now()]))
                    ->requiresConfirmation()->color('danger')->icon('heroicon-o-check')
                    ->visible(fn ($record) => $record->status === 'reported' && auth()->user()->can('approve_wastage')),
            ])
            ->bulkActions([]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Wastage Details')->schema([
                    TextEntry::make('wastage_number'),
                    TextEntry::make('product.name'),
                    TextEntry::make('batch.batch_number'),
                    TextEntry::make('warehouse.name'),
                    TextEntry::make('wastage_type'),
                ])->columns(3),
                Section::make('Loss Information')->schema([
                    TextEntry::make('quantity')->numeric(2)->suffix(' kg'),
                    TextEntry::make('estimated_loss')->money('BDT'),
                    TextEntry::make('reason'),
                ])->columns(3),
                Section::make('Status')->schema([
                    TextEntry::make('status')->badge(),
                    TextEntry::make('reporter.name')->label('Reported By'),
                    TextEntry::make('approver.name')->label('Approved By'),
                    TextEntry::make('approved_at')->dateTime(),
                ])->columns(2),
            ]);
    }

    public static function getRelations(): array { return []; }

    public static function getPages(): array
    {
        return [
            'index' => \App\Modules\Wastage\Filament\Resources\WastageResource\Pages\ListWastages::route('/'),
            'create' => \App\Modules\Wastage\Filament\Resources\WastageResource\Pages\CreateWastage::route('/create'),
            'view' => \App\Modules\Wastage\Filament\Resources\WastageResource\Pages\ViewWastage::route('/{record}'),
        ];
    }
}
