<?php

use Illuminate\Support\Facades\Route;
use Nanovision\LaravelWebCron\CronController;

Route::get(config('laravel-web-cron.route'), CronController::class);
