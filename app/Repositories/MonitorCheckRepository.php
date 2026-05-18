<?php

namespace App\Repositories;

use App\Models\MonitorCheck;

class MonitorCheckRepository extends BaseRepository
{
    public function getModel(): MonitorCheck
    {
        return new MonitorCheck();
    }
}