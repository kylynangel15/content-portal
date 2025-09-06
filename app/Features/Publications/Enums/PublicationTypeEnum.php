<?php

namespace App\Features\Publications\Enums;

use App\Enums\MethodsTrait;

enum PublicationTypeEnum: string
{
    use MethodsTrait;

    case Agile = 'agile';

    case ExternalLink = 'external_link';

    case UploadFile = 'upload_file';
}
