<?php

namespace App\Logger;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;
use Throwable;

class SpatieLogger
{
    public static function log(
        ?Model $model = null, 
        string $event = 'created', 
        string $log = 'new model has been created',
        array $properties = []
    ): void {
        $user = auth()->user();

        dispatch(function () use ($model, $user, $event, $log, $properties) {
            $activity = activity()
                ->causedBy($user)
                ->withProperties([
                    'properties' => $properties,
                    'modelAttributes' => $model?->toArray(),
                ])
                ->event($event);

            if ($model) {
                $activity->performedOn($model);
            }

            $activity->log($log);
        })->catch(function (Throwable $e) {
            Log::error($e->getMessage());
        });
    }

    public static function index(
        Collection|LengthAwarePaginator $models,
        string $event = 'index', 
        string $log = 'index viewed'
    ): void {
        $user = auth()->user();

        dispatch(function () use ($models, $user, $event, $log) {
            activity()
                ->causedBy($user)
                ->performedOn($user)
                ->withProperties(['data' => $models->toArray()])
                ->event($event)
                ->log($log);
        })->catch(function (Throwable $e) {
            Log::error($e->getMessage());
        });
    }
}