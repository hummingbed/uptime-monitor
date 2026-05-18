<?php

namespace App\Console\Commands;

use App\Mail\SiteStatusChangedMail;
use App\Models\Monitor;
use App\Models\MonitorCheck;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

class CheckMonitors extends Command
{
    protected $signature = 'monitors:check';

    protected $description = 'Check monitored URLs';

    public function handle(): void
    {
        Monitor::query()->each(function (Monitor $monitor) {

            $started = microtime(true);

            try {

                $response = Http::timeout(10)->get($monitor->url);

                $responseTime = (microtime(true) - $started) * 1000;

                $statusCode = $response->status();

                $isUp = $statusCode >= 200 && $statusCode < 400;

            } catch (\Throwable $e) {

                $statusCode = 0;
                $responseTime = null;
                $isUp = false;
            }

            MonitorCheck::create([
                'monitor_id' => $monitor->id,
                'status_code' => $statusCode,
                'response_time_ms' => $responseTime
                    ? (int) $responseTime
                    : null,
                'is_up' => $isUp,
                'checked_at' => now(),
            ]);

            $previousStatus = $monitor->status;

            if ($isUp) {

                $monitor->consecutive_failures = 0;
                $monitor->status = 'up';

            } else {

                $monitor->consecutive_failures++;

                if (
                    $monitor->consecutive_failures
                    >= $monitor->threshold
                ) {
                    $monitor->status = 'down';
                }
            }

            $monitor->last_checked_at = now();

            $totalChecks = $monitor->checks()->count();

            $successfulChecks = $monitor->checks()
                ->where('is_up', true)
                ->count();

            $monitor->uptime_percentage =
                round(($successfulChecks / $totalChecks) * 100, 2);

            $monitor->save();

            if ($previousStatus !== $monitor->status) {

                $message = $monitor->status === 'down'
                    ? 'Your monitored site is DOWN.'
                    : 'Your monitored site is back UP.';

                Mail::to('admin@example.com')
                    ->queue(new SiteStatusChangedMail(
                        $monitor,
                        $message
                    ));
            }
        });
    }
}