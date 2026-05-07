<?php

namespace App\Modules\Processing\Filament\Resources\ProcessingBatchResource\RelationManagers;

use Filament\Forms;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Schemas\Schema;

use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\CreateAction;
class StepsRelationManager extends RelationManager
{
    protected static string $resource = 'steps';
    protected static ?string $title = 'Processing Steps';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Select::make('stage')
                    ->options([
                        'received' => 'Received', 'weighing' => 'Weighing', 'slaughtering' => 'Slaughtering',
                        'plucking' => 'Plucking', 'evisceration' => 'Evisceration', 'cutting' => 'Cutting',
                        'marination' => 'Marination', 'freezing' => 'Freezing', 'packaging' => 'Packaging',
                        'storage' => 'Cold Storage', 'completed' => 'Completed',
                    ])->required(),
                TextInput::make('input_quantity')->numeric()->required()->suffix('kg'),
                TextInput::make('output_quantity')->numeric()->required()->suffix('kg'),
                TextInput::make('wastage')->numeric()->default(0)->suffix('kg'),
                TextInput::make('temperature')->numeric()->nullable()->suffix('°C'),
                TextInput::make('duration_minutes')->numeric()->nullable()->suffix('min'),
                Textarea::make('notes')->nullable(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('stage')->badge(),
                TextColumn::make('input_quantity')->numeric(2)->suffix(' kg'),
                TextColumn::make('output_quantity')->numeric(2)->suffix(' kg'),
                TextColumn::make('wastage')->numeric(2)->suffix(' kg'),
                TextColumn::make('temperature')->numeric(2)->suffix(' °C'),
                TextColumn::make('duration_minutes')->suffix(' min'),
                TextColumn::make('performer.name'),
                TextColumn::make('completed_at')->dateTime(),
            ])
            ->filters([])
            ->headerActions([
                CreateAction::make(),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
