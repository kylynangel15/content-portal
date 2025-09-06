<?php

namespace Tests\Unit\V1\Publications;

use App\Features\DocTypes\Models\DocType;
use App\Features\Publications\Enums\PublicationTypeEnum;
use App\Features\Publications\Models\Publication;
use App\Features\Users\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicationObserverTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private DocType $docType;

    private Publication $publication;

    public function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->docType = DocType::factory()->create();
        $this->publication = Publication::factory()->create();
    }

    public function test_it_prevents_updating_the_publication_type()
    {
        $publication = Publication::factory()->create([
            'type' => PublicationTypeEnum::Agile->value,
        ]);

        $publication->update([
            'type' => PublicationTypeEnum::ExternalLink->value,
        ]);

        $publication->refresh();

        $this->assertEquals(PublicationTypeEnum::Agile->value, $publication->type);
    }
}
