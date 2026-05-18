<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMonitorRequest;
use App\Services\MonitorCheckServices;
use App\Services\MonitorService;
use App\Traits\HttpResponses;

class MonitorController extends Controller
{
    use HttpResponses;

    protected $MonitorService;

    protected $MonitorCheckServices;

    public function __construct(MonitorService $monitorService, MonitorCheckServices $monitorCheckServices)
    {
        $this->MonitorService = $monitorService;
        $this->MonitorCheckServices = $monitorCheckServices;
    }

    public function store(StoreMonitorRequest $request)
    {
        $monitor = $this->MonitorService->saveMonitor($request);

        return $this->successHttpMessage($monitor, 'Monitor created successfully', 201);
    }

    public function index()
    {
        $monitors = $this->MonitorService->getMonitors();

        return $this->successHttpMessage($monitors, 'Monitors retrieved successfully', 200);
    }

    public function trackHistory($id)
    {
        $monitor = $this->MonitorCheckServices->getMonitorHistoryById($id);

        return $this->successHttpMessage($monitor, 'Monitor retrieved successfully', 200);
    }
}
