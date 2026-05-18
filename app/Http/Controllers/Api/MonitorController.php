<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMonitorRequest;
use App\Models\Monitor;

class MonitorController extends Controller
{
    public function store(StoreMonitorRequest $request)
    {
        $monitor = Monitor::create([
            'url' => $request->url,
            'check_interval' => $request->check_interval ?? 5,
            'threshold' => $request->threshold ?? 3,
            'status' => 'pending',
        ]);

        return response()->json([
            'data' => $monitor
        ], 201);
    }

    public function index()
    {
        return response()->json([
            'data' => Monitor::latest()->get()
        ]);
    }
}