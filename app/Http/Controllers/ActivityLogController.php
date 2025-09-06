<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class ActivityLogController extends Controller
{
    public function getRenditionPageAssetsLogs(Request $request, $key)
    {
        $logs = Activity::where('description', 'like', "%{$key}%")
            ->orderBy('created_at', 'desc')
            ->limit(100)
            ->get()
            ->map(function ($log) {
                return [
                    'id' => $log->id,
                    'description' => $log->description,
                    'properties' => $log->properties,
                    'created_at' => $log->created_at->format('Y-m-d H:i:s'),
                    'subject_type' => $log->subject_type,
                    'subject_id' => $log->subject_id,
                    'causer_type' => $log->causer_type,
                    'causer_id' => $log->causer_id,
                ];
            });

        return response()->json([
            'success' => true,
            'count' => $logs->count(),
            'logs' => $logs
        ]);
    }
}
