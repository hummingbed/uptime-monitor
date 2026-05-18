<?php

namespace App\Services;

use App\Exceptions\EntityNotFoundException;
use App\Helpers\ResponseMessages;
use App\Repositories\MonitorCheckRepository;

class MonitorCheckServices extends BaseService
{
    public function __construct(MonitorCheckRepository $repository)
    {
        $this->repo = $repository;
    }

    public function getMonitorHistoryById($id)
    {
        $monitor = $this->repo->findAllPaginate(['monitor_id' => $id], ['monitor']);

        if ($monitor->isEmpty()) {
            throw new EntityNotFoundException(
                ResponseMessages::MONITOR_NOT_FOUND
            );
        }

        return $monitor;
    }
}
