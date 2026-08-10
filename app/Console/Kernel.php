<?php

namespace App\Console;

use App\Console\Commands\Deletetempres;
use App\Console\Commands\Voidrefno;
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
        \App\Console\Commands\Deletetempres::class,
        \App\Console\Commands\Voidrefno::class,
        \App\Console\Commands\Seats::class,
        \App\Console\Commands\Prices::class,
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {       
        $schedule->command('tempreservation:deletetemp')->everyMinute();
        $schedule->command('void:changestatus')->everyMinute();
        $schedule->command('update:seats')->everyMinute();
        $schedule->command('update:prices')->everyMinute();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
