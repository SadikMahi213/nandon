<?php

namespace App\Modules\Report\Filament\Pages;

use App\Modules\Report\Services\ReportService;
use Filament\Pages\Page;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Schema;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;

class Reports extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar';
    protected static string|\UnitEnum|null $navigationGroup = 'Reports';
    protected static ?int $navigationSort = 1;
    protected static string $resource = 'filament.pages.reports';

    public ?array $data = [];
    public array $summary = [];
    public ?string $from = null;
    public ?string $to = null;

    public function mount(ReportService $reportService): void
    {
        $this->form->fill([
            'from' => now()->startOfMonth()->toDateString(),
            'to' => now()->toDateString(),
        ]);
        $this->summary = $reportService->getDailySummary();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                DatePicker::make('from')->required()->label('From Date'),
                DatePicker::make('to')->required()->label('To Date'),
            ])
            ->statePath('data');
    }

    public function generateReport(ReportService $reportService): void
    {
        $this->summary = $reportService->getFinancialReport(
            $this->data['from'] ?? now()->startOfMonth()->toDateString(),
            $this->data['to'] ?? now()->toDateString()
        );
    }

    protected function getHeaderTitle(): string
    {
        return 'Reports & Analytics';
    }
}
