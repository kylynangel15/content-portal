<?php

namespace App\Features\Versions\Controllers;

use App\Features\Publications\Models\Publication;
use App\Features\Publications\Requests\PublicationVersions\CurrentVersionUpdateRequest;
use App\Features\Publications\Requests\PublicationVersions\NewVersionStoreRequest;
use App\Features\Publications\Resources\PublicationResource;
use App\Features\Renditions\Resources\RenditionResource;
use App\Features\Versions\Models\Version;
use App\Features\Versions\Requests\VersionApproveRequest;
use App\Features\Versions\Requests\VersionArchiveRequest;
use App\Features\Versions\Requests\VersionIndexRequest;
use App\Features\Versions\Requests\VersionRenditionsRequest;
use App\Features\Versions\Requests\VersionUpdateRequest;
use App\Features\Versions\Resources\VersionResource;
use App\Features\Versions\Services\Interfaces\VersionServiceInterface;
use App\Http\Helpers\ResponseHelper;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class VersionController extends BaseController
{
    public function __construct(
        private readonly VersionServiceInterface $versionService
    ) {
    }

    public function index(VersionIndexRequest $request, Publication $publication)
    {
        $versions = $this->versionService->index($publication, $request->validated());

        return ResponseHelper::success(VersionResource::collection($versions));
    }

    public function getCurrentVersion(Publication $publication)
    {
        $publication->load('currentVersion');

        return ResponseHelper::success(PublicationResource::make($publication));
    }

    /**
     * Creates new version for the specified publication, checks if version does not exists yet
     */
    public function createNewVersion(NewVersionStoreRequest $request, Publication $publication)
    {
        $publication = $this->versionService->createNewVersion($publication, $request->validated());

        return ResponseHelper::success(PublicationResource::make($publication));
    }

    /**
     * Updates publication's current version, checks if revision does not exists yet
     */
    public function updateCurrentVersion(CurrentVersionUpdateRequest $request, Publication $publication)
    {
        $publication = $this->versionService->updateCurrentVersion($publication, $request->validated());

        return ResponseHelper::success(PublicationResource::make($publication));
    }

    public function renditions(VersionRenditionsRequest $request, Version $version)
    {
        $renditions = $this->versionService->renditions($version, $request->validated());

        return ResponseHelper::success(RenditionResource::collection($renditions));
    }

    public function latestRendition(Version $version)
    {
        $version->load('latestRendition');

        return ResponseHelper::success(VersionResource::make($version));
    }

    public function approve(VersionApproveRequest $request, Version $version)
    {
        $this->versionService->approve($version);

        return ResponseHelper::success(VersionResource::make($version->refresh()));
    }

    public function archive(VersionArchiveRequest $request, Version $version)
    {
        $this->versionService->toggleArchive($version, true);

        return ResponseHelper::success(VersionResource::make($version->refresh()));
    }

    public function unarchive(VersionArchiveRequest $request, Version $version)
    {
        $this->versionService->toggleArchive($version, false);

        return ResponseHelper::success(VersionResource::make($version->refresh()));
    }

    public function current(VersionUpdateRequest $request, Version $version)
    {
        $this->versionService->current($version);

        return ResponseHelper::success(VersionResource::make($version->refresh()));
    }

    public function update(VersionUpdateRequest $request, Version $version)
    {
        $this->versionService->update($request->validated(), $version);

        return ResponseHelper::success(VersionResource::make($version->refresh()));
    }

    public function destroy(Version $version)
    {
        $version->delete();

        return ResponseHelper::success([], status: Response::HTTP_NO_CONTENT);
    }
}
