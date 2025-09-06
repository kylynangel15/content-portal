<?php

namespace App\Features\Renditions\Services\Interfaces;

use App\Features\Renditions\Models\Rendition;
use Illuminate\Http\UploadedFile;

interface RenditionServiceInterface
{
    public function generateTemporaryCoverPhotoLink(Rendition $rendition);

    public function updateCoverPhoto(Rendition $rendition, UploadedFile $file);
}