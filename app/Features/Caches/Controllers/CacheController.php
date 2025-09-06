<?php

namespace App\Features\Caches\Controllers;

use App\Features\Caches\Helpers\CacheHelper;
use App\Features\Collections\Requests\Collections\CollectionIndexRequest;
use App\Http\Helpers\ResponseHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class CacheController extends BaseController
{
    public function index(Request $request, $key)
    {
        if ($key === 'all') {
            Cache::flush();
        } else {
            CacheHelper::flushRequestCache($key);
        }

        return ResponseHelper::success();
    }

}
