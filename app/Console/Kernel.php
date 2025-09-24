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
        // Jalankan command ini setiap menit
        $schedule->command('rapat:update-status')->everyMinute();
        // Jadwalkan update status setiap menit
        $schedule->call(function () {
            (new \App\Http\Controllers\RapatController())->updateStatus();
        })->everyMinute();

        // Jadwalkan update status rapat yang sudah selesai setiap jam
        $schedule->call(function () {
            app(\App\Http\Controllers\RapatController::class)->updateStatusRapatOtomatis();
        })->hourly();
    }
    protected $routeMiddleware = [
        // Middleware lainnya...
        // 'role' => \Spatie\Permission\Middlewares\RoleMiddleware::class,
        // Middleware lainnya
        'role' => \App\Http\Middleware\CheckRole::class,
        'admin_or_pimpinan' => \App\Http\Middleware\AdminOrPimpinan::class,
        'checkRole' => \App\Http\Middleware\CheckRole::class,

    ];

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }

}
