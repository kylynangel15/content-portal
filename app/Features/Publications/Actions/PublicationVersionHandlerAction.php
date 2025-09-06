<?php

namespace App\Features\Publications\Actions;

use App\Features\Packages\Services\PackageService;
use App\Features\Publications\Enums\PublicationTypeEnum;
use App\Features\Publications\Models\Publication;
use App\Features\Versions\Actions\CreateVersionAction;
use App\Features\Versions\Actions\GenerateVersionNoAction;
use App\Features\Versions\Actions\UpdateVersionAction;
use App\Features\Versions\Models\Version;
use Illuminate\Support\Str;
use Shakewellagency\ContentPortalPdfParser\Features\Packages\Actions\PackageInitializes\GenerateHashAction;
use Spatie\QueueableAction\QueueableAction;

class PublicationVersionHandlerAction 
{
    // use QueueableAction;

    public function execute(array $payload): Publication
    {
        $publication = Publication::where('publication_no', $payload['publication_no'])->first();

        //newPublication -> publication_no do not exist
        if (! $publication) {
            return $this->newPublication($payload);
        }

        $version = $publication->versions()->where('version_meta->revision', $payload['revision'])->first();

        $this->updatePublication($publication, $payload);

        //newVersion -> publication_no exist but different version (revision field)
        if ($publication && ! $version) {
            $this->newVersion($publication, $payload);
            return $publication;
        }

        //newRendition -> publication_no and version exists but the file hash is new 
        if ($publication && $version) {
            $this->newRendition($publication, $version, $payload);
            return $publication;
        }

        return $publication;
    }

    private function newPublication($payload): Publication
    {
        $payload['new_badge'] = true;

        $publication = (new CreatePublicationAction)->execute($payload);
        $version = $this->createVersion($publication, $payload, 1);

        $publication->refresh();

        if ($publication->type == PublicationTypeEnum::ExternalLink->value) {
            return $publication;
        }

        (new PackageService)->parse($payload, $version);

        return $publication;
    }

    private function updatePublication(Publication $publication, array $payload): void
    {
        (new UpdatePublicationAction)->execute($publication, array_filter([
            'title' => $payload['title'] ?? null,
            'description' => $payload['description'] ?? null,
            'doc_type_id' => $payload['doc_type_id'] ?? null,
            'status' => $payload['status'] ?? null,
            'status_after_parsing' => $payload['status'] ?? null,
            'link' => $payload['link'] ?? null,
        ]));

        $publication->refresh();
    }

    private function newVersion($publication, $payload): Version
    {
        $versionNo = (new GenerateVersionNoAction)->execute($publication);
        $version = $this->createVersion($publication, $payload, $versionNo);

        if ($publication->type == PublicationTypeEnum::ExternalLink->value) {
            return $version;
        }

        (new PackageService)->parse($payload, $version);

        return $version;
    }

    private function newRendition($publication, $version, $payload): void
    {
        $this->updateVersion($version, $payload);

        /**
         * NOTE: 
         * handles if only metadata or other details is being updated, 
         * file_path is required on create `store new publication` and `store new document version` api endpoints
         */
        if (! array_key_exists('file_path', $payload)) {
            // return early so it does not create a new rendition or parse a document
            return;
        }

        $newRendition = (new GenerateHashAction)->validate($version, $payload['file_path']);

        if (! $newRendition) {
            // create new rendition, handled by the parser
            (new PackageService)->parse($payload, $version);
        }
    }

    public function createVersion($publication, $payload, $versionNo): Version
    {
        $publication->refresh();

        $versionPayload = [
            'publication_id' => $publication->id,
            'title' => $publication->title,
            'description' => $publication->description,
            'version_no' => $versionNo,
            'approved_token' => Str::uuid(),
            'preview_token' => Str::uuid(),
            'version_meta' => json_encode([
                'revision' => $payload['revision'] ?? null,
                'applicable_config_no' => $payload['applicable_config_no'] ?? null
            ]),
            'release_date' => $payload['release_date'] ?? null,
            'issue_at' => $payload['issue_at'] ?? null,
            'new_badge' => true,
            /** is_current fields for versions are handled on finisher methods of SetVersionCurrentAction on PDFPageParserJob and BatchParserJob */
            // 'is_current' => true 
        ];

        return (new CreateVersionAction)->execute($versionPayload);
    }

    private function updateVersion(Version $version, array $payload): void
    {
        (new UpdateVersionAction)->execute($version, [
            'title' => $payload['title'] ?? $version->title,
            'description' => $payload['description']?? $version->description,
            'version_meta' => json_encode([
                'revision' => $payload['revision'] ?? null,
                'applicable_config_no' => $payload['applicable_config_no'] ?? null
            ]),
            'release_date' => $payload['release_date'] ?? null,
            'issue_at' => $payload['issue_at'] ?? null,
        ]);

        $version->refresh();
    }
}