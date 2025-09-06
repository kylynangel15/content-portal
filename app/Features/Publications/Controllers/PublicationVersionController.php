<?php

namespace App\Features\Publications\Controllers;

use App\Features\Publications\Models\Publication;
use App\Features\Publications\Resources\PublicationResource;
use App\Http\Helpers\ResponseHelper;
use Illuminate\Http\Request;

class PublicationVersionController extends BaseController
{
    public function currentVersion(Publication $publication)
    {
        $publication->load('currentVersion');

        return ResponseHelper::success(PublicationResource::make($publication));
    }
}
