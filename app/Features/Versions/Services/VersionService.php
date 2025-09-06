<?php

namespace App\Features\Versions\Services;

use App\Features\Publications\Actions\PublicationVersionHandlerAction;
use App\Features\Publications\Events\PublicationUpdatedEvent;
use App\Features\Publications\Models\Publication;
use App\Features\Publications\Services\Traits\HandlesPublicationTrait;
use App\Features\Renditions\Models\Rendition;
use App\Features\Versions\Jobs\SendAdminVersionApprovedMailJob;
use App\Features\Versions\Jobs\SendAdminVersionScheduledMailJob;
use App\Features\Versions\Models\Version;
use App\Features\Versions\Services\Interfaces\VersionServiceInterface;
use DateTime;
use Illuminate\Pagination\LengthAwarePaginator;

class VersionService implements VersionServiceInterface
{
    use HandlesPublicationTrait;

    public function index(Publication $publication, array $parameters): LengthAwarePaginator
    {
        $perPage = (int) ($parameters['per_page'] ?? 15);
        $currentPage = (int) ($parameters['current_page'] ?? 1);

        return Version::select(
                'id',
                'publication_id',
                'title',
                'description',
                'version_no',
                'type',
                'version_meta',
                'is_supersede',
                'release_date',
                'created_at'
            )
            ->with('renditions:id,version_id')
            ->where('publication_id', $publication->id)
            ->paginate($perPage, ['*'], 'page', $currentPage);
    }

    /** 
     * Creates new version for a publication, validator handles making sure the 
     * revision doesn't exists yet for the given publication
     */
    public function createNewVersion(Publication $publication, array $payload): Publication
    {
        /** update the publication_no first to make sure it falls to the SECOND condition of PublicationVersionHandlerAction (call newVersion method) */
        $publication = $this->updatePublicationIdentifiers($publication, $payload['publication_no']);

        $publication = (new PublicationVersionHandlerAction)
            ->execute($payload);

        $this->handlePublicationRelations($publication->refresh(), $payload);

        event(new PublicationUpdatedEvent($publication));

        return $publication->refresh();
    }

    public function updateCurrentVersion(Publication $publication, array $payload): Publication
    {
        /** 
         * update the identifiers first (publication_no and current_version revision first) to make sure it 
         * falls to the THIRD condition of PublicationVersionHandlerAction (call newRendition method) 
         */
        $publication = $this->updatePublicationIdentifiers(
            $publication, 
            $payload['publication_no'],
            true,
            $payload['revision']
        );

        $publication = (new PublicationVersionHandlerAction)
            ->execute($payload);

        $this->handlePublicationRelations($publication->refresh(), $payload);

        event(new PublicationUpdatedEvent($publication));

        return $publication->refresh();
    }

    public function renditions(Version $version, array $parameters): LengthAwarePaginator
    {
        $perPage = (int) ($parameters['per_page'] ?? 15);
        $currentPage = (int) ($parameters['current_page'] ?? 1);

        return Rendition::select('id', 'version_id', 'type', 'summary', 'cover_photo_path', 'is_parsed', 'is_current')
            ->where('version_id', $version->id)
            ->paginate($perPage, ['*'], 'page', $currentPage);
    }

    public function approve(Version $version): Version
    {
        $version->update(['approved' => true]);
        $this->current($version);

        SendAdminVersionApprovedMailJob::dispatch($version);

        return $version->refresh();
    }

    public function schedule(Version $version, DateTime|string $date): Version
    {
        $version->update(['scheduled_at' => $date]);

        return $version->refresh();
    }

    public function current(Version $version): Version
    {
        Version::where('publication_id', $version->publication_id)->update(['is_current' => false]);
        $version->update(['is_current' => true]);

        return $version->refresh();
    }

    public function update(array $payload, Version $version): Version
    {
        if (array_key_exists('scheduled_at', $payload) && $payload['scheduled_at']) {
            SendAdminVersionScheduledMailJob::dispatch($version);
        }

        $version->update($payload);

        return $version->refresh();
    }

    public function toggleArchive(Version $version, bool $isArchived = true): Version
    {
        $version->update(['archived' => $isArchived]);

        return $version->refresh();
    }
}