<?php

namespace App\Features\Caches\Helpers;

use Illuminate\Support\Facades\Cache;

class CacheHelper
{
    public static function generateKey(array $parameters)
    {
        return md5(json_encode($parameters));
    }

    public static function saveRequestCache($indexKey, $cacheKey, $expiration = 8)
    {
        $keys = Cache::get($indexKey, []);
        if (! in_array($cacheKey, $keys)) {
            $keys[] = $cacheKey;
            Cache::put($indexKey, $keys, now()->addHours($expiration));
        }
        LoggerInfo("saved cache {$indexKey} - {$cacheKey}");
    }

    public static function flushRequestCache($indexKey)
    {
        $keys = Cache::get($indexKey, []);
        foreach ($keys as $key) {
            Cache::forget($key);
        }
        Cache::forget($indexKey);
    }

    
    public static function flushModelsCache($models, $prefix, $key)
    {

        foreach($models as $model) {
            $cacheKey = "$prefix:$model->id:$key";
            CacheHelper::flushRequestCache($cacheKey);
        }
        
    }
}
