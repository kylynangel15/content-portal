<?php

namespace App\Features\Packages\Controllers;

use App\Features\Packages\Services\PackageService;
use App\Features\Renditions\Models\Rendition;
use App\Features\Renditions\Models\RenditionPage;
use App\Models\Package;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Shakewellagency\ContentPortalPdfParser\Features\RenditionPages\Facades\Watermark;

class ParsePackageController extends Controller
{
    public function parse(Request $request)
    {
        // return (new PackageService)->parse($request);
    }

    public function show(Request $request)
    {
        //TODO: moved to pdf parser package
        $page = RenditionPage::find($request->page_id);
        $htmlString = json_decode($page->content);

        // TODO: move inside package
        $dom = new \DOMDocument();
        @$dom->loadHTML($htmlString); // Suppress warnings for malformed HTML
        
        // Find the <img> tag
        foreach ($dom->getElementsByTagName('img') as $img) {
            $assetPath = $img->getAttribute('asset-path');

            $tempUrl = Storage::disk('s3temp')->temporaryUrl(
                $assetPath,
                now()->addMinutes(10) // Set the expiration time as desired
            );

            $img->setAttribute('src', $tempUrl);
        }

        $modified = $dom->saveHTML();

        //TODO: -- end package
        $page->content = json_encode($modified);
        $page->save();
        $page->refresh();
        
        $watermark = Watermark::add(json_decode($page->content), 'Intelsat Document - Confidential');

        return $watermark;
    }

    public function coverPhoto(Request $request)
    {

        $rendition = Rendition::find($request->rendition_id);

        $imageUrl = Storage::disk('s3temp')->temporaryUrl(
            $rendition->cover_photo_path,
            now()->addMinutes(10) // Set the expiration time as desired
        );

        return $imageUrl;
    }
}
