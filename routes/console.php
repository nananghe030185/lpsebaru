<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('scrape:tender-lpse')
    ->everySixHours()
    ->runInBackground()
    ->withoutOverlapping(180);
Schedule::command('app:detail-tender')
    ->dailyAt('02:00')
    ->timezone('Asia/Jakarta')
    ->runInBackground()
    ->withoutOverlapping();
Schedule::command('scrape:lelang-sirup')
    ->everySixHours()
    ->runInBackground()
    ->withoutOverlapping(240);
Schedule::command('app:auto-respon')
    ->everySecond()
    ->runInBackground()
    ->withoutOverlapping();
Schedule::command('app:notifikasi-tender')
    ->everyTwoSeconds()
    ->runInBackground()
    ->withoutOverlapping();
Schedule::command('app:send-outbox')
    ->everySecond()
    ->runInBackground()
    ->withoutOverlapping();
Schedule::command('app:tender-lelang-notif')
    ->everyOddHour()
    ->runInBackground()
    ->withoutOverlapping();
Schedule::command('app:harian')
    ->dailyAt('00:00')
    ->timezone('Asia/Jakarta')
    ->runInBackground()
    ->withoutOverlapping();
Schedule::command('app:sitemap')
    ->daily()
    ->runInBackground()
    ->withoutOverlapping();