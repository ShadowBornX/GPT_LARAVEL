<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Limpiar conversaciones antiguas cada día a las 2:00 AM
        $schedule->command('conversaciones:limpiar --dias=7')
            ->daily()
            ->at('02:00')
            ->name('limpiar-conversaciones-antiguas')
            ->description('Limpia conversaciones con más de 7 días');
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
