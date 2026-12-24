<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('kantongku:reminders --type=daily')->dailyAt('19:00');
Schedule::command('kantongku:reminders --type=deposit')->weeklyOn(1, '08:00');
