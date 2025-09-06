<?php

namespace App\Features\Packages\Services;

use App\Features\Packages\Services\Interfaces\PackageServiceInterface;
use App\Features\Publications\Enums\PublicationStatusEnum;
use App\Features\Publications\Models\Publication;
use App\Features\Versions\Models\Version;
use Shakewellagency\ContentPortalPdfParser\Features\Packages\Actions\CreatePackageAction;
use Shakewellagency\ContentPortalPdfParser\Features\Packages\Helpers\ParserVersionHelper;
use Shakewellagency\ContentPortalPdfParser\Features\Packages\Facades\PDFParse;
use Carbon\Carbon;
use Shakewellagency\ContentPortalDocsParser\Features\Packages\Facades\DOCXParse;
use Shakewellagency\ContentPortalPdfParser\Enums\PackageStatusEnum;

class PackageService implements PackageServiceInterface
{
    public function parse(array $payload, $version)
    {
        $package = $this->store($payload);

        if ($package->file_type == 'pdf') {
            $this->markPublicationAsProcessing($version);

            PDFParse::execute($package, $version);
        } else {
            DOCXParse::execute($package, $version);
        }
    }

    public function store(array $payload)
    {
        $parserVersion = ParserVersionHelper::getPackageVersion('shakewellagency/content-portal-pdf-parser');

        $packagePayload = [
            'file_type' => $payload['rendition_type'],
            'file_name' => $payload['file_name'],
            'file_path' => $payload['file_path'],
            'status' => PackageStatusEnum::Queued->value,
            'started_at' => Carbon::now(),
            'request_ip' => request()->ip(),
            'parser_version' => $parserVersion,
        ];

        return (new CreatePackageAction)->execute($packagePayload);
    }

    private function markPublicationAsProcessing(Version $version): Publication
    {
        $publication = $version->publication;

        if (! $publication) {
            return $publication;
        }

        $publication->update([
            'status' => PublicationStatusEnum::Processing->value
        ]);

        return $publication->refresh();
    }
}
