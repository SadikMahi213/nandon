<?php

namespace App\Modules\FraudDetection\Filament\Pages;

use App\Models\FraudAlert;
use App\Modules\FraudDetection\Services\FraudDetectionService;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Support\Facades\Auth;

class FraudAlerts extends Page implements Tables\Contracts\HasTable
{
    use Tables\Concerns\InteractsWithTable;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-exclamation-triangle';
    protected static string|\UnitEnum|null $navigationGroup = 'Security';
    protected static ?int $navigationSort = 1;
    protected static string $resource = 'filament.pages.fraud-alerts';

    public function table(Table $table): Table
    {
        return $table
            ->query(FraudAlert::query()->with(['alertable', 'flager']))
            ->columns([
                TextColumn::make('type')->badge()->formatStateUsing(fn ($state) => ucwords(str_replace('_', ' ', $state))),
                TextColumn::make('severity')->badge()->color(fn ($state) => match($state) {
                    'low' => 'gray', 'medium' => 'warning', 'high' => 'danger', 'critical' => 'danger',
                }),
                TextColumn::make('description')->limit(50),
                TextColumn::make('deviation_percentage')->numeric(2)->suffix(' %'),
                TextColumn::make('status')->badge()->color(fn ($state) => match($state) {
                    'open' => 'danger', 'investigating' => 'warning', 'resolved' => 'success', 'false_alarm' => 'gray',
                }),
                TextColumn::make('created_at')->dateTime(),
            ])
            ->filters([
                SelectFilter::make('status')->options(['open' => 'Open', 'investigating' => 'Investigating', 'resolved' => 'Resolved']),
                SelectFilter::make('severity')->options(['low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'critical' => 'Critical']),
            ])
            ->actions([
                Action::make('resolve')
                    ->form([
                        Textarea::make('resolution_notes')->required(),
                        Select::make('status')
                            ->options(['resolved' => 'Resolved', 'false_alarm' => 'False Alarm'])
                            ->required(),
                    ])
                    ->action(function (FraudAlert $record, array $data) {
                        $service = app(FraudDetectionService::class);
                        $service->resolveAlert($record->id, $data['resolution_notes'], $data['status']);
                    })
                    ->requiresConfirmation()
                    ->color('success')
                    ->icon('heroicon-o-check')
                    ->visible(fn () => Auth::user()->can('resolve_fraud_alerts')),
            ]);
    }

    protected function getHeaderTitle(): string
    {
        return 'Fraud Alerts';
    }
}
