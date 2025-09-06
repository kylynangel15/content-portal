<?php

namespace App\Features\Versions\Actions;

use App\Features\Versions\Models\Version;

class CreateVersionAction 
{
    public function execute(array $payload)
    {
        $model = new Version;
        return (new UpdateVersionAction)->execute($model, $payload);
    }
 
}