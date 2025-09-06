<?php

namespace Tests\Unit\V1\Collections;

use App\Features\Collections\Enums\CollectionStatusEnum;
use App\Features\Collections\Models\Collection;
use App\Features\Collections\Services\CollectionCoverService;
use App\Features\Collections\Services\CollectionPublicationService;
use App\Features\Collections\Services\CollectionService;
use App\Features\Publications\Services\PublicationAccessService;
use App\Features\Users\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CollectionServiceTest extends TestCase
{
    public function test_should_be_able_to_create_a_new_collection(): void
    {
        $intelsatAdmin = $this->actingAsIntelsatAdmin();

        $payload = [
            'title' => 'Test Title',
            'description' => 'Test Description',
            'status' => CollectionStatusEnum::DRAFT->value,
            'created_by' => $intelsatAdmin->id,
        ];

        $collectionCoverService = new CollectionCoverService;
        $publicationAccessService = new PublicationAccessService;
        $collectionPublicationService = new CollectionPublicationService($publicationAccessService);

        $collectionService = new CollectionService(
            $collectionPublicationService,
            $collectionCoverService
        );

        $collection = $collectionService->store($payload);

        $this->assertDatabaseHas('collections', [
            'title' => $payload['title'],
            'status' => $payload['status'],
        ]);
    }

    public function test_should_be_able_to_update_an_existing_collection(): void
    {
        $intelsatAdmin = $this->actingAsIntelsatAdmin();

        $initialTitle = 'Initial Collection Title';
        $collection = Collection::factory()->create([
            'title' => $initialTitle
        ]);

        $this->assertDatabaseHas('collections', [
            'title' => $initialTitle,
        ]);

        $payload = [
            'title' => 'Updated Collection Title'
        ];

        $collectionCoverService = new CollectionCoverService;
        $publicationAccessService = new PublicationAccessService;
        $collectionPublicationService = new CollectionPublicationService($publicationAccessService);

        $collectionService = new CollectionService(
            $collectionPublicationService,
            $collectionCoverService
        );

        $collection = $collectionService->update($payload, $collection);

        $this->assertDatabaseMissing('collections', [
            'title' => $initialTitle,
        ]);

        $this->assertDatabaseHas('collections', [
            'title' => $payload['title'],
        ]);
    }
}
