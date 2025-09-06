<?php


return [
    'env' => env('SHAKEWELL_PARSER_ENV', 'develop'),
    's3' => env('SHAKEWELL_PARSER_S3', 's3'), 
    'models' => [
        'publication_model' => 'App\Features\Publications\Models\Publication', 
        'version_model' => 'App\Features\Versions\Models\Version',
        'package_model' => 'App\Features\Packages\Models\Package',
        'rendition_model' => 'App\Features\Renditions\Models\Rendition',
        'rendition_asset_model' => 'App\Features\Renditions\Models\RenditionAsset',
        'rendition_page_model' => 'App\Features\Renditions\Models\RenditionPage',
        'toc_model' => 'App\Features\Tocs\Models\Toc',
    ],
    'enums' => [
        'package_status_enum' => 'App\Features\Packages\Enums\PackageStatusEnum', 
        'publication_status_enum' => 'App\Features\Publications\Enums\PublicationStatusEnum',
        'publication_type_enum' => 'App\Features\Publications\Enums\PublicationTypeEnum',
        'rendition_asset_type_enum' => 'App\Features\Renditions\Enums\RenditionAssetTypeEnum',
        'rendition_type_enum' => 'App\Features\Renditions\Enums\RenditionTypeEnum',
    ],
    'timezone' => 'Australia/Sydney',
    'emails' => env('PARSER_EMAILS', 'kylyn.l@shakewell.agency'),
];
