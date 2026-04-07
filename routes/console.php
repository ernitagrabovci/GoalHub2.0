<?php

use App\Services\FeeService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('fees:update-statuses', function () {
    app(FeeService::class)->updateStatuses();
    $this->info('Statuset e kuotave u përditësuan me sukses.');
})->purpose('Update membership fee statuses (unpaid→delayed→critical)');

Schedule::command('fees:update-statuses')->dailyAt('01:00');
