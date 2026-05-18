<?php

namespace App\Services;

use App\Models\Monitor;
use App\Models\MonitorCheck;
use Illuminate\Support\Facades\Http;

class MonitorExecutionService extends BaseService
{
    public function checkMonitor(Monitor $monitor): array
    {
        $started = microtime(true);

        try {
            $response = Http::timeout(10)->get($monitor->url);

            $responseTimeMs = (microtime(true) - $started) * 1000;
            $statusCode = $response->status();
            $isUp = $statusCode >= 200 && $statusCode < 400;

            return [
                'status_code' => $statusCode,
                'response_time_ms' => (int) $responseTimeMs,
                'is_up' => $isUp,
            ];
        } catch (\Throwable $e) {
            return [
                'status_code' => 0,
                'response_time_ms' => null,
                'is_up' => false,
            ];
        }
    }

    public function createCheck(Monitor $monitor, array $result): MonitorCheck
    {
        return MonitorCheck::create([
            'monitor_id' => $monitor->id,
            'status_code' => $result['status_code'],
            'response_time_ms' => $result['response_time_ms'],
            'is_up' => $result['is_up'],
            'checked_at' => now(),
        ]);
    }
}
