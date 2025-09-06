<?php

namespace App\Helpers;

use App\Logger\SpatieLogger;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SyncModelsHelper
{
    public static function toggle(
        Model $model,
        string $relation,
        array $ids,
        string $action = 'sync',
        array $additionalData = []
    ): void {
        // prevent duplicates
        if ($action === 'attach') $action = 'syncWithoutDetaching';

        // Handle additional pivot data if provided
        $data = !empty($additionalData)
            ? array_combine($ids, array_fill(0, count($ids), $additionalData))
            : $ids;

        $model->{$relation}()->{$action}($data);

        $className = Str::lower(class_basename($model));
        SpatieLogger::log(
            $model,
            "{$action}",
            "{$action} {$relation} to {$className}", [
                'data' => $model->{$relation},
                'additionalData' => $data,
            ]
        );
    }
}
