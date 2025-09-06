<?php

namespace Tests\Unit\V1\DocTypes;

use App\Features\DocTypes\Models\DocType;
use App\Features\DocTypes\Services\DocTypeService;
use Tests\TestCase;

class DocTypeServiceTest extends TestCase
{
    public function test_should_be_able_to_create_a_new_collection(): void
    {
        $payload = [
            'title' => 'Test Doc Type',
        ];

        $docTypeService = new DocTypeService();
        $docType = $docTypeService->store($payload);

        $this->assertDatabaseHas('doc_types', [
            'title' => $payload['title'],
        ]);
    }

    public function test_should_be_able_to_update_an_existing_collection(): void
    {
        $initialTitle = 'Initial Doc Type Title';
        $docType = DocType::factory()->create([
            'title' => $initialTitle
        ]);

        $this->assertDatabaseHas('doc_types', [
            'title' => $initialTitle,
        ]);

        $payload = [
            'title' => 'Updated Doc Type Title'
        ];

        $docTypeService = new DocTypeService();
        $docType = $docTypeService->update($payload, $docType);

        $this->assertDatabaseMissing('doc_types', [
            'title' => $initialTitle,
        ]);

        $this->assertDatabaseHas('doc_types', [
            'title' => $payload['title'],
        ]);
    }
}
