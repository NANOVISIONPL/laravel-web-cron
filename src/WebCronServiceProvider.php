<?php

namespace Nanovision\LaravelWebCron;

use Illuminate\Console\Events\ScheduledTaskStarting;
use Illuminate\Support\ServiceProvider;

final class WebCronServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->replaceConfigRecursivelyFrom(__DIR__ . '/../config/laravel-web-cron.php', 'laravel-web-cron');
    }

    public function boot(): void
    {
        if ($this->app['config']->get('laravel-web-cron.enabled') === true) {
            $this->loadRoutesFrom(__DIR__ . '/../routes/web-cron.php');
        }

        $this->app['events']->listen(ScheduledTaskStarting::class, static function (): void {
            $request = request();

            if ($request->attributes->get(CronController::class) === true) {
                $request->attributes->remove(config('laravel-web-cron.request_log_attribute'));
            }
        });

        $this->publishes([
            __DIR__ . '/../config/laravel-web-cron.php' => config_path('laravel-web-cron.php'),
        ], 'laravel-web-cron-config');
    }
}
