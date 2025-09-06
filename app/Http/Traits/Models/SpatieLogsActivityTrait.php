<?php

namespace App\Http\Traits\Models;

use Spatie\Activitylog\LogOptions;

trait SpatieLogsActivityTrait
{
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable();
    }
}

