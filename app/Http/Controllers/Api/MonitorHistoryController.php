<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Monitor;

class MonitorHistoryController extends Controller
{
    public function index($id)
    {
        $monitor = Monitor::find($id);

        if (!$monitor) {
            return response()->json([
                'message' => 'Monitor not found.'
            ], 404);
        }

        $perPage = min(request('per_page', 15), 100);

        $history = $monitor->checks()
            ->orderByDesc('checked_at')
            ->paginate($perPage);

        return response()->json([
            'data' => $history->items(),
            'meta' => [
                'current_page' => $history->currentPage(),
                'per_page' => $history->perPage(),
                'total' => $history->total(),
            ]
        ]);
    }
}