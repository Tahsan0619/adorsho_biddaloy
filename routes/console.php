<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('fees:generate-monthly-invoices')->monthlyOn(1, '06:00');
Schedule::command('attendance:send-daily-alerts')->dailyAt('09:30');
Schedule::command('fees:send-due-reminders')->dailyAt('10:00');
Schedule::command('online-exams:close-expired')->everyFiveMinutes();
Schedule::command('backup:database')->dailyAt('02:00');
