<?php

namespace App\Features\Supersedes\Services;

use App\Features\Packages\Services\PackageService;
use App\Features\Publications\Enums\PublicationStatusEnum;
use App\Features\Publications\Models\Publication;
use App\Features\Supersedes\Services\Interfaces\SupersedeServiceInterface;
use App\Features\Versions\Models\Version;
use App\Logger\SpatieLogger;

class SupersedeService implements SupersedeServiceInterface
{
    public function store(array $payload)
    {
        $version = Version::find($payload['version_id']);

        /** set publication's status as processing */
        $publication = $version->publication;
        $publication->status_after_parsing = $publication->status;
        $publication->status = PublicationStatusEnum::Processing->value;
        $publication->save();

        (new PackageService)->parse($payload, $version);

        $version->is_supersede = true;
        $version->save();

        $version->refresh();

        SpatieLogger::log(
            $version,
            'versions.superseded',
            'created version that supersedes an older one',
            $payload
        );

        return $version;
    }
}