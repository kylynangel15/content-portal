<?php

namespace Tests\Unit\V1\Publications\Actions;

use App\Features\Publications\Actions\PublicationVersionHandlerAction;
use App\Features\Publications\Enums\PublicationTypeEnum;
use App\Features\Publications\Models\Publication;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class PublicationVersionHandlerActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_execute_creates_new_publication_using_external_link()
    {
        $payload = [
            'publication_no' => Str::random(24),
            'title' => fake()->sentence,
            'type' => PublicationTypeEnum::ExternalLink->value
        ];

        $action = app(PublicationVersionHandlerAction::class);
        $result = $action->execute($payload);

        $this->assertInstanceOf(Publication::class, $result);
        $this->assertEquals($payload['publication_no'], $result->publication_no);
    }
}
