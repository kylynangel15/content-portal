<?php

namespace App\Features\Watermarks\Services;

use App\Constants\SyncActions;
use App\Features\Caches\Helpers\CacheHelper;
use App\Features\Publications\Models\Publication;
use App\Features\Watermarks\Models\Watermark;
use App\Features\Watermarks\Services\Interfaces\WatermarkPublicationServiceInterface;
use App\Http\Helpers\SearchModelHelper;
use Illuminate\Http\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;

class WatermarkPublicationService implements WatermarkPublicationServiceInterface
{
    public function index(Watermark $watermark, array $parameters)
    {
        $query = Publication::whereRelation('watermarks', 'watermark_id', $watermark->id);

        return SearchModelHelper::getResults($query, $parameters);
    }

    public function sync(
        Watermark $watermark, 
        array|Publication $publications, 
        string $action = 'sync'
    ) {
        $validActions = SyncActions::VALID_ACTIONS;

        if (! in_array($action, $validActions)) {
            throw new HttpException(
                Response::HTTP_BAD_REQUEST, 
                __('exceptions.invalid-sync-action', ['action' => $action, 'actions' => implode(', ', $validActions)])
            );
        }

        if ($publications instanceof Publication) {
            $publications = [$publications->id];
        }

        $watermark->publications()->{$action}($publications);

        $watermark->refresh();
        
        CacheHelper::flushModelsCache($watermark->publications, 'publication-rendition-pages', 'resource');

        return $watermark;
    }
}