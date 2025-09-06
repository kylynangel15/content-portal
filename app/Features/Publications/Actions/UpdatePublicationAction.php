<?php

namespace App\Features\Publications\Actions;

use App\Features\Publications\Models\Publication;
use Illuminate\Support\Arr;

class UpdatePublicationAction 
{
    public function execute(Publication $publication, array $payload)
    {
        $publication->fill($payload);
        $publication->save();
        $publication->refresh();

        // $this->updateCurrentVersion($publication, $payload);

        return $publication;
    }

    private function updateCurrentVersion(Publication $publication, array $payload): void
    {
        $currentVersion = $publication->currentVersion;

        if (! $currentVersion) {
            return;
        }

        $fillable = $currentVersion->getFillable();

        $payload['version_meta'] = json_encode(array_filter([
            'revision' => $payload['revision'] ?? null,
            'applicable_config_no' => $payload['applicable_config_no'] ?? null
        ]));

        $data = array_filter(
            Arr::only($payload, $fillable),
            fn($value) => !is_null($value)
        );

        $currentVersion->update($data);
    }
}