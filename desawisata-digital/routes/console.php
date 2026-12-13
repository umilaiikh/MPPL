<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('payments:send-reminders')->dailyAt('08:00')->withoutOverlapping();
