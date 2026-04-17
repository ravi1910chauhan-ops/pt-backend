<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        //
    ];

    /**
     * Define the application's command schedule.
     *
     * @param \Illuminate\Console\Scheduling\Schedule $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->command('sync:warehouses')->everyFifteenMinutes()->withoutOverlapping();
        $schedule->command('sync:items')->everyFifteenMinutes()->withoutOverlapping();
        $schedule->command('sync:invoices')->hourly()->withoutOverlapping();
        $schedule->command('sync:receipts')->everyThirtyMinutes()->withoutOverlapping();

        $schedule->command('items:recalculate')->twiceDaily(1, 10)->timezone('America/New_York');
        $schedule->command('items:deactivate')->dailyAt('23:59')->timezone('America/New_York');
        $schedule->command('warehouses:recalculate')->everyThirtyMinutes();
        $schedule->command('inventory:recalculate')->everySixHours();

        $schedule->command('clear:tokens')->everyMinute();
        $schedule->command('clear:tasks')->daily();
        $schedule->command('clear:serials')->everyThirtyMinutes();
        $schedule->command('health:check')->everyFiveMinutes();
        $schedule->command('clear:logs')->daily();
        $schedule->command('clear:tracking-numbers')->daily();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
