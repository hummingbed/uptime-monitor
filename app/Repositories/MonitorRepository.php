<?php

namespace App\Repositories;

use App\Models\Monitor;

class MonitorRepository extends BaseRepository
{
    public function getModel(): Monitor
    {
        return new Monitor();
    }
}