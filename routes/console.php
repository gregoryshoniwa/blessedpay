<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// The catch-up, by itself: close payments that ran out of time, ask the bank about the ones still
// pending (a card paid on the bank's page is only ever learnt by asking), and re-send callbacks a
// company's server did not take. It only fires once the Scheduler is switched on for the environment
// in Laravel Cloud; until then the console's own reads and the shop's questions do the same work.
Schedule::command('payments:callbacks')->everyFiveMinutes()->withoutOverlapping();
