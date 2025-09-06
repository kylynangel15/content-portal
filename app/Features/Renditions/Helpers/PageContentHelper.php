<?php

namespace App\Features\Renditions\Helpers;

use App\Features\Renditions\Models\RenditionPage;
use App\Features\Watermarks\Models\Watermark as ModelsWatermark;
use App\Helpers\RenditionPageAssetsHelper;
use Illuminate\Support\Facades\Cache;
use Shakewellagency\ContentPortalPdfParser\Features\RenditionPages\Facades\Watermark;

class PageContentHelper
{
    public static function preparePageWithWatermark(string $id)
    {
        $page = RenditionPage::findOrFail($id);

        if (! $page->content) return null;

        $rendition = $page->rendition;
        $version = $rendition?->version;
        $publication = $version?->publication;
        

        $htmlString = json_decode($page->content);
        $htmlString = RenditionPageAssetsHelper::setImages($htmlString, $id);

        if (! $publication) return Watermark::remove($htmlString);

        if ($version->is_supersede && !$rendition->is_current) {
            //If a version is superseded, all of its previous renditions will be marked as superseded, except for the current one.
            $watermark = ModelsWatermark::where('is_default', true)->first();
        } else {
            // latest watermark for now
            $watermark = $publication?->watermarks()->latest()->first();
        }

        if ($watermark) {
            return Watermark::add($htmlString, $watermark);
        }

        return Watermark::remove($htmlString);
    }

    /**
     * NOTE: this should not be used anymore since we have the content_value column on the rendition 
     * page table which is parsed on document upload
     */
    public static function extract(RenditionPage $renditionPage): string
    {
        $expiration = now()->addDay();
        $cacheKey = "rendition_page_{$renditionPage->id}_plaintext_content";

        return Cache::remember($cacheKey, $expiration, function () use ($renditionPage) {
            $html = json_decode($renditionPage->content, true);

            // only process the contents from the body tag
            if (preg_match('/<body[^>]*>(.*?)<\/body>/is', $html, $matches)) {
                $content = $matches[1];
            } else {
                $content = $html; // Fallback if <body> not found
            }

            // Remove <script> and <style> blocks (with content)
            $content = preg_replace('/<script\b[^>]*>.*?<\/script>/is', '', $content);
            $content = preg_replace('/<style\b[^>]*>.*?<\/style>/is', '', $content);

            // Remove all HTML tags
            $content = strip_tags($content);

            // Decode HTML entities and normalize whitespace
            $content = html_entity_decode($content, ENT_QUOTES, 'UTF-8');

            // Remove new lines and normalize whitespace
            $content = preg_replace('/\s+/', ' ', $content);

            return trim($content);
        });
    }
}
