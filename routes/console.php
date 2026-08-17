<?php

declare(strict_types=1);

use App\Jobs\ScanDialogsJob;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Джоба есть, но сам scheduler не заводил осознанно, на стенде нет необходимости в этом
Schedule::job(new ScanDialogsJob())
    ->everyMinute()
    ->withoutOverlapping()
    ->onOneServer();
