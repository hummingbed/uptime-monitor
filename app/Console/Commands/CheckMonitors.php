<?php

namespace App\Console\Commands;

use App\Jobs\CheckMonitorJob;
use App\Models\Monitor;
use Illuminate\Console\Command;

class CheckMonitors extends Command
{
    protected $signature = 'monitors:check';

    protected $description = 'Check monitored URLs';

    public function handle(): void
    {
        Monitor::query()->select(['id'])->each(function (Monitor $monitor) {
            CheckMonitorJob::dispatch($monitor->id);
        });
    }
}
