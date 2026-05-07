<?php

namespace App\Modules\Audit\Filament\Pages;

use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Spatie\Activitylog\Models\Activity;

class AuditLogs extends Page implements Tables\Contracts\HasTable
{
    use Tables\Concerns\InteractsWithTable;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-text';
    protected static string|\UnitEnum|null $navigationGroup = 'Security';
    protected static ?int $navigationSort = 2;
    protected static string $resource = 'filament.pages.audit-logs';

    public function table(Table $table): Table
    {
        return $table
            ->query(Activity::query()->latest())
            ->columns([
                TextColumn::make('log_name')->badge()->sortable(),
                TextColumn::make('description')->limit(60)->searchable(),
                TextColumn::make('subject_type')->formatStateUsing(fn ($state) => class_basename($state))->label('Subject'),
                TextColumn::make('causer.name')->label('User')->searchable(),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('log_name')
                    ->options(fn () => Activity::distinct()->pluck('log_name', 'log_name')->toArray()),
                Filter::make('created_at')
                    ->form([\Filament\Forms\Components\DatePicker::make('from'), \Filament\Forms\Components\DatePicker::make('to')])
                    ->query(fn ($query, array $data) => $query
                        ->when($data['from'], fn ($q) => $q->whereDate('created_at', '>=', $data['from']))
                        ->when($data['to'], fn ($q) => $q->whereDate('created_at', '<=', $data['to']))
                    ),
            ])
            ->defaultSort('created_at', 'desc');
    }

    protected function getHeaderTitle(): string
    {
        return 'Audit Logs';
    }
}
