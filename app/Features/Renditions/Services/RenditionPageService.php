<?php

namespace App\Features\Renditions\Services;

use App\Features\Renditions\Models\Rendition;
use App\Features\Renditions\Models\RenditionPage;
use App\Features\Renditions\Services\Interfaces\RenditionPageServiceInterface;
use App\Http\Helpers\SearchModelHelper;
use Shakewellagency\ContentPortalPdfParser\Features\RenditionPages\Facades\Watermark as WatermarkFacade;

class RenditionPageService implements RenditionPageServiceInterface
{
    public function index(array $parameters, Rendition $rendition)
    {
        return SearchModelHelper::getResults(RenditionPage::query(), $parameters);
    }

    public function show(RenditionPage $renditionPage)
    {
        $decodedPageContent = json_decode($renditionPage->content);

        // TODO: refactor
        $rendition = $renditionPage->rendition;
        $version = $rendition->version;
        $publication = $version->publication;

        $watermark = $publication->watermarks()->first();

        $page = WatermarkFacade::add($decodedPageContent, $watermark->value);

        return $page;
    }
}