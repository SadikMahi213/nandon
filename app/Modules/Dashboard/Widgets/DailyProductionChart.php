<?php

namespace App\Modules\Dashboard\Widgets;

use App\Models\ProcessingBatch;
use Filament\Widgets\ChartWidget;

class DailyProductionChart extends ChartWidget
{
    protected static ?int $sort = 4;
    protected ?string $pollingInterval = '300s';
    protected int | string | array $columnSpan = 'half';

    protected function getData(): array
    {
        $data = collect(range(6, 0))->map(function ($daysAgo) {
            $date = now()->subDays($daysAgo);
            return [
                'date' => $date->format('D'),
                'output' => ProcessingBatch::whereDate('completed_at', $date)->sum('output_quantity'),
                'intake' => \App\Models\RawMaterialIntake::whereDate('created_at', $date)->sum('net_weight'),
            ];
        });

        return [
            'datasets' => [
                [
                    'label' => 'Production Output',
                    'data' => $data->pluck('output'),
                    'backgroundColor' => '#36A2EB',
                    'borderColor' => '#36A2EB',
                ],
                [
                    'label' => 'Raw Material Intake',
                    'data' => $data->pluck('intake'),
                    'backgroundColor' => '#FF6384',
                    'borderColor' => '#FF6384',
                ],
            ],
            'labels' => $data->pluck('date'),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'title' => ['display' => true, 'text' => 'Quantity (kg)'],
                ],
            ],
        ];
    }
}
