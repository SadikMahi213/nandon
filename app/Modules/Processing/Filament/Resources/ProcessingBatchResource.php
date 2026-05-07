<?php

namespace App\Modules\Processing\Filament\Resources;

use Filament\Schemas\Schema;
use App\Models\ProcessingBatch;
use Filament\Forms;

use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Infolists\Components\TextEntry;

use Filament\Actions\ViewAction;
class ProcessingBatchResource extends Resource
{
    protected static ?string $model = ProcessingBatch::class;
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cog';
    protected static string|\UnitEnum|null $navigationGroup = 'Processing';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Batch Information')->schema([
                    Select::make('raw_material_intake_id')
                        ->relationship('rawMaterialIntake', 'intake_number')
                        ->nullable()
                        ->searchable()
                        ->label('Source Intake'),
                    Select::make('product_id')
                        ->relationship('product', 'name')
                        ->required()
                        ->searchable(),
                    TextInput::make('input_quantity')->numeric()->required()->suffix('kg'),
                ])->columns(3),
                Section::make('Personnel')->schema([
                    Select::make('supervisor_id')
                        ->relationship('supervisor', 'name')
                        ->required()
                        ->label('Supervisor'),
                    Select::make('operator_id')
                        ->relationship('operator', 'name')
                        ->nullable()
                        ->label('Operator'),
                ])->columns(2),
                Section::make('Additional')->schema([
                    Textarea::make('notes')->nullable()->columnSpanFull(),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('batch_number')->searchable()->sortable(),
                TextColumn::make('product.name')->sortable(),
                TextColumn::make('input_quantity')->numeric(2)->suffix(' kg')->sortable(),
                TextColumn::make('output_quantity')->numeric(2)->suffix(' kg')->sortable(),
                TextColumn::make('yield_percentage')->numeric(2)->suffix(' %')->sortable()->color(fn ($state) => $state < 60 ? 'danger' : 'success'),
                TextColumn::make('stage')->badge(),
                TextColumn::make('status')->badge()->color(fn ($state) => match($state) { 'in_progress' => 'warning', 'completed' => 'success', 'on_hold' => 'danger', 'cancelled' => 'gray' }),
                TextColumn::make('supervisor.name')->label('Supervisor'),
                TextColumn::make('started_at')->dateTime(),
            ])
            ->filters([
                SelectFilter::make('status')->options(['in_progress' => 'In Progress', 'completed' => 'Completed', 'on_hold' => 'On Hold']),
                SelectFilter::make('stage'),
            ])
            ->actions([
                ViewAction::make(),
            ])
            ->bulkActions([]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Batch Details')->schema([
                    TextEntry::make('batch_number'),
                    TextEntry::make('product.name'),
                    TextEntry::make('rawMaterialIntake.intake_number')->label('Source Intake'),
                ])->columns(2),
                Section::make('Production')->schema([
                    TextEntry::make('input_quantity')->numeric(2)->suffix(' kg'),
                    TextEntry::make('output_quantity')->numeric(2)->suffix(' kg'),
                    TextEntry::make('wastage_quantity')->numeric(2)->suffix(' kg'),
                    TextEntry::make('yield_percentage')->numeric(2)->suffix(' %'),
                ])->columns(2),
                Section::make('Status')->schema([
                    TextEntry::make('status')->badge(),
                    TextEntry::make('stage')->badge(),
                    TextEntry::make('supervisor.name')->label('Supervisor'),
                    TextEntry::make('operator.name')->label('Operator'),
                    TextEntry::make('started_at')->dateTime(),
                    TextEntry::make('completed_at')->dateTime(),
                ])->columns(2),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            \App\Modules\Processing\Filament\Resources\ProcessingBatchResource\RelationManagers\StepsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Modules\Processing\Filament\Resources\ProcessingBatchResource\Pages\ListProcessingBatches::route('/'),
            'create' => \App\Modules\Processing\Filament\Resources\ProcessingBatchResource\Pages\CreateProcessingBatch::route('/create'),
            'view' => \App\Modules\Processing\Filament\Resources\ProcessingBatchResource\Pages\ViewProcessingBatch::route('/{record}'),
        ];
    }
}
