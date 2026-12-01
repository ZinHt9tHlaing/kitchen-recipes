<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Send recipe every Monday at 8am UTC
// Zero is Sunday, One is Monday, ...
Schedule::command('kitchen:send-recipe-of-the-week')->weeklyOn(1, '8:00');
