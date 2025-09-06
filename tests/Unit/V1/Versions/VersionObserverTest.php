<?php

namespace Tests\Unit\V1\Versions;

use App\Features\DocTypes\Models\DocType;
use App\Features\Publications\Models\Publication;
use App\Features\Users\Models\User;
use App\Features\Versions\Enums\VersionTypeEnum;
use App\Features\Versions\Models\Version;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VersionObserverTest extends TestCase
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

    public function test_it_prevents_updating_the_protected_columns()
    {
        $version = Version::factory()->create([
            'publication_id' => $this->publication->id,
            'version_no' => 1,
        ]);

        $version->update([
            'publication_id' => 9999,
            'version_no' => 999
        ]);

        $version->refresh();

        $this->assertEquals($version->version_no, $version->version_no);
        $this->assertEquals($this->publication->id, $version->publication_id);
    }
}
