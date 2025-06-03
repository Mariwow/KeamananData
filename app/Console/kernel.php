<?php
namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule)
    {
        $schedule->command('transaksi:batalkan-expired')->everyMinute();
        $schedule->command('notif:send-titip')->dailyAt('07:00');
    }
    protected $commands = [
        \App\Console\Commands\BatalkanTransaksiExpired::class,
        \App\Console\Commands\SendTitipNotifications::class,
    ];

    protected function commands()
    {
        $this->load(__DIR__.'/Commands');
        
        require base_path('routes/console.php');
    }
    
}
