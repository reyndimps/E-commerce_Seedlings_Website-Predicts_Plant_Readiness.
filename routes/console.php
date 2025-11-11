<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Schedule batch ready notifications to run daily at 8:00 AM
Schedule::command('batch:notify-ready')
    ->dailyAt('08:00')
    ->timezone('Asia/Manila');

// Schedule reservation pickup reminder notifications to run daily at 9:00 AM
Schedule::command('reservation:remind-pickup')
    ->dailyAt('09:00')
    ->timezone('Asia/Manila');
