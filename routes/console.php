<?php

use App\Console\Commands\CleanLivewireTmp;
use Illuminate\Support\Facades\Schedule;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| Here you may define all of your Closure based console commands as
| well as your scheduled tasks. They are loaded by the Console Kernel.
|
*/

// Clean Livewire temporary uploads daily (files older than 1 day)
Schedule::command(CleanLivewireTmp::class)->daily();
