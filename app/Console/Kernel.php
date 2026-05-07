<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        $schedule->job(\App\Modules\DuePayment\Jobs\GenerateDueRemindersJob::class)->dailyAt('08:00');
        $schedule->job(\App\Modules\Inventory\Jobs\RecalculateStockJob::class)->dailyAt('02:00');
        $schedule->command('model:prune')->daily();
    }

    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');
        require base_path('routes/console.php');
    }
}
