<?php

namespace App\Services;

use App\Repositories\MonitorRepository;

class MonitorService extends BaseService
{
    public function __construct(MonitorRepository $repository)
    {
        $this->repo = $repository;
    }

    public function getMonitors()
    {
        return $this->repo->findAllPaginate();
    }

    public function saveMonitor($request)
    {
        return $this->repo->insert([
            'url' => $request->url,
            'check_interval' => $request->check_interval ?? 5,
            'threshold' => $request->threshold ?? 3,
            'status' => 'pending',
        ]);
    }

  
}