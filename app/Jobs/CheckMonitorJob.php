<?php

namespace App\Jobs;

use App\Mail\SiteStatusChangedMail;
use App\Models\Monitor;
use App\Services\MonitorExecutionService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class CheckMonitorJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public int $monitorId
    ) {}

    public function handle(MonitorExecutionService $execution): void
    {
        $monitor = Monitor::query()->find($this->monitorId);

        if (! $monitor) {
            return;
        }

        $previousStatus = $monitor->status;

        $result = $execution->checkMonitor($monitor);
        $execution->createCheck($monitor, $result);

        if ($result['is_up']) {
            $monitor->consecutive_failures = 0;
            $monitor->status = 'up';
        } else {
            $monitor->consecutive_failures++;

            if ($monitor->consecutive_failures >= $monitor->threshold) {
                $monitor->status = 'down';
            }
        }

        $monitor->last_checked_at = now();

        $totalChecks = $monitor->checks()->count();
        $successfulChecks = $monitor->checks()->where('is_up', true)->count();

        $monitor->uptime_percentage = $totalChecks > 0
            ? round(($successfulChecks / $totalChecks) * 100, 2)
            : 0.0;

        $monitor->save();

        if ($previousStatus !== $monitor->status) {
            $message = $monitor->status === 'down'
                ? 'Your monitored site is DOWN.'
                : 'Your monitored site is back UP.';

            Mail::to('admin@example.com')
                ->queue(new SiteStatusChangedMail($monitor, $message));
        }
    }
}
