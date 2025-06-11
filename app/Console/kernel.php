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

        $schedule->command('app:calculate-top-seller')->monthlyOn(1, '02:00');
        $schedule->command('barang:update-donasi')->dailyAt('01:00');
    }
    protected $commands = [
        \App\Console\Commands\BatalkanTransaksiExpired::class,
        \App\Console\Commands\SendTitipNotifications::class,

        \App\Console\Commands\CalculateTopSeller::class,
        \App\Console\Commands\UpdateStatusDonasi::class,
    ];

    protected function commands()
    {
        $this->load(__DIR__.'/Commands');
        
        require base_path('routes/console.php');
    }
    
}
