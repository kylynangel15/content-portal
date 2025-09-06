<?php

namespace App\Http\Traits\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Spatie\Activitylog\Traits\LogsActivity;

abstract class BasePivot extends Pivot
{
    use LogsActivity,
        SpatieLogsActivityTrait;

    public $incrementing = true;

    public $timestamps = true;
}
